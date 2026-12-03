<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <p class="text-sm font-medium text-cyan-600 dark:text-cyan-400">
                    Mi Taller
                </p>

                <h2 class="mt-1 text-xl font-semibold text-slate-900 dark:text-white">
                    Editar locación
                </h2>

                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Actualiza el nombre de la locación.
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

                    <div class="flex items-start gap-4">

                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-cyan-50 text-cyan-600 dark:bg-cyan-900/30 dark:text-cyan-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-base font-semibold text-slate-900 dark:text-white">
                                Datos de la locación
                            </h3>

                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                Modifica únicamente el nombre de la locación.
                            </p>
                        </div>

                    </div>

                </div>

                {{-- Formulario --}}
                <form
                    method="POST"
                    action="{{ route('locations.update', $location) }}"
                >
                    @csrf
                    @method('PUT')

                    <div class="px-6 py-7">

                        <div>
                            <label
                                for="nombre"
                                class="block text-sm font-semibold text-slate-700 dark:text-slate-200"
                            >
                                Nombre
                                <span class="text-red-500">*</span>
                            </label>

                            <input
                                id="nombre"
                                name="nombre"
                                type="text"
                                value="{{ old('nombre', $location->nombre) }}"
                                required
                                autofocus
                                maxlength="255"
                                placeholder="Ej. Recepción, Taller, Almacén"
                                class="mt-2 block w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/20 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:placeholder:text-slate-500 dark:focus:border-cyan-400 dark:focus:ring-cyan-400/20"
                            >

                            @error('nombre')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">
                                    {{ $message }}
                                </p>
                            @enderror

                            <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                                El nombre identifica esta locación dentro de la sucursal.
                            </p>
                        </div>

                    </div>

                    {{-- Acciones --}}
                    <div class="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50 px-6 py-4 sm:flex-row sm:justify-end dark:border-slate-700 dark:bg-slate-900/40">

                        <a
                            href="{{ route('locations.index') }}"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700 dark:focus:ring-offset-slate-900"
                        >
                            Cancelar
                        </a>

                        <button
                            type="submit"
                            class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-lg bg-cyan-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-cyan-700 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2 dark:hover:bg-cyan-500 dark:focus:ring-offset-slate-900"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>

                            Guardar cambios
                        </button>

                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>
