<?php

namespace App\Http\Controllers;

use App\Exports\PurchasesExport;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class PurchaseController extends Controller
{
    private function activeBranchId(): int
    {
        $branchId = session('sucursal_activa_id');

        if (!$branchId) {
            abort(403, 'No hay una sucursal activa seleccionada.');
        }

        $hasAccess = auth()->user()
            ->branches()
            ->where('branches.id', $branchId)
            ->exists();

        abort_unless(
            $hasAccess,
            403,
            'No tienes acceso a la sucursal activa.'
        );

        return (int) $branchId;
    }

    private function ensureBelongsToActiveBranch(Purchase $purchase): void
    {
        $branchId = $this->activeBranchId();

        abort_unless(
            (int) $purchase->sucursal_id === $branchId,
            404
        );
    }

    private function purchasesQuery(Request $request)
    {
        $branchId = $this->activeBranchId();

        $search = trim((string) $request->input('search', ''));
        $tiempo = $request->input('tiempo');

        return Purchase::with([
            'sucursal',
            'proveedor',
            'usuario',
            'detalles.producto',
        ])
            ->where('sucursal_id', $branchId)

            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where(
                        'folio',
                        'like',
                        '%' . $search . '%'
                    )
                    ->orWhereHas('proveedor', function ($supplierQuery) use ($search) {
                        $supplierQuery->where(
                            'nombre',
                            'like',
                            '%' . $search . '%'
                        );
                    });
                });
            })

            ->when($tiempo === 'hoy', function ($query) {
                $query->whereDate(
                    'fecha_compra',
                    now()->toDateString()
                );
            })

            ->when($tiempo === 'semana', function ($query) {
                $query->whereBetween(
                    'fecha_compra',
                    [
                        now()->startOfWeek()->toDateString(),
                        now()->endOfWeek()->toDateString(),
                    ]
                );
            })

            ->when($tiempo === 'mes', function ($query) {
                $query->whereBetween(
                    'fecha_compra',
                    [
                        now()->startOfMonth()->toDateString(),
                        now()->endOfMonth()->toDateString(),
                    ]
                );
            })

            ->when($tiempo === 'anio', function ($query) {
                $query->whereBetween(
                    'fecha_compra',
                    [
                        now()->startOfYear()->toDateString(),
                        now()->endOfYear()->toDateString(),
                    ]
                );
            });
    }

    public function index(Request $request)
    {
        $compras = $this->purchasesQuery($request)
            ->latest('fecha_compra')
            ->latest('id')
            ->get();

        $search = trim((string) $request->input('search', ''));
        $tiempo = $request->input('tiempo', '');

        return view(
            'admin.compras.index',
            compact('compras', 'search', 'tiempo')
        );
    }

    public function exportExcel(Request $request)
    {
        $compras = $this->purchasesQuery($request)
            ->latest('fecha_compra')
            ->latest('id')
            ->get();

        return Excel::download(
            new PurchasesExport($compras),
            'compras-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    public function create()
    {
        $branchId = $this->activeBranchId();

        $sucursal = auth()->user()
            ->branches()
            ->where('branches.id', $branchId)
            ->first();

        $proveedores = Supplier::where(
            'sucursal_id',
            $branchId
        )
            ->orderBy('nombre')
            ->get();

        return view(
            'admin.compras.create',
            compact('sucursal', 'proveedores')
        );
    }

    public function products(Request $request)
    {
        $branchId = $this->activeBranchId();

        $productos = Product::with([
            'categoriaRelacion',
        ])
            ->where('sucursal_id', $branchId)
            ->where('activo', true)
            ->orderBy('nombre')
            ->get()
            ->map(function ($producto) {
                return [
                    'id' => $producto->id,
                    'nombre' => $producto->nombre,
                    'codigo' => $producto->codigo,
                    'tipo' => $producto->tipo_venta,
                    'categoria' =>
                        $producto->categoriaRelacion?->nombre
                        ?? $producto->categoria
                        ?? 'Sin categoría',
                    'marca' => $producto->marca,
                    'stock' => (float) $producto->stock,
                    'precio_compra' => (float) $producto->costo_compra,
                ];
            });

        return response()->json($productos);
    }

    public function searchProducts(Request $request)
    {
        $branchId = $this->activeBranchId();

        $search = trim(
            (string) $request->input('search', '')
        );

        if ($search === '') {
            return response()->json([]);
        }

        $productos = Product::with([
            'categoriaRelacion',
        ])
            ->where('sucursal_id', $branchId)
            ->where('activo', true)
            ->where(function ($query) use ($search) {
                $query->where(
                    'nombre',
                    'like',
                    '%' . $search . '%'
                )
                ->orWhere(
                    'codigo',
                    'like',
                    '%' . $search . '%'
                )
                ->orWhere(
                    'marca',
                    'like',
                    '%' . $search . '%'
                );
            })
            ->orderBy('nombre')
            ->limit(20)
            ->get()
            ->map(function ($producto) {
                return [
                    'id' => $producto->id,
                    'nombre' => $producto->nombre,
                    'codigo' => $producto->codigo,
                    'tipo' => $producto->tipo_venta,
                    'categoria' =>
                        $producto->categoriaRelacion?->nombre
                        ?? $producto->categoria
                        ?? 'Sin categoría',
                    'marca' => $producto->marca,
                    'stock' => (float) $producto->stock,
                    'precio_compra' => (float) $producto->costo_compra,
                ];
            });

        return response()->json($productos);
    }

    public function store(Request $request)
    {
        $branchId = $this->activeBranchId();

        $validated = $request->validate([
            'supplier_id' => [
                'required',
                'integer',
                'exists:suppliers,id',
            ],

            'folio' => [
                'nullable',
                'string',
                'max:100',
            ],

            'fecha_compra' => [
                'required',
                'date',
            ],

            'costo_envio' => [
                'required',
                'numeric',
                'min:0',
            ],

            'nota' => [
                'nullable',
                'string',
            ],

            'productos' => [
                'required',
                'array',
                'min:1',
            ],

            'productos.*.product_id' => [
                'required',
                'integer',
                'exists:products,id',
            ],

            'productos.*.cantidad' => [
                'required',
                'numeric',
                'gt:0',
            ],

            'productos.*.precio_compra' => [
                'required',
                'numeric',
                'min:0',
            ],
        ]);

        $proveedor = Supplier::where('id', $validated['supplier_id'])
            ->where('sucursal_id', $branchId)
            ->first();

        abort_unless(
            $proveedor,
            422,
            'El proveedor seleccionado no pertenece a la sucursal activa.'
        );

        $productosIds = collect($validated['productos'])
            ->pluck('product_id')
            ->unique()
            ->values();

        $productos = Product::whereIn('id', $productosIds)
            ->where('sucursal_id', $branchId)
            ->where('activo', true)
            ->get()
            ->keyBy('id');

        if ($productos->count() !== $productosIds->count()) {
            abort(
                422,
                'Uno o más productos no pertenecen a la sucursal activa.'
            );
        }

        DB::transaction(function () use (
            $validated,
            $branchId,
            $productos
        ) {
            $subtotal = 0;

            foreach ($validated['productos'] as $item) {
                $cantidad = (float) $item['cantidad'];
                $precioCompra = (float) $item['precio_compra'];

                $subtotal += $cantidad * $precioCompra;
            }

            $costoEnvio = (float) $validated['costo_envio'];
            $total = $subtotal + $costoEnvio;

            $purchase = Purchase::create([
                'sucursal_id' => $branchId,
                'supplier_id' => $validated['supplier_id'],
                'user_id' => auth()->id(),
                'folio' => $validated['folio'] ?? null,
                'fecha_compra' => $validated['fecha_compra'],
                'costo_envio' => $costoEnvio,
                'subtotal' => $subtotal,
                'total' => $total,
                'nota' => $validated['nota'] ?? null,
            ]);

            foreach ($validated['productos'] as $item) {
                $cantidad = (float) $item['cantidad'];
                $precioCompra = (float) $item['precio_compra'];

                $detalleSubtotal =
                    $cantidad * $precioCompra;

                PurchaseDetail::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $item['product_id'],
                    'cantidad' => $cantidad,
                    'precio_compra' => $precioCompra,
                    'subtotal' => $detalleSubtotal,
                ]);

                $producto = $productos->get(
                    $item['product_id']
                );

                $producto->increment(
                    'stock',
                    $cantidad
                );

                $producto->update([
                    'costo_compra' => $precioCompra,
                ]);
            }
        });

        return redirect()
            ->route('purchases.index')
            ->with(
                'success',
                'La compra se registró correctamente y el inventario fue actualizado.'
            );
    }

    /**
     * Mostrar detalle.
     */
    public function show(Purchase $purchase)
    {
        $this->ensureBelongsToActiveBranch($purchase);

        $purchase->load([
            'sucursal',
            'proveedor',
            'usuario',
            'detalles.producto',
        ]);

        return view(
            'admin.compras.show',
            compact('purchase')
        );
    }

    /**
     * Mostrar formulario de edición.
     */
    public function edit(Purchase $purchase)
    {
        $this->ensureBelongsToActiveBranch($purchase);

        $branchId = $this->activeBranchId();

        $purchase->load([
            'detalles.producto',
            'proveedor',
            'sucursal',
        ]);

        $proveedores = Supplier::where(
            'sucursal_id',
            $branchId
        )
            ->orderBy('nombre')
            ->get();

        $productos = Product::with([
            'categoriaRelacion',
        ])
            ->where('sucursal_id', $branchId)
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view(
            'admin.compras.edit',
            compact(
                'purchase',
                'proveedores',
                'productos'
            )
        );
    }

    /**
     * Actualizar una compra.
     *
     * Primero revierte el movimiento de inventario
     * de la compra anterior y después aplica
     * los nuevos productos.
     */
    public function update(
        Request $request,
        Purchase $purchase
    ) {
        $this->ensureBelongsToActiveBranch($purchase);

        $branchId = $this->activeBranchId();

        $validated = $request->validate([
            'supplier_id' => [
                'required',
                'integer',
                'exists:suppliers,id',
            ],

            'folio' => [
                'nullable',
                'string',
                'max:100',
            ],

            'fecha_compra' => [
                'required',
                'date',
            ],

            'costo_envio' => [
                'required',
                'numeric',
                'min:0',
            ],

            'nota' => [
                'nullable',
                'string',
            ],

            'productos' => [
                'required',
                'array',
                'min:1',
            ],

            'productos.*.product_id' => [
                'required',
                'integer',
                'exists:products,id',
            ],

            'productos.*.cantidad' => [
                'required',
                'numeric',
                'gt:0',
            ],

            'productos.*.precio_compra' => [
                'required',
                'numeric',
                'min:0',
            ],
        ]);

        $proveedor = Supplier::where(
            'id',
            $validated['supplier_id']
        )
            ->where(
                'sucursal_id',
                $branchId
            )
            ->first();

        abort_unless(
            $proveedor,
            422,
            'El proveedor seleccionado no pertenece a la sucursal activa.'
        );

        $productosIds = collect(
            $validated['productos']
        )
            ->pluck('product_id')
            ->unique()
            ->values();

        $productos = Product::whereIn(
            'id',
            $productosIds
        )
            ->where(
                'sucursal_id',
                $branchId
            )
            ->where(
                'activo',
                true
            )
            ->get()
            ->keyBy('id');

        if (
            $productos->count()
            !== $productosIds->count()
        ) {
            abort(
                422,
                'Uno o más productos no pertenecen a la sucursal activa.'
            );
        }

        DB::transaction(function () use (
            $purchase,
            $validated,
            $productos
        ) {
            /**
             * Revertir inventario anterior.
             */
            $purchase->load('detalles');

            foreach ($purchase->detalles as $detalle) {
                $productoAnterior = Product::find(
                    $detalle->product_id
                );

                if ($productoAnterior) {
                    $productoAnterior->decrement(
                        'stock',
                        (float) $detalle->cantidad
                    );
                }
            }

            /**
             * Eliminar detalles anteriores.
             */
            $purchase->detalles()->delete();

            $subtotal = 0;

            foreach ($validated['productos'] as $item) {
                $cantidad = (float) $item['cantidad'];
                $precioCompra =
                    (float) $item['precio_compra'];

                $subtotal +=
                    $cantidad *
                    $precioCompra;
            }

            $costoEnvio =
                (float) $validated['costo_envio'];

            $total =
                $subtotal +
                $costoEnvio;

            /**
             * Actualizar compra.
             */
            $purchase->update([
                'supplier_id' =>
                    $validated['supplier_id'],

                'folio' =>
                    $validated['folio'] ?? null,

                'fecha_compra' =>
                    $validated['fecha_compra'],

                'costo_envio' =>
                    $costoEnvio,

                'subtotal' =>
                    $subtotal,

                'total' =>
                    $total,

                'nota' =>
                    $validated['nota'] ?? null,
            ]);

            /**
             * Aplicar nueva compra.
             */
            foreach ($validated['productos'] as $item) {
                $cantidad =
                    (float) $item['cantidad'];

                $precioCompra =
                    (float) $item['precio_compra'];

                PurchaseDetail::create([
                    'purchase_id' =>
                        $purchase->id,

                    'product_id' =>
                        $item['product_id'],

                    'cantidad' =>
                        $cantidad,

                    'precio_compra' =>
                        $precioCompra,

                    'subtotal' =>
                        $cantidad *
                        $precioCompra,
                ]);

                $producto =
                    $productos->get(
                        $item['product_id']
                    );

                $producto->increment(
                    'stock',
                    $cantidad
                );

                $producto->update([
                    'costo_compra' =>
                        $precioCompra,
                ]);
            }
        });

        return redirect()
            ->route(
                'purchases.show',
                $purchase
            )
            ->with(
                'success',
                'La compra se actualizó correctamente y el inventario fue ajustado.'
            );
    }

    /**
     * Eliminar una compra.
     *
     * Al eliminarla se revierte el inventario.
     */
    public function destroy(Purchase $purchase)
    {
        $this->ensureBelongsToActiveBranch($purchase);

        DB::transaction(function () use ($purchase) {
            $purchase->load('detalles');

            foreach ($purchase->detalles as $detalle) {
                $producto = Product::find(
                    $detalle->product_id
                );

                if ($producto) {
                    $producto->decrement(
                        'stock',
                        (float) $detalle->cantidad
                    );
                }
            }

            $purchase->delete();
        });

        return redirect()
            ->route('purchases.index')
            ->with(
                'success',
                'La compra fue eliminada y el inventario fue ajustado.'
            );
    }

    /**
     * Exportar PDF.
     */
    public function exportPdf(Request $request)
{
    $compras = $this->purchasesQuery($request)
        ->latest('fecha_compra')
        ->latest('id')
        ->get();

    $pdf = Pdf::loadView(
        'admin.compras.pdf',
        compact('compras')
    );

    $pdf->setPaper('letter', 'landscape');

    return $pdf->download(
        'compras-' . now()->format('Y-m-d') . '.pdf'
    );
}
    /**
     * Imprimir compras.
     */
    public function print(Request $request)
    {
        $compras = $this->purchasesQuery($request)
            ->latest('fecha_compra')
            ->latest('id')
            ->get();

        return view(
            'admin.compras.print',
            compact('compras')
        );
    }
}