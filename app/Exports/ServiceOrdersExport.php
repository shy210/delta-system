<?php

namespace App\Exports;

use App\Models\ServiceOrder;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ServiceOrdersExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    ShouldAutoSize,
    WithStyles
{
    protected int $branchId;
    protected ?string $search;
    protected ?string $status;

    public function __construct(
        int $branchId,
        ?string $search = null,
        ?string $status = null
    ) {
        $this->branchId = $branchId;
        $this->search = $search;
        $this->status = $status;
    }

    public function collection(): Collection
    {
        $query = ServiceOrder::query()
            ->with([
                'customer',
                'branch',
                'device',
                'usuarioRecibio',
                'tecnico',
            ])
            ->where('branch_id', $this->branchId);

        /*
        |--------------------------------------------------------------------------
        | BÚSQUEDA
        |--------------------------------------------------------------------------
        */

        $search = trim((string) $this->search);

        if ($search !== '') {
            $query->where(function ($query) use ($search) {

                if (is_numeric($search)) {
                    $query->orWhere('id', (int) $search);
                }

                $query->orWhere('estado', 'like', "%{$search}%");

                $query->orWhereHas('customer', function ($customer) use ($search) {
                    $customer
                        ->where('nombre', 'like', "%{$search}%")
                        ->orWhere('apellido_paterno', 'like', "%{$search}%")
                        ->orWhere('apellido_materno', 'like', "%{$search}%")
                        ->orWhere('telefono', 'like', "%{$search}%")
                        ->orWhere('whatsapp', 'like', "%{$search}%")
                        ->orWhere('correo', 'like', "%{$search}%");
                });

                $query->orWhereHas('device', function ($device) use ($search) {
                    $device
                        ->where('imei_numero_serie', 'like', "%{$search}%")
                        ->orWhere('marca', 'like', "%{$search}%")
                        ->orWhere('modelo', 'like', "%{$search}%")
                        ->orWhere('tipo_equipo', 'like', "%{$search}%");
                });

                $query->orWhereHas('usuarioRecibio', function ($user) use ($search) {
                    $user
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });

                $query->orWhereHas('tecnico', function ($user) use ($search) {
                    $user
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            });
        }

        /*
        |--------------------------------------------------------------------------
        | FILTRO POR ESTADO
        |--------------------------------------------------------------------------
        */

        switch ($this->status) {

            case 'pendientes':
                $query->whereNotIn('estado', [
                    'entregada',
                    'cancelada',
                ]);
                break;

            case 'reparadas':
                $query->whereIn('estado', [
                    'reparada',
                    'lista_para_entrega',
                ]);
                break;

            case 'entregadas':
                $query->where('estado', 'entregada');
                break;

            case 'recibida':
            case 'en_revision':
            case 'esperando_autorizacion':
            case 'en_reparacion':
            case 'reparada':
            case 'lista_para_entrega':
            case 'entregada':
            case 'cancelada':
                $query->where('estado', $this->status);
                break;
        }

        return $query
            ->latest()
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | ENCABEZADOS
    |--------------------------------------------------------------------------
    */

    public function headings(): array
    {
        return [
            'Orden',
            'Fecha de registro',
            'Cliente',
            'Teléfono',
            'WhatsApp',
            'Correo',
            'Sucursal',
            'Tipo de equipo',
            'Marca',
            'Modelo',
            'IMEI / Número de serie',
            'Color',
            'Estado',
            'Problema reportado',
            'Solución',
            'Técnico',
            'Recibió',
            'Fecha reparación programada',
            'Fecha entrega prometida',
            'Hora entrega',
            'Garantía',
            'Costo total',
            'Anticipo',
            'Saldo pendiente',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | DATOS DE CADA FILA
    |--------------------------------------------------------------------------
    */

    public function map($serviceOrder): array
    {
        $customer = $serviceOrder->customer;
        $device = $serviceOrder->device;

        $customerName = trim(
            ($customer->nombre ?? '') . ' ' .
            ($customer->apellido_paterno ?? '') . ' ' .
            ($customer->apellido_materno ?? '')
        );

        $saldo = max(
            0,
            (float) $serviceOrder->costo_total -
            (float) $serviceOrder->anticipo
        );

        $statusLabels = [
            'recibida' => 'Recibida',
            'en_revision' => 'En revisión',
            'esperando_autorizacion' => 'Esperando autorización',
            'en_reparacion' => 'En reparación',
            'reparada' => 'Reparada',
            'lista_para_entrega' => 'Lista para entrega',
            'entregada' => 'Entregada',
            'cancelada' => 'Cancelada',
        ];

        return [
            '#' . str_pad(
                $serviceOrder->id,
                5,
                '0',
                STR_PAD_LEFT
            ),

            optional($serviceOrder->created_at)->format('d/m/Y H:i'),

            $customerName ?: 'Cliente sin nombre',

            $customer->telefono ?? '',

            $customer->whatsapp ?? '',

            $customer->correo ?? '',

            $serviceOrder->branch->nombre ?? '',

            $device->tipo_equipo ?? '',

            $device->marca ?? '',

            $device->modelo ?? '',

            $device->imei_numero_serie ?? '',

            $device->color ?? '',

            $statusLabels[$serviceOrder->estado] ??
                ucfirst(
                    str_replace(
                        '_',
                        ' ',
                        $serviceOrder->estado ?? ''
                    )
                ),

            $serviceOrder->problema_reportado ?? '',

            $serviceOrder->solucion ?? '',

            $serviceOrder->tecnico->name ?? 'Sin asignar',

            $serviceOrder->usuarioRecibio->name ?? '',

            optional(
                $serviceOrder->fecha_reparacion_programada
            )->format('d/m/Y'),

            optional(
                $serviceOrder->fecha_entrega_prometida
            )->format('d/m/Y'),

            $serviceOrder->hora_entrega_prometida
                ? \Carbon\Carbon::parse(
                    $serviceOrder->hora_entrega_prometida
                )->format('H:i')
                : '',

            $serviceOrder->tiene_garantia
                ? 'Sí'
                : 'No',

            (float) $serviceOrder->costo_total,

            (float) $serviceOrder->anticipo,

            $saldo,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | ESTILOS DE EXCEL
    |--------------------------------------------------------------------------
    */

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                ],
            ],
        ];
    }
}