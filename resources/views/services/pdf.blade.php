<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo de servicios</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #1e293b;
            font-size: 10px;
            margin: 25px;
        }

        .header {
            margin-bottom: 20px;
            border-bottom: 2px solid #0891b2;
            padding-bottom: 12px;
        }

        .title {
            font-size: 20px;
            font-weight: bold;
            margin: 0;
            color: #0f172a;
        }

        .subtitle {
            margin-top: 5px;
            color: #64748b;
            font-size: 10px;
        }

        .info {
            width: 100%;
            margin-bottom: 18px;
        }

        .info td {
            padding: 4px 0;
            vertical-align: top;
        }

        .label {
            font-weight: bold;
            color: #475569;
        }

        .search {
            color: #64748b;
            font-style: italic;
        }

        table.services {
            width: 100%;
            border-collapse: collapse;
        }

        table.services th {
            background: #0f172a;
            color: white;
            padding: 8px 6px;
            text-align: left;
            font-size: 9px;
        }

        table.services td {
            border-bottom: 1px solid #e2e8f0;
            padding: 8px 6px;
            vertical-align: top;
        }

        table.services tr:nth-child(even) {
            background: #f8fafc;
        }

        .price {
            font-weight: bold;
            white-space: nowrap;
        }

        .muted {
            color: #94a3b8;
        }

        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #cbd5e1;
            color: #64748b;
            font-size: 8px;
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="header">
        <p class="title">Delta System</p>
        <p class="subtitle">Catálogo de servicios</p>
    </div>

    <table class="info">
        <tr>
            <td>
                <span class="label">Fecha de generación:</span>
                {{ now()->format('d/m/Y H:i') }}
            </td>

            <td style="text-align: right;">
                <span class="label">Total de servicios:</span>
                {{ $services->count() }}
            </td>
        </tr>

        @if ($search)
            <tr>
                <td colspan="2">
                    <span class="label">Búsqueda aplicada:</span>
                    <span class="search">"{{ $search }}"</span>
                </td>
            </tr>
        @endif
    </table>

    <table class="services">
        <thead>
            <tr>
                <th style="width: 14%;">Nombre</th>
                <th style="width: 27%;">Descripción</th>
                <th style="width: 10%;">Precio</th>
                <th style="width: 13%;">Marca</th>
                <th style="width: 13%;">Modelo</th>
                <th style="width: 13%;">Tipo</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($services as $service)
                <tr>
                    <td>
                        <strong>{{ $service->nombre }}</strong>

                        @if ($service->codigo)
                            <br>
                            <span class="muted">{{ $service->codigo }}</span>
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
                    <td colspan="6" style="text-align: center; padding: 25px;">
                        No hay servicios para mostrar.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Delta System · Catálogo de servicios
    </div>

</body>
</html>