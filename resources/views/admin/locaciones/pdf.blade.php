
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <title>Locaciones</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: DejaVu Sans, sans-serif;
            color: #1e293b;
            background: #ffffff;
        }

        .header {
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #0f172a;
        }

        .title {
            margin: 0;
            font-size: 22px;
            font-weight: bold;
        }

        .subtitle {
            margin-top: 6px;
            color: #64748b;
            font-size: 11px;
        }

        .info {
            margin-bottom: 18px;
            color: #475569;
            font-size: 11px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }

        th {
            padding: 9px;
            text-align: left;
            font-weight: bold;
            color: #0f172a;
            background: #e2e8f0;
            border: 1px solid #cbd5e1;
        }

        td {
            padding: 8px 9px;
            border: 1px solid #cbd5e1;
        }

        tr:nth-child(even) td {
            background: #f8fafc;
        }

        .empty {
            padding: 15px;
            text-align: center;
            color: #64748b;
        }

        .footer {
            margin-top: 20px;
            text-align: right;
            color: #64748b;
            font-size: 9px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1 class="title">
            Lista de locaciones
        </h1>

        <div class="subtitle">
            Delta System
        </div>
    </div>

    <div class="info">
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
        Generado el {{ now()->format('d/m/Y H:i') }}
    </div>

</body>
</html>
