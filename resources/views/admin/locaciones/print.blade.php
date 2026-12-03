
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <title>Imprimir locaciones</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, Helvetica, sans-serif;
            color: #111827;
            background: #ffffff;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #111827;
        }

        h1 {
            margin: 0;
            font-size: 24px;
        }

        .subtitle {
            margin-top: 5px;
            color: #6b7280;
            font-size: 12px;
        }

        .date {
            color: #6b7280;
            font-size: 11px;
            text-align: right;
        }

        .summary {
            margin-bottom: 20px;
            color: #374151;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th {
            padding: 9px;
            text-align: left;
            background: #e5e7eb;
            border: 1px solid #9ca3af;
        }

        td {
            padding: 9px;
            border: 1px solid #d1d5db;
        }

        tr:nth-child(even) td {
            background: #f9fafb;
        }

        .empty {
            padding: 15px;
            text-align: center;
            color: #6b7280;
        }

        .footer {
            margin-top: 20px;
            color: #6b7280;
            font-size: 10px;
            text-align: right;
        }

        @media print {
            body {
                padding: 0;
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
            <h1>
                Lista de locaciones
            </h1>

            <div class="subtitle">
                Delta System
            </div>
        </div>

        <div class="date">
            {{ now()->format('d/m/Y H:i') }}
        </div>

    </div>

    <div class="summary">

        <strong>Sucursal:</strong>
        {{ $locations->first()?->branch?->nombre ?? 'Sucursal activa' }}

        @if ($search !== '')
            &nbsp; | &nbsp;

            <strong>Filtro:</strong>
            {{ $search }}
        @endif

        &nbsp; | &nbsp;

        <strong>Total:</strong>
        {{ $locations->count() }}

    </div>

    <table>

        <thead>
            <tr>
                <th>Nombre</th>
                <th>Usuario Registro</th>
                <th>Fecha de registro</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($locations as $location)

                <tr>
                    <td>
                        {{ $location->nombre }}
                    </td>

                    <td>
                        {{ $location->user?->name ?? 'Sin usuario' }}
                    </td>

                    <td>
                        {{ $location->created_at?->format('d/m/Y H:i') ?? '—' }}
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="3" class="empty">
                        No hay locaciones para mostrar.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    <div class="footer">
        Delta System · Reporte de locaciones
    </div>

    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>

</body>
</html>