<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <title>Lista de ventas</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #1e293b;
        }

        h1 {
            font-size: 18px;
            margin-bottom: 4px;
        }

        p {
            color: #64748b;
            margin-top: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background: #f1f5f9;
            font-weight: bold;
        }

        th,
        td {
            border: 1px solid #cbd5e1;
            padding: 7px;
            text-align: left;
        }

        .right {
            text-align: right;
        }
    </style>

</head>

<body>

    <h1>Lista de ventas</h1>

    <p>
        Reporte de ventas
    </p>

    <table>

        <thead>

            <tr>
                <th>Movimiento</th>
                <th>Cliente</th>
                <th>Subtotal</th>
                <th>Descuento</th>
                <th>Total</th>
                <th>Vendedor</th>
                <th>Fecha</th>
            </tr>

        </thead>

        <tbody>

            @foreach($ventas as $venta)

                <tr>

                    <td>
                        {{ $venta->folio }}
                    </td>

                    <td>
                        @if($venta->cliente)
                            {{ trim(
                                $venta->cliente->nombre . ' ' .
                                $venta->cliente->apellido_paterno . ' ' .
                                $venta->cliente->apellido_materno
                            ) }}
                        @else
                            Público general
                        @endif
                    </td>

                    <td class="right">
                        ${{ number_format((float) $venta->subtotal, 2) }}
                    </td>

                    <td class="right">
                        ${{ number_format((float) $venta->descuento, 2) }}
                    </td>

                    <td class="right">
                        ${{ number_format((float) $venta->total, 2) }}
                    </td>

                    <td>
                        {{ $venta->user?->name ?? '—' }}
                    </td>

                    <td>
                        {{ optional($venta->created_at)->format('d/m/Y H:i') }}
                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

</body>
</html>