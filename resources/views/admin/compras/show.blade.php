<x-app-layout>

    <div class="py-6">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if(session('success'))

                <div class="mb-6 rounded-xl border border-emerald-200 dark:border-emerald-900/60 bg-emerald-50 dark:bg-emerald-950/30 px-4 py-3">

                    <p class="text-sm font-medium text-emerald-700 dark:text-emerald-300">
                        {{ session('success') }}
                    </p>

                </div>

            @endif

            {{-- Encabezado --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

                <div>

                    <div class="flex items-center gap-3">

                        <a
                            href="{{ route('purchases.index') }}"
                            class="inline-flex items-center justify-center w-10 h-10 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </a>

                        <div>

                            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">
                                Detalle de compra
                            </h1>

                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                                Compra #{{ $purchase->id }}
                            </p>

                        </div>

                    </div>

                </div>

                <div class="flex flex-wrap gap-2">

                    <a
                        href="{{ route('purchases.edit', $purchase) }}"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-semibold transition"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                        </svg>
                        Editar
                    </a>

                    <form
                        method="POST"
                        action="{{ route('purchases.destroy', $purchase) }}"
                        onsubmit="return confirm('¿Seguro que deseas eliminar esta compra? El inventario será ajustado.');"
                    >

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-red-200 dark:border-red-900/60 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/30 text-sm font-semibold transition"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-9 0h14"/>
                            </svg>
                            Eliminar
                        </button>

                    </form>

                </div>

            </div>

            {{-- Información --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

                <div class="lg:col-span-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-sm p-6">

                    <h2 class="text-lg font-bold text-slate-800 dark:text-white mb-5">
                        Información de la compra
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Sucursal
                            </p>

                            <p class="mt-1 text-sm font-semibold text-slate-700 dark:text-slate-200">
                                {{ $purchase->sucursal?->nombre ?? '—' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Proveedor
                            </p>

                            <p class="mt-1 text-sm font-semibold text-slate-700 dark:text-slate-200">
                                {{ $purchase->proveedor?->nombre ?? '—' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Folio
                            </p>

                            <p class="mt-1 text-sm text-slate-700 dark:text-slate-200">
                                {{ $purchase->folio ?: 'Sin folio' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Fecha de compra
                            </p>

                            <p class="mt-1 text-sm text-slate-700 dark:text-slate-200">
                                {{ $purchase->fecha_compra?->format('d/m/Y') ?? '—' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Registró
                            </p>

                            <p class="mt-1 text-sm text-slate-700 dark:text-slate-200">
                                {{ $purchase->usuario?->name ?? '—' }}
                            </p>
                        </div>

                    </div>

                    @if($purchase->nota)

                        <div class="mt-6 pt-5 border-t border-slate-200 dark:border-slate-700">

                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Nota
                            </p>

                            <p class="mt-2 text-sm text-slate-600 dark:text-slate-300 whitespace-pre-line">
                                {{ $purchase->nota }}
                            </p>

                        </div>

                    @endif

                </div>

                {{-- Totales --}}
                <div class="bg-slate-900 dark:bg-slate-950 rounded-2xl shadow-sm p-6 text-white">

                    <h2 class="text-lg font-bold mb-6">
                        Resumen
                    </h2>

                    <div class="space-y-4">

                        <div class="flex justify-between gap-4">

                            <span class="text-sm text-slate-300">
                                Artículos
                            </span>

                            <span class="font-semibold">
                                {{ number_format($purchase->detalles->sum('cantidad'), 2) }}
                            </span>

                        </div>

                        <div class="flex justify-between gap-4">

                            <span class="text-sm text-slate-300">
                                Subtotal
                            </span>

                            <span class="font-semibold">
                                ${{ number_format((float) $purchase->subtotal, 2) }}
                            </span>

                        </div>

                        <div class="flex justify-between gap-4">

                            <span class="text-sm text-slate-300">
                                Costo de envío
                            </span>

                            <span class="font-semibold">
                                ${{ number_format((float) $purchase->costo_envio, 2) }}
                            </span>

                        </div>

                        <div class="pt-4 border-t border-slate-700">

                            <div class="flex justify-between gap-4 items-end">

                                <span class="text-sm text-slate-300">
                                    Total
                                </span>

                                <span class="text-2xl font-bold">
                                    ${{ number_format((float) $purchase->total, 2) }}
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            {{-- Productos --}}
            <div class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-sm overflow-hidden">

                <div class="px-5 sm:px-6 py-5 border-b border-slate-200 dark:border-slate-700">

                    <h2 class="text-lg font-bold text-slate-800 dark:text-white">
                        Productos de la compra
                    </h2>

                </div>

                <div class="overflow-x-auto">

                    <table class="w-full min-w-[800px]">

                        <thead>

                            <tr class="bg-slate-50 dark:bg-slate-900/50">

                                <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">
                                    Producto
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">
                                    Código
                                </th>

                                <th class="px-5 py-3 text-right text-xs font-bold uppercase tracking-wide text-slate-500">
                                    Cantidad
                                </th>

                                <th class="px-5 py-3 text-right text-xs font-bold uppercase tracking-wide text-slate-500">
                                    Precio compra
                                </th>

                                <th class="px-5 py-3 text-right text-xs font-bold uppercase tracking-wide text-slate-500">
                                    Subtotal
                                </th>

                            </tr>

                        </thead>

                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700">

                            @foreach($purchase->detalles as $detalle)

                                <tr>

                                    <td class="px-5 py-4">

                                        <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">
                                            {{ $detalle->producto?->nombre ?? 'Producto eliminado' }}
                                        </p>

                                        @if($detalle->producto?->marca)

                                            <p class="text-xs text-slate-400 mt-1">
                                                {{ $detalle->producto->marca }}
                                            </p>

                                        @endif

                                    </td>

                                    <td class="px-5 py-4 text-sm text-slate-600 dark:text-slate-300">
                                        {{ $detalle->producto?->codigo ?? '—' }}
                                    </td>

                                    <td class="px-5 py-4 text-right text-sm font-semibold text-slate-700 dark:text-slate-200">
                                        {{ number_format((float) $detalle->cantidad, 2) }}
                                    </td>

                                    <td class="px-5 py-4 text-right text-sm text-slate-600 dark:text-slate-300">
                                        ${{ number_format((float) $detalle->precio_compra, 2) }}
                                    </td>

                                    <td class="px-5 py-4 text-right text-sm font-bold text-slate-700 dark:text-slate-200">
                                        ${{ number_format((float) $detalle->subtotal, 2) }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>