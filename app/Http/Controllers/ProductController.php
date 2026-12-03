<?php

namespace App\Http\Controllers;

use App\Exports\ProductExport;
use App\Models\Branch;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductSeries;
use App\Models\Supplier;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class ProductController extends Controller
{
    /**
     * Obtener la sucursal activa y comprobar
     * que el usuario tenga acceso a ella.
     */
    private function activeBranch(Request $request): Branch
    {
        $branchId = session('sucursal_activa_id');

        if (!$branchId) {
            abort(
                403,
                'No hay una sucursal activa. Selecciona una sucursal antes de continuar.'
            );
        }

        $branch = $request->user()
            ->branches()
            ->where('branches.id', $branchId)
            ->first();

        if (!$branch) {
            abort(403, 'No tienes acceso a la sucursal activa.');
        }

        return $branch;
    }

    /**
     * Comprobar que el producto pertenece
     * a la sucursal activa.
     */
    private function ensureProductBelongsToBranch(
        Product $product,
        Branch $branch
    ): void {
        if ((int) $product->sucursal_id !== (int) $branch->id) {
            abort(404);
        }
    }

    /**
     * Mostrar únicamente los productos
     * de la sucursal activa.
     */
    public function index(Request $request): View
    {
        $branch = $this->activeBranch($request);
        $search = $request->input('search', '');

        $products = Product::query()
            ->where('sucursal_id', $branch->id)
            ->with([
                'proveedor',
                'categoriaRelacion',
                'subcategoria',
                'sucursal',
                'series',
            ])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('codigo', 'like', "%{$search}%")
                        ->orWhere('nombre', 'like', "%{$search}%")
                        ->orWhere('marca', 'like', "%{$search}%")
                        ->orWhere('categoria', 'like', "%{$search}%")
                        ->orWhere('referencia', 'like', "%{$search}%")
                        ->orWhereHas('proveedor', function ($supplierQuery) use ($search) {
                            $supplierQuery->where(
                                'nombre',
                                'like',
                                "%{$search}%"
                            );
                        })
                        ->orWhereHas('categoriaRelacion', function ($categoryQuery) use ($search) {
                            $categoryQuery->where(
                                'nombre',
                                'like',
                                "%{$search}%"
                            );
                        });
                });
            })
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('products.index', [
            'products' => $products,
            'search' => $search,
            'activeBranch' => $branch,
        ]);
    }

    /**
     * Exportar productos de la sucursal activa a Excel.
     */
    public function exportExcel(Request $request)
    {
        $branch = $this->activeBranch($request);

        return Excel::download(
            new ProductExport($branch->id),
            'productos-' .
                $branch->nombre .
                '-' .
                now()->format('Y-m-d') .
                '.xlsx'
        );
    }

    /**
     * Mostrar formulario para crear producto.
     */
    public function create(Request $request): View
    {
        $branch = $this->activeBranch($request);

        /*
         * Solamente mostramos proveedores
         * de la sucursal activa.
         */
        $suppliers = Supplier::query()
            ->where('sucursal_id', $branch->id)
            ->orderBy('nombre')
            ->get();

        /*
         * Las categorías son globales.
         */
        $categories = Category::query()
            ->where('tipo', 'padre')
            ->orderBy('nombre')
            ->get();

        $subcategories = Category::query()
            ->where('tipo', 'hija')
            ->orderBy('nombre')
            ->get();

        return view('products.create', [
            'suppliers' => $suppliers,
            'categories' => $categories,
            'subcategories' => $subcategories,
            'activeBranch' => $branch,
        ]);
    }

    /**
     * Guardar nuevo producto en la sucursal activa.
     */
    public function store(Request $request): RedirectResponse
    {
        $branch = $this->activeBranch($request);

        $validated = $this->validateProduct($request);

        /*
         * La sucursal nunca viene del formulario.
         * Siempre se asigna desde la sucursal activa.
         */
        $validated['sucursal_id'] = $branch->id;

        /*
         * Comprobar que el proveedor seleccionado
         * pertenece a la sucursal activa.
         */
        if (!empty($validated['supplier_id'])) {
            $supplierBelongsToBranch = Supplier::query()
                ->where('id', $validated['supplier_id'])
                ->where('sucursal_id', $branch->id)
                ->exists();

            if (!$supplierBelongsToBranch) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'supplier_id' =>
                            'El proveedor seleccionado no pertenece a la sucursal activa.',
                    ]);
            }
        }

        $series = $request->input('series', []);

        if ($validated['maneja_series']) {
            $request->validate(
                [
                    'series' => [
                        'required',
                        'array',
                        'min:1',
                    ],
                    'series.*.serie' => [
                        'required',
                        'string',
                        'max:255',
                        'distinct',
                    ],
                ],
                [
                    'series.required' => 'Debes agregar al menos una serie.',
                    'series.array' => 'El formato de las series no es válido.',
                    'series.min' => 'Debes agregar al menos una serie.',
                    'series.*.serie.required' => 'El número de serie es obligatorio.',
                    'series.*.serie.max' => 'El número de serie no puede superar los 255 caracteres.',
                    'series.*.serie.distinct' => 'No puedes repetir números de serie.',
                ]
            );
        } else {
            $series = [];
        }

        $validated = $this->prepareProductData(
            $validated,
            $request
        );

        DB::transaction(function () use (
            $validated,
            $series,
            $branch
        ) {
            $product = Product::create($validated);

            if ($product->maneja_series) {
                foreach ($series as $serie) {
                    ProductSeries::create([
                        'product_id' => $product->id,
                        'sucursal_id' => $branch->id,
                        'serie' => $serie['serie'],
                    ]);
                }
            }
        });

        return redirect()
            ->route('products.index')
            ->with(
                'success',
                'Producto agregado correctamente a la sucursal ' .
                    $branch->nombre .
                    '.'
            );
    }

    /**
     * Mostrar producto.
     */
    public function show(
        Request $request,
        Product $product
    ): View {
        $branch = $this->activeBranch($request);

        $this->ensureProductBelongsToBranch(
            $product,
            $branch
        );

        $product->load([
            'proveedor',
            'categoriaRelacion',
            'subcategoria',
            'sucursal',
            'series',
        ]);

        return view('products.show', [
            'product' => $product,
            'activeBranch' => $branch,
        ]);
    }

    /**
     * Mostrar formulario de edición.
     */
    public function edit(
        Request $request,
        Product $product
    ): View {
        $branch = $this->activeBranch($request);

        $this->ensureProductBelongsToBranch(
            $product,
            $branch
        );

        $product->load('series');

        $suppliers = Supplier::query()
            ->where('sucursal_id', $branch->id)
            ->orderBy('nombre')
            ->get();

        $categories = Category::query()
            ->where('tipo', 'padre')
            ->orderBy('nombre')
            ->get();

        $subcategories = Category::query()
            ->where('tipo', 'hija')
            ->orderBy('nombre')
            ->get();

        return view('products.edit', [
            'product' => $product,
            'suppliers' => $suppliers,
            'categories' => $categories,
            'subcategories' => $subcategories,
            'activeBranch' => $branch,
        ]);
    }

    /**
     * Actualizar producto.
     */
    public function update(
        Request $request,
        Product $product
    ): RedirectResponse {
        $branch = $this->activeBranch($request);

        $this->ensureProductBelongsToBranch(
            $product,
            $branch
        );

        $validated = $this->validateProduct(
            $request,
            $product
        );

        /*
         * La sucursal siempre permanece
         * en la sucursal activa.
         */
        $validated['sucursal_id'] = $branch->id;

        /*
         * Comprobar proveedor.
         */
        if (!empty($validated['supplier_id'])) {
            $supplierBelongsToBranch = Supplier::query()
                ->where('id', $validated['supplier_id'])
                ->where('sucursal_id', $branch->id)
                ->exists();

            if (!$supplierBelongsToBranch) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'supplier_id' =>
                            'El proveedor seleccionado no pertenece a la sucursal activa.',
                    ]);
            }
        }

        $series = $request->input('series', []);

        if ($validated['maneja_series']) {
            $request->validate(
                [
                    'series' => [
                        'required',
                        'array',
                        'min:1',
                    ],
                    'series.*.serie' => [
                        'required',
                        'string',
                        'max:255',
                        'distinct',
                    ],
                ],
                [
                    'series.required' => 'Debes agregar al menos una serie.',
                    'series.array' => 'El formato de las series no es válido.',
                    'series.min' => 'Debes agregar al menos una serie.',
                    'series.*.serie.required' => 'El número de serie es obligatorio.',
                    'series.*.serie.max' => 'El número de serie no puede superar los 255 caracteres.',
                    'series.*.serie.distinct' => 'No puedes repetir números de serie.',
                ]
            );
        } else {
            $series = [];
        }

        $validated = $this->prepareProductData(
            $validated,
            $request
        );

        DB::transaction(function () use (
            $product,
            $validated,
            $series,
            $branch
        ) {
            $product->update($validated);

            /*
             * Si deja de manejar series,
             * eliminamos las existentes.
             */
            if (!$product->maneja_series) {
                $product->series()->delete();

                return;
            }

            /*
             * Regeneramos las series.
             */
            $product->series()->delete();

            foreach ($series as $serie) {
                ProductSeries::create([
                    'product_id' => $product->id,
                    'sucursal_id' => $branch->id,
                    'serie' => $serie['serie'],
                ]);
            }
        });

        return redirect()
            ->route('products.index')
            ->with(
                'success',
                'Producto actualizado correctamente.'
            );
    }

    /**
     * Eliminar producto.
     */
    public function destroy(
        Request $request,
        Product $product
    ): RedirectResponse {
        $branch = $this->activeBranch($request);

        $this->ensureProductBelongsToBranch(
            $product,
            $branch
        );

        $product->delete();

        return redirect()
            ->route('products.index')
            ->with(
                'success',
                'Producto eliminado correctamente.'
            );
    }

    /**
     * Validar datos del producto.
     */
    private function validateProduct(
        Request $request,
        ?Product $product = null
    ): array {
        $codigoRule = Rule::unique(
            'products',
            'codigo'
        );

        if ($product) {
            $codigoRule->ignore($product->id);
        }

        return $request->validate(
            [
                'codigo' => [
                    'required',
                    'string',
                    'max:100',
                    $codigoRule,
                ],

                'nombre' => [
                    'required',
                    'string',
                    'max:255',
                ],

                'supplier_id' => [
                    'nullable',
                    'exists:suppliers,id',
                ],

                'category_id' => [
                    'nullable',
                    'exists:categories,id',
                ],

                'subcategory_id' => [
                    'nullable',
                    'exists:categories,id',
                ],

                'descripcion_corta' => [
                    'nullable',
                    'string',
                    'max:1000',
                ],

                'tipo_venta' => [
                    'required',
                    'in:unidad,kilogramo,metro',
                ],

                'referencia' => [
                    'nullable',
                    'string',
                    'max:255',
                ],

                'aplica_descuento' => [
                    'required',
                    'boolean',
                ],

                'descripcion_larga' => [
                    'nullable',
                    'string',
                ],

                'categoria' => [
                    'nullable',
                    'string',
                    'max:255',
                ],

                'marca' => [
                    'nullable',
                    'string',
                    'max:255',
                ],

                'descripcion' => [
                    'nullable',
                    'string',
                ],

                'maneja_series' => [
                    'required',
                    'boolean',
                ],

                'stock_minimo' => [
                    'nullable',
                    'numeric',
                    'min:0',
                ],

                'stock_maximo' => [
                    'nullable',
                    'numeric',
                    'min:0',
                ],

                'stock' => [
                    'nullable',
                    'numeric',
                    'min:0',
                ],

                'costo_compra' => [
                    'required',
                    'numeric',
                    'min:0',
                ],

                'precio_publico' => [
                    'required',
                    'numeric',
                    'min:0',
                ],

                'ganancia_porcentaje' => [
                    'required',
                    'numeric',
                    'min:0',
                ],

                'precio_2' => [
                    'nullable',
                    'numeric',
                    'min:0',
                ],

                'precio_3' => [
                    'nullable',
                    'numeric',
                    'min:0',
                ],

                'precio_4' => [
                    'nullable',
                    'numeric',
                    'min:0',
                ],

                'precio_5' => [
                    'nullable',
                    'numeric',
                    'min:0',
                ],

                'precio_6' => [
                    'nullable',
                    'numeric',
                    'min:0',
                ],

                'precio_mayoreo' => [
                    'nullable',
                    'numeric',
                    'min:0',
                ],

                'precio_tecnicos' => [
                    'nullable',
                    'numeric',
                    'min:0',
                ],

                'activo' => [
                    'nullable',
                    'boolean',
                ],
            ],
            [
                'codigo.required' => 'El código del producto es obligatorio.',
                'codigo.max' => 'El código no puede superar los 100 caracteres.',
                'codigo.unique' => 'Ya existe un producto con ese código.',

                'nombre.required' => 'El nombre del producto es obligatorio.',
                'nombre.max' => 'El nombre no puede superar los 255 caracteres.',

                'supplier_id.exists' => 'El proveedor seleccionado no existe.',
                'category_id.exists' => 'La categoría seleccionada no existe.',
                'subcategory_id.exists' => 'La subcategoría seleccionada no existe.',

                'tipo_venta.required' => 'Selecciona el tipo de venta.',
                'tipo_venta.in' => 'El tipo de venta seleccionado no es válido.',

                'aplica_descuento.required' => 'Indica si el producto aplica descuento.',

                'maneja_series.required' => 'Indica si el producto maneja series.',

                'stock_minimo.numeric' => 'El stock mínimo debe ser numérico.',
                'stock_minimo.min' => 'El stock mínimo no puede ser negativo.',

                'stock_maximo.numeric' => 'El stock máximo debe ser numérico.',
                'stock_maximo.min' => 'El stock máximo no puede ser negativo.',

                'stock.numeric' => 'El stock debe ser numérico.',
                'stock.min' => 'El stock no puede ser negativo.',

                'costo_compra.required' => 'El costo de compra es obligatorio.',
                'costo_compra.numeric' => 'El costo de compra debe ser numérico.',
                'costo_compra.min' => 'El costo de compra no puede ser negativo.',

                'precio_publico.required' => 'El precio público es obligatorio.',
                'precio_publico.numeric' => 'El precio público debe ser numérico.',
                'precio_publico.min' => 'El precio público no puede ser negativo.',

                'ganancia_porcentaje.required' => 'La ganancia es obligatoria.',
                'ganancia_porcentaje.numeric' => 'La ganancia debe ser numérica.',
                'ganancia_porcentaje.min' => 'La ganancia no puede ser negativa.',
            ]
        );
    }

    /**
     * Preparar datos antes de guardar.
     */
    private function prepareProductData(
        array $validated,
        Request $request
    ): array {
        $validated['categoria'] =
            $validated['categoria'] ?? null;

        $validated['marca'] =
            $validated['marca'] ?? null;

        $validated['descripcion'] =
            $validated['descripcion'] ?? null;

        $validated['stock_minimo'] =
            $validated['stock_minimo'] ?? 0;

        $validated['stock_maximo'] =
            $validated['stock_maximo'] ?? 0;

        $validated['stock'] =
            $validated['stock'] ?? 0;

        $validated['precio_mayoreo'] =
            $validated['precio_mayoreo']
            ?? $validated['precio_2']
            ?? $validated['precio_publico'];

        $validated['precio_tecnicos'] =
            $validated['precio_tecnicos']
            ?? $validated['precio_3']
            ?? $validated['precio_publico'];

        $validated['activo'] =
            array_key_exists('activo', $validated)
                ? $request->boolean('activo')
                : true;

        if (!$request->boolean('maneja_series')) {
            $validated['maneja_series'] = false;
        }

        return $validated;
    }

    /**
     * Exportar productos de la sucursal activa a PDF.
     */
    public function exportPdf(Request $request)
    {
        $branch = $this->activeBranch($request);
        $search = $request->input('search', '');

        $products = Product::query()
            ->where('sucursal_id', $branch->id)
            ->with([
                'proveedor',
                'categoriaRelacion',
                'subcategoria',
                'sucursal',
                'series',
            ])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('codigo', 'like', "%{$search}%")
                        ->orWhere('nombre', 'like', "%{$search}%")
                        ->orWhere('marca', 'like', "%{$search}%")
                        ->orWhere('categoria', 'like', "%{$search}%")
                        ->orWhere('referencia', 'like', "%{$search}%")
                        ->orWhereHas('proveedor', function ($supplierQuery) use ($search) {
                            $supplierQuery->where(
                                'nombre',
                                'like',
                                "%{$search}%"
                            );
                        })
                        ->orWhereHas('categoriaRelacion', function ($categoryQuery) use ($search) {
                            $categoryQuery->where(
                                'nombre',
                                'like',
                                "%{$search}%"
                            );
                        });
                });
            })
            ->orderBy('nombre')
            ->get();

        $pdf = Pdf::loadView(
            'products.export-pdf',
            [
                'products' => $products,
                'search' => $search,
                'activeBranch' => $branch,
            ]
        )->setPaper(
            'letter',
            'landscape'
        );

        return $pdf->download(
            'productos-' .
                $branch->nombre .
                '-' .
                now()->format('Y-m-d') .
                '.pdf'
        );
    }
}