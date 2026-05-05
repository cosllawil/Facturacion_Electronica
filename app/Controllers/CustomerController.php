<?php

namespace app\Controllers;

use app\Core\Controller;

class CustomerController extends Controller
{
    public function index()
    {
        $this->requireAuth();

        $customerModel = new \app\Models\Customer();

        // Filters
        $search = $_GET['q'] ?? '';
        $status = $_GET['status'] ?? '';
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 10;
        $offset = ($page - 1) * $limit;

        // Get data
        $customers = $customerModel->getAllWithStats($search, $status, $offset, $limit);
        $totalCustomers = $customerModel->countAllWithFilters($search, $status);
        $stats = $customerModel->getStats();

        $totalPages = ceil($totalCustomers / $limit);

        if (isset($_GET['ajax']) && $_GET['ajax'] == 1) {
            ob_start();
            extract([
                'customers' => $customers,
                'pagination' => [
                    'current_page' => $page,
                    'total_pages' => $totalPages,
                    'total_records' => $totalCustomers,
                    'limit' => $limit
                ],
                'filters' => [
                    'search' => $search,
                    'status' => $status
                ]
            ]);
            require __DIR__ . '/../../views/customers/_table.php';
            $html = ob_get_clean();

            header('Content-Type: application/json');
            echo json_encode(['html' => $html, 'total' => $totalCustomers]);
            exit;
        }

        $this->render('customers/index', [
            'title' => "Clientes",
            'customers' => $customers,
            'stats' => $stats,
            'pagination' => [
                'current_page' => $page,
                'total_pages' => $totalPages,
                'total_records' => $totalCustomers,
                'limit' => $limit
            ],
            'filters' => [
                'search' => $search,
                'status' => $status
            ],
            'scripts' => ['customers']
        ]);
    }
    public function create()
    {
        $this->requireAuth();
        $this->render('customers/create', [
            'title' => "Nuevo Cliente",
            'styles' => ['customers'],
            'scripts' => ['customers-form']
        ]);
    }

