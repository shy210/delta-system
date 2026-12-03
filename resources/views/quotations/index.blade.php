<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <p class="text-sm font-semibold text-cyan-600 dark:text-cyan-400">
                    Gestión comercial
                </p>

                <h2 class="text-2xl font-bold text-slate-800 dark:text-white">
                    Cotizaciones
                </h2>

                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Administra las cotizaciones de la sucursal activa.
                </p>
            </div>

            <a
                href="{{ route('quotations.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-cyan-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-cyan-700 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900"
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

                Agregar cotización
            </a>

        </div>
    </x-slot>

    <div class="py-6">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- ========================================================= --}}
            {{-- MENSAJES --}}
            {{-- ========================================================= --}}

            @if (session('success'))
                <div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700 dark:border-emerald-900/50 dark:bg-emerald-950/30 dark:text-emerald-300">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700 dark:border-red-900/50 dark:bg-red-950/30 dark:text-red-300">
                    {{ session('error') }}
                </div>
            @endif


            {{-- ========================================================= --}}
            {{-- CONTENEDOR PRINCIPAL --}}
            {{-- ========================================================= --}}

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-800">

                {{-- ===================================================== --}}
                {{-- ENCABEZADO --}}
                {{-- ===================================================== --}}

                <div class="border-b border-slate-200 px-5 py-5 dark:border-slate-700">

                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                        {{-- ================================================= --}}
                        {{-- BÚSQUEDA --}}
                        {{-- ================================================= --}}

                        <form
                            method="GET"
                            action="{{ route('quotations.index') }}"
                            class="w-full lg:max-w-xl"
                        >

                            <label
                                for="search"
                                class="sr-only"
                            >
                                Buscar cotización
                            </label>

                            <div class="relative">

                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="m21 21-4.35-4.35m1.35-5.4a6.75 6.75 0 1 1-13.5 0 6.75 6.75 0 0 1 13.5 0Z"
                                    />
                                </svg>

                                <input
                                    id="search"
                                    name="search"
                                    type="search"
                                    value="{{ $search }}"
                                    placeholder="Buscar por folio, cliente, correo o teléfono..."
                                    class="w-full rounded-xl border-slate-300 py-3 pl-10 pr-24 text-sm shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-600 dark:bg-slate-700 dark:text-white dark:placeholder-slate-400"
                                >

                                @if ($search)
                                    <a
                                        href="{{ route('quotations.index') }}"
                                        class="absolute right-2 top-1/2 -translate-y-1/2 rounded-lg px-2.5 py-1.5 text-xs font-semibold text-slate-500 transition hover:bg-slate-100 hover:text-slate-700 dark:text-slate-400 dark:hover:bg-slate-600 dark:hover:text-white"
                                    >
                                        Limpiar
                                    </a>
                                @endif

                            </div>

                        </form>


                        {{-- ================================================= --}}
                        {{-- EXPORTACIONES --}}
                        {{-- ================================================= --}}

                        <div class="flex flex-wrap items-center gap-2">

                            {{-- Excel --}}
                            <a
                                href="{{ route('quotations.export.excel', ['search' => $search]) }}"
                                class="inline-flex items-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-100 dark:border-emerald-900/50 dark:bg-emerald-950/30 dark:text-emerald-300 dark:hover:bg-emerald-900/40"
                                title="Exportar Excel"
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
                                        d="M4.5 4.5h15v15h-15z"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="m8 9 4 6m0-6-4 6m6-3h2.5"
                                    />
                                </svg>

                                <span class="hidden sm:inline">
                                    Excel
                                </span>

                            </a>


                            {{-- PDF --}}
                            <a
                                href="{{ route('quotations.export.pdf', ['search' => $search]) }}"
                                target="_blank"
                                class="inline-flex items-center gap-2 rounded-xl border border-red-200 bg-red-50 px-3.5 py-2.5 text-sm font-semibold text-red-700 transition hover:bg-red-100 dark:border-red-900/50 dark:bg-red-950/30 dark:text-red-300 dark:hover:bg-red-900/40"
                                title="Exportar PDF"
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
                                        d="M6 3.75h8.25L18 7.5v12.75A1.5 1.5 0 0 1 16.5 21h-9A1.5 1.5 0 0 1 6 19.5V3.75Z"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M14.25 3.75V7.5H18"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M8.5 13h7m-7 3h5"
                                    />
                                </svg>

                                <span class="hidden sm:inline">
                                    PDF
                                </span>

                            </a>


                            {{-- Imprimir --}}
                            <button
                                type="button"
                                onclick="window.print()"
                                class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 dark:hover:bg-slate-600"
                                title="Imprimir"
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
                                        d="M6.75 9V4.5h10.5V9M6 18h12m-10.5-4.5h9"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v4.5A2.25 2.25 0 0 1 18.75 18H5.25A2.25 2.25 0 0 1 3 15.75v-4.5A2.25 2.25 0 0 1 5.25 9Z"
                                    />
                                </svg>

                                <span class="hidden sm:inline">
                                    Imprimir
                                </span>

                            </button>

                        </div>

                    </div>


                    {{-- ================================================= --}}
                    {{-- INFORMACIÓN --}}
                    {{-- ================================================= --}}

                    <div class="mt-4 flex flex-wrap items-center gap-3 text-sm text-slate-500 dark:text-slate-400">

                        <span class="inline-flex items-center gap-2">

                            <span class="h-2 w-2 rounded-full bg-cyan-500"></span>

                            Sucursal:

                            <strong class="text-slate-700 dark:text-slate-200">
                                {{ $activeBranch->nombre }}
                            </strong>

                        </span>

                        <span class="hidden text-slate-300 sm:inline dark:text-slate-600">
                            |
                        </span>

                        <span>
                            {{ $quotations->total() }}
                            {{ $quotations->total() === 1 ? 'cotización' : 'cotizaciones' }}
                        </span>

                        @if ($search)

                            <span class="hidden text-slate-300 sm:inline dark:text-slate-600">
                                |
                            </span>

                            <span>

                                Resultado para:

                                <strong class="text-slate-700 dark:text-slate-200">
                                    "{{ $search }}"
                                </strong>

                            </span>

                        @endif

                    </div>

                </div>


                {{-- ========================================================= --}}
                {{-- TABLA --}}
                {{-- ========================================================= --}}

                <div id="quotations-print-area">

                    {{-- ===================================================== --}}
                    {{-- DESKTOP --}}
                    {{-- ===================================================== --}}

                    <div class="hidden overflow-x-auto lg:block">

                        <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700">

                            <thead class="bg-slate-50 dark:bg-slate-900/50">

                                <tr>

                                    <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                        #
                                    </th>

                                    <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                        Cliente
                                    </th>

                                    <th class="px-5 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                        Total
                                    </th>

                                    <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                        Fecha de Cotización
                                    </th>

                                    <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                        Vencimiento
                                    </th>

                                    <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                        Fecha de registro
                                    </th>

                                    <th class="px-5 py-4 text-center text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                        Acciones
                                    </th>

                                </tr>

                            </thead>


                            <tbody class="divide-y divide-slate-100 bg-white dark:divide-slate-700 dark:bg-slate-800">

                                @forelse ($quotations as $quotation)

                                    @php
                                        $estadoClasses = match ($quotation->estado) {
                                            'borrador' => 'bg-slate-100 text-slate-700 dark:bg-slate-700/60 dark:text-slate-300',
                                            'enviada' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400',
                                            'aprobada' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400',
                                            'rechazada' => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400',
                                            'vencida' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400',
                                            default => 'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-300',
                                        };

                                        $estadoTexto = match ($quotation->estado) {
                                            'borrador' => 'Borrador',
                                            'enviada' => 'Enviada',
                                            'aprobada' => 'Aprobada',
                                            'rechazada' => 'Rechazada',
                                            'vencida' => 'Vencida',
                                            default => ucfirst($quotation->estado),
                                        };
                                    @endphp


                                    <tr class="transition hover:bg-slate-50 dark:hover:bg-slate-700/40">

                                        {{-- # --}}
                                        <td class="whitespace-nowrap px-5 py-4">

                                            <div class="flex flex-col">

                                                <span class="font-bold text-slate-800 dark:text-white">
                                                    {{ $quotation->folio }}
                                                </span>

                                                <span class="mt-0.5 text-xs text-slate-400">
                                                    #{{ $quotation->id }}
                                                </span>

                                                {{-- ESTADO --}}
                                                <span class="mt-2 inline-flex w-fit rounded-full px-2.5 py-1 text-[11px] font-bold {{ $estadoClasses }}">
                                                    {{ $estadoTexto }}
                                                </span>

                                            </div>

                                        </td>


                                        {{-- Cliente --}}
                                        <td class="px-5 py-4">

                                            <div class="min-w-[180px]">

                                                <p class="font-semibold text-slate-800 dark:text-white">
                                                    {{ trim(
                                                        ($quotation->cliente?->nombre ?? '') . ' ' .
                                                        ($quotation->cliente?->apellido_paterno ?? '') . ' ' .
                                                        ($quotation->cliente?->apellido_materno ?? '')
                                                    ) ?: 'Sin cliente' }}
                                                </p>

                                                @if ($quotation->cliente?->correo)

                                                    <p class="mt-1 text-xs text-slate-400">
                                                        {{ $quotation->cliente->correo }}
                                                    </p>

                                                @endif

                                            </div>

                                        </td>


                                        {{-- Total --}}
                                        <td class="whitespace-nowrap px-5 py-4 text-right">

                                            <span class="font-bold text-slate-800 dark:text-white">
                                                ${{ number_format((float) $quotation->total, 2) }}
                                            </span>

                                        </td>


                                        {{-- Fecha cotización --}}
                                        <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600 dark:text-slate-300">

                                            {{ optional($quotation->fecha_creacion)->format('d/m/Y') }}

                                        </td>


                                        {{-- Vencimiento --}}
                                        <td class="whitespace-nowrap px-5 py-4 text-sm">

                                            @if ($quotation->fecha_vencimiento)

                                                @php
                                                    $vencida =
                                                        $quotation->fecha_vencimiento->isPast() &&
                                                        !in_array($quotation->estado, ['aprobada', 'rechazada']);
                                                @endphp

                                                <span class="{{ $vencida
                                                    ? 'font-semibold text-red-600 dark:text-red-400'
                                                    : 'text-slate-600 dark:text-slate-300'
                                                }}">

                                                    {{ $quotation->fecha_vencimiento->format('d/m/Y') }}

                                                </span>

                                            @else

                                                <span class="text-slate-400">
                                                    Sin vencimiento
                                                </span>

                                            @endif

                                        </td>


                                        {{-- Fecha registro --}}
                                        <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600 dark:text-slate-300">

                                            {{ optional($quotation->created_at)->format('d/m/Y H:i') }}

                                        </td>


                                        {{-- ================================================= --}}
                                        {{-- ACCIONES --}}
                                        {{-- ================================================= --}}

                                        <td class="px-5 py-4">

                                            <div class="flex items-center justify-center gap-1">

                                                {{-- VER --}}
                                                <a
                                                    href="{{ route('quotations.show', $quotation) }}"
                                                    class="rounded-lg p-2 text-slate-500 transition hover:bg-slate-100 hover:text-cyan-600 dark:text-slate-400 dark:hover:bg-slate-700 dark:hover:text-cyan-400"
                                                    title="Ver cotización"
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
                                                            d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12 18 18.75 12 18.75 2.25 12 2.25 12Z"
                                                        />

                                                        <circle
                                                            cx="12"
                                                            cy="12"
                                                            r="2.75"
                                                        />
                                                    </svg>

                                                </a>


                                                {{-- ================================================= --}}
                                                {{-- ACCIONES SOLO PARA BORRADOR --}}
                                                {{-- ================================================= --}}

                                                @if ($quotation->estado === 'borrador')

                                                    {{-- APROBAR --}}
                                                    <form
                                                        method="POST"
                                                        action="{{ route('quotations.approve', $quotation) }}"
                                                        onsubmit="return confirm('¿Deseas aprobar esta cotización?');"
                                                    >

                                                        @csrf

                                                        <button
                                                            type="submit"
                                                            class="rounded-lg p-2 text-emerald-600 transition hover:bg-emerald-50 hover:text-emerald-700 dark:text-emerald-400 dark:hover:bg-emerald-950/30 dark:hover:text-emerald-300"
                                                            title="Aprobar cotización"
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
                                                                    d="m5 12 4 4L19 6"
                                                                />
                                                            </svg>

                                                        </button>

                                                    </form>


                                                    {{-- RECHAZAR --}}
                                                    <form
                                                        method="POST"
                                                        action="{{ route('quotations.reject', $quotation) }}"
                                                        onsubmit="return confirm('¿Deseas rechazar esta cotización?');"
                                                    >

                                                        @csrf

                                                        <button
                                                            type="submit"
                                                            class="rounded-lg p-2 text-red-600 transition hover:bg-red-50 hover:text-red-700 dark:text-red-400 dark:hover:bg-red-950/30 dark:hover:text-red-300"
                                                            title="Rechazar cotización"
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
                                                                    d="M6 6l12 12M18 6 6 18"
                                                                />
                                                            </svg>

                                                        </button>

                                                    </form>


                                                    {{-- EDITAR --}}
                                                    <a
                                                        href="{{ route('quotations.edit', $quotation) }}"
                                                        class="rounded-lg p-2 text-slate-500 transition hover:bg-slate-100 hover:text-cyan-600 dark:text-slate-400 dark:hover:bg-slate-700 dark:hover:text-cyan-400"
                                                        title="Editar cotización"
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
                                                                d="m16.862 4.487 1.687-1.687a1.875 1.875 0 1 1 2.652 2.652l-9.193 9.193a4.5 4.5 0 0 1-1.897 1.13l-2.25.75.75-2.25a4.5 4.5 0 0 1 1.13-1.897l7.121-7.121Z"
                                                            />

                                                            <path
                                                                stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                                d="M19.5 14.25v4.125A2.625 2.625 0 0 1 16.875 21H5.625A2.625 2.625 0 0 1 3 18.375V7.125A2.625 2.625 0 0 1 5.625 4.5H9.75"
                                                            />
                                                        </svg>

                                                    </a>


                                                    {{-- ELIMINAR --}}
                                                    <form
                                                        method="POST"
                                                        action="{{ route('quotations.destroy', $quotation) }}"
                                                        onsubmit="return confirm('¿Seguro que deseas eliminar esta cotización?');"
                                                    >

                                                        @csrf
                                                        @method('DELETE')

                                                        <button
                                                            type="submit"
                                                            class="rounded-lg p-2 text-slate-500 transition hover:bg-red-50 hover:text-red-600 dark:text-slate-400 dark:hover:bg-red-950/30 dark:hover:text-red-400"
                                                            title="Eliminar cotización"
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
                                                                    d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673A2.25 2.25 0 0 1 15.916 21.75H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-10.32 0c-.34.059-.68.114-1.022.165m1.022-.165A48.11 48.11 0 0 1 12 5.25c2.3 0 4.604.144 6.478.443m-10.32 0V4.5a2.25 2.25 0 0 1 2.25-2.25h3.184a2.25 2.25 0 0 1 2.25 2.25v1.293"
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
                                            colspan="7"
                                            class="px-5 py-16 text-center"
                                        >

                                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400 dark:bg-slate-700 dark:text-slate-500">

                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    class="h-7 w-7"
                                                    fill="none"
                                                    viewBox="0 0 24 24"
                                                    stroke="currentColor"
                                                    stroke-width="1.8"
                                                >
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2Z"
                                                    />

                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        d="M13 3v6h6"
                                                    />
                                                </svg>

                                            </div>

                                            <p class="mt-4 font-semibold text-slate-700 dark:text-slate-200">
                                                Ningún dato disponible en esta tabla
                                            </p>

                                            @if ($search)

                                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                                    No encontramos cotizaciones con "{{ $search }}".
                                                </p>

                                                <a
                                                    href="{{ route('quotations.index') }}"
                                                    class="mt-4 inline-flex items-center rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200"
                                                >
                                                    Limpiar búsqueda
                                                </a>

                                            @else

                                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                                    Comienza creando tu primera cotización.
                                                </p>

                                                <a
                                                    href="{{ route('quotations.create') }}"
                                                    class="mt-4 inline-flex items-center gap-2 rounded-xl bg-cyan-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-cyan-700"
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

                                                    Crear cotización

                                                </a>

                                            @endif

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>


                    {{-- ===================================================== --}}
                    {{-- MOBILE --}}
                    {{-- ===================================================== --}}

                    <div class="space-y-3 p-4 lg:hidden">

                        @forelse ($quotations as $quotation)

                            @php
                                $estadoClasses = match ($quotation->estado) {
                                    'borrador' => 'bg-slate-100 text-slate-700 dark:bg-slate-700/60 dark:text-slate-300',
                                    'enviada' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400',
                                    'aprobada' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400',
                                    'rechazada' => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400',
                                    'vencida' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400',
                                    default => 'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-300',
                                };

                                $estadoTexto = match ($quotation->estado) {
                                    'borrador' => 'Borrador',
                                    'enviada' => 'Enviada',
                                    'aprobada' => 'Aprobada',
                                    'rechazada' => 'Rechazada',
                                    'vencida' => 'Vencida',
                                    default => ucfirst($quotation->estado),
                                };
                            @endphp


                            <div class="rounded-2xl border border-slate-200 p-4 dark:border-slate-700">

                                <div class="flex items-start justify-between gap-3">

                                    <div class="min-w-0">

                                        <p class="font-bold text-slate-800 dark:text-white">
                                            {{ $quotation->folio }}
                                        </p>

                                        <p class="mt-0.5 text-xs text-slate-400">
                                            #{{ $quotation->id }}
                                        </p>

                                        <span class="mt-2 inline-flex rounded-full px-2.5 py-1 text-[11px] font-bold {{ $estadoClasses }}">
                                            {{ $estadoTexto }}
                                        </span>

                                        <p class="mt-2 truncate text-sm font-medium text-slate-600 dark:text-slate-300">
                                            {{ trim(
                                                ($quotation->cliente?->nombre ?? '') . ' ' .
                                                ($quotation->cliente?->apellido_paterno ?? '') . ' ' .
                                                ($quotation->cliente?->apellido_materno ?? '')
                                            ) ?: 'Sin cliente' }}
                                        </p>

                                    </div>

                                    <span class="whitespace-nowrap text-lg font-black text-cyan-600 dark:text-cyan-400">
                                        ${{ number_format((float) $quotation->total, 2) }}
                                    </span>

                                </div>


                                <div class="mt-4 grid grid-cols-2 gap-4 text-sm">

                                    <div>

                                        <p class="text-xs font-semibold text-slate-400">
                                            Fecha de cotización
                                        </p>

                                        <p class="mt-1 text-slate-700 dark:text-slate-300">
                                            {{ optional($quotation->fecha_creacion)->format('d/m/Y') }}
                                        </p>

                                    </div>


                                    <div>

                                        <p class="text-xs font-semibold text-slate-400">
                                            Vencimiento
                                        </p>

                                        <p class="mt-1 text-slate-700 dark:text-slate-300">

                                            {{ $quotation->fecha_vencimiento
                                                ? $quotation->fecha_vencimiento->format('d/m/Y')
                                                : 'Sin vencimiento'
                                            }}

                                        </p>

                                    </div>


                                    <div>

                                        <p class="text-xs font-semibold text-slate-400">
                                            Fecha de registro
                                        </p>

                                        <p class="mt-1 text-slate-700 dark:text-slate-300">
                                            {{ optional($quotation->created_at)->format('d/m/Y H:i') }}
                                        </p>

                                    </div>


                                    <div>

                                        <p class="text-xs font-semibold text-slate-400">
                                            Cliente
                                        </p>

                                        <p class="mt-1 truncate text-slate-700 dark:text-slate-300">
                                            {{ $quotation->cliente?->correo ?? 'Sin correo' }}
                                        </p>

                                    </div>

                                </div>


                                {{-- ================================================= --}}
                                {{-- ACCIONES MOBILE --}}
                                {{-- ================================================= --}}

                                <div class="mt-4 flex flex-wrap items-center justify-end gap-1 border-t border-slate-200 pt-3 dark:border-slate-700">

                                    {{-- Ver --}}
                                    <a
                                        href="{{ route('quotations.show', $quotation) }}"
                                        class="rounded-lg p-2 text-slate-500 transition hover:bg-slate-100 hover:text-cyan-600 dark:text-slate-400 dark:hover:bg-slate-700 dark:hover:text-cyan-400"
                                        title="Ver cotización"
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
                                                d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12 18 18.75 12 18.75 2.25 12 2.25 12Z"
                                            />

                                            <circle
                                                cx="12"
                                                cy="12"
                                                r="2.75"
                                            />
                                        </svg>

                                    </a>


                                    @if ($quotation->estado === 'borrador')

                                        {{-- Aprobar --}}
                                        <form
                                            method="POST"
                                            action="{{ route('quotations.approve', $quotation) }}"
                                            onsubmit="return confirm('¿Deseas aprobar esta cotización?');"
                                        >

                                            @csrf

                                            <button
                                                type="submit"
                                                class="rounded-lg p-2 text-emerald-600 transition hover:bg-emerald-50 hover:text-emerald-700 dark:text-emerald-400 dark:hover:bg-emerald-950/30 dark:hover:text-emerald-300"
                                                title="Aprobar cotización"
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
                                                        d="m5 12 4 4L19 6"
                                                    />
                                                </svg>

                                            </button>

                                        </form>


                                        {{-- Rechazar --}}
                                        <form
                                            method="POST"
                                            action="{{ route('quotations.reject', $quotation) }}"
                                            onsubmit="return confirm('¿Deseas rechazar esta cotización?');"
                                        >

                                            @csrf

                                            <button
                                                type="submit"
                                                class="rounded-lg p-2 text-red-600 transition hover:bg-red-50 hover:text-red-700 dark:text-red-400 dark:hover:bg-red-950/30 dark:hover:text-red-300"
                                                title="Rechazar cotización"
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
                                                        d="M6 6l12 12M18 6 6 18"
                                                    />
                                                </svg>

                                            </button>

                                        </form>


                                        {{-- Editar --}}
                                        <a
                                            href="{{ route('quotations.edit', $quotation) }}"
                                            class="rounded-lg p-2 text-slate-500 transition hover:bg-slate-100 hover:text-cyan-600 dark:text-slate-400 dark:hover:bg-slate-700 dark:hover:text-cyan-400"
                                            title="Editar cotización"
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
                                                    d="m16.862 4.487 1.687-1.687a1.875 1.875 0 1 1 2.652 2.652l-9.193 9.193a4.5 4.5 0 0 1-1.897 1.13l-2.25.75.75-2.25a4.5 4.5 0 0 1 1.13-1.897l-7.121-7.121Z"
                                                />

                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    d="M19.5 14.25v4.125A2.625 2.625 0 0 1 16.875 21H5.625A2.625 2.625 0 0 1 3 18.375V7.125A2.625 2.625 0 0 1 5.625 4.5H9.75"
                                                />
                                            </svg>

                                        </a>


                                        {{-- Eliminar --}}
                                        <form
                                            method="POST"
                                            action="{{ route('quotations.destroy', $quotation) }}"
                                            onsubmit="return confirm('¿Seguro que deseas eliminar esta cotización?');"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="rounded-lg p-2 text-slate-500 transition hover:bg-red-50 hover:text-red-600 dark:text-slate-400 dark:hover:bg-red-950/30 dark:hover:text-red-400"
                                                title="Eliminar cotización"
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
                                                        d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673A2.25 2.25 0 0 1 15.916 21.75H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-10.32 0c-.34.059-.68.114-1.022.165m1.022-.165A48.11 48.11 0 0 1 12 5.25c2.3 0 4.604.144 6.478.443m-10.32 0V4.5a2.25 2.25 0 0 1 2.25-2.25h3.184a2.25 2.25 0 0 1 2.25 2.25v1.293"
                                                    />
                                                </svg>

                                            </button>

                                        </form>

                                    @endif

                                </div>

                            </div>

                        @empty

                            <div class="px-4 py-14 text-center">

                                <p class="font-semibold text-slate-700 dark:text-slate-200">
                                    Ningún dato disponible en esta tabla
                                </p>

                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">

                                    {{ $search
                                        ? 'No encontramos cotizaciones con esa búsqueda.'
                                        : 'Comienza creando tu primera cotización.'
                                    }}

                                </p>

                            </div>

                        @endforelse

                    </div>

                </div>


                {{-- ========================================================= --}}
                {{-- PAGINACIÓN --}}
                {{-- ========================================================= --}}

                @if ($quotations->hasPages())

                    <div class="border-t border-slate-200 px-5 py-4 dark:border-slate-700">
                        {{ $quotations->links() }}
                    </div>

                @endif

            </div>

        </div>

    </div>


    {{-- =============================================================== --}}
    {{-- ESTILOS DE IMPRESIÓN --}}
    {{-- =============================================================== --}}

    <style>

        @media print {

            body {
                background: white !important;
            }

            nav,
            header,
            .no-print,
            button,
            form,
            a {
                display: none !important;
            }

            #quotations-print-area {
                display: block !important;
                width: 100% !important;
            }

            #quotations-print-area table {
                width: 100% !important;
                border-collapse: collapse !important;
            }

            #quotations-print-area th,
            #quotations-print-area td {
                border: 1px solid #d1d5db !important;
                padding: 8px !important;
                font-size: 11px !important;
            }

            #quotations-print-area th {
                background: #f3f4f6 !important;
            }

            #quotations-print-area .hidden {
                display: table !important;
            }

            #quotations-print-area .lg\:hidden {
                display: none !important;
            }

        }

    </style>

</x-app-layout>