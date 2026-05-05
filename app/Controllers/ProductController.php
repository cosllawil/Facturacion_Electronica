<?php

namespace app\Controllers;

use app\Core\Controller;

class ProductController extends Controller
{
    public function index()
    {
        $this->requireAuth();

        $productModel = new \app\Models\Product();
        $categoryModel = new \app\Models\Category();

        $filters = [
            'search' => $_GET['q'] ?? '',
            'category' => $_GET['category'] ?? 'Todas'
        ];

        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $branchId = ($_SESSION['user_role'] ?? '') === 'Super Admin' ? null : ($_SESSION['user_branch'] ?? null);
        $products = $productModel->getAllPaginated($filters, $offset, $limit, $branchId);
        $totalProducts = $productModel->countAllWithFilters($filters, $branchId);
        $totalPages = ceil($totalProducts / $limit);

        $categories = $categoryModel->getHierarchical();
        $metrics = $productModel->getMetrics($branchId);
        $allProducts = $productModel->all($branchId);

        $data = [
            'title' => "Productos",
            'products' => $products,
            'allProducts' => $allProducts,
            'categories' => $categories,
            'filters' => $filters,
            'metrics' => $metrics,
            'pagination' => [
                'current_page' => $page,
                'total_pages' => $totalPages,
                'total_records' => $totalProducts,
                'limit' => $limit
            ]
        ];

        if (isset($_GET['ajax']) && $_GET['ajax'] == 1) {
            $this->renderPartial('products/_table', $data);
            exit;
        }

        $this->render('products/index', array_merge($data, ['scripts' => ['products']]));
    }

    public function create()
    {
        $this->requireAuth();
        $categoryModel = new \app\Models\Category();
        $brandModel = new \app\Models\Brand();
        $branchModel = new \app\Models\Branch();

        $categories = $categoryModel->getHierarchical();
        $brands = $brandModel->all();
        $branches = $branchModel->getAll(true);

        // Transform units and tax types for Alpine.js compatibility
        $units = [];
        foreach (\app\Models\Product::UNITS as $id => $name) {
            $units[] = ['id' => $id, 'name' => $name];
        }

        $taxTypes = [];
        foreach (\app\Models\Product::TAX_TYPES as $id => $name) {
            $taxTypes[] = ['id' => $id, 'name' => $name];
        }

        $this->render('products/create', [
            'title' => "Nuevo Producto",
            'categories' => $categories,
            'brands' => $brands,
            'units' => $units,
            'branches' => $branches,
            'taxTypes' => $taxTypes,
            'scripts' => ['products-form']
        ]);
    }

    public function edit($id)
    {
        $this->requireAuth();
        $productModel = new \app\Models\Product();
        $categoryModel = new \app\Models\Category();
        $brandModel = new \app\Models\Brand();
        $branchModel = new \app\Models\Branch();

        $product = $productModel->getById($id);
        if (!$product) {
            header('Location: /Facturacion_Electronica/productos');
            exit;
        }

        $categories = $categoryModel->getHierarchical();
        $brands = $brandModel->all();
        $branches = $branchModel->getAll(true);

        // Transform units and tax types for Alpine.js compatibility
        $units = [];
        foreach (\app\Models\Product::UNITS as $id => $name) {
            $units[] = ['id' => $id, 'name' => $name];
        }

        $taxTypes = [];
        foreach (\app\Models\Product::TAX_TYPES as $id => $name) {
            $taxTypes[] = ['id' => $id, 'name' => $name];
        }

        $this->render('products/edit', [
            'title' => "Editar Producto",
            'product' => $product,
            'categories' => $categories,
            'brands' => $brands,
            'units' => $units,
            'branches' => $branches,
            'taxTypes' => $taxTypes,
            'scripts' => ['products-form']
        ]);
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
            return;
        }

        $data = $_POST;
        if (isset($data['prices']) && is_string($data['prices'])) {
            $data['prices'] = json_decode($data['prices'], true);
        }

        $this->handleImageUploads($data);

        try {
            $productModel = new \app\Models\Product();
            $productId = $productModel->create($data);

            if ($productId) {
                echo json_encode(['success' => true, 'message' => 'Producto creado con éxito.', 'id' => $productId]);
            } else {
                echo json_encode(['success' => false, 'message' => 'No se pudo guardar el producto.']);
            }
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
            return;
        }

        $data = $_POST;
        foreach ($data as $key => $value) {
            if ($value === 'null' || $value === 'undefined' || $value === '') {
                $data[$key] = null;
            }
        }
        
