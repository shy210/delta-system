<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Quotation;
use App\Models\Service;
use App\Models\ServiceCombo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Exports\QuotationsExport;
use Maatwebsite\Excel\Facades\Excel;

class QuotationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | SUCURSAL ACTIVA
    |--------------------------------------------------------------------------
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

    private function activeBranch(): Branch
    {
        $branchId = $this->activeBranchId();

        return auth()->user()
            ->branches()
            ->where('branches.id', $branchId)
            ->firstOrFail();
    }

    private function ensureBelongsToActiveBranch(
        Quotation $quotation
    ): void {
        $branchId = $this->activeBranchId();

        if ((int) $quotation->sucursal_id !== $branchId) {
            abort(404);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | LISTADO
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $branchId = $this->activeBranchId();
        $activeBranch = $this->activeBranch();

        $search = $request->input('search');

        $quotations = Quotation::query()
            ->where('sucursal_id', $branchId)
            ->with([
                'cliente',
                'usuario',
            ])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('folio', 'like', "%{$search}%")
                        ->orWhere('estado', 'like', "%{$search}%")
                        ->orWhereHas('cliente', function ($customerQuery) use ($search) {
                            $customerQuery->where(function ($customer) use ($search) {
                                $customer
                                    ->where('nombre', 'like', "%{$search}%")
                                    ->orWhere('apellido_paterno', 'like', "%{$search}%")
                                    ->orWhere('apellido_materno', 'like', "%{$search}%")
                                    ->orWhere('correo', 'like', "%{$search}%")
                                    ->orWhere('telefono', 'like', "%{$search}%");
                            });
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'quotations.index',
            compact(
                'quotations',
                'search',
                'activeBranch'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CREAR COTIZACIÓN
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $branchId = $this->activeBranchId();
        $activeBranch = $this->activeBranch();
        $vendedor = auth()->user();

        $customers = Customer::query()
            ->where('branch_id', $branchId)
            ->orderBy('nombre')
            ->orderBy('apellido_paterno')
            ->orderBy('apellido_materno')
            ->get();

        $products = Product::query()
            ->where('sucursal_id', $branchId)
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();

        $services = Service::query()
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();

        $serviceCombos = ServiceCombo::query()
            ->where('sucursal_id', $branchId)
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view(
            'quotations.create',
            compact(
                'customers',
                'products',
                'services',
                'serviceCombos',
                'activeBranch',
                'vendedor'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | GUARDAR COTIZACIÓN
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $branchId = $this->activeBranchId();

        $validated = $this->validateQuotation(
            $request,
            $branchId
        );

        $quotation = DB::transaction(function () use (
            $validated,
            $branchId
        ) {
            $quotation = Quotation::create([
                'sucursal_id' => $branchId,
                'folio' => $this->generateFolio(),
                'customer_id' => $validated['customer_id'],
                'user_id' => auth()->id(),
                'tipo_precio' => $validated['tipo_precio'],
                'fecha_creacion' => $validated['fecha_creacion'],
                'fecha_vencimiento' => $validated['fecha_vencimiento'] ?? null,
                'estado' => 'borrador',
                'subtotal' => 0,
                'descuento_total' => 0,
                'total' => 0,
                'notas' => $validated['notas'] ?? null,
            ]);

            $this->syncQuotationItems(
                $quotation,
                $validated['items'],
                $validated['tipo_precio'],
                $branchId
            );

            return $quotation;
        });

        return redirect()
            ->route('quotations.show', $quotation)
            ->with(
                'success',
                'Cotización creada correctamente.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | CREAR PRODUCTO DESDE COTIZACIÓN
    |--------------------------------------------------------------------------
    */

    public function storeProductFromQuotation(Request $request)
    {
        $branchId = $this->activeBranchId();

        $validated = $request->validate([
            'codigo' => [
                'required',
                'string',
                'max:100',
            ],

            'nombre' => [
                'required',
                'string',
                'max:255',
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
                'max:5000',
            ],

            'precio_publico' => [
                'required',
                'numeric',
                'min:0',
            ],

            'precio_mayoreo' => [
                'required',
                'numeric',
                'min:0',
            ],

            'precio_tecnicos' => [
                'required',
                'numeric',
                'min:0',
            ],
        ], [
            'codigo.required' =>
                'El código del producto es obligatorio.',

            'nombre.required' =>
                'El nombre del producto es obligatorio.',

            'precio_publico.required' =>
                'El precio público es obligatorio.',

            'precio_mayoreo.required' =>
                'El precio de mayoreo es obligatorio.',

            'precio_tecnicos.required' =>
                'El precio para técnicos es obligatorio.',
        ]);

        $codigoExiste = Product::query()
            ->where('sucursal_id', $branchId)
            ->where('codigo', $validated['codigo'])
            ->exists();

        if ($codigoExiste) {
            return response()->json([
                'message' =>
                    'Ya existe un producto con ese código en la sucursal activa.',
            ], 422);
        }

        $product = Product::create([
            'codigo' => $validated['codigo'],
            'nombre' => $validated['nombre'],
            'categoria' => $validated['categoria'] ?? null,
            'marca' => $validated['marca'] ?? null,
            'descripcion' => $validated['descripcion'] ?? null,
            'sucursal_id' => $branchId,

            'precio_publico' =>
                $validated['precio_publico'],

            'precio_mayoreo' =>
                $validated['precio_mayoreo'],

            'precio_tecnicos' =>
                $validated['precio_tecnicos'],

            'stock' => 0,
            'stock_minimo' => 0,
            'stock_maximo' => 0,
            'activo' => true,
            'aplica_descuento' => true,
            'maneja_series' => false,
        ]);

        return response()->json([
            'message' =>
                'Producto creado correctamente.',

            'product' => [
                'id' => $product->id,
                'codigo' => $product->codigo,
                'nombre' => $product->nombre,
                'categoria' => $product->categoria,
                'marca' => $product->marca,
                'descripcion' => $product->descripcion,

                'precio_publico' =>
                    (float) $product->precio_publico,

                'precio_mayoreo' =>
                    (float) $product->precio_mayoreo,

                'precio_tecnicos' =>
                    (float) $product->precio_tecnicos,

                'precio_2' =>
                    (float) ($product->precio_2 ?? 0),

                'precio_3' =>
                    (float) ($product->precio_3 ?? 0),

                'precio_4' =>
                    (float) ($product->precio_4 ?? 0),

                'precio_5' =>
                    (float) ($product->precio_5 ?? 0),

                'precio_6' =>
                    (float) ($product->precio_6 ?? 0),

                'stock' =>
                    (float) ($product->stock ?? 0),
            ],
        ], 201);
    }

    /*
    |--------------------------------------------------------------------------
    | CREAR SERVICIO DESDE COTIZACIÓN
    |--------------------------------------------------------------------------
    */

    public function storeServiceFromQuotation(Request $request)
    {
        $this->activeBranchId();

        $validated = $request->validate([
            'codigo' => [
                'required',
                'string',
                'max:100',
                'unique:services,codigo',
            ],

            'nombre' => [
                'required',
                'string',
                'max:255',
            ],

            'categoria' => [
                'nullable',
                'string',
                'max:255',
            ],

            'descripcion' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'precio' => [
                'required',
                'numeric',
                'min:0',
            ],
        ], [
            'codigo.required' =>
                'El código del servicio es obligatorio.',

            'codigo.unique' =>
                'Ya existe un servicio con ese código.',

            'nombre.required' =>
                'El nombre del servicio es obligatorio.',

            'precio.required' =>
                'El precio del servicio es obligatorio.',
        ]);

        $service = Service::create([
            'codigo' => $validated['codigo'],
            'nombre' => $validated['nombre'],
            'categoria' => $validated['categoria'] ?? null,
            'descripcion' => $validated['descripcion'] ?? null,
            'precio' => $validated['precio'],
            'activo' => true,
        ]);

        return response()->json([
            'message' =>
                'Servicio creado correctamente.',

            'service' => [
                'id' => $service->id,
                'codigo' => $service->codigo,
                'nombre' => $service->nombre,
                'categoria' => $service->categoria,
                'descripcion' => $service->descripcion,
                'precio' => (float) $service->precio,
            ],
        ], 201);
    }

    /*
    |--------------------------------------------------------------------------
    | MOSTRAR
    |--------------------------------------------------------------------------
    */

    public function show(Quotation $quotation)
    {
        $this->ensureBelongsToActiveBranch($quotation);

        $quotation->load([
            'sucursal',
            'cliente',
            'usuario',
            'items.producto',
            'items.servicio',
            'items.servicioCombo',
        ]);

        $activeBranch = $this->activeBranch();

        return view(
            'quotations.show',
            compact(
                'quotation',
                'activeBranch'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | EDITAR
    |--------------------------------------------------------------------------
    */

    public function edit(Quotation $quotation)
    {
        $branchId = $this->activeBranchId();

        $this->ensureBelongsToActiveBranch($quotation);

        if ($quotation->estado !== 'borrador') {
            abort(
                403,
                'Solo se pueden editar cotizaciones en borrador.'
            );
        }

        $quotation->load([
            'cliente',
            'usuario',
            'sucursal',
            'items.producto',
            'items.servicio',
            'items.servicioCombo',
        ]);

        $activeBranch = $this->activeBranch();

        $customers = Customer::query()
            ->where('branch_id', $branchId)
            ->orderBy('nombre')
            ->orderBy('apellido_paterno')
            ->orderBy('apellido_materno')
            ->get();

        $products = Product::query()
            ->where('sucursal_id', $branchId)
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();

        $services = Service::query()
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();

        $serviceCombos = ServiceCombo::query()
            ->where('sucursal_id', $branchId)
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view(
            'quotations.edit',
            compact(
                'quotation',
                'customers',
                'products',
                'services',
                'serviceCombos',
                'activeBranch'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ACTUALIZAR
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Quotation $quotation
    ) {
        $this->ensureBelongsToActiveBranch($quotation);

        if ($quotation->estado !== 'borrador') {
            return back()->with(
                'error',
                'Solo puedes editar cotizaciones en borrador.'
            );
        }

        $branchId = $this->activeBranchId();

        $validated = $this->validateQuotation(
            $request,
            $branchId
        );

        DB::transaction(function () use (
            $quotation,
            $validated,
            $branchId
        ) {
            $quotation->update([
                'customer_id' =>
                    $validated['customer_id'],

                'tipo_precio' =>
                    $validated['tipo_precio'],

                'fecha_creacion' =>
                    $validated['fecha_creacion'],

                'fecha_vencimiento' =>
                    $validated['fecha_vencimiento'] ?? null,

                'notas' =>
                    $validated['notas'] ?? null,
            ]);

            $quotation->items()->delete();

            $this->syncQuotationItems(
                $quotation,
                $validated['items'],
                $validated['tipo_precio'],
                $branchId
            );
        });

        return redirect()
            ->route('quotations.show', $quotation)
            ->with(
                'success',
                'Cotización actualizada correctamente.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | APROBAR
    |--------------------------------------------------------------------------
    */
public function approve(Quotation $quotation)
{
    $this->ensureBelongsToActiveBranch($quotation);

    if ($quotation->estado !== 'borrador') {
        return redirect()
            ->route('quotations.index')
            ->with('error', 'Solo las cotizaciones en borrador pueden aprobarse.');
    }

    $quotation->update([
        'estado' => 'aprobada',
    ]);

    return redirect()
        ->route('quotations.index')
        ->with('success', "La cotización {$quotation->folio} fue aprobada correctamente.");
}

    /*
    |--------------------------------------------------------------------------
    | RECHAZAR
    |--------------------------------------------------------------------------
    */

   public function reject(Quotation $quotation)
{
    $this->ensureBelongsToActiveBranch($quotation);

    if ($quotation->estado !== 'borrador') {
        return redirect()
            ->route('quotations.index')
            ->with('error', 'Solo las cotizaciones en borrador pueden rechazarse.');
    }

    $quotation->update([
        'estado' => 'rechazada',
    ]);

    return redirect()
        ->route('quotations.index')
        ->with('success', "La cotización {$quotation->folio} fue rechazada correctamente.");
}
    /*
    |--------------------------------------------------------------------------
    | ELIMINAR
    |--------------------------------------------------------------------------
    */

    public function destroy(Quotation $quotation)
    {
        $this->ensureBelongsToActiveBranch($quotation);

        if ($quotation->estado !== 'borrador') {
            return back()->with(
                'error',
                'Solo puedes eliminar cotizaciones en borrador.'
            );
        }

        $quotation->delete();

        return redirect()
            ->route('quotations.index')
            ->with(
                'success',
                'Cotización eliminada correctamente.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDACIÓN
    |--------------------------------------------------------------------------
    */

    private function validateQuotation(
        Request $request,
        int $branchId
    ): array {
        return $request->validate([
            'customer_id' => [
                'required',
                'integer',
                Rule::exists('customers', 'id')
                    ->where('branch_id', $branchId),
            ],

            'tipo_precio' => [
                'required',
                Rule::in([
                    'publico',
                    'mayoreo',
                    'tecnicos',
                    'precio_2',
                    'precio_3',
                    'precio_4',
                    'precio_5',
                    'precio_6',
                ]),
            ],

            'fecha_creacion' => [
                'required',
                'date',
            ],

            'fecha_vencimiento' => [
                'nullable',
                'date',
                'after_or_equal:fecha_creacion',
            ],

            'notas' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'items' => [
                'required',
                'array',
                'min:1',
            ],

            'items.*.tipo' => [
                'required',
                Rule::in([
                    'producto',
                    'servicio',
                    'servicio_combo',
                ]),
            ],

            'items.*.id' => [
                'required',
                'integer',
            ],

            'items.*.cantidad' => [
                'required',
                'numeric',
                'min:0.01',
            ],

            'items.*.descuento' => [
                'nullable',
                'numeric',
                'min:0',
            ],
        ], [
            'customer_id.required' =>
                'Selecciona un cliente.',

            'customer_id.exists' =>
                'El cliente seleccionado no pertenece a la sucursal activa.',

            'tipo_precio.required' =>
                'Selecciona un tipo de precio.',

            'tipo_precio.in' =>
                'El tipo de precio seleccionado no es válido.',

            'fecha_creacion.required' =>
                'La fecha de creación es obligatoria.',

            'fecha_creacion.date' =>
                'La fecha de creación no es válida.',

            'fecha_vencimiento.date' =>
                'La fecha de vencimiento no es válida.',

            'fecha_vencimiento.after_or_equal' =>
                'La fecha de vencimiento no puede ser anterior a la fecha de creación.',

            'items.required' =>
                'Agrega al menos un concepto a la cotización.',

            'items.min' =>
                'Agrega al menos un concepto a la cotización.',

            'items.*.tipo.required' =>
                'El tipo de concepto es obligatorio.',

            'items.*.id.required' =>
                'Hay un concepto sin seleccionar.',

            'items.*.cantidad.required' =>
                'La cantidad es obligatoria.',

            'items.*.cantidad.min' =>
                'La cantidad debe ser mayor a cero.',

            'items.*.descuento.numeric' =>
                'El descuento debe ser un número válido.',

            'items.*.descuento.min' =>
                'El descuento no puede ser negativo.',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | SINCRONIZAR CONCEPTOS
    |--------------------------------------------------------------------------
    */

    private function syncQuotationItems(
        Quotation $quotation,
        array $items,
        string $tipoPrecio,
        int $branchId
    ): void {
        $subtotal = 0;
        $descuentoTotal = 0;

        foreach ($items as $item) {
            $data = $this->resolveItem(
                $item,
                $tipoPrecio,
                $branchId
            );

            $cantidad = (float) $item['cantidad'];

            $precioUnitario = (float) $data['precio'];

            $importe = $cantidad * $precioUnitario;

            $descuentoSolicitado = (float) (
                $item['descuento'] ?? 0
            );

            $descuento = min(
                max(0, $descuentoSolicitado),
                $importe
            );

            $totalLinea = $importe - $descuento;

            $quotation->items()->create([
                'tipo' =>
                    $data['tipo'],

                'product_id' =>
                    $data['product_id'],

                'service_id' =>
                    $data['service_id'],

                'service_combo_id' =>
                    $data['service_combo_id'],

                'nombre' =>
                    $data['nombre'],

                'descripcion' =>
                    $data['descripcion'],

                'cantidad' =>
                    $cantidad,

                'precio_unitario' =>
                    $precioUnitario,

                'descuento' =>
                    $descuento,

                'total' =>
                    $totalLinea,
            ]);

            $subtotal += $importe;

            $descuentoTotal += $descuento;
        }

        $quotation->update([
            'subtotal' =>
                $subtotal,

            'descuento_total' =>
                $descuentoTotal,

            'total' =>
                max(
                    0,
                    $subtotal - $descuentoTotal
                ),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | RESOLVER CONCEPTO
    |--------------------------------------------------------------------------
    */

    private function resolveItem(
        array $item,
        string $tipoPrecio,
        int $branchId
    ): array {
        $tipo = $item['tipo'];
        $id = (int) $item['id'];

        /*
        |--------------------------------------------------------------------------
        | PRODUCTO
        |--------------------------------------------------------------------------
        */

        if ($tipo === 'producto') {
            $product = Product::query()
                ->where('id', $id)
                ->where('sucursal_id', $branchId)
                ->where('activo', true)
                ->firstOrFail();

            $priceField = match ($tipoPrecio) {
                'publico' =>
                    'precio_publico',

                'mayoreo' =>
                    'precio_mayoreo',

                'tecnicos' =>
                    'precio_tecnicos',

                'precio_2' =>
                    'precio_2',

                'precio_3' =>
                    'precio_3',

                'precio_4' =>
                    'precio_4',

                'precio_5' =>
                    'precio_5',

                'precio_6' =>
                    'precio_6',
            };

            return [
                'tipo' =>
                    'producto',

                'product_id' =>
                    $product->id,

                'service_id' =>
                    null,

                'service_combo_id' =>
                    null,

                'nombre' =>
                    $product->nombre,

                'descripcion' =>
                    $product->descripcion,

                'precio' =>
                    (float) ($product->{$priceField} ?? 0),
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | SERVICIO
        |--------------------------------------------------------------------------
        */

        if ($tipo === 'servicio') {
            $service = Service::query()
                ->where('id', $id)
                ->where('activo', true)
                ->firstOrFail();

            return [
                'tipo' =>
                    'servicio',

                'product_id' =>
                    null,

                'service_id' =>
                    $service->id,

                'service_combo_id' =>
                    null,

                'nombre' =>
                    $service->nombre,

                'descripcion' =>
                    $service->descripcion,

                'precio' =>
                    (float) $service->precio,
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | SERVICIO COMBO
        |--------------------------------------------------------------------------
        */

        $combo = ServiceCombo::query()
            ->where('id', $id)
            ->where('sucursal_id', $branchId)
            ->where('activo', true)
            ->firstOrFail();

        return [
            'tipo' =>
                'servicio_combo',

            'product_id' =>
                null,

            'service_id' =>
                null,

            'service_combo_id' =>
                $combo->id,

            'nombre' =>
                $combo->nombre,

            'descripcion' =>
                $combo->descripcion,

            'precio' =>
                (float) $combo->precio_venta,
        ];
    }

    public function exportExcel(Request $request)
{
    $branchId = $this->activeBranchId();

    $search = $request->input('search');

    return Excel::download(
        new QuotationsExport($branchId, $search),
        'cotizaciones.xlsx'
    );
}

public function exportPdf(Request $request)
{
    $branchId = $this->activeBranchId();

    $search = $request->input('search');

    $quotations = Quotation::query()
        ->where('sucursal_id', $branchId)
        ->with(['cliente', 'usuario'])
        ->when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {

                $q->where('folio', 'like', "%{$search}%")
                    ->orWhere('estado', 'like', "%{$search}%")
                    ->orWhereHas('cliente', function ($customerQuery) use ($search) {

                        $customerQuery->where(function ($customer) use ($search) {

                            $customer
                                ->where('nombre', 'like', "%{$search}%")
                                ->orWhere('apellido_paterno', 'like', "%{$search}%")
                                ->orWhere('apellido_materno', 'like', "%{$search}%")
                                ->orWhere('correo', 'like', "%{$search}%")
                                ->orWhere('telefono', 'like', "%{$search}%");
                        });
                    });
            });
        })
        ->latest()
        ->get();

    $activeBranch = $this->activeBranch();

    return view(
        'quotations.export-pdf',
        compact(
            'quotations',
            'activeBranch',
            'search'
        )
    );
}

    /*
    |--------------------------------------------------------------------------
    | FOLIO
    |--------------------------------------------------------------------------
    */

    private function generateFolio(): string
    {
        $lastId = Quotation::max('id') ?? 0;

        return 'COT-' . str_pad(
            $lastId + 1,
            6,
            '0',
            STR_PAD_LEFT
        );
    }
}