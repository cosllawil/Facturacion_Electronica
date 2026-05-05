<?php
namespace app\Controllers;

use app\Core\Controller;

class POSController extends Controller {
    public function index() {
        $this->requireAuth();
        
        $userModel = new \app\Models\User();
        $currentUser = $userModel->findById($_SESSION['user_id']);
        $assignedCajaId = $currentUser['caja_id'] ?? null;

        $cajaModel = new \app\Models\Caja();
        $sesion = $cajaModel->getSesionAbierta($_SESSION['user_id'], $assignedCajaId);
        
        if (!$sesion) {
            $this->redirect('/caja?error=debes-abrir-caja-asignada');
        }

        $categoryModel = new \app\Models\Category();
        $productModel = new \app\Models\Product();
        $branchModel = new \app\Models\Branch();
        
        $companyModel = new \app\Models\Company();
        $company = $companyModel->getConfig();
        
        $allBranches = $branchModel->getAll();
        $userBranchId = $currentUser['branch'] ?? 4;
        $branchName = 'Principal';
        foreach ($allBranches as $b) {
            if ($b['id'] == $userBranchId) {
                $branchName = $b['name'];
                break;
            }
        }
        
        $brandModel = new \app\Models\Brand();
        
        $this->render('pos/index', [
            'title' => "Nueva Venta",
            'categories' => $categoryModel->all(),
            'brands' => $brandModel->all(),
            'products' => $productModel->search('', $userBranchId), // Filtered by branch
            'currentUser' => $currentUser,
            'branchName' => $branchName,
            'company' => $company,
            'styles' => ['pos'],
            'scripts' => ['https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js', 'pos']
        ]);
    }

    public function history() {
        $saleModel = new \app\Models\Sale();
        $metrics = $saleModel->getHistoryMetrics();
        $sales = $saleModel->getHistory();

        $this->render('pos/history', [
            'title' => "Historial de Ventas",
            'metrics' => $metrics,
            'sales' => $sales,
            'scripts' => ['premium-alerts', 'pos-history']
        ]);
    }

