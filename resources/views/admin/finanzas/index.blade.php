
<x-app-layout>
    <div class="space-y-6">

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    Finanzas
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Resumen financiero de la sucursal activa.
                </p>
            </div>

            <form method="GET" action="{{ route('finance.index') }}"
                class="flex flex-wrap items-end gap-2">

                <div>
                    <label for="desde" class="block text-xs font-medium text-gray-600 dark:text-gray-300">
                        Desde
                    </label>
                    <input type="date" id="desde" name="desde" value="{{ $desde }}"
                        class="mt-1 rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                </div>

                <div>
                    <label for="hasta" class="block text-xs font-medium text-gray-600 dark:text-gray-300">
                        Hasta
                    </label>
                    <input type="date" id="hasta" name="hasta" value="{{ $hasta }}"
                        class="mt-1 rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                </div>

                <button type="submit"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                    Filtrar
                </button>
            </form>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <p class="text-sm text-gray-500 dark:text-gray-400">Total vendido</p>
                <p class="mt-2 text-2xl font-bold text-gray-900 dark:text-white">
                    ${{ number_format($totalVendido, 2) }}
                </p>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    {{ $numeroVentas }} ventas completadas
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <p class="text-sm text-gray-500 dark:text-gray-400">Total cobrado</p>
                <p class="mt-2 text-2xl font-bold text-emerald-600">
                    ${{ number_format($totalCobrado, 2) }}
                </p>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    Pagos registrados
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <p class="text-sm text-gray-500 dark:text-gray-400">Utilidad bruta estimada</p>
                <p class="mt-2 text-2xl font-bold text-indigo-600">
                    ${{ number_format($utilidadBruta, 2) }}
                </p>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    Ventas menos costos registrados
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <p class="text-sm text-gray-500 dark:text-gray-400">Retiros registrados</p>
                <p class="mt-2 text-2xl font-bold text-red-600">
                    ${{ number_format($retiros, 2) }}
                </p>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    Salidas manuales de caja
                </p>
            </div>

        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

            <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                    Resumen de ventas
                </h2>

                <div class="mt-5 space-y-4">
                    <div class="flex justify-between gap-4">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Ventas de contado</span>
                        <span class="font-semibold text-gray-900 dark:text-white">
                            ${{ number_format($ventasContado, 2) }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Ventas a crédito</span>
                        <span class="font-semibold text-gray-900 dark:text-white">
                            ${{ number_format($ventasCredito, 2) }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4 border-t border-gray-200 pt-4 dark:border-gray-700">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Costos registrados</span>
                        <span class="font-semibold text-gray-900 dark:text-white">
                            ${{ number_format($costos->total_costos, 2) }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Ingresos manuales</span>
                        <span class="font-semibold text-emerald-600">
                            ${{ number_format($ingresosManuales, 2) }}
                        </span>
                    </div>
                </div>

                @if($costos->detalles_sin_costo > 0)
                    <div class="mt-5 rounded-lg bg-amber-50 p-3 text-sm text-amber-800 dark:bg-amber-900/20 dark:text-amber-300">
                        Hay {{ $costos->detalles_sin_costo }} conceptos vendidos sin costo de compra registrado.
                        La utilidad mostrada es estimada y puede ser mayor a la real.
                    </div>
                @endif
            </section>

            <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                    Cobros por método de pago
                </h2>

                <div class="mt-5 space-y-4">
                    @foreach($metodosPago as $metodo => $nombre)
                        <div class="flex justify-between gap-4">
                            <span class="text-sm text-gray-500 dark:text-gray-400">
                                {{ $nombre }}
                            </span>
                            <span class="font-semibold text-gray-900 dark:text-white">
                                ${{ number_format((float) ($pagosPorMetodo[$metodo] ?? 0), 2) }}
                            </span>
                        </div>
                    @endforeach

                    <div class="flex justify-between gap-4 border-t border-gray-200 pt-4 dark:border-gray-700">
                        <span class="font-semibold text-gray-700 dark:text-gray-200">
                            Total cobrado
                        </span>
                        <span class="font-bold text-emerald-600">
                            ${{ number_format($totalCobrado, 2) }}
                        </span>
                    </div>
                </div>
            </section>

        </div>

        <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                        Estado de caja
                    </h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Sesión de caja de la sucursal activa.
                    </p>
                </div>

                @if($sesionActiva)
                    <span class="inline-flex w-fit rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300">
                        Caja abierta
                    </span>
                @else
                    <span class="inline-flex w-fit rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600 dark:bg-gray-700 dark:text-gray-300">
                        Sin caja abierta
                    </span>
                @endif
            </div>

            @if($sesionActiva)
                <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Caja</p>
                        <p class="mt-1 font-semibold text-gray-900 dark:text-white">
                            {{ $sesionActiva->caja?->nombre ?? 'Caja' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Responsable</p>
                        <p class="mt-1 font-semibold text-gray-900 dark:text-white">
                            {{ $sesionActiva->user?->name ?? 'No disponible' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Fondo inicial</p>
                        <p class="mt-1 font-semibold text-gray-900 dark:text-white">
                            ${{ number_format($sesionActiva->monto_inicial, 2) }}
                        </p>
                    </div>
                </div>
            @else
                <p class="mt-5 text-sm text-gray-500 dark:text-gray-400">
                    Actualmente no hay una sesión de caja abierta en esta sucursal.
                </p>
            @endif
        </section>

        <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="border-b border-gray-200 p-5 dark:border-gray-700">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                    Ventas recientes
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-900/40">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Folio</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Cliente</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Vendedor</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Tipo</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold uppercase text-gray-500">Total</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Fecha</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($ventasRecientes as $venta)
                            <tr>
                                <td class="whitespace-nowrap px-5 py-4 text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $venta->folio }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600 dark:text-gray-300">
                                    {{ $venta->customer?->nombre ?? $venta->customer?->name ?? 'Público general' }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600 dark:text-gray-300">
                                    {{ $venta->user?->name ?? 'No disponible' }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600 dark:text-gray-300">
                                    {{ ucfirst($venta->tipo_venta) }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-right text-sm font-semibold text-gray-900 dark:text-white">
                                    ${{ number_format($venta->total, 2) }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600 dark:text-gray-300">
                                    {{ $venta->created_at?->format('d/m/Y H:i') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                    No hay ventas para el periodo seleccionado.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

    </div>
</x-app-layout>
