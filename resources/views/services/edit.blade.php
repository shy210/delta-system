<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <div class="flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400">
                <a
                    href="{{ route('services.index') }}"
                    class="transition hover:text-cyan-600 dark:hover:text-cyan-400"
                >
                    Mi Taller
                </a>

                <span>/</span>

                <a
                    href="{{ route('services.index') }}"
                    class="transition hover:text-cyan-600 dark:hover:text-cyan-400"
                >
                    Servicios
                </a>

                <span>/</span>

                <span class="text-slate-700 dark:text-slate-300">
                    Editar servicio
                </span>
            </div>

            <h2 class="text-xl font-semibold text-slate-800 dark:text-slate-100">
                Editar servicio
            </h2>

            <p class="text-sm text-slate-500 dark:text-slate-400">
                Actualiza la información del servicio seleccionado.
            </p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">

            <form
                method="POST"
                action="{{ route('services.update', $service) }}"
                class="space-y-6"
            >

                @csrf
                @method('PUT')

                {{-- Errores generales --}}
                @if ($errors->any())
                    <div class="rounded-2xl border border-red-200 bg-red-50 p-4 dark:border-red-900/60 dark:bg-red-950/30">
                        <div class="flex items-start gap-3">

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="mt-0.5 h-5 w-5 shrink-0 text-red-600 dark:text-red-400"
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

                            <div>
                                <p class="font-semibold text-red-800 dark:text-red-300">
                                    Revisa la información ingresada.
                                </p>

                                <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-700 dark:text-red-400">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>

                        </div>
                    </div>
                @endif

                {{-- Información del servicio --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-800">

                    <div class="border-b border-slate-200 px-6 py-5 dark:border-slate-700">
                        <div class="flex items-center gap-3">

                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-100 text-cyan-700 dark:bg-cyan-950/50 dark:text-cyan-400">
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
                                        d="M9 12h6m-6 4h6M7.5 3h6.879a2 2 0 0 1 1.414.586l2.621 2.621A2 2 0 0 1 19 7.621V19.5A1.5 1.5 0 0 1 17.5 21h-10A1.5 1.5 0 0 1 6 19.5v-15A1.5 1.5 0 0 1 7.5 3Z"
                                    />
                                </svg>
                            </div>

                            <div>
                                <h3 class="font-semibold text-slate-800 dark:text-slate-100">
                                    Información del servicio
                                </h3>

                                <p class="text-sm text-slate-500 dark:text-slate-400">
                                    Modifica los datos principales del servicio.
                                </p>
                            </div>

                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-6 p-6 md:grid-cols-2">

                        {{-- Código --}}
                        <div class="md:col-span-2">
                            <label
                                for="codigo"
                                class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300"
                            >
                                Código del servicio
                            </label>

                            <div class="flex items-center gap-3">

                                <div class="flex-1">
                                    <input
                                        id="codigo"
                                        type="text"
                                        value="{{ $service->codigo }}"
                                        disabled
                                        class="block w-full rounded-xl border-slate-300 bg-slate-100 px-4 py-3 text-sm font-medium text-slate-600 shadow-sm dark:border-slate-600 dark:bg-slate-900/60 dark:text-slate-400"
                                    >
                                </div>

                                <span class="inline-flex items-center rounded-full bg-cyan-100 px-3 py-2 text-xs font-semibold text-cyan-800 dark:bg-cyan-950/50 dark:text-cyan-300">
                                    Automático
                                </span>

                            </div>

                            <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                                El código es generado automáticamente y no puede modificarse.
                            </p>
                        </div>

                        {{-- Nombre --}}
                        <div class="md:col-span-2">
                            <label
                                for="nombre"
                                class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300"
                            >
                                Nombre <span class="text-red-500">*</span>
                            </label>

                            <input
                                id="nombre"
                                name="nombre"
                                type="text"
                                value="{{ old('nombre', $service->nombre) }}"
                                required
                                maxlength="255"
                                placeholder="Ej. Cambio de pantalla"
                                class="block w-full rounded-xl border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 shadow-sm placeholder:text-slate-400 focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-600 dark:bg-slate-900 dark:text-slate-100 dark:placeholder:text-slate-500"
                            >

                            @error('nombre')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Descripción --}}
                        <div class="md:col-span-2">
                            <label
                                for="descripcion"
                                class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300"
                            >
                                Descripción <span class="text-red-500">*</span>
                            </label>

                            <textarea
                                id="descripcion"
                                name="descripcion"
                                rows="5"
                                required
                                placeholder="Describe en qué consiste el servicio..."
                                class="block w-full resize-y rounded-xl border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 shadow-sm placeholder:text-slate-400 focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-600 dark:bg-slate-900 dark:text-slate-100 dark:placeholder:text-slate-500"
                            >{{ old('descripcion', $service->descripcion) }}</textarea>

                            @error('descripcion')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Tipo --}}
                        <div>
                            <label
                                for="tipo"
                                class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300"
                            >
                                Tipo
                            </label>

                            <input
                                id="tipo"
                                name="tipo"
                                type="text"
                                value="{{ old('tipo', $service->tipo) }}"
                                maxlength="100"
                                placeholder="Ej. Reparación"
                                class="block w-full rounded-xl border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 shadow-sm placeholder:text-slate-400 focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-600 dark:bg-slate-900 dark:text-slate-100 dark:placeholder:text-slate-500"
                            >

                            @error('tipo')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Precio --}}
                        <div>
                            <label
                                for="precio"
                                class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300"
                            >
                                Precio <span class="text-red-500">*</span>
                            </label>

                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-sm font-medium text-slate-500 dark:text-slate-400">
                                    $
                                </span>

                                <input
                                    id="precio"
                                    name="precio"
                                    type="number"
                                    value="{{ old('precio', $service->precio) }}"
                                    required
                                    min="0"
                                    max="99999999.99"
                                    step="0.01"
                                    placeholder="0.00"
                                    class="block w-full rounded-xl border-slate-300 bg-white py-3 pl-9 pr-4 text-sm text-slate-800 shadow-sm placeholder:text-slate-400 focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-600 dark:bg-slate-900 dark:text-slate-100 dark:placeholder:text-slate-500"
                                >
                            </div>

                            @error('precio')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- Datos del equipo --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-800">

                    <div class="border-b border-slate-200 px-6 py-5 dark:border-slate-700">
                        <div class="flex items-center gap-3">

                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <rect
                                        width="14"
                                        height="18"
                                        x="5"
                                        y="3"
                                        rx="2"
                                    />
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M9 7h6M9 11h6M9 15h3"
                                    />
                                </svg>
                            </div>

                            <div>
                                <h3 class="font-semibold text-slate-800 dark:text-slate-100">
                                    Datos del equipo
                                </h3>

                                <p class="text-sm text-slate-500 dark:text-slate-400">
                                    Información opcional para especificar a qué equipos aplica.
                                </p>
                            </div>

                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-6 p-6 md:grid-cols-2">

                        {{-- Marca --}}
                        <div>
                            <label
                                for="marca"
                                class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300"
                            >
                                Marca
                            </label>

                            <input
                                id="marca"
                                name="marca"
                                type="text"
                                value="{{ old('marca', $service->marca) }}"
                                maxlength="100"
                                placeholder="Ej. Apple"
                                class="block w-full rounded-xl border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 shadow-sm placeholder:text-slate-400 focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-600 dark:bg-slate-900 dark:text-slate-100 dark:placeholder:text-slate-500"
                            >

                            @error('marca')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Modelo --}}
                        <div>
                            <label
                                for="modelo"
                                class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300"
                            >
                                Modelo
                            </label>

                            <input
                                id="modelo"
                                name="modelo"
                                type="text"
                                value="{{ old('modelo', $service->modelo) }}"
                                maxlength="100"
                                placeholder="Ej. iPhone 13"
                                class="block w-full rounded-xl border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 shadow-sm placeholder:text-slate-400 focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-600 dark:bg-slate-900 dark:text-slate-100 dark:placeholder:text-slate-500"
                            >

                            @error('modelo')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- Estado --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-800">

                    <div class="flex flex-col gap-4 p-6 sm:flex-row sm:items-center sm:justify-between">

                        <div>
                            <h3 class="font-semibold text-slate-800 dark:text-slate-100">
                                Estado del servicio
                            </h3>

                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                Los servicios inactivos no estarán disponibles para utilizarse en otros procesos.
                            </p>
                        </div>

                        <label class="inline-flex cursor-pointer items-center gap-3">

                            <input
                                type="hidden"
                                name="activo"
                                value="0"
                            >

                            <input
                                type="checkbox"
                                name="activo"
                                value="1"
                                @checked(old('activo', $service->activo))
                                class="h-5 w-5 rounded border-slate-300 text-cyan-600 focus:ring-cyan-500 dark:border-slate-600 dark:bg-slate-900"
                            >

                            <span class="text-sm font-medium text-slate-700 dark:text-slate-300">
                                Servicio activo
                            </span>

                        </label>

                    </div>
                </div>

                {{-- Botones --}}
                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">

                    <a
                        href="{{ route('services.index') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700 dark:focus:ring-offset-slate-900"
                    >
                        Cancelar
                    </a>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-cyan-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-cyan-700 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900"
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
                                d="M5 12.75 9.25 17 19 7.25"
                            />
                        </svg>

                        Guardar cambios
                    </button>

                </div>

            </form>

        </div>
    </div>

</x-app-layout>