    public function getHistoryData() {
        header('Content-Type: application/json');
        $search = $_GET['search'] ?? '';
        $type = $_GET['type'] ?? 'TODOS';
        $status = $_GET['status'] ?? 'TODOS';
        $date_from = $_GET['date_from'] ?? '';
        $date_to = $_GET['date_to'] ?? '';
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $per_page = 10;
        $offset = ($page - 1) * $per_page;

        $filters = [
            'search' => $search,
            'type' => $type,
            'status' => $status,
            'date_from' => $date_from,
            'date_to' => $date_to,
            'limit' => $per_page,
            'offset' => $offset
        ];

        $saleModel = new \app\Models\Sale();
        $sales = $saleModel->getHistory($filters);
        $metrics = $saleModel->getHistoryMetrics($filters);

        $total_records = $metrics['count'] ?? 0;
        $total_pages = ceil($total_records / $per_page);

        echo json_encode([
            'success' => true, 
            'sales' => $sales, 
            'metrics' => $metrics,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $per_page,
                'total_pages' => $total_pages,
                'total_records' => $total_records
            ]
        ]);
    }

    public function getSaleDetail() {
        header('Content-Type: application/json');
        $id = $_GET['id'] ?? null;
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'ID no proporcionado']);
            return;
        }

        $saleModel = new \app\Models\Sale();
        $detail = $saleModel->getSaleDetail($id);

        if ($detail) {
            echo json_encode(['success' => true, 'data' => $detail]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Venta no encontrada']);
        }
    }

    public function showSaleDetail($id) {
        $this->requireAuth();
        
        $saleModel = new \app\Models\Sale();
        $sale = $saleModel->getSaleDetail($id);
        
        if (!$sale) {
            $this->redirect('/ventas/historial?error=venta-no-encontrada');
        }

        $companyModel = new \app\Models\Company();
        $company = $companyModel->getConfig();

        $this->render('pos/show', [
            'title' => "Detalle de Venta " . $sale['voucher_number'],
            'sale' => $sale,
            'company' => $company,
            'scripts' => ['premium-alerts']
        ]);
    }

    public function cancelSale() {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $id = $input['id'] ?? null;

        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'ID no proporcionado']);
            return;
        }

        $saleModel = new \app\Models\Sale();
        if ($saleModel->cancel($id)) {
            echo json_encode(['success' => true, 'message' => 'Venta anulada correctamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al anular la venta']);
        }
    }
    
    public function printTicket() {
        $id = $_GET['id'] ?? null;
        $size = $_GET['size'] ?? 80;
        if (!$id) die("ID no proporcionado");

        $saleModel = new \app\Models\Sale();
        $sale = $saleModel->getSaleDetail($id);
        if (!$sale) die("Venta no encontrada");

        $companyModel = new \app\Models\Company();
        $company = $companyModel->getConfig();

        $this->renderPartial('pos/ticket', [
            'sale' => $sale,
            'company' => $company,
            'size' => $size
        ]);
    }

    public function printA4() {
        $id = $_GET['id'] ?? null;
        if (!$id) die("ID no proporcionado");

        $saleModel = new \app\Models\Sale();
        $sale = $saleModel->getSaleDetail($id);
        if (!$sale) die("Venta no encontrada");

        $companyModel = new \app\Models\Company();
        $company = $companyModel->getConfig();

        $this->renderPartial('pos/a4_invoice', [
            'sale' => $sale,
            'company' => $company
        ]);
    }

    public function search() {
        header('Content-Type: application/json');
        $term = $_GET['term'] ?? '';
        $productModel = new \app\Models\Product();
        $products = $productModel->search($term, $_SESSION['user_branch'] ?? 4);
        echo json_encode($products);
    }

    public function storeSale() {
        header('Content-Type: application/json');
        $input = json_decode(file_get_contents('php://input'), true);

        if (!$input || empty($input['items'])) {
            echo json_encode(['success' => false, 'message' => 'Carrito vacío']);
            return;
        }

        $userModel = new \app\Models\User();
        $currentUser = $userModel->findById($_SESSION['user_id']);
        $assignedCajaId = $currentUser['caja_id'] ?? null;

        $cajaModel = new \app\Models\Caja();
        $sesion = $cajaModel->getSesionAbierta($_SESSION['user_id'], $assignedCajaId);
        if (!$sesion) {
            echo json_encode(['success' => false, 'message' => 'Debes tener abierta la caja asignada para vender']);
            return;
        }

        $voucherType = $input['voucher_type'] ?? 'BOLETA';
        $series = 'B001'; // Default for Boletas

        if ($voucherType === 'FACTURA') {
            $series = 'F001';
        } elseif ($voucherType === 'NOTA') {
            $series = 'V001';
        }

        $saleModel = new \app\Models\Sale();
        $nextNumber = $saleModel->getNextNumber($series);
        
        $saleData = [
            'user_id' => $_SESSION['user_id'] ?? 1,
            'customer_id' => $input['customer_id'] ?? null,
            'voucher_type' => $voucherType,
            'series' => $series,
            'number' => $nextNumber,
            'branch_id' => $_SESSION['user_branch'] ?? 4,
            'total' => $input['total'] ?? 0,
            'payment_method_id' => $input['payment_method_id'] ?? 1,
            'items' => $input['items'],
            'status' => ($input['payment_method_id'] == 4) ? 'Pendiente' : 'Completado'
        ];

        $saleId = $saleModel->create($saleData);

        if ($saleId) {
            echo json_encode([
                'success' => true, 
                'message' => 'Venta procesada con éxito',
                'sale_id' => $saleId,
                'voucher_number' => $series . "-" . str_pad($nextNumber, 6, '0', STR_PAD_LEFT)
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al guardar la venta']);
        }
    }

    public function quickStoreProduct() {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || empty($input['name'])) {
            echo json_encode(['success' => false, 'message' => 'Nombre es requerido']);
            return;
        }

        try {
            $productModel = new \app\Models\Product();
            
            // Prepare product data
            $productData = [
                'name' => strtoupper($input['name']),
                'barcode' => $input['barcode'] ?? null,
                'sku' => $input['barcode'] ?? null,
                'category_id' => $input['category_id'] ?? null,
                'brand_id' => $input['brand_id'] ?? null,
                'unit' => 'NIU',
                'tax_type_id' => '10',
                'is_visible' => 1,
                'status' => 'Activo'
            ];

            // Branch price and stock
            $userBranchId = $_SESSION['user_branch'] ?? 4;
            $productData['prices'] = [
                $userBranchId => [
                    'price_regular' => $input['price'] ?? 0,
                    'stock' => 100, // Default for quick adds
                    'cost' => 0
                ]
            ];

            $productId = $productModel->create($productData);

            if ($productId) {
                // Return the created product enough data for adding to cart
                $newProduct = [
                    'id' => $productId,
                    'name' => $productData['name'],
                    'sale_price' => (float)($input['price'] ?? 0),
                    'price_regular' => (float)($input['price'] ?? 0),
                    'sku' => $productData['sku'] ?? ('PROD-' . $productId),
                    'barcode' => $productData['barcode'] ?? '',
                    'stock' => 100
                ];
                echo json_encode(['success' => true, 'message' => 'Producto creado con éxito', 'product' => $newProduct]);
            } else {
                echo json_encode(['success' => false, 'message' => 'No se pudo crear el producto']);
            }
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }
}
