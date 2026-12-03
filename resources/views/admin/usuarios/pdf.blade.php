<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <title>Usuarios - Delta System</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #1e293b;
        }

        h1 {
            font-size: 18px;
            margin-bottom: 4px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #0f172a;
            color: white;
            padding: 7px;
            text-align: left;
        }

        td {
            padding: 6px;
            border: 1px solid #cbd5e1;
        }

        tr:nth-child(even) {
            background: #f8fafc;
        }
    </style>
</head>

<body>

    <h1>Usuarios</h1>

    <div class="subtitle">
        Delta System · Reporte de usuarios · {{ now()->format('d/m/Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre completo</th>
                <th>Correo</th>
                <th>País</th>
                <th>Perfil</th>
                <th>Teléfono</th>
                <th>Sucursal</th>
                <th>Registro</th>
            </tr>
        </thead>

        <tbody>
            @forelse($usuarios as $usuario)

                @php
                    $perfil = match($usuario->role) {
                        'administrador' => 'Administrador',
                        'vendedor' => 'Vendedor',
                        'cajero' => 'Cajero',
                        'recepcionista' => 'Recepcionista',
                        'almacenista' => 'Almacenista',
                        'tecnico' => 'Técnico',
                        'gerente' => 'Gerente',
                        'tecnico_externo' => 'Técnico externo',
                        'cobrador_vendedor' => 'Cobrador vendedor',
                        'cobrador' => 'Cobrador',
                        default => $usuario->role ?: 'Sin perfil',
                    };
                @endphp

                <tr>
                    <td>{{ $usuario->id }}</td>
                    <td>{{ $usuario->name }}</td>
                    <td>{{ $usuario->email }}</td>
                    <td>{{ $usuario->pais ?: '—' }}</td>
                    <td>{{ $perfil }}</td>
                    <td>{{ $usuario->telefono ?: '—' }}</td>
                    <td>
                        {{ $usuario->branches->pluck('nombre')->implode(', ') ?: 'Sin sucursal' }}
                    </td>
                    <td>{{ optional($usuario->created_at)->format('d/m/Y H:i') }}</td>
                </tr>

            @empty

                <tr>
                    <td colspan="8">
                        No hay usuarios registrados.
                    </td>
                </tr>

            @endforelse
        </tbody>
    </table>

</body>
</html>