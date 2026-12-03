<x-app-layout>
    <div
        x-data="purchaseForm()"
        x-init="init()"
        class="py-6"
    >
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Encabezado --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-slate-800 dark:text-white">
                        Nueva compra
                    </h1>

                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Registra una compra y actualiza automáticamente el inventario.
                    </p>
                </div>

                <a
                    href="{{ route('purchases.index') }}"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-sm font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 transition"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Volver
                </a>
            </div>

            {{-- Errores --}}
            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 dark:border-red-900/60 bg-red-50 dark:bg-red-950/30 p-4">
                    <div class="flex gap-3">
                        <svg class="w-5 h-5 text-red-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 8v4m0 4h.01M10.29 3.86l-7.82 13.5A2 2 0 004.2 20.5h15.6a2 2 0 001.73-3.14l-7.82-13.5a2 2 0 00-3.42 0z"/>
                        </svg>

                        <div>
                            <p class="font-semibold text-red-700 dark:text-red-400">
                                Revisa los datos ingresados.
                            </p>

                            <ul class="mt-2 text-sm text-red-600 dark:text-red-300 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('purchases.store') }}"
                @submit="prepareSubmit($event)"
            >
                @csrf

                {{-- Datos generales --}}
                <div class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-sm overflow-hidden">
                    <div class="px-5 sm:px-6 py-5 border-b border-slate-200 dark:border-slate-700">
                        <h2 class="text-lg font-bold text-slate-800 dark:text-white">
                            Datos de la compra
                        </h2>

                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                            Información general de la compra.
                        </p>
                    </div>

                    <div class="p-5 sm:p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">

                        {{-- Sucursal --}}
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">
                                Sucursal
                            </label>

                            <div class="relative">
                                <input
                                    type="text"
                                    value="{{ $sucursal->nombre ?? 'Sin sucursal' }}"
                                    readonly
                                    class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-slate-100 dark:bg-slate-700/60 text-slate-600 dark:text-slate-300 px-4 py-2.5 text-sm"
                                >

                                <svg class="absolute right-3 top-3 w-5 h-5 text-slate-400"
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M12 11a4 4 0 100-8 4 4 0 000 8zm6 10a6 6 0 00-12 0"/>
                                </svg>
                            </div>
                        </div>

                        {{-- Proveedor --}}
                        <div class="lg:col-span-2">
                            <div class="flex items-center justify-between mb-2">
                                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200">
                                    Proveedor <span class="text-red-500">*</span>
                                </label>

                                <a
                                    href="{{ route('suppliers.create') }}"
                                    class="inline-flex items-center gap-1 text-sm font-semibold text-cyan-600 dark:text-cyan-400 hover:text-cyan-700 dark:hover:text-cyan-300"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Añadir nuevo proveedor
                                </a>
                            </div>

                            <select
                                name="supplier_id"
                                required
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white px-4 py-2.5 text-sm focus:border-cyan-500 focus:ring-cyan-500"
                            >
                                <option value="">Seleccionar proveedor</option>

                                @foreach ($proveedores as $proveedor)
                                    <option
                                        value="{{ $proveedor->id }}"
                                        @selected(old('supplier_id') == $proveedor->id)
                                    >
                                        {{ $proveedor->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Folio --}}
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">
                                Folio
                            </label>

                            <input
                                type="text"
                                name="folio"
                                value="{{ old('folio') }}"
                                placeholder="Ej. FAC-00125"
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white px-4 py-2.5 text-sm focus:border-cyan-500 focus:ring-cyan-500"
                            >
                        </div>

                        {{-- Fecha --}}
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">
                                Fecha de compra <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="date"
                                name="fecha_compra"
                                required
                                value="{{ old('fecha_compra', now()->format('Y-m-d')) }}"
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white px-4 py-2.5 text-sm focus:border-cyan-500 focus:ring-cyan-500"
                            >
                        </div>

                        {{-- Costo envío --}}
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">
                                Costo de envío <span class="text-red-500">*</span>
                            </label>

                            <div class="relative">
                                <span class="absolute left-4 top-2.5 text-sm text-slate-400">
                                    $
                                </span>

                                <input
                                    type="number"
                                    name="costo_envio"
                                    min="0"
                                    step="0.01"
                                    required
                                    x-model.number="shipping"
                                    placeholder="0.00"
                                    class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white pl-8 pr-4 py-2.5 text-sm focus:border-cyan-500 focus:ring-cyan-500"
                                >
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Productos --}}
                <div class="mt-6 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-sm overflow-hidden">

                    {{-- Encabezado productos --}}
                    <div class="px-5 sm:px-6 py-5 border-b border-slate-200 dark:border-slate-700">
                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                            <div>
                                <h2 class="text-lg font-bold text-slate-800 dark:text-white">
                                    Productos
                                </h2>

                                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                                    Agrega productos existentes de esta sucursal a la compra.
                                </p>
                            </div>

                            <button
                                type="button"
                                @click="openProductSelector()"
                                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-semibold transition shadow-sm"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M12 4v16m8-8H4"/>
                                </svg>

                                Agregar producto
                            </button>

                        </div>
                    </div>

                    {{-- Barra de búsqueda --}}
                    <div class="p-5 sm:p-6 border-b border-slate-200 dark:border-slate-700">
                        <div class="max-w-xl">
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">
                                Buscar producto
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
                                    x-model="search"
                                    @input.debounce.400ms="searchProducts()"
                                    placeholder="Buscar por nombre, código o marca..."
                                    class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white pl-10 pr-4 py-2.5 text-sm focus:border-cyan-500 focus:ring-cyan-500"
                                >

                                <div
                                    x-show="searchResults.length > 0"
                                    x-cloak
                                    class="absolute z-30 left-0 right-0 mt-2 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-800 shadow-xl overflow-hidden"
                                >
                                    <template x-for="product in searchResults" :key="product.id">
                                        <button
                                            type="button"
                                            @click="addProduct(product); search = ''; searchResults = []"
                                            class="w-full text-left px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-700 border-b border-slate-100 dark:border-slate-700 last:border-b-0"
                                        >
                                            <div class="flex items-center justify-between gap-4">
                                                <div class="min-w-0">
                                                    <p
                                                        class="font-semibold text-sm text-slate-800 dark:text-white truncate"
                                                        x-text="product.nombre"
                                                    ></p>

                                                    <p
                                                        class="text-xs text-slate-500 dark:text-slate-400 mt-1"
                                                        x-text="(product.codigo || 'Sin código') + ' · ' + (product.categoria || 'Sin categoría')"
                                                    ></p>
                                                </div>

                                                <span class="text-sm font-semibold text-cyan-600 dark:text-cyan-400 whitespace-nowrap">
                                                    Agregar
                                                </span>
                                            </div>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Tabla --}}
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[900px]">
                            <thead>
                                <tr class="bg-slate-50 dark:bg-slate-900/50">
                                    <th class="text-left px-5 py-3 text-xs font-bold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                        Nombre
                                    </th>

                                    <th class="text-left px-5 py-3 text-xs font-bold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                        SKU / Código barras
                                    </th>

                                    <th class="text-left px-5 py-3 text-xs font-bold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                        Tipo
                                    </th>

                                    <th class="text-left px-5 py-3 text-xs font-bold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                        Categoría
                                    </th>

                                    <th class="text-center px-5 py-3 text-xs font-bold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                        Cantidad
                                    </th>

                                    <th class="text-right px-5 py-3 text-xs font-bold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                        Precio compra
                                    </th>

                                    <th class="text-center px-5 py-3 text-xs font-bold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                        Acción
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100 dark:divide-slate-700">

                                {{-- Vacío --}}
                                <template x-if="items.length === 0">
                                    <tr>
                                        <td colspan="7" class="px-5 py-12 text-center">
                                            <div class="flex flex-col items-center justify-center">
                                                <div class="w-12 h-12 rounded-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center mb-3">
                                                    <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                              d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 2h12m-7 4a1 1 0 100 2 1 1 0 000-2zm6 0a1 1 0 100 2 1 1 0 000-2z"/>
                                                    </svg>
                                                </div>

                                                <p class="text-sm font-medium text-slate-600 dark:text-slate-300">
                                                    Ningún dato disponible en esta tabla
                                                </p>

                                                <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">
                                                    Presiona "Agregar producto" para seleccionar productos.
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                </template>

                                {{-- Productos --}}
                                <template x-for="(item, index) in items" :key="item.id">
                                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition">

                                        <td class="px-5 py-4">
                                            <p
                                                class="font-semibold text-sm text-slate-800 dark:text-white"
                                                x-text="item.nombre"
                                            ></p>
                                        </td>

                                        <td class="px-5 py-4">
                                            <span
                                                class="text-sm text-slate-600 dark:text-slate-300"
                                                x-text="item.codigo || 'Sin código'"
                                            ></span>
                                        </td>

                                        <td class="px-5 py-4">
                                            <span
                                                class="text-sm text-slate-600 dark:text-slate-300"
                                                x-text="item.tipo || '—'"
                                            ></span>
                                        </td>

                                        <td class="px-5 py-4">
                                            <span
                                                class="text-sm text-slate-600 dark:text-slate-300"
                                                x-text="item.categoria || 'Sin categoría'"
                                            ></span>
                                        </td>

                                        <td class="px-5 py-4">
                                            <input
                                                type="number"
                                                min="0.01"
                                                step="0.01"
                                                x-model.number="item.cantidad"
                                                class="w-28 mx-auto block rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white px-3 py-2 text-sm text-center focus:border-cyan-500 focus:ring-cyan-500"
                                            >
                                        </td>

                                        <td class="px-5 py-4">
                                            <div class="relative w-32 ml-auto">
                                                <span class="absolute left-3 top-2.5 text-sm text-slate-400">
                                                    $
                                                </span>

                                                <input
                                                    type="number"
                                                    min="0"
                                                    step="0.01"
                                                    x-model.number="item.precio_compra"
                                                    class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white pl-7 pr-3 py-2 text-sm text-right focus:border-cyan-500 focus:ring-cyan-500"
                                                >
                                            </div>
                                        </td>

                                        <td class="px-5 py-4 text-center">
                                            <button
                                                type="button"
                                                @click="removeProduct(index)"
                                                class="inline-flex items-center justify-center w-9 h-9 rounded-lg text-red-500 hover:bg-red-50 dark:hover:bg-red-950/30 transition"
                                                title="Eliminar producto"
                                            >
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M6 7h12M9 7V4h6v3m-8 0l1 13h8l1-13M10 11v5m4-5v5"/>
                                                </svg>
                                            </button>
                                        </td>

                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    {{-- Footer tabla --}}
                    <div class="px-5 sm:px-6 py-4 border-t border-slate-200 dark:border-slate-700 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <p class="text-sm text-slate-500 dark:text-slate-400">
                            Mostrando registros del
                            <span x-text="items.length ? 1 : 0"></span>
                            al
                            <span x-text="items.length"></span>
                            de un total de
                            <span x-text="items.length"></span>
                        </p>

                        <p class="text-sm font-semibold text-slate-600 dark:text-slate-300">
                            Total de artículos:
                            <span class="text-slate-900 dark:text-white" x-text="totalItems"></span>
                        </p>
                    </div>
                </div>

                {{-- Totales y nota --}}
                <div class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-6">

                    {{-- Nota --}}
                    <div class="lg:col-span-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-sm p-5 sm:p-6">
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">
                            Nota
                        </label>

                        <textarea
                            name="nota"
                            rows="6"
                            placeholder="Agrega alguna observación sobre esta compra..."
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white px-4 py-3 text-sm resize-none focus:border-cyan-500 focus:ring-cyan-500"
                        >{{ old('nota') }}</textarea>
                    </div>

                    {{-- Resumen --}}
                    <div class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-sm p-5 sm:p-6">
                        <h2 class="text-lg font-bold text-slate-800 dark:text-white mb-5">
                            Resumen
                        </h2>

                        <div class="space-y-4">

                            <div class="flex items-center justify-between gap-4">
                                <span class="text-sm text-slate-500 dark:text-slate-400">
                                    Total de artículos
                                </span>

                                <span
                                    class="font-semibold text-slate-800 dark:text-white"
                                    x-text="totalItems"
                                ></span>
                            </div>

                            <div class="flex items-center justify-between gap-4">
                                <span class="text-sm text-slate-500 dark:text-slate-400">
                                    Subtotal
                                </span>

                                <span
                                    class="font-semibold text-slate-800 dark:text-white"
                                    x-text="formatMoney(subtotal)"
                                ></span>
                            </div>

                            <div class="flex items-center justify-between gap-4">
                                <span class="text-sm text-slate-500 dark:text-slate-400">
                                    Costo de envío
                                </span>

                                <span
                                    class="font-semibold text-slate-800 dark:text-white"
                                    x-text="formatMoney(shipping)"
                                ></span>
                            </div>

                            <div class="pt-4 border-t border-slate-200 dark:border-slate-700">
                                <div class="flex items-end justify-between gap-4">
                                    <span class="text-base font-bold text-slate-800 dark:text-white">
                                        Total de compra
                                    </span>

                                    <span
                                        class="text-2xl font-bold text-cyan-600 dark:text-cyan-400"
                                        x-text="formatMoney(total)"
                                    ></span>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>

                {{-- Hidden products --}}
                <div id="purchase-products-container"></div>

                {{-- Botones --}}
                <div class="mt-6 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">

                    <a
                        href="{{ route('purchases.index') }}"
                        class="inline-flex items-center justify-center px-5 py-3 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-sm font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 transition"
                    >
                        Cancelar
                    </a>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-semibold transition shadow-sm"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M5 13l4 4L19 7"/>
                        </svg>

                        Guardar compra
                    </button>

                </div>
            </form>
        </div>

        {{-- Modal seleccionar producto --}}
        <div
            x-show="showProductModal"
            x-cloak
            x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60"
            @keydown.escape.window="showProductModal = false"
        >
            <div
                @click.outside="showProductModal = false"
                x-transition
                class="w-full max-w-5xl max-h-[90vh] bg-white dark:bg-slate-800 rounded-2xl shadow-2xl overflow-hidden flex flex-col"
            >

                {{-- Modal header --}}
                <div class="px-5 sm:px-6 py-5 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-bold text-slate-800 dark:text-white">
                            Agregar producto
                        </h2>

                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                            Selecciona un producto de la sucursal activa.
                        </p>
                    </div>

                    <button
                        type="button"
                        @click="showProductModal = false"
                        class="w-10 h-10 rounded-xl flex items-center justify-center text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-700 dark:text-slate-300 transition"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- Modal search --}}
                <div class="p-5 sm:p-6 border-b border-slate-200 dark:border-slate-700">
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
                            x-model="modalSearch"
                            placeholder="Buscar producto por nombre, código o marca..."
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white pl-10 pr-4 py-3 text-sm focus:border-cyan-500 focus:ring-cyan-500"
                        >
                    </div>
                </div>

                {{-- Product list --}}
                <div class="overflow-y-auto flex-1">

                    {{-- Cargando --}}
                    <template x-if="loadingProducts">
                        <div class="py-16 text-center">
                            <svg class="w-8 h-8 mx-auto text-cyan-600 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle
                                    class="opacity-25"
                                    cx="12"
                                    cy="12"
                                    r="10"
                                    stroke="currentColor"
                                    stroke-width="4"
                                ></circle>

                                <path
                                    class="opacity-75"
                                    fill="currentColor"
                                    d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"
                                ></path>
                            </svg>

                            <p class="mt-3 text-sm text-slate-500 dark:text-slate-400">
                                Cargando productos...
                            </p>
                        </div>
                    </template>

                    {{-- Lista --}}
                    <template x-if="!loadingProducts">
                        <div>

                            <template x-if="filteredProducts.length === 0">
                                <div class="py-16 text-center px-6">
                                    <div class="w-12 h-12 mx-auto rounded-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center mb-3">
                                        <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M9 13h6m-3-3v6m8-3a8 8 0 11-16 0 8 8 0 0116 0z"/>
                                        </svg>
                                    </div>

                                    <p class="text-sm font-semibold text-slate-600 dark:text-slate-300">
                                        No se encontraron productos
                                    </p>

                                    <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">
                                        Intenta con otro nombre, código o marca.
                                    </p>
                                </div>
                            </template>

                            <div class="divide-y divide-slate-100 dark:divide-slate-700">

                                <template x-for="product in filteredProducts" :key="product.id">
                                    <button
                                        type="button"
                                        @click="addProduct(product); showProductModal = false"
                                        class="w-full text-left px-5 sm:px-6 py-4 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition"
                                    >
                                        <div class="flex flex-col md:flex-row md:items-center gap-4">

                                            <div class="flex-1 min-w-0">
                                                <div class="flex items-center gap-2">
                                                    <p
                                                        class="font-semibold text-sm text-slate-800 dark:text-white truncate"
                                                        x-text="product.nombre"
                                                    ></p>

                                                    <template x-if="isAlreadyAdded(product.id)">
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-cyan-100 dark:bg-cyan-950/40 text-cyan-700 dark:text-cyan-300">
                                                            Agregado
                                                        </span>
                                                    </template>
                                                </div>

                                                <div class="mt-1 flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-500 dark:text-slate-400">
                                                    <span>
                                                        Código:
                                                        <span x-text="product.codigo || 'Sin código'"></span>
                                                    </span>

                                                    <span>
                                                        Tipo:
                                                        <span x-text="product.tipo || '—'"></span>
                                                    </span>

                                                    <span>
                                                        Categoría:
                                                        <span x-text="product.categoria || 'Sin categoría'"></span>
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="flex items-center justify-between md:justify-end gap-6 md:min-w-[300px]">

                                                <div class="text-left md:text-right">
                                                    <p class="text-xs text-slate-400 dark:text-slate-500">
                                                        Stock actual
                                                    </p>

                                                    <p
                                                        class="text-sm font-semibold text-slate-700 dark:text-slate-200"
                                                        x-text="formatNumber(product.stock)"
                                                    ></p>
                                                </div>

                                                <div class="text-left md:text-right">
                                                    <p class="text-xs text-slate-400 dark:text-slate-500">
                                                        Precio compra
                                                    </p>

                                                    <p
                                                        class="text-sm font-bold text-cyan-600 dark:text-cyan-400"
                                                        x-text="formatMoney(product.precio_compra)"
                                                    ></p>
                                                </div>

                                                <div class="w-9 h-9 rounded-lg bg-cyan-50 dark:bg-cyan-950/30 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                              d="M12 4v16m8-8H4"/>
                                                    </svg>
                                                </div>

                                            </div>
                                        </div>
                                    </button>
                                </template>

                            </div>
                        </div>
                    </template>

                </div>

                {{-- Modal footer --}}
                <div class="px-5 sm:px-6 py-4 border-t border-slate-200 dark:border-slate-700 flex items-center justify-between gap-4">
                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        <span x-text="filteredProducts.length"></span>
                        productos disponibles
                    </p>

                    <button
                        type="button"
                        @click="showProductModal = false"
                        class="px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 text-sm font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 transition"
                    >
                        Cerrar
                    </button>
                </div>

            </div>
        </div>
    </div>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    <script>
        function purchaseForm() {
            return {
                items: [],
                products: [],
                search: '',
                searchResults: [],
                modalSearch: '',
                showProductModal: false,
                loadingProducts: false,
                shipping: {{ old('costo_envio', 0) }},

                async init() {
                    await this.loadProducts();
                },

                async loadProducts() {
                    this.loadingProducts = true;

                    try {
                        const response = await fetch(
                            '{{ route('purchases.products') }}',
                            {
                                headers: {
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                }
                            }
                        );

                        if (!response.ok) {
                            throw new Error('No fue posible cargar los productos.');
                        }

                        this.products = await response.json();

                    } catch (error) {
                        console.error(error);

                        this.products = [];

                    } finally {
                        this.loadingProducts = false;
                    }
                },

                async searchProducts() {
                    const term = this.search.trim();

                    if (!term) {
                        this.searchResults = [];
                        return;
                    }

                    try {
                        const url =
                            '{{ route('purchases.search-products') }}' +
                            '?search=' +
                            encodeURIComponent(term);

                        const response = await fetch(url, {
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });

                        if (!response.ok) {
                            throw new Error('No fue posible buscar productos.');
                        }

                        this.searchResults = await response.json();

                    } catch (error) {
                        console.error(error);
                        this.searchResults = [];
                    }
                },

                openProductSelector() {
                    this.modalSearch = '';
                    this.showProductModal = true;

                    if (this.products.length === 0) {
                        this.loadProducts();
                    }
                },

                get filteredProducts() {
                    const term = this.modalSearch.trim().toLowerCase();

                    if (!term) {
                        return this.products;
                    }

                    return this.products.filter(product => {
                        const nombre = String(product.nombre ?? '').toLowerCase();
                        const codigo = String(product.codigo ?? '').toLowerCase();
                        const marca = String(product.marca ?? '').toLowerCase();
                        const categoria = String(product.categoria ?? '').toLowerCase();

                        return (
                            nombre.includes(term) ||
                            codigo.includes(term) ||
                            marca.includes(term) ||
                            categoria.includes(term)
                        );
                    });
                },

                isAlreadyAdded(productId) {
                    return this.items.some(item => Number(item.id) === Number(productId));
                },

                addProduct(product) {
                    const existing = this.items.find(
                        item => Number(item.id) === Number(product.id)
                    );

                    if (existing) {
                        existing.cantidad = Number(existing.cantidad || 0) + 1;
                        return;
                    }

                    this.items.push({
                        id: product.id,
                        nombre: product.nombre,
                        codigo: product.codigo,
                        tipo: product.tipo,
                        categoria: product.categoria,
                        cantidad: 1,
                        precio_compra: Number(product.precio_compra || 0)
                    });
                },

                removeProduct(index) {
                    this.items.splice(index, 1);
                },

                get totalItems() {
                    return this.items.reduce((total, item) => {
                        const cantidad = Number(item.cantidad) || 0;
                        return total + cantidad;
                    }, 0);
                },

                get subtotal() {
                    return this.items.reduce((total, item) => {
                        const cantidad = Number(item.cantidad) || 0;
                        const precio = Number(item.precio_compra) || 0;

                        return total + (cantidad * precio);
                    }, 0);
                },

                get total() {
                    const envio = Number(this.shipping) || 0;

                    return this.subtotal + envio;
                },

                formatMoney(value) {
                    const number = Number(value) || 0;

                    return new Intl.NumberFormat('es-MX', {
                        style: 'currency',
                        currency: 'MXN',
                        minimumFractionDigits: 2
                    }).format(number);
                },

                formatNumber(value) {
                    return new Intl.NumberFormat('es-MX', {
                        minimumFractionDigits: 0,
                        maximumFractionDigits: 2
                    }).format(Number(value) || 0);
                },

                prepareSubmit(event) {
                    if (this.items.length === 0) {
                        event.preventDefault();

                        alert('Debes agregar al menos un producto.');

                        return;
                    }

                    const invalidItem = this.items.some(item => {
                        const cantidad = Number(item.cantidad);
                        const precio = Number(item.precio_compra);

                        return (
                            !Number.isFinite(cantidad) ||
                            cantidad <= 0 ||
                            !Number.isFinite(precio) ||
                            precio < 0
                        );
                    });

                    if (invalidItem) {
                        event.preventDefault();

                        alert('Revisa la cantidad y el precio de compra de los productos.');

                        return;
                    }

                    const container = document.getElementById(
                        'purchase-products-container'
                    );

                    container.innerHTML = '';

                    this.items.forEach((item, index) => {

                        const productId = document.createElement('input');
                        productId.type = 'hidden';
                        productId.name = `productos[${index}][product_id]`;
                        productId.value = item.id;

                        const quantity = document.createElement('input');
                        quantity.type = 'hidden';
                        quantity.name = `productos[${index}][cantidad]`;
                        quantity.value = Number(item.cantidad).toFixed(2);

                        const price = document.createElement('input');
                        price.type = 'hidden';
                        price.name = `productos[${index}][precio_compra]`;
                        price.value = Number(item.precio_compra).toFixed(2);

                        container.appendChild(productId);
                        container.appendChild(quantity);
                        container.appendChild(price);
                    });
                }
            };
        }
    </script>
</x-app-layout>