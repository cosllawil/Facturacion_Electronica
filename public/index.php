<?php

/**
 * FactuRix Clone - Front Controller
 */

// Error reporting for development
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Autoload (Composer)
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
}

// Autoload (Simple version for core classes)
spl_autoload_register(function ($class) {
    $file = str_replace('\\', '/', $class) . '.php';
    $baseDir = __DIR__ . '/../';
    if (file_exists($baseDir . $file)) {
        require_once $baseDir . $file;
    }
});

// Start session
session_start();

// Load environment variables
\app\Core\Env::load(__DIR__ . '/../.env');

// Simple Routing
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = str_replace(['/Facturacion_Electronica/public', '/Facturacion_Electronica'], '', $uri);

if ($uri == '' || $uri == '/') {
    header('Location: /Facturacion_Electronica/login');
    exit;
}

// Map routes to controllers
$routes = [
    '/login' => ['AuthController', 'login'],
    '/forgot-password' => ['AuthController', 'forgotPassword'],
    '/reset-password' => ['AuthController', 'resetPasswordView'],
    '/update-password' => ['AuthController', 'updatePassword'],
    '/empezar' => ['AuthController', 'register'],
    '/logout' => ['AuthController', 'logout'],
    '/dashboard' => ['DashboardController', 'index'],
    '/productos' => ['ProductController', 'index'],
    '/productos/nuevo' => ['ProductController', 'create'],
    '/productos/guardar' => ['ProductController', 'store'],
    '/productos/actualizar' => ['ProductController', 'update'],
    '/productos/complementarios/agregar' => ['ProductController', 'addComplement'],
    '/productos/complementarios/eliminar' => ['ProductController', 'removeComplement'],
    '/productos/buscar' => ['ProductController', 'buscar'],
    '/clientes' => ['CustomerController', 'index'],
    '/clientes/nuevo' => ['CustomerController', 'create'],
    '/clientes/guardar' => ['CustomerController', 'store'],
    '/clientes/update' => ['CustomerController', 'update'],
    '/clientes/guardar-ajax' => ['CustomerController', 'storeAjax'],
    '/clientes/buscar' => ['CustomerController', 'search'],
    '/clientes/buscar-local-ajax' => ['CustomerController', 'searchLocalAjax'],
    '/pedidos' => ['OrderController', 'index'],
    '/pos' => ['POSController', 'index'],
    '/pos/buscar' => ['POSController', 'search'],
    '/pos/guardar' => ['POSController', 'storeSale'],
    '/pos/quickStoreProduct' => ['POSController', 'quickStoreProduct'],
    '/ventas/historial' => ['VoucherController', 'index'],
    '/ventas/comprobantes' => ['VoucherController', 'index'],
    '/pos/getHistoryData' => ['VoucherController', 'getData'],
    '/pos/getSaleDetail' => ['VoucherController', 'getSaleDetail'],
    '/pos/cancelSale' => ['POSController', 'cancelSale'],
    '/pos/print/ticket' => ['POSController', 'printTicket'],
    '/pos/print/a4' => ['POSController', 'printA4'],
    '/vouchers/data' => ['VoucherController', 'getData'],
    '/categorias' => ['CatalogController', 'categories'],
    '/categorias/guardar' => ['CatalogController', 'categoryStore'],
    '/categorias/eliminar' => ['CatalogController', 'categoryDelete'],
    '/marcas' => ['CatalogController', 'brands'],
    '/marcas/guardar' => ['CatalogController', 'brandStore'],
    '/marcas/eliminar' => ['CatalogController', 'brandDelete'],
    '/inventario' => ['InventoryController', 'index'],
    '/inventario/movimientos' => ['InventoryController', 'movements'],
    '/inventario/movimientos/nuevo' => ['InventoryController', 'nuevo'],
    '/inventario/movimientos/data' => ['InventoryController', 'movementsData'],
    '/inventario/movimientos/guardar' => ['InventoryController', 'storeMovement'],
    '/inventario/traspasos' => ['InventoryController', 'transfers'],
    '/inventario/traspasos/data' => ['InventoryController', 'transfersData'],
    '/inventario/traspasos/nuevo' => ['InventoryController', 'transferCreate'],
    '/inventario/traspasos/guardar' => ['InventoryController', 'transferStore'],
    '/inventario/traspasos/detalle' => ['InventoryController', 'transferDetailData'],
    '/inventario/traspasos/completar' => ['InventoryController', 'transferComplete'],
    '/inventario/kardex' => ['InventoryController', 'kardex'],
    '/inventario/kardex/data' => ['InventoryController', 'kardexData'],
    '/inventario/kardex/dashboard' => ['InventoryController', 'kardexDashboardData'],
    '/inventario/buscar-producto' => ['InventoryController', 'searchProducts'],
    '/inventario/ordenes-compra' => ['InventoryController', 'purchaseOrders'],
    '/inventario/ordenes-compra/data' => ['InventoryController', 'purchaseOrdersData'],
    '/inventario/ordenes-compra/nueva' => ['InventoryController', 'purchaseOrderCreate'],
    '/inventario/ordenes-compra/guardar' => ['InventoryController', 'purchaseOrderStore'],
    '/inventario/ordenes-compra/actualizar' => ['InventoryController', 'purchaseOrderUpdate'],
    '/inventario/ajustes' => ['InventoryController', 'adjustments'],
    '/inventario/ajustes/data' => ['InventoryController', 'adjustmentsData'],
    '/inventario/ajustes/nuevo' => ['InventoryController', 'adjustmentCreate'],
    '/inventario/ajustes/guardar' => ['InventoryController', 'adjustmentStore'],
    '/inventario/proveedores' => ['SupplierController', 'index'],
    '/notificaciones' => ['NotificationController', 'index'],
    '/api/notifications/latest' => ['NotificationController', 'apiGetLatest'],
    '/api/notifications/mark-read' => ['NotificationController', 'apiMarkAsRead'],
    '/api/notifications/delete' => ['NotificationController', 'apiDelete'],
    '/inventario/proveedores/nuevo' => ['SupplierController', 'create'],
    '/inventario/proveedores/data' => ['SupplierController', 'data'],
    '/inventario/proveedores/guardar' => ['SupplierController', 'store'],
    '/inventario/proveedores/actualizar' => ['SupplierController', 'update'],
    '/inventario/proveedores/eliminar' => ['SupplierController', 'delete'],
    '/inventario/proveedores/status' => ['SupplierController', 'toggleStatus'],
    '/facturacion' => ['FinanceController', 'index'],
    '/facturacion/comprobantes' => ['VoucherController', 'index'],
    '/facturacion/pendientes' => ['FinanceController', 'pending'],
    '/facturacion/series' => ['FinanceController', 'series'],
    '/facturacion/series/guardar' => ['FinanceController', 'seriesStore'],
    '/facturacion/series/actualizar' => ['FinanceController', 'seriesUpdate'],
    '/facturacion/series/eliminar' => ['FinanceController', 'seriesDelete'],
    '/facturacion/series/status' => ['FinanceController', 'seriesUpdateStatus'],
    '/reportes' => ['ReportController', 'general'],
    '/reportes/general' => ['ReportController', 'general'],
    '/reportes/ventas' => ['ReportController', 'sales'],
    '/reportes/ventas/exportar' => ['ReportController', 'exportSales'],
    '/reportes/productos' => ['ReportController', 'products'],
    '/reportes/inventario' => ['ReportController', 'inventory'],
    '/reportes/clientes' => ['ReportController', 'customers'],
    '/reportes/flujo-caja' => ['ReportController', 'cashflow'],
    '/reportes/ia' => ['ReportController', 'ia'],
    '/api/consultas/ia' => ['ReportController', 'apiConsultasIa'],
    '/configuracion/empresa' => ['ConfigController', 'company'],
    '/configuracion/empresa/update' => ['ConfigController', 'companyUpdate'],
    '/configuracion/empresa/logo' => ['ConfigController', 'uploadLogo'],
    '/configuracion/empresa/search-ruc' => ['ConfigController', 'rucSearch'],
    '/configuracion/sucursales' => ['ConfigController', 'branches'],
    '/configuracion/sucursales/guardar' => ['ConfigController', 'branchStore'],
    '/configuracion/sucursales/update' => ['ConfigController', 'branchUpdate'],
    '/configuracion/sucursales/delete' => ['ConfigController', 'branchDelete'],
    '/configuracion/sucursales/status' => ['ConfigController', 'branchUpdateStatus'],
    '/configuracion/envio' => ['ConfigController', 'shipping'],
    '/configuracion/envio/guardar' => ['ConfigController', 'shippingStore'],
    '/configuracion/envio/update' => ['ConfigController', 'shippingUpdate'],
    '/configuracion/envio/delete' => ['ConfigController', 'shippingDelete'],
    '/configuracion/envio/status' => ['ConfigController', 'shippingUpdateStatus'],
    '/configuracion/horarios' => ['ConfigController', 'schedules'],
    '/configuracion/horarios/guardar' => ['ConfigController', 'scheduleStore'],
    '/configuracion/horarios/update' => ['ConfigController', 'scheduleUpdate'],
    '/configuracion/horarios/delete' => ['ConfigController', 'scheduleDelete'],
    '/configuracion/horarios/status' => ['ConfigController', 'scheduleUpdateStatus'],
    '/configuracion/dominio' => ['ConfigController', 'domain'],
    '/configuracion/dominio/solicitar' => ['ConfigController', 'domainRequest'],
    '/usuarios' => ['UserController', 'index'],
    '/usuarios/nuevo' => ['UserController', 'create'],
    '/usuarios/sucursales' => ['UserController', 'getBranchesApi'],
    '/usuarios/guardar' => ['UserController', 'store'],
    '/usuarios/update' => ['UserController', 'update'],
    '/auditoria' => ['AuditController', 'index'],
    '/caja' => ['CajaController', 'index'],
    '/caja/abrir' => ['CajaController', 'abrir'],
    '/caja/cerrar' => ['CajaController', 'cerrar'],
    '/caja/movimiento' => ['CajaController', 'movimiento'],
    '/caja/list' => ['CajaController', 'list'],
    '/caja/estado' => ['CajaController', 'estado'],
    '/caja/admin' => ['CajaController', 'admin'],
    '/caja/guardar' => ['CajaController', 'store'],
    '/caja/actualizar' => ['CajaController', 'update'],
    '/caja/desactivar' => ['CajaController', 'delete'],
];

