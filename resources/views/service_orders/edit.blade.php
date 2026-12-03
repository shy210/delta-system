
<x-app-layout>

    <div
        x-data="serviceOrderForm()"
        x-init="init()"
        class="min-h-screen bg-slate-50 py-8 dark:bg-slate-950"
    >

        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

            {{-- =========================================================
                HEADER
            ========================================================== --}}

            <div class="mb-8">

                <a
                    href="{{ route('service-orders.show', $serviceOrder) }}"
                    class="mb-5 inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-cyan-600 dark:text-slate-400 dark:hover:text-cyan-400"
                >
                    <svg
                        class="h-4 w-4"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M15 19l-7-7 7-7"
                        />
                    </svg>

                    Volver a la orden
                </a>

                <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">

                    <div>

                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-cyan-600 dark:text-cyan-400">
                            Mi taller
                        </p>

                        <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-900 dark:text-white">
                            Editar orden de servicio
                            <span class="text-cyan-600 dark:text-cyan-400">
                                #{{ str_pad($serviceOrder->id, 5, '0', STR_PAD_LEFT) }}
                            </span>
                        </h1>

                        <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500 dark:text-slate-400">
                            Actualiza la información de la orden, el seguimiento de la reparación,
                            el estado y las condiciones económicas.
                        </p>

                    </div>

                    {{-- Estado actual --}}

                    <div class="rounded-2xl border border-slate-200 bg-white px-4 py-3 shadow-sm dark:border-slate-800 dark:bg-slate-900">

                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                            Estado actual
                        </p>

                        <p
                            class="mt-1 text-sm font-bold text-slate-900 dark:text-white"
                            x-text="statusLabel"
                        >
                            {{ ucwords(str_replace('_', ' ', $serviceOrder->estado)) }}
                        </p>

                    </div>

                </div>

            </div>


            {{-- =========================================================
                ERRORES
            ========================================================== --}}

            @if ($errors->any())

                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-5 dark:border-red-900/50 dark:bg-red-950/20">

                    <div class="flex gap-3">

                        <svg
                            class="mt-0.5 h-5 w-5 shrink-0 text-red-500"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M12 9v4m0 4h.01M10.29 3.86l-7.82 14a2 2 0 001.75 2.64h15.56a2 2 0 001.75-2.64l-7.82-14a2 2 0 00-3.42 0z"
                            />
                        </svg>

                        <div>

                            <p class="font-semibold text-red-800 dark:text-red-300">
                                Revisa la información ingresada.
                            </p>

                            <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-700 dark:text-red-400">

                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach

                            </ul>

                        </div>

                    </div>

                </div>

            @endif


            {{-- =========================================================
                FORMULARIO
            ========================================================== --}}

            <form
                method="POST"
                action="{{ route('service-orders.update', $serviceOrder) }}"
                id="service-order-form"
                enctype="multipart/form-data"
            >

                @csrf
                @method('PUT')


                {{-- =====================================================
                    01. DATOS DEL CLIENTE
                ====================================================== --}}

                <section class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">

                    <div class="border-b border-slate-100 px-5 py-5 dark:border-slate-800 sm:px-6">

                        <div class="flex items-center gap-4">

                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-cyan-50 text-cyan-600 dark:bg-cyan-950/50 dark:text-cyan-400">
                                <span class="text-sm font-black">01</span>
                            </div>

                            <div>

                                <h2 class="text-base font-bold text-slate-900 dark:text-white">
                                    Datos del cliente
                                </h2>

                                <p class="mt-0.5 text-xs text-slate-400">
                                    Cliente asociado a esta orden de servicio.
                                </p>

                            </div>

                        </div>

                    </div>


                    <div class="p-5 sm:p-6">

                        <div>

                            <label
                                for="customer_id"
                                class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200"
                            >
                                Cliente
                                <span class="text-red-500">*</span>
                            </label>

                            <select
                                id="customer_id"
                                name="customer_id"
                                x-model="customerId"
                                @change="loadCustomer()"
                                required
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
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
                                        data-correo="{{ $customer->correo }}"
                                        data-pais="{{ $customer->pais }}"
                                        data-whatsapp="{{ $customer->whatsapp }}"
                                        data-contacto-alternativo="{{ $customer->contacto_alternativo }}"
                                        @selected(old('customer_id', $serviceOrder->customer_id) == $customer->id)
                                    >
                                        {{ trim($customer->nombre . ' ' . $customer->apellido_paterno . ' ' . $customer->apellido_materno) }}
                                    </option>

                                @endforeach

                            </select>

                        </div>


                        <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

                            @foreach([
                                ['label' => 'Nombre', 'key' => 'nombre'],
                                ['label' => 'Apellido paterno', 'key' => 'apellido_paterno'],
                                ['label' => 'Apellido materno', 'key' => 'apellido_materno'],
                                ['label' => 'Teléfono', 'key' => 'telefono'],
                                ['label' => 'Correo', 'key' => 'correo'],
                                ['label' => 'País', 'key' => 'pais'],
                                ['label' => 'WhatsApp', 'key' => 'whatsapp'],
                                ['label' => 'Contacto alternativo', 'key' => 'contacto_alternativo'],
                            ] as $field)

                                <div>

                                    <label class="mb-2 block text-xs font-semibold text-slate-400">
                                        {{ $field['label'] }}
                                    </label>

                                    <input
                                        type="text"
                                        :value="customer.{{ $field['key'] }}"
                                        readonly
                                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600 outline-none dark:border-slate-700 dark:bg-slate-950 dark:text-slate-300"
                                    />

                                </div>

                            @endforeach

                        </div>

                    </div>

                </section>


                {{-- =====================================================
                    02. EQUIPO
                ====================================================== --}}

                <section class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">

                    <div class="border-b border-slate-100 px-5 py-5 dark:border-slate-800 sm:px-6">

                        <div class="flex items-center gap-4">

                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-cyan-50 text-cyan-600 dark:bg-cyan-950/50 dark:text-cyan-400">
                                <span class="text-sm font-black">02</span>
                            </div>

                            <div>

                                <h2 class="text-base font-bold text-slate-900 dark:text-white">
                                    Equipo recibido
                                </h2>

                                <p class="mt-0.5 text-xs text-slate-400">
                                    Información física y de identificación del equipo.
                                </p>

                            </div>

                        </div>

                    </div>


                    <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2 sm:p-6 lg:grid-cols-3">

                        <div>

                            <label
                                for="tipo_equipo"
                                class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200"
                            >
                                Tipo de equipo
                                <span class="text-red-500">*</span>
                            </label>

                            <select
                                id="tipo_equipo"
                                name="tipo_equipo"
                                required
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                            >

                                @foreach(['Celular','Laptop','Tablet','PC'] as $type)

                                    <option
                                        value="{{ $type }}"
                                        @selected(old('tipo_equipo', optional($serviceOrder->device)->tipo_equipo) === $type)
                                    >
                                        {{ $type }}
                                    </option>

                                @endforeach

                            </select>

                        </div>


                        <div>

                            <label
                                for="imei_numero_serie"
                                class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200"
                            >
                                IMEI / número de serie
                            </label>

                            <input
                                id="imei_numero_serie"
                                name="imei_numero_serie"
                                type="text"
                                value="{{ old('imei_numero_serie', optional($serviceOrder->device)->imei_numero_serie) }}"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                            />

                        </div>


                        <div>

                            <label
                                for="marca"
                                class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200"
                            >
                                Marca
                                <span class="text-red-500">*</span>
                            </label>

                            <input
                                id="marca"
                                name="marca"
                                type="text"
                                value="{{ old('marca', optional($serviceOrder->device)->marca) }}"
                                required
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                            />

                        </div>


                        <div>

                            <label
                                for="modelo"
                                class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200"
                            >
                                Modelo
                                <span class="text-red-500">*</span>
                            </label>

                            <input
                                id="modelo"
                                name="modelo"
                                type="text"
                                value="{{ old('modelo', optional($serviceOrder->device)->modelo) }}"
                                required
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                            />

                        </div>


                        <div>

                            <label
                                for="color"
                                class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200"
                            >
                                Color
                            </label>

                            <input
                                id="color"
                                name="color"
                                type="text"
                                value="{{ old('color', optional($serviceOrder->device)->color) }}"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                            />

                        </div>

                    </div>

                </section>


                {{-- =====================================================
                    03. BLOQUEO
                ====================================================== --}}

                <section class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">

                    <div class="border-b border-slate-100 px-5 py-5 dark:border-slate-800 sm:px-6">

                        <div class="flex items-center gap-4">

                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-cyan-50 text-cyan-600 dark:bg-cyan-950/50 dark:text-cyan-400">
                                <span class="text-sm font-black">03</span>
                            </div>

                            <div>

                                <h2 class="text-base font-bold text-slate-900 dark:text-white">
                                    Bloqueo del equipo
                                </h2>

                                <p class="mt-0.5 text-xs text-slate-400">
                                    Registra el método de acceso proporcionado por el cliente.
                                </p>

                            </div>

                        </div>

                    </div>


                    <div class="p-5 sm:p-6">

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                            <div>

                                <label
                                    for="tipo_bloqueo"
                                    class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200"
                                >
                                    Tipo de bloqueo
                                </label>

                                <select
                                    id="tipo_bloqueo"
                                    name="tipo_bloqueo"
                                    x-model="lockType"
                                    @change="changeLockType()"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                                >

                                    <option value="">
                                        Sin bloqueo registrado
                                    </option>

                                    <option value="PIN">
                                        PIN
                                    </option>

                                    <option value="Contraseña">
                                        Contraseña
                                    </option>

                                    <option value="Patrón">
                                        Patrón
                                    </option>

                                </select>

                            </div>


                            <div x-show="lockType === 'PIN' || lockType === 'Contraseña'">

                                <label
                                    for="dato_bloqueo"
                                    class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200"
                                >
                                    Dato de bloqueo
                                </label>

                                <input
                                    id="dato_bloqueo"
                                    name="dato_bloqueo"
                                    type="text"
                                    value="{{ old('dato_bloqueo', optional($serviceOrder->device)->dato_bloqueo) }}"
                                    :disabled="lockType !== 'PIN' && lockType !== 'Contraseña'"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                                />

                            </div>

                        </div>


                        <div
                            x-show="lockType === 'Patrón'"
                            x-transition
                            class="mt-6"
                        >

                            <div class="grid grid-cols-1 gap-6 lg:grid-cols-[auto_1fr]">

                                <div>

                                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-700 dark:bg-slate-950">

                                        <canvas
                                            id="pattern-canvas"
                                            width="300"
                                            height="300"
                                            class="h-[300px] w-[300px] max-w-full touch-none"
                                        ></canvas>

                                    </div>

                                    <button
                                        type="button"
                                        @click="clearPattern()"
                                        class="mt-3 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-500 transition hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800"
                                    >
                                        Limpiar patrón
                                    </button>

                                </div>


                                <div>

                                    <label
                                        for="tamano_patron"
                                        class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200"
                                    >
                                        Tamaño del patrón
                                    </label>

                                    <select
                                        id="tamano_patron"
                                        name="tamano_patron"
                                        x-model="patternSize"
                                        @change="initializePattern()"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                                    >

                                        <option value="3x3">
                                            3 × 3
                                        </option>

                                        <option value="4x4">
                                            4 × 4
                                        </option>

                                    </select>

                                    <p class="mt-3 text-xs leading-5 text-slate-400">
                                        Traza nuevamente el patrón si deseas reemplazar el existente.
                                    </p>

                                </div>

                            </div>

                        </div>


                        <input
                            type="hidden"
                            name="patron_datos"
                            x-model="patternData"
                        />

                    </div>

                </section>


                {{-- =====================================================
                    04. CONDICIONES
                ====================================================== --}}

                <section class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">

                    <div class="border-b border-slate-100 px-5 py-5 dark:border-slate-800 sm:px-6">

                        <div class="flex items-center gap-4">

                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-cyan-50 text-cyan-600 dark:bg-cyan-950/50 dark:text-cyan-400">
                                <span class="text-sm font-black">04</span>
                            </div>

                            <div>

                                <h2 class="text-base font-bold text-slate-900 dark:text-white">
                                    Condiciones del equipo
                                </h2>

                                <p class="mt-0.5 text-xs text-slate-400">
                                    Registra el estado físico en el momento de recepción.
                                </p>

                            </div>

                        </div>

                    </div>


                    <div class="grid grid-cols-1 gap-5 p-5 sm:p-6 lg:grid-cols-2">

                        <div class="lg:col-span-2">

                            <label
                                for="condiciones_equipo"
                                class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200"
                            >
                                Condiciones del equipo
                                <span class="text-red-500">*</span>
                            </label>

                            <textarea
                                id="condiciones_equipo"
                                name="condiciones_equipo"
                                rows="4"
                                required
                                class="w-full resize-y rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                            >{{ old('condiciones_equipo', optional($serviceOrder->device)->condiciones_equipo) }}</textarea>

                        </div>


                        <div>

                            <label
                                for="accesorios_entregados"
                                class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200"
                            >
                                Accesorios entregados
                            </label>

                            <textarea
                                id="accesorios_entregados"
                                name="accesorios_entregados"
                                rows="4"
                                class="w-full resize-y rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                            >{{ old('accesorios_entregados', optional($serviceOrder->device)->accesorios_entregados) }}</textarea>

                        </div>


                        <div>

                            <label
                                for="estado_general"
                                class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200"
                            >
                                Estado general
                                <span class="text-red-500">*</span>
                            </label>

                            <select
                                id="estado_general"
                                name="estado_general"
                                required
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                            >

                                @foreach(['Bueno','Regular','Malo'] as $condition)

                                    <option
                                        value="{{ $condition }}"
                                        @selected(old('estado_general', optional($serviceOrder->device)->estado_general) === $condition)
                                    >
                                        {{ $condition }}
                                    </option>

                                @endforeach

                            </select>

                        </div>


                        <div class="lg:col-span-2">

                            <label
                                for="observaciones"
                                class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200"
                            >
                                Observaciones
                            </label>

                            <textarea
                                id="observaciones"
                                name="observaciones"
                                rows="4"
                                class="w-full resize-y rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                            >{{ old('observaciones', $serviceOrder->observaciones ?? '') }}</textarea>

                        </div>

                    </div>

                </section>


                {{-- =====================================================
                    05. DETALLES DEL SERVICIO
                ====================================================== --}}

                <section class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">

                    <div class="border-b border-slate-100 px-5 py-5 dark:border-slate-800 sm:px-6">

                        <div class="flex items-center gap-4">

                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-cyan-50 text-cyan-600 dark:bg-cyan-950/50 dark:text-cyan-400">
                                <span class="text-sm font-black">05</span>
                            </div>

                            <div>

                                <h2 class="text-base font-bold text-slate-900 dark:text-white">
                                    Detalles del servicio
                                </h2>

                                <p class="mt-0.5 text-xs text-slate-400">
                                    Seguimiento y programación de la reparación.
                                </p>

                            </div>

                        </div>

                    </div>


                    <div class="grid grid-cols-1 gap-5 p-5 sm:p-6 md:grid-cols-2">

                        {{-- ESTADO --}}

                        <div class="md:col-span-2">

                            <label
                                for="estado"
                                class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200"
                            >
                                Estado de la orden
                                <span class="text-red-500">*</span>
                            </label>

                            <select
                                id="estado"
                                name="estado"
                                x-model="status"
                                @change="updateStatusLabel()"
                                required
                                class="w-full rounded-xl border border-cyan-200 bg-cyan-50 px-4 py-3 text-sm font-semibold text-slate-900 outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 dark:border-cyan-900/60 dark:bg-cyan-950/20 dark:text-white"
                            >

                                <option value="recibida">
                                    Recibida
                                </option>

                                <option value="en_revision">
                                    En revisión
                                </option>

                                <option value="esperando_autorizacion">
                                    Esperando autorización
                                </option>

                                <option value="en_reparacion">
                                    En reparación
                                </option>

                                <option value="reparada">
                                    Reparada
                                </option>

                                <option value="lista_para_entrega">
                                    Lista para entrega
                                </option>

                                <option value="entregada">
                                    Entregada
                                </option>

                                <option value="cancelada">
                                    Cancelada
                                </option>

                            </select>

                            <p class="mt-2 text-xs text-slate-400">
                                Cambia el estado conforme avance el proceso de reparación.
                            </p>

                        </div>


                        {{-- PROBLEMA --}}

                        <div class="md:col-span-2">

                            <label
                                for="problema_reportado"
                                class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200"
                            >
                                Problema reportado
                                <span class="text-red-500">*</span>
                            </label>

                            <textarea
                                id="problema_reportado"
                                name="problema_reportado"
                                rows="4"
                                required
                                class="w-full resize-y rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                            >{{ old('problema_reportado', $serviceOrder->problema_reportado) }}</textarea>

                        </div>


                        {{-- SOLUCIÓN --}}

                        <div class="md:col-span-2">

                            <label
                                for="solucion"
                                class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200"
                            >
                                Solución
                            </label>

                            <textarea
                                id="solucion"
                                name="solucion"
                                rows="4"
                                class="w-full resize-y rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                            >{{ old('solucion', $serviceOrder->solucion) }}</textarea>

                        </div>


                        {{-- REVISADO --}}

                        <div>

                            <label
                                for="revisado_anteriormente"
                                class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200"
                            >
                                ¿Fue revisado anteriormente?
                                <span class="text-red-500">*</span>
                            </label>

                            <select
                                id="revisado_anteriormente"
                                name="revisado_anteriormente"
                                required
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                            >

                                <option
                                    value="0"
                                    @selected(old('revisado_anteriormente', $serviceOrder->revisado_anteriormente ? '1' : '0') == '0')
                                >
                                    No
                                </option>

                                <option
                                    value="1"
                                    @selected(old('revisado_anteriormente', $serviceOrder->revisado_anteriormente ? '1' : '0') == '1')
                                >
                                    Sí
                                </option>

                            </select>

                        </div>


                        {{-- TÉCNICO --}}

                        <div>

                            <label
                                for="tecnico_id"
                                class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200"
                            >
                                Técnico responsable
                            </label>

                            <select
                                id="tecnico_id"
                                name="tecnico_id"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                            >

                                <option value="">
                                    Sin técnico asignado
                                </option>

                                @foreach ($technicians as $technician)

                                    <option
                                        value="{{ $technician->id }}"
                                        @selected(old('tecnico_id', $serviceOrder->tecnico_id) == $technician->id)
                                    >
                                        {{ $technician->name }}
                                    </option>

                                @endforeach

                            </select>

                            <p class="mt-2 text-xs text-slate-400">
                                Solo se muestran técnicos o empleados vinculados a la sucursal activa.
                            </p>

                        </div>


                        {{-- FECHA REPARACIÓN --}}

                        <div>

                            <label
                                for="fecha_reparacion_programada"
                                class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200"
                            >
                                Fecha de reparación programada
                            </label>

                            <input
                                id="fecha_reparacion_programada"
                                name="fecha_reparacion_programada"
                                type="date"
                                value="{{ old('fecha_reparacion_programada', optional($serviceOrder->fecha_reparacion_programada)->format('Y-m-d')) }}"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                            />

                        </div>


                        {{-- FECHA ENTREGA --}}

                        <div>

                            <label
                                for="fecha_entrega_prometida"
                                class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200"
                            >
                                Fecha de entrega prometida
                            </label>

                            <input
                                id="fecha_entrega_prometida"
                                name="fecha_entrega_prometida"
                                type="date"
                                value="{{ old('fecha_entrega_prometida', optional($serviceOrder->fecha_entrega_prometida)->format('Y-m-d')) }}"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                            />

                        </div>


                        {{-- HORA ENTREGA --}}

                        <div>

                            <label
                                for="hora_entrega_prometida"
                                class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200"
                            >
                                Hora de entrega prometida
                            </label>

                            <input
                                id="hora_entrega_prometida"
                                name="hora_entrega_prometida"
                                type="time"
                                value="{{ old('hora_entrega_prometida', $serviceOrder->hora_entrega_prometida ? substr($serviceOrder->hora_entrega_prometida, 0, 5) : '') }}"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                            />

                        </div>


                        {{-- SUCURSAL --}}

                        <div class="md:col-span-2">

                            <label
                                class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200"
                            >
                                Sucursal
                            </label>

                            <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 dark:border-slate-700 dark:bg-slate-950">

                                <svg
                                    class="h-5 w-5 text-cyan-500"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.8"
                                        d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-5h6v5M9 10h.01M12 10h.01M15 10h.01"
                                    />
                                </svg>

                                <div>

                                    <p class="text-sm font-semibold text-slate-800 dark:text-slate-200">
                                        {{ $serviceOrder->branch->nombre ?? 'Sucursal activa' }}
                                    </p>

                                    <p class="text-xs text-slate-400">
                                        La sucursal no puede modificarse desde la orden.
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>

                </section>


                {{-- =====================================================
                    06. FIRMA Y ARCHIVOS
                ====================================================== --}}

                <section class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">

                    <div class="border-b border-slate-100 px-5 py-5 dark:border-slate-800 sm:px-6">

                        <div class="flex items-center gap-4">

                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-cyan-50 text-cyan-600 dark:bg-cyan-950/50 dark:text-cyan-400">
                                <span class="text-sm font-black">06</span>
                            </div>

                            <div>

                                <h2 class="text-base font-bold text-slate-900 dark:text-white">
                                    Firma y archivos
                                </h2>

                                <p class="mt-0.5 text-xs text-slate-400">
                                    Administra la firma y evidencia relacionada con la orden.
                                </p>

                            </div>

                        </div>

                    </div>


                    <div class="p-5 sm:p-6">

                        {{-- FIRMA --}}

                        <div>

                            <div class="flex flex-wrap items-center justify-between gap-4">

                                <div>

                                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200">
                                        Firma del cliente
                                    </label>

                                    <p class="mt-1 text-xs text-slate-400">
                                        Puedes conservar la firma actual o reemplazarla.
                                    </p>

                                </div>


                                <div class="flex flex-wrap gap-3">

                                    <button
                                        type="button"
                                        @click="openSignature()"
                                        class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-slate-800 dark:bg-cyan-500 dark:text-slate-950 dark:hover:bg-cyan-400"
                                    >
                                        <svg
                                            class="h-4 w-4"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="1.8"
                                                d="M4 20h4l10.5-10.5a2.12 2.12 0 00-3-3L5 17v3zM13.5 7.5l3 3"
                                            />
                                        </svg>

                                        Firmar manualmente
                                    </button>


                                    <button
                                        type="button"
                                        @click="showSignatureQR = true"
                                        class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-600 transition hover:border-cyan-300 hover:text-cyan-600 dark:border-slate-700 dark:text-slate-300 dark:hover:border-cyan-700 dark:hover:text-cyan-400"
                                    >
                                        <svg
                                            class="h-4 w-4"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="1.8"
                                                d="M4 4h6v6H4V4zM14 4h6v6h-6V4zM4 14h6v6H4v-6zM14 14h2v2h-2v-2zM18 14h2v2h-2v-2zM14 18h2v2h-2v-2zM18 18h2v2h-2v-2z"
                                            />
                                        </svg>

                                        Firmar mediante QR
                                    </button>

                                </div>

                            </div>


                            <div
                                x-show="signatureData"
                                x-transition
                                class="mt-5 max-w-md rounded-xl border border-emerald-200 bg-emerald-50 p-4 dark:border-emerald-900/50 dark:bg-emerald-950/20"
                            >

                                <div class="flex items-center gap-3">

                                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-100 text-emerald-600 dark:bg-emerald-900/40 dark:text-emerald-400">

                                        <svg
                                            class="h-5 w-5"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="1.8"
                                                d="M5 13l4 4L19 7"
                                            />
                                        </svg>

                                    </div>

                                    <div>

                                        <p class="text-sm font-semibold text-emerald-800 dark:text-emerald-300">
                                            Firma registrada
                                        </p>

                                        <p class="text-xs text-emerald-600 dark:text-emerald-400">
                                            La firma actual se conservará al guardar.
                                        </p>

                                    </div>

                                </div>

                            </div>


                            <input
                                type="hidden"
                                name="firma"
                                id="firma"
                                x-model="signatureData"
                            />

                        </div>


                        {{-- ARCHIVOS EXISTENTES --}}

                        <div class="mt-8 border-t border-slate-100 pt-6 dark:border-slate-800">

                            <div class="flex items-center justify-between gap-4">

                                <div>

                                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">
                                        Archivos existentes
                                    </h3>

                                    <p class="mt-1 text-xs text-slate-400">
                                        Evidencias y documentos asociados a esta orden.
                                    </p>

                                </div>

                            </div>


                            @if ($serviceOrder->attachments->count())

                                <div class="mt-4 space-y-3">

                                    @foreach ($serviceOrder->attachments as $attachment)

                                        <div class="flex flex-col gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-700 dark:bg-slate-950 sm:flex-row sm:items-center sm:justify-between">

                                            <div class="flex min-w-0 items-center gap-3">

                                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-cyan-50 text-cyan-600 dark:bg-cyan-950/50 dark:text-cyan-400">

                                                    <svg
                                                        class="h-5 w-5"
                                                        fill="none"
                                                        viewBox="0 0 24 24"
                                                        stroke="currentColor"
                                                    >
                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            stroke-width="1.8"
                                                            d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6z"
                                                        />

                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            stroke-width="1.8"
                                                            d="M14 2v6h6"
                                                        />
                                                    </svg>

                                                </div>

                                                <div class="min-w-0">

                                                    <p class="truncate text-sm font-semibold text-slate-800 dark:text-slate-200">
                                                        {{ $attachment->nombre_original }}
                                                    </p>

                                                    <p class="text-xs text-slate-400">
                                                        {{ $attachment->mime_type ?: 'Archivo' }}
                                                    </p>

                                                </div>

                                            </div>


                                            <div class="flex shrink-0 gap-2">

                                                <a
                                                    href="{{ asset('storage/' . $attachment->ruta) }}"
                                                    target="_blank"
                                                    class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:border-cyan-300 hover:text-cyan-600 dark:border-slate-700 dark:text-slate-300 dark:hover:border-cyan-700 dark:hover:text-cyan-400"
                                                >
                                                    Ver
                                                </a>


                                                <form
                                                    method="POST"
                                                    action="{{ route('service-orders.attachments.destroy', [$serviceOrder, $attachment]) }}"
                                                    onsubmit="return confirm('¿Eliminar este archivo?');"
                                                >

                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="rounded-lg border border-red-200 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-50 dark:border-red-900/50 dark:hover:bg-red-950/20"
                                                    >
                                                        Eliminar
                                                    </button>

                                                </form>

                                            </div>

                                        </div>

                                    @endforeach

                                </div>

                            @else

                                <div class="mt-4 rounded-xl border border-dashed border-slate-200 px-5 py-8 text-center dark:border-slate-700">

                                    <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                                        Esta orden no tiene archivos registrados.
                                    </p>

                                </div>

                            @endif

                        </div>


                        {{-- NUEVOS ARCHIVOS --}}

                        <div class="mt-8 border-t border-slate-100 pt-6 dark:border-slate-800">

                            <label
                                for="archivos"
                                class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200"
                            >
                                Agregar nuevos archivos
                            </label>

                            <input
                                id="archivos"
                                name="archivos[]"
                                type="file"
                                multiple
                                accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx,.xls,.xlsx"
                                class="block w-full rounded-xl border border-slate-200 bg-white text-sm text-slate-600 file:mr-4 file:border-0 file:border-r file:border-slate-200 file:bg-slate-50 file:px-4 file:py-3 file:text-sm file:font-semibold file:text-slate-700 hover:file:bg-slate-100 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-300 dark:file:border-slate-700 dark:file:bg-slate-900 dark:file:text-slate-200"
                            />

                            <p class="mt-2 text-xs text-slate-400">
                                Puedes seleccionar varios archivos. Máximo 10 MB por archivo.
                            </p>

                        </div>

                    </div>

                </section>


                {{-- =====================================================
                    MODAL FIRMA
                ====================================================== --}}

                <div
                    x-show="showSignature"
                    x-cloak
                    x-transition.opacity
                    class="fixed inset-0 z-[60] flex items-center justify-center bg-slate-950/80 p-4 backdrop-blur-sm"
                >

                    <div
                        class="w-full max-w-2xl rounded-2xl border border-slate-700 bg-white p-5 shadow-2xl dark:bg-slate-900 sm:p-6"
                    >

                        <div class="mb-5 flex items-center justify-between gap-4">

                            <div>

                                <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                                    Firma del cliente
                                </h3>

                                <p class="mt-1 text-xs text-slate-400">
                                    Firma dentro del área indicada.
                                </p>

                            </div>

                            <button
                                type="button"
                                @click="closeSignature()"
                                class="rounded-lg p-2 text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800"
                            >
                                <svg
                                    class="h-5 w-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.8"
                                        d="M6 6l12 12M18 6L6 18"
                                    />
                                </svg>
                            </button>

                        </div>


                        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-700 dark:bg-slate-950">

                            <canvas
                                id="signature-canvas"
                                class="h-64 w-full touch-none"
                            ></canvas>

                        </div>


                        <div class="mt-4 flex justify-end gap-3">

                            <button
                                type="button"
                                @click="clearSignature()"
                                class="rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-500 transition hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800"
                            >
                                Limpiar
                            </button>

                            <button
                                type="button"
                                @click="saveSignature()"
                                class="rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800 dark:bg-cyan-500 dark:text-slate-950 dark:hover:bg-cyan-400"
                            >
                                Guardar firma
                            </button>

                        </div>

                    </div>

                </div>


                {{-- =====================================================
                    MODAL FIRMA QR
                ====================================================== --}}

                <div
                    x-show="showSignatureQR"
                    x-cloak
                    x-transition.opacity
                    class="fixed inset-0 z-[60] flex items-center justify-center bg-slate-950/70 p-4 backdrop-blur-sm"
                >

                    <div
                        @click.outside="showSignatureQR = false"
                        class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-2xl dark:border-slate-700 dark:bg-slate-900"
                    >

                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-cyan-50 text-cyan-600 dark:bg-cyan-950/50 dark:text-cyan-400">

                            <svg
                                class="h-6 w-6"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M4 4h6v6H4V4zM14 4h6v6h-6V4zM4 14h6v6H4v-6zM14 14h2v2h-2v-2zM18 14h2v2h-2v-2zM14 18h2v2h-2v-2zM18 18h2v2h-2v-2z"
                                />
                            </svg>

                        </div>


                        <h3 class="mt-4 text-lg font-bold text-slate-900 dark:text-white">
                            Firma mediante QR
                        </h3>


                        <p class="mt-2 text-sm leading-6 text-slate-500 dark:text-slate-400">
                            Una vez implementado el flujo de firma remota,
                            el cliente podrá firmar desde otro dispositivo.
                        </p>


                        <div class="mt-5 rounded-xl bg-slate-50 p-5 dark:bg-slate-950">

                            <div class="mx-auto flex h-40 w-40 items-center justify-center rounded-xl border-2 border-dashed border-slate-300 text-slate-400 dark:border-slate-700">

                                <svg
                                    class="h-10 w-10"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.8"
                                        d="M4 4h6v6H4V4zM14 4h6v6h-6V4zM4 14h6v6H4v-6zM14 14h2v2h-2v-2zM18 14h2v2h-2v-2zM14 18h2v2h-2v-2zM18 18h2v-2h-2v-2z"
                                    />
                                </svg>

                            </div>

                            <p class="mt-3 text-xs text-slate-400">
                                QR disponible cuando se implemente la firma remota.
                            </p>

                        </div>


                        <button
                            type="button"
                            @click="showSignatureQR = false"
                            class="mt-6 w-full rounded-xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-slate-800 dark:bg-cyan-500 dark:text-slate-950 dark:hover:bg-cyan-400"
                        >
                            Cerrar
                        </button>

                    </div>

                </div>


                {{-- =====================================================
                    07. GARANTÍA Y COSTOS
                ====================================================== --}}

                <section class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">

                    <div class="border-b border-slate-100 px-5 py-5 dark:border-slate-800 sm:px-6">

                        <div class="flex items-center gap-4">

                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-cyan-50 text-cyan-600 dark:bg-cyan-950/50 dark:text-cyan-400">

                                <svg
                                    class="h-5 w-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.8"
                                        d="M12 3l7 4v5c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V7l7-4z"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.8"
                                        d="M9 12l2 2 4-4"
                                    />

                                </svg>

                            </div>

                            <div>

                                <h2 class="text-base font-bold text-slate-900 dark:text-white">
                                    Garantía y costos
                                </h2>

                                <p class="mt-0.5 text-xs text-slate-400">
                                    Define las condiciones económicas de la reparación.
                                </p>

                            </div>

                        </div>

                    </div>


                    <div class="p-5 sm:p-6">

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

                            {{-- GARANTÍA --}}

                            <div>

                                <label
                                    for="tiene_garantia"
                                    class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200"
                                >
                                    ¿Tiene garantía?
                                    <span class="text-red-500">*</span>
                                </label>

                                <select
                                    id="tiene_garantia"
                                    name="tiene_garantia"
                                    required
                                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                                >

                                    <option
                                        value="0"
                                        @selected(old('tiene_garantia', $serviceOrder->tiene_garantia ? '1' : '0') == '0')
                                    >
                                        No
                                    </option>

                                    <option
                                        value="1"
                                        @selected(old('tiene_garantia', $serviceOrder->tiene_garantia ? '1' : '0') == '1')
                                    >
                                        Sí
                                    </option>

                                </select>

                            </div>


                            {{-- TOTAL --}}

                            <div>

                                <label
                                    for="costo_total"
                                    class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200"
                                >
                                    Costo total
                                    <span class="text-red-500">*</span>
                                </label>

                                <div class="relative">

                                    <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm font-semibold text-slate-400">
                                        $
                                    </span>

                                    <input
                                        id="costo_total"
                                        name="costo_total"
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        value="{{ old('costo_total', $serviceOrder->costo_total) }}"
                                        x-model.number="costoTotal"
                                        @input="calculateBalance()"
                                        required
                                        class="w-full rounded-xl border border-slate-200 bg-white py-3 pl-9 pr-4 text-sm text-slate-900 outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                                    />

                                </div>

                            </div>


                            {{-- ANTICIPO --}}

                            <div>

                                <label
                                    for="anticipo"
                                    class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200"
                                >
                                    Anticipo
                                </label>

                                <div class="relative">

                                    <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm font-semibold text-slate-400">
                                        $
                                    </span>

                                    <input
                                        id="anticipo"
                                        name="anticipo"
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        value="{{ old('anticipo', $serviceOrder->anticipo) }}"
                                        x-model.number="anticipo"
                                        @input="calculateBalance()"
                                        class="w-full rounded-xl border border-slate-200 bg-white py-3 pl-9 pr-4 text-sm text-slate-900 outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                                    />

                                </div>

                            </div>

                        </div>


                        {{-- SALDO --}}

                        <div class="mt-6 flex flex-col gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-between dark:border-slate-800">

                            <div>

                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                                    Saldo pendiente
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    Se calcula automáticamente con base en el total y el anticipo.
                                </p>

                            </div>


                            <p
                                class="text-2xl font-bold text-slate-900 dark:text-white"
                                x-text="'$' + balance.toFixed(2)"
                            >
                                $0.00
                            </p>

                        </div>

                    </div>

                </section>


                {{-- =====================================================
                    ACCIONES
                ====================================================== --}}

                <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:items-center sm:justify-between dark:border-slate-800">

                    <a
                        href="{{ route('service-orders.show', $serviceOrder) }}"
                        class="inline-flex items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold text-slate-500 transition hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-slate-900 dark:hover:text-slate-200"
                    >
                        Cancelar
                    </a>


                    <button
                        type="submit"
                        class="group inline-flex items-center justify-center gap-2 rounded-xl bg-slate-900 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-slate-900/10 transition-all duration-200 hover:-translate-y-0.5 hover:bg-slate-800 dark:bg-cyan-500 dark:text-slate-950 dark:hover:bg-cyan-400"
                    >

                        <svg
                            class="h-5 w-5 transition-transform duration-200 group-hover:scale-105"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M5 12l4 4L19 6"
                            />
                        </svg>

                        Guardar cambios

                    </button>

                </div>

            </form>

        </div>

    </div>


    {{-- =============================================================
        ALPINE / JAVASCRIPT
    ============================================================== --}}

    <script>

        function serviceOrderForm() {

            return {

                customerId: '{{ old('customer_id', $serviceOrder->customer_id) }}',

                customer: {
                    nombre: '',
                    apellido_paterno: '',
                    apellido_materno: '',
                    telefono: '',
                    correo: '',
                    pais: '',
                    whatsapp: '',
                    contacto_alternativo: ''
                },


                lockType: @js(old(
                    'tipo_bloqueo',
                    optional($serviceOrder->device)->tipo_bloqueo
                )),

                patternSize: @js(old(
                    'tamano_patron',
                    optional($serviceOrder->device)->tamano_patron ?: '3x3'
                )),

                patternData: @js(old(
                    'patron_datos',
                    optional($serviceOrder->device)->patron_datos
                )),

                patternPoints: [],

                isDrawingPattern: false,

                patternCanvas: null,

                patternContext: null,


                signatureData: @js(old(
                    'firma',
                    $serviceOrder->firma
                )),

                signatureCanvas: null,

                signatureContext: null,

                isDrawingSignature: false,

                showSignature: false,

                showSignatureQR: false,


                status: @js(old(
                    'estado',
                    $serviceOrder->estado
                )),

                statusLabel: '',


                costoTotal: Number(
                    @js(old('costo_total', $serviceOrder->costo_total ?? 0))
                ),

                anticipo: Number(
                    @js(old('anticipo', $serviceOrder->anticipo ?? 0))
                ),

                balance: 0,


                /* ======================================================
                    CLIENTE
                ======================================================= */

                loadCustomer() {

                    const select =
                        document.getElementById('customer_id');

                    const option =
                        select?.options[select.selectedIndex];

                    if (!option || !option.value) {

                        this.customer = {
                            nombre: '',
                            apellido_paterno: '',
                            apellido_materno: '',
                            telefono: '',
                            correo: '',
                            pais: '',
                            whatsapp: '',
                            contacto_alternativo: ''
                        };

                        return;
                    }


                    this.customer = {

                        nombre:
                            option.dataset.nombre || '',

                        apellido_paterno:
                            option.dataset.apellidoPaterno || '',

                        apellido_materno:
                            option.dataset.apellidoMaterno || '',

                        telefono:
                            option.dataset.telefono || '',

                        correo:
                            option.dataset.correo || '',

                        pais:
                            option.dataset.pais || '',

                        whatsapp:
                            option.dataset.whatsapp || '',

                        contacto_alternativo:
                            option.dataset.contactoAlternativo || ''

                    };

                },


                /* ======================================================
                    ESTADO
                ======================================================= */

                updateStatusLabel() {

                    const labels = {

                        recibida:
                            'Recibida',

                        en_revision:
                            'En revisión',

                        esperando_autorizacion:
                            'Esperando autorización',

                        en_reparacion:
                            'En reparación',

                        reparada:
                            'Reparada',

                        lista_para_entrega:
                            'Lista para entrega',

                        entregada:
                            'Entregada',

                        cancelada:
                            'Cancelada'

                    };

                    this.statusLabel =
                        labels[this.status] || this.status;

                },


                /* ======================================================
                    BLOQUEO
                ======================================================= */

                changeLockType() {

                    if (this.lockType !== 'Patrón') {

                        return;
                    }


                    this.$nextTick(() => {

                        this.initializePattern();

                    });

                },


                initializePattern() {

                    if (this.lockType !== 'Patrón') {

                        return;
                    }


                    const canvas =
                        document.getElementById('pattern-canvas');

                    if (!canvas) {

                        return;
                    }


                    this.patternCanvas =
                        canvas;

                    this.patternContext =
                        canvas.getContext('2d');


                    this.drawPatternGrid();


                    /*
                     * Si ya existe un patrón almacenado,
                     * lo dibujamos.
                     */

                    if (
                        this.patternData &&
                        this.patternPoints.length === 0
                    ) {

                        try {

                            const parsed =
                                JSON.parse(this.patternData);

                            if (parsed.points) {

                                this.patternPoints =
                                    parsed.points;

                            }

                        } catch (error) {

                            this.patternPoints = [];

                        }

                    }


                    this.drawPatternGrid();

                    this.drawPatternLine();


                    canvas.onpointerdown =
                        (event) => {

                            event.preventDefault();

                            this.isDrawingPattern =
                                true;

                            this.addPatternPoint(event);

                        };


                    canvas.onpointermove =
                        (event) => {

                            if (!this.isDrawingPattern) {

                                return;

                            }

                            event.preventDefault();

                            this.addPatternPoint(event);

                        };


                    canvas.onpointerup =
                        () => {

                            this.isDrawingPattern =
                                false;

                        };


                    canvas.onpointercancel =
                        () => {

                            this.isDrawingPattern =
                                false;

                        };

                },


                drawPatternGrid() {

                    if (
                        !this.patternContext ||
                        !this.patternCanvas
                    ) {

                        return;
                    }


                    const ctx =
                        this.patternContext;

                    const canvas =
                        this.patternCanvas;

                    const size =
                        this.patternSize === '4x4'
                            ? 4
                            : 3;


                    ctx.clearRect(
                        0,
                        0,
                        canvas.width,
                        canvas.height
                    );


                    const padding = 45;

                    const usable =
                        canvas.width -
                        (padding * 2);

                    const spacing =
                        usable /
                        (size - 1);


                    ctx.strokeStyle =
                        '#06b6d4';

                    ctx.lineWidth = 2;


                    for (
                        let row = 0;
                        row < size;
                        row++
                    ) {

                        for (
                            let col = 0;
                            col < size;
                            col++
                        ) {

                            const x =
                                padding +
                                (col * spacing);

                            const y =
                                padding +
                                (row * spacing);


                            ctx.beginPath();

                            ctx.arc(
                                x,
                                y,
                                8,
                                0,
                                Math.PI * 2
                            );

                            ctx.fillStyle =
                                '#e2e8f0';

                            ctx.fill();

                            ctx.stroke();

                        }

                    }

                },


                addPatternPoint(event) {

                    if (!this.patternCanvas) {

                        return;
                    }


                    const rect =
                        this.patternCanvas
                            .getBoundingClientRect();


                    const scaleX =
                        this.patternCanvas.width /
                        rect.width;

                    const scaleY =
                        this.patternCanvas.height /
                        rect.height;


                    const x =
                        (event.clientX - rect.left) *
                        scaleX;

                    const y =
                        (event.clientY - rect.top) *
                        scaleY;


                    const size =
                        this.patternSize === '4x4'
                            ? 4
                            : 3;


                    const padding = 45;

                    const usable =
                        this.patternCanvas.width -
                        (padding * 2);

                    const spacing =
                        usable /
                        (size - 1);


                    let closest = null;

                    let minDistance =
                        Infinity;


                    for (
                        let row = 0;
                        row < size;
                        row++
                    ) {

                        for (
                            let col = 0;
                            col < size;
                            col++
                        ) {

                            const pointX =
                                padding +
                                (col * spacing);

                            const pointY =
                                padding +
                                (row * spacing);


                            const distance =
                                Math.sqrt(
                                    Math.pow(
                                        x - pointX,
                                        2
                                    ) +
                                    Math.pow(
                                        y - pointY,
                                        2
                                    )
                                );


                            if (
                                distance <
                                minDistance
                            ) {

                                minDistance =
                                    distance;

                                closest = {

                                    row,

                                    col,

                                    x: pointX,

                                    y: pointY

                                };

                            }

                        }

                    }


                    if (
                        !closest ||
                        minDistance > 35
                    ) {

                        return;
                    }


                    const pointId =
                        `${closest.row}-${closest.col}`;


                    const alreadyExists =
                        this.patternPoints.some(
                            point =>
                                point.id === pointId
                        );


                    if (alreadyExists) {

                        return;
                    }


                    this.patternPoints.push({

                        id: pointId,

                        row: closest.row,

                        col: closest.col

                    });


                    this.patternData =
                        JSON.stringify({

                            size:
                                this.patternSize,

                            points:
                                this.patternPoints

                        });


                    this.drawPatternGrid();

                    this.drawPatternLine();

                },


                drawPatternLine() {

                    if (
                        !this.patternContext ||
                        !this.patternCanvas
                    ) {

                        return;
                    }


                    const ctx =
                        this.patternContext;

                    const size =
                        this.patternSize === '4x4'
                            ? 4
                            : 3;


                    const padding = 45;

                    const usable =
                        this.patternCanvas.width -
                        (padding * 2);

                    const spacing =
                        usable /
                        (size - 1);


                    if (
                        this.patternPoints.length === 0
                    ) {

                        return;
                    }


                    ctx.strokeStyle =
                        '#0891b2';

                    ctx.lineWidth = 4;

                    ctx.lineCap =
                        'round';

                    ctx.lineJoin =
                        'round';


                    ctx.beginPath();


                    this.patternPoints.forEach(
                        (point, index) => {

                            const x =
                                padding +
                                (point.col * spacing);

                            const y =
                                padding +
                                (point.row * spacing);


                            if (index === 0) {

                                ctx.moveTo(x, y);

                            } else {

                                ctx.lineTo(x, y);

                            }

                        }
                    );


                    ctx.stroke();


                    this.patternPoints.forEach(
                        (point, index) => {

                            const x =
                                padding +
                                (point.col * spacing);

                            const y =
                                padding +
                                (point.row * spacing);


                            ctx.beginPath();

                            ctx.arc(
                                x,
                                y,
                                10,
                                0,
                                Math.PI * 2
                            );

                            ctx.fillStyle =
                                '#0891b2';

                            ctx.fill();


                            ctx.fillStyle =
                                '#ffffff';

                            ctx.font =
                                'bold 10px sans-serif';

                            ctx.textAlign =
                                'center';

                            ctx.textBaseline =
                                'middle';


                            ctx.fillText(
                                index + 1,
                                x,
                                y
                            );

                        }
                    );

                },


                clearPattern() {

                    this.patternPoints = [];

                    this.patternData = '';

                    this.drawPatternGrid();

                },


                /* ======================================================
                    FIRMA
                ======================================================= */

                openSignature() {

                    this.showSignature = true;

                    this.$nextTick(() => {

                        this.initializeSignature();

                    });

                },


                initializeSignature() {

                    const canvas =
                        document.getElementById(
                            'signature-canvas'
                        );

                    if (!canvas) {

                        return;
                    }


                    this.signatureCanvas =
                        canvas;


                    const rect =
                        canvas.getBoundingClientRect();


                    canvas.width =
                        rect.width *
                        window.devicePixelRatio;

                    canvas.height =
                        rect.height *
                        window.devicePixelRatio;


                    this.signatureContext =
                        canvas.getContext('2d');


                    this.signatureContext.scale(
                        window.devicePixelRatio,
                        window.devicePixelRatio
                    );


                    this.signatureContext.strokeStyle =
                        '#0f172a';

                    this.signatureContext.lineWidth =
                        2;

                    this.signatureContext.lineCap =
                        'round';

                    this.signatureContext.lineJoin =
                        'round';


                    canvas.onpointerdown =
                        (event) => {

                            event.preventDefault();

                            this.isDrawingSignature =
                                true;

                            this.signatureContext.beginPath();

                            const point =
                                this.getSignaturePoint(event);

                            this.signatureContext.moveTo(
                                point.x,
                                point.y
                            );

                        };


                    canvas.onpointermove =
                        (event) => {

                            if (
                                !this.isDrawingSignature
                            ) {

                                return;

                            }

                            event.preventDefault();


                            const point =
                                this.getSignaturePoint(event);


                            this.signatureContext.lineTo(
                                point.x,
                                point.y
                            );

                            this.signatureContext.stroke();

                        };


                    canvas.onpointerup =
                        () => {

                            this.isDrawingSignature =
                                false;

                        };


                    canvas.onpointercancel =
                        () => {

                            this.isDrawingSignature =
                                false;

                        };

                },


                getSignaturePoint(event) {

                    const rect =
                        this.signatureCanvas
                            .getBoundingClientRect();


                    return {

                        x:
                            event.clientX -
                            rect.left,

                        y:
                            event.clientY -
                            rect.top

                    };

                },


                clearSignature() {

                    if (
                        !this.signatureCanvas ||
                        !this.signatureContext
                    ) {

                        return;
                    }


                    const canvas =
                        this.signatureCanvas;


                    this.signatureContext.clearRect(
                        0,
                        0,
                        canvas.width,
                        canvas.height
                    );


                    this.signatureData = '';

                },


                saveSignature() {

                    if (!this.signatureCanvas) {

                        return;
                    }


                    this.signatureData =
                        this.signatureCanvas.toDataURL(
                            'image/png'
                        );


                    this.showSignature =
                        false;

                },


                closeSignature() {

                    this.showSignature =
                        false;

                },


                /* ======================================================
                    COSTOS
                ======================================================= */

                calculateBalance() {

                    const total =
                        Number(this.costoTotal) || 0;

                    const advance =
                        Number(this.anticipo) || 0;


                    this.balance =
                        Math.max(
                            0,
                            total - advance
                        );

                },


                /* ======================================================
                    INICIALIZACIÓN
                ======================================================= */

                init() {

                    this.loadCustomer();

                    this.calculateBalance();

                    this.updateStatusLabel();


                    if (
                        this.lockType === 'Patrón'
                    ) {

                        this.$nextTick(() => {

                            this.initializePattern();

                        });

                    }

                }

            };

        }

    </script>

</x-app-layout>

