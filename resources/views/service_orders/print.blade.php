
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <title>
        Órdenes de servicio
        @if (!empty($branch?->nombre))
            - {{ $branch->nombre }}
        @endif
    </title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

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

        .page {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 30px;
            padding-bottom: 18px;
            margin-bottom: 20px;
            border-bottom: 2px solid #0f172a;
        }

        .brand {
            min-width: 0;
        }

        .eyebrow {
            margin-bottom: 5px;
            color: #0891b2;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        h1 {
            margin: 0;
            color: #0f172a;
            font-size: 25px;
            line-height: 1.2;
        }

        .branch {
            margin-top: 6px;
            color: #64748b;
            font-size: 12px;
        }

        .meta {
            text-align: right;
            color: #64748b;
            line-height: 1.6;
            white-space: nowrap;
        }

        .meta strong {
            color: #334155;
        }

        .summary {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .summary-item {
            min-width: 130px;
            padding: 10px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 7px;
            background: #f8fafc;
        }

        .summary-label {
            margin-bottom: 3px;
            color: #64748b;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: .6px;
        }

        .summary-value {
            color: #0f172a;
            font-size: 14px;
            font-weight: bold;
        }

        .filters {
            margin-bottom: 18px;
            padding: 10px 12px;
            border-left: 3px solid #06b6d4;
            background: #f8fafc;
            color: #475569;
        }

        .filters strong {
            color: #0f172a;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            display: table-header-group;
        }

        th {
            padding: 9px 7px;
            border-bottom: 2px solid #0f172a;
            background: #f1f5f9;
            color: #334155;
            font-size: 9px;
            font-weight: bold;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        td {
            padding: 9px 7px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
            color: #334155;
        }

        tbody tr {
            page-break-inside: avoid;
        }

        .order-number {
            color: #0891b2;
            font-weight: bold;
        }

        .customer {
            color: #0f172a;
            font-weight: bold;
        }

        .muted {
            margin-top: 2px;
            color: #64748b;
            font-size: 10px;
        }

        .status {
            display: inline-block;
            padding: 4px 7px;
            border-radius: 999px;
            background: #f1f5f9;
            color: #475569;
            font-size: 9px;
            font-weight: bold;
        }

        .status-recibida {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .status-revision {
            background: #fef3c7;
            color: #92400e;
        }

        .status-autorizacion {
            background: #ffedd5;
            color: #c2410c;
        }

        .status-reparacion {
            background: #cffafe;
            color: #0e7490;
        }

        .status-reparada {
            background: #d1fae5;
            color: #047857;
        }

        .status-lista {
            background: #ccfbf1;
            color: #0f766e;
        }

        .status-entregada {
            background: #e2e8f0;
            color: #475569;
        }

        .status-cancelada {
            background: #fee2e2;
            color: #b91c1c;
        }

        .money {
            white-space: nowrap;
            text-align: right;
        }

        .total {
            color: #0f172a;
            font-weight: bold;
        }

        .balance {
            color: #b45309;
            font-weight: bold;
        }

        .paid {
            color: #059669;
            font-weight: bold;
        }

        .empty {
            padding: 35px;
            text-align: center;
            color: #64748b;
        }

        .footer {
            margin-top: 22px;
            padding-top: 10px;
            border-top: 1px solid #cbd5e1;
            display: flex;
            justify-content: space-between;
            gap: 20px;
            color: #64748b;
            font-size: 9px;
        }

        @media print {
            @page {
                size: landscape;
                margin: 12mm;
            }

            body {
                padding: 0;
                font-size: 10px;
            }

            .page {
                max-width: none;
            }

            .header {
                margin-bottom: 12px;
            }

            .summary {
                margin-bottom: 12px;
            }

            .filters {
                margin-bottom: 10px;
            }

            th,
            td {
                padding: 6px 5px;
            }
        }
    </style>
</head>

<body>

@php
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

    $statusClasses = [
        'recibida' => 'status-recibida',
        'en_revision' => 'status-revision',
        'esperando_autorizacion' => 'status-autorizacion',
        'en_reparacion' => 'status-reparacion',
        'reparada' => 'status-reparada',
        'lista_para_entrega' => 'status-lista',
        'entregada' => 'status-entregada',
        'cancelada' => 'status-cancelada',
    ];

    $statusFilterLabels = [
        'todas' => 'Todos los estados',
        'pendientes' => 'Pendientes',
        'reparadas' => 'Reparadas',
        'entregadas' => 'Entregadas',
    ];

    $totalOrders = $serviceOrders->count();

    $totalAmount = $serviceOrders->sum(function ($order) {
        return (float) $order->costo_total;
    });

    $totalAdvance = $serviceOrders->sum(function ($order) {
        return (float) $order->anticipo;
    });

    $totalBalance = max(0, $totalAmount - $totalAdvance);
@endphp

<div class="page">

    <div class="header">

        <div class="brand">

            <div class="eyebrow">
                Delta System
            </div>

            <h1>
                Órdenes de servicio
            </h1>

            @if ($branch)
                <div class="branch">
                    Sucursal:
                    <strong>{{ $branch->nombre }}</strong>
                </div>
            @endif

        </div>

        <div class="meta">

            <div>
                <strong>Fecha de impresión:</strong>
                {{ now()->format('d/m/Y H:i') }}
            </div>

            @if (!empty($search))
                <div>
                    <strong>Búsqueda:</strong>
                    {{ $search }}
                </div>
            @endif

            @if (!empty($status) && $status !== 'todas')
                <div>
                    <strong>Filtro:</strong>
                    {{ $statusFilterLabels[$status] ?? ucfirst(str_replace('_', ' ', $status)) }}
                </div>
            @endif

        </div>

    </div>


    <div class="summary">

        <div class="summary-item">
            <div class="summary-label">
                Órdenes
            </div>

            <div class="summary-value">
                {{ $totalOrders }}
            </div>
        </div>

        <div class="summary-item">
            <div class="summary-label">
                Total
            </div>

            <div class="summary-value">
                ${{ number_format($totalAmount, 2) }}
            </div>
        </div>

        <div class="summary-item">
            <div class="summary-label">
                Anticipos
            </div>

            <div class="summary-value">
                ${{ number_format($totalAdvance, 2) }}
            </div>
        </div>

        <div class="summary-item">
            <div class="summary-label">
                Saldo pendiente
            </div>

            <div class="summary-value">
                ${{ number_format($totalBalance, 2) }}
            </div>
        </div>

    </div>


    @if (!empty($search) || (!empty($status) && $status !== 'todas'))

        <div class="filters">

            <strong>Filtros aplicados:</strong>

            @if (!empty($search))
                búsqueda "{{ $search }}"
            @endif

            @if (!empty($search) && !empty($status) && $status !== 'todas')
                ·
            @endif

            @if (!empty($status) && $status !== 'todas')
                estado "{{ $statusFilterLabels[$status] ?? ucfirst(str_replace('_', ' ', $status)) }}"
            @endif

        </div>

    @endif


    @if ($serviceOrders->count())

        <table>

            <thead>

                <tr>
                    <th>Orden</th>
                    <th>Cliente</th>
                    <th>Equipo</th>
                    <th>Estado</th>
                    <th>Entrega</th>
                    <th>Técnico</th>
                    <th>Total</th>
                    <th>Anticipo</th>
                    <th>Saldo</th>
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

                        $statusValue = $serviceOrder->estado ?? 'recibida';

                        $statusLabel =
                            $statusLabels[$statusValue]
                            ?? ucfirst(str_replace('_', ' ', $statusValue));

                        $statusClass =
                            $statusClasses[$statusValue]
                            ?? '';

                        $saldo = max(
                            0,
                            (float) $serviceOrder->costo_total -
                            (float) $serviceOrder->anticipo
                        );

                    @endphp

                    <tr>

                        <td>
                            <div class="order-number">
                                #{{ str_pad($serviceOrder->id, 5, '0', STR_PAD_LEFT) }}
                            </div>

                            <div class="muted">
                                {{ $serviceOrder->created_at?->format('d/m/Y') }}
                            </div>
                        </td>


                        <td>

                            <div class="customer">
                                {{ $customerName ?: 'Cliente sin nombre' }}
                            </div>

                            @if ($serviceOrder->customer?->telefono)
                                <div class="muted">
                                    {{ $serviceOrder->customer->telefono }}
                                </div>
                            @endif

                        </td>


                        <td>

                            <div class="customer">
                                {{ $deviceName ?: 'Equipo no especificado' }}
                            </div>

                            @if ($serviceOrder->device?->tipo_equipo)
                                <div class="muted">
                                    {{ $serviceOrder->device->tipo_equipo }}
                                </div>
                            @endif

                            @if ($serviceOrder->device?->imei_numero_serie)
                                <div class="muted">
                                    IMEI/SN:
                                    {{ $serviceOrder->device->imei_numero_serie }}
                                </div>
                            @endif

                        </td>


                        <td>

                            <span class="status {{ $statusClass }}">
                                {{ $statusLabel }}
                            </span>

                        </td>


                        <td>

                            @if ($serviceOrder->fecha_entrega_prometida)

                                <div>
                                    {{ $serviceOrder->fecha_entrega_prometida->format('d/m/Y') }}
                                </div>

                                @if ($serviceOrder->hora_entrega_prometida)
                                    <div class="muted">
                                        {{ \Carbon\Carbon::parse($serviceOrder->hora_entrega_prometida)->format('H:i') }}
                                        h
                                    </div>
                                @endif

                            @else

                                <span class="muted">
                                    Pendiente
                                </span>

                            @endif

                        </td>


                        <td>

                            @if ($serviceOrder->tecnico)

                                {{ $serviceOrder->tecnico->name }}

                            @else

                                <span class="muted">
                                    Sin asignar
                                </span>

                            @endif

                        </td>


                        <td class="money">

                            <span class="total">
                                ${{ number_format((float) $serviceOrder->costo_total, 2) }}
                            </span>

                        </td>


                        <td class="money">

                            ${{ number_format((float) $serviceOrder->anticipo, 2) }}

                        </td>


                        <td class="money">

                            <span class="{{ $saldo > 0 ? 'balance' : 'paid' }}">
                                ${{ number_format($saldo, 2) }}
                            </span>

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    @else

        <div class="empty">
            No hay órdenes de servicio para mostrar con los filtros seleccionados.
        </div>

    @endif


    <div class="footer">

        <div>
            Delta System · Gestión de órdenes de servicio
        </div>

        <div>
            {{ $totalOrders }}
            {{ $totalOrders === 1 ? 'orden' : 'órdenes' }}
        </div>

    </div>

</div>

<script>
    window.addEventListener('load', function () {
        window.print();
    });
</script>

</body>
</html>