<x-app-layout>

    <div class="py-6">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Encabezado --}}
            <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                <div>
                    <h1 class="text-2xl font-bold text-slate-900 dark:text-white">
                        Lista de ventas
                    </h1>

                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Consulta y administra las ventas registradas en la sucursal activa.
                    </p>
                </div>

                <a
                    href="{{ route('punto-venta.realizar') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-cyan-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-cyan-700"
                >
                    <svg
                        class="h-5 w-5"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path d="M12 5v14"/>
                        <path d="M5 12h14"/>
                    </svg>

                    Nueva venta
                </a>

            </div>

            {{-- Mensajes --}}
            @if(session('success'))
                <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 dark:border-emerald-900 dark:bg-emerald-950/30 dark:text-emerald-300">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Filtros --}}
            <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-700 dark:bg-slate-900">

                <form
                    method="GET"
                    action="{{ route('ventas.index') }}"
                    class="grid grid-cols-1 gap-3 lg:grid-cols-[1fr_220px_auto]"
                >

                    {{-- Buscar --}}
                    <div class="relative">
                        <label
                            for="buscar"
                            class="sr-only"
                        >
                            Buscar
                        </label>

                        <svg
                            class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.3-4.3"/>
                        </svg>

                        <input
                            id="buscar"
                            name="buscar"
                            value="{{ request('buscar') }}"
                            type="text"
                            placeholder="Buscar por folio, cliente o vendedor..."
                            class="w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-10 pr-4 text-sm text-slate-900 outline-none transition focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 dark:border-slate-600 dark:bg-slate-800 dark:text-white"
                        >
                    </div>

                    {{-- Tiempo --}}
                    <select
                        name="tiempo"
                        class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 outline-none focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 dark:border-slate-600 dark:bg-slate-800 dark:text-white"
                    >
                        <option value="">Todo el tiempo</option>
                        <option value="hoy" @selected(request('tiempo') === 'hoy')>
                            Hoy
                        </option>
                        <option value="ayer" @selected(request('tiempo') === 'ayer')>
                            Ayer
                        </option>
                        <option value="7_dias" @selected(request('tiempo') === '7_dias')>
                            Últimos 7 días
                        </option>
                        <option value="30_dias" @selected(request('tiempo') === '30_dias')>
                            Últimos 30 días
                        </option>
                        <option value="este_mes" @selected(request('tiempo') === 'este_mes')>
                            Este mes
                        </option>
                    </select>

                    <button
                        type="submit"
                        class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700 dark:bg-white dark:text-slate-900 dark:hover:bg-slate-200"
                    >
                        Buscar
                    </button>

                </form>

            </div>

            {{-- Exportaciones --}}
            <div class="mb-4 flex flex-wrap gap-2">

                <a
                    href="{{ route('ventas.excel', request()->query()) }}"
                    class="inline-flex items-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-100 dark:border-emerald-900 dark:bg-emerald-950/30 dark:text-emerald-300"
                >
                    Excel
                </a>

                <a
                    href="{{ route('ventas.pdf', request()->query()) }}"
                    class="inline-flex items-center gap-2 rounded-xl border border-rose-200 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-700 transition hover:bg-rose-100 dark:border-rose-900 dark:bg-rose-950/30 dark:text-rose-300"
                >
                    PDF
                </a>

                <a
                    href="{{ route('ventas.imprimir', request()->query()) }}"
                    target="_blank"
                    class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800"
                >
                    Imprimir
                </a>

            </div>

            {{-- Tabla --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-900">

                <div class="overflow-x-auto">

                    <table class="min-w-full text-left text-sm">

                        <thead class="border-b border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-800/60">

                            <tr>

                                <th class="px-5 py-4 font-semibold text-slate-700 dark:text-slate-200">
                                    Movimiento
                                </th>

                                <th class="px-5 py-4 font-semibold text-slate-700 dark:text-slate-200">
                                    Cliente
                                </th>

                                <th class="px-5 py-4 font-semibold text-slate-700 dark:text-slate-200">
                                    Subtotal
                                </th>

                                <th class="px-5 py-4 font-semibold text-slate-700 dark:text-slate-200">
                                    Descuento
                                </th>

                                <th class="px-5 py-4 font-semibold text-slate-700 dark:text-slate-200">
                                    Total
                                </th>

                                <th class="px-5 py-4 font-semibold text-slate-700 dark:text-slate-200">
                                    Vendedor
                                </th>

                                <th class="px-5 py-4 text-right font-semibold text-slate-700 dark:text-slate-200">
                                    Acciones
                                </th>

                            </tr>

                        </thead>

                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">

                            @forelse($ventas as $venta)

                                <tr class="transition hover:bg-slate-50 dark:hover:bg-slate-800/40">

                                    {{-- Movimiento --}}
                                    <td class="whitespace-nowrap px-5 py-4">

                                        <div class="font-semibold text-slate-900 dark:text-white">
                                            {{ $venta->folio }}
                                        </div>

                                        <div class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                            {{ optional($venta->created_at)->format('d/m/Y H:i') }}
                                        </div>

                                    </td>

                                    {{-- Cliente --}}
                                    <td class="px-5 py-4">

                                        @if($venta->cliente)

                                            <div class="font-medium text-slate-900 dark:text-white">
                                                {{ trim(
                                                    $venta->cliente->nombre . ' ' .
                                                    $venta->cliente->apellido_paterno . ' ' .
                                                    $venta->cliente->apellido_materno
                                                ) }}
                                            </div>

                                            @if($venta->cliente->telefono)
                                                <div class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                                    {{ $venta->cliente->telefono }}
                                                </div>
                                            @endif

                                        @else

                                            <span class="text-slate-400">
                                                Público general
                                            </span>

                                        @endif

                                    </td>

                                    {{-- Subtotal --}}
                                    <td class="whitespace-nowrap px-5 py-4 font-medium text-slate-700 dark:text-slate-300">
                                        ${{ number_format((float) $venta->subtotal, 2) }}
                                    </td>

                                    {{-- Descuento --}}
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600 dark:text-slate-400">
                                        ${{ number_format((float) $venta->descuento, 2) }}
                                    </td>

                                    {{-- Total --}}
                                    <td class="whitespace-nowrap px-5 py-4">

                                        <span class="font-bold text-slate-900 dark:text-white">
                                            ${{ number_format((float) $venta->total, 2) }}
                                        </span>

                                    </td>

                                    {{-- Vendedor --}}
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-700 dark:text-slate-300">
                                        {{ $venta->user?->name ?? '—' }}
                                    </td>

                                    {{-- Acciones --}}
                                    <td class="px-5 py-4">

                                        <div class="flex justify-end gap-2">

                                            <a
                                                href="{{ route('ventas.show', $venta->id) }}"
                                                title="Ver"
                                                class="rounded-lg border border-slate-200 p-2 text-slate-600 transition hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800"
                                            >
                                                <svg
                                                    class="h-5 w-5"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="2"
                                                >
                                                    <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/>
                                                    <circle cx="12" cy="12" r="2.5"/>
                                                </svg>
                                            </a>

                                            <a
                                                href="{{ route('ventas.edit', $venta->id) }}"
                                                title="Editar"
                                                class="rounded-lg border border-slate-200 p-2 text-slate-600 transition hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800"
                                            >
                                                <svg
                                                    class="h-5 w-5"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="2"
                                                >
                                                    <path d="M12 20h9"/>
                                                    <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                                                </svg>
                                            </a>

                                            <form
                                                method="POST"
                                                action="{{ route('ventas.destroy', $venta->id) }}"
                                                onsubmit="return confirm('¿Seguro que deseas eliminar esta venta?');"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    title="Eliminar"
                                                    class="rounded-lg border border-rose-200 p-2 text-rose-600 transition hover:bg-rose-50 dark:border-rose-900 dark:text-rose-400 dark:hover:bg-rose-950/30"
                                                >
                                                    <svg
                                                        class="h-5 w-5"
                                                        viewBox="0 0 24 24"
                                                        fill="none"
                                                        stroke="currentColor"
                                                        stroke-width="2"
                                                    >
                                                        <path d="M3 6h18"/>
                                                        <path d="M8 6V4h8v2"/>
                                                        <path d="M19 6l-1 14H6L5 6"/>
                                                        <path d="M10 11v5"/>
                                                        <path d="M14 11v5"/>
                                                    </svg>
                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td
                                        colspan="7"
                                        class="px-5 py-16 text-center"
                                    >

                                        <div class="mx-auto max-w-md">

                                            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-slate-800 dark:text-slate-500">

                                                <svg
                                                    class="h-7 w-7"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="1.7"
                                                >
                                                    <path d="M6 3h12a2 2 0 0 1 2 2v16H4V5a2 2 0 0 1 2-2Z"/>
                                                    <path d="M8 7h8"/>
                                                    <path d="M8 11h8"/>
                                                    <path d="M8 15h5"/>
                                                </svg>

                                            </div>

                                            <p class="font-semibold text-slate-700 dark:text-slate-200">
                                                Ningún dato disponible en esta tabla
                                            </p>

                                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                                Las ventas realizadas aparecerán aquí.
                                            </p>

                                        </div>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                @if($ventas->hasPages())

                    <div class="border-t border-slate-200 px-5 py-4 dark:border-slate-700">
                        {{ $ventas->links() }}
                    </div>

                @endif

            </div>

        </div>
    </div>

</x-app-layout>