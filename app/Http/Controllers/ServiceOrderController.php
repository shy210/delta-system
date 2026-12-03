<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Device;
use App\Models\ServiceOrder;
use App\Models\ServiceOrderAttachment;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ServiceOrdersExport;

class ServiceOrderController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Sucursal activa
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

    /*
    |--------------------------------------------------------------------------
    | Validar pertenencia de orden a sucursal
    |--------------------------------------------------------------------------
    */

    private function ensureBelongsToActiveBranch(
        ServiceOrder $serviceOrder
    ): void {

        $branchId = $this->activeBranchId();

        abort_unless(
            (int) $serviceOrder->branch_id === $branchId,
            404
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Validar cliente por sucursal
    |--------------------------------------------------------------------------
    */

    private function customerBelongsToBranch(
        int $customerId,
        int $branchId
    ): bool {

        return Customer::where('id', $customerId)
            ->where('branch_id', $branchId)
            ->exists();
    }

    /*
    |--------------------------------------------------------------------------
    | Técnicos / empleados de la sucursal
    |--------------------------------------------------------------------------
    */

    private function getTechnicians(int $branchId)
    {
        return User::whereHas('branches', function ($query) use ($branchId) {
            $query->where('branches.id', $branchId);
        })
            ->whereIn('role', [
                'tecnico',
                'empleado',
            ])
            ->orderBy('name')
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | Consulta base de órdenes
    |--------------------------------------------------------------------------
    */

    private function ordersQuery(Request $request)
    {
        $branchId = $this->activeBranchId();

        $search = trim(
            (string) $request->input('search', '')
        );

        $status = $request->input(
            'status',
            'todas'
        );

        $query = ServiceOrder::with([
            'customer',
            'branch',
            'device',
            'usuarioRecibio',
            'tecnico',
        ])
            ->where('branch_id', $branchId);

        /*
        |--------------------------------------------------------------------------
        | Búsqueda
        |--------------------------------------------------------------------------
        */

        if ($search !== '') {

            $query->where(function ($query) use ($search) {

                if (is_numeric($search)) {
                    $query->orWhere(
                        'id',
                        (int) $search
                    );
                }

                $query->orWhere(
                    'estado',
                    'like',
                    "%{$search}%"
                );

                $query->orWhereHas(
                    'customer',
                    function ($customer) use ($search) {

                        $customer
                            ->where(
                                'nombre',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'apellido_paterno',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'apellido_materno',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'telefono',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'whatsapp',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'correo',
                                'like',
                                "%{$search}%"
                            );
                    }
                );

                $query->orWhereHas(
                    'device',
                    function ($device) use ($search) {

                        $device
                            ->where(
                                'imei_numero_serie',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'marca',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'modelo',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'tipo_equipo',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'color',
                                'like',
                                "%{$search}%"
                            );
                    }
                );

                $query->orWhereHas(
                    'usuarioRecibio',
                    function ($user) use ($search) {

                        $user
                            ->where(
                                'name',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'email',
                                'like',
                                "%{$search}%"
                            );
                    }
                );

                $query->orWhereHas(
                    'tecnico',
                    function ($user) use ($search) {

                        $user
                            ->where(
                                'name',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'email',
                                'like',
                                "%{$search}%"
                            );
                    }
                );
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Filtros por estado
        |--------------------------------------------------------------------------
        */

        switch ($status) {

            case 'pendientes':

                $query->whereNotIn(
                    'estado',
                    [
                        'entregada',
                        'cancelada',
                    ]
                );

                break;

            case 'reparadas':

                $query->whereIn(
                    'estado',
                    [
                        'reparada',
                        'lista_para_entrega',
                    ]
                );

                break;

            case 'entregadas':

                $query->where(
                    'estado',
                    'entregada'
                );

                break;

            case 'todas':
            default:

                break;
        }

        return $query;
    }

    /*
    |--------------------------------------------------------------------------
    | Listado
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $serviceOrders = $this->ordersQuery($request)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $search = trim(
            (string) $request->input('search', '')
        );

        $status = $request->input(
            'status',
            'todas'
        );

        return view(
            'service_orders.index',
            compact(
                'serviceOrders',
                'search',
                'status'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Crear
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $branchId = $this->activeBranchId();

        /*
        |--------------------------------------------------------------------------
        | Clientes únicamente de la sucursal activa
        |--------------------------------------------------------------------------
        */

        $customers = Customer::where(
            'branch_id',
            $branchId
        )
            ->orderBy('nombre')
            ->orderBy('apellido_paterno')
            ->orderBy('apellido_materno')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Técnicos / empleados únicamente de la sucursal activa
        |--------------------------------------------------------------------------
        */

        $technicians = $this->getTechnicians(
            $branchId
        );

        return view(
            'service_orders.create',
            compact(
                'customers',
                'technicians'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Guardar
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $branchId = $this->activeBranchId();

        $validated = $request->validate(
            [
                'customer_id' => [
                    'required',
                    'integer',
                    'exists:customers,id',
                ],

                'tecnico_id' => [
                    'nullable',
                    'integer',
                    'exists:users,id',
                ],

                'tipo_equipo' => [
                    'required',
                    Rule::in([
                        'Celular',
                        'Laptop',
                        'Tablet',
                        'PC',
                    ]),
                ],

                'imei_numero_serie' => [
                    'nullable',
                    'string',
                    'max:255',
                ],

                'marca' => [
                    'required',
                    'string',
                    'max:255',
                ],

                'modelo' => [
                    'required',
                    'string',
                    'max:255',
                ],

                'color' => [
                    'nullable',
                    'string',
                    'max:100',
                ],

                'tipo_bloqueo' => [
                    'nullable',
                    Rule::in([
                        'PIN',
                        'Contraseña',
                        'Patrón',
                    ]),
                ],

                'dato_bloqueo' => [
                    'nullable',
                    'string',
                    'max:5000',
                ],

                'patron_datos' => [
                    'nullable',
                    'string',
                    'max:5000',
                ],

                'tamano_patron' => [
                    'nullable',
                    Rule::in([
                        '3x3',
                        '4x4',
                    ]),
                ],

                'condiciones_equipo' => [
                    'required',
                    'string',
                    'max:5000',
                ],

                'accesorios_entregados' => [
                    'nullable',
                    'string',
                    'max:5000',
                ],

                'estado_general' => [
                    'required',
                    Rule::in([
                        'Bueno',
                        'Regular',
                        'Malo',
                    ]),
                ],

                'observaciones' => [
                    'nullable',
                    'string',
                    'max:5000',
                ],

                'problema_reportado' => [
                    'required',
                    'string',
                    'max:5000',
                ],

                'solucion' => [
                    'nullable',
                    'string',
                    'max:5000',
                ],

                'revisado_anteriormente' => [
                    'required',
                    'boolean',
                ],

                'fecha_reparacion_programada' => [
                    'nullable',
                    'date',
                ],

                'fecha_entrega_prometida' => [
                    'nullable',
                    'date',
                ],

                'hora_entrega_prometida' => [
                    'nullable',
                    'date_format:H:i',
                ],

                'firma' => [
                    'nullable',
                    'string',
                    'max:500000',
                ],

                'tiene_garantia' => [
                    'required',
                    'boolean',
                ],

                'costo_total' => [
                    'required',
                    'numeric',
                    'min:0',
                ],

                'anticipo' => [
                    'nullable',
                    'numeric',
                    'min:0',
                    'lte:costo_total',
                ],

                'archivos' => [
                    'nullable',
                    'array',
                    'max:10',
                ],

                'archivos.*' => [
                    'file',
                    'max:10240',
                    'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx',
                ],
            ],
            [
                'customer_id.required' =>
                    'Debes seleccionar un cliente.',

                'customer_id.exists' =>
                    'El cliente seleccionado no existe.',

                'tecnico_id.exists' =>
                    'El técnico seleccionado no existe.',

                'tipo_equipo.required' =>
                    'Debes seleccionar el tipo de equipo.',

                'marca.required' =>
                    'Debes indicar la marca del equipo.',

                'modelo.required' =>
                    'Debes indicar el modelo del equipo.',

                'condiciones_equipo.required' =>
                    'Debes indicar las condiciones del equipo.',

                'estado_general.required' =>
                    'Debes indicar el estado general del equipo.',

                'problema_reportado.required' =>
                    'Debes describir el problema reportado.',

                'revisado_anteriormente.required' =>
                    'Debes indicar si fue revisado anteriormente.',

                'tiene_garantia.required' =>
                    'Debes indicar si tiene garantía.',

                'costo_total.required' =>
                    'Debes indicar el costo total.',

                'costo_total.numeric' =>
                    'El costo total debe ser numérico.',

                'anticipo.lte' =>
                    'El anticipo no puede ser mayor al costo total.',

                'archivos.max' =>
                    'Puedes adjuntar máximo 10 archivos.',

                'archivos.*.max' =>
                    'Cada archivo puede pesar máximo 10 MB.',

                'archivos.*.mimes' =>
                    'El archivo contiene un formato no permitido.',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Verificar cliente
        |--------------------------------------------------------------------------
        */

        if (
            !$this->customerBelongsToBranch(
                $validated['customer_id'],
                $branchId
            )
        ) {

            return back()
                ->withInput()
                ->withErrors([
                    'customer_id' =>
                        'El cliente seleccionado no pertenece a la sucursal activa.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Verificar técnico
        |--------------------------------------------------------------------------
        */

        if (!empty($validated['tecnico_id'])) {

            $technicianBelongsToBranch = User::where(
                'id',
                $validated['tecnico_id']
            )
                ->whereHas(
                    'branches',
                    function ($query) use ($branchId) {
                        $query->where(
                            'branches.id',
                            $branchId
                        );
                    }
                )
                ->whereIn(
                    'role',
                    [
                        'tecnico',
                        'empleado',
                    ]
                )
                ->exists();

            if (!$technicianBelongsToBranch) {

                return back()
                    ->withInput()
                    ->withErrors([
                        'tecnico_id' =>
                            'El técnico seleccionado no pertenece a la sucursal activa.',
                    ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Preparar bloqueo
        |--------------------------------------------------------------------------
        */

        $tipoBloqueo =
            $validated['tipo_bloqueo'] ?? null;

        $datoBloqueo = null;

        if ($tipoBloqueo === 'Patrón') {

            $datoBloqueo =
                $validated['patron_datos']
                ?? $validated['dato_bloqueo']
                ?? null;

        } elseif (
            in_array(
                $tipoBloqueo,
                [
                    'PIN',
                    'Contraseña',
                ],
                true
            )
        ) {

            $datoBloqueo =
                $validated['dato_bloqueo']
                ?? null;
        }

        /*
        |--------------------------------------------------------------------------
        | Crear orden
        |--------------------------------------------------------------------------
        */

        $serviceOrder = DB::transaction(
            function () use (
                $validated,
                $branchId,
                $tipoBloqueo,
                $datoBloqueo,
                $request
            ) {

                $serviceOrder = ServiceOrder::create([
                    'customer_id' =>
                        $validated['customer_id'],

                    'branch_id' =>
                        $branchId,

                    'usuario_recibio_id' =>
                        auth()->id(),

                    'tecnico_id' =>
                        $validated['tecnico_id']
                        ?? null,

                    'estado' =>
                        'recibida',

                    'problema_reportado' =>
                        $validated['problema_reportado'],

                    'solucion' =>
                        $validated['solucion']
                        ?? null,

                    'revisado_anteriormente' =>
                        (bool) $validated[
                            'revisado_anteriormente'
                        ],

                    'fecha_reparacion_programada' =>
                        $validated[
                            'fecha_reparacion_programada'
                        ] ?? null,

                    'fecha_entrega_prometida' =>
                        $validated[
                            'fecha_entrega_prometida'
                        ] ?? null,

                    'hora_entrega_prometida' =>
                        $validated[
                            'hora_entrega_prometida'
                        ] ?? null,

                    'tiene_garantia' =>
                        (bool) $validated[
                            'tiene_garantia'
                        ],

                    'costo_total' =>
                        $validated['costo_total'],

                    'anticipo' =>
                        $validated['anticipo']
                        ?? 0,

                    'firma' =>
                        $validated['firma']
                        ?? null,
                ]);

                /*
                |--------------------------------------------------------------------------
                | Equipo
                |--------------------------------------------------------------------------
                */

                $serviceOrder->device()->create([
                    'tipo_equipo' =>
                        $validated['tipo_equipo'],

                    'imei_numero_serie' =>
                        $validated[
                            'imei_numero_serie'
                        ] ?? null,

                    'marca' =>
                        $validated['marca'],

                    'modelo' =>
                        $validated['modelo'],

                    'color' =>
                        $validated['color']
                        ?? null,

                    'tipo_bloqueo' =>
                        $tipoBloqueo,

                    'dato_bloqueo' =>
                        $datoBloqueo,

                    'tamano_patron' =>
                        $tipoBloqueo === 'Patrón'
                            ? (
                                $validated[
                                    'tamano_patron'
                                ] ?? null
                            )
                            : null,

                    'condiciones_equipo' =>
                        $validated[
                            'condiciones_equipo'
                        ],

                    'accesorios_entregados' =>
                        $validated[
                            'accesorios_entregados'
                        ] ?? null,

                    'estado_general' =>
                        $validated[
                            'estado_general'
                        ],

                    'observaciones' =>
                        $validated[
                            'observaciones'
                        ] ?? null,
                ]);

                /*
                |--------------------------------------------------------------------------
                | Archivos
                |--------------------------------------------------------------------------
                */

                if ($request->hasFile('archivos')) {

                    foreach (
                        $request->file('archivos')
                        as $file
                    ) {

                        $path = $file->store(
                            "service-orders/{$serviceOrder->id}",
                            'public'
                        );

                        $serviceOrder->attachments()->create([
                            'nombre_original' =>
                                $file->getClientOriginalName(),

                            'ruta' =>
                                $path,

                            'mime_type' =>
                                $file->getClientMimeType(),

                            'tamano' =>
                                $file->getSize(),
                        ]);
                    }
                }

                return $serviceOrder;
            }
        );

        return redirect()
            ->route(
                'service-orders.show',
                $serviceOrder
            )
            ->with(
                'success',
                'La orden de servicio se registró correctamente.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Ver orden
    |--------------------------------------------------------------------------
    */

    public function show(
        ServiceOrder $serviceOrder
    ) {

        $this->ensureBelongsToActiveBranch(
            $serviceOrder
        );

        $serviceOrder->load([
            'customer',
            'branch',
            'device',
            'usuarioRecibio',
            'tecnico',
            'attachments',
        ]);

        return view(
            'service_orders.show',
            compact('serviceOrder')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Editar
    |--------------------------------------------------------------------------
    */

    public function edit(
        ServiceOrder $serviceOrder
    ) {

        $this->ensureBelongsToActiveBranch(
            $serviceOrder
        );

        $branchId = $this->activeBranchId();

        /*
        |--------------------------------------------------------------------------
        | Clientes de la sucursal activa
        |--------------------------------------------------------------------------
        */

        $customers = Customer::where(
            'branch_id',
            $branchId
        )
            ->orderBy('nombre')
            ->orderBy('apellido_paterno')
            ->orderBy('apellido_materno')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Técnicos de la sucursal activa
        |--------------------------------------------------------------------------
        */

        $technicians = $this->getTechnicians(
            $branchId
        );

        /*
        |--------------------------------------------------------------------------
        | Relaciones
        |--------------------------------------------------------------------------
        */

        $serviceOrder->load([
            'customer',
            'branch',
            'device',
            'usuarioRecibio',
            'tecnico',
            'attachments',
        ]);

        return view(
            'service_orders.edit',
            compact(
                'serviceOrder',
                'customers',
                'technicians'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Actualizar
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        ServiceOrder $serviceOrder
    ) {

        $this->ensureBelongsToActiveBranch(
            $serviceOrder
        );

        $branchId = $this->activeBranchId();

        $validated = $request->validate(
            [
                'customer_id' => [
                    'required',
                    'integer',
                    'exists:customers,id',
                ],

                'tecnico_id' => [
                    'nullable',
                    'integer',
                    'exists:users,id',
                ],

                'estado' => [
                    'required',
                    Rule::in([
                        'recibida',
                        'en_revision',
                        'esperando_autorizacion',
                        'en_reparacion',
                        'reparada',
                        'lista_para_entrega',
                        'entregada',
                        'cancelada',
                    ]),
                ],

                'tipo_equipo' => [
                    'required',
                    Rule::in([
                        'Celular',
                        'Laptop',
                        'Tablet',
                        'PC',
                    ]),
                ],

                'imei_numero_serie' => [
                    'nullable',
                    'string',
                    'max:255',
                ],

                'marca' => [
                    'required',
                    'string',
                    'max:255',
                ],

                'modelo' => [
                    'required',
                    'string',
                    'max:255',
                ],

                'color' => [
                    'nullable',
                    'string',
                    'max:100',
                ],

                'tipo_bloqueo' => [
                    'nullable',
                    Rule::in([
                        'PIN',
                        'Contraseña',
                        'Patrón',
                    ]),
                ],

                'dato_bloqueo' => [
                    'nullable',
                    'string',
                    'max:5000',
                ],

                'patron_datos' => [
                    'nullable',
                    'string',
                    'max:5000',
                ],

                'tamano_patron' => [
                    'nullable',
                    Rule::in([
                        '3x3',
                        '4x4',
                    ]),
                ],

                'condiciones_equipo' => [
                    'required',
                    'string',
                    'max:5000',
                ],

                'accesorios_entregados' => [
                    'nullable',
                    'string',
                    'max:5000',
                ],

                'estado_general' => [
                    'required',
                    Rule::in([
                        'Bueno',
                        'Regular',
                        'Malo',
                    ]),
                ],

                'observaciones' => [
                    'nullable',
                    'string',
                    'max:5000',
                ],

                'problema_reportado' => [
                    'required',
                    'string',
                    'max:5000',
                ],

                'solucion' => [
                    'nullable',
                    'string',
                    'max:5000',
                ],

                'revisado_anteriormente' => [
                    'required',
                    'boolean',
                ],

                'fecha_reparacion_programada' => [
                    'nullable',
                    'date',
                ],

                'fecha_entrega_prometida' => [
                    'nullable',
                    'date',
                ],

                'hora_entrega_prometida' => [
                    'nullable',
                    'date_format:H:i',
                ],

                'firma' => [
                    'nullable',
                    'string',
                    'max:500000',
                ],

                'tiene_garantia' => [
                    'required',
                    'boolean',
                ],

                'costo_total' => [
                    'required',
                    'numeric',
                    'min:0',
                ],

                'anticipo' => [
                    'nullable',
                    'numeric',
                    'min:0',
                    'lte:costo_total',
                ],

                'archivos' => [
                    'nullable',
                    'array',
                    'max:10',
                ],

                'archivos.*' => [
                    'file',
                    'max:10240',
                    'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx',
                ],
            ],
            [
                'customer_id.required' =>
                    'Debes seleccionar un cliente.',

                'customer_id.exists' =>
                    'El cliente seleccionado no existe.',

                'estado.required' =>
                    'Debes seleccionar el estado de la orden.',

                'tipo_equipo.required' =>
                    'Debes seleccionar el tipo de equipo.',

                'marca.required' =>
                    'Debes indicar la marca del equipo.',

                'modelo.required' =>
                    'Debes indicar el modelo del equipo.',

                'condiciones_equipo.required' =>
                    'Debes indicar las condiciones del equipo.',

                'estado_general.required' =>
                    'Debes indicar el estado general del equipo.',

                'problema_reportado.required' =>
                    'Debes describir el problema reportado.',

                'costo_total.required' =>
                    'Debes indicar el costo total.',

                'anticipo.lte' =>
                    'El anticipo no puede ser mayor al costo total.',

                'archivos.*.max' =>
                    'Cada archivo puede pesar máximo 10 MB.',

                'archivos.*.mimes' =>
                    'El archivo contiene un formato no permitido.',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Cliente por sucursal
        |--------------------------------------------------------------------------
        */

        if (
            !$this->customerBelongsToBranch(
                $validated['customer_id'],
                $branchId
            )
        ) {

            return back()
                ->withInput()
                ->withErrors([
                    'customer_id' =>
                        'El cliente seleccionado no pertenece a la sucursal activa.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Técnico por sucursal
        |--------------------------------------------------------------------------
        */

        if (!empty($validated['tecnico_id'])) {

            $technicianBelongsToBranch = User::where(
                'id',
                $validated['tecnico_id']
            )
                ->whereHas(
                    'branches',
                    function ($query) use ($branchId) {
                        $query->where(
                            'branches.id',
                            $branchId
                        );
                    }
                )
                ->whereIn(
                    'role',
                    [
                        'tecnico',
                        'empleado',
                    ]
                )
                ->exists();

            if (!$technicianBelongsToBranch) {

                return back()
                    ->withInput()
                    ->withErrors([
                        'tecnico_id' =>
                            'El técnico seleccionado no pertenece a la sucursal activa.',
                    ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Preparar bloqueo
        |--------------------------------------------------------------------------
        */

        $tipoBloqueo =
            $validated['tipo_bloqueo']
            ?? null;

        $datoBloqueo = null;

        if ($tipoBloqueo === 'Patrón') {

            $datoBloqueo =
                $validated['patron_datos']
                ?? $validated['dato_bloqueo']
                ?? null;

        } elseif (
            in_array(
                $tipoBloqueo,
                [
                    'PIN',
                    'Contraseña',
                ],
                true
            )
        ) {

            $datoBloqueo =
                $validated['dato_bloqueo']
                ?? null;
        }

        /*
        |--------------------------------------------------------------------------
        | Actualización
        |--------------------------------------------------------------------------
        */

        DB::transaction(
            function () use (
                $validated,
                $serviceOrder,
                $tipoBloqueo,
                $datoBloqueo,
                $request
            ) {

                $serviceOrder->update([
                    'customer_id' =>
                        $validated['customer_id'],

                    'tecnico_id' =>
                        $validated['tecnico_id']
                        ?? null,

                    'estado' =>
                        $validated['estado'],

                    'problema_reportado' =>
                        $validated['problema_reportado'],

                    'solucion' =>
                        $validated['solucion']
                        ?? null,

                    'revisado_anteriormente' =>
                        (bool) $validated[
                            'revisado_anteriormente'
                        ],

                    'fecha_reparacion_programada' =>
                        $validated[
                            'fecha_reparacion_programada'
                        ] ?? null,

                    'fecha_entrega_prometida' =>
                        $validated[
                            'fecha_entrega_prometida'
                        ] ?? null,

                    'hora_entrega_prometida' =>
                        $validated[
                            'hora_entrega_prometida'
                        ] ?? null,

                    'tiene_garantia' =>
                        (bool) $validated[
                            'tiene_garantia'
                        ],

                    'costo_total' =>
                        $validated['costo_total'],

                    'anticipo' =>
                        $validated['anticipo']
                        ?? 0,

                    'firma' =>
                        $validated['firma']
                        ?? null,
                ]);

                /*
                |--------------------------------------------------------------------------
                | Actualizar equipo
                |--------------------------------------------------------------------------
                */

                $serviceOrder->device()->updateOrCreate(
                    [
                        'service_order_id' =>
                            $serviceOrder->id,
                    ],
                    [
                        'tipo_equipo' =>
                            $validated['tipo_equipo'],

                        'imei_numero_serie' =>
                            $validated[
                                'imei_numero_serie'
                            ] ?? null,

                        'marca' =>
                            $validated['marca'],

                        'modelo' =>
                            $validated['modelo'],

                        'color' =>
                            $validated['color']
                            ?? null,

                        'tipo_bloqueo' =>
                            $tipoBloqueo,

                        'dato_bloqueo' =>
                            $datoBloqueo,

                        'tamano_patron' =>
                            $tipoBloqueo === 'Patrón'
                                ? (
                                    $validated[
                                        'tamano_patron'
                                    ] ?? null
                                )
                                : null,

                        'condiciones_equipo' =>
                            $validated[
                                'condiciones_equipo'
                            ],

                        'accesorios_entregados' =>
                            $validated[
                                'accesorios_entregados'
                            ] ?? null,

                        'estado_general' =>
                            $validated[
                                'estado_general'
                            ],

                        'observaciones' =>
                            $validated[
                                'observaciones'
                            ] ?? null,
                    ]
                );

                /*
                |--------------------------------------------------------------------------
                | Nuevos archivos
                |--------------------------------------------------------------------------
                */

                if ($request->hasFile('archivos')) {

                    foreach (
                        $request->file('archivos')
                        as $file
                    ) {

                        $path = $file->store(
                            "service-orders/{$serviceOrder->id}",
                            'public'
                        );

                        $serviceOrder->attachments()->create([
                            'nombre_original' =>
                                $file->getClientOriginalName(),

                            'ruta' =>
                                $path,

                            'mime_type' =>
                                $file->getClientMimeType(),

                            'tamano' =>
                                $file->getSize(),
                        ]);
                    }
                }
            }
        );

        return redirect()
            ->route(
                'service-orders.show',
                $serviceOrder
            )
            ->with(
                'success',
                'La orden de servicio se actualizó correctamente.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Eliminar orden
    |--------------------------------------------------------------------------
    */

    public function destroy(
        ServiceOrder $serviceOrder
    ) {

        $this->ensureBelongsToActiveBranch(
            $serviceOrder
        );

        $serviceOrder->load('attachments');

        DB::transaction(
            function () use ($serviceOrder) {

                foreach (
                    $serviceOrder->attachments
                    as $attachment
                ) {

                    if (
                        $attachment->ruta &&
                        Storage::disk('public')
                            ->exists(
                                $attachment->ruta
                            )
                    ) {

                        Storage::disk('public')
                            ->delete(
                                $attachment->ruta
                            );
                    }
                }

                $serviceOrder->delete();
            }
        );

        return redirect()
            ->route('service-orders.index')
            ->with(
                'success',
                'La orden de servicio fue eliminada correctamente.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Eliminar archivo
    |--------------------------------------------------------------------------
    */

    public function destroyAttachment(
        ServiceOrder $serviceOrder,
        ServiceOrderAttachment $attachment
    ) {

        $this->ensureBelongsToActiveBranch(
            $serviceOrder
        );

        abort_unless(
            (int) $attachment->service_order_id ===
                (int) $serviceOrder->id,
            404
        );

        if (
            $attachment->ruta &&
            Storage::disk('public')
                ->exists($attachment->ruta)
        ) {

            Storage::disk('public')
                ->delete($attachment->ruta);
        }

        $attachment->delete();

        return back()->with(
            'success',
            'El archivo fue eliminado correctamente.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Exportar Excel
    |--------------------------------------------------------------------------
    */

    public function exportExcel(
        Request $request
    ) {

        $branchId = $this->activeBranchId();

        /*
        |--------------------------------------------------------------------------
        | Se conservan búsqueda y filtros
        |--------------------------------------------------------------------------
        */

        $search = trim(
            (string) $request->input('search', '')
        );

        $status = $request->input(
            'status',
            'todas'
        );

        return Excel::download(
            new ServiceOrdersExport(
                $branchId,
                $search,
                $status
            ),
            'ordenes-de-servicio.xlsx'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Exportar PDF
    |--------------------------------------------------------------------------
    */

    public function exportPdf(
        Request $request
    ) {

        $serviceOrders = $this->ordersQuery(
            $request
        )
            ->latest()
            ->get();

        $branchId = $this->activeBranchId();

        $branch = auth()->user()
            ->branches()
            ->where(
                'branches.id',
                $branchId
            )
            ->first();

        $pdf = Pdf::loadView(
            'service_orders.export-pdf',
            [
                'serviceOrders' =>
                    $serviceOrders,

                'branch' =>
                    $branch,

                'search' =>
                    trim(
                        (string) $request->input(
                            'search',
                            ''
                        )
                    ),

                'status' =>
                    $request->input(
                        'status',
                        'todas'
                    ),
            ]
        );

        $pdf->setPaper(
            'a4',
            'landscape'
        );

        return $pdf->download(
            'ordenes-de-servicio.pdf'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Imprimir
    |--------------------------------------------------------------------------
    */

    public function print(
        Request $request
    ) {

        $serviceOrders = $this->ordersQuery(
            $request
        )
            ->latest()
            ->get();

        $branchId = $this->activeBranchId();

        $branch = auth()->user()
            ->branches()
            ->where(
                'branches.id',
                $branchId
            )
            ->first();

        return view(
            'service_orders.print',
            [
                'serviceOrders' =>
                    $serviceOrders,

                'branch' =>
                    $branch,

                'search' =>
                    trim(
                        (string) $request->input(
                            'search',
                            ''
                        )
                    ),

                'status' =>
                    $request->input(
                        'status',
                        'todas'
                    ),
            ]
        );
    }
}