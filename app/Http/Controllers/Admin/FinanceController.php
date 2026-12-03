<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CashMovement;
use App\Models\CashSession;
use App\Models\Sale;
use App\Models\SalePayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FinanceController extends Controller
{
    private function activeBranchId(): int
    {
        $branchId = session('sucursal_activa_id');
        $user = auth()->user();

        abort_unless($branchId, 403, 'No hay una sucursal activa.');

        abort_unless(
            $user->branches()->whereKey($branchId)->exists(),
            403,
            'No tienes acceso a esta sucursal.'
        );

        return (int) $branchId;
    }

    public function index(Request $request)
    {
        $branchId = $this->activeBranchId();

        $validated = $request->validate([
            'desde' => ['nullable', 'date'],
            'hasta' => ['nullable', 'date', 'after_or_equal:desde'],
        ]);

        $desde = $validated['desde'] ?? now()->toDateString();
        $hasta = $validated['hasta'] ?? now()->toDateString();

        $ventasQuery = Sale::query()
            ->where('sucursal_id', $branchId)
            ->where('estado', 'completada')
            ->whereDate('created_at', '>=', $desde)
            ->whereDate('created_at', '<=', $hasta);

        $totalVendido = (clone $ventasQuery)->sum('total');
        $numeroVentas = (clone $ventasQuery)->count();

        $ventasCredito = (clone $ventasQuery)
            ->where('tipo_venta', 'credito')
            ->sum('total');

        $ventasContado = (clone $ventasQuery)
            ->where('tipo_venta', 'contado')
            ->sum('total');

        $pagosQuery = SalePayment::query()
            ->where('sucursal_id', $branchId)
            ->whereHas('sale', function ($query) {
                $query->where('estado', 'completada');
            })
            ->whereDate('created_at', '>=', $desde)
            ->whereDate('created_at', '<=', $hasta);

        $totalCobrado = (clone $pagosQuery)->sum('monto');

        $pagosPorMetodo = (clone $pagosQuery)
            ->select('metodo', DB::raw('SUM(monto) as total'))
            ->groupBy('metodo')
            ->pluck('total', 'metodo');

        $movimientosQuery = CashMovement::query()
            ->where('sucursal_id', $branchId)
            ->whereDate('fecha', '>=', $desde)
            ->whereDate('fecha', '<=', $hasta)
            ->where(function ($query) {
                $query->whereNull('concepto')
                    ->orWhere('concepto', 'not like', 'Venta %');
            });

        $ingresosManuales = (clone $movimientosQuery)
            ->where('tipo', 'ingreso')
            ->sum('monto');

        $retiros = (clone $movimientosQuery)
            ->where('tipo', 'retiro')
            ->sum('monto');

        $costos = DB::table('sale_details')
            ->join('sales', 'sales.id', '=', 'sale_details.sale_id')
            ->where('sales.sucursal_id', $branchId)
            ->where('sales.estado', 'completada')
            ->whereDate('sales.created_at', '>=', $desde)
            ->whereDate('sales.created_at', '<=', $hasta)
            ->selectRaw("
                COALESCE(
                    SUM(
                        CASE
                            WHEN sale_details.precio_compra IS NOT NULL
                            THEN sale_details.precio_compra * sale_details.cantidad
                            ELSE 0
                        END
                    ), 0
                ) as total_costos,
                SUM(
                    CASE
                        WHEN sale_details.precio_compra IS NULL THEN 1
                        ELSE 0
                    END
                ) as detalles_sin_costo
            ")
            ->first();

        $utilidadBruta = (float) $totalVendido - (float) $costos->total_costos;

        $ventasRecientes = (clone $ventasQuery)
            ->with(['customer', 'user'])
            ->latest()
            ->take(8)
            ->get();

        $sesionActiva = CashSession::with(['caja', 'user'])
            ->where('sucursal_id', $branchId)
            ->where('estado', 'abierta')
            ->latest('opened_at')
            ->first();

        $metodosPago = [
            'efectivo' => 'Efectivo',
            'tarjeta_debito' => 'Tarjeta de débito',
            'tarjeta_credito' => 'Tarjeta de crédito',
            'transferencia' => 'Transferencia',
        ];

        return view('admin.finanzas.index', compact(
            'desde',
            'hasta',
            'totalVendido',
            'numeroVentas',
            'ventasCredito',
            'ventasContado',
            'totalCobrado',
            'pagosPorMetodo',
            'ingresosManuales',
            'retiros',
            'costos',
            'utilidadBruta',
            'ventasRecientes',
            'sesionActiva',
            'metodosPago'
        ));
    }
}
