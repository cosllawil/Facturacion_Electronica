<?php
namespace app\Controllers;

use app\Core\Controller;

class VoucherController extends Controller {
    public function index() {
        $this->requireAuth();
        
        $saleModel = new \app\Models\Sale();
        $metrics = $saleModel->getHistoryMetrics();
        $sales = $saleModel->getHistory(['limit' => 10, 'offset' => 0]);

        $this->render('vouchers/index', [
            'title' => "Comprobantes Electrónicos",
            'metrics' => $metrics,
            'sales' => $sales,
            'styles' => ['vouchers'],
            'scripts' => ['premium-alerts', 'vouchers-dashboard']
        ]);
    }

    public function getData() {
        header('Content-Type: application/json');
        $search = $_GET['search'] ?? '';
        $type = $_GET['type'] ?? 'TODOS';
        $status = $_GET['status'] ?? 'TODOS';
        $date_from = $_GET['date_from'] ?? '';
        $date_to = $_GET['date_to'] ?? '';
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $per_page = 15;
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
            'vouchers' => $sales, 
            'metrics' => $metrics,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $per_page,
                'total_pages' => $total_pages,
                'total_records' => $total_records
            ]
        ]);
    }

    public function show($id) {
        $this->requireAuth();
        
        $saleModel = new \app\Models\Sale();
        $sale = $saleModel->getSaleDetail($id);
        
        if (!$sale) {
            $this->redirect('/facturacion/comprobantes?error=comprobante-no-encontrado');
        }

        $companyModel = new \app\Models\Company();
        $company = $companyModel->getConfig();

        $this->render('vouchers/show', [
            'title' => "Detalle Comprobante " . $sale['voucher_number'],
            'sale' => $sale,
            'company' => $company,
            'scripts' => ['premium-alerts']
        ]);
    }

    public function generateXml($id) {
        header('Content-Type: application/json');
        try {
            $saleModel = new \app\Models\Sale();
            $sale = $saleModel->getSaleDetail($id);

            if (!$sale) {
                echo json_encode(['success' => false, 'message' => 'Venta no encontrada']);
                return;
            }

            $sunatService = new \app\Services\SunatService();
            $result = $sunatService->generateSignedXml($sale);

            if ($result['success']) {
                // Actualizar DB con el Hash
                $saleModel->update($id, [
                    'hash_cpe' => $result['hash'],
                    'xml_path' => $result['file_name'],
                    'external_id' => bin2hex(random_bytes(16)) // Simular external_id si no lo da Greenter
                ]);

                echo json_encode([
                    'success' => true, 
                    'message' => 'XML generado y firmado correctamente',
                    'hash' => $result['hash'],
                    'file' => $result['file_name']
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al generar XML']);
            }
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function sendToSunat($id) {
        header('Content-Type: application/json');
        try {
            $sunatService = new \app\Services\SunatService();
            $result = $sunatService->sendToSunat($id);

            if ($result['success']) {
                echo json_encode([
                    'success' => true, 
                    'message' => 'Comprobante aceptado por SUNAT',
                    'code' => $result['code'],
                    'description' => $result['description']
                ]);
            } else {
                echo json_encode([
                    'success' => false, 
                    'message' => 'SUNAT rechazó el comprobante o hubo un error',
                    'code' => $result['code'],
                    'description' => $result['description']
                ]);
            }
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function downloadXml($id) {
        $this->requireAuth();
        $saleModel = new \app\Models\Sale();
        $sale = $saleModel->getSaleDetail($id);

        if (!$sale || empty($sale['xml_path'])) {
            $this->redirect('/facturacion/comprobantes?error=archivo-no-encontrado');
        }

        $filePath = __DIR__ . '/../../storage/cpe/xml/' . $sale['xml_path'];
        
        if (file_exists($filePath)) {
            header('Content-Description: File Transfer');
            header('Content-Type: application/xml');
            header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($filePath));
            readfile($filePath);
            exit;
        } else {
            $this->redirect('/facturacion/comprobantes?error=archivo-fisico-no-existe');
        }
    }

    public function downloadCdr($id) {
        $this->requireAuth();
        $saleModel = new \app\Models\Sale();
        $sale = $saleModel->getSaleDetail($id);

        if (!$sale || empty($sale['cdr_path'])) {
            $this->redirect('/facturacion/comprobantes?error=archivo-no-encontrado');
        }

        $filePath = __DIR__ . '/../../storage/cpe/cdr/' . $sale['cdr_path'];
        
        if (file_exists($filePath)) {
            header('Content-Description: File Transfer');
            header('Content-Type: application/zip');
            header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($filePath));
            readfile($filePath);
            exit;
        } else {
            $this->redirect('/facturacion/comprobantes?error=archivo-fisico-no-existe');
        }
    }

    public function sendEmail($id) {
        header('Content-Type: application/json');
        try {
            $this->requireAuth();
            
            $to = $_POST['email'] ?? '';
            if (empty($to) || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
                echo json_encode(['success' => false, 'message' => 'Correo electrónico no válido']);
                return;
            }

            $saleModel = new \app\Models\Sale();
            $sale = $saleModel->getSaleDetail($id);

            if (!$sale) {
                echo json_encode(['success' => false, 'message' => 'Venta no encontrada']);
                return;
            }

            $attachments = [];
            if (!empty($sale['xml_path'])) {
                $attachments[] = __DIR__ . '/../../storage/cpe/xml/' . $sale['xml_path'];
            }
            if (!empty($sale['cdr_path'])) {
                $attachments[] = __DIR__ . '/../../storage/cpe/cdr/' . $sale['cdr_path'];
            }

            $mailService = new \app\Services\MailService();
            $result = $mailService->sendVoucher($to, $sale, $attachments);

            if ($result['success']) {
                echo json_encode(['success' => true, 'message' => "Comprobante enviado exitosamente a $to"]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error SMTP: ' . $result['message']]);
            }
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }
    public function void($id) {
        header('Content-Type: application/json');
        try {
            $reason = $_POST['reason'] ?? 'Error en la emisión';
            $sunatService = new \app\Services\SunatService();
            $result = $sunatService->voidDocument($id, $reason);

            if ($result['success']) {
                $saleModel = new \app\Models\Sale();
                $saleModel->cancel($id);

                // Devolver Stock
                $sale = $saleModel->getSaleDetail($id);
                foreach ($sale['items'] as $item) {
                    $this->db->prepare("UPDATE product_stock SET stock = stock + :qty WHERE product_id = :id AND branch_id = :branch_id")
                             ->execute([':qty' => $item['qty'], ':id' => $item['product_id'], ':branch_id' => $sale['branch_id']]);
                }

                echo json_encode([
                    'success' => true, 
                    'message' => $result['message'],
                    'ticket' => $result['ticket'] ?? null
                ]);
            } else {
                echo json_encode([
                    'success' => false, 
                    'message' => $result['message'],
                    'code' => $result['code'] ?? null
                ]);
            }
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function createCreditNote($id) {
        header('Content-Type: application/json');
        try {
            $reasonCode = $_POST['reason_code'] ?? '01';
            $description = $_POST['description'] ?? 'Anulación de la operación';
            
            $saleModel = new \app\Models\Sale();
            $orig = $saleModel->getSaleDetail($id);

            if (!$orig) {
                echo json_encode(['success' => false, 'message' => 'Venta original no encontrada']);
                return;
            }

            // 1. Obtener Serie y Número para la Nota de Crédito
            $seriesModel = new \app\Models\Series();
            $seriesData = $this->db->prepare("SELECT series FROM voucher_series WHERE voucher_type = 'NOTA DE CREDITO' AND series LIKE :prefix AND status = 'Activo' LIMIT 1");
            $prefix = ($orig['voucher_type'] === 'FACTURA') ? 'F%' : 'B%';
            $seriesData->execute([':prefix' => $prefix]);
            $ncSeries = $seriesData->fetchColumn();

            if (!$ncSeries) {
                echo json_encode(['success' => false, 'message' => 'No se encontró una serie activa para NOTA DE CREDITO']);
                return;
            }

            $ncNumber = $saleModel->getNextNumber($ncSeries);

            // 2. Crear Registro de Venta tipo NOTA DE CREDITO
            $ncData = [
                'user_id' => $_SESSION['user_id'] ?? $orig['user_id'],
                'customer_id' => $orig['customer_id'],
                'branch_id' => $orig['branch_id'],
                'voucher_type' => 'NOTA DE CREDITO',
                'voucher_number' => $ncSeries . '-' . str_pad($ncNumber, 6, '0', STR_PAD_LEFT),
                'total' => $orig['total'],
                'payment_method_id' => $orig['payment_method_id'],
                'status' => 'Completado',
                'referenced_sale_id' => $id,
                'note_reason_code' => $reasonCode,
                'note_reason_description' => $description,
                'items' => array_map(function($i) {
                    return [
                        'id' => $i['product_id'],
                        'qty' => $i['qty'],
                        'price' => $i['price']
                    ];
                }, $orig['items'])
            ];

            $ncId = $saleModel->create($ncData);

            if ($ncId) {
                // Marcar original como Anulada localmente
                $saleModel->cancel($id);

                echo json_encode([
                    'success' => true, 
                    'message' => 'Nota de Crédito generada localmente',
                    'nc_id' => $ncId,
                    'nc_number' => $ncData['voucher_number']
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al crear el registro de la Nota de Crédito']);
            }
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }
}
