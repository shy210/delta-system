<x-app-layout>
    <div class="py-6">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                <div>
                    <a
                        href="{{ route('users.index') }}"
                        class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-cyan-600 dark:text-slate-400 dark:hover:text-cyan-400"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                        Volver a usuarios
                    </a>

                    <h1 class="mt-4 text-2xl font-bold text-slate-900 dark:text-white">
                        Detalle del usuario
                    </h1>
                </div>

                <a
                    href="{{ route('users.edit', $usuario) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-cyan-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-cyan-700"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 3.487a2.25 2.25 0 013.182 3.182L8.25 18.463 4.5 19.5l1.037-3.75L16.862 3.487z"/>
                    </svg>
                    Editar usuario
                </a>

            </div>

            @if(session('success'))
                <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 dark:border-emerald-900/50 dark:bg-emerald-950/30 dark:text-emerald-300">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-700 dark:bg-slate-800">

                <div class="border-b border-slate-200 p-6 dark:border-slate-700">
                    <div class="flex flex-col gap-5 sm:flex-row sm:items-center">

                        <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-full bg-cyan-100 text-2xl font-bold text-cyan-700 dark:bg-cyan-950/50 dark:text-cyan-300">
                            {{ strtoupper(substr($usuario->name, 0, 1)) }}
                        </div>

                        <div>
                            <h2 class="text-xl font-bold text-slate-900 dark:text-white">
                                {{ $usuario->name }}
                            </h2>

                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                {{ $usuario->email }}
                            </p>

                            @php
                                $nombrePerfil = match($usuario->role) {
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

                            <span class="mt-2 inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 dark:bg-slate-700 dark:text-slate-200">
                                {{ $nombrePerfil }}
                            </span>
                        </div>

                    </div>
                </div>

                <div class="grid grid-cols-1 divide-y divide-slate-200 dark:divide-slate-700 md:grid-cols-2 md:divide-x md:divide-y-0">

                    <div class="space-y-6 p-6">

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                Información personal
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Nombre completo</p>
                            <p class="mt-1 text-sm font-medium text-slate-900 dark:text-white">
                                {{ $usuario->name }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Teléfono</p>
                            <p class="mt-1 text-sm font-medium text-slate-900 dark:text-white">
                                {{ $usuario->telefono ?: 'No registrado' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-slate-500 dark:text-slate-400">País</p>
                            <p class="mt-1 text-sm font-medium text-slate-900 dark:text-white">
                                {{ $usuario->pais ?: 'No registrado' }}
                            </p>
                        </div>

                    </div>

                    <div class="space-y-6 p-6">

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                Acceso al sistema
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Correo electrónico</p>
                            <p class="mt-1 break-all text-sm font-medium text-slate-900 dark:text-white">
                                {{ $usuario->email }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Sucursal</p>

                            <div class="mt-2 flex flex-wrap gap-2">
                                @forelse($usuario->branches as $sucursal)
                                    <span class="rounded-lg bg-cyan-50 px-3 py-1.5 text-xs font-semibold text-cyan-700 dark:bg-cyan-950/40 dark:text-cyan-300">
                                        {{ $sucursal->nombre }}
                                    </span>
                                @empty
                                    <span class="text-sm text-slate-400">
                                        Sin sucursal asignada
                                    </span>
                                @endforelse
                            </div>
                        </div>

                        <div>
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Fecha de registro
                            </p>

                            <p class="mt-1 text-sm font-medium text-slate-900 dark:text-white">
                                {{ optional($usuario->created_at)->format('d/m/Y H:i') }}
                            </p>
                        </div>

                    </div>

                </div>

            </div>
        </div>
    </div>
</x-app-layout>