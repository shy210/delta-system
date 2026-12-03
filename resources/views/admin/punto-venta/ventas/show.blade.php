<x-app-layout>

    <div class="py-6">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                <div>
                    <h1 class="text-2xl font-bold text-slate-900 dark:text-white">
                        Venta {{ $venta->folio }}
                    </h1>

                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Detalle de la venta registrada.
                    </p>
                </div>

                <div class="flex gap-2">

                    <a
                        href="{{ route('ventas.edit', $venta->id) }}"
                        class="rounded-xl bg-cyan-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-cyan-700"
                    >
                        Editar
                    </a>

                    <a
                        href="{{ route('ventas.index') }}"
                        class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300"
                    >
                        Volver
                    </a>

                </div>

            </div>

            <div class="space-y-6">

                {{-- Información general --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-700 dark:bg-slate-900">

                    <h2 class="mb-5 text-lg font-bold text-slate-900 dark:text-white">
                        Información general
                    </h2>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">

                        <div>
                            <p class="text-xs font-medium uppercase text-slate-400">
                                Folio
                            </p>
                            <p class="mt-1 font-semibold text-slate-900 dark:text-white">
                                {{ $venta->folio }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-medium uppercase text-slate-400">
                                Cliente
                            </p>
                            <p class="mt-1 font-semibold text-slate-900 dark:text-white">
                                @if($venta->cliente)
                                    {{ trim(
                                        $venta->cliente->nombre . ' ' .
                                        $venta->cliente->apellido_paterno . ' ' .
                                        $venta->cliente->apellido_materno
                                    ) }}
                                @else
                                    Público general
                                @endif
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-medium uppercase text-slate-400">
                                Vendedor
                            </p>
                            <p class="mt-1 font-semibold text-slate-900 dark:text-white">
                                {{ $venta->user?->name ?? '—' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-medium uppercase text-slate-400">
                                Caja
                            </p>
                            <p class="mt-1 font-semibold text-slate-900 dark:text-white">
                                {{ $venta->caja?->nombre ?? '—' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-medium uppercase text-slate-400">
                                Tipo de venta
                            </p>
                            <p class="mt-1 font-semibold text-slate-900 dark:text-white">
                                {{ ucfirst($venta->tipo_venta) }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-medium uppercase text-slate-400">
                                Estado
                            </p>
                            <p class="mt-1 font-semibold text-slate-900 dark:text-white">
                                {{ ucfirst($venta->estado) }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-medium uppercase text-slate-400">
                                Fecha
                            </p>
                            <p class="mt-1 font-semibold text-slate-900 dark:text-white">
                                {{ optional($venta->created_at)->format('d/m/Y H:i') }}
                            </p>
                        </div>

                    </div>

                </div>

                {{-- Detalles --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-900">

                    <div class="border-b border-slate-200 px-6 py-5 dark:border-slate-700">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">
                            Productos y conceptos
                        </h2>
                    </div>

                    <div class="overflow-x-auto">

                        <table class="min-w-full text-sm">

                            <thead class="bg-slate-50 dark:bg-slate-800/60">

                                <tr>
                                    <th class="px-6 py-4 text-left font-semibold">
                                        Concepto
                                    </th>
                                    <th class="px-6 py-4 text-center font-semibold">
                                        Cantidad
                                    </th>
                                    <th class="px-6 py-4 text-right font-semibold">
                                        Precio
                                    </th>
                                    <th class="px-6 py-4 text-right font-semibold">
                                        Descuento
                                    </th>
                                    <th class="px-6 py-4 text-right font-semibold">
                                        Total
                                    </th>
                                </tr>

                            </thead>

                            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">

                                @forelse($venta->details as $detalle)

                                    <tr>

                                        <td class="px-6 py-4">
                                            <div class="font-medium text-slate-900 dark:text-white">
                                                {{ $detalle->descripcion ?? $detalle->producto?->nombre ?? 'Concepto' }}
                                            </div>
                                        </td>

                                        <td class="px-6 py-4 text-center">
                                            {{ number_format((float) $detalle->cantidad, 2) }}
                                        </td>

                                        <td class="px-6 py-4 text-right">
                                            ${{ number_format((float) $detalle->precio_unitario, 2) }}
                                        </td>

                                        <td class="px-6 py-4 text-right">
                                            ${{ number_format((float) $detalle->descuento, 2) }}
                                        </td>

                                        <td class="px-6 py-4 text-right font-semibold">
                                            ${{ number_format((float) ($detalle->total ?? $detalle->subtotal), 2) }}
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td
                                            colspan="5"
                                            class="px-6 py-10 text-center text-slate-500"
                                        >
                                            No hay detalles registrados.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    {{-- Totales --}}
                    <div class="border-t border-slate-200 p-6 dark:border-slate-700">

                        <div class="ml-auto max-w-sm space-y-3">

                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500">
                                    Subtotal
                                </span>

                                <span class="font-medium">
                                    ${{ number_format((float) $venta->subtotal, 2) }}
                                </span>
                            </div>

                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500">
                                    Descuento
                                </span>

                                <span class="font-medium">
                                    ${{ number_format((float) $venta->descuento, 2) }}
                                </span>
                            </div>

                            <div class="flex justify-between border-t border-slate-200 pt-3 text-lg font-bold dark:border-slate-700">
                                <span>
                                    Total
                                </span>

                                <span>
                                    ${{ number_format((float) $venta->total, 2) }}
                                </span>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>