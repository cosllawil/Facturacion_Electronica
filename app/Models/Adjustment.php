<?php

namespace app\Models;

use app\Core\Database;
use PDO;

class Adjustment
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll($filters = [])
    {
        $page = isset($filters['page']) ? (int)$filters['page'] : 1;
        $perPage = isset($filters['per_page']) ? (int)$filters['per_page'] : 10;
        $offset = ($page - 1) * $perPage;

        $whereClause = " WHERE 1=1";
        $params = [];

        if (!empty($filters['search'])) {
            $whereClause .= " AND (a.number LIKE :search OR a.reason LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['type']) && $filters['type'] !== 'Todos') {
            $whereClause .= " AND a.type = :type";
            $params[':type'] = $filters['type'];
        }

        if (!empty($filters['branch_id'])) {
            $whereClause .= " AND a.branch_id = :branch_id";
            $params[':branch_id'] = $filters['branch_id'];
        }

        // Get total count
        $countSql = "SELECT COUNT(*) as total FROM inventory_adjustments a " . $whereClause;
        $countStmt = $this->db->prepare($countSql);
        $countStmt->execute($params);
        $total = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];

        // Get data
        $sql = "SELECT a.*, b.name as branch_name, b.address as branch_address, u.name as user_name,
                (SELECT COUNT(*) FROM inventory_adjustment_details WHERE adjustment_id = a.id) as items_count 
                FROM inventory_adjustments a
                JOIN branches b ON a.branch_id = b.id
                JOIN users u ON a.user_id = u.id" . 
                $whereClause . 
                " ORDER BY a.created_at DESC 
                LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            'data' => $data,
            'total' => (int)$total,
            'current_page' => $page,
            'per_page' => $perPage,
            'last_page' => ceil($total / $perPage),
            'from' => $total > 0 ? $offset + 1 : 0,
            'to' => min($offset + $perPage, $total)
        ];
    }

    public function getDetails($id)
    {
        $stmt = $this->db->prepare("SELECT a.*, b.name as branch_name, b.address as branch_address, u.name as user_name 
                                    FROM inventory_adjustments a
                                    JOIN branches b ON a.branch_id = b.id
                                    JOIN users u ON a.user_id = u.id
                                    WHERE a.id = ?");
        $stmt->execute([$id]);
        $adjustment = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($adjustment) {
            $stmt = $this->db->prepare("SELECT d.*, p.name as product_name, p.sku, p.unit 
                                        FROM inventory_adjustment_details d
                                        JOIN products p ON d.product_id = p.id
                                        WHERE d.adjustment_id = ?");
            $stmt->execute([$id]);
            $adjustment['items'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        return $adjustment;
    }

    public function create($data, $items)
    {
        try {
            $this->db->beginTransaction();

            // Generate adjustment number
            $stmt = $this->db->query("SELECT MAX(id) as last_id FROM inventory_adjustments");
            $last_id = $stmt->fetch(PDO::FETCH_ASSOC)['last_id'] ?? 0;
            $number = 'AJ-' . str_pad($last_id + 1, 6, '0', STR_PAD_LEFT);

            $stmt = $this->db->prepare("INSERT INTO inventory_adjustments (number, type, branch_id, user_id, reason, notes) 
                                        VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $number,
                $data['type'],
                $data['branch_id'],
                $data['user_id'],
                $data['reason'],
                $data['notes']
            ]);

            $adjustment_id = $this->db->lastInsertId();

            foreach ($items as $item) {
                // Save detail
                $stmt = $this->db->prepare("INSERT INTO inventory_adjustment_details 
                                            (adjustment_id, product_id, stock_system, stock_physical, difference) 
                                            VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([
                    $adjustment_id,
                    $item['product_id'],
                    $item['stock_system'],
                    $item['stock_physical'],
                    $item['difference']
                ]);

                // Update product_stock
                $stmt = $this->db->prepare("UPDATE product_stock SET stock = ? WHERE product_id = ? AND branch_id = ?");
                $stmt->execute([$item['stock_physical'], $item['product_id'], $data['branch_id']]);

                // Create movement
                $mv_type = $item['difference'] > 0 ? 'IN' : 'OUT';
                $mv_qty = abs($item['difference']);
                
                $stmt = $this->db->prepare("INSERT INTO inventory_movements (product_id, branch_id, user_id, type, qty, stock_before, stock_after, reason, reason_description, reference_id, reference_type) 
                                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $item['product_id'],
                    $data['branch_id'],
                    $data['user_id'],
                    $mv_type,
                    $mv_qty,
                    $item['stock_system'],
                    $item['stock_physical'],
                    $data['type'],
                    "Ajuste de inventario " . $number,
                    $adjustment_id,
                    'ADJUSTMENT'
                ]);
            }

            $this->db->commit();
            return $adjustment_id;
        } catch (\Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function getStats()
    {
        $stats = [
            'total' => 0,
            'positive' => 0,
            'negative' => 0,
            'count' => 0
        ];

        // Total adjustments this month
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM inventory_adjustments WHERE MONTH(created_at) = MONTH(CURRENT_DATE())");
        $stats['total'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;

        // Count by types for the current month
        $stmt = $this->db->query("SELECT 
                                    SUM(CASE WHEN type = 'Corrección' THEN 1 ELSE 0 END) as positive,
                                    SUM(CASE WHEN type IN ('Merma', 'Robo/Pérdida') THEN 1 ELSE 0 END) as negative,
                                    SUM(CASE WHEN type = 'Conteo Físico' THEN 1 ELSE 0 END) as count
                                  FROM inventory_adjustments 
                                  WHERE MONTH(created_at) = MONTH(CURRENT_DATE())");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $stats['positive'] = $row['positive'] ?? 0;
        $stats['negative'] = $row['negative'] ?? 0;
        $stats['count'] = $row['count'] ?? 0;

        return $stats;
    }
}
