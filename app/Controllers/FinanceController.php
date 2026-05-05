<?php
namespace app\Controllers;

use app\Core\Controller;

class FinanceController extends Controller {
    public function index() {
        $saleModel = new \app\Models\Sale();
        $companyModel = new \app\Models\Company();

        $stats = $saleModel->getFinanceStats();
        $company = $companyModel->getConfig();

        $this->render('finance/index', [
            'title' => "Resumen de Facturación",
            'stats' => $stats,
            'company' => $company
        ]);
    }

    public function receipts() {
        $this->render('finance/receipts', [
            'title' => "Comprobantes Electrónicos"
        ]);
    }

    public function pending() {
        $this->render('finance/pending', [
            'title' => "Documentos Pendientes"
        ]);
    }

    public function series() {
        $seriesModel = new \app\Models\Series();
        $branchModel = new \app\Models\Branch();
        
        $series = $seriesModel->getAll();
        $branches = $branchModel->getAll(true);

        $this->render('finance/series', [
            'title' => "Series y Correlativos",
            'series' => $series,
            'branches' => $branches,
            'scripts' => ['finance-series']
        ]);
    }

    public function seriesStore() {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data || empty($data['branch_id']) || empty($data['voucher_type']) || empty($data['series'])) {
            echo json_encode(['success' => false, 'message' => 'Faltan datos requeridos']);
            return;
        }

        $seriesModel = new \app\Models\Series();
        $result = $seriesModel->create($data);

        echo json_encode([
            'success' => $result,
            'message' => $result ? 'Serie creada exitosamente' : 'Error al crear la serie'
        ]);
    }

    public function seriesUpdate() {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data || empty($data['id'])) {
            echo json_encode(['success' => false, 'message' => 'ID no proporcionado']);
            return;
        }

        $seriesModel = new \app\Models\Series();
        $result = $seriesModel->update($data['id'], $data);

        echo json_encode([
            'success' => $result,
            'message' => $result ? 'Serie actualizada exitosamente' : 'Error al actualizar la serie'
        ]);
    }

    public function seriesDelete() {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data || empty($data['id'])) {
            echo json_encode(['success' => false, 'message' => 'ID no proporcionado']);
            return;
        }

        $seriesModel = new \app\Models\Series();
        $result = $seriesModel->delete($data['id']);

        echo json_encode([
            'success' => $result,
            'message' => $result ? 'Serie eliminada exitosamente' : 'Error al eliminar la serie'
        ]);
    }

    public function seriesUpdateStatus() {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data || empty($data['id'])) {
            echo json_encode(['success' => false, 'message' => 'ID no proporcionado']);
            return;
        }

        $seriesModel = new \app\Models\Series();
        $status = $data['status'] ? 'Activo' : 'Inactivo';
        $result = $seriesModel->updateStatus($data['id'], $status);

        echo json_encode([
            'success' => $result,
            'message' => $result ? 'Estado actualizado' : 'Error al actualizar estado'
        ]);
    }
}
