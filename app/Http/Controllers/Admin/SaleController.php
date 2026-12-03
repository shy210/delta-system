<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Exports\SalesExport;
use App\Models\Caja;
use App\Models\CashMovement;
use App\Models\CashSession;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\SalePayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
class SaleController extends Controller
{
     private function activeBranchId(): int
    {
         $branchId = session('sucursal_activa_id');
        if (!$branchId) {
            abort(
                403,
                'No hay una sucursal activa seleccionada.'
            );
        }
        $user = auth()->user();
        if (!$user->branches()->whereKey($branchId)->exists()) {
            abort(
                403,
                'No tienes acceso a esta sucursal.'
            );
        }
        return (int) $branchId;
    }
    public function index(Request $request)
    {
        $branchId = $this->activeBranchId();
        $query = Sale::query()
            ->where('sucursal_id', $branchId)
            ->with([
                'customer',
                'user',
                'caja',
            ])
            ->orderByDesc('id');
        if ($request->filled('buscar')) {
            $buscar = trim($request->buscar);
            $query->where(function ($q) use ($buscar) {
                $q->where(
                    'folio',
                    'like',
                    "%{$buscar}%"
                )
                ->orWhere(
                    'tipo_venta',
                    'like',
                    "%{$buscar}%"
                )
                ->orWhere(
                    'estado',
                    'like',
                    "%{$buscar}%"
                )
                ->orWhereHas(
                    'customer',
                    function ($cliente) use ($buscar) {
                        $cliente
                            ->where(
                                'nombre',
                                'like',
                                "%{$buscar}%"
                            )
                            ->orWhere(
                                'apellido_paterno',
                                'like',
                                "%{$buscar}%"
                            )
                            ->orWhere(
                                'apellido_materno',
                                'like',
                                "%{$buscar}%"
                            )
                            ->orWhere(
                                'telefono',
                                'like',
                                "%{$buscar}%"
                            );
                    }
                )
                ->orWhereHas(
                    'user',
                    function ($user) use ($buscar) {
                        $user->where(
                            'name',
                            'like',
                            "%{$buscar}%"
                        );
                    }
                );
            });
        }
        if ($request->filled('tiempo')) {
            switch ($request->tiempo) {
                case 'hoy':
                    $query->whereDate(
                        'created_at',
                        now()->toDateString()
                    );
                    break;
                case 'ayer':
                    $query->whereDate(
                        'created_at',
                        now()->subDay()->toDateString()
                    );
                    break;
                case '7_dias':
                    $query->where(
                        'created_at',
                        '>=',
                        now()->subDays(7)
                    );
                    break;
                case '30_dias':
                    $query->where(
                        'created_at',
                        '>=',
                        now()->subDays(30)
                    );
                    break;
                case 'este_mes':
                    $query
                        ->whereYear(
                            'created_at',
                            now()->year
                        )
                        ->whereMonth(
                            'created_at',
                            now()->month
                        );
                    break;
            }
        }
        $ventas = $query
            ->paginate(10)
            ->withQueryString();
        return view(
            'admin.punto-venta.ventas.index',
            compact('ventas')
        );
    }
    public function store(Request $request)
    {
        $sucursalId = session('sucursal_activa_id');
        $cashSessionId = session('pos_cash_session_id');
        $cajaId = session('pos_caja_id');
        if (!$sucursalId) {
            return response()->json([
                'success' => false,
                'message' => 'No hay una sucursal activa.',
            ], 422);
        }
        if (!$cashSessionId || !$cajaId) {
            return response()->json([
                'success' => false,
                'message' => 'Primero debes abrir una caja.',
            ], 422);
        }
        $sesion = CashSession::where('id', $cashSessionId)
            ->where('sucursal_id', $sucursalId)
            ->where('caja_id', $cajaId)
            ->where('estado', 'abierta')
            ->first();
        if (!$sesion) {
            return response()->json([
                'success' => false,
                'message' => 'La sesión de caja no está abierta.',
            ], 422);
        }
        $validated = $request->validate([
            'customer_id' => [
                'nullable',
                'integer',
                'exists:customers,id',
            ],
            'tipo_venta' => [
                'required',
                'in:contado,credito',
            ],
            'descuento' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'items' => [
                'required',
                'array',
                'min:1',
            ],
            'items.*.product_id' => [
                'nullable',
                'integer',
                'exists:products,id',
            ],
            'items.*.descripcion' => [
                'required',
                'string',
                'max:255',
            ],
            'items.*.cantidad' => [
                'required',
                'numeric',
                'gt:0',
            ],
            'items.*.precio_unitario' => [
                'required',
                'numeric',
                'min:0',
            ],
            'items.*.descuento' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'items.*.precio_compra' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'metodo_pago' => [
                'nullable',
                'in:efectivo,tarjeta_debito,tarjeta_credito,transferencia',
            ],
            'monto_pago' => [
                'nullable',
                'numeric',
                'min:0',
            ],
        ]);
        $customerId = $validated['customer_id'] ?? null;
        if ($customerId) {
            $customerExists = Customer::where(
                'id',
                $customerId)
                ->where(
                    'branch_id',
                    $sucursalId)
                ->exists();
            if (!$customerExists) {
                return response()->json([
                    'success' => false,
                    'message' =>
                        'El cliente no pertenece a la sucursal activa.',
                ], 422);
            }
        }
        try {
            $resultado = DB::transaction(
                function () use (
                    $validated,
                    $sucursalId,
                    $cajaId,
                    $sesion,
                    $customerId
                ) {
                    $subtotal = 0;
                    $descuentoTotal = 0;
                    $itemsPreparados = [];
                    foreach ($validated['items'] as $item) {
                        $cantidad = (float) $item['cantidad'];
                        $precioUnitario =
                            (float) $item['precio_unitario'];
                        $descuento =
                            (float) (
                                $item['descuento'] ?? 0
                            );
                        $itemSubtotal =
                            $cantidad * $precioUnitario;

                        $itemTotal = max(
                            0,
                            $itemSubtotal - $descuento
                        );
                        $product = null;
                        if (!empty($item['product_id'])) {
                            $product = Product::where(
                                'id',
                                $item['product_id']
                            )
                                ->where(
                                    'sucursal_id',
                                    $sucursalId
                                )
                                ->lockForUpdate()
                                ->first();
                            if (!$product) {
                                throw new \RuntimeException(
                                    'Uno de los productos no pertenece a la sucursal activa.'
                                );
                            }
                            if (
                                (float) $product->stock
                                < $cantidad
                            ) {
                                throw new \RuntimeException(
                                    "Stock insuficiente para {$product->nombre}."
                                );
                            }
                        }
                        $subtotal += $itemSubtotal;
                        $descuentoTotal += $descuento;
                        $itemsPreparados[] = [
                            'item' => $item,
                            'product' => $product,
                            'subtotal' => $itemSubtotal,
                            'total' => $itemTotal,
                        ];
                    }
                    $descuentoVenta =
                        (float) (
                            $validated['descuento'] ?? 0
                        );
                    $total = max(
                        0,
                        $subtotal
                        - $descuentoTotal
                        - $descuentoVenta
                    );
                    $ultimoFolio = Sale::where(
                        'sucursal_id',
                        $sucursalId
                    )
                        ->orderByDesc('id')
                        ->lockForUpdate()
                        ->value('folio');
                    $numero = 1;
                    if (
                        $ultimoFolio &&
                        preg_match(
                            '/(\d+)$/',
                            $ultimoFolio,
                            $matches
                        )
                    ) {
                        $numero =
                            ((int) $matches[1]) + 1;
                    }
                    $folio =
                        'VTA-' .
                        str_pad(
                            $numero,
                            6,
                            '0',
                            STR_PAD_LEFT
                        );
                    while (
                        Sale::where(
                            'folio',
                            $folio
                        )->exists()
                    ) {
                        $numero++;

                        $folio =
                            'VTA-' .
                            str_pad(
                                $numero,
                                6,
                                '0',
                                STR_PAD_LEFT
                            );
                    }
                    $sale = Sale::create([
                        'sucursal_id' => $sucursalId,
                        'caja_id' => $cajaId,
                        'cash_session_id' => $sesion->id,
                        'user_id' => auth()->id(),
                        'customer_id' => $customerId,
                        'folio' => $folio,
                        'tipo_venta' =>
                            $validated['tipo_venta'],
                        'subtotal' => $subtotal,
                        'descuento' =>
                            $descuentoTotal
                            + $descuentoVenta,
                        'total' => $total,
                        'estado' => 'completada',
                    ]);
                    foreach (
                        $itemsPreparados as $preparado
                    ) {
                        $item =
                            $preparado['item'];

                        $product =
                            $preparado['product'];

                        SaleDetail::create([
                            'sale_id' =>
                                $sale->id,

                            'product_id' =>
                                $product?->id,

                            'descripcion' =>
                                $item['descripcion'],

                            'cantidad' =>
                                $item['cantidad'],

                            'precio_unitario' =>
                                $item['precio_unitario'],

                            'precio_compra' =>
                                $item['precio_compra']
                                ?? $product?->costo_compra,
                            'descuento' =>
                                $item['descuento'] ?? 0,

                            'subtotal' =>
                                $preparado['subtotal'],

                            'total' =>
                                $preparado['total'],
                        ]);
                        if ($product) {
                            $product->decrement(
                                'stock',
                                $item['cantidad']
                            );
                        }
                    }
                    $montoPago =
                        (float) (
                            $validated['monto_pago']
                            ?? 0
                        );
                    $metodoPago =
                        $validated['metodo_pago']
                        ?? null;
                    if (
                        $validated['tipo_venta']
                            === 'contado'
                        && $total > 0
                    ) {
                        if (!$metodoPago) {
                            throw new \RuntimeException(
                                'Selecciona el método de pago.'
                            );
                        }
                        if ($montoPago < $total) {
                            throw new \RuntimeException(
                                'El monto recibido es menor al total de la venta.'
                            );
                        }
                        SalePayment::create([
                            'sale_id' =>
                                $sale->id,
                            'cash_session_id' =>
                                $sesion->id,
                            'sucursal_id' =>
                                $sucursalId,
                            'metodo' =>
                                $metodoPago,
                            'monto' =>
                                $total,
                        ]);
                        if (
                            $metodoPago
                            === 'efectivo'
                        ) {
                            CashMovement::create([
                                'cash_session_id' =>
                                    $sesion->id,
                                'sucursal_id' =>
                                    $sucursalId,
                                'user_id' =>
                                    auth()->id(),
                                'tipo' =>
                                    'ingreso',
                                'monto' =>
                                    $total,
                                'concepto' =>
                                    'Venta ' .
                                    $sale->folio,
                                'observaciones' =>
                                    'Ingreso por venta de contado.',

                                'fecha' =>
                                    now(),
                            ]);
                        }
                    }
                    return [
                        'sale' =>
                            $sale->load([
                                'details.product',
                                'customer',
                                'caja',
                            ]),
                        'cambio' =>
                            max(
                                0,
                                $montoPago - $total
                            ),
                    ];
                }
            );
            return response()->json([
                'success' => true,
                'message' =>
                    'Venta realizada correctamente.',
                'folio' =>
                    $resultado['sale']->folio,
                'sale_id' =>
                    $resultado['sale']->id,
                'total' =>
                    number_format(
                        (float)
                            $resultado['sale']->total,
                        2,
                        '.',
                        ''
                    ),
                'cambio' =>
                    number_format(
                        $resultado['cambio'],
                        2,
                        '.',
                        ''
                    ),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
    public function show(int $id)
    {
        $branchId = $this->activeBranchId();
        $venta = Sale::where(
            'sucursal_id',
            $branchId
        )
            ->with([
                'customer',
                'user',
                'caja',
                'cashSession',
                'details.product',
                'payments',
            ])
            ->findOrFail($id);
        return view(
            'admin.punto-venta.ventas.show',
            compact('venta')
        );
    }
    public function edit(int $id)
    {
        $branchId = $this->activeBranchId();
        $venta = Sale::where(
            'sucursal_id',
            $branchId
        )
            ->with([
                'customer',
                'user',
                'caja',
                'details',
                'payments',
            ])
            ->findOrFail($id);
        $clientes = Customer::where(
            'branch_id',
            $branchId
        )
            ->orderBy('nombre')
            ->orderBy('apellido_paterno')
            ->orderBy('apellido_materno')
            ->get();

        return view(
            'admin.punto-venta.ventas.edit',
            compact(
                'venta',
                'clientes'
            )
        );
    }
    public function update(
        Request $request,
        int $id
    ) {
        $branchId = $this->activeBranchId();

        $venta = Sale::where(
            'sucursal_id',
            $branchId
        )->findOrFail($id);

        $validated = $request->validate([
            'customer_id' => [
                'nullable',
                'integer',
                'exists:customers,id',
            ],
            'tipo_venta' => [
                'required',
                'in:contado,credito',
            ],
            'descuento' => [
                'required',
                'numeric',
                'min:0',
            ],
            'estado' => [
                'required',
                'string',
                'max:50',
            ],
        ]);
        if (!empty($validated['customer_id'])) {
            $clientePertenece =
                Customer::where(
                    'id',
                    $validated['customer_id']
                )
                    ->where(
                        'branch_id',
                        $branchId
                    )
                    ->exists();
            if (!$clientePertenece) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'customer_id' =>
                            'El cliente seleccionado no pertenece a la sucursal activa.',
                    ]);
            }
        }
        DB::transaction(
            function () use (
                $venta,
                $validated
            ) {
                $subtotal =
                    (float) $venta->subtotal;

                $descuento =
                    (float) $validated['descuento'];

                $total = max(
                    0,
                    $subtotal - $descuento
                );
                $venta->update([
                    'customer_id' =>
                        $validated['customer_id']
                        ?? null,
                    'tipo_venta' =>
                        $validated['tipo_venta'],
                    'descuento' =>
                        $descuento,
                    'total' =>
                        $total,
                    'estado' =>
                        $validated['estado'],
                ]);
            }
        );
        return redirect()
            ->route('ventas.index')
            ->with(
                'success',
                'La venta se actualizó correctamente.'
            );
    }
    public function destroy(int $id)
    {
        $branchId = $this->activeBranchId();
        $venta = Sale::where(
            'sucursal_id',
            $branchId
        )
            ->with([
                'details',
                'payments',
            ])
            ->findOrFail($id);
        DB::transaction(
            function () use ($venta) {
                $venta->payments()->delete();
                $venta->details()->delete();
                $venta->delete();
            }
        );
        return redirect()
            ->route('ventas.index')
            ->with(
                'success',
                'La venta se eliminó correctamente.'
            );
    } 
    public function excel(Request $request)
    {
        $branchId =
            $this->activeBranchId();

        return Excel::download(
            new SalesExport(
                $branchId,
                $request->all()
            ),
            'ventas.xlsx'
        );
    }
    public function pdf(Request $request)
    {
        $branchId =
            $this->activeBranchId();
        $query = Sale::where(
            'sucursal_id',
            $branchId
        )
            ->with([
                'customer',
                'user',
                'caja',
            ])
            ->orderByDesc('id');
        $this->applyFilters(
            $query,
            $request
        );
        $ventas = $query->get();
        $pdf = Pdf::loadView(
            'admin.punto-venta.ventas.pdf',
            compact('ventas')
        );
        $pdf->setPaper(
            'letter',
            'landscape'
        );
        return $pdf->download(
            'ventas.pdf'
        );
    }
    public function imprimir(Request $request)
    {
        $branchId =
            $this->activeBranchId();
        $query = Sale::where(
            'sucursal_id',
            $branchId
        )
            ->with([
                'customer',
                'user',
                'caja',
            ])
            ->orderByDesc('id');
        $this->applyFilters(
            $query,
            $request
        );
        $ventas = $query->get();
        return view(
            'admin.punto-venta.ventas.print',
            compact('ventas')
        );
    }
    private function applyFilters(
        $query,
        Request $request
    ): void {
        if ($request->filled('buscar')) {
            $buscar = trim(
                $request->buscar
            );
            $query->where(
                function ($q) use ($buscar) {
                    $q->where(
                        'folio',
                        'like',
                        "%{$buscar}%"
                    )
                    ->orWhereHas(
                        'customer',
                        function ($cliente) use ($buscar) {
                            $cliente
                                ->where(
                                    'nombre',
                                    'like',
                                    "%{$buscar}%"
                                )
                                ->orWhere(
                                    'apellido_paterno',
                                    'like',
                                    "%{$buscar}%"
                                )
                                ->orWhere(
                                    'apellido_materno',
                                    'like',
                                    "%{$buscar}%"
                                )
                                ->orWhere(
                                    'telefono',
                                    'like',
                                    "%{$buscar}%"
                                );
                        }
                    )
                    ->orWhereHas(
                        'user',
                        function ($user) use ($buscar) {
                            $user->where(
                                'name',
                                'like',
                                "%{$buscar}%"
                            );
                        }
                    );
                }
            );
        }
        if ($request->filled('tiempo')) {
            switch ($request->tiempo) {
                case 'hoy':
                    $query->whereDate(
                        'created_at',
                        now()->toDateString()
                    );
                    break;
                case 'ayer':
                    $query->whereDate(
                        'created_at',
                        now()->subDay()->toDateString()
                    );
                    break;
                case '7_dias':
                    $query->where(
                        'created_at',
                        '>=',
                        now()->subDays(7)
                    );
                    break;
                case '30_dias':
                    $query->where(
                        'created_at',
                        '>=',
                        now()->subDays(30)
                    );
                    break;
                case 'este_mes':
                    $query
                        ->whereYear(
                            'created_at',
                            now()->year
                        )
                        ->whereMonth(
                            'created_at',
                            now()->month
                        );
                    break;
            }
        }
    }
}