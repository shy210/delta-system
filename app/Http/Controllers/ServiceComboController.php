<?php

namespace App\Http\Controllers;

use App\Exports\ServiceComboExport;
use App\Models\Branch;
use App\Models\Product;
use App\Models\ServiceCombo;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class ServiceComboController extends Controller
{
    /**
     * Obtener la sucursal activa y comprobar que el usuario tenga acceso.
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
     * Obtener la sucursal activa.
     */
    private function activeBranch(): Branch
    {
        return Branch::findOrFail(
            $this->activeBranchId()
        );
    }

    /**
     * Comprobar que el combo pertenezca a la sucursal activa.
     */
    private function ensureBelongsToActiveBranch(
        ServiceCombo $serviceCombo
    ): void {
        $branchId = $this->activeBranchId();

        if ((int) $serviceCombo->sucursal_id !== $branchId) {
            abort(404);
        }
    }

    /**
     * Comprobar que todos los productos pertenezcan
     * a la sucursal activa.
     */
    private function validateProductsBelongToBranch(
        array $products,
        int $branchId
    ): void {
        $productIds = collect($products)
            ->pluck('product_id')
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        if ($productIds->isEmpty()) {
            return;
        }

        $validProductsCount = Product::query()
            ->where('sucursal_id', $branchId)
            ->whereIn('id', $productIds)
            ->count();

        if ($validProductsCount !== $productIds->count()) {
            abort(
                403,
                'Uno o más productos seleccionados no pertenecen a la sucursal activa.'
            );
        }
    }

    /**
     * Listar servicios combo.
     */
    public function index(Request $request)
    {
        $branchId = $this->activeBranchId();
        $activeBranch = $this->activeBranch();

        $search = trim(
            $request->input('search', '')
        );

        $serviceCombos = ServiceCombo::query()
            ->with('productos.producto')
            ->where('sucursal_id', $branchId)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where(
                        'codigo',
                        'like',
                        '%' . $search . '%'
                    )
                    ->orWhere(
                        'nombre',
                        'like',
                        '%' . $search . '%'
                    )
                    ->orWhere(
                        'descripcion',
                        'like',
                        '%' . $search . '%'
                    );
                });
            })
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view(
            'service-combos.index',
            compact(
                'serviceCombos',
                'search',
                'activeBranch'
            )
        );
    }

    /**
     * Mostrar formulario para crear un servicio combo.
     */
    public function create()
    {
        $branchId = $this->activeBranchId();
        $activeBranch = $this->activeBranch();

        $products = Product::query()
            ->where('sucursal_id', $branchId)
            ->orderBy('nombre')
            ->get();

        return view(
            'service-combos.create',
            compact(
                'products',
                'activeBranch'
            )
        );
    }

    /**
     * Guardar un nuevo servicio combo.
     */
    public function store(Request $request)
    {
        $branchId = $this->activeBranchId();

        $validated = $request->validate([
            'codigo' => [
                'required',
                'string',
                'max:255',
                'unique:service_combos,codigo',
            ],

            'nombre' => [
                'required',
                'string',
                'max:255',
            ],

            'descripcion' => [
                'nullable',
                'string',
            ],

            'precio_venta' => [
                'required',
                'numeric',
                'min:0',
            ],

            'activo' => [
                'required',
                'boolean',
            ],

            'productos' => [
                'required',
                'array',
                'min:1',
            ],

            'productos.*.product_id' => [
                'required',
                'integer',
                'distinct',
                'exists:products,id',
            ],

            'productos.*.cantidad' => [
                'required',
                'numeric',
                'min:0.01',
            ],
        ], [
            'codigo.required' =>
                'El código del servicio es obligatorio.',

            'codigo.unique' =>
                'El código del servicio ya está registrado.',

            'nombre.required' =>
                'El nombre del servicio es obligatorio.',

            'precio_venta.required' =>
                'El precio de venta es obligatorio.',

            'precio_venta.numeric' =>
                'El precio de venta debe ser numérico.',

            'precio_venta.min' =>
                'El precio de venta no puede ser negativo.',

            'productos.required' =>
                'Debes agregar al menos un producto.',

            'productos.min' =>
                'Debes agregar al menos un producto.',

            'productos.*.product_id.required' =>
                'Selecciona un producto.',

            'productos.*.product_id.exists' =>
                'El producto seleccionado no existe.',

            'productos.*.product_id.distinct' =>
                'No puedes repetir un producto dentro del mismo servicio.',

            'productos.*.cantidad.required' =>
                'Indica la cantidad del producto.',

            'productos.*.cantidad.numeric' =>
                'La cantidad debe ser numérica.',

            'productos.*.cantidad.min' =>
                'La cantidad debe ser mayor que cero.',
        ]);

        $this->validateProductsBelongToBranch(
            $validated['productos'],
            $branchId
        );

        /*
        |--------------------------------------------------------------------------
        | Estado del combo
        |--------------------------------------------------------------------------
        */

        $activo = $request->boolean('activo');

        /*
        |--------------------------------------------------------------------------
        | Crear combo
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use (
            $validated,
            $branchId,
            $activo
        ) {
            $productIds = collect($validated['productos'])
                ->pluck('product_id')
                ->map(fn ($id) => (int) $id);

            $products = Product::query()
                ->where('sucursal_id', $branchId)
                ->whereIn('id', $productIds)
                ->get()
                ->keyBy('id');

            $costoTotal = 0;

            foreach ($validated['productos'] as $item) {
                $product = $products->get(
                    (int) $item['product_id']
                );

                $costo = (float) (
                    $product->costo_compra ?? 0
                );

                $cantidad = (float) $item['cantidad'];

                $costoTotal += $costo * $cantidad;
            }

            $precioVenta = (float) $validated['precio_venta'];

            $ganancia = $precioVenta - $costoTotal;

            $serviceCombo = ServiceCombo::create([
                'sucursal_id' => $branchId,
                'codigo' => $validated['codigo'],
                'nombre' => $validated['nombre'],
                'descripcion' =>
                    $validated['descripcion'] ?? null,
                'precio_venta' => $precioVenta,
                'costo_total' => $costoTotal,
                'ganancia' => $ganancia,
                'activo' => $activo,
            ]);

            foreach ($validated['productos'] as $item) {
                $serviceCombo->productos()->create([
                    'product_id' => $item['product_id'],
                    'cantidad' => $item['cantidad'],
                ]);
            }
        });

        return redirect()
            ->route('service-combos.index')
            ->with(
                'success',
                'Servicio combo creado correctamente.'
            );
    }

    /**
     * Mostrar un servicio combo.
     */
    public function show(ServiceCombo $serviceCombo)
    {
        $this->ensureBelongsToActiveBranch(
            $serviceCombo
        );

        $serviceCombo->load([
            'sucursal',
            'productos.producto',
        ]);

        return view(
            'service-combos.show',
            compact('serviceCombo')
        );
    }

    /**
     * Mostrar formulario para editar un servicio combo.
     */
    public function edit(ServiceCombo $serviceCombo)
    {
        $this->ensureBelongsToActiveBranch(
            $serviceCombo
        );

        $branchId = $this->activeBranchId();
        $activeBranch = $this->activeBranch();

        $serviceCombo->load(
            'productos.producto'
        );

        $products = Product::query()
            ->where('sucursal_id', $branchId)
            ->orderBy('nombre')
            ->get();

        return view(
            'service-combos.edit',
            compact(
                'serviceCombo',
                'products',
                'activeBranch'
            )
        );
    }

    /**
     * Actualizar un servicio combo.
     */
    public function update(
        Request $request,
        ServiceCombo $serviceCombo
    ) {
        $this->ensureBelongsToActiveBranch(
            $serviceCombo
        );

        $branchId = $this->activeBranchId();

        $validated = $request->validate([
            'codigo' => [
                'required',
                'string',
                'max:255',
                Rule::unique(
                    'service_combos',
                    'codigo'
                )->ignore($serviceCombo->id),
            ],

            'nombre' => [
                'required',
                'string',
                'max:255',
            ],

            'descripcion' => [
                'nullable',
                'string',
            ],

            'precio_venta' => [
                'required',
                'numeric',
                'min:0',
            ],

            'activo' => [
                'required',
                'boolean',
            ],

            'productos' => [
                'required',
                'array',
                'min:1',
            ],

            'productos.*.product_id' => [
                'required',
                'integer',
                'distinct',
                'exists:products,id',
            ],

            'productos.*.cantidad' => [
                'required',
                'numeric',
                'min:0.01',
            ],
        ], [
            'codigo.required' =>
                'El código del servicio es obligatorio.',

            'codigo.unique' =>
                'El código del servicio ya está registrado.',

            'nombre.required' =>
                'El nombre del servicio es obligatorio.',

            'precio_venta.required' =>
                'El precio de venta es obligatorio.',

            'precio_venta.numeric' =>
                'El precio de venta debe ser numérico.',

            'precio_venta.min' =>
                'El precio de venta no puede ser negativo.',

            'productos.required' =>
                'Debes agregar al menos un producto.',

            'productos.min' =>
                'Debes agregar al menos un producto.',

            'productos.*.product_id.required' =>
                'Selecciona un producto.',

            'productos.*.product_id.exists' =>
                'El producto seleccionado no existe.',

            'productos.*.product_id.distinct' =>
                'No puedes repetir un producto dentro del mismo servicio.',

            'productos.*.cantidad.required' =>
                'Indica la cantidad del producto.',

            'productos.*.cantidad.numeric' =>
                'La cantidad debe ser numérica.',

            'productos.*.cantidad.min' =>
                'La cantidad debe ser mayor que cero.',
        ]);

        $this->validateProductsBelongToBranch(
            $validated['productos'],
            $branchId
        );

        /*
        |--------------------------------------------------------------------------
        | Estado del combo
        |--------------------------------------------------------------------------
        */

        $activo = $request->boolean('activo');

        /*
        |--------------------------------------------------------------------------
        | Actualizar combo
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use (
            $validated,
            $serviceCombo,
            $branchId,
            $activo
        ) {
            $productIds = collect($validated['productos'])
                ->pluck('product_id')
                ->map(fn ($id) => (int) $id);

            $products = Product::query()
                ->where('sucursal_id', $branchId)
                ->whereIn('id', $productIds)
                ->get()
                ->keyBy('id');

            $costoTotal = 0;

            foreach ($validated['productos'] as $item) {
                $product = $products->get(
                    (int) $item['product_id']
                );

                $costo = (float) (
                    $product->costo_compra ?? 0
                );

                $cantidad = (float) $item['cantidad'];

                $costoTotal += $costo * $cantidad;
            }

            $precioVenta = (float) $validated['precio_venta'];

            $ganancia = $precioVenta - $costoTotal;

            $serviceCombo->update([
                'sucursal_id' => $branchId,
                'codigo' => $validated['codigo'],
                'nombre' => $validated['nombre'],
                'descripcion' =>
                    $validated['descripcion'] ?? null,
                'precio_venta' => $precioVenta,
                'costo_total' => $costoTotal,
                'ganancia' => $ganancia,
                'activo' => $activo,
            ]);

            /*
            |--------------------------------------------------------------------------
            | Reemplazar productos del combo
            |--------------------------------------------------------------------------
            */

            $serviceCombo->productos()->delete();

            foreach ($validated['productos'] as $item) {
                $serviceCombo->productos()->create([
                    'product_id' => $item['product_id'],
                    'cantidad' => $item['cantidad'],
                ]);
            }
        });

        return redirect()
            ->route('service-combos.index')
            ->with(
                'success',
                'Servicio combo actualizado correctamente.'
            );
    }

    /**
     * Eliminar un servicio combo.
     */
    public function destroy(ServiceCombo $serviceCombo)
    {
        $this->ensureBelongsToActiveBranch(
            $serviceCombo
        );

        $serviceCombo->delete();

        return redirect()
            ->route('service-combos.index')
            ->with(
                'success',
                'Servicio combo eliminado correctamente.'
            );
    }

    /**
     * Exportar servicios combo a Excel.
     */
    public function exportExcel(Request $request)
    {
        $branchId = $this->activeBranchId();

        $search = trim(
            $request->input('search', '')
        );

        return Excel::download(
            new ServiceComboExport(
                $search,
                $branchId
            ),
            'servicios-combo.xlsx'
        );
    }

    /**
     * Exportar servicios combo a PDF.
     */
    public function exportPdf(Request $request)
    {
        $branchId = $this->activeBranchId();
        $activeBranch = $this->activeBranch();

        $search = trim(
            $request->input('search', '')
        );

        $serviceCombos = ServiceCombo::query()
            ->with('productos.producto')
            ->where('sucursal_id', $branchId)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where(
                        'codigo',
                        'like',
                        '%' . $search . '%'
                    )
                    ->orWhere(
                        'nombre',
                        'like',
                        '%' . $search . '%'
                    )
                    ->orWhere(
                        'descripcion',
                        'like',
                        '%' . $search . '%'
                    );
                });
            })
            ->orderBy('nombre')
            ->get();

        $pdf = Pdf::loadView(
            'service-combos.export-pdf',
            compact(
                'serviceCombos',
                'search',
                'activeBranch'
            )
        );

        $pdf->setPaper(
            'a4',
            'landscape'
        );

        return $pdf->download(
            'servicios-combo.pdf'
        );
    }
}