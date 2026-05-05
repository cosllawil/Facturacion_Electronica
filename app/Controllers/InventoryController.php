<?php

namespace app\Controllers;

use app\Core\Controller;
use app\Models\Inventory;
use app\Models\Branch;
use app\Models\Product;

class InventoryController extends Controller
{
    /** @var Inventory */
    private $inventoryModel;
    /** @var Branch */
    private $branchModel;
    /** @var Product */
    private $productModel;

    public function __construct()
    {
        $this->inventoryModel = new Inventory();
        $this->branchModel = new Branch();
        $this->productModel = new Product();
    }

    // --- Dashboard ---
    public function index()
    {
        $branchId = ($_SESSION['user_role'] ?? '') === 'Super Admin' ? null : ($_SESSION['user_branch'] ?? null);
        $metrics = $this->inventoryModel->getDashboardMetrics($branchId);

        $branchMetrics = $this->inventoryModel->getAllBranchMetrics();

        $lowStockProducts = $this->inventoryModel->getLowStockProducts(5);
        $this->render('inventory/index', [
            'title' => "Resumen de Inventario",
            'metrics' => $metrics,
            'branchMetrics' => $branchMetrics,
            'lowStockProducts' => $lowStockProducts,
            'scripts' => ['inventory']
        ]);
    }

    // --- Movements ---
    public function movements()
    {
        $branches = $this->branchModel->getAll(true);

        $this->render('inventory/movements', [
            'title' => "Movimientos de Inventario",
            'branches' => $branches,
            'scripts' => ['inventory-movements']
        ]);
    }

    public function adjustments()
    {
        $adjustmentModel = new \app\Models\Adjustment();
        $branchModel = new \app\Models\Branch();
        
        $stats = $adjustmentModel->getStats();
        $branches = $branchModel->getAll(true);

        $this->render('inventory/adjustments', [
            'title' => 'Ajustes de Inventario',
            'stats' => $stats,
            'branches' => $branches,
            'scripts' => ['inventory-adjustments']
        ]);
    }

    public function nuevo()
    {
        $branches = $this->branchModel->getAll(true);

        // Fetch common movement reasons via Model
        $reasons = $this->inventoryModel->getMovementReasons();

        // Get current user's branch
        $userBranchId = $_SESSION['user']['branch_id'] ?? null;

        $this->render('inventory/nuevo_movimiento', [
            'title' => 'Nuevo Movimiento',
            'branches' => $branches,
            'reasons' => $reasons,
            'userBranchId' => $userBranchId,
            'scripts' => ['https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js', 'inventory-movements-new'],
            'styles' => ['inventory-movements-new']
        ]);
    }

    public function movementsData()
    {
        $input = $this->getJsonInput();
        $page = $input['page'] ?? 1;
        $perPage = $input['per_page'] ?? 10;
        $search = $input['search'] ?? '';
        $type = $input['type'] ?? '';
        $branchId = $input['branch_id'] ?? '';

        // Force branch if not Super Admin
        if (($_SESSION['user_role'] ?? '') !== 'Super Admin') {
            $branchId = $_SESSION['user_branch'] ?? $branchId;
        }

        $result = $this->inventoryModel->getMovements($page, $perPage, $search, $type, $branchId);
        $this->jsonResponse(true, 'Datos cargados', $result);
    }

    public function storeMovement()
    {
        $input = $this->getJsonInput();

        // Validation
        if (empty($input['product_id']) || empty($input['branch_id']) || empty($input['type']) || empty($input['qty'])) {
            $this->jsonResponse(false, 'Todos los campos obligatorios deben estar completos');
        }

        $data = [
            'product_id' => $input['product_id'],
            'branch_id' => $input['branch_id'],
            'user_id' => $_SESSION['user_id'] ?? 1, // Fallback for dev if needed
            'type' => $input['type'],
            'qty' => $input['qty'],
            'reason' => $input['reason'] ?? '',
            'reason_description' => $input['reason_description'] ?? null,
            'notes' => $input['notes'] ?? null,
            'unit_cost' => $input['unit_cost'] ?? null
        ];

        try {
            if ($this->inventoryModel->createMovement($data)) {
                $this->jsonResponse(true, 'Movimiento registrado correctamente');
            } else {
                $this->jsonResponse(false, 'Error al registrar el movimiento en el modelo');
            }
        } catch (\Exception $e) {
            $this->jsonResponse(false, 'Error técnico: ' . $e->getMessage());
        }
    }

