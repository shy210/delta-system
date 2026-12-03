<x-app-layout>
    <div
        x-data
        class="min-h-screen bg-slate-50 dark:bg-slate-950"
    >
        {{-- Encabezado --}}
        <div class="border-b border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">

                <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">

                    <div class="flex items-start gap-4">
                        {{-- Regresar --}}
                        <a
                            href="{{ route('service-orders.index') }}"
                            class="mt-1 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-50 hover:text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700 dark:hover:text-white"
                            title="Regresar a órdenes"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </a>

                        <div>
                            <div class="mb-1 flex items-center gap-2">
                                <span class="text-xs font-semibold uppercase tracking-wider text-cyan-600 dark:text-cyan-400">
                                    Orden de servicio
                                </span>

                                <span class="text-xs text-slate-400 dark:text-slate-500">
                                    #{{ str_pad($serviceOrder->id, 5, '0', STR_PAD_LEFT) }}
                                </span>
                            </div>

                            <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-3xl">
                                Detalle de la orden
                            </h1>

                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                Consulta la información completa y el seguimiento de esta orden.
                            </p>
                        </div>
                    </div>

                    {{-- Acciones --}}
                    <div class="flex flex-wrap items-center gap-2">

                        <a
                            href="{{ route('service-orders.edit', $serviceOrder) }}"
                            class="inline-flex items-center gap-2 rounded-xl bg-cyan-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-cyan-700 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                            </svg>
                            Editar orden
                        </a>

                        <button
                            type="button"
                            onclick="window.print()"
                            class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 9V2h12v7"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 14h12v8H6z"/>
                            </svg>
                            Imprimir
                        </button>

                    </div>
                </div>
            </div>
        </div>

        {{-- Contenido --}}
        <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">

            {{-- Estado --}}
            @php
                $statusConfig = [
                    'recibida' => [
                        'label' => 'Recibida',
                        'class' => 'bg-blue-50 text-blue-700 ring-blue-600/20 dark:bg-blue-500/10 dark:text-blue-400',
                    ],
                    'en_revision' => [
                        'label' => 'En revisión',
                        'class' => 'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-400',
                    ],
                    'esperando_autorizacion' => [
                        'label' => 'Esperando autorización',
                        'class' => 'bg-violet-50 text-violet-700 ring-violet-600/20 dark:bg-violet-500/10 dark:text-violet-400',
                    ],
                    'en_reparacion' => [
                        'label' => 'En reparación',
                        'class' => 'bg-orange-50 text-orange-700 ring-orange-600/20 dark:bg-orange-500/10 dark:text-orange-400',
                    ],
                    'reparada' => [
                        'label' => 'Reparada',
                        'class' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-500/10 dark:text-emerald-400',
                    ],
                    'lista_para_entrega' => [
                        'label' => 'Lista para entrega',
                        'class' => 'bg-cyan-50 text-cyan-700 ring-cyan-600/20 dark:bg-cyan-500/10 dark:text-cyan-400',
                    ],
                    'entregada' => [
                        'label' => 'Entregada',
                        'class' => 'bg-green-50 text-green-700 ring-green-600/20 dark:bg-green-500/10 dark:text-green-400',
                    ],
                    'cancelada' => [
                        'label' => 'Cancelada',
                        'class' => 'bg-red-50 text-red-700 ring-red-600/20 dark:bg-red-500/10 dark:text-red-400',
                    ],
                ];

                $currentStatus = $statusConfig[$serviceOrder->estado] ?? [
                    'label' => ucfirst(str_replace('_', ' ', $serviceOrder->estado)),
                    'class' => 'bg-slate-100 text-slate-700 ring-slate-500/20 dark:bg-slate-800 dark:text-slate-300',
                ];

                $customerName = trim(
                    ($serviceOrder->customer->nombre ?? '') . ' ' .
                    ($serviceOrder->customer->apellido_paterno ?? '') . ' ' .
                    ($serviceOrder->customer->apellido_materno ?? '')
                );

                $customerName = $customerName ?: 'Sin cliente';

                $customerInitials = collect(
                    preg_split('/\s+/', $customerName)
                )
                ->filter()
                ->take(2)
                ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
                ->implode('');

                $deviceType = $serviceOrder->device->tipo_equipo ?? 'Equipo';
                $deviceBrand = $serviceOrder->device->marca ?? 'Sin marca';
                $deviceModel = $serviceOrder->device->modelo ?? 'Sin modelo';

                $deviceName = trim($deviceBrand . ' ' . $deviceModel);

                $saldo = max(
                    0,
                    (float) $serviceOrder->costo_total -
                    (float) $serviceOrder->anticipo
                );
            @endphp

            {{-- Tarjeta principal de estado --}}
            <div class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">

                <div class="flex flex-col gap-5 p-5 sm:p-6 lg:flex-row lg:items-center lg:justify-between">

                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-cyan-50 text-cyan-600 dark:bg-cyan-500/10 dark:text-cyan-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 3h6"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2V3"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h8M8 18h5"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                Orden #{{ str_pad($serviceOrder->id, 5, '0', STR_PAD_LEFT) }}
                            </p>

                            <h2 class="text-lg font-bold text-slate-900 dark:text-white">
                                {{ $deviceName }}
                            </h2>

                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                {{ $deviceType }}
                            </p>
                        </div>
                    </div>

                    <div>
                        <span class="inline-flex items-center rounded-full px-3 py-1.5 text-sm font-semibold ring-1 ring-inset {{ $currentStatus['class'] }}">
                            <span class="mr-2 h-2 w-2 rounded-full bg-current"></span>
                            {{ $currentStatus['label'] }}
                        </span>
                    </div>
                </div>

                {{-- Barra de información rápida --}}
                <div class="grid grid-cols-1 border-t border-slate-200 dark:border-slate-800 sm:grid-cols-3">

                    <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-800 sm:border-b-0 sm:border-r">
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400 dark:text-slate-500">
                            Cliente
                        </p>
                        <p class="mt-1 truncate text-sm font-semibold text-slate-800 dark:text-slate-200">
                            {{ $customerName }}
                        </p>
                    </div>

                    <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-800 sm:border-b-0 sm:border-r">
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400 dark:text-slate-500">
                            Sucursal
                        </p>
                        <p class="mt-1 truncate text-sm font-semibold text-slate-800 dark:text-slate-200">
                            {{ $serviceOrder->branch->nombre ?? 'Sin sucursal' }}
                        </p>
                    </div>

                    <div class="px-5 py-4">
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400 dark:text-slate-500">
                            Recibida por
                        </p>
                        <p class="mt-1 truncate text-sm font-semibold text-slate-800 dark:text-slate-200">
                            {{ $serviceOrder->usuarioRecibio->name ?? 'Sin registro' }}
                        </p>
                    </div>

                </div>
            </div>

            {{-- Grid principal --}}
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                {{-- Columna principal --}}
                <div class="space-y-6 lg:col-span-2">

                    {{-- Información del cliente --}}
                    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">

                        <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                            <div class="flex items-center gap-3">
                                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19a6 6 0 00-12 0"/>
                                        <circle cx="9" cy="7" r="4"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 8v6M22 11h-6"/>
                                    </svg>
                                </div>

                                <div>
                                    <h3 class="font-semibold text-slate-900 dark:text-white">
                                        Información del cliente
                                    </h3>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">
                                        Datos del cliente asociado a la orden
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="p-5 sm:p-6">
                            <div class="flex flex-col gap-5 sm:flex-row sm:items-center">

                                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-cyan-50 text-lg font-bold text-cyan-700 dark:bg-cyan-500/10 dark:text-cyan-400">
                                    {{ $customerInitials ?: 'CL' }}
                                </div>

                                <div class="min-w-0 flex-1">
                                    <h4 class="text-lg font-bold text-slate-900 dark:text-white">
                                        {{ $customerName }}
                                    </h4>

                                    <div class="mt-2 flex flex-wrap gap-x-5 gap-y-2 text-sm text-slate-500 dark:text-slate-400">

                                        @if($serviceOrder->customer->telefono ?? null)
                                            <span class="inline-flex items-center gap-1.5">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6A19.79 19.79 0 012.12 4.18 2 2 0 014.11 2h3a2 2 0 012 1.72c.12.9.33 1.78.62 2.63a2 2 0 01-.45 2.11L8 9.73a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.85.29 1.73.5 2.63.62A2 2 0 0122 16.92z"/>
                                                </svg>
                                                {{ $serviceOrder->customer->telefono }}
                                            </span>
                                        @endif

                                        @if($serviceOrder->customer->correo ?? null)
                                            <span class="inline-flex items-center gap-1.5">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2-2-2z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M22 6l-10 7L2 6"/>
                                                </svg>
                                                {{ $serviceOrder->customer->correo }}
                                            </span>
                                        @endif

                                        @if($serviceOrder->customer->whatsapp ?? null)
                                            <span class="inline-flex items-center gap-1.5">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 018.5-8.5 8.5 8.5 0 018.5 8.5z"/>
                                                </svg>
                                                {{ $serviceOrder->customer->whatsapp }}
                                            </span>
                                        @endif

                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Información del equipo --}}
                    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">

                        <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                            <div class="flex items-center gap-3">
                                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <rect x="6" y="2" width="12" height="20" rx="2"/>
                                        <path stroke-linecap="round" d="M10 18h4"/>
                                    </svg>
                                </div>

                                <div>
                                    <h3 class="font-semibold text-slate-900 dark:text-white">
                                        Información del equipo
                                    </h3>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">
                                        Características y condiciones del dispositivo recibido
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-x-8 gap-y-5 p-5 sm:grid-cols-2 sm:p-6">

                            <div>
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-400 dark:text-slate-500">
                                    Tipo de equipo
                                </p>
                                <p class="mt-1 text-sm font-semibold text-slate-800 dark:text-slate-200">
                                    {{ $serviceOrder->device->tipo_equipo ?? 'No especificado' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-400 dark:text-slate-500">
                                    Marca
                                </p>
                                <p class="mt-1 text-sm font-semibold text-slate-800 dark:text-slate-200">
                                    {{ $serviceOrder->device->marca ?? 'No especificada' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-400 dark:text-slate-500">
                                    Modelo
                                </p>
                                <p class="mt-1 text-sm font-semibold text-slate-800 dark:text-slate-200">
                                    {{ $serviceOrder->device->modelo ?? 'No especificado' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-400 dark:text-slate-500">
                                    Color
                                </p>
                                <p class="mt-1 text-sm font-semibold text-slate-800 dark:text-slate-200">
                                    {{ $serviceOrder->device->color ?? 'No especificado' }}
                                </p>
                            </div>

                            <div class="sm:col-span-2">
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-400 dark:text-slate-500">
                                    IMEI / Número de serie
                                </p>
                                <p class="mt-1 break-all font-mono text-sm font-semibold text-slate-800 dark:text-slate-200">
                                    {{ $serviceOrder->device->imei_numero_serie ?? 'No registrado' }}
                                </p>
                            </div>

                            @if($serviceOrder->device->tipo_bloqueo ?? null)
                                <div>
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400 dark:text-slate-500">
                                        Tipo de bloqueo
                                    </p>
                                    <p class="mt-1 text-sm font-semibold text-slate-800 dark:text-slate-200">
                                        {{ $serviceOrder->device->tipo_bloqueo }}
                                    </p>
                                </div>
                            @endif

                            @if($serviceOrder->device->tamano_patron ?? null)
                                <div>
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400 dark:text-slate-500">
                                        Tamaño del patrón
                                    </p>
                                    <p class="mt-1 text-sm font-semibold text-slate-800 dark:text-slate-200">
                                        {{ $serviceOrder->device->tamano_patron }}
                                    </p>
                                </div>
                            @endif

                            <div class="sm:col-span-2">
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-400 dark:text-slate-500">
                                    Condiciones del equipo
                                </p>

                                <div class="mt-2 rounded-xl bg-slate-50 p-4 text-sm leading-6 text-slate-600 dark:bg-slate-800/60 dark:text-slate-300">
                                    {{ $serviceOrder->device->condiciones_equipo ?? 'Sin información registrada.' }}
                                </div>
                            </div>

                            @if($serviceOrder->device->accesorios_entregados ?? null)
                                <div class="sm:col-span-2">
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400 dark:text-slate-500">
                                        Accesorios entregados
                                    </p>

                                    <div class="mt-2 rounded-xl bg-slate-50 p-4 text-sm leading-6 text-slate-600 dark:bg-slate-800/60 dark:text-slate-300">
                                        {{ $serviceOrder->device->accesorios_entregados }}
                                    </div>
                                </div>
                            @endif

                        </div>
                    </section>

                    {{-- Problema y solución --}}
                    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">

                        <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                            <div class="flex items-center gap-3">
                                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6M9 16h6M9 8h6"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                                    </svg>
                                </div>

                                <div>
                                    <h3 class="font-semibold text-slate-900 dark:text-white">
                                        Diagnóstico y reparación
                                    </h3>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">
                                        Información relacionada con el servicio solicitado
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-5 p-5 sm:p-6">

                            <div>
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-400 dark:text-slate-500">
                                    Problema reportado
                                </p>

                                <div class="mt-2 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm leading-6 text-slate-700 dark:border-slate-700 dark:bg-slate-800/60 dark:text-slate-300">
                                    {{ $serviceOrder->problema_reportado ?: 'Sin información registrada.' }}
                                </div>
                            </div>

                            <div>
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-400 dark:text-slate-500">
                                    Solución / trabajo realizado
                                </p>

                                <div class="mt-2 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm leading-6 text-slate-700 dark:border-slate-700 dark:bg-slate-800/60 dark:text-slate-300">
                                    {{ $serviceOrder->solucion ?: 'Aún no se ha registrado una solución.' }}
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                                <div class="rounded-xl border border-slate-200 p-4 dark:border-slate-700">
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400 dark:text-slate-500">
                                        Revisión anterior
                                    </p>

                                    <div class="mt-2 flex items-center gap-2">
                                        @if($serviceOrder->revisado_anteriormente)
                                            <span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700 dark:bg-amber-500/10 dark:text-amber-400">
                                                Sí
                                            </span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                                No
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="rounded-xl border border-slate-200 p-4 dark:border-slate-700">
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400 dark:text-slate-500">
                                        Técnico asignado
                                    </p>

                                    <p class="mt-2 text-sm font-semibold text-slate-800 dark:text-slate-200">
                                        {{ $serviceOrder->tecnico->name ?? 'Sin técnico asignado' }}
                                    </p>
                                </div>

                            </div>

                        </div>
                    </section>

                    {{-- Archivos --}}
                    @if(isset($serviceOrder->attachments) && $serviceOrder->attachments->count())
                        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">

                            <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.44 11.05l-9.19 9.19a6 6 0 01-8.49-8.49l9.19-9.19a4 4 0 015.66 5.66l-9.2 9.19a2 2 0 01-2.83-2.83l8.49-8.48"/>
                                        </svg>
                                    </div>

                                    <div>
                                        <h3 class="font-semibold text-slate-900 dark:text-white">
                                            Archivos adjuntos
                                        </h3>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">
                                            Evidencias y documentos asociados a la orden
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="divide-y divide-slate-100 dark:divide-slate-800">
                                @foreach($serviceOrder->attachments as $attachment)
                                    <div class="flex flex-col gap-4 p-4 sm:flex-row sm:items-center sm:justify-between">

                                        <div class="flex min-w-0 items-center gap-3">

                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-300">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 2v6h6"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 13h8M8 17h6"/>
                                                </svg>
                                            </div>

                                            <div class="min-w-0">
                                                <a
                                                    href="{{ asset('storage/' . $attachment->ruta) }}"
                                                    target="_blank"
                                                    class="block truncate text-sm font-semibold text-slate-800 hover:text-cyan-600 dark:text-slate-200 dark:hover:text-cyan-400"
                                                >
                                                    {{ $attachment->nombre_original }}
                                                </a>

                                                <p class="mt-0.5 text-xs text-slate-400 dark:text-slate-500">
                                                    {{ $attachment->mime_type ?? 'Archivo' }}
                                                    @if($attachment->tamano)
                                                        · {{ number_format($attachment->tamano / 1024, 1) }} KB
                                                    @endif
                                                </p>
                                            </div>
                                        </div>

                                        <div class="flex shrink-0 items-center gap-2">

                                            <a
                                                href="{{ asset('storage/' . $attachment->ruta) }}"
                                                target="_blank"
                                                class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800"
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.46 12C3.73 7.94 7.52 5 12 5s8.27 2.94 9.54 7c-1.27 4.06-5.06 7-9.54 7s-8.27-2.94-9.54-7z"/>
                                                </svg>
                                                Ver
                                            </a>

                                            <form
                                                method="POST"
                                                action="{{ route('service-orders.attachments.destroy', [$serviceOrder, $attachment]) }}"
                                                onsubmit="return confirm('¿Deseas eliminar este archivo?');"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="inline-flex items-center justify-center rounded-lg border border-red-200 p-2 text-red-600 transition hover:bg-red-50 dark:border-red-900/50 dark:text-red-400 dark:hover:bg-red-500/10"
                                                    title="Eliminar archivo"
                                                >
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 6V4a2 2 0 012-2h4a2 2 0 012 2v2"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 6l-1 14H6L5 6"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 11v5M14 11v5"/>
                                                    </svg>
                                                </button>
                                            </form>

                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @endif

                </div>

                {{-- Columna lateral --}}
                <div class="space-y-6">

                    {{-- Información económica --}}
                    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">

                        <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                            <div class="flex items-center gap-3">
                                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 1v22M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>
                                    </svg>
                                </div>

                                <div>
                                    <h3 class="font-semibold text-slate-900 dark:text-white">
                                        Resumen económico
                                    </h3>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">
                                        Información de pago
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="p-5">

                            <div class="space-y-4">

                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-slate-500 dark:text-slate-400">
                                        Costo total
                                    </span>

                                    <span class="text-base font-bold text-slate-900 dark:text-white">
                                        ${{ number_format((float) $serviceOrder->costo_total, 2) }}
                                    </span>
                                </div>

                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-slate-500 dark:text-slate-400">
                                        Anticipo
                                    </span>

                                    <span class="text-sm font-semibold text-emerald-600 dark:text-emerald-400">
                                        ${{ number_format((float) $serviceOrder->anticipo, 2) }}
                                    </span>
                                </div>

                                <div class="border-t border-slate-200 pt-4 dark:border-slate-700">
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm font-semibold text-slate-700 dark:text-slate-300">
                                            Saldo pendiente
                                        </span>

                                        <span class="text-lg font-bold {{ $saldo > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-emerald-600 dark:text-emerald-400' }}">
                                            ${{ number_format($saldo, 2) }}
                                        </span>
                                    </div>
                                </div>

                            </div>

                            @if($serviceOrder->tiene_garantia)
                                <div class="mt-5 flex items-start gap-3 rounded-xl bg-emerald-50 p-3.5 dark:bg-emerald-500/10">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600 dark:text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"/>
                                    </svg>

                                    <div>
                                        <p class="text-sm font-semibold text-emerald-800 dark:text-emerald-300">
                                            Servicio con garantía
                                        </p>

                                        <p class="mt-0.5 text-xs text-emerald-700 dark:text-emerald-400">
                                            Esta orden cuenta con garantía registrada.
                                        </p>
                                    </div>
                                </div>
                            @endif

                        </div>
                    </section>

                    {{-- Fechas --}}
                    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">

                        <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                            <div class="flex items-center gap-3">
                                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                                        <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/>
                                    </svg>
                                </div>

                                <div>
                                    <h3 class="font-semibold text-slate-900 dark:text-white">
                                        Fechas y entrega
                                    </h3>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">
                                        Programación de la orden
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-5 p-5">

                            <div>
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-400 dark:text-slate-500">
                                    Reparación programada
                                </p>

                                <p class="mt-1 text-sm font-semibold text-slate-800 dark:text-slate-200">
                                    {{ $serviceOrder->fecha_reparacion_programada?->format('d/m/Y') ?? 'No programada' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-400 dark:text-slate-500">
                                    Entrega prometida
                                </p>

                                <p class="mt-1 text-sm font-semibold text-slate-800 dark:text-slate-200">
                                    {{ $serviceOrder->fecha_entrega_prometida?->format('d/m/Y') ?? 'No registrada' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-400 dark:text-slate-500">
                                    Hora de entrega
                                </p>

                                <p class="mt-1 text-sm font-semibold text-slate-800 dark:text-slate-200">
                                    @if($serviceOrder->hora_entrega_prometida)
                                        {{ \Carbon\Carbon::parse($serviceOrder->hora_entrega_prometida)->format('h:i A') }}
                                    @else
                                        No registrada
                                    @endif
                                </p>
                            </div>

                        </div>
                    </section>

                    {{-- Observaciones --}}
                    @if($serviceOrder->observaciones)
                        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">

                            <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 018.5-8.5 8.5 8.5 0 018.5 8.5z"/>
                                        </svg>
                                    </div>

                                    <div>
                                        <h3 class="font-semibold text-slate-900 dark:text-white">
                                            Observaciones
                                        </h3>
                                    </div>
                                </div>
                            </div>

                            <div class="p-5">
                                <p class="text-sm leading-6 text-slate-600 dark:text-slate-300">
                                    {{ $serviceOrder->observaciones }}
                                </p>
                            </div>

                        </section>
                    @endif

                    {{-- Información del registro --}}
                    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">

                        <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                            <h3 class="font-semibold text-slate-900 dark:text-white">
                                Información del registro
                            </h3>
                        </div>

                        <div class="space-y-4 p-5">

                            <div>
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-400 dark:text-slate-500">
                                    Creada
                                </p>

                                <p class="mt-1 text-sm text-slate-700 dark:text-slate-300">
                                    {{ $serviceOrder->created_at?->format('d/m/Y h:i A') ?? '—' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-400 dark:text-slate-500">
                                    Última actualización
                                </p>

                                <p class="mt-1 text-sm text-slate-700 dark:text-slate-300">
                                    {{ $serviceOrder->updated_at?->format('d/m/Y h:i A') ?? '—' }}
                                </p>
                            </div>

                        </div>
                    </section>

                </div>
            </div>

        </main>
    </div>

    {{-- Estilos únicamente para impresión --}}
    <style>
        @media print {
            nav,
            header,
            button,
            a[href*="edit"],
            a[href*="index"],
            form {
                display: none !important;
            }

            body {
                background: white !important;
            }

            .dark\:bg-slate-950,
            .dark\:bg-slate-900,
            .dark\:bg-slate-800 {
                background: white !important;
            }

            .dark\:text-white,
            .dark\:text-slate-200,
            .dark\:text-slate-300 {
                color: #0f172a !important;
            }

            .shadow-sm {
                box-shadow: none !important;
            }

            .border-slate-200,
            .dark\:border-slate-800,
            .dark\:border-slate-700 {
                border-color: #e2e8f0 !important;
            }

            main {
                max-width: 100% !important;
                padding: 0 !important;
            }
        }
    </style>
</x-app-layout>