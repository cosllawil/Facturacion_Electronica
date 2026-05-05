<?php

namespace app\Controllers;

use app\Core\Controller;

class ConfigController extends Controller
{
    public function company()
    {
        $companyModel = new \app\Models\Company();
        $config = $companyModel->getConfig();

        $this->render('config/company', [
            'title' => "Configuración de Empresa",
            'config' => $config,
            'scripts' => ['config-company']
        ]);
    }

    public function companyUpdate()
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            return;
        }

        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data) {
            echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
            return;
        }

        $companyModel = new \app\Models\Company();
        $result = $companyModel->updateConfig($data);

        echo json_encode([
            'success' => $result,
            'message' => $result ? 'Configuración guardada correctamente' : 'Error al guardar la configuración'
        ]);
    }

    public function uploadLogo()
    {
        header('Content-Type: application/json');

        if (!isset($_FILES['logo'])) {
            echo json_encode(['success' => false, 'message' => 'No se subió ningún archivo']);
            return;
        }

        $file = $_FILES['logo'];
        $uploadDir = 'uploads/logo/';
        $fullPath = __DIR__ . '/../../public/' . $uploadDir;

        if (!file_exists($fullPath)) {
            mkdir($fullPath, 0777, true);
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $fileName = 'logo_' . time() . '.' . $extension;
        $targetFile = $fullPath . $fileName;

        if (move_uploaded_file($file['tmp_name'], $targetFile)) {
            $logoUrl = '/Facturacion_Electronica/public/' . $uploadDir . $fileName;
            echo json_encode(['success' => true, 'url' => $logoUrl]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al mover el archivo subido']);
        }
    }

    public function rucSearch()
    {
        header('Content-Type: application/json');

        $json = file_get_contents('php://input');
        $data = json_decode($json, true);
        $ruc = $data['ruc'] ?? '';

        if (strlen($ruc) !== 11) {
            echo json_encode(['success' => false, 'message' => 'RUC debe tener 11 dígitos']);
            return;
        }

        $token = \app\Core\Env::get('APISPERU_TOKEN');
        if (!$token) {
            echo json_encode(['success' => false, 'message' => 'Token de API no configurado']);
            return;
        }

        $url = "https://dniruc.apisperu.com/api/v1/ruc/{$ruc}?token={$token}";

        try {
            $response = @file_get_contents($url);
            if ($response === false) {
                echo json_encode(['success' => false, 'message' => 'Error al conectar con el servicio de SUNAT']);
                return;
            }

            $result = json_decode($response, true);
            if (isset($result['ruc'])) {
                echo json_encode([
                    'success' => true,
                    'data' => [
                        'razonSocial' => $result['razonSocial'],
                        'nombreComercial' => $result['razonSocial'],
                        'direccion' => $result['direccion'] ?? '',
                        'estado' => $result['estado'] ?? 'ACTIVO',
                        'condicion' => $result['condicion'] ?? 'HABIDO'
                    ]
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'RUC no encontrado']);
            }
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error de conexión: ' . $e->getMessage()]);
        }
    }

    public function branches()
    {
        $branchModel = new \app\Models\Branch();
        $branches = $branchModel->getAll();

        $this->render('config/branches', [
            'title' => "Sucursales y Almacenes",
            'branches' => $branches,
            'scripts' => ['config-branches']
        ]);
    }

    public function shipping()
    {
        $zoneModel = new \app\Models\ShippingZone();
        $branchModel = new \app\Models\Branch();

        $zones = $zoneModel->getAll();
        $branches = $branchModel->getAll(true); // Only active branches for assignment

        $this->render('config/shipping', [
            'title' => "Zonas de Envío",
            'zones' => $zones,
            'branches' => $branches,
            'scripts' => ['config-shipping']
        ]);
    }

    public function shippingStore()
    {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data || empty($data['name']) || !isset($data['branch_id'])) {
            echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
            return;
        }

        $zoneModel = new \app\Models\ShippingZone();
        $result = $zoneModel->create($data);

        echo json_encode([
            'success' => $result,
            'message' => $result ? 'Zona de envío creada' : 'Error al crear la zona'
        ]);
    }

    public function shippingUpdate()
    {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data || empty($data['id']) || empty($data['name'])) {
            echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
            return;
        }

        $zoneModel = new \app\Models\ShippingZone();
        $result = $zoneModel->update($data['id'], $data);

        echo json_encode([
            'success' => $result,
            'message' => $result ? 'Zona de envío actualizada' : 'Error al actualizar la zona'
        ]);
    }

    public function shippingDelete()
    {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data || empty($data['id'])) {
            echo json_encode(['success' => false, 'message' => 'ID no proporcionado']);
            return;
        }

        $zoneModel = new \app\Models\ShippingZone();
        $result = $zoneModel->delete($data['id']);

        echo json_encode([
            'success' => $result,
            'message' => $result ? 'Zona de envío eliminada' : 'Error al eliminar la zona'
        ]);
    }

    public function shippingUpdateStatus()
    {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data || empty($data['id'])) {
            echo json_encode(['success' => false, 'message' => 'ID no proporcionado']);
            return;
        }

        $zoneModel = new \app\Models\ShippingZone();
        $status = $data['status'] ? 'Activo' : 'Inactivo';
        $result = $zoneModel->updateStatus($data['id'], $status);

        echo json_encode([
            'success' => $result,
            'message' => $result ? 'Estado actualizado' : 'Error al actualizar estado'
        ]);
    }

    public function schedules()
    {
        $branchModel = new \app\Models\Branch();
        $scheduleModel = new \app\Models\Schedule();

        $branches = $branchModel->getAll();
        $rawSchedules = $scheduleModel->getAllWithBranches();

        // Group schedules by branch name for Alpine.js
        $schedules = [];
        foreach ($branches as $branch) {
            $schedules[$branch['name']] = [];
        }

        foreach ($rawSchedules as $schedule) {
            $branchName = $schedule['branch_name'];
            if (!isset($schedules[$branchName])) {
                $schedules[$branchName] = [];
            }
            $schedules[$branchName][] = [
                'id' => $schedule['id'],
                'branch_id' => $schedule['branch_id'],
                'range' => substr($schedule['start_time'], 0, 5) . ' - ' . substr($schedule['end_time'], 0, 5),
                'start_time' => substr($schedule['start_time'], 0, 5),
                'end_time' => substr($schedule['end_time'], 0, 5),
                'active' => (bool)$schedule['is_active']
            ];
        }

        $this->render('config/schedules', [
            'title' => "Horarios de Atención",
            'branches' => $branches,
            'schedulesJson' => json_encode($schedules),
            'scripts' => ['config-schedules']
        ]);
    }

    public function scheduleStore()
    {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data || empty($data['branch_id']) || empty($data['start_time']) || empty($data['end_time'])) {
            echo json_encode(['success' => false, 'message' => 'Faltan datos requeridos (Sucursal, Hora Inicio, Hora Fin)']);
            return;
        }

        $scheduleModel = new \app\Models\Schedule();
        $result = $scheduleModel->create($data);

        echo json_encode([
            'success' => $result,
            'message' => $result ? 'Horario creado exitosamente' : 'Error al crear el horario'
        ]);
    }

    public function scheduleUpdate()
    {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data || empty($data['id']) || empty($data['start_time']) || empty($data['end_time'])) {
            echo json_encode(['success' => false, 'message' => 'Faltan datos requeridos (ID, Hora Inicio, Hora Fin)']);
            return;
        }

        $scheduleModel = new \app\Models\Schedule();
        $result = $scheduleModel->update($data['id'], $data);

        echo json_encode([
            'success' => $result,
            'message' => $result ? 'Horario actualizado exitosamente' : 'Error al actualizar el horario'
        ]);
    }

    public function scheduleDelete()
    {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data || empty($data['id'])) {
            echo json_encode(['success' => false, 'message' => 'ID de horario no proporcionado']);
            return;
        }

        $scheduleModel = new \app\Models\Schedule();
        $result = $scheduleModel->delete($data['id']);

        echo json_encode([
            'success' => $result,
            'message' => $result ? 'Horario eliminado exitosamente' : 'Error al eliminar el horario'
        ]);
    }

    public function scheduleUpdateStatus()
    {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data || empty($data['id'])) {
            echo json_encode(['success' => false, 'message' => 'ID de horario no proporcionado']);
            return;
        }

        $scheduleModel = new \app\Models\Schedule();
        $newStatus = $data['status'] ? 1 : 0;
        $result = $scheduleModel->updateStatus($data['id'], $newStatus);

        echo json_encode([
            'success' => $result,
            'message' => $result ? 'Estado del horario actualizado' : 'Error al actualizar el estado'
        ]);
    }

    public function domain()
    {
        $this->render('config/domain', [
            'title' => "Configuración de Dominio",
            'scripts' => ['config-domain']
        ]);
    }

    public function domainRequest()
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            return;
        }

        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data || empty($data['domain'])) {
            echo json_encode(['success' => false, 'message' => 'Dominio no proporcionado']);
            return;
        }

        // En un escenario real, esto enviaría un correo al soporte o guardaría la solicitud en DB
        // Por ahora simulamos recepción exitosa
        echo json_encode([
            'success' => true,
            'message' => 'Tu solicitud de cambio a ' . htmlspecialchars($data['domain']) . ' ha sido recibida correctamente. Nuestro equipo técnico se pondrá en contacto contigo pronto.'
        ]);
    }

    public function branchStore()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }

        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data || empty($data['name'])) {
            echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
            return;
        }

        $branchModel = new \app\Models\Branch();
        $result = $branchModel->create($data);

        echo json_encode([
            'success' => $result,
            'message' => $result ? 'Sucursal creada correctamente' : 'Error al crear la sucursal'
        ]);
    }

    public function branchUpdate()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data || empty($data['id']) || empty($data['name'])) {
            echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
            return;
        }

        $branchModel = new \app\Models\Branch();
        $result = $branchModel->update($data['id'], $data);

        echo json_encode([
            'success' => $result,
            'message' => $result ? 'Sucursal actualizada correctamente' : 'Error al actualizar la sucursal'
        ]);
    }

    public function branchDelete()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data || empty($data['id'])) {
            echo json_encode(['success' => false, 'message' => 'ID de sucursal no proporcionado']);
            return;
        }

        $branchModel = new \app\Models\Branch();
        $result = $branchModel->delete($data['id']);

        echo json_encode([
            'success' => $result,
            'message' => $result ? 'Sucursal eliminada correctamente' : 'Error al eliminar la sucursal'
        ]);
    }

    public function branchUpdateStatus()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data || empty($data['id'])) {
            echo json_encode(['success' => false, 'message' => 'ID de sucursal no proporcionado']);
            return;
        }

        $branchModel = new \app\Models\Branch();
        $newStatus = $data['status'] ? 'Activo' : 'Inactivo';
        $result = $branchModel->updateStatus($data['id'], $newStatus);

        echo json_encode([
            'success' => $result,
            'message' => $result ? 'Estado actualizado' : 'Error al actualizar estado'
        ]);
    }
}