    // --- Transfers ---
    public function transfers()
    {
        $this->render('inventory/transfers', [
            'title' => "Traspasos entre Almacenes",
            'scripts' => ['inventory-transfers']
        ]);
    }

    public function transfersData()
    {
        $input = $this->getJsonInput();
        $page = $input['page'] ?? 1;
        $perPage = $input['per_page'] ?? 10;
        $search = $input['search'] ?? '';
        $status = $input['status'] ?? '';

        $result = $this->inventoryModel->getTransfers($page, $perPage, $search, $status);
        $this->jsonResponse(true, 'Datos cargados', $result);
    }

    public function transferCreate()
    {
        $branches = $this->branchModel->getAll(true);
        $userBranchId = $_SESSION['user_branch'] ?? null;

        $this->render('inventory/transfer_form', [
            'title' => "Nuevo Traspaso",
            'branches' => $branches,
            'userBranchId' => $userBranchId,
            'userRole' => $_SESSION['user_role'] ?? 'Vendedor',
            'scripts' => ['inventory-transfers-form']
        ]);
    }

    public function transferStore()
    {
        $input = $this->getJsonInput();

        if (empty($input['from_branch_id']) || empty($input['to_branch_id']) || empty($input['items'])) {
            $this->jsonResponse(false, 'Debe seleccionar almacenes origen/destino y agregar productos');
        }

        if ($input['from_branch_id'] == $input['to_branch_id']) {
            $this->jsonResponse(false, 'El almacén de origen y destino no pueden ser el mismo');
        }

        $data = [
            'from_branch_id' => $input['from_branch_id'],
            'to_branch_id' => $input['to_branch_id'],
            'user_id' => $_SESSION['user_id'] ?? 1,
            'notes' => $input['notes'] ?? ''
        ];

        if ($this->inventoryModel->createTransfer($data, $input['items'])) {
            $this->jsonResponse(true, 'Traspaso registrado pendiente de envío');
        } else {
            $this->jsonResponse(false, 'Error al registrar el traspaso');
        }
    }

    public function transferDetailData()
    {
        $input = $this->getJsonInput();
        $id = $input['id'] ?? 0;

        if (empty($id)) {
            $this->jsonResponse(false, 'ID de traspaso no válido');
        }

        $transfer = $this->inventoryModel->getTransferDetails($id);

        if ($transfer) {
            $this->jsonResponse(true, 'Datos cargados', $transfer);
        } else {
            $this->jsonResponse(false, 'Traspaso no encontrado');
        }
    }

    public function transferView($id)
    {
        $transfer = $this->inventoryModel->getTransferDetails($id);

        if (!$transfer) {
            header('Location: /Facturacion_Electronica/inventario/traspasos');
            exit;
        }

        $this->render('inventory/transfer_view', [
            'title' => "Detalle de Traspaso: TR-" . str_pad($id, 5, '0', STR_PAD_LEFT),
            'transfer' => $transfer,
            'scripts' => ['inventory-transfer-view'],
            'styles' => ['inventory-transfer-view']
        ]);
    }

    public function transferComplete($id)
    {
        $result = $this->inventoryModel->completeTransfer($id);

        if ($result) {
            $this->jsonResponse(true, 'Traspaso completado y stock actualizado correctamente');
        } else {
            $this->jsonResponse(false, 'Error al completar el traspaso o ya se encuentra completado');
        }
    }

    public function kardex()
    {
        $branches = $this->branchModel->getAll(true);
        $this->render('inventory/kardex', [
            'title' => "Kardex por Producto",
            'branches' => $branches,
            'scripts' => ['inventory-kardex']
        ]);
    }

    public function kardexData()
    {
        $input = $this->getJsonInput();
        $productId = $input['product_id'] ?? 0;
        $startDate = $input['start_date'] ?? '';
        $endDate = $input['end_date'] ?? '';
        $branchId = $input['branch_id'] ?? '';

        if (empty($productId)) {
            $this->jsonResponse(false, 'Debe seleccionar un producto');
        }

        $result = $this->inventoryModel->getKardex($productId, $startDate, $endDate, $branchId);
        if ($result['product']) {
            $this->jsonResponse(true, 'Reporte generado', $result);
        } else {
            $this->jsonResponse(false, 'Producto no encontrado');
        }
    }

