<?php

namespace App\Exports;

use App\Models\Location;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LocationsExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    ShouldAutoSize,
    WithStyles,
    WithTitle
{
    public function __construct(
        private int $branchId,
        private string $search = ''
    ) {
    }

    /**
     * Obtiene únicamente las locaciones
     * pertenecientes a la sucursal activa.
     */
    public function collection(): Collection
    {
        return Location::with(['user', 'branch'])
            ->where('branch_id', $this->branchId)
            ->when($this->search !== '', function ($query) {
                $query->where(
                    'nombre',
                    'like',
                    '%' . $this->search . '%'
                );
            })
            ->latest()
            ->get();
    }

    /**
     * Nombre de la hoja de Excel.
     */
    public function title(): string
    {
        return 'Locaciones';
    }

    /**
     * Encabezados.
     */
    public function headings(): array
    {
        return [
            'Nombre',
            'Usuario Registro',
            'Sucursal',
            'Fecha de registro',
        ];
    }

    /**
     * Datos de cada fila.
     */
    public function map($location): array
    {
        return [
            $location->nombre,
            $location->user?->name ?? 'Sin usuario',
            $location->branch?->nombre ?? 'Sin sucursal',
            $location->created_at?->format('d/m/Y H:i') ?? '',
        ];
    }

    /**
     * Estilos generales.
     */
    public function styles(Worksheet $sheet): array
    {
        /*
         * Obtener la última fila generada.
         */
        $highestRow = $sheet->getHighestRow();

        /*
         * Congelar encabezados.
         */
        $sheet->freezePane('A2');

        /*
         * Altura del encabezado.
         */
        $sheet->getRowDimension(1)->setRowHeight(28);

        /*
         * Encabezados.
         */
        $sheet->getStyle('A1:D1')->applyFromArray([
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
                    'rgb' => '0891B2',
                ],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'border' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => [
                        'rgb' => 'CBD5E1',
                    ],
                ],
            ],
        ]);

        /*
         * Cuerpo de la tabla.
         */
        if ($highestRow >= 2) {

            $sheet->getStyle(
                'A2:D' . $highestRow
            )->applyFromArray([
                'font' => [
                    'size' => 10,
                    'color' => [
                        'rgb' => '334155',
                    ],
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'border' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => [
                            'rgb' => 'E2E8F0',
                        ],
                    ],
                ],
            ]);

            /*
             * Centrar usuario y fecha.
             */
            $sheet->getStyle(
                'B2:B' . $highestRow
            )->getAlignment()->setHorizontal(
                Alignment::HORIZONTAL_LEFT
            );

            $sheet->getStyle(
                'D2:D' . $highestRow
            )->getAlignment()->setHorizontal(
                Alignment::HORIZONTAL_CENTER
            );

            /*
             * Filas alternadas.
             */
            for ($row = 2; $row <= $highestRow; $row++) {

                if ($row % 2 === 0) {
                    $sheet->getStyle(
                        'A' . $row . ':D' . $row
                    )->getFill()->setFillType(
                        Fill::FILL_SOLID
                    );

                    $sheet->getStyle(
                        'A' . $row . ':D' . $row
                    )->getFill()->getStartColor()->setRGB(
                        'F8FAFC'
                    );
                }
            }
        }

        /*
         * Ancho mínimo de columnas.
         */
        $sheet->getColumnDimension('A')->setWidth(28);
        $sheet->getColumnDimension('B')->setWidth(28);
        $sheet->getColumnDimension('C')->setWidth(28);
        $sheet->getColumnDimension('D')->setWidth(22);

        /*
         * Alineación vertical general.
         */
        $sheet->getStyle(
            'A1:D' . max($highestRow, 1)
        )->getAlignment()->setVertical(
            Alignment::VERTICAL_CENTER
        );

        /*
         * Agregar autofiltro.
         */
        $sheet->setAutoFilter(
            'A1:D' . max($highestRow, 1)
        );

        return [];
    }
}
