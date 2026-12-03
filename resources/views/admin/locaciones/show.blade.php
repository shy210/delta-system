
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium text-cyan-600 dark:text-cyan-400">
                    Mi Taller
                </p>

                <h2 class="mt-1 text-xl font-semibold text-slate-900 dark:text-white">
                    Detalle de locación
                </h2>

                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Consulta la información de la locación registrada.
                </p>
            </div>

            <a
                href="{{ route('locations.index') }}"
                class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700 dark:focus:ring-offset-slate-900"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>

                Regresar
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-800">

                {{-- Encabezado --}}
                <div class="border-b border-slate-200 px-6 py-6 dark:border-slate-700">
                    <div class="flex items-center gap-4">

                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-cyan-50 text-cyan-600 dark:bg-cyan-900/30 dark:text-cyan-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M5.25 21V7.5L12 3l6.75 4.5V21M8.25 21v-6.75h7.5V21M8.25 9.75h.01M12 9.75h.01M15.75 9.75h.01"/>
                            </svg>
                        </div>

                        <div class="min-w-0">
                            <h3 class="truncate text-lg font-semibold text-slate-900 dark:text-white">
                                {{ $location->nombre }}
                            </h3>

                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                Locación de la sucursal activa
                            </p>
                        </div>

                    </div>
                </div>

                {{-- Información --}}
                <div class="divide-y divide-slate-200 dark:divide-slate-700">

                    <div class="grid gap-6 px-6 py-6 sm:grid-cols-2">

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                Nombre
                            </p>

                            <p class="mt-2 text-sm font-medium text-slate-900 dark:text-white">
                                {{ $location->nombre }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                Usuario registro
                            </p>

                            <p class="mt-2 text-sm font-medium text-slate-900 dark:text-white">
                                {{ $location->user?->name ?? '—' }}
                            </p>
                        </div>

                    </div>

                    <div class="grid gap-6 px-6 py-6 sm:grid-cols-2">

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                Sucursal
                            </p>

                            <p class="mt-2 text-sm font-medium text-slate-900 dark:text-white">
                                {{ $location->branch?->nombre ?? '—' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                Fecha de registro
                            </p>

                            <p class="mt-2 text-sm font-medium text-slate-900 dark:text-white">
                                {{ $location->created_at?->format('d/m/Y H:i') ?? '—' }}
                            </p>
                        </div>

                    </div>

                </div>

                {{-- Acciones --}}
                <div class="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50 px-6 py-4 sm:flex-row sm:justify-end dark:border-slate-700 dark:bg-slate-900/40">

                    <a
                        href="{{ route('locations.index') }}"
                        class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700 dark:focus:ring-offset-slate-900"
                    >
                        Regresar
                    </a>

                    <a
                        href="{{ route('locations.edit', $location) }}"
                        class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-lg bg-cyan-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-cyan-700 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2 dark:hover:bg-cyan-500 dark:focus:ring-offset-slate-900"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                        </svg>

                        Editar locación
                    </a>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>
