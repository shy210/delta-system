
@php
    $rol = auth()->user()->role ?? '';

    $esAdministrador = $rol === 'administrador';
    $esGerente = $rol === 'gerente';
    $esVendedor = $rol === 'vendedor';
    $esCajero = $rol === 'cajero';
    $esRecepcionista = $rol === 'recepcionista';
    $esAlmacenista = $rol === 'almacenista';
    $esTecnico = $rol === 'tecnico';
    $esTecnicoExterno = $rol === 'tecnico_externo';
    $esCobradorVendedor = $rol === 'cobrador_vendedor';
    $esCobrador = $rol === 'cobrador';

    $puedeVerSucursales = $esAdministrador || $esGerente;
    $puedeVerFinanzas = $esAdministrador || $esGerente;
    $puedeVerCajas = $esAdministrador || $esGerente;

    $puedeVerClientes = in_array($rol, [
        'administrador',
        'gerente',
        'vendedor',
        'cajero',
        'recepcionista',
        'tecnico',
        'tecnico_externo',
        'cobrador_vendedor',
        'cobrador',
    ]);

    $puedeVerCotizaciones = in_array($rol, [
        'administrador',
        'gerente',
        'vendedor',
        'recepcionista',
        'cobrador_vendedor',
    ]);

    $puedeVerTaller = in_array($rol, [
        'administrador',
        'gerente',
        'vendedor',
        'recepcionista',
        'tecnico',
        'tecnico_externo',
    ]);

    $puedeVerLocaciones = in_array($rol, [
        'administrador',
        'gerente',
        'recepcionista',
        'tecnico',
        'tecnico_externo',
    ]);

    $puedeVerProductos = in_array($rol, [
        'administrador',
        'gerente',
        'almacenista',
        'tecnico',
    ]);

    $puedeVerCatalogosInventario = in_array($rol, [
        'administrador',
        'gerente',
        'almacenista',
    ]);

    $puedeVerAjustes = in_array($rol, [
        'administrador',
        'gerente',
        'almacenista',
        'tecnico',
    ]);

    $puedeVerCompras = in_array($rol, [
        'administrador',
        'gerente',
        'almacenista',
    ]);

    $puedeRealizarVentas = in_array($rol, [
        'administrador',
        'gerente',
        'vendedor',
        'cajero',
        'recepcionista',
        'cobrador_vendedor',
        'cobrador',
    ]);

    $puedeVerUsuarios = $esAdministrador;

    $puedeVerInventario = $puedeVerProductos
        || $puedeVerCatalogosInventario
        || $puedeVerAjustes
        || $puedeVerCompras;

    $linkBase = 'flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm font-medium transition duration-200';
    $linkNormal = 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-white';
    $linkActivo = 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300';

    $esRutaActiva = function ($rutas) {
        return request()->routeIs(...(array) $rutas);
    };

    $claseLink = function ($rutas) use ($linkBase, $linkNormal, $linkActivo, $esRutaActiva) {
        return $linkBase . ' ' . ($esRutaActiva($rutas) ? $linkActivo : $linkNormal);
    };
@endphp

<div
    x-data="{ menuAbierto: false }"
    class="relative"