    public function store()
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /Facturacion_Electronica/clientes');
            exit;
        }

        $customerModel = new \app\Models\Customer();

        $data = [
            'type' => $_POST['type'] ?? 'DNI',
            'document_number' => $_POST['document_number'] ?? '',
            'name' => $_POST['name'] ?? '',
            'email' => $_POST['email'] ?? null,
            'phone' => $_POST['phone'] ?? null,
            'address' => $_POST['address'] ?? null,
            'status' => 'Activo'
        ];

        // Basic validation
        if (empty($data['document_number']) || empty($data['name'])) {
            $_SESSION['error'] = "El número de documento y el nombre son obligatorios.";
            header('Location: /Facturacion_Electronica/clientes/nuevo');
            exit;
        }

        $id = $customerModel->create($data);

        if ($id) {
            // Log action
            \app\Services\LogService::log('CREAR', 'CLIENTE', $id, null, $data);

            $_SESSION['success'] = "Cliente registrado correctamente.";
            header('Location: /Facturacion_Electronica/clientes');
        } else {
            $_SESSION['error'] = "Error al registrar el cliente.";
            header('Location: /Facturacion_Electronica/clientes/nuevo');
        }
        exit;
    }
    public function show($id)
    {
        $this->requireAuth();
        $customerModel = new \app\Models\Customer();

        $customer = $customerModel->getById($id);
        if (!$customer) {
            header('Location: /Facturacion_Electronica/clientes');
            exit;
        }

        $stats = $customerModel->getDetailedStats($id);
        $history = $customerModel->getSalesHistory($id);

        $this->render('customers/show', [
            'title' => "Ver Cliente",
            'customer' => $customer,
            'stats' => $stats,
            'history' => $history
        ]);
    }

    public function edit($id)
    {
        $this->requireAuth();
        $customerModel = new \app\Models\Customer();

        $customer = $customerModel->getById($id);
        if (!$customer) {
            header('Location: /Facturacion_Electronica/clientes');
            exit;
        }

        $this->render('customers/edit', [
            'title' => "Editar Cliente",
            'customer' => $customer,
            'styles' => ['customers'],
            'scripts' => ['customers-form']
        ]);
    }

    public function update()
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /Facturacion_Electronica/clientes');
            exit;
        }

        $id = $_POST['id'] ?? null;
        if (!$id) {
            header('Location: /Facturacion_Electronica/clientes');
            exit;
        }

        $customerModel = new \app\Models\Customer();
        $oldData = $customerModel->getById($id);

        $data = [
            'type' => $_POST['type'] ?? 'DNI',
            'document_number' => $_POST['document_number'] ?? '',
            'name' => $_POST['name'] ?? '',
            'email' => $_POST['email'] ?? null,
            'phone' => $_POST['phone'] ?? null,
            'address' => $_POST['address'] ?? null,
            'status' => $_POST['status'] ?? 'Activo'
        ];

        // Basic validation
        if (empty($data['document_number']) || empty($data['name'])) {
            $_SESSION['error'] = "El número de documento y el nombre son obligatorios.";
            header("Location: /Facturacion_Electronica/clientes/editar/$id");
            exit;
        }

        if ($customerModel->update($id, $data)) {
            // Log action
            \app\Services\LogService::log('ACTUALIZAR', 'CLIENTE', $id, $oldData, $data);

            $_SESSION['success'] = "Cliente actualizado correctamente.";
            header('Location: /Facturacion_Electronica/clientes');
        } else {
            $_SESSION['error'] = "Error al actualizar el cliente.";
            header("Location: /Facturacion_Electronica/clientes/editar/$id");
        }
        exit;
    }

    public function storeAjax()
    {
        $this->requireAuth();
        $input = $this->getJsonInput();

        if (!$input) {
            $this->jsonResponse(false, 'Datos no válidos');
        }

        $customerModel = new \app\Models\Customer();

        $data = [
            'type' => $input['type'] ?? 'DNI',
            'document_number' => $input['document_number'] ?? '',
            'name' => $input['name'] ?? '',
            'email' => $input['email'] ?? null,
            'phone' => $input['phone'] ?? null,
            'address' => $input['address'] ?? null,
            'status' => 'Activo'
        ];

        // Basic validation
        if (empty($data['document_number']) || empty($data['name'])) {
            $this->jsonResponse(false, 'El número de documento y el nombre son obligatorios.');
        }

        // Check if customer already exists (Senior logic: Update if changed)
        $existing = $customerModel->getByDocument($data['document_number']);
        if ($existing) {
            $customerModel->update($existing['id'], $data);
            $updated = $customerModel->getById($existing['id']);
            $this->jsonResponse(true, 'Cliente seleccionado.', $updated);
        }

        try {
            $id = $customerModel->create($data);

            if ($id) {
                $data['id'] = $id;
                \app\Services\LogService::log('CREAR', 'CLIENTE', $id, null, $data);
                $this->jsonResponse(true, 'Cliente registrado correctamente.', $data);
            } else {
                $this->jsonResponse(false, 'Error al registrar el cliente.');
            }
        } catch (\PDOException $e) {
            if ($e->getCode() == 23000) { // Integrity constraint violation (race condition check)
                $existing = $customerModel->getByDocument($data['document_number']);
                if ($existing) {
                    $this->jsonResponse(true, 'Cliente ya registrado, seleccionado automáticamente.', $existing);
                }
                $this->jsonResponse(false, 'El número de documento ya se encuentra registrado.');
            }
            $this->jsonResponse(false, 'Error de base de datos: ' . $e->getMessage());
        } catch (\Exception $e) {
            $this->jsonResponse(false, 'Error: ' . $e->getMessage());
        }
    }

    public function search()
    {
        $this->requireAuth();
        $input = $this->getJsonInput();
        $type = $input['type'] ?? 'DNI';
        $number = $input['document_number'] ?? '';

        if (empty($number)) {
            $this->jsonResponse(false, 'Número de documento no proporcionado');
        }

        $result = \app\Services\ApiService::searchDocument($type, $number);
        $this->jsonResponse($result['success'], $result['message'] ?? null, $result['data'] ?? null);
    }
    public function searchLocalAjax()
    {
        $this->requireAuth();
        $search = $_GET['q'] ?? $_GET['query'] ?? '';
        
        $customerModel = new \app\Models\Customer();
        // Broader search for POS to avoid missing customers due to status
        $customers = $customerModel->getAllWithStats($search, '', 0, 10);
        
        $this->jsonResponse(true, 'Búsqueda completada', $customers);
    }
}
