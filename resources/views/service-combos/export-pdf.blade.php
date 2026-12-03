<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <title>Servicios combo</title>

    <style>
        @page {
            margin: 35px 30px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #1e293b;
            font-size: 10px;
            margin: 0;
        }

        .header {
            width: 100%;
            margin-bottom: 20px;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 12px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td {
            vertical-align: top;
        }

        .title {
            font-size: 20px;
            font-weight: bold;
            color: #0f172a;
            margin: 0 0 4px;
        }

        .subtitle {
            font-size: 11px;
            color: #64748b;
        }

        .branch {
            text-align: right;
            font-size: 10px;
            color: #475569;
        }

        .branch strong {
            color: #0f172a;
        }

        .info {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .info td {
            padding: 5px 0;
            color: #475569;
        }

        .info .right {
            text-align: right;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data thead th {
            background: #0f172a;
            color: white;
            padding: 8px 6px;
            font-size: 9px;
            text-align: left;
            border: 1px solid #0f172a;
        }

        table.data tbody td {
            padding: 7px 6px;
            border: 1px solid #cbd5e1;
            vertical-align: top;
        }

        table.data tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .center {
            text-align: center;
        }

        .right-align {
            text-align: right;
        }

        .status {
            font-weight: bold;
        }

        .active {
            color: #166534;
        }

        .inactive {
            color: #991b1b;
        }

        .products {
            line-height: 1.5;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #64748b;
            border: 1px solid #cbd5e1;
        }

        .footer {
            margin-top: 20px;
            padding-top: 8px;
            border-top: 1px solid #cbd5e1;
            font-size: 8px;
            color: #64748b;
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="header">
        <table class="header-table">
            <tr>
                <td>
                    <div class="title">
                        Servicios combo
                    </div>

                    <div class="subtitle">
                        Reporte de servicios combo registrados
                    </div>
                </td>

                <td class="branch">
                    <strong>Sucursal</strong><br>

                    {{ $activeBranch?->nombre ?? 'Sin sucursal' }}
                </td>
            </tr>
        </table>
    </div>

    <table class="info">
        <tr>
            <td>
                <strong>Fecha de generación:</strong>
                {{ now()->format('d/m/Y H:i') }}
            </td>

            <td class="right">
                <strong>Registros:</strong>
                {{ $serviceCombos->count() }}
            </td>
        </tr>

        @if($search)
            <tr>
                <td colspan="2">
                    <strong>Filtro de búsqueda:</strong>
                    {{ $search }}
                </td>
            </tr>
        @endif
    </table>

    @if($serviceCombos->count())

        <table class="data">
            <thead>
                <tr>
                    <th style="width: 9%;">
                        Código
                    </th>

                    <th style="width: 17%;">
                        Servicio
                    </th>

                    <th style="width: 31%;">
                        Productos incluidos
                    </th>

                    <th style="width: 12%;">
                        Costo total
                    </th>

                    <th style="width: 12%;">
                        Precio de venta
                    </th>

                    <th style="width: 10%;">
                        Ganancia
                    </th>

                    <th style="width: 9%;">
                        Estado
                    </th>
                </tr>
            </thead>

            <tbody>

                @foreach($serviceCombos as $combo)

                    <tr>
                        <td>
                            {{ $combo->codigo }}
                        </td>

                        <td>
                            <strong>
                                {{ $combo->nombre }}
                            </strong>

                            @if($combo->descripcion)
                                <br>

                                <span style="color: #64748b;">
                                    {{ $combo->descripcion }}
                                </span>
                            @endif
                        </td>

                        <td class="products">

                            @forelse($combo->productos as $item)

                                {{ $item->producto?->nombre ?? 'Producto eliminado' }}

                                ×

                                {{ number_format((float) $item->cantidad, 2) }}

                                @if(!$loop->last)
                                    <br>
                                @endif

                            @empty

                                <span style="color: #64748b;">
                                    Sin productos
                                </span>

                            @endforelse

                        </td>

                        <td class="right-align">
                            ${{ number_format((float) $combo->costo_total, 2) }}
                        </td>

                        <td class="right-align">
                            ${{ number_format((float) $combo->precio_venta, 2) }}
                        </td>

                        <td class="right-align">
                            ${{ number_format((float) $combo->ganancia, 2) }}
                        </td>

                        <td class="center">

                            @if($combo->activo)

                                <span class="status active">
                                    Activo
                                </span>

                            @else

                                <span class="status inactive">
                                    Inactivo
                                </span>

                            @endif

                        </td>
                    </tr>

                @endforeach

            </tbody>
        </table>

    @else

        <div class="empty">
            No hay servicios combo registrados
            @if($activeBranch)
                en la sucursal
                <strong>{{ $activeBranch->nombre }}</strong>.
            @endif
        </div>

    @endif

    <div class="footer">
        Delta System · Reporte de servicios combo
        · {{ $activeBranch?->nombre ?? 'Sin sucursal' }}
    </div>

</body>
</html>