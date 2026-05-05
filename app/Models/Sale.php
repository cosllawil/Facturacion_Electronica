<?php

namespace app\Models;

use app\Core\Model;
use PDO;

class Sale extends Model {
    public function create($data) {
        try {
            $this->db->beginTransaction();

            $sql = "INSERT INTO sales (user_id, customer_id, branch_id, voucher_type, voucher_number, total, payment_method_id, status, referenced_sale_id, note_reason_code, note_reason_description) 
                    VALUES (:user_id, :customer_id, :branch_id, :voucher_type, :voucher_number, :total, :payment_method_id, :status, :referenced_sale_id, :note_reason_code, :note_reason_description)";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':user_id' => $data['user_id'] ?? null,
                ':customer_id' => $data['customer_id'] ?? null,
                ':branch_id' => $data['branch_id'] ?? 1,
                ':voucher_type' => $data['voucher_type'] ?? 'BOLETA',
                ':voucher_number' => $data['voucher_number'] ?? ($data['series'] . '-' . str_pad($data['number'], 6, '0', STR_PAD_LEFT)),
                ':total' => $data['total'] ?? 0,
                ':payment_method_id' => $data['payment_method_id'] ?? 1,
                ':status' => $data['status'] ?? 'Completado',
                ':referenced_sale_id' => $data['referenced_sale_id'] ?? null,
                ':note_reason_code' => $data['note_reason_code'] ?? null,
                ':note_reason_description' => $data['note_reason_description'] ?? null
            ]);

            $saleId = $this->db->lastInsertId();

            // Insert details
            $sqlDetail = "INSERT INTO sale_details (sale_id, product_id, qty, price, subtotal) 
                          VALUES (:sale_id, :product_id, :qty, :price, :subtotal)";
            $stmtDetail = $this->db->prepare($sqlDetail);

            foreach ($data['items'] as $item) {
                $stmtDetail->execute([
                    ':sale_id' => $saleId,
                    ':product_id' => $item['id'],
                    ':qty' => $item['qty'],
                    ':price' => $item['price'],
                    ':subtotal' => $item['price'] * $item['qty']
                ]);

                // Update stock
                $this->db->prepare("UPDATE product_stock SET stock = stock - :qty WHERE product_id = :id AND branch_id = :branch_id")
                         ->execute([':qty' => $item['qty'], ':id' => $item['id'], ':branch_id' => $data['branch_id'] ?? 1]);
            }

            // Register Cashier Movement if session is open
            $cajaModel = new \app\Models\Caja();
            $sesion = $cajaModel->getSesionAbierta($data['user_id'] ?? 1);
            if ($sesion) {
                $cajaModel->registrarMovimiento([
                    'sesion_id' => $sesion['id'],
                    'tipo' => 'Ingreso',
                    'monto' => $data['total'],
                    'metodo_pago' => $data['metodo_pago'] ?? 'Efectivo',
                    'concepto' => 'Venta ' . ($data['voucher_number'] ?? 'POS'),
                    'referencia_venta_id' => $saleId
                ]);
            }

            $this->db->commit();
            
            \app\Services\LogService::log('CREAR', 'Venta', $saleId, null, [
                'voucher_number' => $data['voucher_number'] ?? 'N/A',
                'total' => $data['total'] ?? 0,
                'items_count' => count($data['items'] ?? [])
            ]);

            // --- NOTIFICATION TRIGGERS ---
            
            // 1. Pending Payment
            if (($data['status'] ?? 'Completado') === 'Pendiente') {
                \app\Models\Notification::log('PENDING_PAYMENT', 'Pago pendiente: ' . ($data['voucher_number'] ?? 'VTA'), 
                    'Venta ' . ($data['voucher_number'] ?? '') . ' por S/' . number_format($data['total'], 2) . ' requiere verificación de pago.', 
                    null, ['sale_id' => $saleId]);
            }

