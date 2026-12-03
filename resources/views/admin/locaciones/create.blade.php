
<x-app-layout>
    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">

            {{-- Encabezado --}}
            <div class="mb-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm font-medium text-cyan-600 dark:text-cyan-400">
                            Mi Taller
                        </p>

                        <h1 class="mt-1 text-2xl font-bold text-slate-900 dark:text-white">
                            Nueva locación
                        </h1>

                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Registra una nueva locación para la sucursal activa.
                        </p>
                    </div>

                    <a
                        href="{{ route('locations.index') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700 dark:focus:ring-offset-slate-900"
                    >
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
                                d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"
                            />
                        </svg>

                        Regresar
                    </a>
                </div>
            </div>

            {{-- Formulario --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-800">

                {{-- Encabezado del formulario --}}
                <div class="border-b border-slate-200 px-6 py-5 dark:border-slate-700">
                    <div class="flex items-start gap-4">

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-cyan-50 text-cyan-600 dark:bg-cyan-900/30 dark:text-cyan-400">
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
                                    d="M3.75 21h16.5M5.25 21V7.5L12 3l6.75 4.5V21M8.25 21v-6.75h7.5V21M8.25 9.75h.01M12 9.75h.01M15.75 9.75h.01"
                                />
                            </svg>
                        </div>

                        <div>
                            <h2 class="text-base font-semibold text-slate-900 dark:text-white">
                                Información de la locación
                            </h2>

                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                Ingresa el nombre con el que identificarás esta locación.
                            </p>
                        </div>

                    </div>
                </div>

                <form
                    method="POST"
                    action="{{ route('locations.store') }}"
                    class="p-6"
                >
                    @csrf

                    <div class="max-w-2xl">

                        {{-- Nombre --}}
                        <div>
                            <label
                                for="nombre"
                                class="block text-sm font-medium text-slate-700 dark:text-slate-200"
                            >
                                Nombre
                                <span class="text-red-500">*</span>
                            </label>

                            <input
                                id="nombre"
                                name="nombre"
                                type="text"
                                value="{{ old('nombre') }}"
                                required
                                maxlength="255"
                                autofocus
                                placeholder="Ej. Recepción, Taller, Almacén"
                                class="mt-2 block w-full rounded-lg border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:placeholder:text-slate-500 dark:focus:border-cyan-400 dark:focus:ring-cyan-400"
                            >

                            @error('nombre')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">
                                    {{ $message }}
                                </p>
                            @enderror

                            <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                                La locación se registrará automáticamente en la sucursal activa.
                            </p>
                        </div>

                    </div>

                    {{-- Acciones --}}
                    <div class="mt-8 flex flex-col-reverse gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:justify-end dark:border-slate-700">

                        <a
                            href="{{ route('locations.index') }}"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700 dark:focus:ring-offset-slate-900"
                        >
                            Cancelar
                        </a>

                        <button
                            type="submit"
                            class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-lg bg-cyan-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-cyan-700 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2 dark:hover:bg-cyan-500 dark:focus:ring-offset-slate-900"
                        >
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
                                    d="M12 4.5v15m7.5-7.5h-15"
                                />
                            </svg>

                            Guardar locación
                        </button>

                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>