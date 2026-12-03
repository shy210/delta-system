<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Lista de ventas</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            color: #111827;
            margin: 30px;
        }

        h1 {
            margin-bottom: 5px;
        }

        .fecha {
            color: #6b7280;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #d1d5db;
            padding: 8px;
            font-size: 12px;
        }

        th {
            background: #f3f4f6;
            text-align: left;
        }

        .right {
            text-align: right;
        }

        @media print {

            body {
                margin: 10px;
            }

            .no-print {
                display: none;
            }

        }

    </style>

</head>

<body>

    <div class="no-print">

        <button
            onclick="window.print()"
            style="
                padding: 10px 16px;
                margin-bottom: 20px;
                cursor: pointer;
            "
        >
            Imprimir
        </button>

    </div>

    <h1>Lista de ventas</h1>

    <div class="fecha">
        Generado el {{ now()->format('d/m/Y H:i') }}
    </div>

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