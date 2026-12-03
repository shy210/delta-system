<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Caja;
use App\Models\CashSession;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Service;
use App\Models\ServiceCombo;
use App\Models\Quotation;
use Illuminate\Http\Request;

class PuntoVentaController extends Controller
{
    /**
     * Pantalla principal de Realizar venta.
     */
    public function realizarVenta()
    {
        $sucursalId = (int) session('sucursal_activa_id');

        if (!$sucursalId) {
            abort(403, 'No hay una sucursal activa.');
        }

        /*
         * Las cajas pertenecen exclusivamente
         * a la sucursal actualmente activa.
         */
        $cajas = Caja::query()
            ->where('sucursal_id', $sucursalId)
            ->orderBy('nombre')
            ->get();

        /*
         * Clientes de la sucursal activa.
         */
        $clientes = Customer::query()
            ->where('branch_id', $sucursalId)
            ->orderBy('nombre')
            ->orderBy('apellido_paterno')
            ->orderBy('apellido_materno')
            ->get();

        /*
         * Productos activos de la sucursal.
         */
        $productos = Product::query()
            ->where('sucursal_id', $sucursalId)
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();

        /*
         * Servicios.
         */
        $servicios = Service::query()
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();

        /*
         * Combos activos de la sucursal.
         */
        $combos = ServiceCombo::query()
            ->where('sucursal_id', $sucursalId)
            ->where('activo', true)
            ->with('productos.producto')
            ->orderBy('nombre')
            ->get();

        /*
         * Cotizaciones disponibles para convertir
         * en venta.
         */
        $cotizaciones = Quotation::query()
            ->where('sucursal_id', $sucursalId)
            ->whereIn('estado', [
                'borrador',
                'aprobada',
            ])
            ->with([
                'cliente',
                'items.producto',
                'items.servicio',
                'items.servicioCombo',
            ])
            ->orderByDesc('id')
            ->get();

        /*
         * Si ya existe una sesión abierta en alguna caja
         * de esta sucursal, la mandamos también a la vista.
         */
        $sesionesAbiertas = CashSession::query()
            ->where('sucursal_id', $sucursalId)
            ->where('estado', 'abierta')
            ->with(['caja', 'user'])
            ->get()
            ->keyBy('caja_id');

        return view(
            'admin.punto-venta.realizar',
            compact(
                'cajas',
                'clientes',
                'productos',
                'servicios',
                'combos',
                'cotizaciones',
                'sesionesAbiertas',
                'sucursalId'
            )
        );
    }

    /**
     * Seleccionar caja.
     */
    public function seleccionarCaja(Request $request)
    {
        $sucursalId = (int) session('sucursal_activa_id');

        $validated = $request->validate([
            'caja_id' => [
                'required',
                'integer',
            ],
        ]);

        $caja = Caja::query()
            ->where('id', $validated['caja_id'])
            ->where('sucursal_id', $sucursalId)
            ->firstOrFail();

        /*
         * Revisamos si ya existe una sesión abierta.
         */
        $sesionAbierta = CashSession::query()
            ->where('caja_id', $caja->id)
            ->where('sucursal_id', $sucursalId)
            ->where('estado', 'abierta')
            ->with('user')
            ->first();

        /*
         * MUY IMPORTANTE:
         * si ya existe una sesión, también la guardamos
         * en la sesión del navegador.
         */
        if ($sesionAbierta) {
            session([
                'pos_caja_id' => $caja->id,
                'pos_cash_session_id' => $sesionAbierta->id,
            ]);

            return response()->json([
                'success' => true,
                'sesion_existente' => true,

                'caja' => [
                    'id' => $caja->id,
                    'nombre' => $caja->nombre,
                ],

                'sesion' => [
                    'id' => $sesionAbierta->id,
                    'usuario' => $sesionAbierta->user?->name,
                    'opened_at' => optional(
                        $sesionAbierta->opened_at
                    )->format('d/m/Y H:i'),
                    'monto_inicial' => (float)
                        $sesionAbierta->monto_inicial,
                ],
            ]);
        }

        /*
         * Si no existe una sesión, dejamos seleccionada
         * la caja pero todavía NO la abrimos.
         */
        session([
            'pos_caja_id' => $caja->id,
        ]);

        /*
         * Obtenemos el último cierre de esa caja.
         * Sirve como saldo anterior.
         */
        $ultimaSesion = CashSession::query()
            ->where('caja_id', $caja->id)
            ->where('sucursal_id', $sucursalId)
            ->where('estado', 'cerrada')
            ->latest('closed_at')
            ->first();

        $saldoAnterior = $ultimaSesion
            ? (float) $ultimaSesion->monto_inicial
            : 0;

        return response()->json([
            'success' => true,
            'sesion_existente' => false,

            'caja' => [
                'id' => $caja->id,
                'nombre' => $caja->nombre,
            ],

            'saldo_anterior' => $saldoAnterior,
        ]);
    }

