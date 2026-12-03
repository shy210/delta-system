<?php

use App\Http\Controllers\ActiveBranchController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CreditApplicationController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\InventoryAdjustmentController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\PostalCodeController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\ServiceComboController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ServiceOrderController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\CajaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PuntoVentaController;
use App\Http\Controllers\Admin\SaleController;
use App\Http\Controllers\Admin\FinanceController;

/*
|--------------------------------------------------------------------------
| Página pública
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Dashboard general
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
|
| Todos los perfiles autenticados pueden consultar el dashboard.
|
*/

Route::middleware([
    'auth',
    'verified',
])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');
});

/*
|--------------------------------------------------------------------------
| Cambio de sucursal activa
|--------------------------------------------------------------------------
|
| Todos los perfiles que trabajan con sucursales pueden cambiar
| entre las sucursales que tengan asignadas.
|
*/

Route::middleware([
    'auth',
    'role:administrador,vendedor,cajero,recepcionista,almacenista,tecnico,gerente,tecnico_externo,cobrador_vendedor,cobrador',
])->group(function () {
    Route::post('/sucursal-activa', [ActiveBranchController::class, 'update'])
        ->name('active-branch.update');
});

/*
|--------------------------------------------------------------------------
| Usuarios
|--------------------------------------------------------------------------
|
| Solo el administrador puede gestionar usuarios.
|
*/

Route::middleware([
    'auth',
    'role:administrador',
])->group(function () {

    // Usuarios - Exportaciones

    Route::get('/usuarios/exportar-excel', [UserController::class, 'exportExcel'])
        ->name('users.export.excel');

    Route::get('/usuarios/exportar-pdf', [UserController::class, 'exportPdf'])
        ->name('users.export.pdf');

    Route::get('/usuarios/imprimir', [UserController::class, 'print'])
        ->name('users.print');

    // Usuarios - CRUD

    Route::resource('usuarios', UserController::class)
        ->parameters([
            'usuarios' => 'user',
        ])
        ->names('users');
});

/*
|--------------------------------------------------------------------------
| Sucursales - Administración
|--------------------------------------------------------------------------
|
| Solo el administrador puede crear, editar y eliminar sucursales.
|
*/

Route::middleware([
    'auth',
    'role:administrador',
    'branch.active',
])->group(function () {

    Route::get('/sucursales/crear', [BranchController::class, 'create'])
        ->name('branches.create');

    Route::post('/sucursales', [BranchController::class, 'store'])
        ->name('branches.store');

    Route::get('/sucursales/{branch}/editar', [BranchController::class, 'edit'])
        ->name('branches.edit');

    Route::put('/sucursales/{branch}', [BranchController::class, 'update'])
        ->name('branches.update');

    Route::delete('/sucursales/{branch}', [BranchController::class, 'destroy'])
        ->name('branches.destroy');
});

Route::middleware([
    'auth',
    'verified',
    'branch.active',
    'role:administrador,gerente',
])->group(function () {
    Route::resource('cajas', CajaController::class)
        ->except(['show'])
        ->names('cajas');
});

Route::prefix('punto-venta')
    ->name('punto-venta.')
    ->middleware('role:administrador,gerente,vendedor,cajero,recepcionista,cobrador_vendedor,cobrador')
    ->group(function () {

        Route::get('/realizar-venta', [
            PuntoVentaController::class,
            'realizarVenta'
        ])->name('realizar');

        Route::post('/realizar-venta/seleccionar-caja', [
            PuntoVentaController::class,
            'seleccionarCaja'
        ])->name('seleccionar-caja');

        Route::post('/realizar-venta/abrir-caja', [
            PuntoVentaController::class,
            'abrirCaja'
        ])->name('abrir-caja');
    });

    Route::middleware([
    'auth',
    'verified',
    'branch.active',
])
    ->prefix('punto-venta')
    ->group(function () {

        Route::get(
            '/ventas',
            [SaleController::class, 'index']
        )->name('ventas.index');

        Route::get(
            '/ventas/{id}',
            [SaleController::class, 'show']
        )->name('ventas.show');

        Route::get(
            '/ventas/{id}/editar',
            [SaleController::class, 'edit']
        )->name('ventas.edit');

        Route::put(
            '/ventas/{id}',
            [SaleController::class, 'update']
        )->name('ventas.update');

        Route::delete(
            '/ventas/{id}',
            [SaleController::class, 'destroy']
        )->name('ventas.destroy');

        Route::get(
            '/ventas-exportar-excel',
            [SaleController::class, 'excel']
        )->name('ventas.excel');

        Route::get(
            '/ventas-exportar-pdf',
            [SaleController::class, 'pdf']
        )->name('ventas.pdf');

        Route::get(
            '/ventas-imprimir',
            [SaleController::class, 'imprimir']
        )->name('ventas.imprimir');

        Route::post(
    '/punto-venta/ventas',
    [SaleController::class, 'store']
)->name('ventas.store');

        
    });

