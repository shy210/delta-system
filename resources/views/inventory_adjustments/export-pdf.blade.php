<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <title>Ajustes de inventario</title>

    <style>
        @page {
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #0f172a;
        }

        h1 {
            margin: 0;
            font-size: 18px;
        }

        .header {
            margin-bottom: 10px;
        }

        .subtitle {
            margin-top: 5px;
            color: #64748b;
            font-size: 9px;
        }

        .branch {
            margin-top: 6px;
            color: #0891b2;
            font-size: 9px;
            font-weight: bold;
        }

        .filter {
            margin-top: 8px;
            padding: 6px 8px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #475569;
            font-size: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
        }

        th {
            background: #0f172a;
            color: white;
            padding: 7px 6px;
            text-align: left;
            font-size: 7.5px;
        }

        td {
            border-bottom: 1px solid #e2e8f0;
            padding: 6px;
            vertical-align: top;
            font-size: 8px;
        }

        tr:nth-child(even) td {
            background: #f8fafc;
        }

        .entrada {
            color: #047857;
            font-weight: bold;
        }

        .salida {
            color: #c2410c;
            font-weight: bold;
        }

        .aprobado {
            color: #047857;
            font-weight: bold;
        }

        .rechazado {
            color: #b91c1c;
            font-weight: bold;
        }

        .pendiente {
            color: #b45309;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            padding: 20px;
            color: #64748b;
        }

        .footer {
            margin-top: 18px;
            color: #64748b;
            font-size: 8px;
        }

        .footer strong {
            color: #334155;
        }
    </style>
</head>

<body>

    <div class="header">

        <h1>
            Ajustes de inventario
        </h1>

        <div class="subtitle">
            Reporte generado el {{ now()->format('d/m/Y H:i') }}
        </div>

        <div class="branch">
            Sucursal: {{ $activeBranch->nombre }}
        </div>

        @if ($search)
            <div class="filter">
                Filtro aplicado: "{{ $search }}"
            </div>
        @endif

    </div>

    <table>
        <thead>
            <tr>
                <th>Tipo</th>
                <th>Operación</th>
                <th>Producto</th>
                <th>Código</th>
                <th>Cantidad</th>
                <th>Fecha registro</th>
                <th>Usuario registro</th>
                <th>Usuario aprobó</th>
                <th>Fecha aprobó</th>
                <th>Estatus</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($adjustments as $adjustment)

                <tr>

                    {{-- Tipo --}}
                    <td>
                        <span class="{{ $adjustment->tipo }}">
                            {{ $adjustment->tipo === 'entrada' ? 'Entrada' : 'Salida' }}
                        </span>
                    </td>

                    {{-- Operación --}}
                    <td>
                        {{ $adjustment->descripcion ?: 'Ajuste de inventario' }}
                    </td>

                    {{-- Producto --}}
                    <td>
                        {{ $adjustment->producto?->nombre ?? 'Producto eliminado' }}
                    </td>

                    {{-- Código --}}
                    <td>
                        {{ $adjustment->codigo_barras ?? $adjustment->producto?->codigo ?? '—' }}
                    </td>

                    {{-- Cantidad --}}
                    <td>
                        {{ number_format((float) $adjustment->cantidad, 2) }}
                    </td>

                    {{-- Fecha registro --}}
                    <td>
                        {{ $adjustment->created_at?->format('d/m/Y H:i') ?? '—' }}
                    </td>

                    {{-- Usuario registro --}}
                    <td>
                        {{ $adjustment->usuarioRegistro?->name ?? '—' }}
                    </td>

                    {{-- Usuario aprobación --}}
                    <td>
                        {{ $adjustment->usuarioAprobo?->name ?? '—' }}
                    </td>

                    {{-- Fecha aprobación --}}
                    <td>
                        {{ $adjustment->fecha_aprobacion?->format('d/m/Y H:i') ?? '—' }}
                    </td>

                    {{-- Estatus --}}
                    <td>

                        @if ($adjustment->estatus === 'aprobado')

                            <span class="aprobado">
                                Aprobado
                            </span>

                        @elseif ($adjustment->estatus === 'rechazado')

                            <span class="rechazado">
                                Rechazado
                            </span>

                        @else

                            <span class="pendiente">
                                Pendiente
                            </span>

                        @endif

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="10" class="empty">
                        No hay ajustes registrados en esta sucursal.
                    </td>
                </tr>

            @endforelse

        </tbody>
    </table>

    <div class="footer">
        <strong>Sucursal:</strong>
        {{ $activeBranch->nombre }}

        &nbsp;&nbsp;|&nbsp;&nbsp;

        <strong>Total de registros:</strong>
        {{ $adjustments->count() }}
    </div>

</body>
</html>