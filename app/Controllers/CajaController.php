<?php

namespace app\Controllers;

use app\Core\Controller;
use app\Models\Caja;
use app\Models\Branch;

class CajaController extends Controller
{
    private $cajaModel;

    public function __construct()
    {
        $this->cajaModel = new Caja();
    }
    public function index()
    {
        $this->requireAuth();
        
        $userId = $_SESSION['user_id'];
        $branchId = $this->getUserBranchId($userId);
        
        // Nueva lógica de filtrado por usuario
        $userModel = new \app\Models\User();
        $userData = $userModel->findById($userId);
        $assignedCajaId = $userData['caja_id'] ?? null;
        
        $sesion = $this->cajaModel->getSesionAbierta($userId, $assignedCajaId);
        
        if (!empty($assignedCajaId) && $userData['role'] !== 'Super Admin') {
            // Solo puede ver SU caja asignada
            $cajaAsignada = $this->cajaModel->findById($assignedCajaId);
            $cajas = $cajaAsignada ? [$cajaAsignada] : [];
        } else {
            // Admin o sin caja específica: Ve todas las cajas de la sucursal
            $cajas = $this->cajaModel->getCajasByBranch($branchId);
        }

        $data = [
            'title' => 'Gestión de Caja',
            'sesion' => $sesion,
            'cajas' => $cajas,
            'caja_asignada_id' => $assignedCajaId,
            'scripts' => ['caja'],
            'styles' => ['caja']
        ];

        if ($sesion) {
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = 10;
            $offset = ($page - 1) * $limit;
            $totalItems = $this->cajaModel->countMovimientos($sesion['id']);
            $totalPages = ceil($totalItems / $limit);

            $data['resumen'] = $this->cajaModel->getResumenMetodosPago($sesion['id']);
            $data['movimientos'] = $this->cajaModel->getMovimientosRecientes($sesion['id'], $limit, $offset);
            $data['saldo_actual'] = $this->cajaModel->getSaldoActual($sesion['id']);
            $data['pagination'] = [
                'current_page' => $page,
                'total_pages' => $totalPages,
                'total_records' => $totalItems,
                'limit' => $limit
            ];
        }

        $this->render('finance/caja', $data);
    }

    public function abrir()
    {
        $this->requireAuth();
        $input = $this->getJsonInput();

        if (empty($input['caja_id']) || !isset($input['monto'])) {
            return $this->jsonResponse(false, 'Datos incompletos');
        }

        $userId = $_SESSION['user_id'];
        $userModel = new \app\Models\User();
        $userData = $userModel->findById($userId);
        $assignedCajaId = $userData['caja_id'] ?? null;

        // Verificar si ya tiene una abierta en su caja asignada
        if ($this->cajaModel->getSesionAbierta($userId, $assignedCajaId)) {
            return $this->jsonResponse(false, 'Ya tienes una sesión de caja abierta');
        }

        if ($this->cajaModel->abrirCaja($input['caja_id'], $userId, $input['monto'])) {
            return $this->jsonResponse(true, 'Caja abierta con éxito');
        }

        return $this->jsonResponse(false, 'Error al abrir caja');
    }

    public function cerrar()
    {
        $this->requireAuth();
        $input = $this->getJsonInput();

        if (!isset($input['monto_fisico'])) {
            return $this->jsonResponse(false, 'Monto físico requerido');
        }

        $userId = $_SESSION['user_id'];
        $sesion = $this->cajaModel->getSesionAbierta($userId);

        if (!$sesion) {
            return $this->jsonResponse(false, 'No hay una sesión abierta para cerrar');
        }

        if ($this->cajaModel->cerrarCaja($sesion['id'], $input['monto_fisico'], $input['notas'] ?? '')) {
            return $this->jsonResponse(true, 'Caja cerrada con éxito');
        }

        return $this->jsonResponse(false, 'Error al cerrar caja');
    }