/*
|--------------------------------------------------------------------------
| Sucursales - Consulta
|--------------------------------------------------------------------------
|
| Administrador y gerente pueden consultar sucursales.
|
*/

Route::middleware([
    'auth',
    'role:administrador,gerente',
    'branch.active',
])->group(function () {

    Route::get('/sucursales', [BranchController::class, 'index'])
        ->name('branches.index');

    Route::get('/sucursales/{branch}', [BranchController::class, 'show'])
        ->name('branches.show');
});

/*
|--------------------------------------------------------------------------
| Clientes
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:administrador,gerente,vendedor,cajero,recepcionista,tecnico,tecnico_externo,cobrador_vendedor,cobrador',
    'branch.active',
])->group(function () {

    // Listado y creación

    Route::get('/clientes', [CustomerController::class, 'index'])
        ->name('customers.index');

    Route::get('/clientes/agregar', [CustomerController::class, 'create'])
        ->name('customers.create');

    Route::post('/clientes', [CustomerController::class, 'store'])
        ->name('customers.store');

    // Exportaciones

    Route::get('/clientes/exportar-pdf', [CustomerController::class, 'exportPdf'])
        ->name('customers.export.pdf');

    Route::get('/clientes/exportar-excel', [CustomerController::class, 'exportExcel'])
        ->name('customers.export.excel');

    // Solicitudes de crédito

    Route::get('/clientes/creditos', [CreditApplicationController::class, 'index'])
        ->name('credit-applications.index');

    Route::get('/clientes/creditos/agregar', [CreditApplicationController::class, 'create'])
        ->name('credit-applications.create');

    Route::post('/clientes/creditos', [CreditApplicationController::class, 'store'])
        ->name('credit-applications.store');

    Route::get('/clientes/creditos/exportar-excel', [CreditApplicationController::class, 'exportExcel'])
        ->name('credit-applications.export-excel');

    Route::get('/clientes/creditos/exportar-pdf', [CreditApplicationController::class, 'exportPdf'])
        ->name('credit-applications.export-pdf');

    Route::get('/clientes/creditos/imprimir', [CreditApplicationController::class, 'print'])
        ->name('credit-applications.print');

    Route::get('/clientes/creditos/{creditApplication}', [CreditApplicationController::class, 'show'])
        ->name('credit-applications.show');

    Route::get('/clientes/creditos/{creditApplication}/editar', [CreditApplicationController::class, 'edit'])
        ->name('credit-applications.edit');

    Route::put('/clientes/creditos/{creditApplication}', [CreditApplicationController::class, 'update'])
        ->name('credit-applications.update');

    Route::delete('/clientes/creditos/{creditApplication}', [CreditApplicationController::class, 'destroy'])
        ->name('credit-applications.destroy');

    // Consultar, editar y eliminar clientes

    Route::get('/clientes/{customer}/editar', [CustomerController::class, 'edit'])
        ->name('customers.edit');

    Route::get('/clientes/{customer}', [CustomerController::class, 'show'])
        ->name('customers.show');

    Route::put('/clientes/{customer}', [CustomerController::class, 'update'])
        ->name('customers.update');

    Route::delete('/clientes/{customer}', [CustomerController::class, 'destroy'])
        ->name('customers.destroy');
});

/*
|--------------------------------------------------------------------------
| API - Código Postal
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->get(
    '/api/codigo-postal/{codigoPostal}',
    [PostalCodeController::class, 'search']
)->name('postal-code.search');

/*
|--------------------------------------------------------------------------
| Servicios
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:administrador,gerente,vendedor,recepcionista,tecnico,tecnico_externo',
    'branch.active',
])->group(function () {

    // Exportaciones

    Route::get('/servicios/exportar-excel', [ServiceController::class, 'exportExcel'])
        ->name('services.export.excel');

    Route::get('/servicios/exportar-pdf', [ServiceController::class, 'exportPdf'])
        ->name('services.export.pdf');

    // Impresión

    Route::get('/servicios/imprimir', [ServiceController::class, 'print'])
        ->name('services.print');

    // Búsqueda

    Route::get('/servicios/buscar', [ServiceController::class, 'search'])
        ->name('services.search');

    // Activar / desactivar

    Route::patch('/servicios/{service}/estado', [ServiceController::class, 'toggleStatus'])
        ->name('services.toggle-status');

    // CRUD

    Route::resource('servicios', ServiceController::class)
        ->parameters([
            'servicios' => 'service',
        ])
        ->names('services');
});

/*
|--------------------------------------------------------------------------
| Mi Taller - Órdenes de servicio
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:administrador,gerente,vendedor,recepcionista,tecnico,tecnico_externo',
    'branch.active',
])->group(function () {

    // Listado

    Route::get('/mi-taller/ordenes', [ServiceOrderController::class, 'index'])
        ->name('service-orders.index');

    // Exportaciones

    Route::get('/mi-taller/ordenes/exportar-excel', [ServiceOrderController::class, 'exportExcel'])
        ->name('service-orders.export.excel');

    Route::get('/mi-taller/ordenes/exportar-pdf', [ServiceOrderController::class, 'exportPdf'])
        ->name('service-orders.export.pdf');

    // Impresión

    Route::get('/mi-taller/ordenes/imprimir', [ServiceOrderController::class, 'print'])
        ->name('service-orders.print');

    // Crear

    Route::get('/mi-taller/ordenes/crear', [ServiceOrderController::class, 'create'])
        ->name('service-orders.create');

    Route::post('/mi-taller/ordenes', [ServiceOrderController::class, 'store'])
        ->name('service-orders.store');

    // Archivos y evidencias

    Route::delete(
        '/mi-taller/ordenes/{serviceOrder}/archivos/{attachment}',
        [ServiceOrderController::class, 'destroyAttachment']
    )->name('service-orders.attachments.destroy');

    // Consultar

    Route::get('/mi-taller/ordenes/{serviceOrder}', [ServiceOrderController::class, 'show'])
        ->name('service-orders.show');

    // Editar

    Route::get('/mi-taller/ordenes/{serviceOrder}/editar', [ServiceOrderController::class, 'edit'])
        ->name('service-orders.edit');

    Route::put('/mi-taller/ordenes/{serviceOrder}', [ServiceOrderController::class, 'update'])
        ->name('service-orders.update');

    // Eliminar

    Route::delete('/mi-taller/ordenes/{serviceOrder}', [ServiceOrderController::class, 'destroy'])
        ->name('service-orders.destroy');
});

/*
|--------------------------------------------------------------------------
| Mi Taller - Locaciones
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:administrador,gerente,recepcionista,tecnico,tecnico_externo',
    'branch.active',
])->group(function () {

    Route::get('/mi-taller/locaciones/exportar-excel', [LocationController::class, 'exportExcel'])
        ->name('locations.export.excel');

    Route::get('/mi-taller/locaciones/exportar-pdf', [LocationController::class, 'exportPdf'])
        ->name('locations.export.pdf');

    Route::get('/mi-taller/locaciones/imprimir', [LocationController::class, 'print'])
        ->name('locations.print');

    Route::resource('mi-taller/locaciones', LocationController::class)
        ->parameters([
            'locaciones' => 'location',
        ])
        ->names('locations');
});

/*
|--------------------------------------------------------------------------
| Cotizaciones
|--------------------------------------------------------------------------
|
| Las cotizaciones son un módulo independiente de las órdenes de servicio.
|
*/