>
    {{-- Botón para abrir el menú en dispositivos móviles --}}
    <div class="fixed inset-x-0 top-0 z-40 flex items-center justify-between border-b border-gray-200 bg-white px-4 py-3 dark:border-gray-800 dark:bg-gray-900 lg:hidden">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 text-lg font-bold text-white">
                D
            </span>

            <span class="text-lg font-bold tracking-tight text-gray-900 dark:text-white">
                Delta System
            </span>
        </a>

        <button
            type="button"
            @click="menuAbierto = !menuAbierto"
            class="rounded-lg p-2 text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800"
            aria-label="Abrir menú"
        >
            <svg x-show="!menuAbierto" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>

            <svg x-show="menuAbierto" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- Fondo del menú móvil --}}
    <div
        x-show="menuAbierto"
        x-cloak
        @click="menuAbierto = false"
        class="fixed inset-0 z-40 bg-black/50 lg:hidden"
    ></div>

    {{-- Barra lateral --}}
    <aside
        :class="menuAbierto ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col border-r border-gray-200 bg-white transition-transform duration-300 dark:border-gray-800 dark:bg-gray-900 lg:translate-x-0"
    >
        {{-- Logo --}}
        <div class="flex h-20 items-center justify-between border-b border-gray-200 px-6 dark:border-gray-800">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-600 text-xl font-bold text-white shadow-sm">
                    D
                </span>

                <div>
                    <p class="text-lg font-bold tracking-tight text-gray-900 dark:text-white">
                        Delta System
                    </p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        Gestión empresarial
                    </p>
                </div>
            </a>

            <button
                type="button"
                @click="menuAbierto = false"
                class="rounded-lg p-2 text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800 lg:hidden"
                aria-label="Cerrar menú"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Navegación --}}
        <nav class="flex-1 space-y-6 overflow-y-auto px-4 py-5">

            {{-- GENERAL --}}
            <div>
                <p class="mb-2 px-4 text-xs font-semibold uppercase tracking-wider text-gray-400">
                    General
                </p>

                <a
                    href="{{ route('admin.dashboard') }}"
                    @click="menuAbierto = false"
                    class="{{ $claseLink(['admin.dashboard', 'dashboard']) }}"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l9-9 9 9M5 10v10h14V10M9 20v-6h6v6"/>
                    </svg>
                    Dashboard
                </a>

                @if($puedeVerSucursales)
                    <a
                        href="{{ route('branches.index') }}"
                        @click="menuAbierto = false"
                        class="{{ $claseLink('branches.*') }}"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01"/>
                        </svg>
                        Sucursales
                    </a>
                @endif
            </div>

            {{-- OPERACIONES --}}
            <div>
                <p class="mb-2 px-4 text-xs font-semibold uppercase tracking-wider text-gray-400">
                    Operaciones
                </p>

                @if($puedeVerClientes)
                    <a
                        href="{{ route('customers.index') }}"
                        @click="menuAbierto = false"
                        class="{{ $claseLink(['customers.*', 'credit-applications.*']) }}"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H2v-2a4 4 0 017.75-1.3M16 3.13a4 4 0 010 7.75M8 3.13a4 4 0 000 7.75M12 14a4 4 0 100-8 4 4 0 000 8z"/>
                        </svg>
                        Clientes
                    </a>
                @endif

                @if($puedeVerCotizaciones)
                    <a
                        href="{{ route('quotations.index') }}"
                        @click="menuAbierto = false"
                        class="{{ $claseLink('quotations.*') }}"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h6l5 5v11a2 2 0 01-2 2z"/>
                        </svg>
                        Cotizaciones
                    </a>
                @endif

                @if($puedeRealizarVentas)
                    <a
                        href="{{ route('punto-venta.realizar') }}"
                        @click="menuAbierto = false"
                        class="{{ $claseLink('punto-venta.realizar') }}"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l2.4 12.2a2 2 0 002 1.6h8.8a2 2 0 002-1.6L22 7H6M10 21a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z"/>
                        </svg>
                        Realizar venta
                    </a>

                    <a
                        href="{{ route('ventas.index') }}"
                        @click="menuAbierto = false"
                        class="{{ $claseLink(['ventas.*']) }}"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 8h6m-6 4h6"/>
                        </svg>
                        Lista de ventas
                    </a>
                @endif

                @if($puedeVerFinanzas)
                    <a
                        href="{{ route('finance.index') }}"
                        @click="menuAbierto = false"
                        class="{{ $claseLink('finance.*') }}"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.66 0-3 0.9-3 2s1.34 2 3 2 3 .9 3 2-1.34 2-3 2m0-8V6m0 2v8m0 0v2m9-6a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Finanzas
                    </a>
                @endif
            </div>

            {{-- MI TALLER --}}
            @if($puedeVerTaller || $puedeVerLocaciones || $puedeVerCajas)
                <div>
                    <p class="mb-2 px-4 text-xs font-semibold uppercase tracking-wider text-gray-400">
                        Mi taller
                    </p>

                    @if($puedeVerTaller)
                        <a
                            href="{{ route('services.index') }}"
                            @click="menuAbierto = false"
                            class="{{ $claseLink('services.*') }}"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.7 6.3a5 5 0 00-6.4 6.4L3 18l3 3 5.3-5.3a5 5 0 006.4-6.4l-3 3-3-3 3-3z"/>
                            </svg>
                            Servicios
                        </a>

                        <a
                            href="{{ route('service-orders.index') }}"
                            @click="menuAbierto = false"
                            class="{{ $claseLink('service-orders.*') }}"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 7h6m-6 4h6"/>
                            </svg>
                            Órdenes de servicio
                        </a>
                    @endif

                    @if($puedeVerLocaciones)
                        <a
                            href="{{ route('locations.index') }}"
                            @click="menuAbierto = false"
                            class="{{ $claseLink('locations.*') }}"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            Locaciones
                        </a>
                    @endif

                    @if($puedeVerCajas)
                        <a
                            href="{{ route('cajas.index') }}"
                            @click="menuAbierto = false"
                            class="{{ $claseLink('cajas.*') }}"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18v13H3zM3 7l2-4h14l2 4M8 12h8m-8 4h5"/>
                            </svg>
                            Cajas
                        </a>
                    @endif
                </div>
            @endif

            {{-- INVENTARIO --}}
            @if($puedeVerInventario)
                <div>
                    <p class="mb-2 px-4 text-xs font-semibold uppercase tracking-wider text-gray-400">
                        Inventario
                    </p>

                    @if($puedeVerProductos)
                        <a
                            href="{{ route('products.index') }}"
                            @click="menuAbierto = false"
                            class="{{ $claseLink('products.*') }}"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                            Productos
                        </a>
                    @endif

                    @if($puedeVerCatalogosInventario)
                        <a
                            href="{{ route('categories.index') }}"
                            @click="menuAbierto = false"
                            class="{{ $claseLink('categories.*') }}"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                            Categorías
                        </a>

                        <a
                            href="{{ route('suppliers.index') }}"
                            @click="menuAbierto = false"
                            class="{{ $claseLink('suppliers.*') }}"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18v13H3zM3 7l3-4h12l3 4M8 12h8"/>
                            </svg>
                            Proveedores
                        </a>

                        <a
                            href="{{ route('service-combos.index') }}"
                            @click="menuAbierto = false"
                            class="{{ $claseLink('service-combos.*') }}"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5h16M4 12h16M4 19h16M8 5v14m8-14v14"/>
                            </svg>
                            Servicios combo
                        </a>
                    @endif

                    @if($puedeVerAjustes)
                        <a
                            href="{{ route('inventory-adjustments.index') }}"
                            @click="menuAbierto = false"
                            class="{{ $claseLink('inventory-adjustments.*') }}"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Ajustes de inventario
                        </a>
                    @endif

                    @if($puedeVerCompras)
                        <a
                            href="{{ route('purchases.index') }}"
                            @click="menuAbierto = false"
                            class="{{ $claseLink('purchases.*') }}"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l2.4 12.2a2 2 0 002 1.6h8.8a2 2 0 002-1.6L22 7H6M10 21a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z"/>
                            </svg>
                            Compras
                        </a>
                    @endif
                </div>
            @endif

            {{-- ADMINISTRACIÓN --}}
            @if($puedeVerUsuarios)
                <div>
                    <p class="mb-2 px-4 text-xs font-semibold uppercase tracking-wider text-gray-400">
                        Administración
                    </p>

                    <a
                        href="{{ route('users.index') }}"
                        @click="menuAbierto = false"
                        class="{{ $claseLink('users.*') }}"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H2v-2a4 4 0 017.75-1.3M16 3.13a4 4 0 010 7.75M8 3.13a4 4 0 000 7.75M12 14a4 4 0 100-8 4 4 0 000 8z"/>
                        </svg>
                        Usuarios
                    </a>
                </div>
            @endif

        </nav>

        {{-- Perfil y cierre de sesión --}}
        <div class="border-t border-gray-200 p-4 dark:border-gray-800">
            <a
                href="{{ route('profile.edit') }}"
                @click="menuAbierto = false"
                class="{{ $claseLink('profile.*') }}"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                Mi perfil
            </a>

            <div class="mt-3 flex items-center gap-3 rounded-xl bg-gray-50 px-3 py-3 dark:bg-gray-800">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-indigo-100 font-semibold text-indigo-700 dark:bg-indigo-900 dark:text-indigo-300">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                </div>

                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold text-gray-800 dark:text-white">
                        {{ auth()->user()->name }}
                    </p>
                    <p class="truncate text-xs capitalize text-gray-500 dark:text-gray-400">
                        {{ str_replace('_', ' ', $rol) }}
                    </p>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf

                <button
                    type="submit"
                    class="{{ $linkBase }} w-full text-red-600 hover:bg-red-50 hover:text-red-700 dark:text-red-400 dark:hover:bg-red-950"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Cerrar sesión
                </button>
            </form>
        </div>
    </aside>

    {{-- Espacio superior para el menú móvil --}}
    <div class="h-16 lg:hidden"></div>
</div>