            // 2. Low Stock Check
            $productModel = new \app\Models\Product();
            foreach ($data['items'] as $item) {
                $p = $productModel->getById($item['id']);
                $currentStock = 0;
                foreach($p['prices'] as $st) if($st['branch_id'] == ($data['branch_id'] ?? 1)) $currentStock = $st['stock'];

                if ($currentStock <= ($p['min_stock'] ?? 0)) {
                    \app\Models\Notification::log('LOW_STOCK', 'Stock bajo: ' . $p['name'], 
                        'El producto ' . ($p['sku'] ?? $p['name']) . ' tiene ' . $currentStock . ' unidades. Stock mínimo: ' . ($p['min_stock'] ?? 0), 
                        null, ['product_id' => $p['id'], 'sku' => $p['sku']]);
                }
            }
            
            return $saleId;

        } catch (\Exception $e) {
            $this->db->rollBack();
            error_log("Error in Sale::create: " . $e->getMessage());
            return false;
        }
    }

    public function getNextNumber($series) {
        $stmt = $this->db->prepare("SELECT voucher_number FROM sales WHERE voucher_number LIKE :prefix ORDER BY id DESC LIMIT 1");
        $stmt->execute([':prefix' => $series . '-%']);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $parts = explode('-', $row['voucher_number']);
            return (int)end($parts) + 1;
        }
        return 1;
    }

    public function getFinanceStats() {
        $stats = [];

        // Today's Sales (Excluding Cancelled)
        $stmt = $this->db->prepare("SELECT COUNT(*) as count, IFNULL(SUM(total), 0) as total 
                                   FROM sales WHERE DATE(created_at) = CURDATE() AND status != 'Anulado'");
        $stmt->execute();
        $stats['today'] = $stmt->fetch(PDO::FETCH_ASSOC);

        // This Month's Sales (Excluding Cancelled)
        $stmt = $this->db->prepare("SELECT COUNT(*) as count, IFNULL(SUM(total), 0) as total 
                                   FROM sales WHERE MONTH(created_at) = MONTH(CURDATE()) 
                                   AND YEAR(created_at) = YEAR(CURDATE()) AND status != 'Anulado'");
        $stmt->execute();
        $stats['month'] = $stmt->fetch(PDO::FETCH_ASSOC);

        // Pending Sales (Any date)
        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM sales WHERE status = 'Pendiente'");
        $stmt->execute();
        $stats['pending'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;

        // Sales with Errors (Rechazado/Error status)
        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM sales WHERE status IN ('Error', 'Rechazado')");
        $stmt->execute();
        $stats['errors'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;

        // Boletas of the Month (Serie B)
        $stmt = $this->db->prepare("SELECT COUNT(*) as count, IFNULL(SUM(total), 0) as total 
                                   FROM sales WHERE voucher_type = 'BOLETA' 
                                   AND MONTH(created_at) = MONTH(CURDATE()) 
                                   AND YEAR(created_at) = YEAR(CURDATE()) AND status != 'Anulado'");
        $stmt->execute();
        $stats['boletas_month'] = $stmt->fetch(PDO::FETCH_ASSOC);

        // Facturas of the Month (Serie F)
        $stmt = $this->db->prepare("SELECT COUNT(*) as count, IFNULL(SUM(total), 0) as total 
                                   FROM sales WHERE voucher_type = 'FACTURA' 
                                   AND MONTH(created_at) = MONTH(CURDATE()) 
                                   AND YEAR(created_at) = YEAR(CURDATE()) AND status != 'Anulado'");
        $stmt->execute();
        $stats['facturas_month'] = $stmt->fetch(PDO::FETCH_ASSOC);

        return $stats;
    }

    public function getHistory($filters = []) {
        $sql = "SELECT s.*, c.name as customer_name, c.document_number, c.type as customer_type, 
                       b.name as branch_name, u.name as seller_name, pm.name as payment_method_name,
                       (SELECT COUNT(*) FROM sale_details WHERE sale_id = s.id) as items_count
                FROM sales s
                LEFT JOIN customers c ON s.customer_id = c.id
                LEFT JOIN branches b ON s.branch_id = b.id
                LEFT JOIN users u ON s.user_id = u.id
                LEFT JOIN payment_methods pm ON s.payment_method_id = pm.id
                WHERE 1=1";
        
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= " AND (s.voucher_number LIKE :search OR c.name LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['type']) && $filters['type'] !== 'TODOS') {
            $sql .= " AND s.voucher_type = :type";
            $params[':type'] = $filters['type'];
        }

        if (!empty($filters['status']) && $filters['status'] !== 'TODOS') {
            $sql .= " AND s.status = :status";
            $params[':status'] = $filters['status'];
        }

        if (!empty($filters['date_from'])) {
            $sql .= " AND DATE(s.created_at) >= :from";
            $params[':from'] = $filters['date_from'];
        }

        if (!empty($filters['date_to'])) {
            $sql .= " AND DATE(s.created_at) <= :to";
            $params[':to'] = $filters['date_to'];
        }

        $limit = isset($filters['limit']) ? (int)$filters['limit'] : 10;
        $offset = isset($filters['offset']) ? (int)$filters['offset'] : 0;

        $sql .= " ORDER BY s.created_at DESC LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getHistoryMetrics($filters = []) {
        $sql = "SELECT 
                    COUNT(*) as count, 
                    IFNULL(SUM(s.total), 0) as total, 
                    IFNULL(AVG(s.total), 0) as avg,
                    SUM(CASE WHEN s.status = 'Completado' AND s.xml_path IS NULL THEN 1 ELSE 0 END) as pending_xml,
                    SUM(CASE WHEN s.status = 'Completado' AND s.xml_path IS NOT NULL AND s.cdr_path IS NULL THEN 1 ELSE 0 END) as pending_sunat,
                    SUM(CASE WHEN s.status = 'Completado' AND s.sunat_response_code != '0' AND s.sunat_response_code IS NOT NULL THEN 1 ELSE 0 END) as rejected
                FROM sales s
                LEFT JOIN customers c ON s.customer_id = c.id
                WHERE s.status != 'Anulado'";
        
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= " AND (s.voucher_number LIKE :search OR c.name LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['date_from'])) {
            $sql .= " AND DATE(s.created_at) >= :from";
            $params[':from'] = $filters['date_from'];
        }

        if (!empty($filters['date_to'])) {
            $sql .= " AND DATE(s.created_at) <= :to";
            $params[':to'] = $filters['date_to'];
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getSaleDetail($id) {
        // Cabecera
        $stmt = $this->db->prepare("SELECT s.*, c.name as customer_name, c.document_number, b.name as branch_name, u.name as seller_name, pm.name as payment_method_name
                                   FROM sales s
                                   LEFT JOIN customers c ON s.customer_id = c.id
                                   LEFT JOIN branches b ON s.branch_id = b.id
                                   LEFT JOIN users u ON s.user_id = u.id
                                   LEFT JOIN payment_methods pm ON s.payment_method_id = pm.id
                                   WHERE s.id = :id");
        $stmt->execute([':id' => $id]);
        $sale = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$sale) return null;

        // Detalles
        $stmtDetail = $this->db->prepare("SELECT sd.*, p.name as product_name, p.sku 
                                         FROM sale_details sd
                                         JOIN products p ON sd.product_id = p.id
                                         WHERE sd.sale_id = :id");
        $stmtDetail->execute([':id' => $id]);
        $sale['items'] = $stmtDetail->fetchAll(PDO::FETCH_ASSOC);

        return $sale;
    }

    public function update($id, $data) {
        $fields = [];
        $params = [':id' => $id];

        foreach ($data as $key => $value) {
            $fields[] = "$key = :$key";
            $params[":$key"] = $value;
        }

        if (empty($fields)) return false;

        $sql = "UPDATE sales SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function cancel($id) {
        $stmt = $this->db->prepare("UPDATE sales SET status = 'Anulado' WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
