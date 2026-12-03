<x-app-layout>
    <div class="min-h-screen bg-slate-50 dark:bg-slate-950">

        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

            {{-- ========================================================= --}}
            {{-- ENCABEZADO                                                 --}}
            {{-- ========================================================= --}}

            <div class="mb-8 flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">

                <div>
                    <div class="mb-2 flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.18em] text-cyan-600 dark:text-cyan-400">
                        <svg
                            class="h-4 w-4"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <path d="M14 2v6h6"/>
                            <path d="M8 13h8"/>
                            <path d="M8 17h6"/>
                        </svg>

                        Cotizaciones
                    </div>

                    <h1 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white">
                        Cotización {{ $quotation->folio }}
                    </h1>

                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                        Consulta el detalle completo de la cotización.
                    </p>
                </div>


                <div class="flex flex-wrap gap-3">

                    <a
                        href="{{ route('quotations.index') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800"
                    >
                        <svg
                            class="h-4 w-4"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path d="M19 12H5"/>
                            <path d="m12 19-7-7 7-7"/>
                        </svg>

                        Volver
                    </a>


                    @if($quotation->estado === 'borrador')

                        <a
                            href="{{ route('quotations.edit', $quotation) }}"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800 dark:bg-white dark:text-slate-900 dark:hover:bg-slate-100"
                        >
                            <svg
                                class="h-4 w-4"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path d="M12 20h9"/>
                                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                            </svg>

                            Editar
                        </a>

                    @endif

                </div>

            </div>


            {{-- ========================================================= --}}
            {{-- ESTADO                                                     --}}
            {{-- ========================================================= --}}

            @php

                $statusClasses = match($quotation->estado) {
                    'borrador' => 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200',
                    'enviada' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300',
                    'aprobada' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300',
                    'rechazada' => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-300',
                    'vencida' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300',
                    default => 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200',
                };

                $statusLabel = match($quotation->estado) {
                    'borrador' => 'Borrador',
                    'enviada' => 'Enviada',
                    'aprobada' => 'Aprobada',
                    'rechazada' => 'Rechazada',
                    'vencida' => 'Vencida',
                    default => ucfirst($quotation->estado),
                };

                $customer = $quotation->cliente;

                $customerName = trim(
                    ($customer->nombre ?? '') . ' ' .
                    ($customer->apellido_paterno ?? '') . ' ' .
                    ($customer->apellido_materno ?? '')
                );

            @endphp


            <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Estado de la cotización
                        </p>

                        <div class="mt-2">
                            <span class="inline-flex items-center rounded-full px-3 py-1.5 text-sm font-bold {{ $statusClasses }}">
                                {{ $statusLabel }}
                            </span>
                        </div>
                    </div>


                    <div class="text-left sm:text-right">

                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Total
                        </p>

                        <p class="mt-1 text-2xl font-bold text-slate-900 dark:text-white">
                            ${{ number_format((float) $quotation->total, 2) }}
                        </p>

                    </div>

                </div>

            </div>


            {{-- ========================================================= --}}
            {{-- INFORMACIÓN GENERAL                                        --}}
            {{-- ========================================================= --}}

            <div class="grid gap-6 lg:grid-cols-2">

                {{-- Sucursal y cotización --}}

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">

                    <div class="mb-5 flex items-center gap-3">

                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-50 text-cyan-600 dark:bg-cyan-900/20 dark:text-cyan-400">

                            <svg
                                class="h-5 w-5"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path d="M3 21h18"/>
                                <path d="M5 21V5l7-3 7 3v16"/>
                                <path d="M9 9h1"/>
                                <path d="M14 9h1"/>
                                <path d="M9 13h1"/>
                                <path d="M14 13h1"/>
                            </svg>

                        </div>

                        <div>
                            <h2 class="font-bold text-slate-900 dark:text-white">
                                Información general
                            </h2>

                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Datos de la cotización
                            </p>
                        </div>

                    </div>


                    <div class="grid gap-4 sm:grid-cols-2">

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Folio
                            </p>

                            <p class="mt-1 font-semibold text-slate-900 dark:text-white">
                                {{ $quotation->folio }}
                            </p>
                        </div>


                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Sucursal
                            </p>

                            <p class="mt-1 font-semibold text-slate-900 dark:text-white">
                                {{ $quotation->sucursal->nombre ?? $activeBranch->nombre ?? 'Sin sucursal' }}
                            </p>
                        </div>


                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Fecha de creación
                            </p>

                            <p class="mt-1 font-semibold text-slate-900 dark:text-white">
                                {{ optional($quotation->fecha_creacion)->format('d/m/Y') }}
                            </p>
                        </div>


                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Fecha de vencimiento
                            </p>

                            <p class="mt-1 font-semibold text-slate-900 dark:text-white">
                                {{ optional($quotation->fecha_vencimiento)->format('d/m/Y') }}
                            </p>
                        </div>


                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Tipo de precio
                            </p>

                            <p class="mt-1 font-semibold capitalize text-slate-900 dark:text-white">
                                {{ str_replace('_', ' ', $quotation->tipo_precio ?? 'publico') }}
                            </p>
                        </div>


                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Vendedor
                            </p>

                            <p class="mt-1 font-semibold text-slate-900 dark:text-white">
                                {{ $quotation->usuario->name ?? 'Sin vendedor' }}
                            </p>
                        </div>

                    </div>

                </div>


                {{-- Cliente --}}

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">

                    <div class="mb-5 flex items-center gap-3">

                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300">

                            <svg
                                class="h-5 w-5"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path d="M20 21a8 8 0 0 0-16 0"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>

                        </div>

                        <div>
                            <h2 class="font-bold text-slate-900 dark:text-white">
                                Cliente
                            </h2>

                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Información del cliente
                            </p>
                        </div>

                    </div>


                    <div class="space-y-4">

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Nombre
                            </p>

                            <p class="mt-1 font-semibold text-slate-900 dark:text-white">
                                {{ $customerName ?: 'Cliente sin nombre' }}
                            </p>
                        </div>


                        @if($customer?->telefono)

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Teléfono
                                </p>

                                <p class="mt-1 text-sm text-slate-700 dark:text-slate-300">
                                    {{ $customer->telefono }}
                                </p>
                            </div>

                        @endif


                        @if($customer?->whatsapp)

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    WhatsApp
                                </p>

                                <p class="mt-1 text-sm text-slate-700 dark:text-slate-300">
                                    {{ $customer->whatsapp }}
                                </p>
                            </div>

                        @endif


                        @if($customer?->correo)

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Correo electrónico
                                </p>

                                <p class="mt-1 break-all text-sm text-slate-700 dark:text-slate-300">
                                    {{ $customer->correo }}
                                </p>
                            </div>

                        @endif

                    </div>

                </div>

            </div>


            {{-- ========================================================= --}}
            {{-- CONCEPTOS                                                   --}}
            {{-- ========================================================= --}}

            <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">

                <div class="border-b border-slate-200 px-6 py-5 dark:border-slate-800">

                    <div class="flex items-center gap-3">

                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-50 text-cyan-600 dark:bg-cyan-900/20 dark:text-cyan-400">

                            <svg
                                class="h-5 w-5"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path d="M6 2h9l5 5v15H6z"/>
                                <path d="M14 2v6h6"/>
                                <path d="M9 13h6"/>
                                <path d="M9 17h6"/>
                            </svg>

                        </div>

                        <div>
                            <h2 class="font-bold text-slate-900 dark:text-white">
                                Productos y servicios
                            </h2>

                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Conceptos incluidos en la cotización
                            </p>
                        </div>

                    </div>

                </div>


                {{-- Vista móvil --}}

                <div class="divide-y divide-slate-200 dark:divide-slate-800 lg:hidden">

                    @forelse($quotation->items as $item)

                        <div class="p-5">

                            <div class="flex items-start justify-between gap-4">

                                <div class="min-w-0">

                                    <p class="font-semibold text-slate-900 dark:text-white">
                                        {{ $item->nombre }}
                                    </p>

                                    @if($item->descripcion)

                                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                            {{ $item->descripcion }}
                                        </p>

                                    @endif

                                    <p class="mt-2 text-xs font-medium uppercase tracking-wide text-slate-400">
                                        {{ ucfirst(str_replace('_', ' ', $item->tipo)) }}
                                    </p>

                                </div>


                                <p class="shrink-0 font-bold text-slate-900 dark:text-white">
                                    ${{ number_format((float) $item->total, 2) }}
                                </p>

                            </div>


                            <div class="mt-4 grid grid-cols-2 gap-3 text-sm">

                                <div>
                                    <span class="text-slate-400">
                                        Cantidad
                                    </span>

                                    <p class="font-semibold text-slate-700 dark:text-slate-200">
                                        {{ rtrim(rtrim(number_format((float) $item->cantidad, 2, '.', ''), '0'), '.') }}
                                    </p>
                                </div>


                                <div>
                                    <span class="text-slate-400">
                                        Precio
                                    </span>

                                    <p class="font-semibold text-slate-700 dark:text-slate-200">
                                        ${{ number_format((float) $item->precio_unitario, 2) }}
                                    </p>
                                </div>


                                <div>
                                    <span class="text-slate-400">
                                        Descuento
                                    </span>

                                    <p class="font-semibold text-slate-700 dark:text-slate-200">
                                        {{ number_format((float) $item->descuento, 2) }}%
                                    </p>
                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="p-8 text-center">

                            <p class="font-semibold text-slate-700 dark:text-slate-200">
                                No hay conceptos registrados.
                            </p>

                        </div>

                    @endforelse

                </div>


                {{-- Tabla desktop --}}

                <div class="hidden overflow-x-auto lg:block">

                    <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800">

                        <thead class="bg-slate-50 dark:bg-slate-950/60">

                            <tr>

                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Concepto
                                </th>

                                <th class="px-4 py-4 text-center text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Cantidad
                                </th>

                                <th class="px-4 py-4 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Precio
                                </th>

                                <th class="px-4 py-4 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Descuento
                                </th>

                                <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Total
                                </th>

                            </tr>

                        </thead>


                        <tbody class="divide-y divide-slate-200 dark:divide-slate-800">

                            @forelse($quotation->items as $item)

                                <tr class="transition hover:bg-slate-50 dark:hover:bg-slate-800/40">

                                    <td class="px-6 py-5">

                                        <div>

                                            <p class="font-semibold text-slate-900 dark:text-white">
                                                {{ $item->nombre }}
                                            </p>

                                            @if($item->descripcion)

                                                <p class="mt-1 max-w-xl text-sm text-slate-500 dark:text-slate-400">
                                                    {{ $item->descripcion }}
                                                </p>

                                            @endif

                                            <span class="mt-2 inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                                {{ ucfirst(str_replace('_', ' ', $item->tipo)) }}
                                            </span>

                                        </div>

                                    </td>


                                    <td class="px-4 py-5 text-center text-sm font-semibold text-slate-700 dark:text-slate-200">

                                        {{ rtrim(rtrim(number_format((float) $item->cantidad, 2, '.', ''), '0'), '.') }}

                                    </td>


                                    <td class="px-4 py-5 text-right text-sm font-semibold text-slate-700 dark:text-slate-200">

                                        ${{ number_format((float) $item->precio_unitario, 2) }}

                                    </td>


                                    <td class="px-4 py-5 text-right text-sm text-slate-600 dark:text-slate-300">

                                        {{ number_format((float) $item->descuento, 2) }}%

                                    </td>


                                    <td class="px-6 py-5 text-right font-bold text-slate-900 dark:text-white">

                                        ${{ number_format((float) $item->total, 2) }}

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="5" class="px-6 py-12 text-center">

                                        <p class="font-semibold text-slate-700 dark:text-slate-200">
                                            No hay conceptos registrados.
                                        </p>

                                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                            Esta cotización no contiene productos o servicios.
                                        </p>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>


            {{-- ========================================================= --}}
            {{-- TOTALES                                                     --}}
            {{-- ========================================================= --}}

            <div class="mt-6 flex justify-end">

                <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">

                    <div class="space-y-4">

                        <div class="flex items-center justify-between gap-4">

                            <span class="text-sm text-slate-500 dark:text-slate-400">
                                Subtotal
                            </span>

                            <span class="font-semibold text-slate-900 dark:text-white">
                                ${{ number_format((float) $quotation->subtotal, 2) }}
                            </span>

                        </div>


                        <div class="flex items-center justify-between gap-4">

                            <span class="text-sm text-slate-500 dark:text-slate-400">
                                Descuento
                            </span>

                            <span class="font-semibold text-red-600 dark:text-red-400">
                                - ${{ number_format((float) $quotation->descuento_total, 2) }}
                            </span>

                        </div>


                        <div class="border-t border-slate-200 pt-4 dark:border-slate-800">

                            <div class="flex items-center justify-between gap-4">

                                <span class="text-base font-bold text-slate-900 dark:text-white">
                                    Total
                                </span>

                                <span class="text-2xl font-bold text-cyan-600 dark:text-cyan-400">
                                    ${{ number_format((float) $quotation->total, 2) }}
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            {{-- ========================================================= --}}
            {{-- NOTAS                                                      --}}
            {{-- ========================================================= --}}

            @if($quotation->notas)

                <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">

                    <div class="flex items-start gap-4">

                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-900/20 dark:text-amber-400">

                            <svg
                                class="h-5 w-5"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path d="M21 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"/>
                            </svg>

                        </div>


                        <div class="min-w-0">

                            <h2 class="font-bold text-slate-900 dark:text-white">
                                Notas
                            </h2>

                            <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-600 dark:text-slate-300">
                                {{ $quotation->notas }}
                            </p>

                        </div>

                    </div>

                </div>

            @endif


            {{-- ========================================================= --}}
            {{-- ACCIONES                                                    --}}
            {{-- ========================================================= --}}

            @if($quotation->estado === 'borrador')

                <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">

                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                        <div>

                            <h2 class="font-bold text-slate-900 dark:text-white">
                                Acciones
                            </h2>

                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                Puedes continuar editando esta cotización.
                            </p>

                        </div>


                        <div class="flex flex-wrap gap-3">

                            <a
                                href="{{ route('quotations.edit', $quotation) }}"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800 dark:bg-white dark:text-slate-900 dark:hover:bg-slate-100"
                            >
                                <svg
                                    class="h-4 w-4"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <path d="M12 20h9"/>
                                    <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                                </svg>

                                Editar cotización
                            </a>


                            <form
                                method="POST"
                                action="{{ route('quotations.destroy', $quotation) }}"
                                onsubmit="return confirm('¿Seguro que deseas eliminar esta cotización?');"
                            >

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-red-200 bg-red-50 px-4 py-2.5 text-sm font-semibold text-red-700 transition hover:bg-red-100 dark:border-red-900/40 dark:bg-red-900/20 dark:text-red-300 dark:hover:bg-red-900/30"
                                >
                                    <svg
                                        class="h-4 w-4"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <path d="M3 6h18"/>
                                        <path d="M8 6V4h8v2"/>
                                        <path d="M19 6l-1 15H6L5 6"/>
                                        <path d="M10 11v6"/>
                                        <path d="M14 11v6"/>
                                    </svg>

                                    Eliminar
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            @endif


            {{-- ========================================================= --}}
            {{-- PIE                                                        --}}
            {{-- ========================================================= --}}

            <div class="mt-8 pb-4 text-center text-xs text-slate-400 dark:text-slate-500">

                Delta System · Cotización {{ $quotation->folio }}

            </div>

        </div>

    </div>
</x-app-layout>