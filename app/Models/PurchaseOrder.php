<?php

namespace app\Models;

use app\Core\Database;
use PDO;
use Exception;

class PurchaseOrder
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll($page = 1, $perPage = 10, $search = '', $status = '', $supplierId = '', $branchId = '')
    {
        $offset = ($page - 1) * $perPage;
        $whereClause = "WHERE 1=1";
        $params = [];

        if (!empty($search)) {
            $whereClause .= " AND (p.invoice_number LIKE :search OR p.id LIKE :search)";
            $params[':search'] = "%$search%";
        }

        if (!empty($status) && $status !== 'Todos') {
            $whereClause .= " AND p.status = :status";
            $params[':status'] = $status;
        }

        if (!empty($supplierId)) {
            $whereClause .= " AND p.supplier_id = :supplier_id";
            $params[':supplier_id'] = $supplierId;
        }

        if (!empty($branchId)) {
            $whereClause .= " AND p.branch_id = :branch_id";
            $params[':branch_id'] = $branchId;
        }

        // Count total
        $countQuery = "SELECT COUNT(*) FROM purchases p $whereClause";
        $stmtCount = $this->db->prepare($countQuery);
        $stmtCount->execute($params);
        $total = $stmtCount->fetchColumn();

        // Get data
        $query = "SELECT p.*, s.name as supplier_name, s.ruc as supplier_ruc, b.name as branch_name, u.name as user_name,
                  (SELECT COUNT(*) FROM purchase_details WHERE purchase_id = p.id) as items_count
                  FROM purchases p
                  LEFT JOIN suppliers s ON p.supplier_id = s.id
                  LEFT JOIN branches b ON p.branch_id = b.id
                  LEFT JOIN users u ON p.user_id = u.id
                  $whereClause
                  ORDER BY p.created_at DESC
                  LIMIT $perPage OFFSET $offset";

        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Stats for summary cards
        $statsQuery = "SELECT 
            COUNT(*) as total_orders,
            SUM(CASE WHEN status = 'Pendiente' THEN 1 ELSE 0 END) as pending_orders,
            SUM(CASE WHEN status = 'Completado' THEN 1 ELSE 0 END) as completed_orders,
            SUM(total) as total_amount
            FROM purchases";
        $stmtStats = $this->db->query($statsQuery);
        $stats = $stmtStats->fetch(PDO::FETCH_ASSOC);

        return [
            'data' => $data,
            'total' => (int)$total,
            'per_page' => (int)$perPage,
            'current_page' => (int)$page,
            'last_page' => (int)ceil($total / $perPage),
            'stats' => [
                'total' => (int)($stats['total_orders'] ?? 0),
                'pending' => (int)($stats['pending_orders'] ?? 0),
                'completed' => (int)($stats['completed_orders'] ?? 0),
                'amount' => (float)($stats['total_amount'] ?? 0)
            ]
        ];
    }

    public function getDetails($id)
    {
        // Get header
        $query = "SELECT p.*, p.date as expected_date, s.name as supplier_name, s.ruc as supplier_ruc, b.name as branch_name, u.name as user_name
                  FROM purchases p
                  LEFT JOIN suppliers s ON p.supplier_id = s.id
                  LEFT JOIN branches b ON p.branch_id = b.id
                  LEFT JOIN users u ON p.user_id = u.id
                  WHERE p.id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':id' => $id]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$order) return null;

        // Get items
        $queryItems = "SELECT pd.*, pd.qty as quantity, p.name as name, p.sku
                       FROM purchase_details pd
                       LEFT JOIN products p ON pd.product_id = p.id
                       WHERE pd.purchase_id = :id";
        $stmtItems = $this->db->prepare($queryItems);
        $stmtItems->execute([':id' => $id]);
        $items = $stmtItems->fetchAll(PDO::FETCH_ASSOC);

        $order['items'] = $items;
        return $order;
    }

    public function getSuppliers()
    {
        $stmt = $this->db->query("SELECT id, name FROM suppliers WHERE status = 'Activo' ORDER BY name ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data, $items)
    {
        try {
            $this->db->beginTransaction();

            $query = "INSERT INTO purchases (supplier_id, user_id, branch_id, total, invoice_number, date, reference_doc, notes, status, created_at)
                      VALUES (:supplier_id, :user_id, :branch_id, :total, :invoice_number, :date, :reference_doc, :notes, 'Completado', NOW())";
            
            if (empty($data['invoice_number'])) {
                $stmtNum = $this->db->query("SELECT COUNT(*) FROM purchases");
                $count = $stmtNum->fetchColumn() + 1;
                $data['invoice_number'] = 'OC-' . str_pad($count, 6, '0', STR_PAD_LEFT);
            }

            $stmt = $this->db->prepare($query);
            $stmt->execute([
                ':supplier_id' => $data['supplier_id'],
                ':user_id' => $data['user_id'],
                ':branch_id' => $data['branch_id'],
                ':total' => $data['total'],
                ':invoice_number' => $data['invoice_number'],
                ':date' => $data['expected_date'] ?? date('Y-m-d'),
                ':reference_doc' => $data['reference_doc'] ?? '',
                ':notes' => $data['notes'] ?? ''
            ]);

            $purchaseId = $this->db->lastInsertId();

            $queryDetail = "INSERT INTO purchase_details (purchase_id, product_id, qty, price, subtotal)
                            VALUES (:purchase_id, :product_id, :qty, :price, :subtotal)";
            $stmtDetail = $this->db->prepare($queryDetail);

            foreach ($items as $item) {
                $stmtDetail->execute([
                    ':purchase_id' => $purchaseId,
                    ':product_id' => $item['product_id'],
                    ':qty' => $item['qty'],
                    ':price' => $item['price'],
                    ':subtotal' => $item['qty'] * $item['price']
                ]);
            }

            $this->db->commit();
            return $purchaseId;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function update($id, $data, $items)
    {
        try {
            $this->db->beginTransaction();

            $query = "UPDATE purchases SET 
                        supplier_id = :supplier_id, 
                        branch_id = :branch_id, 
                        total = :total, 
                        date = :date,
                        reference_doc = :reference_doc,
                        notes = :notes
                      WHERE id = :id";
            
            $stmt = $this->db->prepare($query);
            $stmt->execute([
                ':supplier_id' => $data['supplier_id'],
                ':branch_id' => $data['branch_id'],
                ':total' => $data['total'],
                ':date' => $data['expected_date'] ?? $data['date'],
                ':reference_doc' => $data['reference_doc'] ?? '',
                ':notes' => $data['notes'] ?? '',
                ':id' => $id
            ]);

            // Clear old items
            $this->db->prepare("DELETE FROM purchase_details WHERE purchase_id = :id")->execute([':id' => $id]);

            // Insert new items
            $queryDetail = "INSERT INTO purchase_details (purchase_id, product_id, qty, price, subtotal)
                            VALUES (:purchase_id, :product_id, :qty, :price, :subtotal)";
            $stmtDetail = $this->db->prepare($queryDetail);

            foreach ($items as $item) {
                $stmtDetail->execute([
                    ':purchase_id' => $id,
                    ':product_id' => $item['product_id'],
                    ':qty' => $item['qty'],
                    ':price' => $item['price'],
                    ':subtotal' => $item['qty'] * $item['price']
                ]);
            }

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }
}
