<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PurchasesExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    ShouldAutoSize,
    WithStyles
{
    public function __construct(
        private Collection $compras
    ) {
    }

    public function collection(): Collection
    {
        return $this->compras;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Folio',
            'Sucursal',
            'Proveedor',
            'Fecha compra',
            'Subtotal',
            'Costo envío',
            'Total',
        ];
    }

    public function map($compra): array
    {
        return [
            $compra->id,
            $compra->folio ?: 'Sin folio',
            $compra->sucursal?->nombre ?? '—',
            $compra->proveedor?->nombre ?? '—',
            $compra->fecha_compra?->format('d/m/Y') ?? '—',
            number_format((float) $compra->subtotal, 2, '.', ''),
            number_format((float) $compra->costo_envio, 2, '.', ''),
            number_format((float) $compra->total, 2, '.', ''),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $lastRow = $sheet->getHighestRow();

        $sheet->getStyle('A1:H1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => [
                    'rgb' => 'FFFFFF',
                ],
            ],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => [
                    'rgb' => '0891B2',
                ],
            ],
            'alignment' => [
                'horizontal' => 'center',
                'vertical' => 'center',
            ],
        ]);

        if ($lastRow > 1) {
            $sheet->getStyle(
                'A1:H' . $lastRow
            )->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => 'thin',
                        'color' => [
                            'rgb' => 'D1D5DB',
                        ],
                    ],
                ],
            ]);
        }

        $sheet->freezePane('A2');

        $sheet->setAutoFilter(
            'A1:H' . max(1, $lastRow)
        );

        return [];
    }
}