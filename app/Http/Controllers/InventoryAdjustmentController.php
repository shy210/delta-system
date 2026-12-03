<?php

namespace App\Http\Controllers;

use App\Exports\InventoryAdjustmentExport;
use App\Models\Branch;
use App\Models\InventoryAdjustment;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class InventoryAdjustmentController extends Controller
{
    /**
     * Obtiene la sucursal activa y verifica
     * que el usuario tenga acceso a ella.
     */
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

        if (!$hasAccess) {
            abort(403, 'No tienes acceso a la sucursal activa.');
        }

        return (int) $branchId;
    }

    /**
     * Obtiene la sucursal activa completa.
     */
    private function activeBranch(): Branch
    {
        $branchId = $this->activeBranchId();

        return auth()->user()
            ->branches()
            ->where('branches.id', $branchId)
            ->firstOrFail();
    }

    /**
     * Verifica que el ajuste pertenezca
     * a la sucursal activa mediante su producto.
     */
    private function ensureBelongsToActiveBranch(
        InventoryAdjustment $inventoryAdjustment
    ): void {
        $branchId = $this->activeBranchId();

        $inventoryAdjustment->loadMissing('producto');

        if (
            !$inventoryAdjustment->producto ||
            (int) $inventoryAdjustment->producto->sucursal_id !== $branchId
        ) {
            abort(404);
        }
    }

    /**
     * Lista los ajustes de la sucursal activa.
     */
    public function index(Request $request)
    {
        $branchId = $this->activeBranchId();
        $activeBranch = $this->activeBranch();

        $search = $request->input('search');

        $adjustments = $this->adjustmentsQuery($search, $branchId)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'inventory_adjustments.index',
            compact(
                'adjustments',
                'search',
                'activeBranch'
            )
        );
    }

    /**
     * Formulario para crear un ajuste.
     */
    public function create()
    {
        $branchId = $this->activeBranchId();
        $activeBranch = $this->activeBranch();

        $products = Product::query()
            ->where('sucursal_id', $branchId)
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view(
            'inventory_adjustments.create',
            compact(
                'products',
                'activeBranch'
            )
        );
    }

    /**
     * Guarda un nuevo ajuste como pendiente.
     */
    public function store(Request $request)
    {
        $branchId = $this->activeBranchId();

        $validated = $request->validate([
            'tipo' => [
                'required',
                'in:entrada,salida',
            ],

            'descripcion' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'product_id' => [
                'required',
                'integer',
                'exists:products,id',
            ],

            'cantidad' => [
                'required',
                'numeric',
                'min:0.01',
            ],

            'codigo_barras' => [
                'nullable',
                'string',
                'max:255',
            ],
        ], [
            'tipo.required' => 'Selecciona el tipo de ajuste.',
            'tipo.in' => 'El tipo de ajuste no es válido.',

            'product_id.required' => 'Selecciona un producto.',
            'product_id.integer' => 'El producto seleccionado no es válido.',
            'product_id.exists' => 'El producto seleccionado no existe.',

            'cantidad.required' => 'Ingresa la cantidad.',
            'cantidad.numeric' => 'La cantidad debe ser numérica.',
            'cantidad.min' => 'La cantidad debe ser mayor a cero.',
        ]);

        /*
         * IMPORTANTE:
         * El producto se busca únicamente dentro
         * de la sucursal activa.
         *
         * Esto evita que alguien manipule manualmente
         * un product_id perteneciente a otra sucursal.
         */
        $product = Product::query()
            ->where('sucursal_id', $branchId)
            ->where('activo', true)
            ->findOrFail($validated['product_id']);

        InventoryAdjustment::create([
            'tipo' => $validated['tipo'],
            'descripcion' => $validated['descripcion'] ?? null,
            'product_id' => $product->id,
            'cantidad' => $validated['cantidad'],
            'codigo_barras' => $product->codigo,
            'estatus' => 'pendiente',
            'usuario_registro_id' => auth()->id(),
        ]);

        return redirect()
            ->route('inventory-adjustments.index')
            ->with(
                'success',
                'Ajuste creado correctamente y enviado a aprobación.'
            );
    }

    /**
     * Muestra el detalle de un ajuste.
     */
    public function show(InventoryAdjustment $inventoryAdjustment)
    {
        $this->ensureBelongsToActiveBranch($inventoryAdjustment);

        $activeBranch = $this->activeBranch();

        $inventoryAdjustment->load([
            'producto.sucursal',
            'usuarioRegistro',
            'usuarioAprobo',
        ]);

        return view(
            'inventory_adjustments.show',
            compact(
                'inventoryAdjustment',
                'activeBranch'
            )
        );
    }

    /**
     * Aprueba un ajuste y actualiza el stock.
     */
    public function approve(
        InventoryAdjustment $inventoryAdjustment
    ) {
        $this->ensureBelongsToActiveBranch($inventoryAdjustment);

        if ($inventoryAdjustment->estatus !== 'pendiente') {
            return back()->with(
                'error',
                'Este ajuste ya fue procesado anteriormente.'
            );
        }

        $branchId = $this->activeBranchId();

        DB::transaction(function () use (
            $inventoryAdjustment,
            $branchId
        ) {
            /*
             * Bloqueamos el ajuste para evitar
             * aprobaciones simultáneas.
             */
            $adjustment = InventoryAdjustment::query()
                ->lockForUpdate()
                ->findOrFail($inventoryAdjustment->id);

            if ($adjustment->estatus !== 'pendiente') {
                throw ValidationException::withMessages([
                    'adjustment' => 'Este ajuste ya fue procesado.',
                ]);
            }

            /*
             * Bloqueamos el producto para evitar
             * modificaciones simultáneas de stock.
             */
            $product = Product::query()
                ->lockForUpdate()
                ->findOrFail($adjustment->product_id);

            /*
             * Seguridad adicional:
             * verificamos nuevamente la sucursal.
             */
            if ((int) $product->sucursal_id !== $branchId) {
                throw ValidationException::withMessages([
                    'adjustment' => 'El producto no pertenece a la sucursal activa.',
                ]);
            }

            $cantidad = (float) $adjustment->cantidad;
            $stockActual = (float) $product->stock;

            /*
             * Una salida nunca puede dejar
             * el inventario por debajo de cero.
             */
            if (
                $adjustment->tipo === 'salida' &&
                $cantidad > $stockActual
            ) {
                throw ValidationException::withMessages([
                    'adjustment' => 'No hay existencia suficiente para aprobar esta salida.',
                ]);
            }

            if ($adjustment->tipo === 'entrada') {
                $product->stock = $stockActual + $cantidad;
            } else {
                $product->stock = $stockActual - $cantidad;
            }

            $product->save();

            /*
             * Marcamos el ajuste como aprobado.
             */
            $adjustment->update([
                'estatus' => 'aprobado',
                'usuario_aprobo_id' => auth()->id(),
                'fecha_aprobacion' => now(),
            ]);
        });

        return back()->with(
            'success',
            'Ajuste aprobado correctamente y la existencia fue actualizada.'
        );
    }

    /**
     * Rechaza un ajuste pendiente.
     */
    public function reject(
        InventoryAdjustment $inventoryAdjustment
    ) {
        $this->ensureBelongsToActiveBranch($inventoryAdjustment);

        if ($inventoryAdjustment->estatus !== 'pendiente') {
            return back()->with(
                'error',
                'Este ajuste ya fue procesado anteriormente.'
            );
        }

        $inventoryAdjustment->update([
            'estatus' => 'rechazado',
            'usuario_aprobo_id' => auth()->id(),
            'fecha_aprobacion' => now(),
        ]);

        return back()->with(
            'success',
            'Ajuste rechazado correctamente.'
        );
    }

    /**
     * Elimina un ajuste que todavía no ha sido aprobado.
     */
    public function destroy(
        InventoryAdjustment $inventoryAdjustment
    ) {
        $this->ensureBelongsToActiveBranch($inventoryAdjustment);

        if ($inventoryAdjustment->estatus === 'aprobado') {
            return back()->with(
                'error',
                'No puedes eliminar un ajuste que ya fue aprobado.'
            );
        }

        $inventoryAdjustment->delete();

        return redirect()
            ->route('inventory-adjustments.index')
            ->with(
                'success',
                'Ajuste eliminado correctamente.'
            );
    }

    /**
     * Exportación a Excel.
     */
    public function exportExcel(Request $request)
    {
        $branchId = $this->activeBranchId();

        return Excel::download(
            new InventoryAdjustmentExport(
                $request->input('search'),
                $branchId
            ),
            'ajustes-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    /**
     * Exportación a PDF.
     */
    public function exportPdf(Request $request)
    {
        $branchId = $this->activeBranchId();
        $activeBranch = $this->activeBranch();

        $search = $request->input('search');

        $adjustments = $this->adjustmentsQuery(
            $search,
            $branchId
        )
            ->latest()
            ->get();

        $pdf = Pdf::loadView(
            'inventory_adjustments.export-pdf',
            compact(
                'adjustments',
                'search',
                'activeBranch'
            )
        )->setPaper(
            'letter',
            'landscape'
        );

        return $pdf->download(
            'ajustes-' . now()->format('Y-m-d') . '.pdf'
        );
    }

    /**
     * Query reutilizable para obtener
     * únicamente los ajustes de una sucursal.
     */
    private function adjustmentsQuery(
        ?string $search = null,
        ?int $branchId = null
    ) {
        $branchId ??= $this->activeBranchId();

        return InventoryAdjustment::query()
            ->whereHas('producto', function ($query) use ($branchId) {
                $query->where(
                    'sucursal_id',
                    $branchId
                );
            })
            ->with([
                'producto',
                'usuarioRegistro',
                'usuarioAprobo',
            ])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {

                    $q->where(
                        'tipo',
                        'like',
                        "%{$search}%"
                    )
                        ->orWhere(
                            'descripcion',
                            'like',
                            "%{$search}%"
                        )
                        ->orWhere(
                            'codigo_barras',
                            'like',
                            "%{$search}%"
                        )
                        ->orWhere(
                            'estatus',
                            'like',
                            "%{$search}%"
                        )
                        ->orWhereHas(
                            'producto',
                            function ($productQuery) use ($search) {
                                $productQuery
                                    ->where(
                                        'nombre',
                                        'like',
                                        "%{$search}%"
                                    )
                                    ->orWhere(
                                        'codigo',
                                        'like',
                                        "%{$search}%"
                                    );
                            }
                        )
                        ->orWhereHas(
                            'usuarioRegistro',
                            function ($userQuery) use ($search) {
                                $userQuery->where(
                                    'name',
                                    'like',
                                    "%{$search}%"
                                );
                            }
                        );
                });
            });
    }
}