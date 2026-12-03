<x-app-layout>
    <div class="py-6">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Encabezado --}}
            <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 dark:text-white">
                        Usuarios
                    </h1>

                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Administra los usuarios, perfiles y sucursales de Delta System.
                    </p>
                </div>

                <a
                    href="{{ route('users.create') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-cyan-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-cyan-700 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 4v16m8-8H4"
                        />
                    </svg>

                    Agregar usuario
                </a>
            </div>

            {{-- Mensajes --}}
            @if(session('success'))
                <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 dark:border-emerald-900/50 dark:bg-emerald-950/30 dark:text-emerald-300">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-900/50 dark:bg-red-950/30 dark:text-red-300">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Resumen --}}
            <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

                <div class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-700 dark:bg-slate-800">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                Total de usuarios
                            </p>

                            <p class="mt-1 text-2xl font-bold text-slate-900 dark:text-white">
                                {{ $usuarios->count() }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-cyan-50 p-3 text-cyan-600 dark:bg-cyan-950/40 dark:text-cyan-400">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-6 w-6"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952M15 19.128v-.003c0-1.114-.668-2.133-1.699-2.572A9.02 9.02 0 0012 16.25a9.02 9.02 0 00-1.301.303C9.668 16.992 9 18.011 9 19.125v.003m6 0a9.38 9.38 0 01-6 0m6 0v-.003c0-1.114-.668-2.133-1.699-2.572A9.02 9.02 0 0012 16.25a9.02 9.02 0 00-1.301.303C9.668 16.992 9 18.011 9 19.125v.003m6 0a9.38 9.38 0 01-6 0M12 13a4 4 0 100-8 4 4 0 000 8z"
                                />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-700 dark:bg-slate-800">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                Perfiles utilizados
                            </p>

                            <p class="mt-1 text-2xl font-bold text-slate-900 dark:text-white">
                                {{ $usuarios->pluck('role')->unique()->count() }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-violet-50 p-3 text-violet-600 dark:bg-violet-950/40 dark:text-violet-400">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-6 w-6"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 0h10.5A2.25 2.25 0 0119.5 12.75v6A2.25 2.25 0 0117.25 21h-10.5a2.25 2.25 0 01-2.25-2.25v-6A2.25 2.25 0 014.5 10.5z"
                                />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-700 dark:bg-slate-800">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                Usuarios con sucursal
                            </p>

                            <p class="mt-1 text-2xl font-bold text-slate-900 dark:text-white">
                                {{ $usuarios->filter(fn($usuario) => $usuario->branches->isNotEmpty())->count() }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-amber-50 p-3 text-amber-600 dark:bg-amber-950/40 dark:text-amber-400">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-6 w-6"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M3 21h18M5 21V5a2 2 0 012-2h10a2 2 0 012 2v16M9 7h2m-2 4h2m-2 4h2m4-8h2m-2 4h2m-2 4h2"
                                />
                            </svg>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Filtros --}}
            <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-700 dark:bg-slate-800">

                <form
                    method="GET"
                    action="{{ route('users.index') }}"
                    class="grid grid-cols-1 gap-4 md:grid-cols-12"
                >

                    <div class="md:col-span-6">
                        <label
                            for="search"
                            class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300"
                        >
                            Buscar
                        </label>

                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="m21 21-4.35-4.35m1.35-5.4a6.75 6.75 0 11-13.5 0 6.75 6.75 0 0113.5 0z"
                                    />
                                </svg>
                            </div>

                            <input
                                type="text"
                                id="search"
                                name="search"
                                value="{{ $search }}"
                                placeholder="Nombre, correo o teléfono..."
                                class="w-full rounded-xl border-slate-300 pl-10 text-sm shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-600 dark:bg-slate-700 dark:text-white dark:placeholder-slate-400"
                            >
                        </div>
                    </div>

                    <div class="md:col-span-4">
                        <label
                            for="perfil"
                            class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300"
                        >
                            Perfil
                        </label>

                        <select
                            id="perfil"
                            name="perfil"
                            class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-600 dark:bg-slate-700 dark:text-white"
                        >
                            <option value="">Todos los perfiles</option>

                            @foreach($perfiles as $perfilOption)
                                <option
                                    value="{{ $perfilOption }}"
                                    @selected($perfil === $perfilOption)
                                >
                                    {{ match($perfilOption) {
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
                                        default => $perfilOption,
                                    } }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-end gap-2 md:col-span-2">
                        <button
                            type="submit"
                            class="flex min-h-[42px] flex-1 items-center justify-center gap-2 rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700 dark:bg-slate-600 dark:hover:bg-slate-500"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M21 21l-4.35-4.35m1.35-5.4a6.75 6.75 0 11-13.5 0 6.75 6.75 0 0113.5 0z"
                                />
                            </svg>

                            Buscar
                        </button>

                        @if($search !== '' || $perfil !== '')
                            <a
                                href="{{ route('users.index') }}"
                                class="flex min-h-[42px] items-center justify-center rounded-xl border border-slate-300 px-4 text-sm font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-600 dark:text-slate-300 dark:hover:bg-slate-700"
                                title="Limpiar filtros"
                            >
                                Limpiar
                            </a>
                        @endif
                    </div>

                </form>
            </div>

            {{-- Exportaciones --}}
            <div class="mb-4 flex flex-wrap gap-2">

                <a
                    href="{{ route('users.export.excel', request()->query()) }}"
                    class="inline-flex items-center gap-2 rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-100 dark:border-emerald-800 dark:bg-emerald-950/30 dark:text-emerald-300"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-4 w-4"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M4 4h10l6 6v10a2 2 0 01-2 2H4a2 2 0 01-2-2V6a2 2 0 012-2z"
                        />
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M8 13l2 3 2-3m-2 3V9"
                        />
                    </svg>

                    Excel
                </a>

                <a
                    href="{{ route('users.export.pdf', request()->query()) }}"
                    class="inline-flex items-center gap-2 rounded-xl border border-red-300 bg-red-50 px-4 py-2 text-sm font-semibold text-red-700 transition hover:bg-red-100 dark:border-red-800 dark:bg-red-950/30 dark:text-red-300"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-4 w-4"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M6 2h9l5 5v15H6a2 2 0 01-2-2V4a2 2 0 012-2z"
                        />
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M14 2v6h6"
                        />
                    </svg>

                    PDF
                </a>

                <a
                    href="{{ route('users.print', request()->query()) }}"
                    target="_blank"
                    class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-4 w-4"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M6 9V3h12v6M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2m-10 0h8v3H8v-3z"
                        />
                    </svg>

                    Imprimir
                </a>

            </div>

            {{-- Tabla --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-700 dark:bg-slate-800">

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700">

                        <thead class="bg-slate-50 dark:bg-slate-900/50">
                            <tr>
                                <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                    Usuario
                                </th>

                                <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                    Correo
                                </th>

                                <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                    Perfil
                                </th>

                                <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                    Teléfono
                                </th>

                                <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                    Sucursal
                                </th>

                                <th class="px-5 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                    Acciones
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-200 dark:divide-slate-700">

                            @forelse($usuarios as $usuario)

                                <tr class="transition hover:bg-slate-50 dark:hover:bg-slate-700/40">

                                    {{-- Usuario --}}
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <div class="flex items-center gap-3">

                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-cyan-100 font-bold text-cyan-700 dark:bg-cyan-950/50 dark:text-cyan-300">
                                                {{ strtoupper(substr($usuario->name, 0, 1)) }}
                                            </div>

                                            <div>
                                                <p class="font-semibold text-slate-900 dark:text-white">
                                                    {{ $usuario->name }}
                                                </p>

                                                <p class="text-xs text-slate-500 dark:text-slate-400">
                                                    ID #{{ $usuario->id }}
                                                </p>
                                            </div>

                                        </div>
                                    </td>

                                    {{-- Correo --}}
                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600 dark:text-slate-300">
                                        {{ $usuario->email }}
                                    </td>

                                    {{-- Perfil --}}
                                    <td class="whitespace-nowrap px-5 py-4">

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

                                        <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 dark:bg-slate-700 dark:text-slate-200">
                                            {{ $nombrePerfil }}
                                        </span>

                                    </td>

                                    {{-- Teléfono --}}
                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600 dark:text-slate-300">
                                        {{ $usuario->telefono ?: '—' }}
                                    </td>

                                    {{-- Sucursal --}}
                                    <td class="px-5 py-4 text-sm text-slate-600 dark:text-slate-300">

                                        @if($usuario->branches->isNotEmpty())

                                            <div class="flex flex-wrap gap-1">
                                                @foreach($usuario->branches as $sucursal)
                                                    <span class="inline-flex rounded-lg bg-cyan-50 px-2.5 py-1 text-xs font-medium text-cyan-700 dark:bg-cyan-950/40 dark:text-cyan-300">
                                                        {{ $sucursal->nombre }}
                                                    </span>
                                                @endforeach
                                            </div>

                                        @else
                                            <span class="text-slate-400">
                                                Sin sucursal
                                            </span>
                                        @endif

                                    </td>

                                    {{-- Acciones --}}
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <div class="flex justify-end gap-2">

                                            <a
                                                href="{{ route('users.show', $usuario) }}"
                                                class="rounded-lg border border-slate-200 p-2 text-slate-600 transition hover:bg-slate-100 hover:text-cyan-600 dark:border-slate-600 dark:text-slate-300 dark:hover:bg-slate-700"
                                                title="Ver usuario"
                                            >
                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    class="h-4 w-4"
                                                    fill="none"
                                                    viewBox="0 0 24 24"
                                                    stroke="currentColor"
                                                    stroke-width="1.8"
                                                >
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12 18 18.75 12 18.75 2.25 12 2.25 12z"
                                                    />
                                                    <circle
                                                        cx="12"
                                                        cy="12"
                                                        r="2.5"
                                                    />
                                                </svg>
                                            </a>

                                            <a
                                                href="{{ route('users.edit', $usuario) }}"
                                                class="rounded-lg border border-slate-200 p-2 text-slate-600 transition hover:bg-slate-100 hover:text-cyan-600 dark:border-slate-600 dark:text-slate-300 dark:hover:bg-slate-700"
                                                title="Editar usuario"
                                            >
                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    class="h-4 w-4"
                                                    fill="none"
                                                    viewBox="0 0 24 24"
                                                    stroke="currentColor"
                                                    stroke-width="1.8"
                                                >
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        d="M16.862 3.487a2.25 2.25 0 013.182 3.182L8.25 18.463 4.5 19.5l1.037-3.75L16.862 3.487z"
                                                    />
                                                </svg>
                                            </a>

                                            @if($usuario->id !== auth()->id())

                                                <form
                                                    method="POST"
                                                    action="{{ route('users.destroy', $usuario) }}"
                                                    onsubmit="return confirm('¿Estás seguro de eliminar este usuario? Esta acción no se puede deshacer.');"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="rounded-lg border border-red-200 p-2 text-red-600 transition hover:bg-red-50 dark:border-red-900/50 dark:text-red-400 dark:hover:bg-red-950/30"
                                                        title="Eliminar usuario"
                                                    >
                                                        <svg
                                                            xmlns="http://www.w3.org/2000/svg"
                                                            class="h-4 w-4"
                                                            fill="none"
                                                            viewBox="0 0 24 24"
                                                            stroke="currentColor"
                                                            stroke-width="1.8"
                                                        >
                                                            <path
                                                                stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                                d="M6 7h12m-9 0V5a1 1 0 011-1h2a1 1 0 011 1v2m-5 0v11m4-11v11M5 7l1 13h12l1-13"
                                                            />
                                                        </svg>
                                                    </button>
                                                </form>

                                            @endif

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td
                                        colspan="6"
                                        class="px-5 py-14 text-center"
                                    >
                                        <div class="mx-auto flex max-w-sm flex-col items-center">

                                            <div class="mb-4 rounded-full bg-slate-100 p-4 text-slate-400 dark:bg-slate-700 dark:text-slate-500">
                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    class="h-8 w-8"
                                                    fill="none"
                                                    viewBox="0 0 24 24"
                                                    stroke="currentColor"
                                                    stroke-width="1.6"
                                                >
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952M15 19.128v-.003c0-1.114-.668-2.133-1.699-2.572A9.02 9.02 0 0012 16.25a9.02 9.02 0 00-1.301.303C9.668 16.992 9 18.011 9 19.125v.003m6 0a9.38 9.38 0 01-6 0m6 0v-.003c0-1.114-.668-2.133-1.699-2.572A9.02 9.02 0 0012 16.25a9.02 9.02 0 00-1.301.303C9.668 16.992 9 18.011 9 19.125v.003m6 0a9.38 9.38 0 01-6 0M12 13a4 4 0 100-8 4 4 0 000 8z"
                                                    />
                                                </svg>
                                            </div>

                                            <h3 class="text-base font-semibold text-slate-900 dark:text-white">
                                                Ningún usuario encontrado
                                            </h3>

                                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                                {{ $search !== '' || $perfil !== ''
                                                    ? 'Prueba modificando los filtros de búsqueda.'
                                                    : 'Aún no hay usuarios registrados en Delta System.'
                                                }}
                                            </p>

                                            @if($search === '' && $perfil === '')
                                                <a
                                                    href="{{ route('users.create') }}"
                                                    class="mt-4 inline-flex items-center rounded-xl bg-cyan-600 px-4 py-2 text-sm font-semibold text-white hover:bg-cyan-700"
                                                >
                                                    Agregar primer usuario
                                                </a>
                                            @endif

                                        </div>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>

                {{-- Footer --}}
                <div class="border-t border-slate-200 px-5 py-4 dark:border-slate-700">
                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Mostrando registros del
                        {{ $usuarios->count() > 0 ? 1 : 0 }}
                        al
                        {{ $usuarios->count() }}
                        de un total de
                        {{ $usuarios->count() }}
                    </p>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>