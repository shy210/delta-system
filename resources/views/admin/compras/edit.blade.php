<x-app-layout>

    <div class="py-6">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex items-center gap-3 mb-6">

                <a
                    href="{{ route('purchases.show', $purchase) }}"
                    class="inline-flex items-center justify-center w-10 h-10 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>

                <div>

                    <h1 class="text-2xl font-bold text-slate-800 dark:text-white">
                        Editar compra
                    </h1>

                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                        Compra #{{ $purchase->id }}
                    </p>

                </div>

            </div>

            @if($errors->any())

                <div class="mb-6 rounded-xl border border-red-200 dark:border-red-900/60 bg-red-50 dark:bg-red-950/30 p-4">

                    <ul class="text-sm text-red-700 dark:text-red-300 space-y-1">

                        @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif

            <form
                method="POST"
                action="{{ route('purchases.update', $purchase) }}"
                id="purchase-form"
            >

                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    <div class="lg:col-span-2 space-y-6">

                        {{-- Información --}}
                        <div class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-sm p-6">

                            <h2 class="text-lg font-bold text-slate-800 dark:text-white mb-5">
                                Información de la compra
                            </h2>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                                <div>

                                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">
                                        Sucursal
                                    </label>

                                    <input
                                        type="text"
                                        value="{{ $purchase->sucursal?->nombre }}"
                                        readonly
                                        class="w-full rounded-xl border border-slate-200 dark:border-slate-600 bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 px-4 py-2.5 text-sm"
                                    >

                                </div>

                                <div>

                                    <label
                                        for="supplier_id"
                                        class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2"
                                    >
                                        Proveedor *
                                    </label>

                                    <select
                                        id="supplier_id"
                                        name="supplier_id"
                                        required
                                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white px-4 py-2.5 text-sm"
                                    >

                                        @foreach($proveedores as $proveedor)

                                            <option
                                                value="{{ $proveedor->id }}"
                                                @selected($purchase->supplier_id == $proveedor->id)
                                            >
                                                {{ $proveedor->nombre }}
                                            </option>

                                        @endforeach

                                    </select>

                                </div>

                                <div>

                                    <label
                                        for="folio"
                                        class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2"
                                    >
                                        Folio
                                    </label>

                                    <input
                                        type="text"
                                        id="folio"
                                        name="folio"
                                        value="{{ old('folio', $purchase->folio) }}"
                                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white px-4 py-2.5 text-sm"
                                    >

                                </div>

                                <div>

                                    <label
                                        for="fecha_compra"
                                        class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2"
                                    >
                                        Fecha de compra *
                                    </label>

                                    <input
                                        type="date"
                                        id="fecha_compra"
                                        name="fecha_compra"
                                        value="{{ old('fecha_compra', $purchase->fecha_compra?->format('Y-m-d')) }}"
                                        required
                                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white px-4 py-2.5 text-sm"
                                    >

                                </div>

                                <div>

                                    <label
                                        for="costo_envio"
                                        class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2"
                                    >
                                        Costo de envío *
                                    </label>

                                    <input
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        id="costo_envio"
                                        name="costo_envio"
                                        value="{{ old('costo_envio', $purchase->costo_envio) }}"
                                        required
                                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white px-4 py-2.5 text-sm"
                                    >

                                </div>

                            </div>

                        </div>

                        {{-- Productos --}}
                        <div class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-sm overflow-hidden">

                            <div class="px-6 py-5 border-b border-slate-200 dark:border-slate-700 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                                <div>

                                    <h2 class="text-lg font-bold text-slate-800 dark:text-white">
                                        Productos
                                    </h2>

                                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                                        Modifica los productos incluidos en esta compra.
                                    </p>

                                </div>

                                <button
                                    type="button"
                                    id="add-product"
                                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-semibold"
                                >
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>

                                    Agregar producto
                                </button>

                            </div>

                            <div class="overflow-x-auto">

                                <table class="w-full min-w-[850px]">

                                    <thead>

                                        <tr class="bg-slate-50 dark:bg-slate-900/50">

                                            <th class="px-5 py-3 text-left text-xs font-bold uppercase text-slate-500">
                                                Producto
                                            </th>

                                            <th class="px-5 py-3 text-left text-xs font-bold uppercase text-slate-500">
                                                Código
                                            </th>

                                            <th class="px-5 py-3 text-right text-xs font-bold uppercase text-slate-500">
                                                Cantidad
                                            </th>

                                            <th class="px-5 py-3 text-right text-xs font-bold uppercase text-slate-500">
                                                Precio compra
                                            </th>

                                            <th class="px-5 py-3 text-right text-xs font-bold uppercase text-slate-500">
                                                Subtotal
                                            </th>

                                            <th class="px-5 py-3 text-center text-xs font-bold uppercase text-slate-500">
                                                Acción
                                            </th>

                                        </tr>

                                    </thead>

                                    <tbody id="products-body">

                                        @foreach($purchase->detalles as $detalle)

                                            <tr class="product-row border-t border-slate-100 dark:border-slate-700">

                                                <td class="px-5 py-4">

                                                    <select
                                                        name="productos[{{ $loop->index }}][product_id]"
                                                        class="product-select w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white px-3 py-2 text-sm"
                                                        required
                                                    >

                                                        @foreach($productos as $producto)

                                                            <option
                                                                value="{{ $producto->id }}"
                                                                data-code="{{ $producto->codigo }}"
                                                                data-price="{{ $producto->costo_compra }}"
                                                                @selected($detalle->product_id == $producto->id)
                                                            >
                                                                {{ $producto->nombre }}
                                                            </option>

                                                        @endforeach

                                                    </select>

                                                </td>

                                                <td class="px-5 py-4">

                                                    <input
                                                        type="text"
                                                        class="product-code w-full rounded-lg border border-slate-200 dark:border-slate-600 bg-slate-100 dark:bg-slate-700 px-3 py-2 text-sm text-slate-600 dark:text-slate-300"
                                                        value="{{ $detalle->producto?->codigo }}"
                                                        readonly
                                                    >

                                                </td>

                                                <td class="px-5 py-4">

                                                    <input
                                                        type="number"
                                                        step="0.01"
                                                        min="0.01"
                                                        name="productos[{{ $loop->index }}][cantidad]"
                                                        value="{{ $detalle->cantidad }}"
                                                        class="quantity w-28 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white px-3 py-2 text-sm text-right"
                                                        required
                                                    >

                                                </td>

                                                <td class="px-5 py-4">

                                                    <input
                                                        type="number"
                                                        step="0.01"
                                                        min="0"
                                                        name="productos[{{ $loop->index }}][precio_compra]"
                                                        value="{{ $detalle->precio_compra }}"
                                                        class="price w-32 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white px-3 py-2 text-sm text-right"
                                                        required
                                                    >

                                                </td>

                                                <td class="px-5 py-4 text-right">

                                                    <span class="row-subtotal text-sm font-bold text-slate-700 dark:text-slate-200">
                                                        $0.00
                                                    </span>

                                                </td>

                                                <td class="px-5 py-4 text-center">

                                                    <button
                                                        type="button"
                                                        class="remove-product inline-flex items-center justify-center w-9 h-9 rounded-lg text-red-500 hover:bg-red-50 dark:hover:bg-red-950/30"
                                                    >
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/>
                                                        </svg>
                                                    </button>

                                                </td>

                                            </tr>

                                        @endforeach

                                    </tbody>

                                </table>

                            </div>

                        </div>

                        {{-- Nota --}}
                        <div class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-sm p-6">

                            <label
                                for="nota"
                                class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2"
                            >
                                Nota
                            </label>

                            <textarea
                                id="nota"
                                name="nota"
                                rows="4"
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white px-4 py-3 text-sm"
                            >{{ old('nota', $purchase->nota) }}</textarea>

                        </div>

                    </div>

                    {{-- Resumen --}}
                    <div>

                        <div class="lg:sticky lg:top-6 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-sm p-6">

                            <h2 class="text-lg font-bold text-slate-800 dark:text-white mb-6">
                                Resumen
                            </h2>

                            <div class="space-y-4">

                                <div class="flex justify-between text-sm">

                                    <span class="text-slate-500 dark:text-slate-400">
                                        Total de artículos
                                    </span>

                                    <span
                                        id="total-items"
                                        class="font-semibold text-slate-800 dark:text-white"
                                    >
                                        0
                                    </span>

                                </div>

                                <div class="flex justify-between text-sm">

                                    <span class="text-slate-500 dark:text-slate-400">
                                        Subtotal
                                    </span>

                                    <span
                                        id="subtotal"
                                        class="font-semibold text-slate-800 dark:text-white"
                                    >
                                        $0.00
                                    </span>

                                </div>

                                <div class="flex justify-between text-sm">

                                    <span class="text-slate-500 dark:text-slate-400">
                                        Envío
                                    </span>

                                    <span
                                        id="shipping-total"
                                        class="font-semibold text-slate-800 dark:text-white"
                                    >
                                        $0.00
                                    </span>

                                </div>

                                <div class="pt-4 border-t border-slate-200 dark:border-slate-700">

                                    <div class="flex justify-between items-end">

                                        <span class="font-semibold text-slate-700 dark:text-slate-200">
                                            Total
                                        </span>

                                        <span
                                            id="grand-total"
                                            class="text-2xl font-bold text-cyan-600 dark:text-cyan-400"
                                        >
                                            $0.00
                                        </span>

                                    </div>

                                </div>

                            </div>

                            <button
                                type="submit"
                                class="w-full mt-6 inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-cyan-600 hover:bg-cyan-700 text-white font-semibold transition"
                            >
                                Guardar cambios
                            </button>

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </div>

    <script>

        document.addEventListener('DOMContentLoaded', function () {

            const body = document.getElementById('products-body');
            const addButton = document.getElementById('add-product');
            const shipping = document.getElementById('costo_envio');

            let index = {{ $purchase->detalles->count() }};

            function updateTotals() {

                let subtotal = 0;
                let items = 0;

                document.querySelectorAll('.product-row')
                    .forEach(row => {

                        const quantity =
                            parseFloat(
                                row.querySelector('.quantity')?.value
                            ) || 0;

                        const price =
                            parseFloat(
                                row.querySelector('.price')?.value
                            ) || 0;

                        const rowSubtotal =
                            quantity * price;

                        const subtotalElement =
                            row.querySelector('.row-subtotal');

                        if (subtotalElement) {
                            subtotalElement.textContent =
                                '$' +
                                rowSubtotal.toFixed(2);
                        }

                        subtotal += rowSubtotal;
                        items += quantity;
                    });

                const shippingValue =
                    parseFloat(shipping.value) || 0;

                document.getElementById('total-items')
                    .textContent = items.toFixed(2);

                document.getElementById('subtotal')
                    .textContent =
                    '$' + subtotal.toFixed(2);

                document.getElementById('shipping-total')
                    .textContent =
                    '$' + shippingValue.toFixed(2);

                document.getElementById('grand-total')
                    .textContent =
                    '$' +
                    (subtotal + shippingValue).toFixed(2);
            }

            function configureRow(row) {

                const select =
                    row.querySelector('.product-select');

                const code =
                    row.querySelector('.product-code');

                const price =
                    row.querySelector('.price');

                select.addEventListener('change', function () {

                    const option =
                        select.options[
                            select.selectedIndex
                        ];

                    code.value =
                        option.dataset.code || '';

                    price.value =
                        option.dataset.price || 0;

                    updateTotals();
                });

                row.querySelectorAll(
                    '.quantity, .price'
                ).forEach(input => {

                    input.addEventListener(
                        'input',
                        updateTotals
                    );

                });

                row.querySelector(
                    '.remove-product'
                ).addEventListener(
                    'click',
                    function () {

                        const rows =
                            document.querySelectorAll(
                                '.product-row'
                            );

                        if (rows.length <= 1) {
                            alert(
                                'Debe existir al menos un producto.'
                            );
                            return;
                        }

                        row.remove();

                        updateTotals();
                    }
                );
            }

            document
                .querySelectorAll('.product-row')
                .forEach(configureRow);

            addButton.addEventListener(
                'click',
                function () {

                    const row =
                        document.querySelector(
                            '.product-row'
                        );

                    if (!row) {
                        return;
                    }

                    const clone =
                        row.cloneNode(true);

                    clone.querySelector(
                        '.product-select'
                    ).selectedIndex = 0;

                    clone.querySelector(
                        '.product-code'
                    ).value = '';

                    clone.querySelector(
                        '.quantity'
                    ).value = 1;

                    clone.querySelector(
                        '.price'
                    ).value = 0;

                    clone.querySelectorAll(
                        '[name]'
                    ).forEach(input => {

                        const name =
                            input.getAttribute('name');

                        input.setAttribute(
                            'name',
                            name.replace(
                                /\[\d+\]/,
                                '[' + index + ']'
                            )
                        );
                    });

                    index++;

                    body.appendChild(clone);

                    configureRow(clone);

                    updateTotals();
                }
            );

            shipping.addEventListener(
                'input',
                updateTotals
            );

            updateTotals();

        });

    </script>

</x-app-layout>