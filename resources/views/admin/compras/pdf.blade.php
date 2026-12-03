<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Lista de compras</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #1e293b;
        }

        h1 {
            font-size: 20px;
            margin: 0 0 4px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #0891b2;
            color: white;
            padding: 8px;
            text-align: left;
        }

        td {
            padding: 7px 8px;
            border-bottom: 1px solid #e2e8f0;
        }

        .right {
            text-align: right;
        }

        .center {
            text-align: center;
        }

        .total {
            font-weight: bold;
        }

        .footer {
            margin-top: 20px;
            color: #64748b;
            font-size: 9px;
        }

    </style>

</head>

<body>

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

                    <td class="right total">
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

</body>

</html>