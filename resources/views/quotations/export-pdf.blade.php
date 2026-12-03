<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <title>
        Cotizaciones
        {{ $activeBranch->nombre }}
    </title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            background: #ffffff;
            color: #1e293b;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #0891b2;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .title {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
            color: #0f172a;
        }

        .subtitle {
            margin-top: 5px;
            color: #64748b;
            font-size: 12px;
        }

        .branch {
            text-align: right;
            font-size: 12px;
            color: #475569;
        }

        .branch strong {
            display: block;
            margin-bottom: 4px;
            color: #0f172a;
            font-size: 14px;
        }

        .search {
            margin-bottom: 15px;
            padding: 8px 10px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            color: #475569;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            display: table-header-group;
        }

        th {
            padding: 9px 8px;
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            color: #475569;
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
        }

        td {
            padding: 8px;
            border: 1px solid #e2e8f0;
            vertical-align: top;
        }

        .text-right {
            text-align: right;
        }

        .total {
            font-weight: 700;
        }

        .empty {
            padding: 30px;
            text-align: center;
            color: #64748b;
        }

        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
            color: #64748b;
            font-size: 10px;
        }

        @media print {
            body {
                padding: 15px;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>

    <div class="header">

        <div>
            <h1 class="title">
                Cotizaciones
            </h1>

            <div class="subtitle">
                Reporte de cotizaciones
            </div>
        </div>

        <div class="branch">
            <strong>
                {{ $activeBranch->nombre }}
            </strong>

            Fecha:
            {{ now()->format('d/m/Y H:i') }}
        </div>

    </div>

    @if ($search)
        <div class="search">
            Filtro aplicado:
            <strong>
                {{ $search }}
            </strong>
        </div>
    @endif

    <table>

        <thead>
            <tr>
                <th>#</th>
                <th>Cliente</th>
                <th class="text-right">Total</th>
                <th>Fecha de Cotización</th>
                <th>Vencimiento</th>
                <th>Fecha de registro</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($quotations as $quotation)

                <tr>

                    <td>
                        {{ $quotation->folio }}
                    </td>

                    <td>
                        {{ trim(
                            $quotation->cliente?->nombre . ' ' .
                            $quotation->cliente?->apellido_paterno . ' ' .
                            $quotation->cliente?->apellido_materno
                        ) }}
                    </td>

                    <td class="text-right total">
                        ${{ number_format((float) $quotation->total, 2) }}
                    </td>

                    <td>
                        {{ optional($quotation->fecha_creacion)->format('d/m/Y') }}
                    </td>

                    <td>
                        {{ $quotation->fecha_vencimiento
                            ? $quotation->fecha_vencimiento->format('d/m/Y')
                            : 'Sin vencimiento'
                        }}
                    </td>

                    <td>
                        {{ optional($quotation->created_at)->format('d/m/Y H:i') }}
                    </td>

                </tr>

            @empty

                <tr>
                    <td
                        colspan="6"
                        class="empty"
                    >
                        Ningún dato disponible en esta tabla
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    <div class="footer">
        Total de cotizaciones:
        <strong>{{ $quotations->count() }}</strong>
    </div>

    <script>
        window.addEventListener('load', function () {
            setTimeout(function () {
                window.print();
            }, 300);
        });
    </script>

</body>
</html>