    public function kardexDashboardData()
    {
        $input = $this->getJsonInput();
        $startDate = $input['start_date'] ?? '';
        $endDate = $input['end_date'] ?? '';

        $products = $this->inventoryModel->getTopActivityProducts(10, $startDate, $endDate);
        $stats = $this->inventoryModel->getDashboardStats($startDate, $endDate);

        $this->jsonResponse(true, 'Dashboard cargado', [
            'products' => $products,
            'stats' => $stats
        ]);
    }

    // Helper for product search in dropdowns
    public function searchProducts()
    {
        try {
            $input = $this->getJsonInput();
            $search = $input['q'] ?? '';
            $branchId = $input['branch_id'] ?? null;

            $products = $this->productModel->searchWithStock($search, $branchId);

            $this->jsonResponse(true, 'Productos encontrados', $products);
        } catch (\Exception $e) {
            $this->jsonResponse(false, 'Error al buscar productos: ' . $e->getMessage());
        }
    }
    public function purchaseOrders()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: /Facturacion_Electronica/login');
            exit;
        }

        $purchaseOrderModel = new \app\Models\PurchaseOrder();
        $branchModel = new \app\Models\Branch();
        
        $suppliers = $purchaseOrderModel->getSuppliers();
        $branches = $branchModel->getAll(true);

        $this->render('inventory/purchase_orders', [
            'title' => "Órdenes de Compra",
            'scripts' => ['inventory-purchase-orders'],
            'suppliers' => $suppliers,
            'branches' => $branches
        ]);
    }

    public function purchaseOrdersData()
    {
        $input = $this->getJsonInput();
        $page = $input['page'] ?? 1;
        $perPage = $input['per_page'] ?? 10;
        $search = $input['search'] ?? '';
        $status = $input['status'] ?? '';
        $supplier = $input['supplier'] ?? '';
        $branch = $input['branch'] ?? '';

        $purchaseOrderModel = new \app\Models\PurchaseOrder();
        $result = $purchaseOrderModel->getAll($page, $perPage, $search, $status, $supplier, $branch);
        $this->jsonResponse(true, 'Datos cargados', $result);
    }

    public function purchaseOrderDetailData()
    {
        $input = $this->getJsonInput();
        $id = $input['id'] ?? 0;

        if (empty($id)) {
            $this->jsonResponse(false, 'ID de orden no válido');
        }

        $purchaseOrderModel = new \app\Models\PurchaseOrder();
        $order = $purchaseOrderModel->getDetails($id);

        if ($order) {
            $this->jsonResponse(true, 'Datos cargados', $order);
        } else {
            $this->jsonResponse(false, 'Orden no encontrada');
        }
    }

    public function purchaseOrderCreate()
    {
        $branchModel = new \app\Models\Branch();
        $branches = $branchModel->getAll(true);
        
        $purchaseOrderModel = new \app\Models\PurchaseOrder();
        $suppliers = $purchaseOrderModel->getSuppliers();

        $this->render('inventory/purchase_order_form', [
            'title' => "Nueva Orden de Compra",
            'branches' => $branches,
            'suppliers' => $suppliers,
            'scripts' => ['inventory-purchase-order-form']
        ]);
    }

    public function purchaseOrderView($id)
    {
        $purchaseOrderModel = new \app\Models\PurchaseOrder();
        $order = $purchaseOrderModel->getDetails($id);

        if (!$order) {
            header('Location: /Facturacion_Electronica/inventario/ordenes-compra');
            exit;
        }

        $this->render('inventory/purchase_order_view', [
            'title' => "Detalle de Orden: " . $order['invoice_number'],
            'order' => $order
        ]);
    }

    public function purchaseOrderEdit($id)
    {
        $purchaseOrderModel = new \app\Models\PurchaseOrder();
        $order = $purchaseOrderModel->getDetails($id);

        if (!$order) {
            header('Location: /Facturacion_Electronica/inventario/ordenes-compra');
            exit;
        }

        $branchModel = new \app\Models\Branch();
        $branches = $branchModel->getAll(true);
        $suppliers = $purchaseOrderModel->getSuppliers();

        $this->render('inventory/purchase_order_form', [
            'title' => "Editar Orden de Compra: " . $order['invoice_number'],
            'order' => $order,
            'branches' => $branches,
            'suppliers' => $suppliers,
            'scripts' => ['inventory-purchase-orders-form']
        ]);
    }

    public function purchaseOrderStore()
    {
        $input = $this->getJsonInput();

        if (empty($input['supplier_id']) || empty($input['branch_id']) || empty($input['items'])) {
            $this->jsonResponse(false, 'Debe seleccionar proveedor, sucursal y agregar productos');
        }

        $purchaseOrderModel = new \app\Models\PurchaseOrder();
        $data = [
            'supplier_id' => $input['supplier_id'],
            'branch_id' => $input['branch_id'],
            'user_id' => $_SESSION['user_id'] ?? 1,
            'total' => $input['total'],
            'subtotal' => $input['subtotal'],
            'igv' => $input['igv'],
            'expected_date' => $input['expected_date'],
            'reference_doc' => $input['reference_doc'] ?? '',
            'notes' => $input['notes'] ?? ''
        ];

        $id = $purchaseOrderModel->create($data, $input['items']);

        if ($id) {
            $this->jsonResponse(true, 'Orden de compra creada correctamente', ['id' => $id]);
        } else {
            $this->jsonResponse(false, 'Error al crear la orden de compra');
        }
    }

    public function purchaseOrderUpdate()
    {
        $input = $this->getJsonInput();
        $id = $input['id'] ?? 0;

        if (empty($id) || empty($input['supplier_id']) || empty($input['branch_id']) || empty($input['items'])) {
            $this->jsonResponse(false, 'Datos incompletos para actualizar');
        }

        $purchaseOrderModel = new \app\Models\PurchaseOrder();
        $data = [
            'supplier_id' => $input['supplier_id'],
            'branch_id' => $input['branch_id'],
            'total' => $input['total'],
            'subtotal' => $input['subtotal'],
            'igv' => $input['igv'],
            'expected_date' => $input['expected_date'] ?? $input['date'] ?? null,
            'reference_doc' => $input['reference_doc'] ?? '',
            'notes' => $input['notes'] ?? ''
        ];

        if ($purchaseOrderModel->update($id, $data, $input['items'])) {
            $this->jsonResponse(true, 'Orden de compra actualizada correctamente');
        } else {
            $this->jsonResponse(false, 'Error al actualizar la orden de compra');
        }
    }


    public function adjustmentsData()
    {
        $input = $this->getJsonInput();
        $adjustmentModel = new \app\Models\Adjustment();
        $data = $adjustmentModel->getAll($input);
        $this->jsonResponse(true, 'Data loaded', $data);
    }

    public function adjustmentCreate()
    {
        $branchModel = new \app\Models\Branch();
        $branches = $branchModel->getAll(true);
        
        $this->render('inventory/adjustment_form', [
            'branches' => $branches,
            'scripts' => ['inventory-adjustment-form']
        ]);
    }

    public function adjustmentStore()
    {
        $input = $this->getJsonInput();
        
        if (empty($input['type']) || empty($input['branch_id']) || empty($input['items'])) {
            $this->jsonResponse(false, 'Datos incompletos');
            return;
        }

        $adjustmentModel = new \app\Models\Adjustment();
        
        try {
            $input['user_id'] = $_SESSION['user_id'] ?? 1;
            $id = $adjustmentModel->create($input, $input['items']);
            $this->jsonResponse(true, 'Ajuste aplicado correctamente', ['id' => $id]);
        } catch (\Exception $e) {
            $this->jsonResponse(false, 'Error al aplicar ajuste: ' . $e->getMessage());
        }
    }

    public function adjustmentView($id)
    {
        $adjustmentModel = new \app\Models\Adjustment();
        $adjustment = $adjustmentModel->getDetails($id[0]);

        if (!$adjustment) {
            header('Location: /Facturacion_Electronica/inventario/ajustes');
            exit;
        }

        $this->render('inventory/adjustment_view', [
            'adjustment' => $adjustment
        ]);
    }
}