    /**
     * Abrir caja.
     */
    public function abrirCaja(Request $request)
    {
        $sucursalId = (int) session('sucursal_activa_id');
        $cajaId = session('pos_caja_id');

        if (!$cajaId) {
            return response()->json([
                'success' => false,
                'message' => 'Primero debes seleccionar una caja.',
            ], 422);
        }

        $caja = Caja::query()
            ->where('id', $cajaId)
            ->where('sucursal_id', $sucursalId)
            ->firstOrFail();

        /*
         * Evitamos dos sesiones abiertas para
         * la misma caja.
         */
        $sesionExistente = CashSession::query()
            ->where('caja_id', $caja->id)
            ->where('sucursal_id', $sucursalId)
            ->where('estado', 'abierta')
            ->with('user')
            ->first();

        if ($sesionExistente) {
            session([
                'pos_caja_id' => $caja->id,
                'pos_cash_session_id' => $sesionExistente->id,
            ]);

            return response()->json([
                'success' => true,
                'sesion_existente' => true,

                'caja' => [
                    'id' => $caja->id,
                    'nombre' => $caja->nombre,
                ],

                'sesion' => [
                    'id' => $sesionExistente->id,
                    'usuario' => $sesionExistente->user?->name,
                    'opened_at' => optional(
                        $sesionExistente->opened_at
                    )->format('d/m/Y H:i'),
                    'monto_inicial' => (float)
                        $sesionExistente->monto_inicial,
                ],
            ]);
        }

        $validated = $request->validate([
            'monto_inicial' => [
                'required',
                'numeric',
                'min:0',
                'max:9999999999.99',
            ],
        ]);

        $ultimaSesion = CashSession::query()
            ->where('caja_id', $caja->id)
            ->where('sucursal_id', $sucursalId)
            ->where('estado', 'cerrada')
            ->latest('closed_at')
            ->first();

        $saldoAnterior = $ultimaSesion
            ? (float) $ultimaSesion->monto_inicial
            : 0;

        $sesion = CashSession::create([
            'caja_id' => $caja->id,
            'sucursal_id' => $sucursalId,
            'user_id' => auth()->id(),
            'saldo_anterior' => $saldoAnterior,
            'monto_inicial' => $validated['monto_inicial'],
            'opened_at' => now(),
            'closed_at' => null,
            'estado' => 'abierta',
        ]);

        session([
            'pos_caja_id' => $caja->id,
            'pos_cash_session_id' => $sesion->id,
        ]);

        return response()->json([
            'success' => true,
            'sesion_existente' => false,

            'caja' => [
                'id' => $caja->id,
                'nombre' => $caja->nombre,
            ],

            'sesion' => [
                'id' => $sesion->id,
                'usuario' => auth()->user()->name,
                'opened_at' => $sesion->opened_at->format(
                    'd/m/Y H:i'
                ),
                'monto_inicial' => (float)
                    $sesion->monto_inicial,
            ],
        ]);
    }
}