Route::middleware([
    'auth',
    'role:administrador,gerente,vendedor,recepcionista,cobrador_vendedor',
    'branch.active',
])->group(function () {

    // Listado

    Route::get('/cotizaciones', [QuotationController::class, 'index'])
        ->name('quotations.index');

    // Crear

    Route::get('/cotizaciones/crear', [QuotationController::class, 'create'])
        ->name('quotations.create');

    Route::post('/cotizaciones', [QuotationController::class, 'store'])
        ->name('quotations.store');

    // Aprobar / rechazar

    Route::post('/cotizaciones/{quotation}/aprobar', [QuotationController::class, 'approve'])
        ->name('quotations.approve');

    Route::post('/cotizaciones/{quotation}/rechazar', [QuotationController::class, 'reject'])
        ->name('quotations.reject');

    // Exportaciones

    Route::get('/cotizaciones/exportar/excel', [QuotationController::class, 'exportExcel'])
        ->name('quotations.export.excel');

    Route::get('/cotizaciones/exportar/pdf', [QuotationController::class, 'exportPdf'])
        ->name('quotations.export.pdf');

    // Consultar

    Route::get('/cotizaciones/{quotation}', [QuotationController::class, 'show'])
        ->name('quotations.show');

    // Editar

    Route::get('/cotizaciones/{quotation}/editar', [QuotationController::class, 'edit'])
        ->name('quotations.edit');

    Route::put('/cotizaciones/{quotation}', [QuotationController::class, 'update'])
        ->name('quotations.update');

    // Eliminar

    Route::delete('/cotizaciones/{quotation}', [QuotationController::class, 'destroy'])
        ->name('quotations.destroy');

    // Crear producto desde cotización

    Route::post('/cotizaciones/productos/crear', [QuotationController::class, 'storeProductFromQuotation'])
        ->name('quotations.products.store');

    // Crear servicio desde cotización

    Route::post('/cotizaciones/servicios/crear', [QuotationController::class, 'storeServiceFromQuotation'])
        ->name('quotations.services.store');
});

