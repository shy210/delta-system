<?php

namespace App\Exports;

use App\Models\Sale;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SalesExport implements
    FromCollection,
    WithHeadings,
    ShouldAutoSize,
    WithStyles,
    WithEvents,
    WithColumnFormatting
{
    public function __construct(
        private int $branchId,
        private array $filters = []
    ) {
    }

    /*
    |--------------------------------------------------------------------------
    | Encabezados
    |--------------------------------------------------------------------------
    */

    public function headings(): array
    {
        return [
            'Folio',
            'Cliente',
            'Usuario',
            'Caja',
            'Tipo de venta',
            'Subtotal',
            'Descuento',
            'Total',
            'Estado',
            'Fecha',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Datos
    |--------------------------------------------------------------------------
    */

    public function collection(): Collection
    {
        $query = Sale::where(
            'sucursal_id',
            $this->branchId
        )
            ->with([
                'customer',
                'user',
                'caja',
            ])
            ->orderByDesc('id');

        /*
        |--------------------------------------------------------------------------
        | Búsqueda
        |--------------------------------------------------------------------------
        */

        if (!empty($this->filters['buscar'])) {
            $buscar = trim(
                $this->filters['buscar']
            );

            $query->where(function ($q) use ($buscar) {
                $q->where(
                    'folio',
                    'like',
                    "%{$buscar}%"
                )
                    ->orWhereHas(
                        'customer',
                        function ($customer) use ($buscar) {
                            $customer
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

        /*
        |--------------------------------------------------------------------------
        | Filtros de tiempo
        |--------------------------------------------------------------------------
        */

        $tiempo = $this->filters['tiempo'] ?? null;

        switch ($tiempo) {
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

        /*
        |--------------------------------------------------------------------------
        | Convertir ventas
        |--------------------------------------------------------------------------
        */

        return $query
            ->get()
            ->map(function (Sale $venta) {
                $cliente = 'Venta mostrador';

                if ($venta->customer) {
                    $cliente = trim(
                        $venta->customer->nombre . ' ' .
                        $venta->customer->apellido_paterno . ' ' .
                        $venta->customer->apellido_materno
                    );

                    if ($cliente === '') {
                        $cliente = 'Cliente registrado';
                    }
                }

                return [
                    $venta->folio,

                    $cliente,

                    $venta->user?->name
                        ?? 'Sin usuario',

                    $venta->caja?->nombre
                        ?? 'Sin caja',

                    $venta->tipo_venta === 'credito'
                        ? 'Crédito'
                        : 'Contado',

                    (float) $venta->subtotal,

                    (float) $venta->descuento,

                    (float) $venta->total,

                    $venta->estado === 'cancelada'
                        ? 'Cancelada'
                        : 'Completada',

                    $venta->created_at,
                ];
            });
    }

    /*
    |--------------------------------------------------------------------------
    | Formatos
    |--------------------------------------------------------------------------
    */

    public function columnFormats(): array
    {
        return [
            'F' => '$#,##0.00',
            'G' => '$#,##0.00',
            'H' => '$#,##0.00',
            'J' => 'dd/mm/yyyy hh:mm',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Estilos del encabezado
    |--------------------------------------------------------------------------
    */

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'size' => 11,
                    'color' => [
                        'rgb' => 'FFFFFF',
                    ],
                ],

                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'rgb' => '0F172A',
                    ],
                ],

                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],

                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => [
                            'rgb' => 'CBD5E1',
                        ],
                    ],
                ],
            ],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Configuración de la hoja
    |--------------------------------------------------------------------------
    */

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $highestRow = $sheet->getHighestRow();

                /*
                |--------------------------------------------------------------------------
                | Congelar encabezado
                |--------------------------------------------------------------------------
                */

                $sheet->freezePane('A2');

                /*
                |--------------------------------------------------------------------------
                | Altura del encabezado
                |--------------------------------------------------------------------------
                */

                $sheet
                    ->getRowDimension(1)
                    ->setRowHeight(28);

                /*
                |--------------------------------------------------------------------------
                | Filtros de Excel
                |--------------------------------------------------------------------------
                */

                if ($highestRow >= 1) {
                    $sheet->setAutoFilter(
                        "A1:J{$highestRow}"
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | Bordes
                |--------------------------------------------------------------------------
                */

                $sheet
                    ->getStyle(
                        "A1:J{$highestRow}"
                    )
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(
                        Border::BORDER_THIN
                    )
                    ->getColor()
                    ->setRGB('CBD5E1');

                /*
                |--------------------------------------------------------------------------
                | Alineación general
                |--------------------------------------------------------------------------
                */

                $sheet
                    ->getStyle(
                        "A1:J{$highestRow}"
                    )
                    ->getAlignment()
                    ->setVertical(
                        Alignment::VERTICAL_CENTER
                    );

                /*
                |--------------------------------------------------------------------------
                | Folio
                |--------------------------------------------------------------------------
                */

                $sheet
                    ->getStyle("A2:A{$highestRow}")
                    ->getAlignment()
                    ->setHorizontal(
                        Alignment::HORIZONTAL_CENTER
                    );

                /*
                |--------------------------------------------------------------------------
                | Caja y tipo de venta
                |--------------------------------------------------------------------------
                */

                $sheet
                    ->getStyle("D2:E{$highestRow}")
                    ->getAlignment()
                    ->setHorizontal(
                        Alignment::HORIZONTAL_CENTER
                    );

                /*
                |--------------------------------------------------------------------------
                | Estado y fecha
                |--------------------------------------------------------------------------
                */

                $sheet
                    ->getStyle("I2:J{$highestRow}")
                    ->getAlignment()
                    ->setHorizontal(
                        Alignment::HORIZONTAL_CENTER
                    );

                /*
                |--------------------------------------------------------------------------
                | Valores monetarios
                |--------------------------------------------------------------------------
                */

                $sheet
                    ->getStyle("F2:H{$highestRow}")
                    ->getNumberFormat()
                    ->setFormatCode(
                        '$#,##0.00'
                    );

                /*
                |--------------------------------------------------------------------------
                | Filas alternadas
                |--------------------------------------------------------------------------
                */

                for ($row = 2; $row <= $highestRow; $row++) {
                    if ($row % 2 === 0) {
                        $sheet
                            ->getStyle("A{$row}:J{$row}")
                            ->getFill()
                            ->setFillType(
                                Fill::FILL_SOLID
                            )
                            ->getStartColor()
                            ->setRGB('F8FAFC');
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | Total destacado
                |--------------------------------------------------------------------------
                */

                $sheet
                    ->getStyle("H2:H{$highestRow}")
                    ->getFont()
                    ->setBold(true);

                /*
                |--------------------------------------------------------------------------
                | Anchos
                |--------------------------------------------------------------------------
                */

                $widths = [
                    'A' => 16,
                    'B' => 30,
                    'C' => 25,
                    'D' => 18,
                    'E' => 18,
                    'F' => 16,
                    'G' => 16,
                    'H' => 16,
                    'I' => 16,
                    'J' => 22,
                ];

                foreach ($widths as $column => $width) {
                    $sheet
                        ->getColumnDimension($column)
                        ->setWidth($width);
                }

                /*
                |--------------------------------------------------------------------------
                | Configuración de impresión
                |--------------------------------------------------------------------------
                */

                $sheet
                    ->getPageSetup()
                    ->setOrientation(
                        \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE
                    );

                $sheet
                    ->getPageSetup()
                    ->setFitToWidth(1);

                $sheet
                    ->getPageSetup()
                    ->setFitToHeight(0);
            },
        ];
    }
}
