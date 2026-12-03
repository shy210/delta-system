<x-app-layout>

<div class="py-6">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Encabezado --}}
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">

            <div>
                <h1 class="text-2xl font-bold text-slate-800 dark:text-white">
                    Lista de compras
                </h1>

                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Consulta y administra las compras registradas en la sucursal activa.
                </p>
            </div>

            <a
                href="{{ route('purchases.create') }}"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-semibold transition shadow-sm"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 4v16m8-8H4"
                    />
                </svg>

                Nueva compra
            </a>

        </div>


        {{-- Mensaje --}}
        @if (session('success'))

            <div class="mb-6 rounded-xl border border-emerald-200 dark:border-emerald-900/60 bg-emerald-50 dark:bg-emerald-950/30 px-4 py-3">

                <div class="flex items-center gap-3">

                    <svg
                        class="w-5 h-5 text-emerald-600 dark:text-emerald-400"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M5 13l4 4L19 7"
                        />
                    </svg>

                    <p class="text-sm font-medium text-emerald-700 dark:text-emerald-300">
                        {{ session('success') }}
                    </p>

                </div>

            </div>

        @endif


        {{-- Filtros --}}
        <div class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-sm mb-6">

            <form
                method="GET"
                action="{{ route('purchases.index') }}"
                class="p-5 sm:p-6"
            >

                <div class="grid grid-cols-1 md:grid-cols-[220px_1fr_auto] gap-4 items-end">

                    {{-- Tiempo --}}
                    <div>

                        <label
                            for="tiempo"
                            class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2"
                        >
                            Tiempo
                        </label>

                        <select
                            id="tiempo"
                            name="tiempo"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white px-4 py-2.5 text-sm focus:border-cyan-500 focus:ring-cyan-500"
                        >

                            <option value="">
                                Todo el tiempo
                            </option>

                            <option value="hoy" @selected(request('tiempo') === 'hoy')>
                                Hoy
                            </option>

                            <option value="semana" @selected(request('tiempo') === 'semana')>
                                Esta semana
                            </option>

                            <option value="mes" @selected(request('tiempo') === 'mes')>
                                Este mes
                            </option>

                            <option value="anio" @selected(request('tiempo') === 'anio')>
                                Este año
                            </option>

                        </select>

                    </div>


                    {{-- Buscar --}}
                    <div>

                        <label
                            for="search"
                            class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2"
                        >
                            Buscar
                        </label>

                        <div class="relative">

                            <svg
                                class="absolute left-3 top-3 w-5 h-5 text-slate-400"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="m21 21-4.35-4.35m2.35-5.65a8 8 0 1 1-16 0 8 8 0 0 1 16 0z"
                                />
                            </svg>

                            <input
                                type="text"
                                id="search"
                                name="search"
                                value="{{ $search ?? request('search') }}"
                                placeholder="Buscar por folio o proveedor..."
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white pl-10 pr-4 py-2.5 text-sm focus:border-cyan-500 focus:ring-cyan-500"
                            >

                        </div>

                    </div>


                    {{-- Botón --}}
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-900 dark:bg-slate-600 dark:hover:bg-slate-500 text-white text-sm font-semibold transition"
                    >

                        <svg
                            class="w-5 h-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="m21 21-4.35-4.35m2.35-5.65a8 8 0 1 1-16 0 8 8 0 0 1 16 0z"
                            />
                        </svg>

                        Buscar

                    </button>

                </div>

            </form>

        </div>


        {{-- Tabla --}}
        <div class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-sm overflow-hidden">

            {{-- Barra superior --}}
            <div class="px-5 sm:px-6 py-4 border-b border-slate-200 dark:border-slate-700">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                    <div>

                        <h2 class="font-bold text-slate-800 dark:text-white">
                            Compras registradas
                        </h2>

                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                            {{ $compras->count() }}
                            {{ $compras->count() === 1 ? 'compra encontrada' : 'compras encontradas' }}
                        </p>

                    </div>


                    {{-- Exportaciones --}}
                    <div class="flex flex-wrap gap-2">

                        <a
                            href="{{ route('purchases.export.excel', request()->query()) }}"
                            class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-950/30 text-xs font-semibold transition"
                        >
                            Excel
                        </a>

                        <a
                            href="{{ route('purchases.export.pdf', request()->query()) }}"
                            class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/30 text-xs font-semibold transition"
                        >
                            PDF
                        </a>

                        <a
                            href="{{ route('purchases.print', request()->query()) }}"
                            target="_blank"
                            class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 text-xs font-semibold transition"
                        >
                            Imprimir
                        </a>

                    </div>

                </div>

            </div>


            {{-- Tabla --}}
            <div class="overflow-x-auto">

                <table class="w-full min-w-[1050px]">

                    <thead>

                        <tr class="bg-slate-50 dark:bg-slate-900/50">

                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                ID
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                Folio
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                Sucursal
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                Proveedor
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                Fecha compra
                            </th>

                            <th class="px-5 py-3 text-right text-xs font-bold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                Subtotal
                            </th>

                            <th class="px-5 py-3 text-right text-xs font-bold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                Costo envío
                            </th>

                            <th class="px-5 py-3 text-center text-xs font-bold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                Acción
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700">

                        @forelse ($compras as $compra)

                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition">

                                {{-- ID --}}
                                <td class="px-5 py-4">

                                    <span class="text-sm font-semibold text-slate-700 dark:text-slate-200">
                                        #{{ $compra->id }}
                                    </span>

                                </td>


                                {{-- Folio --}}
                                <td class="px-5 py-4">

                                    @if ($compra->folio)

                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-700 text-xs font-semibold text-slate-700 dark:text-slate-300">
                                            {{ $compra->folio }}
                                        </span>

                                    @else

                                        <span class="text-sm text-slate-400 dark:text-slate-500">
                                            Sin folio
                                        </span>

                                    @endif

                                </td>


                                {{-- Sucursal --}}
                                <td class="px-5 py-4">

                                    <span class="text-sm font-medium text-slate-700 dark:text-slate-200">
                                        {{ $compra->sucursal?->nombre ?? '—' }}
                                    </span>

                                </td>


                                {{-- Proveedor --}}
                                <td class="px-5 py-4">

                                    <span class="text-sm font-medium text-slate-700 dark:text-slate-200">
                                        {{ $compra->proveedor?->nombre ?? '—' }}
                                    </span>

                                </td>


                                {{-- Fecha --}}
                                <td class="px-5 py-4">

                                    <span class="text-sm text-slate-600 dark:text-slate-300">
                                        {{ $compra->fecha_compra?->format('d/m/Y') ?? '—' }}
                                    </span>

                                </td>


                                {{-- Subtotal --}}
                                <td class="px-5 py-4 text-right">

                                    <span class="text-sm font-semibold text-slate-700 dark:text-slate-200">
                                        ${{ number_format((float) $compra->subtotal, 2) }}
                                    </span>

                                </td>


                                {{-- Envío --}}
                                <td class="px-5 py-4 text-right">

                                    <span class="text-sm font-semibold text-slate-700 dark:text-slate-200">
                                        ${{ number_format((float) $compra->costo_envio, 2) }}
                                    </span>

                                </td>


                                {{-- Acción --}}
                                <td class="px-5 py-4">

                                    <div class="flex items-center justify-center gap-2">

                                        {{-- Ver --}}
                                        <a
                                            href="{{ route('purchases.show', $compra) }}"
                                            title="Ver compra"
                                            class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-cyan-50 dark:bg-cyan-950/30 text-cyan-700 dark:text-cyan-400 hover:bg-cyan-100 dark:hover:bg-cyan-950/50 transition"
                                        >

                                            <svg
                                                class="w-4 h-4"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                                                />

                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M2.46 12C3.73 7.94 7.52 5 12 5s8.27 2.94 9.54 7c-1.27 4.06-5.06 7-9.54 7s-8.27-2.94-9.54-7z"
                                                />
                                            </svg>

                                        </a>


                                        {{-- Editar --}}
                                        <a
                                            href="{{ route('purchases.edit', $compra) }}"
                                            title="Editar compra"
                                            class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-amber-50 dark:bg-amber-950/30 text-amber-700 dark:text-amber-400 hover:bg-amber-100 dark:hover:bg-amber-950/50 transition"
                                        >

                                            <svg
                                                class="w-4 h-4"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M16.862 3.487a2.25 2.25 0 013.182 3.182L7.5 19.213 3 21l1.787-4.5L16.862 3.487z"
                                                />

                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M15 5l4 4"
                                                />
                                            </svg>

                                        </a>


                                        {{-- Eliminar --}}
                                        <form
                                            method="POST"
                                            action="{{ route('purchases.destroy', $compra) }}"
                                            onsubmit="return confirm('¿Estás seguro de eliminar esta compra? El inventario también será ajustado.');"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                title="Eliminar compra"
                                                class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-red-50 dark:bg-red-950/30 text-red-700 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-950/50 transition"
                                            >

                                                <svg
                                                    class="w-4 h-4"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    viewBox="0 0 24 24"
                                                >
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M6 7h12M9 7V4h6v3m2 0v13H7V7m3 4v6m4-6v6"
                                                    />
                                                </svg>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="8" class="px-5 py-16 text-center">

                                    <div class="flex flex-col items-center justify-center">

                                        <div class="w-14 h-14 rounded-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center mb-4">

                                            <svg
                                                class="w-7 h-7 text-slate-400"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 2h12m-7 4a1 1 0 100 2 1 1 0 000-2zm6 0a1 1 0 100 2 1 1 0 000-2z"
                                                />
                                            </svg>

                                        </div>

                                        <p class="text-sm font-semibold text-slate-600 dark:text-slate-300">
                                            Ninguna compra registrada
                                        </p>

                                        <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">
                                            Las compras que registres aparecerán aquí.
                                        </p>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- Footer --}}
            <div class="px-5 sm:px-6 py-4 border-t border-slate-200 dark:border-slate-700">

                <p class="text-sm text-slate-500 dark:text-slate-400">

                    Mostrando

                    <span class="font-semibold text-slate-700 dark:text-slate-200">
                        {{ $compras->count() }}
                    </span>

                    {{ $compras->count() === 1 ? 'registro' : 'registros' }}

                </p>

            </div>

        </div>

    </div>

</div>

</x-app-layout>
