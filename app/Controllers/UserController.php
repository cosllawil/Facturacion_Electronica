<?php
namespace app\Controllers;

use app\Core\Controller;

class UserController extends Controller {
    public function index() {
        $userModel = new \app\Models\User();
        $stats = $userModel->getUserStats();
        $users = $userModel->getAllUsersWithDetails();

        $this->render('users/index', [
            'title' => "Gestión de Usuarios",
            'stats' => $stats,
            'users' => $users,
            'scripts' => ['user-index']
        ]);
    }

    public function show($id) {
        $userModel = new \app\Models\User();
        $user = $userModel->findById($id);
        
        if (!$user) {
            http_response_code(404);
            echo "Usuario no encontrado";
            return;
        }

        $permissions = $userModel->getPermissions($id);

        $this->render('users/show', [
            'title' => "Detalles de Usuario",
            'user' => $user,
            'permissions' => $permissions
        ]);
    }

    public function edit($id) {
        $userModel = new \app\Models\User();
        $user = $userModel->findById($id);
        
        if (!$user) {
            http_response_code(404);
            echo "Usuario no encontrado";
            return;
        }

        $cajaModel = new \app\Models\Caja();
        // Obtener cajas de la sucursal del usuario
        $branchModel = new \app\Models\Branch();
        $branches = $branchModel->getAll(true);
        $branchId = 1; // Default
        foreach($branches as $b) {
            if ($b['name'] == $user['branch']) {
                $branchId = $b['id'];
                break;
            }
        }
        $cajas = $cajaModel->getCajasByBranch($branchId);

        $permissions = $userModel->getPermissions($id);

        $this->render('users/edit', [
            'title' => "Editar Usuario",
            'user' => $user,
            'permissions' => $permissions,
            'cajas' => $cajas,
            'scripts' => ['user-edit']
        ]);
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /Facturacion_Electronica/usuarios');
            exit;
        }

        $id = $_POST['id'];
        $userModel = new \app\Models\User();
        $oldUser = $userModel->findById($id);
        
        // Validar si la caja ya está asignada a otro usuario
        $newCajaId = !empty($_POST['caja_id']) ? (int)$_POST['caja_id'] : null;
        if ($newCajaId && $userModel->isCajaAssigned($newCajaId, $id)) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => 'La caja seleccionada ya está asignada a otro usuario.']);
            return;
        }

        // Si cambió de caja, cerrar sesión activa en la anterior
        if ($oldUser && $oldUser['caja_id'] != $newCajaId) {
            $cajaModel = new \app\Models\Caja();
            $cajaModel->cerrarSesionActiva($id, $oldUser['caja_id']);
        }

        $data = [
            'id' => $id,
            'name' => $_POST['nombre'],
            'last_name' => $_POST['apellido'],
            'email' => $_POST['email'],
            'phone' => $_POST['telefono'],
            'role' => $_POST['role'],
            'branch' => $_POST['sucursal'],
            'caja_id' => $newCajaId,
            'status' => $_POST['status'] ?? 'Activo'
        ];

        if (!empty($_POST['password'])) {
            $data['password'] = password_hash($_POST['password'], PASSWORD_BCRYPT);
        }

        $userModel->update($data);

        // Update permissions
        if (isset($_POST['permissions'])) {
            $formattedPermissions = [];
            foreach ($_POST['permissions'] as $moduleId => $perms) {
                $formattedPermissions[] = [
                    'id' => $moduleId,
                    'permissions' => [
                        'ver' => isset($perms['ver']),
                        'crear' => isset($perms['crear']),
                        'editar' => isset($perms['editar']),
                        'eliminar' => isset($perms['eliminar'])
                    ]
                ];
            }
            $userModel->deletePermissions($id);
            $userModel->savePermissions($id, $formattedPermissions);
        }

        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'message' => 'Usuario actualizado correctamente']);
    }

    public function getBranchesApi() {
        $branchModel = new \app\Models\Branch();
        $branches = $branchModel->getAll(true);
        
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'data' => $branches]);
    }

    public function create() {
        $cajaModel = new \app\Models\Caja();
        $cajas = $cajaModel->getAllCajasByBranch(1); // Default to branch 1 for new users

        $this->render('users/create', [
            'title' => "Nuevo Usuario",
            'cajas' => $cajas,
            'scripts' => ['user-create']
        ]);
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
            return;
        }

        // Basic validation
        if (empty($input['nombre']) || empty($input['email']) || empty($input['password'])) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Faltan campos obligatorios']);
            return;
        }

        $userModel = new \app\Models\User();
        
        // Validar si la caja ya está asignada a otro usuario
        $newCajaId = !empty($input['caja_id']) ? (int)$input['caja_id'] : null;
        if ($newCajaId && $userModel->isCajaAssigned($newCajaId)) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'La caja seleccionada ya está asignada a otro usuario.']);
            return;
        }

        // Check if email already exists
        if ($userModel->findByEmail($input['email'])) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'El email ya está registrado']);
            return;
        }

        $userId = $userModel->create($input);

        if ($userId) {
            if (!empty($input['modules'])) {
                $userModel->savePermissions($userId, $input['modules']);
            }
            
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Usuario creado correctamente']);
        } else {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Error al crear el usuario']);
        }
    }
}
