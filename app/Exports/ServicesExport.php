<?php

namespace App\Exports;

use App\Models\Branch;
use App\Models\Service;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ServicesExport implements
    FromCollection,
    WithHeadings,
    WithStyles,
    ShouldAutoSize,
    WithEvents
{
    protected int $branchId;
    protected string $search;

    public function __construct(
        int $branchId,
        string $search = ''
    ) {
        $this->branchId = $branchId;
        $this->search = $search;
    }

    public function collection(): Collection
    {
        return Service::query()
            ->where('branch_id', $this->branchId)
            ->when(
                $this->search !== '',
                function ($query) {
                    $query->where(function ($q) {
                        $q->where(
                            'nombre',
                            'like',
                            "%{$this->search}%"
                        )
                        ->orWhere(
                            'descripcion',
                            'like',
                            "%{$this->search}%"
                        )
                        ->orWhere(
                            'tipo',
                            'like',
                            "%{$this->search}%"
                        )
                        ->orWhere(
                            'marca',
                            'like',
                            "%{$this->search}%"
                        )
                        ->orWhere(
                            'modelo',
                            'like',
                            "%{$this->search}%"
                        )
                        ->orWhere(
                            'codigo',
                            'like',
                            "%{$this->search}%"
                        )
                        ->orWhere(
                            'categoria',
                            'like',
                            "%{$this->search}%"
                        );
                    });
                }
            )
            ->orderBy('nombre')
            ->get([
                'codigo',
                'nombre',
                'descripcion',
                'precio',
                'marca',
                'modelo',
                'tipo',
                'activo',
            ]);
    }

    public function headings(): array
    {
        return [
            'Código',
            'Nombre',
            'Descripción',
            'Precio',
            'Marca',
            'Modelo',
            'Tipo',
            'Estado',
        ];
    }

    public function styles(Worksheet $sheet): array|null
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'size' => 12,
                ],
                'alignment' => [
                    'vertical' => 'center',
                ],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                /*
                |--------------------------------------------------------------------------
                | Espacio superior para encabezado del reporte
                |--------------------------------------------------------------------------
                */

                $sheet->insertNewRowBefore(1, 4);

                /*
                |--------------------------------------------------------------------------
                | Información principal
                |--------------------------------------------------------------------------
                */

                $sheet->setCellValue(
                    'A1',
                    'DELTA SYSTEM'
                );

                $sheet->mergeCells('A1:H1');

                $sheet->getStyle('A1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 20,
                    ],
                    'alignment' => [
                        'horizontal' => 'left',
                        'vertical' => 'center',
                    ],
                ]);

                $sheet->setCellValue(
                    'A2',
                    'Catálogo de servicios'
                );

                $sheet->mergeCells('A2:H2');

                $sheet->getStyle('A2')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 13,
                    ],
                    'alignment' => [
                        'vertical' => 'center',
                    ],
                ]);

                /*
                |--------------------------------------------------------------------------
                | Fecha
                |--------------------------------------------------------------------------
                */

                $sheet->setCellValue(
                    'A3',
                    'Reporte generado:'
                );

                $sheet->setCellValue(
                    'B3',
                    now()->format('d/m/Y H:i')
                );

                /*
                |--------------------------------------------------------------------------
                | Sucursal
                |--------------------------------------------------------------------------
                */

                $sheet->setCellValue(
                    'A4',
                    'Sucursal:'
                );

                $branchName = Branch::find(
                    $this->branchId
                )?->nombre ?? 'Sucursal activa';

                $sheet->setCellValue(
                    'B4',
                    $branchName
                );

                /*
                |--------------------------------------------------------------------------
                | Filtro de búsqueda
                |--------------------------------------------------------------------------
                */

                if ($this->search !== '') {

                    $sheet->setCellValue(
                        'D3',
                        'Filtro aplicado:'
                    );

                    $sheet->setCellValue(
                        'E3',
                        $this->search
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | Etiquetas superiores
                |--------------------------------------------------------------------------
                */

                $sheet->getStyle('A3:A4')->applyFromArray([
                    'font' => [
                        'bold' => true,
                    ],
                ]);

                if ($this->search !== '') {

                    $sheet->getStyle('D3')->applyFromArray([
                        'font' => [
                            'bold' => true,
                        ],
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | Encabezados de tabla
                |--------------------------------------------------------------------------
                */

                $sheet->getStyle('A5:H5')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 11,
                    ],
                    'alignment' => [
                        'horizontal' => 'center',
                        'vertical' => 'center',
                        'wrapText' => true,
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => 'thin',
                        ],
                    ],
                ]);

                /*
                |--------------------------------------------------------------------------
                | Datos
                |--------------------------------------------------------------------------
                */

                $highestRow = $sheet->getHighestRow();

                if ($highestRow >= 6) {

                    $sheet->getStyle(
                        "A6:H{$highestRow}"
                    )->applyFromArray([
                        'alignment' => [
                            'vertical' => 'center',
                            'wrapText' => true,
                        ],
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => 'thin',
                            ],
                        ],
                    ]);

                    /*
                    |--------------------------------------------------------------------------
                    | Formato de precio
                    |--------------------------------------------------------------------------
                    */

                    $sheet->getStyle(
                        "D6:D{$highestRow}"
                    )
                    ->getNumberFormat()
                    ->setFormatCode('$#,##0.00');

                    /*
                    |--------------------------------------------------------------------------
                    | Estado
                    |--------------------------------------------------------------------------
                    */

                    for ($row = 6; $row <= $highestRow; $row++) {

                        $estado = $sheet
                            ->getCell("H{$row}")
                            ->getValue();

                        $sheet->setCellValue(
                            "H{$row}",
                            $estado ? 'Activo' : 'Inactivo'
                        );

                        $sheet->getStyle(
                            "H{$row}"
                        )
                        ->getAlignment()
                        ->setHorizontal('center');
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | Anchos de columnas
                |--------------------------------------------------------------------------
                */

                $sheet->getColumnDimension('A')
                    ->setWidth(15);

                $sheet->getColumnDimension('B')
                    ->setWidth(28);

                $sheet->getColumnDimension('C')
                    ->setWidth(45);

                $sheet->getColumnDimension('D')
                    ->setWidth(16);

                $sheet->getColumnDimension('E')
                    ->setWidth(20);

                $sheet->getColumnDimension('F')
                    ->setWidth(22);

                $sheet->getColumnDimension('G')
                    ->setWidth(20);

                $sheet->getColumnDimension('H')
                    ->setWidth(16);

                /*
                |--------------------------------------------------------------------------
                | Altura de filas
                |--------------------------------------------------------------------------
                */

                $sheet->getRowDimension(1)
                    ->setRowHeight(30);

                $sheet->getRowDimension(2)
                    ->setRowHeight(22);

                $sheet->getRowDimension(5)
                    ->setRowHeight(28);

                /*
                |--------------------------------------------------------------------------
                | Congelar encabezados
                |--------------------------------------------------------------------------
                */

                $sheet->freezePane('A6');

                /*
                |--------------------------------------------------------------------------
                | Filtro automático
                |--------------------------------------------------------------------------
                */

                if ($highestRow >= 5) {

                    $sheet->setAutoFilter(
                        "A5:H{$highestRow}"
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | Configuración de impresión
                |--------------------------------------------------------------------------
                */

                $sheet->getPageSetup()
                    ->setOrientation(
                        \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE
                    );

                $sheet->getPageSetup()
                    ->setPaperSize(
                        \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_LETTER
                    );

                $sheet->getPageSetup()
                    ->setFitToWidth(1);

                $sheet->getPageSetup()
                    ->setFitToHeight(0);

                /*
                |--------------------------------------------------------------------------
                | Márgenes
                |--------------------------------------------------------------------------
                */

                $sheet->getPageMargins()
                    ->setTop(0.5);

                $sheet->getPageMargins()
                    ->setRight(0.5);

                $sheet->getPageMargins()
                    ->setBottom(0.5);

                $sheet->getPageMargins()
                    ->setLeft(0.5);

                /*
                |--------------------------------------------------------------------------
                | Repetir encabezado al imprimir
                |--------------------------------------------------------------------------
                */

                $sheet->getPageSetup()
                    ->setRowsToRepeatAtTopByStartAndEnd(
                        5,
                        5
                    );
            },
        ];
    }
}