/*
|--------------------------------------------------------------------------
| Inventario - Productos
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:administrador,gerente,almacenista,tecnico',
    'branch.active',
])->group(function () {

    Route::get('/productos/exportar-excel', [ProductController::class, 'exportExcel'])
        ->name('products.export-excel');

    Route::get('/productos/exportar-pdf', [ProductController::class, 'exportPdf'])
        ->name('products.export-pdf');

    Route::resource('productos', ProductController::class)
        ->parameters([
            'productos' => 'product',
        ])
        ->names('products');
});

/*
|--------------------------------------------------------------------------
| Inventario - Categorías
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:administrador,gerente,almacenista',
    'branch.active',
])->group(function () {

    Route::get('/categorias/exportar-excel', [CategoryController::class, 'exportExcel'])
        ->name('categories.export-excel');

    Route::get('/categorias/exportar-pdf', [CategoryController::class, 'exportPdf'])
        ->name('categories.export-pdf');

    Route::resource('categorias', CategoryController::class)
        ->parameters([
            'categorias' => 'category',
        ])
        ->names('categories');
});

/*
|--------------------------------------------------------------------------
| Inventario - Proveedores
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:administrador,gerente,almacenista',
    'branch.active',
])->group(function () {

    Route::get('/proveedores/exportar-excel', [SupplierController::class, 'exportExcel'])
        ->name('suppliers.export-excel');

    Route::get('/proveedores/exportar-pdf', [SupplierController::class, 'exportPdf'])
        ->name('suppliers.export-pdf');

    Route::resource('proveedores', SupplierController::class)
        ->parameters([
            'proveedores' => 'supplier',
        ])
        ->names('suppliers');
});

/*
|--------------------------------------------------------------------------
| Inventario - Ajustes
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:administrador,gerente,almacenista,tecnico',
    'branch.active',
])->group(function () {

    Route::get('/ajustes/exportar-excel', [InventoryAdjustmentController::class, 'exportExcel'])
        ->name('inventory-adjustments.export-excel');

    Route::get('/ajustes/exportar-pdf', [InventoryAdjustmentController::class, 'exportPdf'])
        ->name('inventory-adjustments.export-pdf');

    Route::post('/ajustes/{inventoryAdjustment}/aprobar', [InventoryAdjustmentController::class, 'approve'])
        ->name('inventory-adjustments.approve');

    Route::post('/ajustes/{inventoryAdjustment}/rechazar', [InventoryAdjustmentController::class, 'reject'])
        ->name('inventory-adjustments.reject');

    Route::resource('ajustes', InventoryAdjustmentController::class)
        ->parameters([
            'ajustes' => 'inventoryAdjustment',
        ])
        ->names('inventory-adjustments');
});
/*
|--------------------------------------------------------------------------
| Finanzas
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'verified',
    'branch.active',
    'role:administrador,gerente',
])->prefix('finanzas')->name('finance.')->group(function () {

    Route::get('/', [FinanceController::class, 'index'])
        ->name('index');

});

/*
|--------------------------------------------------------------------------
| Inventario - Servicios combo
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:administrador,gerente,almacenista',
    'branch.active',
])->group(function () {

    Route::get('/servicios-combo/exportar-excel', [ServiceComboController::class, 'exportExcel'])
        ->name('service-combos.export-excel');

    Route::get('/servicios-combo/exportar-pdf', [ServiceComboController::class, 'exportPdf'])
        ->name('service-combos.export-pdf');

    Route::resource('servicios-combo', ServiceComboController::class)
        ->parameters([
            'servicios-combo' => 'serviceCombo',
        ])
        ->names('service-combos');
});

/*
|--------------------------------------------------------------------------
| Compras
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:administrador,gerente,almacenista',
    'branch.active',
])->group(function () {

    // Lista de compras

    Route::get('/compras', [PurchaseController::class, 'index'])
        ->name('purchases.index');

    // Nueva compra

    Route::get('/compras/nueva', [PurchaseController::class, 'create'])
        ->name('purchases.create');

    // Guardar compra

    Route::post('/compras', [PurchaseController::class, 'store'])
        ->name('purchases.store');

    // Productos

    Route::get('/compras/productos', [PurchaseController::class, 'products'])
        ->name('purchases.products');

    Route::get('/compras/buscar-productos', [PurchaseController::class, 'searchProducts'])
        ->name('purchases.search-products');

    // Exportaciones

    Route::get('/compras/exportar-excel', [PurchaseController::class, 'exportExcel'])
        ->name('purchases.export.excel');

    Route::get('/compras/exportar-pdf', [PurchaseController::class, 'exportPdf'])
        ->name('purchases.export.pdf');

    Route::get('/compras/imprimir', [PurchaseController::class, 'print'])
        ->name('purchases.print');

    // Edición

    Route::get('/compras/{purchase}/editar', [PurchaseController::class, 'edit'])
        ->name('purchases.edit');

    Route::put('/compras/{purchase}', [PurchaseController::class, 'update'])
        ->name('purchases.update');

    Route::delete('/compras/{purchase}', [PurchaseController::class, 'destroy'])
        ->name('purchases.destroy');

    // Detalle

    // IMPORTANTE: debe quedar después de las rutas anteriores.

    Route::get('/compras/{purchase}', [PurchaseController::class, 'show'])
        ->name('purchases.show');
});

/*
|--------------------------------------------------------------------------
| Archivos adicionales de Laravel Breeze
|--------------------------------------------------------------------------
*/

require __DIR__ . '/profile.php';
require __DIR__ . '/auth.php';