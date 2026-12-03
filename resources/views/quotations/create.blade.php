<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400">
                    <a
                        href="{{ route('quotations.index') }}"
                        class="transition hover:text-cyan-600 dark:hover:text-cyan-400"
                    >
                        Cotizaciones
                    </a>

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-4 w-4"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="m9 5 7 7-7 7"
                        />
                    </svg>

                    <span>Crear cotización</span>
                </div>

                <h2 class="mt-1 text-2xl font-bold text-slate-800 dark:text-white">
                    Crear cotización
                </h2>

                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Genera una nueva cotización para un cliente de la sucursal activa.
                </p>
            </div>

            <a
                href="{{ route('quotations.index') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="h-5 w-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"
                    />
                </svg>

                Volver
            </a>
        </div>
    </x-slot>

    <div
        x-data="quotationBuilder()"
        x-init="init()"
        x-cloak
        class="min-h-screen bg-slate-50 py-6 dark:bg-slate-950"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Alertas --}}
            @if (session('success'))
                <div class="mb-5 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-4 text-emerald-800 dark:border-emerald-900/60 dark:bg-emerald-950/30 dark:text-emerald-300">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="mt-0.5 h-5 w-5 shrink-0"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="m4.5 12.75 4.5 4.5 10.5-10.5"
                        />
                    </svg>

                    <p class="text-sm font-medium">
                        {{ session('success') }}
                    </p>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-4 text-red-800 dark:border-red-900/60 dark:bg-red-950/30 dark:text-red-300">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="mt-0.5 h-5 w-5 shrink-0"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 9v3.75m0 3h.008v.008H12v-.008Z"
                        />
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M10.29 3.86 2.82 17a1.875 1.875 0 0 0 1.63 2.813h15.1A1.875 1.875 0 0 0 21.18 17L13.71 3.86a1.875 1.875 0 0 0-3.42 0Z"
                        />
                    </svg>

                    <p class="text-sm font-medium">
                        {{ session('error') }}
                    </p>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-red-800 dark:border-red-900/60 dark:bg-red-950/30 dark:text-red-300">
                    <div class="flex items-center gap-2">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5 shrink-0"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.8"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 9v3.75m0 3h.008v.008H12v-.008Z"
                            />
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M10.29 3.86 2.82 17a1.875 1.875 0 0 0 1.63 2.813h15.1A1.875 1.875 0 0 0 21.18 17L13.71 3.86a1.875 1.875 0 0 0-3.42 0Z"
                            />
                        </svg>

                        <p class="font-semibold">
                            Revisa los siguientes campos:
                        </p>
                    </div>

                    <ul class="mt-3 list-disc space-y-1 pl-5 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('quotations.store') }}"
                @submit="prepareSubmit($event)"
                class="space-y-6"
            >
                @csrf

                {{-- ========================================================= --}}
                {{-- INFORMACIÓN GENERAL --}}
                {{-- ========================================================= --}}
                <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">

                    <div class="border-b border-slate-200 px-5 py-5 dark:border-slate-800 sm:px-6">
                        <div class="flex items-center gap-3">
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-cyan-100 text-cyan-700 dark:bg-cyan-900/30 dark:text-cyan-300">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M9 3.75h6A2.25 2.25 0 0 1 17.25 6v12A2.25 2.25 0 0 1 15 20.25H9A2.25 2.25 0 0 1 6.75 18V6A2.25 2.25 0 0 1 9 3.75Z"
                                    />
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M9.75 7.5h4.5m-4.5 3h4.5m-4.5 3h2.25"
                                    />
                                </svg>
                            </div>

                            <div>
                                <h3 class="text-base font-bold text-slate-800 dark:text-white">
                                    Información de la cotización
                                </h3>

                                <p class="text-sm text-slate-500 dark:text-slate-400">
                                    Datos generales del documento.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-6 lg:grid-cols-3">

                        {{-- Sucursal --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                                Sucursal
                            </label>

                            <div class="flex min-h-[46px] items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 dark:border-slate-700 dark:bg-slate-800">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5 shrink-0 text-cyan-600 dark:text-cyan-400"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M3.75 21h16.5M5.25 21V5.25L12 2.25l6.75 3V21M8.25 21v-5.25h7.5V21M8.25 7.5h.008v.008H8.25V7.5Zm3.75 0h.008v.008H12V7.5Zm3.75 0h.008v.008h-.008V7.5ZM8.25 11.25h.008v.008H8.25v-.008Zm3.75 0h.008v.008H12v-.008Zm3.75 0h.008v.008h-.008v-.008Z"
                                    />
                                </svg>

                                <span class="text-sm font-medium text-slate-700 dark:text-slate-200">
                                    {{ $activeBranch->nombre }}
                                </span>
                            </div>

                            <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">
                                Sucursal activa del sistema.
                            </p>
                        </div>

                        {{-- Cliente --}}
                        <div class="sm:col-span-2 lg:col-span-2">
                            <label
                                for="customer_id"
                                class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200"
                            >
                                Cliente <span class="text-red-500">*</span>
                            </label>

                            <select
                                id="customer_id"
                                name="customer_id"
                                x-ref="customerSelect"
                                x-model="customerId"
                                @change="loadCustomer()"
                                required
                                class="w-full rounded-xl border-slate-300 bg-white text-sm text-slate-800 shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                            >
                                <option value="">
                                    Selecciona un cliente
                                </option>

                                @foreach ($customers as $customer)
                                    <option
                                        value="{{ $customer->id }}"
                                        data-nombre="{{ $customer->nombre }}"
                                        data-apellido-paterno="{{ $customer->apellido_paterno }}"
                                        data-apellido-materno="{{ $customer->apellido_materno }}"
                                        data-telefono="{{ $customer->telefono }}"
                                        data-whatsapp="{{ $customer->whatsapp }}"
                                        data-correo="{{ $customer->correo }}"
                                        data-pais="{{ $customer->pais }}"
                                        data-codigo-postal="{{ $customer->codigo_postal }}"
                                        data-estado="{{ $customer->estado }}"
                                        data-municipio="{{ $customer->municipio }}"
                                        data-colonia="{{ $customer->colonia }}"
                                        data-calle="{{ $customer->calle }}"
                                        data-numero-exterior="{{ $customer->numero_exterior }}"
                                        data-numero-interior="{{ $customer->numero_interior }}"
                                        {{ old('customer_id') == $customer->id ? 'selected' : '' }}
                                    >
                                        {{ trim($customer->nombre . ' ' . $customer->apellido_paterno . ' ' . $customer->apellido_materno) }}
                                        @if ($customer->telefono)
                                            — {{ $customer->telefono }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>

                            <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">
                                Solo se muestran clientes de la sucursal activa.
                            </p>
                        </div>

                        {{-- Información automática del cliente --}}
                        <div
                            x-show="customer"
                            x-transition
                            class="sm:col-span-2 lg:col-span-3"
                        >
                            <div class="rounded-2xl border border-cyan-100 bg-cyan-50/60 p-4 dark:border-cyan-900/40 dark:bg-cyan-950/20">

                                <div class="mb-4 flex items-center gap-3">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-100 text-cyan-700 dark:bg-cyan-900/40 dark:text-cyan-300">
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="h-5 w-5"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M15.75 6.75a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0"
                                            />
                                        </svg>
                                    </div>

                                    <div>
                                        <h4
                                            class="text-sm font-bold text-slate-800 dark:text-white"
                                            x-text="customer.fullName"
                                        ></h4>

                                        <p class="text-xs text-slate-500 dark:text-slate-400">
                                            Información del cliente seleccionado
                                        </p>
                                    </div>
                                </div>

                                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">

                                    <div>
                                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                                            Teléfono
                                        </p>

                                        <p
                                            class="mt-1 text-sm font-medium text-slate-700 dark:text-slate-200"
                                            x-text="customer.telefono || 'No registrado'"
                                        ></p>
                                    </div>

                                    <div>
                                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                                            WhatsApp
                                        </p>

                                        <p
                                            class="mt-1 text-sm font-medium text-slate-700 dark:text-slate-200"
                                            x-text="customer.whatsapp || 'No registrado'"
                                        ></p>
                                    </div>

                                    <div>
                                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                                            Correo
                                        </p>

                                        <p
                                            class="mt-1 break-all text-sm font-medium text-slate-700 dark:text-slate-200"
                                            x-text="customer.correo || 'No registrado'"
                                        ></p>
                                    </div>

                                    <div>
                                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                                            Código postal
                                        </p>

                                        <p
                                            class="mt-1 text-sm font-medium text-slate-700 dark:text-slate-200"
                                            x-text="customer.codigo_postal || 'No registrado'"
                                        ></p>
                                    </div>

                                    <div class="sm:col-span-2 lg:col-span-4">
                                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                                            Dirección
                                        </p>

                                        <p
                                            class="mt-1 text-sm font-medium text-slate-700 dark:text-slate-200"
                                            x-text="customer.address || 'No registrada'"
                                        ></p>
                                    </div>

                                </div>
                            </div>
                        </div>

                        {{-- Fecha creación --}}
                        <div>
                            <label
                                for="fecha_creacion"
                                class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200"
                            >
                                Fecha de creación <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="date"
                                id="fecha_creacion"
                                name="fecha_creacion"
                                value="{{ old('fecha_creacion', now()->format('Y-m-d')) }}"
                                required
                                class="w-full rounded-xl border-slate-300 bg-white text-sm text-slate-800 shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                            >
                        </div>

                        {{-- Fecha vencimiento --}}
                        <div>
                            <label
                                for="fecha_vencimiento"
                                class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200"
                            >
                                Fecha de vencimiento
                            </label>

                            <input
                                type="date"
                                id="fecha_vencimiento"
                                name="fecha_vencimiento"
                                value="{{ old('fecha_vencimiento', now()->addDays(7)->format('Y-m-d')) }}"
                                class="w-full rounded-xl border-slate-300 bg-white text-sm text-slate-800 shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                            >
                        </div>

                        {{-- Vendedor --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                                Vendedor
                            </label>

                            <div class="flex min-h-[46px] items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 dark:border-slate-700 dark:bg-slate-800">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-cyan-100 text-cyan-700 dark:bg-cyan-900/40 dark:text-cyan-300">
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="h-5 w-5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M15.75 6.75a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0"
                                        />
                                    </svg>
                                </div>

                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-slate-800 dark:text-white">
                                        {{ $vendedor->name }}
                                    </p>

                                    <p class="text-xs text-slate-500 dark:text-slate-400">
                                        Usuario responsable
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Tipo de precio --}}
                        <div class="sm:col-span-2 lg:col-span-3">
                            <label
                                for="tipo_precio"
                                class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200"
                            >
                                Tipo de precio <span class="text-red-500">*</span>
                            </label>

                            <select
                                id="tipo_precio"
                                name="tipo_precio"
                                x-model="priceType"
                                @change="updateAllProductPrices()"
                                required
                                class="w-full rounded-xl border-slate-300 bg-white text-sm text-slate-800 shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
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

                            <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">
                                Se utilizará para determinar el precio de los productos agregados.
                            </p>
                        </div>

                    </div>
                </section>


                {{-- ========================================================= --}}
                {{-- CONCEPTOS --}}
                {{-- ========================================================= --}}
                <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">

                    <div class="border-b border-slate-200 px-5 py-5 dark:border-slate-800 sm:px-6">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                            <div class="flex items-center gap-3">
                                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-100 text-violet-700 dark:bg-violet-900/30 dark:text-violet-300">
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="h-5 w-5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M3.75 6.75A2.25 2.25 0 0 1 6 4.5h12a2.25 2.25 0 0 1 2.25 2.25v10.5A2.25 2.25 0 0 1 18 19.5H6a2.25 2.25 0 0 1-2.25-2.25V6.75Z"
                                        />
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M8.25 8.25h7.5m-7.5 3.75h7.5m-7.5 3.75h4.5"
                                        />
                                    </svg>
                                </div>

                                <div>
                                    <h3 class="text-base font-bold text-slate-800 dark:text-white">
                                        Productos y servicios
                                    </h3>

                                    <p class="text-sm text-slate-500 dark:text-slate-400">
                                        Agrega productos, servicios o combos a la cotización.
                                    </p>
                                </div>
                            </div>

                            <button
                                type="button"
                                @click="openCatalog()"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-cyan-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-cyan-700 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900"
                            >
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 5.25v13.5m6.75-6.75H5.25"
                                    />
                                </svg>

                                Agregar concepto
                            </button>
                        </div>
                    </div>

                    {{-- Tabla --}}
                    <div class="p-5 sm:p-6">

                        <div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700">

                            <div class="overflow-x-auto">
                                <table class="min-w-[950px] w-full divide-y divide-slate-200 dark:divide-slate-700">

                                    <thead class="bg-slate-50 dark:bg-slate-800/80">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                                Producto/Servicio
                                            </th>

                                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                                Descripción
                                            </th>

                                            <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                                Precio
                                            </th>

                                            <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                                Descuento%
                                            </th>

                                            <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                                Cantidad
                                            </th>

                                            <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                                Total
                                            </th>

                                            <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                                Acciones
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody class="divide-y divide-slate-200 bg-white dark:divide-slate-700 dark:bg-slate-900">

                                        {{-- Sin conceptos --}}
                                        <template x-if="items.length === 0">
                                            <tr>
                                                <td colspan="7" class="px-6 py-12 text-center">

                                                    <div class="mx-auto flex max-w-md flex-col items-center">

                                                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-slate-800 dark:text-slate-500">
                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                class="h-7 w-7"
                                                                fill="none"
                                                                viewBox="0 0 24 24"
                                                                stroke="currentColor"
                                                                stroke-width="1.5"
                                                            >
                                                                <path
                                                                    stroke-linecap="round"
                                                                    stroke-linejoin="round"
                                                                    d="M3.75 6.75A2.25 2.25 0 0 1 6 4.5h12a2.25 2.25 0 0 1 2.25 2.25v10.5A2.25 2.25 0 0 1 18 19.5H6a2.25 2.25 0 0 1-2.25-2.25V6.75Z"
                                                                />
                                                                <path
                                                                    stroke-linecap="round"
                                                                    stroke-linejoin="round"
                                                                    d="M12 8.25v7.5m3.75-3.75h-7.5"
                                                                />
                                                            </svg>
                                                        </div>

                                                        <p class="mt-4 text-sm font-semibold text-slate-700 dark:text-slate-200">
                                                            Aún no hay conceptos agregados
                                                        </p>

                                                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                                            Agrega productos, servicios o combos para comenzar.
                                                        </p>

                                                        <button
                                                            type="button"
                                                            @click="openCatalog()"
                                                            class="mt-4 text-sm font-semibold text-cyan-600 hover:text-cyan-700 dark:text-cyan-400 dark:hover:text-cyan-300"
                                                        >
                                                            Explorar catálogo
                                                        </button>

                                                    </div>

                                                </td>
                                            </tr>
                                        </template>

                                        {{-- Conceptos --}}
                                        <template
                                            x-for="(item, index) in items"
                                            :key="item.key"
                                        >
                                            <tr class="transition hover:bg-slate-50 dark:hover:bg-slate-800/40">

                                                {{-- Producto / Servicio --}}
                                                <td class="px-4 py-4 align-top">
                                                    <div class="min-w-[190px]">
                                                        <p
                                                            class="text-sm font-semibold text-slate-800 dark:text-white"
                                                            x-text="item.nombre"
                                                        ></p>

                                                        <span
                                                            class="mt-1 inline-flex rounded-full px-2 py-0.5 text-[11px] font-semibold"
                                                            :class="{
                                                                'bg-cyan-100 text-cyan-700 dark:bg-cyan-900/40 dark:text-cyan-300': item.tipo === 'producto',
                                                                'bg-violet-100 text-violet-700 dark:bg-violet-900/40 dark:text-violet-300': item.tipo === 'servicio',
                                                                'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300': item.tipo === 'servicio_combo'
                                                            }"
                                                            x-text="typeLabel(item.tipo)"
                                                        ></span>
                                                    </div>
                                                </td>

                                                {{-- Descripción --}}
                                                <td class="px-4 py-4 align-top">
                                                    <p
                                                        class="max-w-[280px] text-sm leading-5 text-slate-600 dark:text-slate-300"
                                                        x-text="item.descripcion || 'Sin descripción'"
                                                    ></p>
                                                </td>

                                                {{-- Precio --}}
                                                <td class="whitespace-nowrap px-4 py-4 text-right align-top">
                                                    <span
                                                        class="text-sm font-medium text-slate-700 dark:text-slate-200"
                                                        x-text="money(item.precio_unitario)"
                                                    ></span>
                                                </td>

                                                {{-- Descuento % --}}
                                                <td class="whitespace-nowrap px-4 py-4 text-right align-top">
                                                    <span
                                                        class="text-sm font-medium text-slate-700 dark:text-slate-200"
                                                        x-text="formatPercent(item.descuento_porcentaje)"
                                                    ></span>

                                                    <p
                                                        x-show="item.descuento > 0"
                                                        class="mt-0.5 text-xs text-slate-400 dark:text-slate-500"
                                                        x-text="'-' + money(item.descuento)"
                                                    ></p>
                                                </td>

                                                {{-- Cantidad --}}
                                                <td class="whitespace-nowrap px-4 py-4 text-right align-top">
                                                    <span
                                                        class="text-sm font-medium text-slate-700 dark:text-slate-200"
                                                        x-text="formatQuantity(item.cantidad)"
                                                    ></span>
                                                </td>

                                                {{-- Total --}}
                                                <td class="whitespace-nowrap px-4 py-4 text-right align-top">
                                                    <span
                                                        class="text-sm font-bold text-slate-900 dark:text-white"
                                                        x-text="money(item.total)"
                                                    ></span>
                                                </td>

                                                {{-- Acciones --}}
                                                <td class="px-4 py-4 text-center align-top">
                                                    <button
                                                        type="button"
                                                        @click="removeItem(index)"
                                                        title="Quitar"
                                                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-red-600 transition hover:bg-red-50 hover:text-red-700 dark:text-red-400 dark:hover:bg-red-950/30"
                                                    >
                                                        <svg
                                                            xmlns="http://www.w3.org/2000/svg"
                                                            class="h-5 w-5"
                                                            fill="none"
                                                            viewBox="0 0 24 24"
                                                            stroke="currentColor"
                                                            stroke-width="1.8"
                                                        >
                                                            <path
                                                                stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                                d="M6 7.5h12M9.75 7.5V5.25h4.5V7.5m-6.75 0 .75 11.25h7.5L16.5 7.5M10.5 11.25v4.5m3-4.5v4.5"
                                                            />
                                                        </svg>
                                                    </button>
                                                </td>

                                            </tr>
                                        </template>

                                    </tbody>

                                </table>
                            </div>

                        </div>

                        {{-- Vista móvil --}}
                        <div class="mt-4 space-y-3 md:hidden">

                            <template x-for="(item, index) in items" :key="'mobile-' + item.key">
                                <div class="rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-700 dark:bg-slate-900">

                                    <div class="flex items-start justify-between gap-3">

                                        <div class="min-w-0">
                                            <p
                                                class="text-sm font-bold text-slate-800 dark:text-white"
                                                x-text="item.nombre"
                                            ></p>

                                            <span
                                                class="mt-1 inline-flex rounded-full px-2 py-0.5 text-[11px] font-semibold"
                                                :class="{
                                                    'bg-cyan-100 text-cyan-700 dark:bg-cyan-900/40 dark:text-cyan-300': item.tipo === 'producto',
                                                    'bg-violet-100 text-violet-700 dark:bg-violet-900/40 dark:text-violet-300': item.tipo === 'servicio',
                                                    'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300': item.tipo === 'servicio_combo'
                                                }"
                                                x-text="typeLabel(item.tipo)"
                                            ></span>
                                        </div>

                                        <button
                                            type="button"
                                            @click="removeItem(index)"
                                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/30"
                                            title="Quitar"
                                        >
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                class="h-5 w-5"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    d="M6 7.5h12M9.75 7.5V5.25h4.5V7.5m-6.75 0 .75 11.25h7.5L16.5 7.5M10.5 11.25v4.5m3-4.5v4.5"
                                                />
                                            </svg>
                                        </button>

                                    </div>

                                    <p
                                        class="mt-3 text-sm text-slate-500 dark:text-slate-400"
                                        x-text="item.descripcion || 'Sin descripción'"
                                    ></p>

                                    <div class="mt-4 grid grid-cols-2 gap-3 text-sm">

                                        <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-800">
                                            <p class="text-xs text-slate-400">Precio</p>
                                            <p
                                                class="mt-1 font-semibold text-slate-800 dark:text-white"
                                                x-text="money(item.precio_unitario)"
                                            ></p>
                                        </div>

                                        <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-800">
                                            <p class="text-xs text-slate-400">Descuento</p>
                                            <p
                                                class="mt-1 font-semibold text-slate-800 dark:text-white"
                                                x-text="formatPercent(item.descuento_porcentaje)"
                                            ></p>
                                        </div>

                                        <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-800">
                                            <p class="text-xs text-slate-400">Cantidad</p>
                                            <p
                                                class="mt-1 font-semibold text-slate-800 dark:text-white"
                                                x-text="formatQuantity(item.cantidad)"
                                            ></p>
                                        </div>

                                        <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-800">
                                            <p class="text-xs text-slate-400">Total</p>
                                            <p
                                                class="mt-1 font-bold text-slate-900 dark:text-white"
                                                x-text="money(item.total)"
                                            ></p>
                                        </div>

                                    </div>
                                </div>
                            </template>

                        </div>

                    </div>
                </section>


                {{-- ========================================================= --}}
                {{-- TOTALES --}}
                {{-- ========================================================= --}}
                <section class="rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">

                    <div class="grid gap-6 p-5 sm:p-6 lg:grid-cols-[1fr_360px]">

                        <div class="hidden lg:block">
                            <div class="flex h-full items-center rounded-2xl border border-dashed border-slate-200 bg-slate-50 p-6 dark:border-slate-700 dark:bg-slate-800/40">
                                <div>
                                    <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">
                                        Resumen de la cotización
                                    </p>

                                    <p class="mt-2 max-w-lg text-sm leading-6 text-slate-500 dark:text-slate-400">
                                        Revisa los conceptos agregados antes de guardar la cotización.
                                        Los precios definitivos serán validados nuevamente por el sistema.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5 dark:border-slate-700 dark:bg-slate-800/50">

                            <div class="space-y-4">

                                <div class="flex items-center justify-between gap-4">
                                    <span class="text-sm text-slate-500 dark:text-slate-400">
                                        Subtotal
                                    </span>

                                    <span
                                        class="text-sm font-semibold text-slate-800 dark:text-white"
                                        x-text="money(subtotal)"
                                    ></span>
                                </div>

                                <div class="flex items-center justify-between gap-4">
                                    <span class="text-sm text-slate-500 dark:text-slate-400">
                                        Descuento
                                    </span>

                                    <span
                                        class="text-sm font-semibold text-red-600 dark:text-red-400"
                                        x-text="'-' + money(discountTotal)"
                                    ></span>
                                </div>

                                <div class="border-t border-slate-200 pt-4 dark:border-slate-700">
                                    <div class="flex items-end justify-between gap-4">
                                        <span class="text-base font-bold text-slate-800 dark:text-white">
                                            Total
                                        </span>

                                        <span
                                            class="text-2xl font-black text-cyan-700 dark:text-cyan-400"
                                            x-text="money(grandTotal)"
                                        ></span>
                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>
                </section>


                {{-- ========================================================= --}}
                {{-- NOTAS --}}
                {{-- ========================================================= --}}
                <section class="rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">

                    <div class="p-5 sm:p-6">

                        <div class="mb-4 flex items-center gap-3">

                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M16.862 4.487 18.55 6.175a1.875 1.875 0 0 1 0 2.652L8.25 19.127 4.5 20.25l1.123-3.75L15.54 6.175a1.875 1.875 0 0 1 2.652 0Z"
                                    />
                                </svg>
                            </div>

                            <div>
                                <h3 class="text-base font-bold text-slate-800 dark:text-white">
                                    Notas
                                </h3>

                                <p class="text-sm text-slate-500 dark:text-slate-400">
                                    Información adicional de la cotización.
                                </p>
                            </div>

                        </div>

                        <textarea
                            name="notas"
                            x-model="notas"
                            rows="4"
                            maxlength="5000"
                            placeholder="Escribe aquí observaciones, condiciones, aclaraciones o información adicional..."
                            class="w-full rounded-xl border-slate-300 bg-white text-sm text-slate-800 shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:placeholder-slate-500"
                        >{{ old('notas') }}</textarea>

                        <div class="mt-2 flex justify-end">
                            <span class="text-xs text-slate-400 dark:text-slate-500">
                                Máximo 5000 caracteres
                            </span>
                        </div>

                    </div>
                </section>


                {{-- ========================================================= --}}
                {{-- BOTONES --}}
                {{-- ========================================================= --}}
                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">

                    <a
                        href="{{ route('quotations.index') }}"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800"
                    >
                        Cancelar
                    </a>

                    <button
                        type="submit"
                        :disabled="submitting"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-cyan-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-cyan-700 disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        <svg
                            x-show="!submitting"
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.8"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 4.5v15m7.5-7.5h-15"
                            />
                        </svg>

                        <svg
                            x-show="submitting"
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5 animate-spin"
                            fill="none"
                            viewBox="0 0 24 24"
                        >
                            <circle
                                cx="12"
                                cy="12"
                                r="9"
                                stroke="currentColor"
                                stroke-width="3"
                                class="opacity-25"
                            />
                            <path
                                d="M21 12a9 9 0 0 0-9-9"
                                stroke="currentColor"
                                stroke-width="3"
                            />
                        </svg>

                        <span x-text="submitting ? 'Guardando...' : 'Guardar cotización'"></span>
                    </button>

                </div>

            </form>
        </div>


        {{-- ================================================================ --}}
        {{-- MODAL DE CATÁLOGO --}}
        {{-- ================================================================ --}}
        <div
            x-show="catalogOpen"
            x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-5"
            style="display: none;"
        >

            <div
                class="absolute inset-0 bg-slate-950/60 backdrop-blur-sm"
                @click="closeCatalog()"
            ></div>

            <div
                x-show="catalogOpen"
                x-transition
                class="relative flex max-h-[94vh] w-full max-w-6xl flex-col overflow-hidden rounded-2xl bg-white shadow-2xl dark:bg-slate-900"
                @keydown.escape.window="closeCatalog()"
            >

                {{-- Header modal --}}
                <div class="border-b border-slate-200 p-4 dark:border-slate-800 sm:p-5">

                    <div class="flex items-start justify-between gap-4">

                        <div class="flex min-w-0 items-center gap-3">

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-cyan-100 text-cyan-700 dark:bg-cyan-900/30 dark:text-cyan-300">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M3.75 6.75A2.25 2.25 0 0 1 6 4.5h12a2.25 2.25 0 0 1 2.25 2.25v10.5A2.25 2.25 0 0 1 18 19.5H6a2.25 2.25 0 0 1-2.25-2.25V6.75Z"
                                    />
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M8.25 8.25h7.5m-7.5 3.75h7.5m-7.5 3.75h4.5"
                                    />
                                </svg>
                            </div>

                            <div class="min-w-0">
                                <h3 class="truncate text-lg font-bold text-slate-800 dark:text-white">
                                    Catálogo
                                </h3>

                                <p class="text-sm text-slate-500 dark:text-slate-400">
                                    Selecciona un producto, servicio o combo.
                                </p>
                            </div>

                        </div>

                        <button
                            type="button"
                            @click="closeCatalog()"
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-700 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white"
                            title="Cerrar"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M6 6l12 12M18 6 6 18"
                                />
                            </svg>
                        </button>

                    </div>


                    {{-- Tabs --}}
                    <div class="mt-5 grid grid-cols-2 gap-2 sm:grid-cols-4">

                        <button
                            type="button"
                            @click="catalogTab = 'todos'"
                            class="rounded-xl px-3 py-2.5 text-sm font-semibold transition"
                            :class="catalogTab === 'todos'
                                ? 'bg-cyan-600 text-white'
                                : 'bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700'"
                        >
                            Todo el catálogo
                        </button>

                        <button
                            type="button"
                            @click="catalogTab = 'productos'"
                            class="rounded-xl px-3 py-2.5 text-sm font-semibold transition"
                            :class="catalogTab === 'productos'
                                ? 'bg-cyan-600 text-white'
                                : 'bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700'"
                        >
                            Productos
                        </button>

                        <button
                            type="button"
                            @click="catalogTab = 'servicios'"
                            class="rounded-xl px-3 py-2.5 text-sm font-semibold transition"
                            :class="catalogTab === 'servicios'
                                ? 'bg-cyan-600 text-white'
                                : 'bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700'"
                        >
                            Servicios
                        </button>

                        <button
                            type="button"
                            @click="catalogTab = 'combos'"
                            class="rounded-xl px-3 py-2.5 text-sm font-semibold transition"
                            :class="catalogTab === 'combos'
                                ? 'bg-cyan-600 text-white'
                                : 'bg-slate-100 text-slate-800 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700'"
                        >
                            Combos
                        </button>

                    </div>

                    {{-- Buscador --}}
                    <div class="relative mt-4">

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.8"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="m21 21-4.35-4.35m1.1-5.4a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0Z"
                            />
                        </svg>

                        <input
                            type="search"
                            x-model="catalogSearch"
                            placeholder="Buscar por nombre, código o descripción..."
                            class="w-full rounded-xl border-slate-300 bg-white py-3 pl-10 pr-4 text-sm text-slate-800 shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:placeholder-slate-500"
                        >

                    </div>

                </div>


                {{-- Contenido --}}
                <div class="min-h-0 flex-1 overflow-y-auto p-4 sm:p-5">

                    {{-- TODO --}}
                    <div x-show="catalogTab === 'todos'" class="space-y-6">

                        {{-- Productos --}}
                        <div>
                            <div class="mb-3 flex items-center justify-between">
                                <div>
                                    <h4 class="text-sm font-bold text-slate-800 dark:text-white">
                                        Productos
                                    </h4>

                                    <p class="text-xs text-slate-500 dark:text-slate-400">
                                        Productos disponibles en la sucursal activa.
                                    </p>
                                </div>

                                <span class="text-xs font-medium text-slate-400">
                                    <span x-text="filteredProducts.length"></span>
                                    encontrados
                                </span>
                            </div>

                            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">

                                <template
                                    x-for="product in filteredProducts"
                                    :key="'all-product-' + product.id"
                                >
                                    <button
                                        type="button"
                                        @click="selectProduct(product)"
                                        class="group rounded-2xl border border-slate-200 bg-white p-4 text-left transition hover:border-cyan-400 hover:shadow-md dark:border-slate-700 dark:bg-slate-800 dark:hover:border-cyan-600"
                                    >
                                        <div class="flex items-start justify-between gap-3">

                                            <div class="min-w-0">
                                                <p
                                                    class="truncate text-sm font-bold text-slate-800 group-hover:text-cyan-700 dark:text-white dark:group-hover:text-cyan-300"
                                                    x-text="product.nombre"
                                                ></p>

                                                <p
                                                    class="mt-1 text-xs text-slate-400"
                                                    x-text="product.codigo || 'Sin código'"
                                                ></p>
                                            </div>

                                            <span class="rounded-lg bg-cyan-100 px-2 py-1 text-[10px] font-bold text-cyan-700 dark:bg-cyan-900/40 dark:text-cyan-300">
                                                Producto
                                            </span>

                                        </div>

                                        <div class="mt-4 flex items-center justify-between gap-3">
                                            <span class="text-xs text-slate-500 dark:text-slate-400">
                                                Precio
                                            </span>

                                            <span
                                                class="text-sm font-bold text-slate-800 dark:text-white"
                                                x-text="money(productPrice(product))"
                                            ></span>
                                        </div>
                                    </button>
                                </template>

                            </div>
                        </div>


                        {{-- Servicios --}}
                        <div>
                            <div class="mb-3 flex items-center justify-between">
                                <div>
                                    <h4 class="text-sm font-bold text-slate-800 dark:text-white">
                                        Servicios
                                    </h4>

                                    <p class="text-xs text-slate-500 dark:text-slate-400">
                                        Servicios activos disponibles.
                                    </p>
                                </div>

                                <span class="text-xs font-medium text-slate-400">
                                    <span x-text="filteredServices.length"></span>
                                    encontrados
                                </span>
                            </div>

                            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">

                                <template
                                    x-for="service in filteredServices"
                                    :key="'all-service-' + service.id"
                                >
                                    <button
                                        type="button"
                                        @click="selectService(service)"
                                        class="group rounded-2xl border border-slate-200 bg-white p-4 text-left transition hover:border-violet-400 hover:shadow-md dark:border-slate-700 dark:bg-slate-800 dark:hover:border-violet-600"
                                    >
                                        <div class="flex items-start justify-between gap-3">

                                            <div class="min-w-0">
                                                <p
                                                    class="truncate text-sm font-bold text-slate-800 group-hover:text-violet-700 dark:text-white dark:group-hover:text-violet-300"
                                                    x-text="service.nombre"
                                                ></p>

                                                <p
                                                    class="mt-1 text-xs text-slate-400"
                                                    x-text="service.codigo || 'Sin código'"
                                                ></p>
                                            </div>

                                            <span class="rounded-lg bg-violet-100 px-2 py-1 text-[10px] font-bold text-violet-700 dark:bg-violet-900/40 dark:text-violet-300">
                                                Servicio
                                            </span>

                                        </div>

                                        <div class="mt-4 flex items-center justify-between gap-3">
                                            <span class="text-xs text-slate-500 dark:text-slate-400">
                                                Precio
                                            </span>

                                            <span
                                                class="text-sm font-bold text-slate-800 dark:text-white"
                                                x-text="money(service.precio)"
                                            ></span>
                                        </div>
                                    </button>
                                </template>

                            </div>
                        </div>


                        {{-- Combos --}}
                        <div>
                            <div class="mb-3 flex items-center justify-between">
                                <div>
                                    <h4 class="text-sm font-bold text-slate-800 dark:text-white">
                                        Combos
                                    </h4>

                                    <p class="text-xs text-slate-500 dark:text-slate-400">
                                        Combos disponibles en la sucursal activa.
                                    </p>
                                </div>

                                <span class="text-xs font-medium text-slate-400">
                                    <span x-text="filteredCombos.length"></span>
                                    encontrados
                                </span>
                            </div>

                            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">

                                <template
                                    x-for="combo in filteredCombos"
                                    :key="'all-combo-' + combo.id"
                                >
                                    <button
                                        type="button"
                                        @click="selectCombo(combo)"
                                        class="group rounded-2xl border border-slate-200 bg-white p-4 text-left transition hover:border-amber-400 hover:shadow-md dark:border-slate-700 dark:bg-slate-800 dark:hover:border-amber-600"
                                    >
                                        <div class="flex items-start justify-between gap-3">

                                            <div class="min-w-0">
                                                <p
                                                    class="truncate text-sm font-bold text-slate-800 group-hover:text-amber-700 dark:text-white dark:group-hover:text-amber-300"
                                                    x-text="combo.nombre"
                                                ></p>

                                                <p
                                                    class="mt-1 text-xs text-slate-400"
                                                    x-text="combo.codigo || 'Sin código'"
                                                ></p>
                                            </div>

                                            <span class="rounded-lg bg-amber-100 px-2 py-1 text-[10px] font-bold text-amber-700 dark:bg-amber-900/40 dark:text-amber-300">
                                                Combo
                                            </span>

                                        </div>

                                        <div class="mt-4 flex items-center justify-between gap-3">
                                            <span class="text-xs text-slate-500 dark:text-slate-400">
                                                Precio
                                            </span>

                                            <span
                                                class="text-sm font-bold text-slate-800 dark:text-white"
                                                x-text="money(combo.precio_venta)"
                                            ></span>
                                        </div>
                                    </button>
                                </template>

                            </div>
                        </div>

                    </div>


                    {{-- PRODUCTOS --}}
                    <div
                        x-show="catalogTab === 'productos'"
                        class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3"
                    >
                        <template
                            x-for="product in filteredProducts"
                            :key="'product-' + product.id"
                        >
                            <button
                                type="button"
                                @click="selectProduct(product)"
                                class="group rounded-2xl border border-slate-200 bg-white p-4 text-left transition hover:border-cyan-400 hover:shadow-md dark:border-slate-700 dark:bg-slate-800 dark:hover:border-cyan-600"
                            >
                                <div class="flex items-start justify-between gap-3">

                                    <div class="min-w-0">
                                        <p
                                            class="truncate text-sm font-bold text-slate-800 group-hover:text-cyan-700 dark:text-white dark:group-hover:text-cyan-300"
                                            x-text="product.nombre"
                                        ></p>

                                        <p
                                            class="mt-1 text-xs text-slate-400"
                                            x-text="product.codigo || 'Sin código'"
                                        ></p>
                                    </div>

                                    <span class="rounded-lg bg-cyan-100 px-2 py-1 text-[10px] font-bold text-cyan-700 dark:bg-cyan-900/40 dark:text-cyan-300">
                                        Producto
                                    </span>

                                </div>

                                <p
                                    class="mt-3 line-clamp-2 text-xs text-slate-500 dark:text-slate-400"
                                    x-text="product.descripcion || 'Sin descripción'"
                                ></p>

                                <div class="mt-4 flex items-center justify-between">
                                    <span class="text-xs text-slate-400">
                                        Precio
                                    </span>

                                    <span
                                        class="font-bold text-slate-800 dark:text-white"
                                        x-text="money(productPrice(product))"
                                    ></span>
                                </div>
                            </button>
                        </template>

                        <div
                            x-show="filteredProducts.length === 0"
                            class="col-span-full rounded-2xl border border-dashed border-slate-300 py-12 text-center dark:border-slate-700"
                        >
                            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                                No se encontraron productos.
                            </p>
                        </div>
                    </div>


                    {{-- SERVICIOS --}}
                    <div
                        x-show="catalogTab === 'servicios'"
                        class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3"
                    >
                        <template
                            x-for="service in filteredServices"
                            :key="'service-' + service.id"
                        >
                            <button
                                type="button"
                                @click="selectService(service)"
                                class="group rounded-2xl border border-slate-200 bg-white p-4 text-left transition hover:border-violet-400 hover:shadow-md dark:border-slate-700 dark:bg-slate-800 dark:hover:border-violet-600"
                            >
                                <div class="flex items-start justify-between gap-3">

                                    <div class="min-w-0">
                                        <p
                                            class="truncate text-sm font-bold text-slate-800 group-hover:text-violet-700 dark:text-white dark:group-hover:text-violet-300"
                                            x-text="service.nombre"
                                        ></p>

                                        <p
                                            class="mt-1 text-xs text-slate-400"
                                            x-text="service.codigo || 'Sin código'"
                                        ></p>
                                    </div>

                                    <span class="rounded-lg bg-violet-100 px-2 py-1 text-[10px] font-bold text-violet-700 dark:bg-violet-900/40 dark:text-violet-300">
                                        Servicio
                                    </span>

                                </div>

                                <p
                                    class="mt-3 line-clamp-2 text-xs text-slate-500 dark:text-slate-400"
                                    x-text="service.descripcion || 'Sin descripción'"
                                ></p>

                                <div class="mt-4 flex items-center justify-between">
                                    <span class="text-xs text-slate-400">
                                        Precio
                                    </span>

                                    <span
                                        class="font-bold text-slate-800 dark:text-white"
                                        x-text="money(service.precio)"
                                    ></span>
                                </div>
                            </button>
                        </template>

                        <div
                            x-show="filteredServices.length === 0"
                            class="col-span-full rounded-2xl border border-dashed border-slate-300 py-12 text-center dark:border-slate-700"
                        >
                            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                                No se encontraron servicios.
                            </p>
                        </div>
                    </div>


                    {{-- COMBOS --}}
                    <div
                        x-show="catalogTab === 'combos'"
                        class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3"
                    >
                        <template
                            x-for="combo in filteredCombos"
                            :key="'combo-' + combo.id"
                        >
                            <button
                                type="button"
                                @click="selectCombo(combo)"
                                class="group rounded-2xl border border-slate-200 bg-white p-4 text-left transition hover:border-amber-400 hover:shadow-md dark:border-slate-700 dark:bg-slate-800 dark:hover:border-amber-600"
                            >
                                <div class="flex items-start justify-between gap-3">

                                    <div class="min-w-0">
                                        <p
                                            class="truncate text-sm font-bold text-slate-800 group-hover:text-amber-700 dark:text-white dark:group-hover:text-amber-300"
                                            x-text="combo.nombre"
                                        ></p>

                                        <p
                                            class="mt-1 text-xs text-slate-400"
                                            x-text="combo.codigo || 'Sin código'"
                                        ></p>
                                    </div>

                                    <span class="rounded-lg bg-amber-100 px-2 py-1 text-[10px] font-bold text-amber-700 dark:bg-amber-900/40 dark:text-amber-300">
                                        Combo
                                    </span>

                                </div>

                                <p
                                    class="mt-3 line-clamp-2 text-xs text-slate-500 dark:text-slate-400"
                                    x-text="combo.descripcion || 'Sin descripción'"
                                ></p>

                                <div class="mt-4 flex items-center justify-between">
                                    <span class="text-xs text-slate-400">
                                        Precio
                                    </span>

                                    <span
                                        class="font-bold text-slate-800 dark:text-white"
                                        x-text="money(combo.precio_venta)"
                                    ></span>
                                </div>
                            </button>
                        </template>

                        <div
                            x-show="filteredCombos.length === 0"
                            class="col-span-full rounded-2xl border border-dashed border-slate-300 py-12 text-center dark:border-slate-700"
                        >
                            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                                No se encontraron combos.
                            </p>
                        </div>
                    </div>

                </div>


                {{-- Footer modal --}}
                <div class="border-t border-slate-200 bg-slate-50 px-4 py-3 dark:border-slate-800 dark:bg-slate-900 sm:px-5">
                    <div class="flex items-center justify-between gap-3">

                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            <span x-text="catalogCount"></span>
                            conceptos disponibles
                        </p>

                        <button
                            type="button"
                            @click="closeCatalog()"
                            class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                        >
                            Cerrar
                        </button>

                    </div>
                </div>

            </div>
        </div>


        {{-- ================================================================ --}}
        {{-- MODAL EDITAR CONCEPTO --}}
        {{-- ================================================================ --}}
        <div
            x-show="itemModalOpen"
            x-transition.opacity
            class="fixed inset-0 z-[60] flex items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm"
            style="display: none;"
        >

            <div
                x-show="itemModalOpen"
                x-transition
                @click.outside="closeItemModal()"
                class="w-full max-w-xl overflow-hidden rounded-2xl bg-white shadow-2xl dark:bg-slate-900"
            >

                <div class="border-b border-slate-200 p-5 dark:border-slate-800">

                    <div class="flex items-start justify-between gap-4">

                        <div>
                            <h3 class="text-lg font-bold text-slate-800 dark:text-white">
                                Configurar concepto
                            </h3>

                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                Define cantidad y descuento para este concepto.
                            </p>
                        </div>

                        <button
                            type="button"
                            @click="closeItemModal()"
                            class="flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-slate-800"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M6 6l12 12M18 6 6 18"
                                />
                            </svg>
                        </button>

                    </div>

                </div>


                <div class="max-h-[70vh] overflow-y-auto p-5">

                    {{-- Nombre --}}
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                            Producto/Servicio
                        </label>

                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 dark:border-slate-700 dark:bg-slate-800">
                            <p
                                class="text-sm font-bold text-slate-800 dark:text-white"
                                x-text="itemForm.nombre || 'Sin seleccionar'"
                            ></p>

                            <p
                                class="mt-1 text-xs text-slate-500 dark:text-slate-400"
                                x-text="typeLabel(itemForm.tipo)"
                            ></p>
                        </div>
                    </div>


                    {{-- Descripción --}}
                    <div class="mt-4">
                        <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                            Descripción
                        </label>

                        <textarea
                            x-model="itemForm.descripcion"
                            rows="3"
                            class="w-full rounded-xl border-slate-300 bg-white text-sm text-slate-800 shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                        ></textarea>
                    </div>


                    <div class="mt-4 grid gap-4 sm:grid-cols-2">

                        {{-- Precio --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                                Precio unitario
                            </label>

                            <div class="relative">
                                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm text-slate-400">
                                    $
                                </span>

                                <input
                                    type="number"
                                    x-model.number="itemForm.precio_unitario"
                                    min="0"
                                    step="0.01"
                                    class="w-full rounded-xl border-slate-300 bg-slate-50 py-2.5 pl-8 pr-3 text-sm font-semibold text-slate-800 shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                                >
                            </div>

                            <p class="mt-1 text-xs text-slate-400">
                                Precio determinado por el tipo seleccionado.
                            </p>
                        </div>


                        {{-- Cantidad --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                                Cantidad
                            </label>

                            <input
                                type="number"
                                x-model.number="itemForm.cantidad"
                                @input="calculateItemForm()"
                                min="0.01"
                                step="0.01"
                                class="w-full rounded-xl border-slate-300 bg-white text-sm text-slate-800 shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                            >
                        </div>


                        {{-- Descuento --}}
                        <div class="sm:col-span-2">

                            <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                                Descuento
                            </label>

                            <div class="relative">

                                <input
                                    type="number"
                                    x-model.number="itemForm.descuento_porcentaje"
                                    @input="calculateItemForm()"
                                    min="0"
                                    max="100"
                                    step="0.01"
                                    placeholder="0"
                                    class="w-full rounded-xl border-slate-300 bg-white py-2.5 pl-3 pr-10 text-sm text-slate-800 shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                                >

                                <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-sm font-semibold text-slate-400">
                                    %
                                </span>

                            </div>

                            <p class="mt-1 text-xs text-slate-400">
                                El descuento se calcula sobre el importe de la línea.
                            </p>
                        </div>

                    </div>


                    {{-- Total línea --}}
                    <div class="mt-5 rounded-2xl border border-cyan-100 bg-cyan-50 p-4 dark:border-cyan-900/40 dark:bg-cyan-950/20">

                        <div class="flex items-center justify-between gap-4">

                            <div>
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                                    Total del concepto
                                </p>

                                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                    Importe después del descuento.
                                </p>
                            </div>

                            <p
                                class="text-2xl font-black text-cyan-700 dark:text-cyan-400"
                                x-text="money(itemForm.total)"
                            ></p>

                        </div>

                    </div>

                </div>


                <div class="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-900 sm:flex-row sm:justify-end">

                    <button
                        type="button"
                        @click="closeItemModal()"
                        class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                    >
                        Cancelar
                    </button>

                    <button
                        type="button"
                        @click="saveItem()"
                        class="rounded-xl bg-cyan-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-cyan-700"
                    >
                        Agregar concepto
                    </button>

                </div>

            </div>

        </div>


        {{-- ================================================================ --}}
        {{-- MODAL CREAR PRODUCTO --}}
        {{-- ================================================================ --}}
        <div
            x-show="productModalOpen"
            x-transition.opacity
            class="fixed inset-0 z-[70] flex items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm"
            style="display: none;"
        >

            <div
                x-show="productModalOpen"
                x-transition
                @click.outside="closeProductModal()"
                class="w-full max-w-2xl overflow-hidden rounded-2xl bg-white shadow-2xl dark:bg-slate-900"
            >

                <div class="flex items-start justify-between gap-4 border-b border-slate-200 p-5 dark:border-slate-800">

                    <div>
                        <h3 class="text-lg font-bold text-slate-800 dark:text-white">
                            Crear producto
                        </h3>

                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            El producto se registrará automáticamente en la sucursal activa.
                        </p>
                    </div>

                    <button
                        type="button"
                        @click="closeProductModal()"
                        class="flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-slate-800"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.8"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M6 6l12 12M18 6 6 18"
                            />
                        </svg>
                    </button>

                </div>


                <div class="max-h-[75vh] overflow-y-auto p-5">

                    <div class="grid gap-4 sm:grid-cols-2">

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                                Código
                            </label>

                            <input
                                type="text"
                                x-model="newProduct.codigo"
                                maxlength="100"
                                class="w-full rounded-xl border-slate-300 bg-white text-sm text-slate-800 shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                            >
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                                Nombre <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="text"
                                x-model="newProduct.nombre"
                                maxlength="255"
                                class="w-full rounded-xl border-slate-300 bg-white text-sm text-slate-800 shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                            >
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                                Categoría
                            </label>

                            <input
                                type="text"
                                x-model="newProduct.categoria"
                                maxlength="255"
                                class="w-full rounded-xl border-slate-300 bg-white text-sm text-slate-800 shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                            >
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                                Marca
                            </label>

                            <input
                                type="text"
                                x-model="newProduct.marca"
                                maxlength="255"
                                class="w-full rounded-xl border-slate-300 bg-white text-sm text-slate-800 shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                            >
                        </div>

                        <div class="sm:col-span-2">
                            <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                                Descripción
                            </label>

                            <textarea
                                x-model="newProduct.descripcion"
                                rows="3"
                                class="w-full rounded-xl border-slate-300 bg-white text-sm text-slate-800 shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                            ></textarea>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                                Precio público
                            </label>

                            <input
                                type="number"
                                x-model.number="newProduct.precio_publico"
                                min="0"
                                step="0.01"
                                class="w-full rounded-xl border-slate-300 bg-white text-sm text-slate-800 shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                            >
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                                Precio mayoreo
                            </label>

                            <input
                                type="number"
                                x-model.number="newProduct.precio_mayoreo"
                                min="0"
                                step="0.01"
                                class="w-full rounded-xl border-slate-300 bg-white text-sm text-slate-800 shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                            >
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                                Precio técnicos
                            </label>

                            <input
                                type="number"
                                x-model.number="newProduct.precio_tecnicos"
                                min="0"
                                step="0.01"
                                class="w-full rounded-xl border-slate-300 bg-white text-sm text-slate-800 shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                            >
                        </div>

                    </div>

                </div>


                <div class="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-900 sm:flex-row sm:justify-end">

                    <button
                        type="button"
                        @click="closeProductModal()"
                        class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                    >
                        Cancelar
                    </button>

                    <button
                        type="button"
                        @click="createProduct()"
                        :disabled="creatingProduct"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-cyan-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-cyan-700 disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        <svg
                            x-show="creatingProduct"
                            class="h-5 w-5 animate-spin"
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                        >
                            <circle
                                cx="12"
                                cy="12"
                                r="9"
                                stroke="currentColor"
                                stroke-width="3"
                                class="opacity-25"
                            />
                            <path
                                d="M21 12a9 9 0 0 0-9-9"
                                stroke="currentColor"
                                stroke-width="3"
                            />
                        </svg>

                        <span x-text="creatingProduct ? 'Creando...' : 'Crear producto'"></span>
                    </button>

                </div>

            </div>
        </div>

    </div>


    {{-- ================================================================ --}}
    {{-- ALPINE --}}
    {{-- ================================================================ --}}
    <script>
        function quotationBuilder() {
            return {
                customerId: @js(old('customer_id', '')),

                customer: null,

                priceType: @js(old('tipo_precio', 'publico')),

                notas: @js(old('notas', '')),

                products: @json($products->values()),

                services: @json($services->values()),

                serviceCombos: @json($serviceCombos->values()),

                items: [],

                catalogOpen: false,

                catalogTab: 'todos',

                catalogSearch: '',

                itemModalOpen: false,

                productModalOpen: false,

                editingIndex: null,

                submitting: false,

                creatingProduct: false,

                newProduct: {
                    codigo: '',
                    nombre: '',
                    categoria: '',
                    marca: '',
                    descripcion: '',
                    precio_publico: 0,
                    precio_mayoreo: 0,
                    precio_tecnicos: 0,
                },

                itemForm: {
                    key: null,
                    tipo: 'producto',
                    product_id: null,
                    service_id: null,
                    service_combo_id: null,
                    nombre: '',
                    descripcion: '',
                    cantidad: 1,
                    precio_unitario: 0,
                    descuento_porcentaje: 0,
                    descuento: 0,
                    total: 0,
                },

                init() {
                    this.loadCustomer();

                    this.$watch('customerId', () => {
                        this.loadCustomer();
                    });
                },

                get filteredProducts() {
                    const search = this.catalogSearch
                        .toLowerCase()
                        .trim();

                    if (!search) {
                        return this.products;
                    }

                    return this.products.filter(product => {
                        return [
                            product.nombre,
                            product.codigo,
                            product.descripcion,
                            product.categoria,
                            product.marca,
                        ]
                            .filter(Boolean)
                            .some(value =>
                                String(value)
                                    .toLowerCase()
                                    .includes(search)
                            );
                    });
                },

                get filteredServices() {
                    const search = this.catalogSearch
                        .toLowerCase()
                        .trim();

                    if (!search) {
                        return this.services;
                    }

                    return this.services.filter(service => {
                        return [
                            service.nombre,
                            service.codigo,
                            service.descripcion,
                            service.categoria,
                        ]
                            .filter(Boolean)
                            .some(value =>
                                String(value)
                                    .toLowerCase()
                                    .includes(search)
                            );
                    });
                },

                get filteredCombos() {
                    const search = this.catalogSearch
                        .toLowerCase()
                        .trim();

                    if (!search) {
                        return this.serviceCombos;
                    }

                    return this.serviceCombos.filter(combo => {
                        return [
                            combo.nombre,
                            combo.codigo,
                            combo.descripcion,
                        ]
                            .filter(Boolean)
                            .some(value =>
                                String(value)
                                    .toLowerCase()
                                    .includes(search)
                            );
                    });
                },

                get catalogCount() {
                    return (
                        this.filteredProducts.length +
                        this.filteredServices.length +
                        this.filteredCombos.length
                    );
                },

                get subtotal() {
                    return this.items.reduce(
                        (sum, item) => {
                            const cantidad = Number(item.cantidad) || 0;
                            const precio = Number(item.precio_unitario) || 0;

                            return sum + (cantidad * precio);
                        },
                        0
                    );
                },

                get discountTotal() {
                    return this.items.reduce(
                        (sum, item) => {
                            return sum + (Number(item.descuento) || 0);
                        },
                        0
                    );
                },

                get grandTotal() {
                    return Math.max(
                        0,
                        this.subtotal - this.discountTotal
                    );
                },

                typeLabel(tipo) {
                    if (tipo === 'producto') {
                        return 'Producto';
                    }

                    if (tipo === 'servicio') {
                        return 'Servicio';
                    }

                    return 'Combo';
                },

                priceTypeLabel() {
                    const labels = {
                        publico: 'Público',
                        mayoreo: 'Mayoreo',
                        tecnicos: 'Técnicos',
                        precio_2: 'Precio 2',
                        precio_3: 'Precio 3',
                        precio_4: 'Precio 4',
                        precio_5: 'Precio 5',
                        precio_6: 'Precio 6',
                    };

                    return labels[this.priceType] || 'Público';
                },

                loadCustomer() {
                    const select = this.$refs.customerSelect;

                    if (!select) {
                        return;
                    }

                    const option = select.options[select.selectedIndex];

                    if (!option || !option.value) {
                        this.customer = null;
                        return;
                    }

                    const nombre = option.dataset.nombre || '';
                    const apellidoPaterno =
                        option.dataset.apellidoPaterno || '';
                    const apellidoMaterno =
                        option.dataset.apellidoMaterno || '';

                    const fullName = [
                        nombre,
                        apellidoPaterno,
                        apellidoMaterno,
                    ]
                        .filter(Boolean)
                        .join(' ')
                        .trim();

                    const address = [
                        option.dataset.calle,
                        option.dataset.numeroExterior
                            ? `No. ${option.dataset.numeroExterior}`
                            : '',
                        option.dataset.numeroInterior
                            ? `Int. ${option.dataset.numeroInterior}`
                            : '',
                        option.dataset.colonia,
                        option.dataset.municipio,
                        option.dataset.estado,
                        option.dataset.codigoPostal
                            ? `CP ${option.dataset.codigoPostal}`
                            : '',
                    ]
                        .filter(Boolean)
                        .join(', ');

                    this.customer = {
                        id: Number(option.value),
                        fullName: fullName || 'Cliente',
                        telefono: option.dataset.telefono || '',
                        whatsapp: option.dataset.whatsapp || '',
                        correo: option.dataset.correo || '',
                        pais: option.dataset.pais || '',
                        codigo_postal: option.dataset.codigoPostal || '',
                        estado: option.dataset.estado || '',
                        municipio: option.dataset.municipio || '',
                        colonia: option.dataset.colonia || '',
                        calle: option.dataset.calle || '',
                        numero_exterior: option.dataset.numeroExterior || '',
                        numero_interior: option.dataset.numeroInterior || '',
                        address: address,
                    };
                },

                openCatalog() {
                    this.catalogOpen = true;
                    this.catalogTab = 'todos';
                    this.catalogSearch = '';
                },

                closeCatalog() {
                    this.catalogOpen = false;
                    this.catalogSearch = '';
                },

                openItemModal() {
                    this.itemModalOpen = true;
                },

                closeItemModal() {
                    this.itemModalOpen = false;
                    this.editingIndex = null;
                    this.clearItemForm();
                },

                clearItemForm() {
                    this.itemForm = {
                        key: null,
                        tipo: 'producto',
                        product_id: null,
                        service_id: null,
                        service_combo_id: null,
                        nombre: '',
                        descripcion: '',
                        cantidad: 1,
                        precio_unitario: 0,
                        descuento_porcentaje: 0,
                        descuento: 0,
                        total: 0,
                    };
                },

                selectProduct(product) {
                    this.clearItemForm();

                    this.itemForm.tipo = 'producto';

                    this.itemForm.product_id = Number(product.id);

                    this.itemForm.nombre = product.nombre || '';

                    this.itemForm.descripcion =
                        product.descripcion || '';

                    this.itemForm.precio_unitario =
                        Number(this.productPrice(product)) || 0;

                    this.itemForm.cantidad = 1;

                    this.itemForm.descuento_porcentaje = 0;

                    this.calculateItemForm();

                    this.closeCatalog();

                    this.openItemModal();
                },

                selectService(service) {
                    this.clearItemForm();

                    this.itemForm.tipo = 'servicio';

                    this.itemForm.service_id = Number(service.id);

                    this.itemForm.nombre = service.nombre || '';

                    this.itemForm.descripcion =
                        service.descripcion || '';

                    this.itemForm.precio_unitario =
                        Number(service.precio) || 0;

                    this.itemForm.cantidad = 1;

                    this.itemForm.descuento_porcentaje = 0;

                    this.calculateItemForm();

                    this.closeCatalog();

                    this.openItemModal();
                },

                selectCombo(combo) {
                    this.clearItemForm();

                    this.itemForm.tipo = 'servicio_combo';

                    this.itemForm.service_combo_id = Number(combo.id);

                    this.itemForm.nombre = combo.nombre || '';

                    this.itemForm.descripcion =
                        combo.descripcion || '';

                    this.itemForm.precio_unitario =
                        Number(combo.precio_venta) || 0;

                    this.itemForm.cantidad = 1;

                    this.itemForm.descuento_porcentaje = 0;

                    this.calculateItemForm();

                    this.closeCatalog();

                    this.openItemModal();
                },

                productPrice(product) {
                    const fields = {
                        publico: 'precio_publico',
                        mayoreo: 'precio_mayoreo',
                        tecnicos: 'precio_tecnicos',
                        precio_2: 'precio_2',
                        precio_3: 'precio_3',
                        precio_4: 'precio_4',
                        precio_5: 'precio_5',
                        precio_6: 'precio_6',
                    };

                    const field = fields[this.priceType];

                    if (!field) {
                        return 0;
                    }

                    return Number(product[field] || 0);
                },

                updateAllProductPrices() {
                    this.items = this.items.map(item => {
                        if (item.tipo !== 'producto') {
                            return item;
                        }

                        const product = this.products.find(
                            product =>
                                Number(product.id) ===
                                Number(item.product_id)
                        );

                        if (!product) {
                            return item;
                        }

                        item.precio_unitario =
                            this.productPrice(product);

                        this.recalculateItem(item);

                        return item;
                    });

                    if (this.itemForm.tipo === 'producto' && this.itemForm.product_id) {
                        const product = this.products.find(
                            product =>
                                Number(product.id) ===
                                Number(this.itemForm.product_id)
                        );

                        if (product) {
                            this.itemForm.precio_unitario =
                                this.productPrice(product);

                            this.calculateItemForm();
                        }
                    }
                },

                calculateItemForm() {
                    const cantidad =
                        Math.max(
                            0.01,
                            Number(this.itemForm.cantidad) || 0
                        );

                    const precio =
                        Math.max(
                            0,
                            Number(this.itemForm.precio_unitario) || 0
                        );

                    let porcentaje =
                        Number(
                            this.itemForm.descuento_porcentaje
                        ) || 0;

                    porcentaje = Math.min(
                        100,
                        Math.max(0, porcentaje)
                    );

                    const importe = cantidad * precio;

                    const descuento =
                        importe * (porcentaje / 100);

                    this.itemForm.cantidad = cantidad;

                    this.itemForm.descuento_porcentaje =
                        porcentaje;

                    this.itemForm.descuento =
                        Number(descuento.toFixed(2));

                    this.itemForm.total =
                        Number(
                            Math.max(
                                0,
                                importe - descuento
                            ).toFixed(2)
                        );
                },

                recalculateItem(item) {
                    const cantidad =
                        Math.max(
                            0.01,
                            Number(item.cantidad) || 0
                        );

                    const precio =
                        Math.max(
                            0,
                            Number(item.precio_unitario) || 0
                        );

                    const porcentaje =
                        Math.min(
                            100,
                            Math.max(
                                0,
                                Number(
                                    item.descuento_porcentaje
                                ) || 0
                            )
                        );

                    const importe =
                        cantidad * precio;

                    const descuento =
                        importe * (porcentaje / 100);

                    item.cantidad = cantidad;

                    item.descuento_porcentaje =
                        porcentaje;

                    item.descuento =
                        Number(
                            descuento.toFixed(2)
                        );

                    item.total =
                        Number(
                            Math.max(
                                0,
                                importe - descuento
                            ).toFixed(2)
                        );

                    return item;
                },

                saveItem() {
                    if (!this.itemForm.nombre) {
                        alert('Selecciona un concepto.');
                        return;
                    }

                    if (
                        this.itemForm.tipo === 'producto' &&
                        !this.itemForm.product_id
                    ) {
                        alert('Selecciona un producto.');
                        return;
                    }

                    if (
                        this.itemForm.tipo === 'servicio' &&
                        !this.itemForm.service_id
                    ) {
                        alert('Selecciona un servicio.');
                        return;
                    }

                    if (
                        this.itemForm.tipo === 'servicio_combo' &&
                        !this.itemForm.service_combo_id
                    ) {
                        alert('Selecciona un combo.');
                        return;
                    }

                    this.calculateItemForm();

                    const item = {
                        ...this.itemForm,
                        key:
                            this.itemForm.key ||
                            `${Date.now()}-${Math.random()
                                .toString(36)
                                .substring(2, 9)}`,
                    };

                    if (this.editingIndex !== null) {
                        this.items[this.editingIndex] = item;
                    } else {
                        this.items.push(item);
                    }

                    this.closeItemModal();
                },

                editItem(index) {
                    const item = this.items[index];

                    if (!item) {
                        return;
                    }

                    this.editingIndex = index;

                    this.itemForm = {
                        ...item,
                    };

                    this.itemModalOpen = true;
                },

                removeItem(index) {
                    this.items.splice(index, 1);
                },

                formatQuantity(value) {
                    const number = Number(value) || 0;

                    return number.toLocaleString(
                        'es-MX',
                        {
                            minimumFractionDigits: 0,
                            maximumFractionDigits: 2,
                        }
                    );
                },

                formatPercent(value) {
                    const number = Number(value) || 0;

                    return (
                        number.toLocaleString(
                            'es-MX',
                            {
                                minimumFractionDigits: 0,
                                maximumFractionDigits: 2,
                            }
                        ) + '%'
                    );
                },

                money(value) {
                    return new Intl.NumberFormat(
                        'es-MX',
                        {
                            style: 'currency',
                            currency: 'MXN',
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2,
                        }
                    ).format(
                        Number(value) || 0
                    );
                },

                openProductModal() {
                    this.newProduct = {
                        codigo: '',
                        nombre: '',
                        categoria: '',
                        marca: '',
                        descripcion: '',
                        precio_publico: 0,
                        precio_mayoreo: 0,
                        precio_tecnicos: 0,
                    };

                    this.productModalOpen = true;
                },

                closeProductModal() {
                    this.productModalOpen = false;
                },

                async createProduct() {
                    if (
                        !this.newProduct.nombre ||
                        !this.newProduct.nombre.trim()
                    ) {
                        alert('El nombre del producto es obligatorio.');
                        return;
                    }

                    this.creatingProduct = true;

                    try {
                        const response =
                            await fetch(
                                @js(route('quotations.products.store')),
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
                                                ) ||
                                            @js(csrf_token()),
                                    },

                                    body:
                                        JSON.stringify(
                                            this.newProduct
                                        ),
                                }
                            );

                        const data =
                            await response.json();

                        if (!response.ok) {
                            const message =
                                data.message ||
                                (
                                    data.errors
                                        ? Object.values(
                                            data.errors
                                        )
                                            .flat()
                                            .join('\n')
                                        : 'No fue posible crear el producto.'
                                );

                            throw new Error(message);
                        }

                        if (data.product) {
                            this.products.push(
                                data.product
                            );

                            this.closeProductModal();

                            this.selectProduct(
                                data.product
                            );
                        }

                    } catch (error) {
                        alert(
                            error.message ||
                            'Ocurrió un error al crear el producto.'
                        );
                    } finally {
                        this.creatingProduct = false;
                    }
                },

                validationMessage() {
                    if (!this.customerId) {
                        return 'Selecciona un cliente.';
                    }

                    if (this.items.length === 0) {
                        return 'Agrega al menos un concepto a la cotización.';
                    }

                    for (
                        const item
                        of this.items
                    ) {
                        if (
                            !item.tipo
                        ) {
                            return 'Hay un concepto sin tipo.';
                        }

                        if (
                            !item.id
                            &&
                            !item.product_id
                            &&
                            !item.service_id
                            &&
                            !item.service_combo_id
                        ) {
                            return 'Hay un concepto sin seleccionar.';
                        }

                        if (
                            Number(item.cantidad) <= 0
                        ) {
                            return 'La cantidad debe ser mayor a cero.';
                        }

                        if (
                            Number(item.descuento_porcentaje) < 0 ||
                            Number(item.descuento_porcentaje) > 100
                        ) {
                            return 'El descuento debe estar entre 0% y 100%.';
                        }
                    }

                    return null;
                },

                prepareSubmit(event) {
                    if (this.submitting) {
                        event.preventDefault();
                        return;
                    }

                    const message =
                        this.validationMessage();

                    if (message) {
                        event.preventDefault();

                        alert(message);

                        return;
                    }

                    const form =
                        event.currentTarget;

                    form
                        .querySelectorAll(
                            '.quotation-generated-input'
                        )
                        .forEach(
                            input =>
                                input.remove()
                        );

                    this.items.forEach(
                        (item, index) => {

                            let id = null;

                            if (
                                item.tipo === 'producto'
                            ) {
                                id =
                                    item.product_id;
                            }

                            if (
                                item.tipo === 'servicio'
                            ) {
                                id =
                                    item.service_id;
                            }

                            if (
                                item.tipo === 'servicio_combo'
                            ) {
                                id =
                                    item.service_combo_id;
                            }

                            this.addHidden(
                                form,
                                `items[${index}][tipo]`,
                                item.tipo
                            );

                            this.addHidden(
                                form,
                                `items[${index}][id]`,
                                id
                            );

                            this.addHidden(
                                form,
                                `items[${index}][cantidad]`,
                                Number(
                                    item.cantidad
                                ).toFixed(2)
                            );

                            /*
                             * El backend actualmente recibe
                             * "descuento" como cantidad monetaria.
                             *
                             * En pantalla manejamos porcentaje.
                             * Aquí enviamos el importe calculado.
                             */
                            this.addHidden(
                                form,
                                `items[${index}][descuento]`,
                                Number(
                                    item.descuento
                                ).toFixed(2)
                            );
                        }
                    );

                    this.submitting = true;
                },

                addHidden(form, name, value) {
                    const input =
                        document.createElement(
                            'input'
                        );

                    input.type = 'hidden';

                    input.name = name;

                    input.value =
                        value ?? '';

                    input.className =
                        'quotation-generated-input';

                    form.appendChild(input);
                },
            };
        }
    </script>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</x-app-layout>