
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <style>
        body {
            font-family: Arial, sans-serif;
            color: #1f2937;
        }

        .titulo {
            background-color: #0f172a;
            color: #ffffff;
            font-size: 18px;
            font-weight: bold;
            text-align: center;
            padding: 14px;
        }

        .subtitulo {
            background-color: #e2e8f0;
            color: #475569;
            font-size: 11px;
            text-align: center;
            padding: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #0f172a;
            color: #ffffff;
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
            padding: 10px;
            border: 1px solid #cbd5e1;
        }

        td {
            padding: 8px;
            border: 1px solid #cbd5e1;
            vertical-align: middle;
        }

        .folio {
            font-weight: bold;
            color: #0f766e;
        }

        .cliente {
            font-weight: bold;
        }

        .numero {
            text-align: right;
        }

        .centro {
            text-align: center;
        }

        .total {
            font-weight: bold;
        }

        .completada {
            color: #166534;
            font-weight: bold;
        }

        .cancelada {
            color: #b91c1c;
            font-weight: bold;
        }

        .contado {
            color: #0369a1;
            font-weight: bold;
        }

        .credito {
            color: #7c3aed;
            font-weight: bold;
        }

        .sin-datos {
            color: #64748b;
            font-style: italic;
        }

        .vacio {
            text-align: center;
            padding: 20px;
            color: #64748b;
        }
    </style>
</head>

<body>

    <table>
        <tr>
            <td colspan="10" class="titulo">
                REPORTE DE VENTAS — DELTA SYSTEM
            </td>
        </tr>

        <tr>
            <td colspan="10" class="subtitulo">
                Reporte generado el {{ now()->format('d/m/Y H:i') }}
            </td>
        </tr>

        <tr>
            <td colspan="10">&nbsp;</td>
        </tr>

        <tr>
            <th>Folio</th>
            <th>Cliente</th>
            <th>Usuario</th>
            <th>Caja</th>
            <th>Tipo de venta</th>
            <th>Subtotal</th>
            <th>Descuento</th>
            <th>Total</th>
            <th>Estado</th>
            <th>Fecha</th>
        </tr>

        @forelse ($ventas as $venta)

            @php
                $nombreCliente = 'Venta mostrador';

                if ($venta->customer) {
                    $nombreCliente = trim(
                        $venta->customer->nombre . ' ' .
                        $venta->customer->apellido_paterno . ' ' .
                        $venta->customer->apellido_materno
                    );

                    if ($nombreCliente === '') {
                        $nombreCliente = 'Cliente registrado';
                    }
                }

                $tipoVenta = $venta->tipo_venta === 'credito'
                    ? 'Crédito'
                    : 'Contado';

                $estado = $venta->estado === 'cancelada'
                    ? 'Cancelada'
                    : 'Completada';
            @endphp

            <tr>
                <td class="folio centro">
                    {{ $venta->folio }}
                </td>

                <td class="cliente">
                    {{ $nombreCliente }}
                </td>

                <td>
                    {{ $venta->user?->name ?? 'Sin usuario' }}
                </td>

                <td class="centro">
                    {{ $venta->caja?->nombre ?? 'Sin caja' }}
                </td>

                <td class="centro">
                    <span class="{{ $venta->tipo_venta === 'credito' ? 'credito' : 'contado' }}">
                        {{ $tipoVenta }}
                    </span>
                </td>

                <td class="numero">
                    ${{ number_format((float) $venta->subtotal, 2) }}
                </td>

                <td class="numero">
                    ${{ number_format((float) $venta->descuento, 2) }}
                </td>

                <td class="numero total">
                    ${{ number_format((float) $venta->total, 2) }}
                </td>

                <td class="centro">
                    <span class="{{ $venta->estado === 'cancelada' ? 'cancelada' : 'completada' }}">
                        {{ $estado }}
                    </span>
                </td>

                <td class="centro">
                    {{ optional($venta->created_at)->format('d/m/Y H:i') }}
                </td>
            </tr>

        @empty

            <tr>
                <td colspan="10" class="vacio">
                    No hay ventas para mostrar.
                </td>
            </tr>

        @endforelse
    </table>

</body>
</html>