        $id = $data['id'] ?? null;
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'ID de producto no proporcionado.']);
            return;
        }

        if (isset($data['prices']) && is_string($data['prices'])) {
            $data['prices'] = json_decode($data['prices'], true);
        }

        $this->handleImageUploads($data);

        try {
            $productModel = new \app\Models\Product();
            if ($productModel->update($id, $data)) {
                echo json_encode(['success' => true, 'message' => 'Producto actualizado con éxito.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'No se pudo actualizar el producto.']);
            }
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function delete($id)
    {
        $this->requireAuth();
        try {
            $productModel = new \app\Models\Product();
            if ($productModel->delete($id)) {
                echo json_encode(['success' => true, 'message' => 'Producto eliminado con éxito.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'No se pudo eliminar el producto.']);
            }
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function toggleStatus($id)
    {
        $this->requireAuth();
        try {
            $productModel = new \app\Models\Product();
            if ($productModel->updateStatus($id)) {
                echo json_encode(['success' => true, 'message' => 'Estado actualizado con éxito.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'No se pudo actualizar el estado.']);
            }
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function show($id)
    {
        $this->requireAuth();
        $productModel = new \app\Models\Product();
        $product = $productModel->getById($id);

        if (!$product) {
            header('Location: /Facturacion_Electronica/productos');
            exit;
        }

        if (isset($_GET['ajax']) && $_GET['ajax'] == 1) {
            $this->renderPartial('products/_view_modal', ['product' => $product]);
            exit;
        }

        $branchModel = new \app\Models\Branch();
        $branches = $branchModel->getAll(true);

        $complements = $productModel->getComplements($id);

        $this->render('products/view', [
            'title' => "Detalle de Producto: " . ($product['name'] ?? ''),
            'product' => $product,
            'branches' => $branches,
            'complements' => $complements,
            'scripts' => ['product-view'],
            'styles' => ['product-view']
        ]);
    }

    public function addComplement()
    {
        $this->requireAuth();
        $input = $this->getJsonInput();
        $productId = $input['product_id'] ?? null;
        $complementId = $input['complement_id'] ?? null;

        if (!$productId || !$complementId) {
            $this->jsonResponse(false, 'Datos incompletos');
        }

        $productModel = new \app\Models\Product();
        if ($productModel->addComplement($productId, $complementId)) {
            $this->jsonResponse(true, 'Producto vinculado correctamente');
        } else {
            $this->jsonResponse(false, 'No se pudo vincular el producto o ya está vinculado');
        }
    }

    public function removeComplement()
    {
        $this->requireAuth();
        $input = $this->getJsonInput();
        $productId = $input['product_id'] ?? null;
        $complementId = $input['complement_id'] ?? null;

        if (!$productId || !$complementId) {
            $this->jsonResponse(false, 'Datos incompletos');
        }

        $productModel = new \app\Models\Product();
        if ($productModel->removeComplement($productId, $complementId)) {
            $this->jsonResponse(true, 'Vinculación eliminada');
        } else {
            $this->jsonResponse(false, 'No se pudo eliminar la vinculación');
        }
    }

    public function cloneProduct($id)
    {
        $this->requireAuth();
        try {
            $productModel = new \app\Models\Product();
            $original = $productModel->getById($id);

            if (!$original) {
                echo json_encode(['success' => false, 'message' => 'Producto original no encontrado.']);
                return;
            }

            // Prepare clone data
            $cloneData = $original;
            unset($cloneData['id']);
            $cloneData['name'] .= ' (Copia)';
            $cloneData['sku'] = ($original['sku'] ?? 'SKU') . '-CLONE-' . time();
            $cloneData['barcode'] = null; // Barcodes must be unique

            $newId = $productModel->create($cloneData);

            if ($newId) {
                echo json_encode(['success' => true, 'message' => 'Producto clonado con éxito.', 'id' => $newId]);
            } else {
                echo json_encode(['success' => false, 'message' => 'No se pudo clonar el producto.']);
            }
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    private function handleImageUploads(&$data)
    {
        $filesMap = [
            'image' => 'principal',
            'image_secondary' => 'secondary'
        ];

        foreach ($filesMap as $formKey => $prefix) {
            if (isset($_FILES[$formKey]) && $_FILES[$formKey]['name'] !== '') {
                $path = \app\Core\FileService::upload($_FILES[$formKey], '/public/uploads/products/', $prefix);
                if ($path) {
                    $data[$formKey] = $path;
                }
            }
        }
    }

    public function buscar()
    {
        $this->requireAuth();
        $query = $_GET['q'] ?? '';
        $branchId = $_GET['branch_id'] ?? null;

        $productModel = new \app\Models\Product();
        $products = $productModel->searchWithStock($query, $branchId);

        $this->jsonResponse(true, 'Productos encontrados', $products);
    }
}
