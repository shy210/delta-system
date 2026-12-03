<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class UsersExport implements
    FromCollection,
    WithHeadings,
    ShouldAutoSize,
    WithStyles
{
    protected Collection $usuarios;

    public function __construct(Collection $usuarios)
    {
        $this->usuarios = $usuarios;
    }

    public function collection(): Collection
    {
        return $this->usuarios->map(function ($usuario) {
            return [
                'ID' => $usuario->id,
                'Nombre completo' => $usuario->name,
                'Correo' => $usuario->email,
                'País' => $usuario->pais ?? '—',
                'Perfil' => $this->nombrePerfil($usuario->role),
                'Teléfono' => $usuario->telefono ?? '—',
                'Sucursal' => $usuario->branches
                    ->pluck('nombre')
                    ->implode(', ') ?: 'Sin sucursal',
                'Fecha de registro' => optional(
                    $usuario->created_at
                )->format('d/m/Y H:i'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nombre completo',
            'Correo',
            'País',
            'Perfil',
            'Teléfono',
            'Sucursal',
            'Fecha de registro',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $highestRow = $sheet->getHighestRow();
        $highestColumn = $sheet->getHighestColumn();

        $sheet->getStyle(
            'A1:' . $highestColumn . $highestRow
        )->getBorders()->getAllBorders()->setBorderStyle(
            \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
        );

        $sheet->getStyle(
            'A1:' . $highestColumn . '1'
        )->getFont()->setBold(true);

        $sheet->freezePane('A2');

        $sheet->setAutoFilter(
            'A1:' . $highestColumn . $highestRow
        );

        return [];
    }

    private function nombrePerfil(?string $perfil): string
    {
        return match ($perfil) {
            'administrador' => 'Administrador',
            'vendedor' => 'Vendedor',
            'cajero' => 'Cajero',
            'recepcionista' => 'Recepcionista',
            'almacenista' => 'Almacenista',
            'tecnico' => 'Técnico',
            'gerente' => 'Gerente',
            'tecnico_externo' => 'Técnico externo',
            'cobrador_vendedor' => 'Cobrador vendedor',
            'cobrador' => 'Cobrador',
            default => $perfil ?: 'Sin perfil',
        };
    }
}