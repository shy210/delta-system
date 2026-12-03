<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <title>Órdenes de servicio</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 24px;
            font-family: DejaVu Sans, Arial, sans-serif;
            color: #1e293b;
            font-size: 9px;
        }

        .header {
            margin-bottom: 20px;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 12px;
        }

        .title {
            margin: 0;
            font-size: 20px;
            font-weight: bold;
            color: #0f172a;
        }

        .subtitle {
            margin-top: 5px;
            color: #64748b;
            font-size: 9px;
        }

        .info {
            margin-top: 10px;
            color: #475569;
            font-size: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        th {
            padding: 7px 5px;
            background: #0f172a;
            color: white;
            border: 1px solid #0f172a;
            text-align: left;
            font-size: 7px;
        }

        td {
            padding: 6px 5px;
            border: 1px solid #cbd5e1;
            vertical-align: top;
            word-wrap: break-word;
            font-size: 7px;
        }

        tr:nth-child(even) td {
            background: #f8fafc;
        }

        .status {
            font-weight: bold;
        }

        .money {
            text-align: right;
            white-space: nowrap;
        }

        .footer {
            margin-top: 15px;
            padding-top: 8px;
            border-top: 1px solid #cbd5e1;
            color: #64748b;
            font-size: 7px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1 class="title">
            Órdenes de servicio
        </h1>

        <div class="subtitle">
            Reporte de órdenes de servicio del taller
        </div>

        <div class="info">
            <strong>Sucursal:</strong>
            {{ $branch->nombre ?? 'Sucursal activa' }}

            &nbsp;&nbsp;|&nbsp;&nbsp;

            <strong>Generado:</strong>
            {{ now()->format('d/m/Y H:i') }}

            @if (!empty($search))
                &nbsp;&nbsp;|&nbsp;&nbsp;

                <strong>Búsqueda:</strong>
                {{ $search }}
            @endif

            @if (!empty($status) && $status !== 'todas')
                &nbsp;&nbsp;|&nbsp;&nbsp;

                <strong>Filtro:</strong>
                {{ $statusLabel ?? $status }}
            @endif
        </div>
    </div>

    @if ($serviceOrders->count())

        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">
                        Orden
                    </th>

                    <th style="width: 12%;">
                        Cliente
                    </th>

                    <th style="width: 11%;">
                        Equipo
                    </th>

                    <th style="width: 11%;">
                        IMEI / SN
                    </th>

                    <th style="width: 10%;">
                        Estado
                    </th>

                    <th style="width: 17%;">
                        Problema
                    </th>

                    <th style="width: 12%;">
                        Técnico
                    </th>

                    <th style="width: 8%;">
                        Entrega
                    </th>

                    <th style="width: 7%;">
                        Total
                    </th>

                    <th style="width: 7%;">
                        Saldo
                    </th>
                </tr>
            </thead>

            <tbody>

                @foreach ($serviceOrders as $serviceOrder)

                    @php
                        $customerName = trim(
                            ($serviceOrder->customer->nombre ?? '') . ' ' .
                            ($serviceOrder->customer->apellido_paterno ?? '') . ' ' .
                            ($serviceOrder->customer->apellido_materno ?? '')
                        );

                        $deviceName = trim(
                            ($serviceOrder->device->marca ?? '') . ' ' .
                            ($serviceOrder->device->modelo ?? '')
                        );

                        $saldo = max(
                            0,
                            (float) $serviceOrder->costo_total -
                            (float) $serviceOrder->anticipo
                        );

                        $statusLabels = [
                            'recibida' => 'Recibida',
                            'en_revision' => 'En revisión',
                            'esperando_autorizacion' => 'Esperando autorización',
                            'en_reparacion' => 'En reparación',
                            'reparada' => 'Reparada',
                            'lista_para_entrega' => 'Lista para entrega',
                            'entregada' => 'Entregada',
                            'cancelada' => 'Cancelada',
                        ];
                    @endphp

                    <tr>

                        <td>
                            <strong>
                                #{{ str_pad($serviceOrder->id, 5, '0', STR_PAD_LEFT) }}
                            </strong>
                        </td>

                        <td>
                            {{ $customerName ?: 'Cliente sin nombre' }}

                            @if ($serviceOrder->customer?->telefono)
                                <br>
                                {{ $serviceOrder->customer->telefono }}
                            @endif
                        </td>

                        <td>
                            {{ $deviceName ?: 'Sin especificar' }}

                            @if ($serviceOrder->device?->tipo_equipo)
                                <br>
                                {{ $serviceOrder->device->tipo_equipo }}
                            @endif
                        </td>

                        <td>
                            {{ $serviceOrder->device->imei_numero_serie ?? '—' }}
                        </td>

                        <td class="status">
                            {{ $statusLabels[$serviceOrder->estado] ?? ucfirst(str_replace('_', ' ', $serviceOrder->estado)) }}
                        </td>

                        <td>
                            {{ $serviceOrder->problema_reportado ?? '—' }}
                        </td>

                        <td>
                            {{ $serviceOrder->tecnico->name ?? 'Sin asignar' }}
                        </td>

                        <td>
                            @if ($serviceOrder->fecha_entrega_prometida)
                                {{ $serviceOrder->fecha_entrega_prometida->format('d/m/Y') }}

                                @if ($serviceOrder->hora_entrega_prometida)
                                    <br>
                                    {{ \Carbon\Carbon::parse($serviceOrder->hora_entrega_prometida)->format('H:i') }}
                                @endif
                            @else
                                —
                            @endif
                        </td>

                        <td class="money">
                            ${{ number_format((float) $serviceOrder->costo_total, 2) }}
                        </td>

                        <td class="money">
                            ${{ number_format($saldo, 2) }}
                        </td>

                    </tr>

                @endforeach

            </tbody>
        </table>

        <div class="footer">
            Total de órdenes incluidas:
            <strong>{{ $serviceOrders->count() }}</strong>
        </div>

    @else

        <p>
            No existen órdenes de servicio para los filtros seleccionados.
        </p>

    @endif

</body>
</html>