    public function movimiento()
    {
        $this->requireAuth();
        $input = $this->getJsonInput();

        if (empty($input['tipo']) || empty($input['monto']) || empty($input['concepto'])) {
            return $this->jsonResponse(false, 'Datos incompletos');
        }

        $userId = $_SESSION['user_id'];
        $sesion = $this->cajaModel->getSesionAbierta($userId);

        if (!$sesion) {
            return $this->jsonResponse(false, 'Debes abrir caja primero');
        }

        $movimientoData = [
            'sesion_id' => $sesion['id'],
            'tipo' => $input['tipo'],
            'monto' => $input['monto'],
            'metodo_pago' => $input['metodo_pago'] ?? 'Efectivo',
            'concepto' => $input['concepto']
        ];

        if ($this->cajaModel->registrarMovimiento($movimientoData)) {
            return $this->jsonResponse(true, 'Movimiento registrado con éxito');
        }

        return $this->jsonResponse(false, 'Error al registrar movimiento');
    }

    public function admin()
    {
        $this->requireAuth();
        $userId = $_SESSION['user_id'];
        $branchId = $this->getUserBranchId($userId);
        
        $userModel = new \app\Models\User();
        $userData = $userModel->findById($userId);
        $branchName = $userData['branch'] ?? 'Principal';

        $cajas = $this->cajaModel->getAllCajasByBranch($branchId);

        $this->render('finance/caja_admin', [
            'title' => 'Gestión de Terminales',
            'cajas' => $cajas,
            'branch_name' => $branchName,
            'scripts' => ['caja_admin']
        ]);
    }

    public function store()
    {
        $this->requireAuth();
        $input = $this->getJsonInput();
        
        if (empty($input['nombre'])) {
            return $this->jsonResponse(false, 'El nombre es requerido');
        }

        $userId = $_SESSION['user_id'];
        $branchId = $this->getUserBranchId($userId);

        if ($this->cajaModel->createCaja($input['nombre'], $branchId)) {
            return $this->jsonResponse(true, 'Terminal creada con éxito');
        }

        return $this->jsonResponse(false, 'Error al crear terminal');
    }

    public function update()
    {
        $this->requireAuth();
        $input = $this->getJsonInput();

        if (empty($input['id']) || empty($input['nombre'])) {
            return $this->jsonResponse(false, 'Datos incompletos');
        }

        if ($this->cajaModel->updateCaja($input['id'], $input['nombre'], $input['estado'] ?? 'Activo')) {
            return $this->jsonResponse(true, 'Terminal actualizada con éxito');
        }

        return $this->jsonResponse(false, 'Error al actualizar terminal');
    }

    public function delete()
    {
        $this->requireAuth();
        $input = $this->getJsonInput();

        if (empty($input['id'])) {
            return $this->jsonResponse(false, 'ID requerido');
        }

        if ($this->cajaModel->deleteCaja($input['id'])) {
            return $this->jsonResponse(true, 'Terminal desactivada con éxito');
        }

        return $this->jsonResponse(false, 'Error al desactivar terminal');
    }

    /**
     * API para listar cajas por sucursal
     */
    public function list()
    {
        $this->requireAuth();
        $branchId = isset($_GET['branch_id']) ? (int)$_GET['branch_id'] : null;

        if (!$branchId) {
            return $this->jsonResponse(false, 'Sucursal no especificada');
        }

        $cajas = $this->cajaModel->getCajasByBranch($branchId);
        return $this->jsonResponse(true, 'Cajas obtenidas', $cajas);
    }

    public function estado()
    {
        $this->requireAuth();
        $userId = $_SESSION['user_id'];
        $sesion = $this->cajaModel->getSesionAbierta($userId);
        
        return $this->jsonResponse(true, 'Estado de caja obtenido', [
            'abierta' => (bool)$sesion,
            'sesion' => $sesion
        ]);
    }

    private function getUserBranchId($userId)
    {
        // Get user branch name from table
        $userModel = new \app\Models\User();
        $userData = $userModel->findById($userId);
        $branchName = $userData['branch'] ?? 'Principal';
        
        // Map to branch ID
        $branchModel = new Branch();
        $branches = $branchModel->getAll(true);
        
        if (empty($branches)) return null;

        foreach ($branches as $b) {
            if ($b['name'] == $branchName || $branchName == 'Principal') {
                return $b['id'];
            }
        }
        
        // Final Fallback: Return first branch ID if no match
        return $branches[0]['id'];
    }
}
