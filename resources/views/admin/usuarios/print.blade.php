<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <title>Usuarios - Delta System</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            color: #111827;
            margin: 30px;
        }

        h1 {
            margin-bottom: 4px;
        }

        .subtitle {
            color: #6b7280;
            margin-bottom: 20px;
            font-size: 13px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }

        th {
            background: #e2e8f0;
            padding: 8px;
            border: 1px solid #cbd5e1;
            text-align: left;
        }

        td {
            padding: 7px;
            border: 1px solid #cbd5e1;
        }

        @media print {
            body {
                margin: 10px;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>

    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()">
            Imprimir
        </button>
    </div>

    <h1>Usuarios</h1>

    <div class="subtitle">
        Delta System · {{ now()->format('d/m/Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Perfil</th>
                <th>Teléfono</th>
                <th>País</th>
                <th>Sucursal</th>
            </tr>
        </thead>

        <tbody>
            @foreach($usuarios as $usuario)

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
                    <td>{{ $perfil }}</td>
                    <td>{{ $usuario->telefono ?: '—' }}</td>
                    <td>{{ $usuario->pais ?: '—' }}</td>
                    <td>
                        {{ $usuario->branches->pluck('nombre')->implode(', ') ?: 'Sin sucursal' }}
                    </td>
                </tr>

            @endforeach
        </tbody>
    </table>

</body>
</html>