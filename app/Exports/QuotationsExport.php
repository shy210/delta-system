<?php

namespace App\Exports;

use App\Models\Quotation;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class QuotationsExport implements
    FromQuery,
    WithHeadings,
    WithMapping,
    WithStyles,
    WithTitle
{
    public function __construct(
        private readonly int $branchId,
        private readonly ?string $search = null
    ) {
    }

    public function query(): Builder
    {
        return Quotation::query()
            ->where('sucursal_id', $this->branchId)
            ->with([
                'cliente',
                'usuario',
            ])
            ->when($this->search, function ($query) {
                $search = $this->search;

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
            ->latest();
    }

    public function headings(): array
    {
        return [
            '#',
            'Cliente',
            'Total',
            'Fecha de Cotización',
            'Vencimiento',
            'Fecha de registro',
        ];
    }

    public function map($quotation): array
    {
        $customer = $quotation->cliente;

        $customerName = $customer
            ? trim(
                $customer->nombre . ' ' .
                $customer->apellido_paterno . ' ' .
                $customer->apellido_materno
            )
            : 'Sin cliente';

        return [
            $quotation->folio,

            $customerName,

            number_format(
                (float) $quotation->total,
                2,
                '.',
                ''
            ),

            optional($quotation->fecha_creacion)
                ->format('d/m/Y'),

            $quotation->fecha_vencimiento
                ? $quotation->fecha_vencimiento->format('d/m/Y')
                : 'Sin vencimiento',

            optional($quotation->created_at)
                ->format('d/m/Y H:i'),
        ];
    }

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

    public function title(): string
    {
        return 'Cotizaciones';
    }
}