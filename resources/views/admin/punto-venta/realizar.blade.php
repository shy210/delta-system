
<x-app-layout>

    @php

        $sucursalId = (int) session('sucursal_activa_id');

        /*
        |--------------------------------------------------------------------------
        | DATOS DE LA VISTA
        |--------------------------------------------------------------------------
        */

        $cajasView = collect($cajas ?? $boxes ?? [])
            ->filter(function ($caja) use ($sucursalId) {
                return (int) ($caja->sucursal_id ?? $sucursalId) === $sucursalId;
            })
            ->values();

        $clientesView = collect(
            $clientes
            ?? $customers
            ?? $clientesSucursal
            ?? $customersBranch
            ?? []
        )
            ->filter(function ($cliente) use ($sucursalId) {
                return (int) ($cliente->branch_id ?? $sucursalId) === $sucursalId;
            })
            ->values();

        $productosView = collect(
            $productos
            ?? $products
            ?? $productosSucursal
            ?? $productsBranch
            ?? []
        )
            ->filter(function ($producto) use ($sucursalId) {
                return (int) ($producto->sucursal_id ?? $sucursalId) === $sucursalId;
            })
            ->values();

        $serviciosView = collect(
            $servicios
            ?? $services
            ?? []
        );

        $combosView = collect(
            $combos
            ?? $serviceCombos
            ?? []
        )
            ->filter(function ($combo) use ($sucursalId) {
                return (int) ($combo->sucursal_id ?? $sucursalId) === $sucursalId;
            })
            ->values();

        $cotizacionesView = collect(
            $cotizaciones
            ?? $quotations
            ?? []
        )
            ->filter(function ($cotizacion) use ($sucursalId) {
                return (int) ($cotizacion->sucursal_id ?? $sucursalId) === $sucursalId;
            })
            ->values();

        $ventasView = collect(
            $ventas
            ?? $sales
            ?? []
        )
            ->filter(function ($venta) use ($sucursalId) {
                return (int) ($venta->sucursal_id ?? $sucursalId) === $sucursalId;
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | PRODUCTOS
        |--------------------------------------------------------------------------
        */

        $productosJson = $productosView->map(function ($producto) {

            return [
                'id' => $producto->id,

                'nombre' => $producto->nombre ?? '',

                'codigo' => $producto->codigo ?? '',

                'sku' => $producto->sku ?? '',

                'stock' => (float) (
                    $producto->stock
                    ?? $producto->existencia
                    ?? 0
                ),

                'precio' => (float) (
                    $producto->precio_publico
                    ?? $producto->precio
                    ?? 0
                ),

                'publico' => (float) (
                    $producto->precio_publico
                    ?? $producto->precio
                    ?? 0
                ),

                'tecnico' => (float) (
                    $producto->precio_tecnicos
                    ?? $producto->precio_tecnico
                    ?? 0
                ),

                'precio_1' => (float) ($producto->precio_1 ?? 0),
                'precio_2' => (float) ($producto->precio_2 ?? 0),
                'precio_3' => (float) ($producto->precio_3 ?? 0),
                'precio_4' => (float) ($producto->precio_4 ?? 0),
                'precio_5' => (float) ($producto->precio_5 ?? 0),

                'costo_compra' => (float) (
                    $producto->costo_compra
                    ?? 0
                ),
            ];

        })->values();

        /*
        |--------------------------------------------------------------------------
        | CLIENTES
        |--------------------------------------------------------------------------
        */

        $clientesJson = $clientesView->map(function ($cliente) {

            $nombreCompleto = trim(
                ($cliente->nombre ?? '') . ' ' .
                ($cliente->apellido_paterno ?? '') . ' ' .
                ($cliente->apellido_materno ?? '')
            );

            return [
                'id' => $cliente->id,

                'nombre' => $nombreCompleto !== ''
                    ? $nombreCompleto
                    : 'Cliente #' . $cliente->id,

                'telefono' => $cliente->telefono ?? '',

                'whatsapp' => $cliente->whatsapp ?? '',

                'correo' => $cliente->correo ?? '',

                'tipo_precio' =>
                    $cliente->precio
                    ?? $cliente->tipo_precio
                    ?? 'publico',
            ];

        })->values();

        /*
        |--------------------------------------------------------------------------
        | SERVICIOS
        |--------------------------------------------------------------------------
        */

        $serviciosJson = $serviciosView->map(function ($servicio) {

            return [
                'id' => $servicio->id,

                'nombre' => $servicio->nombre ?? '',

                'descripcion' => $servicio->descripcion ?? '',

                'tipo' => $servicio->tipo ?? '',

                'marca' => $servicio->marca ?? '',

                'modelo' => $servicio->modelo ?? '',

                'precio' => (float) (
                    $servicio->precio
                    ?? 0
                ),
            ];

        })->values();

        /*
        |--------------------------------------------------------------------------
        | COMBOS
        |--------------------------------------------------------------------------
        */

        $combosJson = $combosView->map(function ($combo) {

            return [
                'id' => $combo->id,

                'nombre' =>
                    $combo->nombre
                    ?? $combo->name
                    ?? 'Combo',

                'codigo' =>
                    $combo->codigo
                    ?? '',

                'precio' => (float) (
                    $combo->precio_venta
                    ?? $combo->precio
                    ?? $combo->price
                    ?? 0
                ),
            ];

        })->values();

        /*
        |--------------------------------------------------------------------------
        | COTIZACIONES
        |--------------------------------------------------------------------------
        */

        $cotizacionesJson = $cotizacionesView->map(function ($cotizacion) {

            $cliente =
                $cotizacion->cliente
                ?? $cotizacion->customer
                ?? null;

            $nombreCliente = $cliente
                ? trim(
                    ($cliente->nombre ?? '') . ' ' .
                    ($cliente->apellido_paterno ?? '') . ' ' .
                    ($cliente->apellido_materno ?? '')
                )
                : 'Sin cliente';

            return [
                'id' => $cotizacion->id,

                'folio' =>
                    $cotizacion->folio
                    ?? ('COT-' . $cotizacion->id),

                'estado' =>
                    $cotizacion->estado
                    ?? '',

                'fecha' =>
                    $cotizacion->fecha_creacion
                    ?? optional($cotizacion->created_at)->format('Y-m-d H:i')
                    ?? '',

                'cliente' =>
                    $nombreCliente !== ''
                        ? $nombreCliente
                        : 'Sin cliente',

                'total' => (float) (
                    $cotizacion->total
                    ?? 0
                ),
            ];

        })->values();

        /*
        |--------------------------------------------------------------------------
        | VENTAS
        |--------------------------------------------------------------------------
        */

        $ventasJson = $ventasView->map(function ($venta) {

            return [
                'id' => $venta->id,

                'folio' =>
                    $venta->folio
                    ?? ('V-' . $venta->id),

                'total' => (float) (
                    $venta->total
                    ?? 0
                ),

                'fecha' =>
                    optional($venta->created_at)
                        ->format('Y-m-d H:i')
                    ?? '',
            ];

        })->values();

    @endphp


    <div
        x-data="puntoVenta()"
        x-init="init()"
        class="min-h-screen bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-white"
    >

        {{-- ================================================================
             CONTENIDO PRINCIPAL
        ================================================================= --}}

        <div class="mx-auto w-full max-w-[1700px] px-3 py-4 sm:px-5 lg:px-7 lg:py-7">

            {{-- ENCABEZADO --}}

            <div class="mb-6 flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">

                <div class="min-w-0">

                    <div class="flex items-center gap-3">

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-cyan-100 text-cyan-700 dark:bg-cyan-950/50 dark:text-cyan-300">

                            <svg
                                class="h-5 w-5"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <path d="M4 4h16v16H4z"/>
                                <path d="M8 8h8"/>
                                <path d="M8 12h8"/>
                                <path d="M8 16h5"/>
                            </svg>

                        </div>

                        <div class="min-w-0">

                            <h1 class="truncate text-2xl font-black tracking-tight sm:text-3xl">
                                Realizar venta
                            </h1>

                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                Registra productos, servicios, combos y ventas de esta sucursal.
                            </p>

                        </div>

                    </div>

                </div>


                <div class="flex flex-wrap items-center gap-2">

                    <div class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-bold dark:border-slate-800 dark:bg-slate-900">

                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>

                        <span
                            x-text="selectedBoxName || 'Sin caja'"
                        ></span>

                    </div>

                </div>

            </div>


            {{-- ============================================================
                 GRID PRINCIPAL
            ============================================================= --}}

            <div class="grid min-w-0 gap-5 xl:grid-cols-[minmax(0,1fr)_380px]">


                {{-- ========================================================
                     COLUMNA IZQUIERDA
                ========================================================= --}}

                <div class="min-w-0 space-y-5">


                    {{-- CLIENTE --}}

                    <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">

                        <div class="border-b border-slate-100 px-5 py-4 dark:border-slate-800">

                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                                <div>

                                    <h2 class="font-black">
                                        Cliente
                                    </h2>

                                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                        Selecciona el cliente de la venta.
                                    </p>

                                </div>

                                <button
                                    type="button"
                                    @click="openModal('cliente')"
                                    class="inline-flex min-h-10 items-center justify-center gap-2 rounded-xl border border-slate-200 px-4 py-2 text-sm font-bold transition hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800"
                                >

                                    <svg
                                        class="h-4 w-4"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                    >
                                        <path d="M12 5v14"/>
                                        <path d="M5 12h14"/>
                                    </svg>

                                    Agregar cliente

                                </button>

                            </div>

                        </div>


                        <div class="p-5">

                            <div class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_280px]">

                                <div>

                                    <label class="form-label">
                                        Cliente
                                    </label>

                                    <select
                                        x-model="selectedCustomerId"
                                        @change="selectCustomer()"
                                        class="form-input"
                                    >

                                        <option value="">
                                            Público general
                                        </option>

                                        @foreach($clientesView as $cliente)

                                            @php
                                                $nombreCliente = trim(
                                                    ($cliente->nombre ?? '') . ' ' .
                                                    ($cliente->apellido_paterno ?? '') . ' ' .
                                                    ($cliente->apellido_materno ?? '')
                                                );
                                            @endphp

                                            <option value="{{ $cliente->id }}">
                                                {{ $nombreCliente ?: 'Cliente #' . $cliente->id }}
                                            </option>

                                        @endforeach

                                    </select>

                                    <p
                                        x-show="customers.length === 0"
                                        class="mt-2 text-xs text-amber-600 dark:text-amber-400"
                                    >
                                        No hay clientes registrados en esta sucursal.
                                    </p>

                                </div>


                                <div>

                                    <label class="form-label">
                                        Tipo de precio
                                    </label>

                                    <select
                                        x-model="priceType"
                                        @change="setPriceType(priceType)"
                                        class="form-input"
                                    >

                                        <option value="publico">
                                            Público
                                        </option>

                                        <option value="tecnico">
                                            Técnico
                                        </option>

                                        <option value="1">
                                            Precio 1
                                        </option>

                                        <option value="2">
                                            Precio 2
                                        </option>

                                        <option value="3">
                                            Precio 3
                                        </option>

                                        <option value="4">
                                            Precio 4
                                        </option>

                                        <option value="5">
                                            Precio 5
                                        </option>

                                    </select>

                                </div>

                            </div>


                            <div
                                x-show="selectedCustomer"
                                x-cloak
                                class="mt-4 rounded-2xl bg-slate-50 p-4 dark:bg-slate-950"
                            >

                                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">

                                    <div class="min-w-0">

                                        <p
                                            class="truncate font-black"
                                            x-text="selectedCustomer?.nombre"
                                        ></p>

                                        <p
                                            class="mt-1 text-xs text-slate-500 dark:text-slate-400"
                                            x-text="selectedCustomer?.telefono || 'Sin teléfono registrado'"
                                        ></p>

                                    </div>

                                    <span
                                        class="inline-flex w-fit rounded-full bg-cyan-100 px-3 py-1 text-xs font-black text-cyan-700 dark:bg-cyan-950/50 dark:text-cyan-300"
                                        x-text="priceTypeLabel()"
                                    ></span>

                                </div>

                            </div>

                        </div>

                    </section>


                    {{-- PRODUCTOS --}}

                    <section class="overflow-visible rounded-3xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">

                        <div class="border-b border-slate-100 px-5 py-4 dark:border-slate-800">

                            <h2 class="font-black">
                                Productos
                            </h2>

                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                Busca por nombre, código o SKU.
                            </p>

                        </div>


                        <div class="p-5">

                            <div class="relative">

                                <div class="relative">

                                    <input
                                        x-model="productSearch"
                                        @focus="productSearchOpen = true"
                                        @input="productSearchOpen = true"
                                        @keydown.escape="productSearchOpen = false"
                                        type="search"
                                        class="form-input pr-11"
                                        placeholder="Buscar producto..."
                                        autocomplete="off"
                                    >

                                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center">

                                        <svg
                                            class="h-5 w-5 text-slate-400"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                        >
                                            <circle cx="11" cy="11" r="7"/>
                                            <path d="m20 20-4-4"/>
                                        </svg>

                                    </div>

                                </div>


                                {{-- RESULTADOS --}}

                                <div
                                    x-show="productSearchOpen && filteredProducts.length > 0"
                                    x-cloak
                                    class="absolute left-0 right-0 z-40 mt-2 max-h-80 overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-2xl dark:border-slate-700 dark:bg-slate-900"
                                >

                                    <template
                                        x-for="product in filteredProducts"
                                        :key="product.id"
                                    >

                                        <button
                                            type="button"
                                            @click="addProduct(product)"
                                            class="flex w-full min-w-0 items-center justify-between gap-4 border-b border-slate-100 px-4 py-4 text-left transition last:border-0 hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800"
                                        >

                                            <div class="min-w-0">

                                                <p
                                                    class="truncate font-bold"
                                                    x-text="product.nombre"
                                                ></p>

                                                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">

                                                    <span x-text="product.codigo || 'Sin código'"></span>

                                                    <span class="mx-1">·</span>

                                                    Stock:
                                                    <span x-text="product.stock"></span>

                                                </p>

                                            </div>


                                            <div class="shrink-0 text-right">

                                                <p
                                                    class="font-black text-cyan-700 dark:text-cyan-300"
                                                    x-text="money(productPrice(product))"
                                                ></p>

                                                <p class="mt-1 text-[11px] text-slate-400">
                                                    Agregar
                                                </p>

                                            </div>

                                        </button>

                                    </template>

                                </div>

                            </div>


                            <div
                                x-show="productSearch.length > 0 && filteredProducts.length === 0"
                                x-cloak
                                class="mt-3 rounded-2xl border border-dashed border-slate-300 px-5 py-8 text-center dark:border-slate-700"
                            >

                                <p class="font-bold">
                                    No se encontraron productos
                                </p>

                                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                    Prueba con otro nombre, código o SKU.
                                </p>

                            </div>

                        </div>

                    </section>


                    {{-- CARRITO --}}

                    <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">

                        <div class="border-b border-slate-100 px-5 py-4 dark:border-slate-800">

                            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">

                                <div>

                                    <h2 class="font-black">
                                        Venta actual
                                    </h2>

                                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                        Productos y conceptos agregados.
                                    </p>

                                </div>

                                <span
                                    class="text-sm font-bold text-slate-500"
                                    x-text="cart.length + (cart.length === 1 ? ' artículo' : ' artículos')"
                                ></span>

                            </div>

                        </div>


                        <div class="overflow-x-auto">

                            <table class="min-w-[760px] w-full text-sm">

                                <thead class="bg-slate-50 dark:bg-slate-950">

                                    <tr>

                                        <th class="px-5 py-3 text-left">
                                            Producto
                                        </th>

                                        <th class="px-4 py-3 text-center">
                                            Cantidad
                                        </th>

                                        <th class="px-4 py-3 text-right">
                                            Precio
                                        </th>

                                        <th class="px-4 py-3 text-right">
                                            Descuento
                                        </th>

                                        <th class="px-4 py-3 text-right">
                                            Subtotal
                                        </th>

                                        <th class="px-5 py-3 text-right">
                                            Acción
                                        </th>

                                    </tr>

                                </thead>


                                <tbody>

                                    <template
                                        x-for="(item, index) in cart"
                                        :key="item.key"
                                    >

                                        <tr class="border-t border-slate-100 dark:border-slate-800">

                                            <td class="px-5 py-4">

                                                <p
                                                    class="font-bold"
                                                    x-text="item.nombre"
                                                ></p>

                                                <p
                                                    class="mt-1 text-xs text-slate-500"
                                                    x-text="item.codigo || item.sku || item.tipo"
                                                ></p>

                                            </td>


                                            <td class="px-4 py-4">

                                                <div class="flex items-center justify-center gap-2">

                                                    <button
                                                        type="button"
                                                        @click="changeQuantity(index, -1)"
                                                        class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 dark:border-slate-700"
                                                    >
                                                        −
                                                    </button>

                                                    <input
                                                        type="number"
                                                        min="1"
                                                        :max="item.tipo === 'producto' ? productStock(item.id) : null"
                                                        x-model.number="item.cantidad"
                                                        @change="normalizeQuantity(index)"
                                                        class="h-9 w-16 rounded-lg border border-slate-200 bg-white text-center text-sm font-bold dark:border-slate-700 dark:bg-slate-950"
                                                    >

                                                    <button
                                                        type="button"
                                                        @click="changeQuantity(index, 1)"
                                                        class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 dark:border-slate-700"
                                                    >
                                                        +
                                                    </button>

                                                </div>

                                            </td>


                                            <td
                                                class="px-4 py-4 text-right font-semibold"
                                                x-text="money(item.precio)"
                                            ></td>


                                            <td class="px-4 py-4">

                                                <input
                                                    type="number"
                                                    min="0"
                                                    step="0.01"
                                                    x-model.number="item.descuento"
                                                    @input="calculate()"
                                                    class="h-9 w-24 rounded-lg border border-slate-200 bg-white px-2 text-right text-sm dark:border-slate-700 dark:bg-slate-950"
                                                >

                                            </td>


                                            <td
                                                class="px-4 py-4 text-right font-black"
                                                x-text="money(itemTotal(item))"
                                            ></td>


                                            <td class="px-5 py-4 text-right">

                                                <button
                                                    type="button"
                                                    @click="removeProduct(index)"
                                                    class="rounded-lg p-2 text-red-600 transition hover:bg-red-50 dark:hover:bg-red-950/30"
                                                    title="Eliminar"
                                                >

                                                    <svg
                                                        class="h-5 w-5"
                                                        viewBox="0 0 24 24"
                                                        fill="none"
                                                        stroke="currentColor"
                                                        stroke-width="1.8"
                                                    >
                                                        <path d="M4 7h16"/>
                                                        <path d="M10 11v6"/>
                                                        <path d="M14 11v6"/>
                                                        <path d="M6 7l1 13h10l1-13"/>
                                                        <path d="M9 7V4h6v3"/>
                                                    </svg>

                                                </button>

                                            </td>

                                        </tr>

                                    </template>


                                    <tr x-show="cart.length === 0">

                                        <td
                                            colspan="6"
                                            class="px-5 py-14 text-center"
                                        >

                                            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-slate-800">

                                                <svg
                                                    class="h-6 w-6"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="1.8"
                                                >
                                                    <path d="M6 8h12l1 12H5L6 8Z"/>
                                                    <path d="M9 8a3 3 0 0 1 6 0"/>
                                                </svg>

                                            </div>

                                            <p class="mt-4 font-bold">
                                                No hay productos en la venta
                                            </p>

                                            <p class="mt-1 text-sm text-slate-500">
                                                Busca un producto arriba para comenzar.
                                            </p>

                                        </td>

                                    </tr>

                                </tbody>

                            </table>

                        </div>

                    </section>


                    {{-- TIPO DE VENTA --}}

                    <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">

                        <div class="mb-4">

                            <h2 class="font-black">
                                Tipo de venta
                            </h2>

                            <p class="mt-1 text-xs text-slate-500">
                                Define cómo se registrará la operación.
                            </p>

                        </div>


                        <div class="grid gap-3 sm:grid-cols-2">

                            <button
                                type="button"
                                @click="saleType = 'contado'"
                                :class="saleType === 'contado'
                                    ? 'border-cyan-500 bg-cyan-50 text-cyan-800 dark:border-cyan-500 dark:bg-cyan-950/30 dark:text-cyan-300'
                                    : 'border-slate-200 dark:border-slate-700'"
                                class="rounded-2xl border p-4 text-left transition"
                            >

                                <p class="font-black">
                                    Contado
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    El cliente paga la venta.
                                </p>

                            </button>


                            <button
                                type="button"
                                @click="saleType = 'credito'"
                                :class="saleType === 'credito'
                                    ? 'border-cyan-500 bg-cyan-50 text-cyan-800 dark:border-cyan-500 dark:bg-cyan-950/30 dark:text-cyan-300'
                                    : 'border-slate-200 dark:border-slate-700'"
                                class="rounded-2xl border p-4 text-left transition"
                            >

                                <p class="font-black">
                                    Crédito
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Genera saldo pendiente para el cliente.
                                </p>

                            </button>

                        </div>

                    </section>

                </div>


                {{-- ========================================================
                     COLUMNA DERECHA
                ========================================================= --}}

                <aside class="min-w-0 space-y-5 xl:sticky xl:top-5 xl:self-start">


                    {{-- RESUMEN --}}

                    <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">

                        <h2 class="font-black">
                            Resumen
                        </h2>


                        <div class="mt-5 space-y-2">

                            <div class="summary-row">

                                <span>
                                    Subtotal
                                </span>

                                <strong x-text="money(subtotal)"></strong>

                            </div>


                            <div class="summary-row">

                                <span>
                                    Descuento
                                </span>

                                <strong x-text="money(discountTotal)"></strong>

                            </div>


                            <div class="mt-3 flex items-center justify-between rounded-2xl bg-slate-950 p-5 text-white dark:bg-white dark:text-slate-950">

                                <span class="font-bold">
                                    Total
                                </span>

                                <strong
                                    class="text-2xl font-black"
                                    x-text="money(total)"
                                ></strong>

                            </div>

                        </div>


                        <button
                            type="button"
                            @click="realizarVenta()"
                            :disabled="cart.length === 0 || (saleType === 'credito' && !selectedCustomerId) || !cashSessionId"
                            class="mt-5 flex min-h-12 w-full items-center justify-center gap-2 rounded-2xl bg-cyan-600 px-5 py-3 text-sm font-black text-white transition hover:bg-cyan-700 disabled:cursor-not-allowed disabled:opacity-40"
                        >

                            <svg
                                class="h-5 w-5"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <path d="M5 12.5 9.5 17 19 7.5"/>
                            </svg>

                            Realizar venta

                        </button>

                    </section>


                    {{-- CAJA --}}

                    <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">

                        <div class="flex items-center justify-between gap-3">

                            <div>

                                <h2 class="font-black">
                                    Caja
                                </h2>

                                <p
                                    class="mt-1 text-xs text-slate-500"
                                    x-text="selectedBoxName || 'Sin caja seleccionada'"
                                ></p>

                            </div>

                            <button
                                type="button"
                                @click="modal = 'seleccionarCaja'"
                                class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-bold dark:border-slate-700"
                            >
                                Cambiar
                            </button>

                        </div>


                        <div class="mt-4 rounded-2xl bg-slate-50 p-4 dark:bg-slate-950">

                            <p class="text-xs font-bold uppercase tracking-wide text-slate-400">
                                Efectivo disponible
                            </p>

                            <p
                                class="mt-2 text-2xl font-black"
                                x-text="money(cashBalance)"
                            ></p>

                        </div>

                    </section>


                    {{-- ACCIONES --}}

                    <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">

                        <h2 class="font-black">
                            Acciones
                        </h2>

                        <div class="mt-4 grid grid-cols-2 gap-3">

                            <button
                                type="button"
                                @click="openModal('cotizacion')"
                                class="action-card"
                            >
                                <span class="action-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M5 3h14v18H5z"/>
                                        <path d="M8 7h8M8 11h8M8 15h5"/>
                                    </svg>
                                </span>
                                Buscar cotización
                            </button>


                            <button
                                type="button"
                                @click="openModal('combo')"
                                class="action-card"
                            >
                                <span class="action-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M4 7h16"/>
                                        <path d="M4 12h16"/>
                                        <path d="M4 17h16"/>
                                    </svg>
                                </span>
                                Buscar combo
                            </button>


                            <button
                                type="button"
                                @click="openModal('efectivo')"
                                class="action-card"
                            >
                                <span class="action-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M12 3v18"/>
                                        <path d="M17 7H9.5a3 3 0 000 6H14.5a3 3 0 010 6H7"/>
                                    </svg>
                                </span>
                                Ingresar efectivo
                            </button>


                            <button
                                type="button"
                                @click="openModal('retiro')"
                                class="action-card"
                            >
                                <span class="action-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M12 21V3"/>
                                        <path d="m7 8 5-5 5 5"/>
                                    </svg>
                                </span>
                                Retirar efectivo
                            </button>


                            <button
                                type="button"
                                @click="openModal('ventaRapida')"
                                class="action-card"
                            >
                                <span class="action-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M12 3v18"/>
                                        <path d="M17 7H9.5a3 3 0 000 6H14.5a3 3 0 010 6H7"/>
                                    </svg>
                                </span>
                                Venta rápida
                            </button>


                            <button
                                type="button"
                                @click="openModal('corte')"
                                class="action-card"
                            >
                                <span class="action-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M4 4h16v16H4z"/>
                                        <path d="M8 8h8M8 12h8M8 16h5"/>
                                    </svg>
                                </span>
                                Corte de caja
                            </button>


                            <button
                                type="button"
                                @click="openModal('abono')"
                                class="action-card"
                            >
                                <span class="action-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path d="M12 7v10M8.5 10h5a2 2 0 010 4h-5"/>
                                    </svg>
                                </span>
                                Registrar abono
                            </button>


                            <button
                                type="button"
                                @click="openModal('encargo')"
                                class="action-card"
                            >
                                <span class="action-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M5 4h14v16H5z"/>
                                        <path d="M8 8h8M8 12h8M8 16h5"/>
                                    </svg>
                                </span>
                                Nuevo encargo
                            </button>


                            <button
                                type="button"
                                @click="openModal('apartado')"
                                class="action-card"
                            >
                                <span class="action-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M4 7h16v13H4z"/>
                                        <path d="M8 7V4h8v3"/>
                                    </svg>
                                </span>
                                Nuevo apartado
                            </button>


                            <button
                                type="button"
                                @click="openModal('buscarVenta')"
                                class="action-card"
                            >
                                <span class="action-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <circle cx="11" cy="11" r="7"/>
                                        <path d="m20 20-4-4"/>
                                    </svg>
                                </span>
                                Buscar venta
                            </button>


                            <button
                                type="button"
                                @click="openModal('cancelar')"
                                class="action-card action-danger"
                            >
                                <span class="action-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M6 6l12 12M18 6 6 18"/>
                                    </svg>
                                </span>
                                Cancelar venta
                            </button>


                            <button
                                type="button"
                                @click="openModal('abandonar')"
                                class="action-card action-danger col-span-2"
                            >
                                <span class="action-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M13 20H6a2 2 0 01-2-2V6a2 2 0 012-2h7"/>
                                        <path d="m17 16 4-4-4-4M21 12H9"/>
                                    </svg>
                                </span>
                                Abandonar caja
                            </button>

                        </div>

                    </section>

                </aside>

            </div>

        </div>


        {{-- ================================================================
             MODAL SELECCIONAR CAJA
        ================================================================= --}}

        <div
            x-show="modal === 'seleccionarCaja'"
            x-cloak
            class="modal-backdrop"
        >

            <div class="modal-box max-w-lg">

                <div class="modal-icon bg-cyan-100 text-cyan-700 dark:bg-cyan-950/50 dark:text-cyan-300">

                    <svg
                        class="h-7 w-7"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path d="M4 7h16v13H4z"/>
                        <path d="M7 7V4h10v3"/>
                    </svg>

                </div>

                <h2 class="modal-title">
                    Seleccionar caja
                </h2>

                <p class="modal-description">
                    Antes de continuar, elige la caja con la que trabajarás hoy en esta sucursal.
                </p>


                <div class="mt-6">

                    <label class="form-label">
                        Caja
                    </label>

                    <select
                        x-model="selectedBoxId"
                        class="form-input"
                    >

                        <option value="">
                            Selecciona una caja
                        </option>

                        @foreach($cajasView as $caja)

                            <option value="{{ $caja->id }}">
                                {{ $caja->nombre }}
                            </option>

                        @endforeach

                    </select>

                    @if($cajasView->isEmpty())

                        <p class="mt-3 text-sm text-red-600 dark:text-red-400">
                            No hay cajas registradas para esta sucursal.
                        </p>

                    @endif

                    <p
                        x-show="cashError"
                        x-text="cashError"
                        class="mt-3 text-sm font-bold text-red-600"
                    ></p>

                </div>


                <div class="modal-actions">

                    <a
                        href="{{ route('dashboard') }}"
                        class="secondary-button inline-flex items-center justify-center"
                    >
                        Regresar
                    </a>

                    <button
                        type="button"
                        @click="selectBoxAndContinue()"
                        :disabled="!selectedBoxId"
                        class="primary-button disabled:cursor-not-allowed disabled:opacity-40"
                    >
                        Siguiente
                    </button>

                </div>

            </div>

        </div>


        {{-- ================================================================
             MODAL SALDO INICIAL
        ================================================================= --}}

        <div
            x-show="modal === 'saldoInicial'"
            x-cloak
            class="modal-backdrop"
        >

            <div class="modal-box max-w-lg">

                <div class="modal-icon bg-emerald-100 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300">

                    <svg
                        class="h-7 w-7"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path d="M12 3v18"/>
                        <path d="M17 7H9.5a3 3 0 000 6H14.5a3 3 0 010 6H7"/>
                    </svg>

                </div>

                <h2 class="modal-title">
                    Ingreso de saldo inicial
                </h2>

                <p class="modal-description">
                    Registra el efectivo con el que comenzarás la jornada.
                </p>


                <div class="mt-6 space-y-4">

                    <div class="summary-row">

                        <span>
                            Saldo anterior
                        </span>

                        <strong x-text="money(0)"></strong>

                    </div>


                    <div>

                        <label class="form-label">
                            Monto inicial en efectivo
                        </label>

                        <div class="relative">

                            <span class="currency-symbol">
                                $
                            </span>

                            <input
                                x-model.number="initialBalance"
                                type="number"
                                min="0"
                                step="0.01"
                                class="form-input pl-8"
                                placeholder="0.00"
                            >

                        </div>

                        <p class="mt-2 text-xs leading-5 text-slate-500">
                            Ingresa la cantidad con la que inicias la caja en efectivo.
                            Este monto se sumará al corte final como “Inicio de caja”.
                        </p>

                    </div>


                    <p
                        x-show="cashError"
                        x-text="cashError"
                        class="text-sm font-bold text-red-600"
                    ></p>

                </div>


                <div class="modal-actions">

                    <button
                        type="button"
                        @click="modal = 'seleccionarCaja'"
                        class="secondary-button"
                    >
                        Regresar
                    </button>

                    <button
                        type="button"
                        @click="openCashSession()"
                        class="primary-button"
                    >
                        Abrir caja
                    </button>

                </div>

            </div>

        </div>


        {{-- ================================================================
             MODAL APERTURA EXITOSA
        ================================================================= --}}

        <div
            x-show="modal === 'aperturaExitosa'"
            x-cloak
            class="modal-backdrop"
        >

            <div class="modal-box max-w-lg">

                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300">

                    <svg
                        class="h-8 w-8"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path d="M5 12.5 9.5 17 19 7.5"/>
                    </svg>

                </div>

                <div class="mt-5 text-center">

                    <h2 class="text-2xl font-black">
                        Caja abierta correctamente
                    </h2>

                    <p class="mt-2 text-sm leading-6 text-slate-500 dark:text-slate-400">
                        Te has unido a la
                        <strong
                            class="text-slate-800 dark:text-white"
                            x-text="selectedBoxName"
                        ></strong>
                        con éxito.
                    </p>

                </div>


                <div class="mt-6 space-y-3">

                    <div class="summary-row">

                        <span>
                            Usuario abrió
                        </span>

                        <strong>
                            {{ auth()->user()->name }}
                        </strong>

                    </div>


                    <div class="summary-row">

                        <span>
                            Fecha de apertura
                        </span>

                        <strong
                            x-text="openedAt || '—'"
                        ></strong>

                    </div>

                </div>


                <div class="modal-actions">

                    <button
                        type="button"
                        @click="finishOpening()"
                        class="primary-button w-full sm:w-auto"
                    >
                        Continuar
                    </button>

                </div>

            </div>

        </div>


        {{-- ================================================================
             MODAL CLIENTE
        ================================================================= --}}

        <div
            x-show="modal === 'cliente'"
            x-cloak
            class="modal-backdrop"
        >

            <div class="modal-box max-w-lg">

                <div class="modal-header">

                    <div>

                        <h2 class="modal-title">
                            Agregar cliente
                        </h2>

                        <p class="modal-description">
                            Registra un cliente para utilizarlo en la venta.
                        </p>

                    </div>

                    <button
                        type="button"
                        @click="closeModal()"
                        class="modal-close"
                    >
                        ×
                    </button>

                </div>


                <div class="grid gap-4 sm:grid-cols-2">

                    <div class="sm:col-span-2">

                        <label class="form-label">
                            Nombre *
                        </label>

                        <input
                            x-model="newCustomer.nombre"
                            type="text"
                            class="form-input"
                            placeholder="Nombre del cliente"
                        >

                    </div>


                    <div>

                        <label class="form-label">
                            Teléfono
                        </label>

                        <input
                            x-model="newCustomer.telefono"
                            type="text"
                            class="form-input"
                        >

                    </div>


                    <div>

                        <label class="form-label">
                            WhatsApp
                        </label>

                        <input
                            x-model="newCustomer.whatsapp"
                            type="text"
                            class="form-input"
                        >

                    </div>


                    <div class="sm:col-span-2">

                        <label class="form-label">
                            Correo
                        </label>

                        <input
                            x-model="newCustomer.correo"
                            type="email"
                            class="form-input"
                        >

                    </div>

                </div>


                <p
                    x-show="customerError"
                    x-text="customerError"
                    class="mt-4 text-sm font-bold text-red-600"
                ></p>


                <div class="modal-actions">

                    <button
                        type="button"
                        @click="closeModal()"
                        class="secondary-button"
                    >
                        Cerrar
                    </button>

                    <button
                        type="button"
                        @click="saveCustomer()"
                        class="primary-button"
                    >
                        Guardar cliente
                    </button>

                </div>

            </div>

        </div>


        {{-- ================================================================
             MODAL COTIZACIONES
        ================================================================= --}}

        <div
            x-show="modal === 'cotizacion'"
            x-cloak
            class="modal-backdrop"
        >

            <div class="modal-box max-w-3xl">

                <div class="modal-header">

                    <div>

                        <h2 class="modal-title">
                            Buscar cotización
                        </h2>

                        <p class="modal-description">
                            Consulta cotizaciones de esta sucursal.
                        </p>

                    </div>

                    <button
                        type="button"
                        @click="closeModal()"
                        class="modal-close"
                    >
                        ×
                    </button>

                </div>


                <input
                    x-model="quotationSearch"
                    type="search"
                    class="form-input"
                    placeholder="Buscar por folio o cliente..."
                >


                <div class="mt-5 max-h-96 overflow-y-auto">

                    <template
                        x-for="quotation in filteredQuotations"
                        :key="quotation.id"
                    >

                        <button
                            type="button"
                            @click="loadQuotation(quotation.id)"
                            class="mb-2 flex w-full items-center justify-between gap-4 rounded-2xl border border-slate-200 p-4 text-left transition hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800"
                        >

                            <div class="min-w-0">

                                <p
                                    class="font-black"
                                    x-text="quotation.folio"
                                ></p>

                                <p
                                    class="mt-1 truncate text-xs text-slate-500"
                                    x-text="quotation.cliente"
                                ></p>

                            </div>

                            <strong
                                class="shrink-0"
                                x-text="money(quotation.total)"
                            ></strong>

                        </button>

                    </template>


                    <div
                        x-show="filteredQuotations.length === 0"
                        class="rounded-2xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500 dark:border-slate-700"
                    >
                        No hay cotizaciones disponibles.
                    </div>

                </div>

            </div>

        </div>


        {{-- ================================================================
             MODAL COMBOS
        ================================================================= --}}

        <div
            x-show="modal === 'combo'"
            x-cloak
            class="modal-backdrop"
        >

            <div class="modal-box max-w-3xl">

                <div class="modal-header">

                    <div>

                        <h2 class="modal-title">
                            Buscar combo
                        </h2>

                        <p class="modal-description">
                            Agrega un servicio combo a la venta.
                        </p>

                    </div>

                    <button
                        type="button"
                        @click="closeModal()"
                        class="modal-close"
                    >
                        ×
                    </button>

                </div>


                <input
                    x-model="comboSearch"
                    type="search"
                    class="form-input"
                    placeholder="Buscar combo..."
                >


                <div class="mt-5 grid gap-3 sm:grid-cols-2">

                    <template
                        x-for="combo in filteredCombos"
                        :key="combo.id"
                    >

                        <button
                            type="button"
                            @click="addCombo(combo.id)"
                            class="rounded-2xl border border-slate-200 p-4 text-left transition hover:border-cyan-400 hover:bg-cyan-50 dark:border-slate-700 dark:hover:bg-cyan-950/20"
                        >

                            <div class="flex items-center justify-between gap-3">

                                <div class="min-w-0">

                                    <p
                                        class="truncate font-black"
                                        x-text="combo.nombre"
                                    ></p>

                                    <p
                                        class="mt-1 text-xs text-slate-500"
                                        x-text="combo.codigo || 'Sin código'"
                                    ></p>

                                </div>

                                <strong
                                    class="shrink-0 text-cyan-700 dark:text-cyan-300"
                                    x-text="money(combo.precio)"
                                ></strong>

                            </div>

                        </button>

                    </template>

                </div>


                <div
                    x-show="filteredCombos.length === 0"
                    class="mt-5 rounded-2xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500 dark:border-slate-700"
                >
                    No hay combos disponibles.
                </div>

            </div>

        </div>


        {{-- ================================================================
             MODAL EFECTIVO
        ================================================================= --}}

        <div
            x-show="modal === 'efectivo'"
            x-cloak
            class="modal-backdrop"
        >

            <div class="modal-box max-w-md">

                <h2 class="modal-title">
                    Ingresar efectivo
                </h2>

                <p class="modal-description">
                    Registra un ingreso adicional en la caja.
                </p>


                <div class="mt-6">

                    <label class="form-label">
                        Monto
                    </label>

                    <input
                        x-model.number="cashIn"
                        type="number"
                        min="0"
                        step="0.01"
                        class="form-input"
                        placeholder="0.00"
                    >

                </div>


                <div class="modal-actions">

                    <button
                        type="button"
                        @click="closeModal()"
                        class="secondary-button"
                    >
                        Cerrar
                    </button>

                    <button
                        type="button"
                        @click="registerCashIn()"
                        class="primary-button"
                    >
                        Registrar ingreso
                    </button>

                </div>

            </div>

        </div>


        {{-- ================================================================
             MODAL RETIRO
        ================================================================= --}}

        <div
            x-show="modal === 'retiro'"
            x-cloak
            class="modal-backdrop"
        >

            <div class="modal-box max-w-md">

                <h2 class="modal-title">
                    Retirar efectivo
                </h2>

                <p class="modal-description">
                    Registra una salida de efectivo de la caja.
                </p>


                <div class="mt-6">

                    <label class="form-label">
                        Monto
                    </label>

                    <input
                        x-model.number="cashOut"
                        type="number"
                        min="0"
                        step="0.01"
                        class="form-input"
                        placeholder="0.00"
                    >

                </div>


                <div class="modal-actions">

                    <button
                        type="button"
                        @click="closeModal()"
                        class="secondary-button"
                    >
                        Cerrar
                    </button>

                    <button
                        type="button"
                        @click="registerCashOut()"
                        class="danger-button"
                    >
                        Registrar retiro
                    </button>

                </div>

            </div>

        </div>


        {{-- ================================================================
             MODAL VENTA RÁPIDA
        ================================================================= --}}

        <div
            x-show="modal === 'ventaRapida'"
            x-cloak
            class="modal-backdrop"
        >

            <div class="modal-box max-w-lg">

                <h2 class="modal-title">
                    Venta rápida
                </h2>

                <p class="modal-description">
                    Registra un concepto que no proviene del inventario.
                </p>


                <div class="mt-6 space-y-4">

                    <div>

                        <label class="form-label">
                            Descripción
                        </label>

                        <input
                            x-model="quickSale.descripcion"
                            type="text"
                            class="form-input"
                            placeholder="Descripción del concepto"
                        >

                    </div>


                    <div class="grid gap-4 sm:grid-cols-2">

                        <div>

                            <label class="form-label">
                                Precio venta
                            </label>

                            <input
                                x-model.number="quickSale.precioVenta"
                                type="number"
                                min="0"
                                step="0.01"
                                class="form-input"
                            >

                        </div>


                        <div>

                            <label class="form-label">
                                Costo
                            </label>

                            <input
                                x-model.number="quickSale.precioCompra"
                                type="number"
                                min="0"
                                step="0.01"
                                class="form-input"
                            >

                        </div>

                    </div>

                </div>


                <div class="modal-actions">

                    <button
                        type="button"
                        @click="closeModal()"
                        class="secondary-button"
                    >
                        Cerrar
                    </button>

                    <button
                        type="button"
                        @click="addQuickSale()"
                        class="primary-button"
                    >
                        Agregar
                    </button>

                </div>

            </div>

        </div>


        {{-- ================================================================
             MODAL CORTE
        ================================================================= --}}

        <div
            x-show="modal === 'corte'"
            x-cloak
            class="modal-backdrop"
        >

            <div class="modal-box max-w-3xl">

                <div class="modal-header">

                    <div>

                        <h2 class="modal-title">
                            Corte de caja
                        </h2>

                        <p class="modal-description">
                            Revisa el efectivo disponible antes de cerrar.
                        </p>

                    </div>

                    <button
                        type="button"
                        @click="closeModal()"
                        class="modal-close"
                    >
                        ×
                    </button>

                </div>


                <div class="overflow-x-auto rounded-2xl border border-slate-200 dark:border-slate-800">

                    <table class="min-w-[600px] w-full text-sm">

                        <thead class="bg-slate-50 dark:bg-slate-950">

                            <tr>

                                <th class="px-4 py-3 text-left">
                                    Concepto
                                </th>

                                <th class="px-4 py-3 text-right">
                                    Esperado
                                </th>

                                <th class="px-4 py-3 text-right">
                                    Contado
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            <template
                                x-for="row in cashCutRows"
                                :key="row.nombre"
                            >

                                <tr class="border-t border-slate-100 dark:border-slate-800">

                                    <td
                                        class="px-4 py-3 font-semibold"
                                        x-text="row.nombre"
                                    ></td>

                                    <td
                                        class="px-4 py-3 text-right"
                                        x-text="money(row.esperado)"
                                    ></td>

                                    <td class="px-4 py-3">

                                        <input
                                            x-model.number="row.manual"
                                            type="number"
                                            min="0"
                                            step="0.01"
                                            class="form-input text-right"
                                        >

                                    </td>

                                </tr>

                            </template>

                        </tbody>

                    </table>

                </div>


                <div class="modal-actions">

                    <button
                        type="button"
                        @click="closeModal()"
                        class="secondary-button"
                    >
                        Cerrar
                    </button>

                    <button
                        type="button"
                        @click="saveCashCut()"
                        class="primary-button"
                    >
                        Preparar corte
                    </button>

                </div>

            </div>

        </div>


        {{-- ================================================================
             MODAL ABONO
        ================================================================= --}}

        <div
            x-show="modal === 'abono'"
            x-cloak
            class="modal-backdrop"
        >

            <div class="modal-box max-w-2xl">

                <div class="modal-header">

                    <div>

                        <h2 class="modal-title">
                            Registrar abono
                        </h2>

                        <p class="modal-description">
                            Registra un pago de crédito o servicio.
                        </p>

                    </div>

                    <button
                        type="button"
                        @click="closeModal()"
                        class="modal-close"
                    >
                        ×
                    </button>

                </div>


                <div class="grid gap-4 sm:grid-cols-2">

                    <div>

                        <label class="form-label">
                            Cliente
                        </label>

                        <select
                            x-model="paymentCustomerId"
                            class="form-input"
                        >

                            <option value="">
                                Selecciona un cliente
                            </option>

                            @foreach($clientesView as $cliente)

                                @php
                                    $nombreAbono = trim(
                                        ($cliente->nombre ?? '') . ' ' .
                                        ($cliente->apellido_paterno ?? '') . ' ' .
                                        ($cliente->apellido_materno ?? '')
                                    );
                                @endphp

                                <option value="{{ $cliente->id }}">
                                    {{ $nombreAbono ?: 'Cliente #' . $cliente->id }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    <div>

                        <label class="form-label">
                            Monto del abono
                        </label>

                        <input
                            x-model.number="paymentAmount"
                            type="number"
                            min="0"
                            step="0.01"
                            class="form-input"
                        >

                    </div>

                </div>


                <div class="mt-5 rounded-2xl border border-dashed border-slate-300 p-5 text-sm text-slate-500 dark:border-slate-700">
                    La selección del crédito o servicio se integrará al módulo de cuentas por cobrar.
                </div>


                <div class="modal-actions">

                    <button
                        type="button"
                        @click="closeModal()"
                        class="secondary-button"
                    >
                        Cerrar
                    </button>

                    <button
                        type="button"
                        @click="registerPayment()"
                        class="primary-button"
                    >
                        Registrar abono
                    </button>

                </div>

            </div>

        </div>


        {{-- ================================================================
             MODAL ENCARGO
        ================================================================= --}}

        <div
            x-show="modal === 'encargo'"
            x-cloak
            class="modal-backdrop"
        >

            <div class="modal-box max-w-2xl">

                <div class="modal-header">

                    <div>

                        <h2 class="modal-title">
                            Nuevo encargo
                        </h2>

                        <p class="modal-description">
                            Registra los datos del encargo.
                        </p>

                    </div>

                    <button
                        type="button"
                        @click="closeModal()"
                        class="modal-close"
                    >
                        ×
                    </button>

                </div>


                <div class="space-y-4">

                    <div>

                        <label class="form-label">
                            Cliente
                        </label>

                        <select
                            x-model="order.customerId"
                            class="form-input"
                        >

                            <option value="">
                                Selecciona un cliente
                            </option>

                            @foreach($clientesView as $cliente)

                                @php
                                    $nombreEncargo = trim(
                                        ($cliente->nombre ?? '') . ' ' .
                                        ($cliente->apellido_paterno ?? '') . ' ' .
                                        ($cliente->apellido_materno ?? '')
                                    );
                                @endphp

                                <option value="{{ $cliente->id }}">
                                    {{ $nombreEncargo ?: 'Cliente #' . $cliente->id }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    <div>

                        <label class="form-label">
                            Encargo
                        </label>

                        <textarea
                            x-model="order.descripcion"
                            class="form-input min-h-24"
                            placeholder="Describe el encargo"
                        ></textarea>

                    </div>


                    <div class="grid gap-4 sm:grid-cols-3">

                        <div>

                            <label class="form-label">
                                Precio venta
                            </label>

                            <input
                                x-model.number="order.precio"
                                type="number"
                                min="0"
                                step="0.01"
                                class="form-input"
                            >

                        </div>


                        <div>

                            <label class="form-label">
                                Abono
                            </label>

                            <input
                                x-model.number="order.abono"
                                type="number"
                                min="0"
                                step="0.01"
                                class="form-input"
                            >

                        </div>


                        <div>

                            <label class="form-label">
                                Fecha prometida
                            </label>

                            <input
                                x-model="order.fecha"
                                type="date"
                                class="form-input"
                            >

                        </div>

                    </div>

                </div>


                <div class="modal-actions">

                    <button
                        type="button"
                        @click="closeModal()"
                        class="secondary-button"
                    >
                        Cerrar
                    </button>

                    <button
                        type="button"
                        @click="saveOrder()"
                        class="primary-button"
                    >
                        Guardar encargo
                    </button>

                </div>

            </div>

        </div>


        {{-- ================================================================
             MODAL APARTADO
        ================================================================= --}}

        <div
            x-show="modal === 'apartado'"
            x-cloak
            class="modal-backdrop"
        >

            <div class="modal-box max-w-4xl">

                <div class="modal-header">

                    <div>

                        <h2 class="modal-title">
                            Apartados
                        </h2>

                        <p class="modal-description">
                            Crea un nuevo apartado.
                        </p>

                    </div>

                    <button
                        type="button"
                        @click="closeModal()"
                        class="modal-close"
                    >
                        ×
                    </button>

                </div>


                <div class="space-y-5">

                    <div>

                        <label class="form-label">
                            Cliente
                        </label>

                        <select
                            x-model="layaway.customerId"
                            class="form-input"
                        >

                            <option value="">
                                Selecciona un cliente
                            </option>

                            @foreach($clientesView as $cliente)

                                @php
                                    $nombreApartado = trim(
                                        ($cliente->nombre ?? '') . ' ' .
                                        ($cliente->apellido_paterno ?? '') . ' ' .
                                        ($cliente->apellido_materno ?? '')
                                    );
                                @endphp

                                <option value="{{ $cliente->id }}">
                                    {{ $nombreApartado ?: 'Cliente #' . $cliente->id }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    <div>

                        <label class="form-label">
                            Buscar producto
                        </label>

                        <input
                            x-model="layaway.productSearch"
                            type="search"
                            class="form-input"
                            placeholder="Nombre, código o SKU..."
                        >

                    </div>


                    <div
                        x-show="layaway.productSearch"
                        class="grid gap-2 sm:grid-cols-2"
                    >

                        <template
                            x-for="product in filteredLayawayProducts"
                            :key="product.id"
                        >

                            <button
                                type="button"
                                @click="addLayawayProduct(product)"
                                class="rounded-xl border border-slate-200 p-3 text-left text-sm dark:border-slate-700"
                            >

                                <p
                                    class="font-bold"
                                    x-text="product.nombre"
                                ></p>

                                <p
                                    class="mt-1 text-xs text-slate-500"
                                    x-text="money(productPrice(product))"
                                ></p>

                            </button>

                        </template>

                    </div>


                    <div class="overflow-x-auto rounded-2xl border border-slate-200 dark:border-slate-800">

                        <table class="min-w-[600px] w-full text-sm">

                            <thead class="bg-slate-50 dark:bg-slate-950">

                                <tr>

                                    <th class="px-4 py-3 text-left">
                                        Producto
                                    </th>

                                    <th class="px-4 py-3 text-center">
                                        Cantidad
                                    </th>

                                    <th class="px-4 py-3 text-right">
                                        Precio
                                    </th>

                                    <th class="px-4 py-3 text-right">
                                        Subtotal
                                    </th>

                                    <th class="px-4 py-3 text-right">
                                        Acción
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                <template
                                    x-for="(item, index) in layaway.items"
                                    :key="item.key"
                                >

                                    <tr class="border-t border-slate-100 dark:border-slate-800">

                                        <td class="px-4 py-3 font-bold" x-text="item.nombre"></td>

                                        <td class="px-4 py-3 text-center">

                                            <input
                                                type="number"
                                                min="1"
                                                x-model.number="item.cantidad"
                                                class="w-20 rounded-lg border border-slate-200 px-2 py-2 text-center dark:border-slate-700 dark:bg-slate-950"
                                            >

                                        </td>

                                        <td
                                            class="px-4 py-3 text-right"
                                            x-text="money(item.precio)"
                                        ></td>

                                        <td
                                            class="px-4 py-3 text-right font-black"
                                            x-text="money(Number(item.precio) * Number(item.cantidad))"
                                        ></td>

                                        <td class="px-4 py-3 text-right">

                                            <button
                                                type="button"
                                                @click="layaway.items.splice(index, 1)"
                                                class="font-bold text-red-600"
                                            >
                                                Eliminar
                                            </button>

                                        </td>

                                    </tr>

                                </template>


                                <tr x-show="layaway.items.length === 0">

                                    <td
                                        colspan="5"
                                        class="px-4 py-8 text-center text-slate-500"
                                    >
                                        Sin productos agregados.
                                    </td>

                                </tr>

                            </tbody>

                        </table>

                    </div>


                    <div class="grid gap-4 sm:grid-cols-3">

                        <div>

                            <label class="form-label">
                                Precio venta
                            </label>

                            <input
                                x-model.number="layaway.precioVenta"
                                type="number"
                                min="0"
                                step="0.01"
                                class="form-input"
                            >

                        </div>


                        <div>

                            <label class="form-label">
                                Abono
                            </label>

                            <input
                                x-model.number="layaway.abono"
                                type="number"
                                min="0"
                                step="0.01"
                                class="form-input"
                            >

                        </div>


                        <div>

                            <label class="form-label">
                                Fecha prometida
                            </label>

                            <input
                                x-model="layaway.fecha"
                                type="date"
                                class="form-input"
                            >

                        </div>

                    </div>


                    <div>

                        <label class="form-label">
                            Descripción
                        </label>

                        <textarea
                            x-model="layaway.descripcion"
                            class="form-input min-h-20"
                            placeholder="Descripción adicional"
                        ></textarea>

                    </div>

                </div>


                <div class="modal-actions">

                    <button
                        type="button"
                        @click="closeModal()"
                        class="secondary-button"
                    >
                        Cerrar
                    </button>

                    <button
                        type="button"
                        @click="saveLayaway()"
                        class="primary-button"
                    >
                        Guardar apartado
                    </button>

                </div>

            </div>

        </div>


        {{-- ================================================================
             MODAL BUSCAR VENTA
        ================================================================= --}}

        <div
            x-show="modal === 'buscarVenta'"
            x-cloak
            class="modal-backdrop"
        >

            <div class="modal-box max-w-3xl">

                <div class="modal-header">

                    <div>

                        <h2 class="modal-title">
                            Buscar venta
                        </h2>

                        <p class="modal-description">
                            Consulta ventas de esta sucursal.
                        </p>

                    </div>

                    <button
                        type="button"
                        @click="closeModal()"
                        class="modal-close"
                    >
                        ×
                    </button>

                </div>


                <input
                    x-model="saleSearch"
                    type="search"
                    class="form-input"
                    placeholder="Buscar por folio..."
                >


                <div class="mt-5 max-h-80 overflow-y-auto">

                    <template
                        x-for="sale in filteredSales"
                        :key="sale.id"
                    >

                        <a
                            :href="'{{ url('/punto-venta/ventas') }}/' + sale.id"
                            class="flex w-full items-center justify-between gap-4 border-b border-slate-100 p-4 text-left last:border-0 hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800"
                        >

                            <div>

                                <strong x-text="sale.folio"></strong>

                                <p
                                    class="mt-1 text-xs text-slate-500"
                                    x-text="sale.fecha"
                                ></p>

                            </div>

                            <strong x-text="money(sale.total)"></strong>

                        </a>

                    </template>


                    <div
                        x-show="filteredSales.length === 0"
                        class="p-8 text-center text-sm text-slate-500"
                    >
                        No hay ventas registradas.
                    </div>

                </div>

            </div>

        </div>


        {{-- ================================================================
             MODAL CANCELAR
        ================================================================= --}}

        <div
            x-show="modal === 'cancelar'"
            x-cloak
            class="modal-backdrop"
        >

            <div class="modal-box max-w-md text-center">

                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-red-100 text-red-700 dark:bg-red-950/50 dark:text-red-300">

                    <svg
                        class="h-7 w-7"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path d="M6 6l12 12M18 6 6 18"/>
                    </svg>

                </div>

                <h2 class="mt-5 text-xl font-black">
                    Cancelar venta
                </h2>

                <p class="mt-2 text-sm leading-6 text-slate-500">
                    La venta actual será limpiada.
                </p>


                <div class="modal-actions">

                    <button
                        type="button"
                        @click="closeModal()"
                        class="secondary-button"
                    >
                        Regresar
                    </button>

                    <button
                        type="button"
                        @click="cancelSale()"
                        class="danger-button"
                    >
                        Cancelar venta
                    </button>

                </div>

            </div>

        </div>


        {{-- ================================================================
             MODAL ABANDONAR
        ================================================================= --}}

        <div
            x-show="modal === 'abandonar'"
            x-cloak
            class="modal-backdrop"
        >

            <div class="modal-box max-w-md text-center">

                <h2 class="modal-title">
                    Abandonar caja
                </h2>

                <p class="modal-description">
                    ¿Seguro que deseas abandonar la caja actual?
                </p>


                <div class="modal-actions">

                    <button
                        type="button"
                        @click="closeModal()"
                        class="secondary-button"
                    >
                        Regresar
                    </button>

                    <a
                        href="{{ route('dashboard') }}"
                        class="danger-button inline-flex items-center justify-center"
                    >
                        Abandonar caja
                    </a>

                </div>

            </div>

        </div>


        {{-- ================================================================
             TOAST
        ================================================================= --}}

        <div
            x-show="toast"
            x-cloak
            x-transition
            class="fixed bottom-5 right-5 z-[200] max-w-sm rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-2xl dark:border-slate-700 dark:bg-slate-900"
        >

            <p
                class="text-sm font-bold"
                x-text="toast"
            ></p>

        </div>

    </div>


    {{-- ================================================================
         ESTILOS
    ================================================================= --}}

    <style>

        [x-cloak] {
            display: none !important;
        }

        .action-card {
            min-height: 105px;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: center;
            gap: 9px;
            padding: 14px;
            border-radius: 17px;
            border: 1px solid rgb(226 232 240);
            background: white;
            color: rgb(51 65 85);
            text-align: left;
            font-size: 12px;
            font-weight: 800;
            transition: .18s ease;
        }

        .dark .action-card {
            border-color: rgb(51 65 85);
            background: rgb(15 23 42);
            color: rgb(226 232 240);
        }

        .action-card:hover {
            transform: translateY(-2px);
            border-color: rgb(103 232 249);
            background: rgb(236 254 255);
        }

        .dark .action-card:hover {
            background: rgb(8 47 73);
        }

        .action-danger {
            color: rgb(185 28 28);
        }

        .dark .action-danger {
            color: rgb(252 165 165);
        }

        .action-icon {
            display: flex;
            height: 40px;
            width: 40px;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: rgb(241 245 249);
            color: rgb(71 85 105);
        }

        .dark .action-icon {
            background: rgb(30 41 59);
            color: rgb(148 163 184);
        }

        .action-icon svg {
            height: 19px;
            width: 19px;
        }

        .modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-y: auto;
            background: rgb(2 6 23 / .76);
            padding: 1rem;
            backdrop-filter: blur(7px);
        }

        .modal-box {
            width: 100%;
            max-height: calc(100vh - 2rem);
            overflow-y: auto;
            border-radius: 26px;
            background: white;
            padding: 26px;
            box-shadow: 0 25px 80px rgb(0 0 0 / .28);
        }

        .dark .modal-box {
            background: rgb(15 23 42);
        }

        .modal-icon {
            display: flex;
            height: 58px;
            width: 58px;
            align-items: center;
            justify-content: center;
            border-radius: 17px;
        }

        .modal-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
        }

        .modal-title {
            margin-top: 18px;
            font-size: 1.4rem;
            font-weight: 900;
            letter-spacing: -.025em;
        }

        .modal-description {
            margin-top: 6px;
            color: rgb(100 116 139);
            font-size: .875rem;
            line-height: 1.55;
        }

        .modal-close {
            display: inline-flex;
            height: 42px;
            width: 42px;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            color: rgb(100 116 139);
            font-size: 1.5rem;
        }

        .modal-close:hover {
            background: rgb(241 245 249);
        }

        .dark .modal-close:hover {
            background: rgb(30 41 59);
        }

        .form-label {
            display: block;
            margin-bottom: 7px;
            font-size: .875rem;
            font-weight: 800;
        }

        .form-input {
            display: block;
            width: 100%;
            min-height: 46px;
            border-radius: 12px;
            border: 1px solid rgb(203 213 225);
            background: white;
            padding: 10px 13px;
            font-size: .875rem;
            color: rgb(15 23 42);
            outline: none;
        }

        .form-input:focus {
            border-color: rgb(6 182 212);
            box-shadow: 0 0 0 3px rgb(6 182 212 / .12);
        }

        .dark .form-input {
            border-color: rgb(51 65 85);
            background: rgb(2 6 23);
            color: white;
        }

        .modal-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 28px;
        }

        .primary-button,
        .secondary-button,
        .danger-button {
            min-height: 46px;
            border-radius: 12px;
            padding: 10px 17px;
            font-size: .875rem;
            font-weight: 800;
            transition: .18s ease;
        }

        .primary-button {
            background: rgb(8 145 178);
            color: white;
        }

        .primary-button:hover {
            background: rgb(14 116 144);
        }

        .secondary-button {
            border: 1px solid rgb(203 213 225);
            background: white;
            color: rgb(51 65 85);
        }

        .secondary-button:hover {
            background: rgb(241 245 249);
        }

        .dark .secondary-button {
            border-color: rgb(51 65 85);
            background: rgb(15 23 42);
            color: rgb(226 232 240);
        }

        .danger-button {
            background: rgb(220 38 38);
            color: white;
        }

        .danger-button:hover {
            background: rgb(185 28 28);
        }

        .summary-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            border-radius: 14px;
            background: rgb(248 250 252);
            padding: 14px;
            font-size: .875rem;
        }

        .dark .summary-row {
            background: rgb(2 6 23);
        }

        .currency-symbol {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: rgb(100 116 139);
            font-weight: 800;
        }

        @media (max-width: 640px) {

            .modal-box {
                padding: 19px;
                border-radius: 22px;
            }

            .action-card {
                min-height: 95px;
                padding: 12px;
            }

            .modal-actions > * {
                flex: 1 1 100%;
            }

        }

    </style>


    {{-- ================================================================
         JAVASCRIPT
    ================================================================= --}}

    <script>

        function puntoVenta() {

            return {

                ready: false,

                modal: 'seleccionarCaja',

                toast: '',

                toastTimer: null,

                customerError: '',

                boxError: '',

                cashError: '',


                /*
                |--------------------------------------------------------------------------
                | CAJA
                |--------------------------------------------------------------------------
                */

                selectedBoxId: '',

                selectedBoxName: '',

                initialBalance: 0,

                cashBalance: 0,

                openedAt: '',

                cashSessionId: null,


                /*
                |--------------------------------------------------------------------------
                | DATOS
                |--------------------------------------------------------------------------
                */

                products: @json($productosJson),

                customers: @json($clientesJson),

                services: @json($serviciosJson),

                combos: @json($combosJson),

                quotations: @json($cotizacionesJson),

                sales: @json($ventasJson),


                /*
                |--------------------------------------------------------------------------
                | CLIENTE
                |--------------------------------------------------------------------------
                */

                selectedCustomerId: '',

                selectedCustomer: null,

                newCustomer: {
                    nombre: '',
                    telefono: '',
                    whatsapp: '',
                    correo: ''
                },


                /*
                |--------------------------------------------------------------------------
                | PRODUCTOS
                |--------------------------------------------------------------------------
                */

                productSearch: '',

                productSearchOpen: false,

                priceType: 'publico',

                cart: [],

                subtotal: 0,

                discountTotal: 0,

                total: 0,


                /*
                |--------------------------------------------------------------------------
                | VENTA
                |--------------------------------------------------------------------------
                */

                saleType: 'contado',

                paymentMethod: 'efectivo',

                cashReceived: 0,


                /*
                |--------------------------------------------------------------------------
                | EFECTIVO
                |--------------------------------------------------------------------------
                */

                cashIn: 0,

                cashOut: 0,


                /*
                |--------------------------------------------------------------------------
                | VENTA RÁPIDA
                |--------------------------------------------------------------------------
                */

                quickSale: {
                    descripcion: '',
                    precioVenta: 0,
                    precioCompra: 0
                },


                /*
                |--------------------------------------------------------------------------
                | CORTE
                |--------------------------------------------------------------------------
                */

                cashCutRows: [

                    {
                        nombre: 'Efectivo',
                        manual: 0,
                        esperado: 0
                    },

                    {
                        nombre: 'Cancelaciones en efectivo',
                        manual: 0,
                        esperado: 0
                    },

                    {
                        nombre: 'Total efectivo disponible',
                        manual: 0,
                        esperado: 0
                    },

                    {
                        nombre: 'Tarjeta débito',
                        manual: 0,
                        esperado: 0
                    },

                    {
                        nombre: 'Tarjeta crédito',
                        manual: 0,
                        esperado: 0
                    },

                    {
                        nombre: 'Transferencia',
                        manual: 0,
                        esperado: 0
                    },

                    {
                        nombre: 'Total',
                        manual: 0,
                        esperado: 0
                    }

                ],


                /*
                |--------------------------------------------------------------------------
                | ABONOS
                |--------------------------------------------------------------------------
                */

                paymentCustomerId: '',

                paymentAmount: 0,

                selectedCredit: null,

                selectedServiceId: '',


                /*
                |--------------------------------------------------------------------------
                | BÚSQUEDAS
                |--------------------------------------------------------------------------
                */

                quotationSearch: '',

                saleSearch: '',

                comboSearch: '',


                /*
                |--------------------------------------------------------------------------
                | ENCARGOS
                |--------------------------------------------------------------------------
                */

                order: {
                    customerId: '',
                    descripcion: '',
                    precio: 0,
                    abono: 0,
                    fecha: ''
                },


                /*
                |--------------------------------------------------------------------------
                | APARTADOS
                |--------------------------------------------------------------------------
                */

                layaway: {
                    customerId: '',
                    productSearch: '',
                    items: [],
                    precioVenta: 0,
                    abono: 0,
                    fecha: '',
                    descripcion: ''
                },


                /*
                |--------------------------------------------------------------------------
                | INICIALIZACIÓN
                |--------------------------------------------------------------------------
                */

                init() {

                    this.calculate();

                    this.$nextTick(() => {

                        this.ready = false;

                        this.modal = 'seleccionarCaja';

                        this.selectedBoxId = '';

                        this.selectedBoxName = '';

                    });

                },


                /*
                |--------------------------------------------------------------------------
                | MODALES
                |--------------------------------------------------------------------------
                */

                openModal(name) {

                    this.modal = name;

                },


                closeModal() {

                    this.modal = null;

                },


                /*
                |--------------------------------------------------------------------------
                | CAJA
                |--------------------------------------------------------------------------
                */

                async selectBoxAndContinue() {

                    if (!this.selectedBoxId) {

                        this.cashError =
                            'Debes seleccionar una caja para continuar.';

                        return;

                    }

                    this.cashError = '';

                    const boxes = @json($cajasView);

                    const selected = boxes.find(
                        box =>
                            String(box.id) ===
                            String(this.selectedBoxId)
                    );

                    if (!selected) {

                        this.showToast(
                            'La caja seleccionada no pertenece a esta sucursal.'
                        );

                        return;

                    }

                    this.selectedBoxName =
                        selected.nombre ?? 'Caja seleccionada';


                    try {

                        const response = await fetch(
                            '{{ route('punto-venta.seleccionar-caja') }}',
                            {
                                method: 'POST',

                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN':
                                        document
                                            .querySelector('meta[name="csrf-token"]')
                                            ?.getAttribute('content')
                                            ?? '{{ csrf_token() }}'
                                },

                                body: JSON.stringify({
                                    caja_id: this.selectedBoxId
                                })
                            }
                        );


                        const data = await response.json();


                        if (!response.ok || !data.success) {

                            throw new Error(
                                data.message ??
                                'No fue posible seleccionar la caja.'
                            );

                        }


                        if (data.sesion_existente) {

                            this.cashSessionId =
                                data.sesion?.id ?? null;

                            this.initialBalance =
                                Number(
                                    data.sesion?.monto_inicial ?? 0
                                );

                            this.openedAt =
                                data.sesion?.opened_at ?? '';

                            this.cashBalance =
                                this.initialBalance;

                            this.modal = 'aperturaExitosa';

                            return;

                        }


                        this.cashSessionId = null;

                        this.initialBalance = 0;

                        this.cashBalance = 0;

                        this.modal = 'saldoInicial';

                    } catch (error) {

                        this.showToast(
                            error.message ??
                            'No fue posible seleccionar la caja.'
                        );

                    }

                },


                async openCashSession() {

                    const amount =
                        Number(this.initialBalance);


                    if (
                        Number.isNaN(amount) ||
                        amount < 0
                    ) {

                        this.cashError =
                            'Ingresa un monto inicial válido.';

                        return;

                    }


                    this.cashError = '';


                    try {

                        const response = await fetch(
                            '{{ route('punto-venta.abrir-caja') }}',
                            {
                                method: 'POST',

                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN':
                                        document
                                            .querySelector('meta[name="csrf-token"]')
                                            ?.getAttribute('content')
                                            ?? '{{ csrf_token() }}'
                                },

                                body: JSON.stringify({
                                    monto_inicial: amount
                                })
                            }
                        );


                        const data = await response.json();


                        if (!response.ok || !data.success) {

                            throw new Error(
                                data.message ??
                                'No fue posible abrir la caja.'
                            );

                        }


                        this.cashSessionId =
                            data.sesion?.id ?? null;

                        this.openedAt =
                            data.sesion?.opened_at ?? '';

                        this.cashBalance =
                            amount;

                        this.modal = 'aperturaExitosa';

                    } catch (error) {

                        this.cashError =
                            error.message ??
                            'No fue posible abrir la caja.';

                    }

                },


                finishOpening() {

                    if (!this.cashSessionId) {

                        this.showToast(
                            'No existe una sesión de caja activa.'
                        );

                        return;

                    }

                    this.ready = true;

                    this.modal = null;

                },


                /*
                |--------------------------------------------------------------------------
                | CLIENTES
                |--------------------------------------------------------------------------
                */

                selectCustomer() {

                    this.selectedCustomer =
                        this.customers.find(
                            customer =>
                                String(customer.id) ===
                                String(this.selectedCustomerId)
                        ) ?? null;


                    if (
                        this.selectedCustomer &&
                        this.selectedCustomer.tipo_precio
                    ) {

                        const tipo =
                            String(
                                this.selectedCustomer.tipo_precio
                            ).toLowerCase();


                        if (
                            [
                                'publico',
                                'público',
                                'tecnico',
                                'técnico',
                                '1',
                                '2',
                                '3',
                                '4',
                                '5'
                            ].includes(tipo)
                        ) {

                            if (
                                tipo === 'publico' ||
                                tipo === 'público'
                            ) {

                                this.priceType = 'publico';

                            } else if (
                                tipo === 'tecnico' ||
                                tipo === 'técnico'
                            ) {

                                this.priceType = 'tecnico';

                            } else {

                                this.priceType = tipo;

                            }

                        }

                    }


                    this.recalculateCartPrices();

                },


                async saveCustomer() {

                    const nombre =
                        String(
                            this.newCustomer.nombre ?? ''
                        ).trim();


                    if (!nombre) {

                        this.customerError =
                            'Ingresa el nombre del cliente.';

                        return;

                    }


                    this.customerError = '';


                    try {

                        const response = await fetch(
                            '{{ route('customers.store') }}',
                            {
                                method: 'POST',

                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN':
                                        document
                                            .querySelector('meta[name="csrf-token"]')
                                            ?.getAttribute('content')
                                            ?? '{{ csrf_token() }}'
                                },

                                body: JSON.stringify({

                                    nombre: nombre,

                                    telefono:
                                        this.newCustomer.telefono || null,

                                    whatsapp:
                                        this.newCustomer.whatsapp || null,

                                    correo:
                                        this.newCustomer.correo || null,

                                    sucursal_id:
                                        {{ $sucursalId }},

                                    branch_id:
                                        {{ $sucursalId }}

                                })
                            }
                        );


                        const data =
                            await response.json();


                        if (!response.ok) {

                            const message =
                                data.message ??
                                data.errors?.nombre?.[0] ??
                                'No fue posible guardar el cliente.';

                            throw new Error(message);

                        }


                        const customerData =
                            data.customer ??
                            data.cliente ??
                            data.data ??
                            null;


                        if (!customerData) {

                            /*
                             * Algunas acciones Laravel devuelven redirect
                             * en lugar de JSON. Para no romper la venta,
                             * recargamos la página y el cliente aparecerá
                             * nuevamente desde la sucursal.
                             */

                            this.showToast(
                                'Cliente guardado correctamente.'
                            );

                            setTimeout(() => {
                                window.location.reload();
                            }, 700);

                            return;

                        }


                        const customer = {

                            id: customerData.id,

                            nombre:
                                customerData.nombre
                                ?? nombre,

                            telefono:
                                customerData.telefono
                                ?? this.newCustomer.telefono
                                ?? '',

                            whatsapp:
                                customerData.whatsapp
                                ?? this.newCustomer.whatsapp
                                ?? '',

                            correo:
                                customerData.correo
                                ?? this.newCustomer.correo
                                ?? '',

                            tipo_precio:
                                customerData.tipo_precio
                                ?? 'publico'

                        };


                        this.customers.unshift(customer);

                        this.selectedCustomerId =
                            customer.id;

                        this.selectedCustomer =
                            customer;


                        this.newCustomer = {
                            nombre: '',
                            telefono: '',
                            whatsapp: '',
                            correo: ''
                        };


                        this.modal = null;


                        this.showToast(
                            'Cliente guardado correctamente.'
                        );


                    } catch (error) {

                        console.error(error);

                        this.customerError =
                            error.message ??
                            'No fue posible guardar el cliente.';

                    }

                },


                /*
                |--------------------------------------------------------------------------
                | PRECIOS
                |--------------------------------------------------------------------------
                */

                setPriceType(type) {

                    this.priceType = type;

                    this.recalculateCartPrices();

                },


                priceTypeLabel() {

                    const labels = {

                        publico: 'Público',

                        tecnico: 'Técnico',

                        1: 'Precio 1',

                        2: 'Precio 2',

                        3: 'Precio 3',

                        4: 'Precio 4',

                        5: 'Precio 5'

                    };

                    return labels[this.priceType] ??
                        'Público';

                },


                productPrice(product) {

                    switch (this.priceType) {

                        case 'tecnico':

                            return Number(
                                product.tecnico ||
                                product.precio ||
                                0
                            );

                        case '1':

                            return Number(
                                product.precio_1 ||
                                product.precio ||
                                0
                            );

                        case '2':

                            return Number(
                                product.precio_2 ||
                                product.precio ||
                                0
                            );

                        case '3':

                            return Number(
                                product.precio_3 ||
                                product.precio ||
                                0
                            );

                        case '4':

                            return Number(
                                product.precio_4 ||
                                product.precio ||
                                0
                            );

                        case '5':

                            return Number(
                                product.precio_5 ||
                                product.precio ||
                                0
                            );

                        default:

                            return Number(
                                product.publico ||
                                product.precio ||
                                0
                            );

                    }

                },


                /*
                |--------------------------------------------------------------------------
                | PRODUCTOS
                |--------------------------------------------------------------------------
                */

                get filteredProducts() {

                    const search =
                        String(
                            this.productSearch ?? ''
                        )
                            .trim()
                            .toLowerCase();


                    if (!search) {

                        return [];

                    }


                    return this.products
                        .filter(product => {

                            const nombre =
                                String(
                                    product.nombre ?? ''
                                ).toLowerCase();

                            const codigo =
                                String(
                                    product.codigo ?? ''
                                ).toLowerCase();

                            const sku =
                                String(
                                    product.sku ?? ''
                                ).toLowerCase();

                            return (
                                nombre.includes(search) ||
                                codigo.includes(search) ||
                                sku.includes(search)
                            );

                        })
                        .slice(0, 30);

                },


                productStock(id) {

                    const product =
                        this.products.find(
                            product =>
                                String(product.id) ===
                                String(id)
                        );

                    return Number(
                        product?.stock ?? 0
                    );

                },


                addProduct(product) {

                    if (
                        !product ||
                        Number(product.stock) <= 0
                    ) {

                        this.showToast(
                            'El producto no tiene existencia disponible.'
                        );

                        return;

                    }


                    const existing =
                        this.cart.find(
                            item =>
                                item.tipo === 'producto' &&
                                String(item.id) ===
                                String(product.id)
                        );


                    if (existing) {

                        if (
                            Number(existing.cantidad) <
                            Number(product.stock)
                        ) {

                            existing.cantidad++;

                        } else {

                            this.showToast(
                                'No hay más existencia disponible.'
                            );

                            return;

                        }

                    } else {

                        this.cart.push({

                            key:
                                String(product.id) +
                                '-' +
                                Date.now(),

                            id: product.id,

                            nombre: product.nombre,

                            sku: product.sku,

                            codigo: product.codigo,

                            cantidad: 1,

                            precio:
                                this.productPrice(product),

                            precioCompra:
                                Number(product.costo_compra || 0),

                            descuento: 0,

                            tipo: 'producto'

                        });

                    }


                    this.productSearch = '';

                    this.productSearchOpen = false;

                    this.calculate();

                },


                addCombo(id) {

                    const combo =
                        this.combos.find(
                            item =>
                                String(item.id) ===
                                String(id)
                        );


                    if (!combo) {

                        return;

                    }


                    this.cart.push({

                        key:
                            'combo-' +
                            combo.id +
                            '-' +
                            Date.now(),

                        id:
                            'combo-' +
                            combo.id,

                        combo_id:
                            combo.id,

                        nombre:
                            combo.nombre,

                        sku: '',

                        codigo:
                            combo.codigo,

                        cantidad: 1,

                        precio:
                            Number(combo.precio) || 0,

                        precioCompra: 0,

                        descuento: 0,

                        tipo: 'combo'

                    });


                    this.calculate();

                    this.closeModal();

                    this.showToast(
                        'Combo agregado a la venta.'
                    );

                },


                recalculateCartPrices() {

                    this.cart.forEach(item => {

                        if (
                            item.tipo &&
                            item.tipo !== 'producto'
                        ) {

                            return;

                        }


                        const product =
                            this.products.find(
                                product =>
                                    String(product.id) ===
                                    String(item.id)
                            );


                        if (product) {

                            item.precio =
                                this.productPrice(product);

                        }

                    });


                    this.calculate();

                },


                changeQuantity(index, amount) {

                    const item =
                        this.cart[index];


                    if (!item) {

                        return;

                    }


                    let quantity =
                        Number(item.cantidad || 1) +
                        Number(amount || 0);


                    quantity =
                        Math.max(
                            1,
                            quantity
                        );


                    if (item.tipo === 'producto') {

                        const stock =
                            this.productStock(item.id);

                        quantity =
                            Math.min(
                                quantity,
                                stock
                            );

                    }


                    item.cantidad =
                        Math.max(
                            1,
                            quantity
                        );


                    this.calculate();

                },


                normalizeQuantity(index) {

                    const item =
                        this.cart[index];


                    if (!item) {

                        return;

                    }


                    item.cantidad =
                        Math.max(
                            1,
                            Number(item.cantidad || 1)
                        );


                    if (item.tipo === 'producto') {

                        const stock =
                            this.productStock(item.id);

                        item.cantidad =
                            Math.min(
                                item.cantidad,
                                stock
                            );

                    }


                    this.calculate();

                },


                removeProduct(index) {

                    this.cart.splice(
                        index,
                        1
                    );

                    this.calculate();

                },


                /*
                |--------------------------------------------------------------------------
                | TOTALES
                |--------------------------------------------------------------------------
                */

                itemTotal(item) {

                    const quantity =
                        Number(item.cantidad) || 0;

                    const price =
                        Number(item.precio) || 0;

                    const discount =
                        Number(item.descuento) || 0;


                    return Math.max(
                        0,
                        quantity * price - discount
                    );

                },


                calculate() {

                    let subtotal = 0;

                    let discounts = 0;


                    this.cart.forEach(item => {

                        const quantity =
                            Number(item.cantidad) || 0;

                        const price =
                            Number(item.precio) || 0;

                        const discount =
                            Number(item.descuento) || 0;


                        subtotal +=
                            quantity * price;

                        discounts +=
                            discount;

                    });


                    this.subtotal =
                        subtotal;

                    this.discountTotal =
                        discounts;

                    this.total =
                        Math.max(
                            0,
                            subtotal - discounts
                        );

                },


                /*
                |--------------------------------------------------------------------------
                | VENTA RÁPIDA
                |--------------------------------------------------------------------------
                */

                addQuickSale() {

                    const description =
                        String(
                            this.quickSale.descripcion ?? ''
                        ).trim();


                    const price =
                        Number(
                            this.quickSale.precioVenta
                        ) || 0;


                    if (
                        !description ||
                        price <= 0
                    ) {

                        this.showToast(
                            'Ingresa una descripción y un precio válido.'
                        );

                        return;

                    }


                    const id =
                        'quick-' +
                        Date.now();


                    this.cart.push({

                        key: id,

                        id: id,

                        nombre:
                            description,

                        sku: '',

                        codigo: '',

                        cantidad: 1,

                        precio:
                            price,

                        descuento: 0,

                        precioCompra:
                            Number(
                                this.quickSale.precioCompra
                            ) || 0,

                        tipo: 'venta_rapida'

                    });


                    this.quickSale = {

                        descripcion: '',

                        precioVenta: 0,

                        precioCompra: 0

                    };


                    this.calculate();

                    this.closeModal();


                    this.showToast(
                        'Venta rápida agregada.'
                    );

                },


                /*
                |--------------------------------------------------------------------------
                | VENTA REAL
                |--------------------------------------------------------------------------
                */

                async realizarVenta() {

                    if (
                        this.cart.length === 0
                    ) {

                        this.showToast(
                            'Agrega al menos un producto a la venta.'
                        );

                        return;

                    }


                    if (
                        !this.cashSessionId
                    ) {

                        this.showToast(
                            'Primero debes abrir la caja.'
                        );

                        this.modal =
                            'seleccionarCaja';

                        return;

                    }


                    if (
                        this.saleType === 'credito' &&
                        !this.selectedCustomerId
                    ) {

                        this.showToast(
                            'Para una venta a crédito debes seleccionar un cliente.'
                        );

                        return;

                    }


                    if (
                        this.saleType === 'contado' &&
                        this.total <= 0
                    ) {

                        this.showToast(
                            'El total de la venta debe ser mayor a cero.'
                        );

                        return;

                    }


                    const items =
                        this.cart.map(item => {

                            const esProducto =
                                item.tipo === 'producto';


                            return {

                                product_id:
                                    esProducto
                                        ? Number(item.id)
                                        : null,

                                descripcion:
                                    item.nombre ||
                                    'Concepto de venta',

                                cantidad:
                                    Number(item.cantidad) ||
                                    1,

                                precio_unitario:
                                    Number(item.precio) ||
                                    0,

                                precio_compra:
                                    Number(
                                        item.precioCompra ??
                                        0
                                    ),

                                descuento:
                                    Number(
                                        item.descuento
                                    ) || 0

                            };

                        });


                    if (
                        this.saleType === 'contado'
                    ) {

                        const pago =
                            Number(
                                this.cashReceived
                            ) ||
                            Number(this.total) ||
                            0;

                        this.cashReceived =
                            pago;

                    }


                    const payload = {

                        customer_id:
                            this.selectedCustomerId
                                ? Number(
                                    this.selectedCustomerId
                                )
                                : null,

                        tipo_venta:
                            this.saleType,

                        descuento:
                            0,

                        items:

                            items,

                        metodo_pago:
                            this.paymentMethod ||
                            'efectivo',

                        monto_pago:
                            this.saleType === 'contado'
                                ? Number(
                                    this.cashReceived
                                ) || Number(this.total)
                                : 0

                    };


                    this.showToast(
                        'Registrando venta...'
                    );


                    try {

                        const response =
                            await fetch(
                                '{{ route('ventas.store') }}',
                                {

                                    method: 'POST',

                                    headers: {

                                        'Content-Type':
                                            'application/json',

                                        'Accept':
                                            'application/json',

                                        'X-CSRF-TOKEN':
                                            document
                                                .querySelector(
                                                    'meta[name="csrf-token"]'
                                                )
                                                ?.getAttribute(
                                                    'content'
                                                )
                                                ??
                                                '{{ csrf_token() }}'

                                    },

                                    body:
                                        JSON.stringify(
                                            payload
                                        )

                                }
                            );


                        const data =
                            await response.json();


                        if (!response.ok) {

                            let message =
                                data.message ??
                                'No se pudo registrar la venta.';


                            if (
                                data.errors
                            ) {

                                const firstError =
                                    Object.values(
                                        data.errors
                                    )[0];

                                if (
                                    Array.isArray(
                                        firstError
                                    )
                                ) {

                                    message =
                                        firstError[0];

                                }

                            }


                            throw new Error(
                                message
                            );

                        }


                        if (!data.success) {

                            throw new Error(
                                data.message ??
                                'No se pudo registrar la venta.'
                            );

                        }


                        this.showToast(
                            `Venta ${data.folio} realizada correctamente.`
                        );


                        this.cart = [];

                        this.calculate();

                        this.selectedCustomerId = '';

                        this.selectedCustomer = null;

                        this.saleType =
                            'contado';

                        this.priceType =
                            'publico';

                        this.cashReceived =
                            0;


                        setTimeout(() => {

                            window.location.href =
                                '{{ route('ventas.index') }}';

                        }, 900);


                    } catch (error) {

                        console.error(
                            'Error al registrar venta:',
                            error
                        );


                        this.showToast(
                            error.message ??
                            'Ocurrió un error al registrar la venta.'
                        );

                    }

                },


                /*
                |--------------------------------------------------------------------------
                | EFECTIVO
                |--------------------------------------------------------------------------
                */

                registerCashIn() {

                    const amount =
                        Number(this.cashIn) || 0;


                    if (amount <= 0) {

                        this.showToast(
                            'Ingresa un monto válido.'
                        );

                        return;

                    }


                    this.cashBalance +=
                        amount;

                    this.cashIn = 0;

                    this.closeModal();

                    this.showToast(
                        'Ingreso registrado en la sesión.'
                    );

                },


                registerCashOut() {

                    const amount =
                        Number(this.cashOut) || 0;


                    if (amount <= 0) {

                        this.showToast(
                            'Ingresa un monto válido.'
                        );

                        return;

                    }


                    if (
                        amount >
                        this.cashBalance
                    ) {

                        this.showToast(
                            'El retiro no puede superar el efectivo disponible.'
                        );

                        return;

                    }


                    this.cashBalance -=
                        amount;

                    this.cashOut = 0;

                    this.closeModal();

                    this.showToast(
                        'Retiro registrado en la sesión.'
                    );

                },


                /*
                |--------------------------------------------------------------------------
                | CORTE
                |--------------------------------------------------------------------------
                */

                saveCashCut() {

                    this.cashCutRows.forEach(
                        row => {

                            if (
                                row.nombre ===
                                'Efectivo'
                            ) {

                                row.esperado =
                                    this.cashBalance;

                            }

                            if (
                                row.nombre ===
                                'Total efectivo disponible'
                            ) {

                                row.esperado =
                                    this.cashBalance;

                            }

                        }
                    );


                    this.closeModal();


                    this.showToast(
                        'Corte preparado con la información actual.'
                    );

                },


                /*
                |--------------------------------------------------------------------------
                | ABONOS
                |--------------------------------------------------------------------------
                */

                registerPayment() {

                    const amount =
                        Number(
                            this.paymentAmount
                        ) || 0;


                    if (
                        !this.paymentCustomerId
                    ) {

                        this.showToast(
                            'Selecciona un cliente.'
                        );

                        return;

                    }


                    if (
                        amount <= 0
                    ) {

                        this.showToast(
                            'Ingresa un monto de abono válido.'
                        );

                        return;

                    }


                    this.showToast(
                        'El módulo de abonos requiere su registro contable correspondiente.'
                    );

                },


                /*
                |--------------------------------------------------------------------------
                | ENCARGOS
                |--------------------------------------------------------------------------
                */

                saveOrder() {

                    if (
                        !this.order.customerId
                    ) {

                        this.showToast(
                            'Selecciona un cliente para el encargo.'
                        );

                        return;

                    }


                    if (
                        !String(
                            this.order.descripcion
                            ?? ''
                        ).trim()
                    ) {

                        this.showToast(
                            'Describe el encargo.'
                        );

                        return;

                    }


                    if (
                        Number(
                            this.order.precio
                        ) <= 0
                    ) {

                        this.showToast(
                            'Ingresa un precio de venta válido.'
                        );

                        return;

                    }


                    /*
                     * Aquí NO hacemos un fetch inventado.
                     * La interfaz queda lista para conectar al módulo
                     * de encargos cuando exista su endpoint persistente.
                     */

                    this.showToast(
                        'Los datos del encargo están completos.'
                    );

                },


                /*
                |--------------------------------------------------------------------------
                | APARTADOS
                |--------------------------------------------------------------------------
                */

                get filteredLayawayProducts() {

                    const search =
                        String(
                            this.layaway.productSearch
                            ?? ''
                        )
                            .trim()
                            .toLowerCase();


                    if (!search) {

                        return [];

                    }


                    return this.products
                        .filter(product => {

                            return (
                                String(
                                    product.nombre ?? ''
                                )
                                    .toLowerCase()
                                    .includes(search)

                                ||

                                String(
                                    product.codigo ?? ''
                                )
                                    .toLowerCase()
                                    .includes(search)

                                ||

                                String(
                                    product.sku ?? ''
                                )
                                    .toLowerCase()
                                    .includes(search)
                            );

                        })
                        .slice(0, 20);

                },


                addLayawayProduct(product) {

                    const existing =
                        this.layaway.items.find(
                            item =>
                                String(item.productId) ===
                                String(product.id)
                        );


                    if (existing) {

                        if (
                            existing.cantidad <
                            Number(product.stock)
                        ) {

                            existing.cantidad++;

                        }

                    } else {

                        this.layaway.items.push({

                            key:
                                'layaway-' +
                                product.id +
                                '-' +
                                Date.now(),

                            productId:
                                product.id,

                            nombre:
                                product.nombre,

                            cantidad: 1,

                            precio:
                                this.productPrice(product)

                        });

                    }


                    this.layaway.productSearch =
                        '';

                },


                saveLayaway() {

                    if (
                        !this.layaway.customerId
                    ) {

                        this.showToast(
                            'Selecciona un cliente.'
                        );

                        return;

                    }


                    if (
                        this.layaway.items.length === 0
                    ) {

                        this.showToast(
                            'Agrega al menos un producto.'
                        );

                        return;

                    }


                    if (
                        Number(
                            this.layaway.precioVenta
                        ) <= 0
                    ) {

                        this.showToast(
                            'Ingresa un precio de venta válido.'
                        );

                        return;

                    }


                    this.showToast(
                        'Los datos del apartado están completos.'
                    );

                },


                /*
                |--------------------------------------------------------------------------
                | COTIZACIONES
                |--------------------------------------------------------------------------
                */

                get filteredQuotations() {

                    const search =
                        String(
                            this.quotationSearch
                            ?? ''
                        )
                            .trim()
                            .toLowerCase();


                    if (!search) {

                        return this.quotations;

                    }


                    return this.quotations.filter(
                        quotation => {

                            return (

                                String(
                                    quotation.folio
                                    ?? ''
                                )
                                    .toLowerCase()
                                    .includes(search)

                                ||

                                String(
                                    quotation.cliente
                                    ?? ''
                                )
                                    .toLowerCase()
                                    .includes(search)

                            );

                        }
                    );

                },


                loadQuotation(id) {

                    const quotation =
                        this.quotations.find(
                            item =>
                                String(item.id) ===
                                String(id)
                        );


                    if (!quotation) {

                        return;

                    }


                    this.showToast(
                        `Cotización ${quotation.folio} seleccionada.`
                    );


                    this.closeModal();

                },


                /*
                |--------------------------------------------------------------------------
                | COMBOS
                |--------------------------------------------------------------------------
                */

                get filteredCombos() {

                    const search =
                        String(
                            this.comboSearch
                            ?? ''
                        )
                            .trim()
                            .toLowerCase();


                    if (!search) {

                        return this.combos;

                    }


                    return this.combos.filter(
                        combo => {

                            return (

                                String(
                                    combo.nombre
                                    ?? ''
                                )
                                    .toLowerCase()
                                    .includes(search)

                                ||

                                String(
                                    combo.codigo
                                    ?? ''
                                )
                                    .toLowerCase()
                                    .includes(search)

                            );

                        }
                    );

                },


                /*
                |--------------------------------------------------------------------------
                | VENTAS
                |--------------------------------------------------------------------------
                */

                get filteredSales() {

                    const search =
                        String(
                            this.saleSearch
                            ?? ''
                        )
                            .trim()
                            .toLowerCase();


                    if (!search) {

                        return this.sales;

                    }


                    return this.sales.filter(
                        sale =>
                            String(
                                sale.folio ?? ''
                            )
                                .toLowerCase()
                                .includes(search)
                    );

                },


                /*
                |--------------------------------------------------------------------------
                | CANCELAR
                |--------------------------------------------------------------------------
                */

                cancelSale() {

                    this.cart = [];

                    this.calculate();

                    this.selectedCustomerId = '';

                    this.selectedCustomer = null;

                    this.saleType =
                        'contado';

                    this.priceType =
                        'publico';

                    this.closeModal();


                    this.showToast(
                        'La venta actual fue cancelada.'
                    );

                },


                /*
                |--------------------------------------------------------------------------
                | FORMATO
                |--------------------------------------------------------------------------
                */

                money(value) {

                    return new Intl.NumberFormat(
                        'es-MX',
                        {
                            style: 'currency',
                            currency: 'MXN'
                        }
                    ).format(
                        Number(value) || 0
                    );

                },


                /*
                |--------------------------------------------------------------------------
                | MENSAJES
                |--------------------------------------------------------------------------
                */

                showToast(message) {

                    this.toast =
                        message;


                    clearTimeout(
                        this.toastTimer
                    );


                    this.toastTimer =
                        setTimeout(
                            () => {

                                this.toast =
                                    '';

                            },
                            3500
                        );

                }

            };

        }

    </script>

</x-app-layout>
