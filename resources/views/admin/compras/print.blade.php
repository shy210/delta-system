<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Imprimir compras</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            color: #111827;
            font-size: 12px;
        }

        h1 {
            margin-bottom: 4px;
        }

        .subtitle {
            color: #6b7280;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #d1d5db;
            padding: 7px;
        }

        th {
            background: #f1f5f9;
            text-align: left;
        }

        .right {
            text-align: right;
        }

        .center {
            text-align: center;
        }

        .footer {
            margin-top: 20px;
            color: #6b7280;
        }

        @media print {

            body {
                font-size: 10px;
            }

            .no-print {
                display: none;
            }

            @page {
                size: landscape;
                margin: 12mm;
            }

        }

    </style>

</head>

<body>

    <div class="no-print" style="margin-bottom: 20px;">

        <button
            onclick="window.print()"
            style="padding: 10px 18px; cursor: pointer;"
        >
            Imprimir
        </button>

    </div>

    <h1>Lista de compras</h1>

    <div class="subtitle">
        Compras registradas en Delta System
    </div>

    <table>

        <thead>

            <tr>

                <th>ID</th>
                <th>Folio</th>
                <th>Sucursal</th>
                <th>Proveedor</th>
                <th>Fecha compra</th>
                <th class="right">Subtotal</th>
                <th class="right">Costo envío</th>
                <th class="right">Total</th>

            </tr>

        </thead>

        <tbody>

            @forelse($compras as $compra)

                <tr>

                    <td>
                        #{{ $compra->id }}
                    </td>

                    <td>
                        {{ $compra->folio ?: 'Sin folio' }}
                    </td>

                    <td>
                        {{ $compra->sucursal?->nombre ?? '—' }}
                    </td>

                    <td>
                        {{ $compra->proveedor?->nombre ?? '—' }}
                    </td>

                    <td>
                        {{ $compra->fecha_compra?->format('d/m/Y') ?? '—' }}
                    </td>

                    <td class="right">
                        ${{ number_format((float) $compra->subtotal, 2) }}
                    </td>

                    <td class="right">
                        ${{ number_format((float) $compra->costo_envio, 2) }}
                    </td>

                    <td class="right">
                        ${{ number_format((float) $compra->total, 2) }}
                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="8" class="center">
                        No hay compras registradas.
                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>

    <div class="footer">
        Generado por Delta System · {{ now()->format('d/m/Y H:i') }}
    </div>

    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>

</body>

</html>