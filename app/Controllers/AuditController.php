<?php
namespace app\Controllers;

use app\Core\Controller;

class AuditController extends Controller {
    public function index() {
        $this->requireAuth();
        
        $auditModel = new \app\Models\Audit();
        
        $filters = [
            'entity' => $_GET['entity'] ?? 'Todas',
            'action' => $_GET['action'] ?? 'Todas',
            'search' => $_GET['search'] ?? ''
        ];

        // Pagination
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 15; // 15 records per page
        $offset = ($page - 1) * $limit;

        $logs = $auditModel->getAll($filters, $offset, $limit);
        $totalLogs = $auditModel->countAllWithFilters($filters);
        $totalPages = ceil($totalLogs / $limit);

        $entities = $auditModel->getUniqueEntities();
        $stats = $auditModel->getStats();

        $data = [
            'title' => "Registro de Auditoría",
            'logs' => $logs,
            'entities' => $entities,
            'stats' => $stats,
            'filters' => $filters,
            'pagination' => [
                'current_page' => $page,
                'total_pages' => $totalPages,
                'total_records' => $totalLogs,
                'limit' => $limit
            ]
        ];

        if (isset($_GET['ajax']) && $_GET['ajax'] == 1) {
            $this->renderPartial('audit/_table', $data);
            exit;
        }

        $this->render('audit/index', $data);
    }
}
