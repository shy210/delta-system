<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <title>Imprimir catálogo de servicios</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #1e293b;
            margin: 30px;
            font-size: 12px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #0891b2;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .title {
            margin: 0;
            font-size: 24px;
            font-weight: bold;
            color: #0f172a;
        }

        .subtitle {
            margin: 5px 0 0;
            color: #64748b;
        }

        .date {
            text-align: right;
            color: #64748b;
            font-size: 11px;
        }

        .search {
            margin-bottom: 15px;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #f8fafc;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #0f172a;
            color: white;
            padding: 9px 7px;
            text-align: left;
            font-size: 11px;
        }

        td {
            padding: 9px 7px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
        }

        tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .price {
            font-weight: bold;
            white-space: nowrap;
        }

        .code {
            display: block;
            margin-top: 3px;
            color: #94a3b8;
            font-size: 10px;
        }

        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #cbd5e1;
            text-align: center;
            color: #64748b;
            font-size: 10px;
        }

        @media print {

            body {
                margin: 10mm;
            }

            .no-print {
                display: none !important;
            }

            .header {
                break-inside: avoid;
            }

            table {
                page-break-inside: auto;
            }

            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }

            thead {
                display: table-header-group;
            }

            @page {
                size: landscape;
                margin: 10mm;
            }
        }
    </style>
</head>

<body>

    <div class="header">
        <div>
            <h1 class="title">Delta System</h1>
            <p class="subtitle">Catálogo de servicios</p>
        </div>

        <div class="date">
            <strong>Fecha:</strong><br>
            {{ now()->format('d/m/Y H:i') }}<br><br>

            <strong>Servicios:</strong>
            {{ $services->count() }}
        </div>
    </div>

    @if ($search)
        <div class="search">
            <strong>Búsqueda aplicada:</strong>
            "{{ $search }}"
        </div>
    @endif

    <table>

        <thead>
            <tr>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Tipo</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($services as $service)

                <tr>

                    <td>
                        <strong>{{ $service->nombre }}</strong>

                        @if ($service->codigo)
                            <span class="code">
                                {{ $service->codigo }}
                            </span>
                        @endif
                    </td>

                    <td>
                        {{ $service->descripcion }}
                    </td>

                    <td class="price">
                        ${{ number_format((float) $service->precio, 2) }}
                    </td>

                    <td>
                        {{ $service->marca ?: '—' }}
                    </td>

                    <td>
                        {{ $service->modelo ?: '—' }}
                    </td>

                    <td>
                        {{ $service->tipo ?: '—' }}
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="6" style="text-align: center; padding: 30px;">
                        No hay servicios para mostrar.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    <div class="footer">
        Delta System · Catálogo de servicios
    </div>

    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>

</body>
</html>