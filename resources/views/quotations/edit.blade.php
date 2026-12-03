<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium text-cyan-600 dark:text-cyan-400">
                    Gestión comercial
                </p>

                <h2 class="text-2xl font-bold text-slate-800 dark:text-white">
                    Editar cotización
                </h2>

                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Modifica la información y los conceptos de la cotización.
                </p>
            </div>

            <a
                href="{{ route('quotations.show', $quotation) }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M10.5 19.5 3 12l7.5-7.5M3 12h18"/>
                </svg>

                Regresar
            </a>
        </div>
    </x-slot>

    @php
        /*
        |--------------------------------------------------------------------------
        | Datos de clientes
        |--------------------------------------------------------------------------
        */

        $customersData = $customers->mapWithKeys(function ($customer) {
            return [
                $customer->id => [
                    'id' => $customer->id,
                    'nombre' => trim(
                        $customer->nombre . ' ' .
                        $customer->apellido_paterno . ' ' .
                        $customer->apellido_materno
                    ),
                    'telefono' => $customer->telefono,
                    'whatsapp' => $customer->whatsapp,
                    'correo' => $customer->correo,
                    'pais' => $customer->pais,
                    'codigo_postal' => $customer->codigo_postal,
                    'estado' => $customer->estado,
                    'municipio' => $customer->municipio,
                    'colonia' => $customer->colonia,
                    'calle' => $customer->calle,
                    'numero_exterior' => $customer->numero_exterior,
                    'numero_interior' => $customer->numero_interior,
                    'precio' => $customer->precio,
                    'razon_social' => $customer->razon_social,
                    'empresa' => $customer->empresa,
                    'regimen_fiscal' => $customer->regimen_fiscal,
                ],
            ];
        });

        /*
        |--------------------------------------------------------------------------
        | Datos de productos
        |--------------------------------------------------------------------------
        */

        $productsData = $products->map(function ($product) {
            return [
                'id' => $product->id,
                'codigo' => $product->codigo,
                'nombre' => $product->nombre,
                'categoria' => $product->categoria,
                'marca' => $product->marca,
                'descripcion' => $product->descripcion,
                'precio_publico' => (float) ($product->precio_publico ?? 0),
                'precio_mayoreo' => (float) ($product->precio_mayoreo ?? 0),
                'precio_tecnicos' => (float) ($product->precio_tecnicos ?? 0),
                'precio_2' => (float) ($product->precio_2 ?? 0),
                'precio_3' => (float) ($product->precio_3 ?? 0),
                'precio_4' => (float) ($product->precio_4 ?? 0),
                'precio_5' => (float) ($product->precio_5 ?? 0),
                'precio_6' => (float) ($product->precio_6 ?? 0),
                'stock' => (float) ($product->stock ?? 0),
            ];
        })->values();

        /*
        |--------------------------------------------------------------------------
        | Datos de servicios
        |--------------------------------------------------------------------------
        */

        $servicesData = $services->map(function ($service) {
            return [
                'id' => $service->id,
                'codigo' => $service->codigo,
                'nombre' => $service->nombre,
                'categoria' => $service->categoria,
                'descripcion' => $service->descripcion,
                'precio' => (float) ($service->precio ?? 0),
            ];
        })->values();

        /*
        |--------------------------------------------------------------------------
        | Datos de combos
        |--------------------------------------------------------------------------
        */

        $combosData = $serviceCombos->map(function ($combo) {
            return [
                'id' => $combo->id,
                'codigo' => $combo->codigo,
                'nombre' => $combo->nombre,
                'descripcion' => $combo->descripcion,
                'precio_venta' => (float) ($combo->precio_venta ?? 0),
            ];
        })->values();

        /*
        |--------------------------------------------------------------------------
        | Items existentes
        |--------------------------------------------------------------------------
        */

        $quotationItemsData = [];

        foreach ($quotation->items as $item) {
            $itemId = null;

            if ($item->tipo === 'producto') {
                $itemId = $item->product_id;
            } elseif ($item->tipo === 'servicio') {
                $itemId = $item->service_id;
            } elseif ($item->tipo === 'servicio_combo') {
                $itemId = $item->service_combo_id;
            }

            $quotationItemsData[] = [
                'tipo' => $item->tipo,
                'id' => $itemId,
                'nombre' => $item->nombre,
                'descripcion' => $item->descripcion,
                'cantidad' => (float) $item->cantidad,
                'precio_unitario' => (float) $item->precio_unitario,
                'descuento' => (float) $item->descuento,
                'total' => (float) $item->total,
                '_key' => uniqid(),
            ];
        }
    @endphp

    <div
        class="py-6"
        x-data="quotationEdit()"
        x-init="init()"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Mensajes --}}
            @if (session('success'))
                <div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 dark:border-emerald-900/50 dark:bg-emerald-950/30 dark:text-emerald-300">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-900/50 dark:bg-red-950/30 dark:text-red-300">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-900/50 dark:bg-red-950/30 dark:text-red-300">
                    <p class="font-semibold">
                        Revisa los siguientes datos:
                    </p>

                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                id="quotationForm"
                method="POST"
                action="{{ route('quotations.update', $quotation) }}"
                @submit="prepareSubmit($event)"
            >
                @csrf
                @method('PUT')

                {{-- ========================================================= --}}
                {{-- INFORMACIÓN GENERAL --}}
                {{-- ========================================================= --}}

                <div class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-800">

                    <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-700">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-100 text-cyan-700 dark:bg-cyan-900/40 dark:text-cyan-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                     fill="none" viewBox="0 0 24 24"
                                     stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2Z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M13 3v6h6"/>
                                </svg>
                            </div>

                            <div>
                                <h3 class="font-bold text-slate-800 dark:text-white">
                                    Información general
                                </h3>

                                <p class="text-sm text-slate-500 dark:text-slate-400">
                                    Datos principales de la cotización.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="grid gap-5 p-5 md:grid-cols-2 lg:grid-cols-4">

                        {{-- Folio --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                                Folio
                            </label>

                            <input
                                type="text"
                                value="{{ $quotation->folio }}"
                                readonly
                                class="w-full rounded-xl border-slate-300 bg-slate-100 text-slate-600 shadow-sm dark:border-slate-600 dark:bg-slate-700 dark:text-slate-300"
                            >
                        </div>

                        {{-- Sucursal --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                                Sucursal
                            </label>

                            <input
                                type="text"
                                value="{{ $activeBranch->nombre }}"
                                readonly
                                class="w-full rounded-xl border-slate-300 bg-slate-100 text-slate-600 shadow-sm dark:border-slate-600 dark:bg-slate-700 dark:text-slate-300"
                            >
                        </div>

                        {{-- Fecha creación --}}
                        <div>
                            <label for="fecha_creacion" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                                Fecha de cotización
                            </label>

                            <input
                                id="fecha_creacion"
                                name="fecha_creacion"
                                type="date"
                                value="{{ old('fecha_creacion', optional($quotation->fecha_creacion)->format('Y-m-d')) }}"
                                required
                                class="w-full rounded-xl border-slate-300 shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-600 dark:bg-slate-700 dark:text-white"
                            >
                        </div>

                        {{-- Fecha vencimiento --}}
                        <div>
                            <label for="fecha_vencimiento" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                                Fecha de vencimiento
                            </label>

                            <input
                                id="fecha_vencimiento"
                                name="fecha_vencimiento"
                                type="date"
                                value="{{ old('fecha_vencimiento', optional($quotation->fecha_vencimiento)->format('Y-m-d')) }}"
                                class="w-full rounded-xl border-slate-300 shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-600 dark:bg-slate-700 dark:text-white"
                            >
                        </div>

                        {{-- Vendedor --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                                Vendedor
                            </label>

                            <input
                                type="text"
                                value="{{ $quotation->usuario?->name ?? 'Sin usuario' }}"
                                readonly
                                class="w-full rounded-xl border-slate-300 bg-slate-100 text-slate-600 shadow-sm dark:border-slate-600 dark:bg-slate-700 dark:text-slate-300"
                            >
                        </div>

                        {{-- Tipo de precio --}}
                        <div>
                            <label for="tipo_precio" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                                Tipo de precio
                            </label>

                            <select
                                id="tipo_precio"
                                name="tipo_precio"
                                x-model="tipoPrecio"
                                @change="refreshPrices()"
                                required
                                class="w-full rounded-xl border-slate-300 shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-600 dark:bg-slate-700 dark:text-white"
                            >
                                <option value="publico">Público</option>
                                <option value="mayoreo">Mayoreo</option>
                                <option value="tecnicos">Técnicos</option>
                                <option value="precio_2">Precio 2</option>
                                <option value="precio_3">Precio 3</option>
                                <option value="precio_4">Precio 4</option>
                                <option value="precio_5">Precio 5</option>
                                <option value="precio_6">Precio 6</option>
                            </select>
                        </div>

                        {{-- Estado --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                                Estado
                            </label>

                            <div class="flex min-h-[42px] items-center">
                                <span class="inline-flex items-center gap-2 rounded-full bg-amber-100 px-3 py-2 text-sm font-semibold text-amber-700 dark:bg-amber-900/30 dark:text-amber-300">
                                    <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                                    Borrador
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ========================================================= --}}
                {{-- CLIENTE --}}
                {{-- ========================================================= --}}

                <div class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-800">

                    <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-700">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-100 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                     fill="none" viewBox="0 0 24 24"
                                     stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M15 19.128a9.38 9.38 0 0 0 3.75-1.09M8.25 18.038A9.38 9.38 0 0 1 12 17.25c1.318 0 2.57.27 3.707.758M15 19.128v.002a4.5 4.5 0 0 1-6 0v-.002M12 14.25a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9Zm7.5-1.5a3 3 0 1 0-5.65-1.4M4.5 12.75a3 3 0 1 1 5.65-1.4"/>
                                </svg>
                            </div>

                            <div>
                                <h3 class="font-bold text-slate-800 dark:text-white">
                                    Cliente
                                </h3>

                                <p class="text-sm text-slate-500 dark:text-slate-400">
                                    Selecciona el cliente de la cotización.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="p-5">
                        <label for="customer_id" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                            Cliente
                        </label>

                        <select
                            id="customer_id"
                            name="customer_id"
                            x-model="customerId"
                            @change="loadCustomer()"
                            required
                            class="w-full rounded-xl border-slate-300 shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-600 dark:bg-slate-700 dark:text-white"
                        >
                            <option value="">
                                Selecciona un cliente
                            </option>

                            @foreach ($customers as $customer)
                                <option
                                    value="{{ $customer->id }}"
                                    @selected((string) old('customer_id', $quotation->customer_id) === (string) $customer->id)
                                >
                                    {{ trim($customer->nombre . ' ' . $customer->apellido_paterno . ' ' . $customer->apellido_materno) }}
                                </option>
                            @endforeach
                        </select>

                        {{-- Tarjeta del cliente --}}
                        <div
                            x-show="selectedCustomer"
                            x-cloak
                            class="mt-5 rounded-2xl border border-slate-200 bg-slate-50 p-5 dark:border-slate-700 dark:bg-slate-900/40"
                        >
                            <div class="mb-4 flex items-center justify-between">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-cyan-600 dark:text-cyan-400">
                                        Cliente seleccionado
                                    </p>

                                    <h4
                                        class="mt-1 text-lg font-bold text-slate-800 dark:text-white"
                                        x-text="selectedCustomer?.nombre || ''"
                                    ></h4>
                                </div>

                                <div class="rounded-xl bg-cyan-100 p-2.5 text-cyan-700 dark:bg-cyan-900/40 dark:text-cyan-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                         fill="none" viewBox="0 0 24 24"
                                         stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M15 19.128a9.38 9.38 0 0 0 3.75-1.09M8.25 18.038A9.38 9.38 0 0 1 12 17.25c1.318 0 2.57.27 3.707.758M15 19.128v.002a4.5 4.5 0 0 1-6 0v-.002M12 14.25a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9Zm7.5-1.5a3 3 0 1 0-5.65-1.4M4.5 12.75a3 3 0 1 1 5.65-1.4"/>
                                    </svg>
                                </div>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">

                                <div>
                                    <p class="text-xs font-medium text-slate-400">
                                        Teléfono
                                    </p>

                                    <p
                                        class="mt-1 text-sm font-semibold text-slate-700 dark:text-slate-200"
                                        x-text="selectedCustomer?.telefono || 'No registrado'"
                                    ></p>
                                </div>

                                <div>
                                    <p class="text-xs font-medium text-slate-400">
                                        WhatsApp
                                    </p>

                                    <p
                                        class="mt-1 text-sm font-semibold text-slate-700 dark:text-slate-200"
                                        x-text="selectedCustomer?.whatsapp || 'No registrado'"
                                    ></p>
                                </div>

                                <div>
                                    <p class="text-xs font-medium text-slate-400">
                                        Correo
                                    </p>

                                    <p
                                        class="mt-1 break-all text-sm font-semibold text-slate-700 dark:text-slate-200"
                                        x-text="selectedCustomer?.correo || 'No registrado'"
                                    ></p>
                                </div>

                                <div>
                                    <p class="text-xs font-medium text-slate-400">
                                        Empresa
                                    </p>

                                    <p
                                        class="mt-1 text-sm font-semibold text-slate-700 dark:text-slate-200"
                                        x-text="selectedCustomer?.empresa || 'No registrada'"
                                    ></p>
                                </div>
                            </div>

                            <div class="mt-4 border-t border-slate-200 pt-4 dark:border-slate-700">
                                <p class="text-xs font-medium text-slate-400">
                                    Dirección
                                </p>

                                <p
                                    class="mt-1 text-sm text-slate-700 dark:text-slate-300"
                                    x-text="customerAddress"
                                ></p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ========================================================= --}}
                {{-- CONCEPTOS --}}
                {{-- ========================================================= --}}

                <div class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-800">

                    <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-700">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-100 text-violet-700 dark:bg-violet-900/40 dark:text-violet-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                         fill="none" viewBox="0 0 24 24"
                                         stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M3 7.5h18M3 12h18M3 16.5h18"/>
                                    </svg>
                                </div>

                                <div>
                                    <h3 class="font-bold text-slate-800 dark:text-white">
                                        Conceptos de la cotización
                                    </h3>

                                    <p class="text-sm text-slate-500 dark:text-slate-400">
                                        Productos, servicios y combos incluidos.
                                    </p>
                                </div>
                            </div>

                            <button
                                type="button"
                                @click="openItemModal()"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-cyan-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-cyan-700 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2 dark:focus:ring-offset-slate-800"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                     fill="none" viewBox="0 0 24 24"
                                     stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 4.5v15m7.5-7.5h-15"/>
                                </svg>

                                Agregar concepto
                            </button>
                        </div>
                    </div>

                    <div class="p-5">

                        {{-- Tabla desktop --}}
                        <div class="hidden overflow-x-auto lg:block">
                            <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700">
                                <thead>
                                    <tr class="text-left text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                        <th class="px-4 py-3">
                                            Producto / Servicio
                                        </th>

                                        <th class="px-4 py-3">
                                            Descripción
                                        </th>

                                        <th class="px-4 py-3 text-right">
                                            Precio
                                        </th>

                                        <th class="px-4 py-3 text-center">
                                            Descuento
                                        </th>

                                        <th class="px-4 py-3 text-center">
                                            Cantidad
                                        </th>

                                        <th class="px-4 py-3 text-right">
                                            Total
                                        </th>

                                        <th class="px-4 py-3 text-center">
                                            Acciones
                                        </th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">

                                    <template x-for="(item, index) in items" :key="item._key">
                                        <tr class="align-top">
                                            <td class="px-4 py-4">
                                                <div>
                                                    <p
                                                        class="font-semibold text-slate-800 dark:text-white"
                                                        x-text="item.nombre"
                                                    ></p>

                                                    <p
                                                        class="mt-1 text-xs font-medium uppercase text-cyan-600 dark:text-cyan-400"
                                                        x-text="typeLabel(item.tipo)"
                                                    ></p>
                                                </div>
                                            </td>

                                            <td class="max-w-xs px-4 py-4">
                                                <p
                                                    class="text-sm text-slate-500 dark:text-slate-400"
                                                    x-text="item.descripcion || 'Sin descripción'"
                                                ></p>
                                            </td>

                                            <td class="whitespace-nowrap px-4 py-4 text-right">
                                                <span
                                                    class="font-semibold text-slate-700 dark:text-slate-200"
                                                    x-text="money(item.precio_unitario)"
                                                ></span>
                                            </td>

                                            <td class="px-4 py-4 text-center">
                                                <div class="mx-auto flex max-w-[90px] items-center">
                                                    <input
                                                        type="number"
                                                        min="0"
                                                        step="0.01"
                                                        x-model.number="item.descuento"
                                                        @input="calculateItem(item)"
                                                        class="w-full rounded-lg border-slate-300 px-2 py-1.5 text-center text-sm shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-600 dark:bg-slate-700 dark:text-white"
                                                    >

                                                    <span class="ml-1 text-xs text-slate-400">
                                                        $
                                                    </span>
                                                </div>
                                            </td>

                                            <td class="px-4 py-4 text-center">
                                                <input
                                                    type="number"
                                                    min="0.01"
                                                    step="0.01"
                                                    x-model.number="item.cantidad"
                                                    @input="calculateItem(item)"
                                                    class="mx-auto w-24 rounded-lg border-slate-300 px-2 py-1.5 text-center text-sm shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-600 dark:bg-slate-700 dark:text-white"
                                                >
                                            </td>

                                            <td class="whitespace-nowrap px-4 py-4 text-right">
                                                <span
                                                    class="font-bold text-slate-800 dark:text-white"
                                                    x-text="money(item.total)"
                                                ></span>
                                            </td>

                                            <td class="px-4 py-4 text-center">
                                                <button
                                                    type="button"
                                                    @click="removeItem(index)"
                                                    class="inline-flex items-center justify-center rounded-lg p-2 text-red-600 transition hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/30"
                                                    title="Quitar"
                                                >
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                         class="h-5 w-5"
                                                         fill="none"
                                                         viewBox="0 0 24 24"
                                                         stroke="currentColor"
                                                         stroke-width="1.8">
                                                        <path stroke-linecap="round"
                                                              stroke-linejoin="round"
                                                              d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673A2.25 2.25 0 0 1 15.916 21.75H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-10.32 0c-.34.059-.68.114-1.022.165m1.022-.165A48.11 48.11 0 0 1 12 5.25c2.3 0 4.604.144 6.478.443m-10.32 0V4.5a2.25 2.25 0 0 1 2.25-2.25h3.184a2.25 2.25 0 0 1 2.25 2.25v1.293"/>
                                                    </svg>
                                                </button>
                                            </td>
                                        </tr>
                                    </template>

                                </tbody>
                            </table>
                        </div>

                        {{-- Cards mobile/tablet --}}
                        <div class="space-y-4 lg:hidden">

                            <template x-for="(item, index) in items" :key="'mobile-' + item._key">
                                <div class="rounded-2xl border border-slate-200 p-4 dark:border-slate-700">

                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <p
                                                class="font-bold text-slate-800 dark:text-white"
                                                x-text="item.nombre"
                                            ></p>

                                            <p
                                                class="mt-1 text-xs font-semibold uppercase text-cyan-600 dark:text-cyan-400"
                                                x-text="typeLabel(item.tipo)"
                                            ></p>
                                        </div>

                                        <button
                                            type="button"
                                            @click="removeItem(index)"
                                            class="rounded-lg p-2 text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/30"
                                            title="Quitar"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 class="h-5 w-5"
                                                 fill="none"
                                                 viewBox="0 0 24 24"
                                                 stroke="currentColor"
                                                 stroke-width="1.8">
                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673A2.25 2.25 0 0 1 15.916 21.75H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-10.32 0c-.34.059-.68.114-1.022.165m1.022-.165A48.11 48.11 0 0 1 12 5.25c2.3 0 4.604.144 6.478.443m-10.32 0V4.5a2.25 2.25 0 0 1 2.25-2.25h3.184a2.25 2.25 0 0 1 2.25 2.25v1.293"/>
                                            </svg>
                                        </button>
                                    </div>

                                    <p
                                        class="mt-3 text-sm text-slate-500 dark:text-slate-400"
                                        x-text="item.descripcion || 'Sin descripción'"
                                    ></p>

                                    <div class="mt-4 grid grid-cols-2 gap-4">

                                        <div>
                                            <label class="mb-1 block text-xs font-semibold text-slate-400">
                                                Precio
                                            </label>

                                            <p
                                                class="font-semibold text-slate-700 dark:text-slate-200"
                                                x-text="money(item.precio_unitario)"
                                            ></p>
                                        </div>

                                        <div>
                                            <label class="mb-1 block text-xs font-semibold text-slate-400">
                                                Total
                                            </label>

                                            <p
                                                class="font-bold text-slate-800 dark:text-white"
                                                x-text="money(item.total)"
                                            ></p>
                                        </div>

                                        <div>
                                            <label class="mb-1 block text-xs font-semibold text-slate-400">
                                                Descuento
                                            </label>

                                            <input
                                                type="number"
                                                min="0"
                                                step="0.01"
                                                x-model.number="item.descuento"
                                                @input="calculateItem(item)"
                                                class="w-full rounded-lg border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-600 dark:bg-slate-700 dark:text-white"
                                            >
                                        </div>

                                        <div>
                                            <label class="mb-1 block text-xs font-semibold text-slate-400">
                                                Cantidad
                                            </label>

                                            <input
                                                type="number"
                                                min="0.01"
                                                step="0.01"
                                                x-model.number="item.cantidad"
                                                @input="calculateItem(item)"
                                                class="w-full rounded-lg border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-600 dark:bg-slate-700 dark:text-white"
                                            >
                                        </div>
                                    </div>
                                </div>
                            </template>

                        </div>

                        {{-- Sin conceptos --}}
                        <div
                            x-show="items.length === 0"
                            class="rounded-2xl border-2 border-dashed border-slate-200 px-5 py-10 text-center dark:border-slate-700"
                        >
                            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400 dark:bg-slate-700">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-6 w-6"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="1.8">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M12 9v6m3-3H9m9.75 0a6.75 6.75 0 1 1-13.5 0 6.75 6.75 0 0 1 13.5 0Z"/>
                                </svg>
                            </div>

                            <p class="mt-3 font-semibold text-slate-700 dark:text-slate-200">
                                No hay conceptos agregados
                            </p>

                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                Agrega al menos un producto, servicio o combo.
                            </p>

                            <button
                                type="button"
                                @click="openItemModal()"
                                class="mt-4 inline-flex items-center gap-2 rounded-xl bg-cyan-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-cyan-700"
                            >
                                Agregar concepto
                            </button>
                        </div>
                    </div>
                </div>

                {{-- ========================================================= --}}
                {{-- TOTALES --}}
                {{-- ========================================================= --}}

                <div class="mb-6 flex justify-end">
                    <div class="w-full rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:max-w-md dark:border-slate-700 dark:bg-slate-800">

                        <div class="flex items-center justify-between border-b border-slate-200 pb-3 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">
                                Subtotal
                            </span>

                            <span
                                class="font-semibold text-slate-800 dark:text-white"
                                x-text="money(subtotal)"
                            ></span>
                        </div>

                        <div class="flex items-center justify-between border-b border-slate-200 py-3 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">
                                Descuento
                            </span>

                            <span
                                class="font-semibold text-red-600 dark:text-red-400"
                                x-text="'-' + money(descuentoTotal)"
                            ></span>
                        </div>

                        <div class="flex items-center justify-between pt-4">
                            <span class="text-base font-bold text-slate-800 dark:text-white">
                                Total
                            </span>

                            <span
                                class="text-2xl font-black text-cyan-600 dark:text-cyan-400"
                                x-text="money(total)"
                            ></span>
                        </div>
                    </div>
                </div>

                {{-- ========================================================= --}}
                {{-- NOTAS --}}
                {{-- ========================================================= --}}

                <div class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-800">

                    <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-700">
                        <h3 class="font-bold text-slate-800 dark:text-white">
                            Notas
                        </h3>

                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Información adicional de la cotización.
                        </p>
                    </div>

                    <div class="p-5">
                        <textarea
                            name="notas"
                            rows="5"
                            maxlength="5000"
                            placeholder="Escribe alguna observación, condición o nota adicional..."
                            class="w-full rounded-xl border-slate-300 shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-600 dark:bg-slate-700 dark:text-white"
                        >{{ old('notas', $quotation->notas) }}</textarea>
                    </div>
                </div>

                {{-- ========================================================= --}}
                {{-- ACCIONES --}}
                {{-- ========================================================= --}}

                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">

                    <a
                        href="{{ route('quotations.show', $quotation) }}"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                    >
                        Cancelar
                    </a>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-cyan-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-cyan-700 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.8">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M17 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7l-4-4Z"/>
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M8 3v5h7V3M8 21v-7h8v7"/>
                        </svg>

                        Guardar cambios
                    </button>
                </div>

                {{-- Los inputs de conceptos se generan aquí --}}
                <div id="quotation-hidden-inputs"></div>
            </form>
        </div>

        {{-- =============================================================== --}}
        {{-- MODAL DE CONCEPTOS --}}
        {{-- =============================================================== --}}

        <div
            x-show="itemModalOpen"
            x-cloak
            x-transition.opacity
            class="fixed inset-0 z-50 overflow-y-auto"
        >
            <div
                class="flex min-h-full items-center justify-center p-4 sm:p-6"
                @click.self="closeItemModal()"
            >

                <div
                    x-show="itemModalOpen"
                    x-transition
                    class="w-full max-w-4xl overflow-hidden rounded-2xl bg-white shadow-2xl dark:bg-slate-800"
                >

                    {{-- Header modal --}}
                    <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4 dark:border-slate-700">

                        <div>
                            <h3 class="text-lg font-bold text-slate-800 dark:text-white">
                                Agregar concepto
                            </h3>

                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                Selecciona un producto, servicio o combo.
                            </p>
                        </div>

                        <button
                            type="button"
                            @click="closeItemModal()"
                            class="rounded-lg p-2 text-slate-500 transition hover:bg-slate-100 hover:text-slate-700 dark:text-slate-400 dark:hover:bg-slate-700"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-5 w-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.8">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M6 18 18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <div class="max-h-[75vh] overflow-y-auto p-5">

                        {{-- Tipo --}}
                        <div class="mb-5">
                            <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                                Tipo de concepto
                            </label>

                            <div class="grid grid-cols-3 gap-2">

                                <button
                                    type="button"
                                    @click="modalType = 'producto'; modalSearch = ''"
                                    :class="modalType === 'producto'
                                        ? 'border-cyan-500 bg-cyan-50 text-cyan-700 dark:border-cyan-400 dark:bg-cyan-900/30 dark:text-cyan-300'
                                        : 'border-slate-200 bg-white text-slate-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300'"
                                    class="rounded-xl border px-3 py-3 text-sm font-semibold transition"
                                >
                                    Productos
                                </button>

                                <button
                                    type="button"
                                    @click="modalType = 'servicio'; modalSearch = ''"
                                    :class="modalType === 'servicio'
                                        ? 'border-cyan-500 bg-cyan-50 text-cyan-700 dark:border-cyan-400 dark:bg-cyan-900/30 dark:text-cyan-300'
                                        : 'border-slate-200 bg-white text-slate-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300'"
                                    class="rounded-xl border px-3 py-3 text-sm font-semibold transition"
                                >
                                    Servicios
                                </button>

                                <button
                                    type="button"
                                    @click="modalType = 'servicio_combo'; modalSearch = ''"
                                    :class="modalType === 'servicio_combo'
                                        ? 'border-cyan-500 bg-cyan-50 text-cyan-700 dark:border-cyan-400 dark:bg-cyan-900/30 dark:text-cyan-300'
                                        : 'border-slate-200 bg-white text-slate-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300'"
                                    class="rounded-xl border px-3 py-3 text-sm font-semibold transition"
                                >
                                    Combos
                                </button>

                            </div>
                        </div>

                        {{-- Búsqueda --}}
                        <div class="mb-5">
                            <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                                Buscar
                            </label>

                            <div class="relative">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="1.8">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="m21 21-4.35-4.35m1.35-5.4a6.75 6.75 0 1 1-13.5 0 6.75 6.75 0 0 1 13.5 0Z"/>
                                </svg>

                                <input
                                    type="search"
                                    x-model="modalSearch"
                                    placeholder="Buscar por nombre o código..."
                                    class="w-full rounded-xl border-slate-300 py-3 pl-10 pr-4 shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-600 dark:bg-slate-700 dark:text-white"
                                >
                            </div>
                        </div>

                        {{-- PRODUCTOS --}}
                        <div
                            x-show="modalType === 'producto'"
                            class="grid gap-3 sm:grid-cols-2"
                        >
                            <template
                                x-for="product in filteredProducts()"
                                :key="'product-' + product.id"
                            >
                                <button
                                    type="button"
                                    @click="selectProduct(product)"
                                    class="group rounded-2xl border border-slate-200 p-4 text-left transition hover:border-cyan-400 hover:bg-cyan-50 dark:border-slate-700 dark:hover:border-cyan-500 dark:hover:bg-cyan-900/20"
                                >
                                    <div class="flex items-start justify-between gap-3">

                                        <div class="min-w-0">
                                            <p
                                                class="truncate font-bold text-slate-800 dark:text-white"
                                                x-text="product.nombre"
                                            ></p>

                                            <p
                                                class="mt-1 text-xs text-slate-400"
                                                x-text="product.codigo"
                                            ></p>

                                            <p
                                                x-show="product.marca"
                                                class="mt-1 text-xs text-slate-500 dark:text-slate-400"
                                                x-text="product.marca"
                                            ></p>
                                        </div>

                                        <span
                                            class="whitespace-nowrap rounded-lg bg-cyan-100 px-2 py-1 text-xs font-bold text-cyan-700 dark:bg-cyan-900/40 dark:text-cyan-300"
                                            x-text="money(productPrice(product))"
                                        ></span>
                                    </div>

                                    <p
                                        class="mt-3 line-clamp-2 text-sm text-slate-500 dark:text-slate-400"
                                        x-text="product.descripcion || 'Sin descripción'"
                                    ></p>
                                </button>
                            </template>

                            <div
                                x-show="filteredProducts().length === 0"
                                class="col-span-full rounded-2xl border-2 border-dashed border-slate-200 px-5 py-8 text-center dark:border-slate-700"
                            >
                                <p class="font-semibold text-slate-600 dark:text-slate-300">
                                    No se encontraron productos.
                                </p>
                            </div>
                        </div>

                        {{-- SERVICIOS --}}
                        <div
                            x-show="modalType === 'servicio'"
                            class="grid gap-3 sm:grid-cols-2"
                        >
                            <template
                                x-for="service in filteredServices()"
                                :key="'service-' + service.id"
                            >
                                <button
                                    type="button"
                                    @click="selectService(service)"
                                    class="group rounded-2xl border border-slate-200 p-4 text-left transition hover:border-cyan-400 hover:bg-cyan-50 dark:border-slate-700 dark:hover:border-cyan-500 dark:hover:bg-cyan-900/20"
                                >
                                    <div class="flex items-start justify-between gap-3">

                                        <div class="min-w-0">
                                            <p
                                                class="truncate font-bold text-slate-800 dark:text-white"
                                                x-text="service.nombre"
                                            ></p>

                                            <p
                                                class="mt-1 text-xs text-slate-400"
                                                x-text="service.codigo"
                                            ></p>

                                            <p
                                                x-show="service.categoria"
                                                class="mt-1 text-xs text-slate-500 dark:text-slate-400"
                                                x-text="service.categoria"
                                            ></p>
                                        </div>

                                        <span
                                            class="whitespace-nowrap rounded-lg bg-violet-100 px-2 py-1 text-xs font-bold text-violet-700 dark:bg-violet-900/40 dark:text-violet-300"
                                            x-text="money(service.precio)"
                                        ></span>
                                    </div>

                                    <p
                                        class="mt-3 line-clamp-2 text-sm text-slate-500 dark:text-slate-400"
                                        x-text="service.descripcion || 'Sin descripción'"
                                    ></p>
                                </button>
                            </template>

                            <div
                                x-show="filteredServices().length === 0"
                                class="col-span-full rounded-2xl border-2 border-dashed border-slate-200 px-5 py-8 text-center dark:border-slate-700"
                            >
                                <p class="font-semibold text-slate-600 dark:text-slate-300">
                                    No se encontraron servicios.
                                </p>
                            </div>
                        </div>

                        {{-- COMBOS --}}
                        <div
                            x-show="modalType === 'servicio_combo'"
                            class="grid gap-3 sm:grid-cols-2"
                        >
                            <template
                                x-for="combo in filteredCombos()"
                                :key="'combo-' + combo.id"
                            >
                                <button
                                    type="button"
                                    @click="selectCombo(combo)"
                                    class="group rounded-2xl border border-slate-200 p-4 text-left transition hover:border-cyan-400 hover:bg-cyan-50 dark:border-slate-700 dark:hover:border-cyan-500 dark:hover:bg-cyan-900/20"
                                >
                                    <div class="flex items-start justify-between gap-3">

                                        <div class="min-w-0">
                                            <p
                                                class="truncate font-bold text-slate-800 dark:text-white"
                                                x-text="combo.nombre"
                                            ></p>

                                            <p
                                                class="mt-1 text-xs text-slate-400"
                                                x-text="combo.codigo"
                                            ></p>
                                        </div>

                                        <span
                                            class="whitespace-nowrap rounded-lg bg-emerald-100 px-2 py-1 text-xs font-bold text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300"
                                            x-text="money(combo.precio_venta)"
                                        ></span>
                                    </div>

                                    <p
                                        class="mt-3 line-clamp-2 text-sm text-slate-500 dark:text-slate-400"
                                        x-text="combo.descripcion || 'Sin descripción'"
                                    ></p>
                                </button>
                            </template>

                            <div
                                x-show="filteredCombos().length === 0"
                                class="col-span-full rounded-2xl border-2 border-dashed border-slate-200 px-5 py-8 text-center dark:border-slate-700"
                            >
                                <p class="font-semibold text-slate-600 dark:text-slate-300">
                                    No se encontraron combos.
                                </p>
                            </div>
                        </div>

                    </div>

                    <div class="flex justify-end border-t border-slate-200 bg-slate-50 px-5 py-4 dark:border-slate-700 dark:bg-slate-900/40">
                        <button
                            type="button"
                            @click="closeItemModal()"
                            class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                        >
                            Cerrar
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Overlay --}}
        <div
            x-show="itemModalOpen"
            x-cloak
            class="fixed inset-0 z-40 bg-slate-950/60 backdrop-blur-sm"
            @click="closeItemModal()"
        ></div>
    </div>

    <style>
        [x-cloak] {
            display: none !important;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>

    <script>
        function quotationEdit() {
            return {
                customerId: @js(old('customer_id', $quotation->customer_id)),

                selectedCustomer: null,

                tipoPrecio: @js(old('tipo_precio', $quotation->tipo_precio)),

                customers: @js($customersData),

                products: @js($productsData),

                services: @js($servicesData),

                serviceCombos: @js($combosData),

                items: @js($quotationItemsData),

                subtotal: 0,

                descuentoTotal: 0,

                total: 0,

                itemModalOpen: false,

                modalType: 'producto',

                modalSearch: '',

                init() {
                    this.loadCustomer();

                    this.items.forEach(item => {
                        item.cantidad = Number(item.cantidad) || 1;
                        item.descuento = Number(item.descuento) || 0;
                        item.precio_unitario = Number(item.precio_unitario) || 0;
                        item.total = Number(item.total) || 0;

                        if (!item._key) {
                            item._key =
                                'item-' +
                                Date.now() +
                                '-' +
                                Math.random().toString(36).substring(2);
                        }
                    });

                    this.refreshPrices();

                    this.calculateTotals();
                },

                loadCustomer() {
                    if (!this.customerId) {
                        this.selectedCustomer = null;
                        return;
                    }

                    this.selectedCustomer =
                        this.customers[this.customerId] ||
                        this.customers[String(this.customerId)] ||
                        null;
                },

                get customerAddress() {
                    if (!this.selectedCustomer) {
                        return 'Sin dirección registrada';
                    }

                    const c = this.selectedCustomer;

                    const parts = [];

                    if (c.calle) {
                        let street = c.calle;

                        if (c.numero_exterior) {
                            street += ' #' + c.numero_exterior;
                        }

                        if (c.numero_interior) {
                            street += ' Int. ' + c.numero_interior;
                        }

                        parts.push(street);
                    }

                    if (c.colonia) {
                        parts.push(c.colonia);
                    }

                    if (c.municipio) {
                        parts.push(c.municipio);
                    }

                    if (c.estado) {
                        parts.push(c.estado);
                    }

                    if (c.codigo_postal) {
                        parts.push('CP ' + c.codigo_postal);
                    }

                    return parts.length
                        ? parts.join(', ')
                        : 'Sin dirección registrada';
                },

                typeLabel(type) {
                    if (type === 'producto') {
                        return 'Producto';
                    }

                    if (type === 'servicio') {
                        return 'Servicio';
                    }

                    if (type === 'servicio_combo') {
                        return 'Servicio combo';
                    }

                    return 'Concepto';
                },

                money(value) {
                    const number = Number(value) || 0;

                    return new Intl.NumberFormat('es-MX', {
                        style: 'currency',
                        currency: 'MXN',
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }).format(number);
                },

                productPrice(product) {
                    const prices = {
                        publico: product.precio_publico,
                        mayoreo: product.precio_mayoreo,
                        tecnicos: product.precio_tecnicos,
                        precio_2: product.precio_2,
                        precio_3: product.precio_3,
                        precio_4: product.precio_4,
                        precio_5: product.precio_5,
                        precio_6: product.precio_6,
                    };

                    return Number(prices[this.tipoPrecio] ?? 0);
                },

                refreshPrices() {
                    this.items.forEach(item => {
                        if (item.tipo === 'producto') {
                            const product = this.products.find(
                                p => Number(p.id) === Number(item.id)
                            );

                            if (product) {
                                item.precio_unitario =
                                    this.productPrice(product);
                            }
                        }

                        if (item.tipo === 'servicio') {
                            const service = this.services.find(
                                s => Number(s.id) === Number(item.id)
                            );

                            if (service) {
                                item.precio_unitario =
                                    Number(service.precio) || 0;
                            }
                        }

                        if (item.tipo === 'servicio_combo') {
                            const combo = this.serviceCombos.find(
                                c => Number(c.id) === Number(item.id)
                            );

                            if (combo) {
                                item.precio_unitario =
                                    Number(combo.precio_venta) || 0;
                            }
                        }

                        this.calculateItem(item);
                    });

                    this.calculateTotals();
                },

                calculateItem(item) {
                    let cantidad = Number(item.cantidad);

                    if (!Number.isFinite(cantidad) || cantidad < 0) {
                        cantidad = 0;
                    }

                    let descuento = Number(item.descuento);

                    if (!Number.isFinite(descuento) || descuento < 0) {
                        descuento = 0;
                    }

                    const precio =
                        Number(item.precio_unitario) || 0;

                    const importe =
                        cantidad * precio;

                    descuento =
                        Math.min(descuento, importe);

                    item.cantidad = cantidad;
                    item.descuento = descuento;

                    item.total =
                        Math.max(
                            0,
                            importe - descuento
                        );

                    this.calculateTotals();
                },

                calculateTotals() {
                    this.subtotal = this.items.reduce(
                        (sum, item) => {
                            const cantidad =
                                Number(item.cantidad) || 0;

                            const precio =
                                Number(item.precio_unitario) || 0;

                            return sum +
                                (cantidad * precio);
                        },
                        0
                    );

                    this.descuentoTotal = this.items.reduce(
                        (sum, item) => {
                            return sum +
                                (Number(item.descuento) || 0);
                        },
                        0
                    );

                    this.total =
                        Math.max(
                            0,
                            this.subtotal -
                            this.descuentoTotal
                        );
                },

                openItemModal() {
                    this.modalType = 'producto';
                    this.modalSearch = '';
                    this.itemModalOpen = true;
                },

                closeItemModal() {
                    this.itemModalOpen = false;
                    this.modalSearch = '';
                },

                filteredProducts() {
                    const search =
                        this.modalSearch
                            .toLowerCase()
                            .trim();

                    if (!search) {
                        return this.products;
                    }

                    return this.products.filter(product => {
                        return (
                            String(product.nombre || '')
                                .toLowerCase()
                                .includes(search)
                            ||
                            String(product.codigo || '')
                                .toLowerCase()
                                .includes(search)
                            ||
                            String(product.marca || '')
                                .toLowerCase()
                                .includes(search)
                            ||
                            String(product.categoria || '')
                                .toLowerCase()
                                .includes(search)
                        );
                    });
                },

                filteredServices() {
                    const search =
                        this.modalSearch
                            .toLowerCase()
                            .trim();

                    if (!search) {
                        return this.services;
                    }

                    return this.services.filter(service => {
                        return (
                            String(service.nombre || '')
                                .toLowerCase()
                                .includes(search)
                            ||
                            String(service.codigo || '')
                                .toLowerCase()
                                .includes(search)
                            ||
                            String(service.categoria || '')
                                .toLowerCase()
                                .includes(search)
                        );
                    });
                },

                filteredCombos() {
                    const search =
                        this.modalSearch
                            .toLowerCase()
                            .trim();

                    if (!search) {
                        return this.serviceCombos;
                    }

                    return this.serviceCombos.filter(combo => {
                        return (
                            String(combo.nombre || '')
                                .toLowerCase()
                                .includes(search)
                            ||
                            String(combo.codigo || '')
                                .toLowerCase()
                                .includes(search)
                        );
                    });
                },

                selectProduct(product) {
                    const existing =
                        this.items.find(item =>
                            item.tipo === 'producto' &&
                            Number(item.id) === Number(product.id)
                        );

                    if (existing) {
                        existing.cantidad =
                            (Number(existing.cantidad) || 0) + 1;

                        existing.precio_unitario =
                            this.productPrice(product);

                        this.calculateItem(existing);
                        this.closeItemModal();

                        return;
                    }

                    const item = {
                        tipo: 'producto',
                        id: product.id,
                        nombre: product.nombre,
                        descripcion: product.descripcion || '',
                        cantidad: 1,
                        precio_unitario: this.productPrice(product),
                        descuento: 0,
                        total: this.productPrice(product),
                        _key:
                            'item-' +
                            Date.now() +
                            '-' +
                            Math.random()
                                .toString(36)
                                .substring(2),
                    };

                    this.items.push(item);

                    this.calculateItem(item);

                    this.closeItemModal();
                },

                selectService(service) {
                    const existing =
                        this.items.find(item =>
                            item.tipo === 'servicio' &&
                            Number(item.id) === Number(service.id)
                        );

                    if (existing) {
                        existing.cantidad =
                            (Number(existing.cantidad) || 0) + 1;

                        existing.precio_unitario =
                            Number(service.precio) || 0;

                        this.calculateItem(existing);
                        this.closeItemModal();

                        return;
                    }

                    const price =
                        Number(service.precio) || 0;

                    const item = {
                        tipo: 'servicio',
                        id: service.id,
                        nombre: service.nombre,
                        descripcion: service.descripcion || '',
                        cantidad: 1,
                        precio_unitario: price,
                        descuento: 0,
                        total: price,
                        _key:
                            'item-' +
                            Date.now() +
                            '-' +
                            Math.random()
                                .toString(36)
                                .substring(2),
                    };

                    this.items.push(item);

                    this.calculateItem(item);

                    this.closeItemModal();
                },

                selectCombo(combo) {
                    const existing =
                        this.items.find(item =>
                            item.tipo === 'servicio_combo' &&
                            Number(item.id) === Number(combo.id)
                        );

                    if (existing) {
                        existing.cantidad =
                            (Number(existing.cantidad) || 0) + 1;

                        existing.precio_unitario =
                            Number(combo.precio_venta) || 0;

                        this.calculateItem(existing);
                        this.closeItemModal();

                        return;
                    }

                    const price =
                        Number(combo.precio_venta) || 0;

                    const item = {
                        tipo: 'servicio_combo',
                        id: combo.id,
                        nombre: combo.nombre,
                        descripcion: combo.descripcion || '',
                        cantidad: 1,
                        precio_unitario: price,
                        descuento: 0,
                        total: price,
                        _key:
                            'item-' +
                            Date.now() +
                            '-' +
                            Math.random()
                                .toString(36)
                                .substring(2),
                    };

                    this.items.push(item);

                    this.calculateItem(item);

                    this.closeItemModal();
                },

                removeItem(index) {
                    this.items.splice(index, 1);

                    this.calculateTotals();
                },

                addHidden(container, name, value) {
                    const input =
                        document.createElement('input');

                    input.type = 'hidden';
                    input.name = name;
                    input.value = value ?? '';

                    container.appendChild(input);
                },

                prepareSubmit(event) {
                    if (!this.customerId) {
                        event.preventDefault();

                        alert(
                            'Selecciona un cliente antes de guardar la cotización.'
                        );

                        return;
                    }

                    if (!this.items.length) {
                        event.preventDefault();

                        alert(
                            'Agrega al menos un concepto a la cotización.'
                        );

                        return;
                    }

                    for (const item of this.items) {
                        if (
                            !item.tipo ||
                            !item.id
                        ) {
                            event.preventDefault();

                            alert(
                                'Hay un concepto inválido en la cotización.'
                            );

                            return;
                        }

                        if (
                            Number(item.cantidad) <= 0
                        ) {
                            event.preventDefault();

                            alert(
                                'La cantidad debe ser mayor a cero.'
                            );

                            return;
                        }
                    }

                    const container =
                        document.getElementById(
                            'quotation-hidden-inputs'
                        );

                    container.innerHTML = '';

                    this.items.forEach(
                        (item, index) => {

                            this.addHidden(
                                container,
                                `items[${index}][tipo]`,
                                item.tipo
                            );

                            this.addHidden(
                                container,
                                `items[${index}][id]`,
                                item.id
                            );

                            this.addHidden(
                                container,
                                `items[${index}][cantidad]`,
                                item.cantidad
                            );

                            this.addHidden(
                                container,
                                `items[${index}][descuento]`,
                                item.descuento
                            );
                        }
                    );
                }
            };
        }
    </script>
</x-app-layout>