$controllerName = null;
$methodName = null;
$params = [];

if (array_key_exists($uri, $routes)) {
    $controllerName = "app\\Controllers\\" . $routes[$uri][0];
    $methodName = $routes[$uri][1];
} elseif (preg_match('/^\/usuarios\/([a-zA-Z0-9-]+)$/', $uri, $matches)) {
    $controllerName = "app\\Controllers\\UserController";
    $methodName = "show";
    $params = [$matches[1]];
} elseif (preg_match('/^\/usuarios\/([a-zA-Z0-9-]+)\/editar$/', $uri, $matches)) {
    $controllerName = "app\\Controllers\\UserController";
    $methodName = "edit";
    $params = [$matches[1]];
} elseif (preg_match('/^\/clientes\/ver\/([0-9]+)$/', $uri, $matches)) {
    $controllerName = "app\\Controllers\\CustomerController";
    $methodName = "show";
    $params = [$matches[1]];
} elseif (preg_match('/^\/clientes\/editar\/([0-9]+)$/', $uri, $matches)) {
    $controllerName = "app\\Controllers\\CustomerController";
    $methodName = "edit";
    $params = [$matches[1]];
} elseif (preg_match('/^\/productos\/editar\/([0-9]+)$/', $uri, $matches)) {
    $controllerName = "app\\Controllers\\ProductController";
    $methodName = "edit";
    $params = [$matches[1]];
} elseif (preg_match('/^\/productos\/ver\/([0-9]+)$/', $uri, $matches)) {
    $controllerName = "app\\Controllers\\ProductController";
    $methodName = "show";
    $params = [$matches[1]];
} elseif (preg_match('/^\/productos\/clonar\/([0-9]+)$/', $uri, $matches)) {
    $controllerName = "app\\Controllers\\ProductController";
    $methodName = "cloneProduct";
    $params = [$matches[1]];
} elseif (preg_match('/^\/productos\/eliminar\/([0-9]+)$/', $uri, $matches)) {
    $controllerName = "app\\Controllers\\ProductController";
    $methodName = "delete";
    $params = [$matches[1]];
} elseif (preg_match('/^\/productos\/estado\/([0-9]+)$/', $uri, $matches)) {
    $controllerName = "app\\Controllers\\ProductController";
    $methodName = "toggleStatus";
    $params = [$matches[1]];
} elseif (preg_match('/^\/inventario\/ordenes-compra\/([0-9]+)$/', $uri, $matches)) {
    $controllerName = "app\\Controllers\\InventoryController";
    $methodName = "purchaseOrderView";
    $params = [$matches[1]];
} elseif (preg_match('/^\/inventario\/ordenes-compra\/([0-9]+)\/editar$/', $uri, $matches)) {
    $controllerName = "app\\Controllers\\InventoryController";
    $methodName = "purchaseOrderEdit";
    $params = [$matches[1]];
} elseif (preg_match('/^\/inventario\/traspasos\/([0-9]+)$/', $uri, $matches)) {
    $controllerName = "app\\Controllers\\InventoryController";
    $methodName = "transferView";
    $params = [$matches[1]];
} elseif (preg_match('/^\/inventario\/traspasos\/([0-9]+)\/completar$/', $uri, $matches)) {
    $controllerName = "app\\Controllers\\InventoryController";
    $methodName = "transferComplete";
    $params = [$matches[1]];
} elseif (preg_match('/^\/inventario\/ajustes\/([0-9]+)$/', $uri, $matches)) {
    $controllerName = "app\\Controllers\\InventoryController";
    $methodName = "adjustmentView";
    $params = [$matches[1]];
} elseif (preg_match('/^\/inventario\/proveedores\/editar\/([0-9]+)$/', $uri, $matches)) {
    $controllerName = "app\\Controllers\\SupplierController";
    $methodName = "edit";
    $params = [$matches[1]];
} elseif (preg_match('/^\/ventas\/ver\/([0-9]+)$/', $uri, $matches)) {
    $controllerName = "app\\Controllers\\VoucherController";
    $methodName = "show";
    $params = [$matches[1]];
} elseif (preg_match('/^\/facturacion\/comprobantes\/ver\/([0-9]+)$/', $uri, $matches)) {
    $controllerName = "app\\Controllers\\VoucherController";
    $methodName = "show";
    $params = [$matches[1]];
} elseif (preg_match('/^\/facturacion\/comprobantes\/generar-xml\/([0-9]+)$/', $uri, $matches)) {
    $controllerName = "app\\Controllers\\VoucherController";
    $methodName = "generateXml";
    $params = [$matches[1]];
} elseif (preg_match('/^\/facturacion\/comprobantes\/enviar-sunat\/([0-9]+)$/', $uri, $matches)) {
    $controllerName = "app\\Controllers\\VoucherController";
    $methodName = "sendToSunat";
    $params = [$matches[1]];
} elseif (preg_match('/^\/facturacion\/comprobantes\/descargar-xml\/([0-9]+)$/', $uri, $matches)) {
    $controllerName = "app\\Controllers\\VoucherController";
    $methodName = "downloadXml";
    $params = [$matches[1]];
} elseif (preg_match('/^\/facturacion\/comprobantes\/descargar-cdr\/([0-9]+)$/', $uri, $matches)) {
    $controllerName = "app\\Controllers\\VoucherController";
    $methodName = "downloadCdr";
    $params = [$matches[1]];
} elseif (preg_match('/^\/facturacion\/comprobantes\/enviar-correo\/([0-9]+)$/', $uri, $matches)) {
    $controllerName = "app\\Controllers\\VoucherController";
    $methodName = "sendEmail";
    $params = [$matches[1]];
} elseif (preg_match('/^\/inventario\/proveedores\/ver\/([0-9]+)$/', $uri, $matches)) {
    $controllerName = "app\\Controllers\\SupplierController";
    $methodName = "show";
    $params = [$matches[1]];
}

if ($controllerName && class_exists($controllerName)) {
    $controller = new $controllerName();
    call_user_func_array([$controller, $methodName], $params);
} else {
    http_response_code(404);
    echo "404 - Page not found: $uri";
}
