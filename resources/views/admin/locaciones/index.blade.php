
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-slate-800 dark:text-slate-100">
                    Locaciones
                </h2>

                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Administra las locaciones registradas en la sucursal activa.
                </p>
            </div>

            <a
                href="{{ route('locations.create') }}"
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
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/>
                </svg>

                Nueva locación
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Mensaje de éxito --}}
            @if (session('success'))
                <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 dark:border-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300">
                    <div class="flex items-center gap-3">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5 shrink-0"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M9 12.75 11.25 15 15 9.75"
                            />
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"
                            />
                        </svg>

                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            {{-- Contenedor principal --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-900">

                {{-- Encabezado --}}
                <div class="border-b border-slate-200 px-5 py-5 dark:border-slate-700 sm:px-6">
                    <div class="flex flex-col gap-5">

                        <div>
                            <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100">
                                Lista de locaciones
                            </h3>

                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                Consulta y administra las locaciones de esta sucursal.
                            </p>
                        </div>

                        {{-- Buscador --}}
                        <form
                            method="GET"
                            action="{{ route('locations.index') }}"
                            class="flex flex-col gap-3 lg:flex-row"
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
                                        <circle cx="11" cy="11" r="8"/>
                                        <path stroke-linecap="round" d="m21 21-4.35-4.35"/>
                                    </svg>
                                </div>

                                <input
                                    type="text"
                                    name="search"
                                    value="{{ $search }}"
                                    placeholder="Buscar locación..."
                                    class="block w-full rounded-xl border-slate-300 bg-white py-2.5 pl-10 pr-4 text-sm text-slate-900 placeholder-slate-400 shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100 dark:placeholder-slate-500"
                                >
                            </div>

                            <button
                                type="submit"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-800 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-900 dark:bg-slate-700 dark:hover:bg-slate-600"
                            >
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <circle cx="11" cy="11" r="8"/>
                                    <path stroke-linecap="round" d="m21 21-4.35-4.35"/>
                                </svg>

                                Buscar
                            </button>

                            @if ($search !== '')
                                <a
                                    href="{{ route('locations.index') }}"
                                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                                >
                                    Limpiar
                                </a>
                            @endif
                        </form>

                        {{-- Exportaciones --}}
                        <div class="flex flex-col gap-2 sm:flex-row sm:flex-wrap">

                            <a
                                href="{{ route('locations.export.excel', ['search' => $search]) }}"
                                class="inline-flex items-center justify-center gap-2 rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-2.5 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-100 dark:border-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300 dark:hover:bg-emerald-950/70"
                            >
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.5 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8.5L14.5 3Z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 3v6h6"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m8 13 4 4 4-4"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v8"/>
                                </svg>

                                Exportar Excel
                            </a>

                            <a
                                href="{{ route('locations.export.pdf', ['search' => $search]) }}"
                                class="inline-flex items-center justify-center gap-2 rounded-xl border border-rose-300 bg-rose-50 px-4 py-2.5 text-sm font-semibold text-rose-700 transition hover:bg-rose-100 dark:border-rose-800 dark:bg-rose-950/40 dark:text-rose-300 dark:hover:bg-rose-950/70"
                            >
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.5 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8.5L14.5 3Z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 3v6h6"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 15h2a2 2 0 1 0 0-4H8v8"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 11h1.5a2.5 2.5 0 0 1 0 5H14v-5Z"/>
                                </svg>

                                Exportar PDF
                            </a>

                            <a
                                href="{{ route('locations.print', ['search' => $search]) }}"
                                target="_blank"
                                class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                            >
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 9V4h12v5"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 14h12v7H6z"/>
                                </svg>

                                Imprimir
                            </a>

                        </div>
                    </div>
                </div>

                {{-- Tabla --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700">
                        <thead class="bg-slate-50 dark:bg-slate-800/70">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                    Nombre
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                    Usuario Registro
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                    Fecha de registro
                                </th>

                                <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                    Acciones
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-200 bg-white dark:divide-slate-700 dark:bg-slate-900">

                            @forelse ($locations as $location)
                                <tr class="transition hover:bg-slate-50 dark:hover:bg-slate-800/60">

                                    {{-- Nombre --}}
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-cyan-50 text-cyan-600 dark:bg-cyan-950/50 dark:text-cyan-300">
                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    class="h-5 w-5"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="2"
                                                >
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 21V7l7-4 7 4v14"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 21v-4h6v4"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 9h.01M12 9h.01M15 9h.01M9 12h.01M12 12h.01M15 12h.01"/>
                                                </svg>
                                            </div>

                                            <div>
                                                <div class="font-medium text-slate-800 dark:text-slate-100">
                                                    {{ $location->nombre }}
                                                </div>

                                                <div class="text-xs text-slate-500 dark:text-slate-400">
                                                    Locación
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Usuario --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600 dark:text-slate-300">
                                        {{ $location->user?->name ?? 'Sin usuario' }}
                                    </td>

                                    {{-- Fecha --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600 dark:text-slate-300">
                                        {{ $location->created_at?->format('d/m/Y H:i') }}
                                    </td>

                                    {{-- Acciones --}}
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="flex items-center justify-end gap-2">

                                            <a
                                                href="{{ route('locations.show', $location) }}"
                                                title="Ver"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-100 hover:text-cyan-600 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700 dark:hover:text-cyan-300"
                                            >
                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    class="h-4 w-4"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="2"
                                                >
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-6 9.75-6 9.75 6 9.75 6-3.75 6-9.75 6-9.75-6-9.75-6Z"/>
                                                    <circle cx="12" cy="12" r="2.5"/>
                                                </svg>
                                            </a>

                                            <a
                                                href="{{ route('locations.edit', $location) }}"
                                                title="Editar"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-100 hover:text-amber-600 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700 dark:hover:text-amber-300"
                                            >
                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    class="h-4 w-4"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="2"
                                                >
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 3.487 3.651 3.651M4 20l4.02-.67L19.95 7.4a2.586 2.586 0 0 0-3.658-3.658L4.362 15.67 4 20Z"/>
                                                </svg>
                                            </a>

                                            <form
                                                action="{{ route('locations.destroy', $location) }}"
                                                method="POST"
                                                onsubmit="return confirm('¿Seguro que deseas eliminar esta locación?');"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    title="Eliminar"
                                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-100 hover:text-rose-600 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700 dark:hover:text-rose-300"
                                                >
                                                    <svg
                                                        xmlns="http://www.w3.org/2000/svg"
                                                        class="h-4 w-4"
                                                        viewBox="0 0 24 24"
                                                        fill="none"
                                                        stroke="currentColor"
                                                        stroke-width="2"
                                                    >
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12M10 11v6M14 11v6M9 7l1-2h4l1 2M19 7l-.8 13H5.8L5 7"/>
                                                    </svg>
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-14 text-center">
                                        <div class="mx-auto flex max-w-md flex-col items-center">
                                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    class="h-7 w-7"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="1.8"
                                                >
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 21V7l7-4 7 4v14"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 21v-4h6v4"/>
                                                </svg>
                                            </div>

                                            <h4 class="mt-4 text-base font-semibold text-slate-800 dark:text-slate-100">
                                                No hay locaciones registradas
                                            </h4>

                                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                                @if ($search !== '')
                                                    No encontramos resultados para "{{ $search }}".
                                                @else
                                                    Comienza agregando la primera locación de esta sucursal.
                                                @endif
                                            </p>

                                            @if ($search !== '')
                                                <a
                                                    href="{{ route('locations.index') }}"
                                                    class="mt-5 inline-flex items-center rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                                                >
                                                    Ver todas
                                                </a>
                                            @else
                                                <a
                                                    href="{{ route('locations.create') }}"
                                                    class="mt-5 inline-flex items-center gap-2 rounded-xl bg-cyan-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-cyan-700"
                                                >
                                                    Nueva locación
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

                {{-- Pie --}}
                @if ($locations->count() > 0)
                    <div class="border-t border-slate-200 bg-slate-50 px-6 py-4 dark:border-slate-700 dark:bg-slate-800/50">
                        <p class="text-sm text-slate-500 dark:text-slate-400">
                            Mostrando
                            <span class="font-semibold text-slate-700 dark:text-slate-200">
                                {{ $locations->count() }}
                            </span>
                            {{ $locations->count() === 1 ? 'locación' : 'locaciones' }}.
                        </p>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
