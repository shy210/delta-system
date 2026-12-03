<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-slate-800 dark:text-slate-100">
                    Todos los servicios
                </h2>

                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Administra el catálogo de servicios disponibles en la sucursal activa.
                </p>
            </div>

            <a
                href="{{ route('services.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-cyan-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-cyan-700 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="h-5 w-5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M12 4v16m8-8H4"
                    />
                </svg>

                Agregar servicio
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Mensajes --}}
            @if (session('success'))
                <div
                    class="flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800 dark:border-emerald-900/60 dark:bg-emerald-950/30 dark:text-emerald-300"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="mt-0.5 h-5 w-5 shrink-0"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"
                        />
                    </svg>

                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div
                    class="flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-800 dark:border-red-900/60 dark:bg-red-950/30 dark:text-red-300"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="mt-0.5 h-5 w-5 shrink-0"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 9v3.75m0 3h.008v.008H12V15.75ZM10.29 3.86 1.82 18a2 2 0 0 0 1.72 3h16.92a2 2 0 0 0 1.72-3L13.71 3.86a2 2 0 0 0-3.42 0Z"
                        />
                    </svg>

                    <span>{{ session('error') }}</span>
                </div>
            @endif

            {{-- Estadísticas --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

                {{-- Servicios registrados --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-800">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                                Servicios registrados
                            </p>

                            <p class="mt-2 text-2xl font-bold text-slate-800 dark:text-slate-100">
                                {{ $services->total() }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-cyan-100 p-3 text-cyan-700 dark:bg-cyan-950/50 dark:text-cyan-400">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-6 w-6"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M9 12h6m-6 4h6M7.5 3h6.879a2 2 0 0 1 1.414.586l2.621 2.621A2 2 0 0 1 19 7.621V19.5A1.5 1.5 0 0 1 17.5 21h-10A1.5 1.5 0 0 1 6 19.5v-15A1.5 1.5 0 0 1 7.5 3Z"
                                />
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Servicios activos --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-800">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                                Servicios activos
                            </p>

                            <p class="mt-2 text-2xl font-bold text-slate-800 dark:text-slate-100">
                                {{ $activeServicesCount }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-emerald-100 p-3 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-400">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-6 w-6"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"
                                />
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Resultados actuales --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-800">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                                Resultados actuales
                            </p>

                            <p class="mt-2 text-2xl font-bold text-slate-800 dark:text-slate-100">
                                {{ $services->count() }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-slate-100 p-3 text-slate-700 dark:bg-slate-700 dark:text-slate-300">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-6 w-6"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="m21 21-4.35-4.35m1.35-5.4a6.75 6.75 0 1 1-13.5 0 6.75 6.75 0 0 1 13.5 0Z"
                                />
                            </svg>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Buscador y exportaciones --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-800">

                <form
                    method="GET"
                    action="{{ route('services.index') }}"
                    class="flex flex-col gap-4 lg:flex-row lg:items-center"
                >

                    <div class="relative flex-1">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5 text-slate-400"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="m21 21-4.35-4.35m1.35-5.4a6.75 6.75 0 1 1-13.5 0 6.75 6.75 0 0 1 13.5 0Z"
                                />
                            </svg>
                        </div>

                        <input
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Buscar por nombre, descripción, tipo, marca o modelo..."
                            class="w-full rounded-xl border-slate-300 bg-white py-3 pl-10 pr-4 text-sm text-slate-700 shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-600 dark:bg-slate-900 dark:text-slate-200 dark:placeholder-slate-500"
                        >
                    </div>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-800 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-700 dark:bg-slate-700 dark:hover:bg-slate-600"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="m21 21-4.35-4.35m1.35-5.4a6.75 6.75 0 1 1-13.5 0 6.75 6.75 0 0 1 13.5 0Z"
                            />
                        </svg>

                        Buscar
                    </button>

                    @if ($search)
                        <a
                            href="{{ route('services.index') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-slate-600 dark:text-slate-300 dark:hover:bg-slate-700"
                        >
                            Limpiar
                        </a>
                    @endif

                </form>

                {{-- Exportaciones --}}
                <div class="mt-4 flex flex-wrap gap-2 border-t border-slate-200 pt-4 dark:border-slate-700">

                    {{-- PDF --}}
                    <a
                        href="{{ route('services.export.pdf', ['search' => $search]) }}"
                        class="inline-flex items-center gap-2 rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-600 dark:text-slate-300 dark:hover:bg-slate-700"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M19.5 14.25v-8.5A2.75 2.75 0 0 0 16.75 3h-9.5A2.75 2.75 0 0 0 4.5 5.75v12.5A2.75 2.75 0 0 0 7.25 21h7.5M14 3v5h5M14.25 16.5h5.5m-5.5 3h5.5"
                            />
                        </svg>

                        PDF
                    </a>

                    {{-- Excel --}}
                    <a
                        href="{{ route('services.export.excel', ['search' => $search]) }}"
                        class="inline-flex items-center gap-2 rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-600 dark:text-slate-300 dark:hover:bg-slate-700"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M4.5 4.5h15v15h-15v-15Zm4 4 7 7m0-7-7 7"
                            />
                        </svg>

                        Excel
                    </a>

                    {{-- Imprimir --}}
                    <a
                        href="{{ route('services.print', ['search' => $search]) }}"
                        target="_blank"
                        class="inline-flex items-center gap-2 rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-600 dark:text-slate-300 dark:hover:bg-slate-700"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M6.75 8.25V4.5h10.5v3.75M6 18h12m-12-3.75h12M5.25 8.25h13.5A2.25 2.25 0 0 1 21 10.5v5.25A2.25 2.25 0 0 1 18.75 18H5.25A2.25 2.25 0 0 1 3 15.75V10.5a2.25 2.25 0 0 1 2.25-2.25Z"
                            />
                        </svg>

                        Imprimir
                    </a>

                </div>
            </div>

            {{-- Tabla --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-800">

                <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-700">
                    <h3 class="text-base font-semibold text-slate-800 dark:text-slate-100">
                        Catálogo de servicios
                    </h3>

                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Consulta y administra los servicios registrados.
                    </p>
                </div>

                @if ($services->count())

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700">

                            <thead class="bg-slate-50 dark:bg-slate-900/50">
                                <tr>

                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                        Nombre
                                    </th>

                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                        Descripción
                                    </th>

                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                        Precio
                                    </th>

                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                        Marca
                                    </th>

                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                        Modelo
                                    </th>

                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                        Tipo
                                    </th>

                                    <th class="px-5 py-3 text-center text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                        Acciones
                                    </th>

                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-200 dark:divide-slate-700">

                                @foreach ($services as $service)

                                    <tr class="transition hover:bg-slate-50 dark:hover:bg-slate-700/30">

                                        {{-- Nombre --}}
                                        <td class="whitespace-nowrap px-5 py-4">
                                            <div>
                                                <p class="font-semibold text-slate-800 dark:text-slate-100">
                                                    {{ $service->nombre }}
                                                </p>

                                                @if ($service->codigo)
                                                    <p class="mt-1 text-xs text-slate-400">
                                                        {{ $service->codigo }}
                                                    </p>
                                                @endif
                                            </div>
                                        </td>

                                        {{-- Descripción --}}
                                        <td class="max-w-xs px-5 py-4">
                                            <p class="truncate text-sm text-slate-600 dark:text-slate-300">
                                                {{ $service->descripcion }}
                                            </p>
                                        </td>

                                        {{-- Precio --}}
                                        <td class="whitespace-nowrap px-5 py-4">
                                            <span class="font-semibold text-slate-800 dark:text-slate-100">
                                                ${{ number_format((float) $service->precio, 2) }}
                                            </span>
                                        </td>

                                        {{-- Marca --}}
                                        <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600 dark:text-slate-300">
                                            {{ $service->marca ?: '—' }}
                                        </td>

                                        {{-- Modelo --}}
                                        <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600 dark:text-slate-300">
                                            {{ $service->modelo ?: '—' }}
                                        </td>

                                        {{-- Tipo --}}
                                        <td class="whitespace-nowrap px-5 py-4">

                                            @if ($service->tipo)

                                                <span class="inline-flex rounded-full bg-cyan-100 px-2.5 py-1 text-xs font-medium text-cyan-800 dark:bg-cyan-950/50 dark:text-cyan-300">
                                                    {{ $service->tipo }}
                                                </span>

                                            @else

                                                <span class="text-sm text-slate-400">
                                                    —
                                                </span>

                                            @endif

                                        </td>

                                        {{-- Acciones --}}
                                        <td class="whitespace-nowrap px-5 py-4">

                                            <div class="flex items-center justify-center gap-2">

                                                {{-- Editar --}}
                                                <a
                                                    href="{{ route('services.edit', $service) }}"
                                                    title="Editar servicio"
                                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 transition hover:bg-cyan-50 hover:text-cyan-700 dark:text-slate-400 dark:hover:bg-cyan-950/40 dark:hover:text-cyan-400"
                                                >
                                                    <svg
                                                        xmlns="http://www.w3.org/2000/svg"
                                                        class="h-5 w-5"
                                                        viewBox="0 0 24 24"
                                                        fill="none"
                                                        stroke="currentColor"
                                                        stroke-width="2"
                                                    >
                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652l-9.39 9.39a4.5 4.5 0 0 1-1.897 1.13l-3.122.936.936-3.122a4.5 4.5 0 0 1 1.13-1.897l8.004-8.004Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10"
                                                        />
                                                    </svg>
                                                </a>

                                                {{-- Activar / desactivar --}}
                                                <form
                                                    method="POST"
                                                    action="{{ route('services.toggle-status', $service) }}"
                                                >
                                                    @csrf
                                                    @method('PATCH')

                                                    <button
                                                        type="submit"
                                                        title="{{ $service->activo ? 'Desactivar servicio' : 'Activar servicio' }}"
                                                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 transition hover:bg-emerald-50 hover:text-emerald-700 dark:text-slate-400 dark:hover:bg-emerald-950/40 dark:hover:text-emerald-400"
                                                    >

                                                        @if ($service->activo)

                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                class="h-5 w-5"
                                                                viewBox="0 0 24 24"
                                                                fill="none"
                                                                stroke="currentColor"
                                                                stroke-width="2"
                                                            >
                                                                <path
                                                                    stroke-linecap="round"
                                                                    stroke-linejoin="round"
                                                                    d="M2.036 12.322a1.012 1.012 0 0 1 0-.644C3.423 7.51 7.36 4.5 12 4.5c4.64 0 8.577 3.01 9.964 7.178.07.21.07.434 0 .644C20.577 16.49 16.64 19.5 12 19.5c-4.64 0-8.577-3.01-9.964-7.178ZM15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"
                                                                />
                                                            </svg>

                                                        @else

                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                class="h-5 w-5"
                                                                viewBox="0 0 24 24"
                                                                fill="none"
                                                                stroke="currentColor"
                                                                stroke-width="2"
                                                            >
                                                                <path
                                                                    stroke-linecap="round"
                                                                    stroke-linejoin="round"
                                                                    d="M3.98 8.223A10.477 10.477 0 0 0 2.036 12.322a1.012 1.012 0 0 0 0 .644C3.423 17.49 7.36 20.5 12 20.5c1.78 0 3.45-.442 4.916-1.222M6.228 6.228A10.45 10.45 0 0 1 12 4.5c4.64 0 8.577 3.01 9.964 7.178.07.21.07.434 0 .644a10.523 10.523 0 0 1-4.132 5.036M6.228 6.228 3 3m3.228 3.228 3.116 3.116m0 0a3 3 0 1 0 4.242 4.242M9.344 9.344l4.242 4.242"
                                                                />
                                                            </svg>

                                                        @endif

                                                    </button>
                                                </form>

                                                {{-- Eliminar --}}
                                                <form
                                                    method="POST"
                                                    action="{{ route('services.destroy', $service) }}"
                                                    onsubmit="return confirm('¿Estás segura de que deseas eliminar este servicio?');"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        title="Eliminar servicio"
                                                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 transition hover:bg-red-50 hover:text-red-700 dark:text-slate-400 dark:hover:bg-red-950/40 dark:hover:text-red-400"
                                                    >
                                                        <svg
                                                            xmlns="http://www.w3.org/2000/svg"
                                                            class="h-5 w-5"
                                                            viewBox="0 0 24 24"
                                                            fill="none"
                                                            stroke="currentColor"
                                                            stroke-width="2"
                                                        >
                                                            <path
                                                                stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                                d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673A2.25 2.25 0 0 1 15.916 21H8.084a2.25 2.25 0 0 1-2.244-1.327L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-10.44.397a48.11 48.11 0 0 1-3.478-.397m0 0L3.75 5.25m16.5 0L20.25 5.25M9.75 5.25V3.75h4.5v1.5m-4.5 0h4.5"
                                                            />
                                                        </svg>
                                                    </button>
                                                </form>

                                            </div>
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>
                    </div>

                    {{-- Paginación --}}
                    <div class="border-t border-slate-200 px-5 py-4 dark:border-slate-700">
                        {{ $services->links() }}
                    </div>

                @else

                    <div class="px-6 py-16 text-center">

                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-slate-700 dark:text-slate-500">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-8 w-8"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M9 12h6m-6 4h6M7.5 3h6.879a2 2 0 0 1 1.414.586l2.621 2.621A2 2 0 0 1 19 7.621V19.5A1.5 1.5 0 0 1 17.5 21h-10A1.5 1.5 0 0 1 6 19.5v-15A1.5 1.5 0 0 1 7.5 3Z"
                                />
                            </svg>
                        </div>

                        <h3 class="mt-4 text-base font-semibold text-slate-800 dark:text-slate-100">
                            No hay servicios registrados
                        </h3>

                        @if ($search)

                            <p class="mx-auto mt-2 max-w-md text-sm text-slate-500 dark:text-slate-400">
                                No encontramos servicios que coincidan con
                                <strong class="font-semibold">"{{ $search }}"</strong>.
                            </p>

                            <a
                                href="{{ route('services.index') }}"
                                class="mt-5 inline-flex items-center justify-center rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-slate-600 dark:text-slate-300 dark:hover:bg-slate-700"
                            >
                                Limpiar búsqueda
                            </a>

                        @else

                            <p class="mx-auto mt-2 max-w-md text-sm text-slate-500 dark:text-slate-400">
                                Comienza agregando el primer servicio al catálogo.
                            </p>

                            <a
                                href="{{ route('services.create') }}"
                                class="mt-5 inline-flex items-center gap-2 rounded-xl bg-cyan-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-cyan-700"
                            >
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 4v16m8-8H4"
                                    />
                                </svg>

                                Agregar servicio
                            </a>

                        @endif

                    </div>

                @endif

            </div>

        </div>
    </div>

</x-app-layout>