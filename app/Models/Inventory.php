<?php

namespace app\Models;

use app\Core\Database;
use PDO;
use Exception;

class Inventory
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getDashboardMetrics($branchId = null)
    {
        $metrics = [
            'total_stock' => 0,
            'low_stock' => 0,
            'total_value' => 0,
            'movements_in' => 0,
            'movements_out' => 0
        ];

        $where = $branchId ? " WHERE branch_id = :b_id" : "";
        $whereP = $branchId ? " AND ps.branch_id = :b_id" : "";
        $whereM = $branchId ? " AND branch_id = :b_id" : "";
        $params = $branchId ? [':b_id' => $branchId] : [];

        // Total Stock
        $stmt = $this->db->prepare("SELECT SUM(stock) as total FROM product_stock" . $where);
        $stmt->execute($params);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        $metrics['total_stock'] = $res['total'] ?? 0;

        // Low stock (where stock <= min_stock)
        $stmt = $this->db->prepare("
            SELECT COUNT(DISTINCT ps.product_id) as low_stock
            FROM product_stock ps
            JOIN products p ON p.id = ps.product_id
            WHERE ps.stock <= p.min_stock AND p.status = 'Activo'" . $whereP);
        $stmt->execute($params);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        $metrics['low_stock'] = $res['low_stock'] ?? 0;

        // Total Value (cost * stock)
        $stmt = $this->db->prepare("SELECT SUM(stock * cost) as total_value FROM product_stock" . $where);
        $stmt->execute($params);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        $metrics['total_value'] = $res['total_value'] ?? 0;

        // Monthly In/Out Movements
        $stmt = $this->db->prepare("
            SELECT type, SUM(qty) as total_qty 
            FROM inventory_movements 
            WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) 
            AND YEAR(created_at) = YEAR(CURRENT_DATE())" . $whereM . "
            GROUP BY type
        ");
        $stmt->execute($params);
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            if ($row['type'] == 'IN') $metrics['movements_in'] = $row['total_qty'];
            if ($row['type'] == 'OUT') $metrics['movements_out'] = $row['total_qty'];
        }

        return $metrics;
    }

    public function getLowStockProducts($limit = 5)
    {
        $sql = "SELECT p.id, p.name, p.sku, ps.stock, p.min_stock, b.name as branch_name
                FROM product_stock ps
                JOIN products p ON p.id = ps.product_id
                JOIN branches b ON b.id = ps.branch_id
                WHERE ps.stock <= p.min_stock 
                AND p.status = 'Activo'
                AND p.min_stock > 0
                ORDER BY ps.stock ASC
                LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getBranchStockMetrics($branchId)
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(product_id) as items, SUM(stock) as total_qty, SUM(stock * cost) as total_value
            FROM product_stock 
            WHERE branch_id = ?
        ");
        $stmt->execute([$branchId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAllBranchMetrics()
    {
        $sql = "SELECT b.id, b.name, b.type, 
                       COALESCE(SUM(ps.stock), 0) as total_qty, 
                       COALESCE(SUM(ps.stock * ps.cost), 0) as total_value,
                       COALESCE(COUNT(ps.product_id), 0) as items
                FROM branches b
                LEFT JOIN product_stock ps ON b.id = ps.branch_id
                WHERE b.status = 'Activo'
                GROUP BY b.id, b.name, b.type
                ORDER BY b.name ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMovementReasons()
    {
        return [
            ['id' => 1, 'name' => 'Compra', 'type' => 'IN', 'icon' => 'shopping-cart'],
            ['id' => 2, 'name' => 'Devolución de cliente', 'type' => 'IN', 'icon' => 'rotate-ccw'],
            ['id' => 3, 'name' => 'Ajuste positivo', 'type' => 'IN', 'icon' => 'plus-circle'],
            ['id' => 4, 'name' => 'Inventario inicial', 'type' => 'IN', 'icon' => 'archive'],
            ['id' => 5, 'name' => 'Merma', 'type' => 'OUT', 'icon' => 'trash-2'],
            ['id' => 6, 'name' => 'Devolución a proveedor', 'type' => 'OUT', 'icon' => 'truck'],
            ['id' => 7, 'name' => 'Ajuste negativo', 'type' => 'OUT', 'icon' => 'minus-circle'],
            ['id' => 8, 'name' => 'Robo / Pérdida', 'type' => 'OUT', 'icon' => 'shield-off']
        ];
    }

    // --- Movements ---
    public function getMovements($page = 1, $perPage = 10, $search = '', $type = '', $branchId = '')
    {
        $offset = ($page - 1) * $perPage;

        $whereClause = "WHERE 1=1";
        $params = [];

        if (!empty($search)) {
            $whereClause .= " AND (p.name LIKE :search OR p.sku LIKE :search)";
            $params[':search'] = "%$search%";
        }

        if (!empty($type)) {
            $whereClause .= " AND im.type = :type";
            $params[':type'] = $type;
        }

        if (!empty($branchId)) {
            $whereClause .= " AND im.branch_id = :branch_id";
            $params[':branch_id'] = $branchId;
        }

        // Count total for pagination
        $countQuery = "SELECT COUNT(*) FROM inventory_movements im 
                       JOIN products p ON im.product_id = p.id
                       $whereClause";
        $stmtCount = $this->db->prepare($countQuery);
        $stmtCount->execute($params);
        $total = $stmtCount->fetchColumn();

        // Get data
        $query = "SELECT im.*, p.name as product_name, p.sku, b.name as branch_name, u.name as user_name,
                im.stock_before, im.stock_after
                  FROM inventory_movements im
                  JOIN products p ON im.product_id = p.id
                  JOIN branches b ON im.branch_id = b.id
                  JOIN users u ON im.user_id = u.id
                  $whereClause
                  ORDER BY im.created_at DESC
                  LIMIT $perPage OFFSET $offset";

        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Calculate metrics with the same filters
        $metricsQuery = "SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN im.type = 'IN' THEN 1 ELSE 0 END) as entries,
            SUM(CASE WHEN im.type = 'OUT' THEN 1 ELSE 0 END) as exits,
            SUM(CASE WHEN im.type = 'TRANSFER' THEN 1 ELSE 0 END) as adjustments
            FROM inventory_movements im
            JOIN products p ON im.product_id = p.id
            $whereClause";
        
        $stmtMetrics = $this->db->prepare($metricsQuery);
        $stmtMetrics->execute($params);
        $metrics = $stmtMetrics->fetch(PDO::FETCH_ASSOC);

        return [
            'data' => $data,
            'total' => (int)$total,
            'per_page' => (int)$perPage,
            'current_page' => (int)$page,
            'last_page' => (int)ceil($total / $perPage),
            'from' => $total > 0 ? ($page - 1) * $perPage + 1 : 0,
            'to' => (int)min($page * $perPage, $total),
            'metrics' => [
                'total' => (int)($metrics['total'] ?? 0),
                'entries' => (int)($metrics['entries'] ?? 0),
                'exits' => (int)($metrics['exits'] ?? 0),
                'adjustments' => (int)($metrics['adjustments'] ?? 0)
            ]
        ];
    }

    public function createMovement($data)
    {
        $ownTransaction = !$this->db->inTransaction();
        try {
            if ($ownTransaction) $this->db->beginTransaction();

            // Fetch current stock for history
            $checkStmt = $this->db->prepare("SELECT COALESCE(SUM(stock), 0) FROM product_stock WHERE product_id = ? AND branch_id = ?");
            $checkStmt->execute([$data['product_id'], $data['branch_id']]);
            $currentStock = (int)$checkStmt->fetchColumn();

            $qty = (int)$data['qty'];
            $stockBefore = $currentStock;
            $stockAfter = ($data['type'] === 'OUT') ? ($currentStock - $qty) : ($currentStock + $qty);

            $sql = "INSERT INTO inventory_movements (product_id, branch_id, user_id, type, qty, stock_before, stock_after, reason, reason_description, notes, unit_cost) 
                    VALUES (:product_id, :branch_id, :user_id, :type, :qty, :stock_before, :stock_after, :reason, :reason_description, :notes, :unit_cost)";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':product_id' => $data['product_id'],
                ':branch_id' => $data['branch_id'],
                ':user_id' => $data['user_id'],
                ':type' => $data['type'],
                ':qty' => (int)$data['qty'],
                ':stock_before' => (int)$stockBefore,
                ':stock_after' => (int)$stockAfter,
                ':reason' => $data['reason'],
                ':reason_description' => $data['reason_description'] ?? null,
                ':notes' => $data['notes'] ?? null,
                ':unit_cost' => $data['unit_cost'] ?? null
            ]);

            // Update product_stock table
            $this->updateStock($data['product_id'], $data['branch_id'], $data['type'], $qty);

            if ($ownTransaction) $this->db->commit();
            return true;
        } catch (Exception $e) {
            if ($ownTransaction) $this->db->rollBack();
            error_log("Error creating movement: " . $e->getMessage());
            throw $e;
        }
    }

    private function updateStock($productId, $branchId, $type, $qty)
    {
        // Ensure stock row exists
        $checkStmt = $this->db->prepare("SELECT stock FROM product_stock WHERE product_id = ? AND branch_id = ?");
        $checkStmt->execute([$productId, $branchId]);
        $exists = $checkStmt->fetchColumn();

        if ($exists === false) {
            // Insert initial 0 stock row
            $insertStmt = $this->db->prepare("INSERT INTO product_stock (product_id, branch_id, stock) VALUES (?, ?, 0)");
            $insertStmt->execute([$productId, $branchId]);
        }

        $stockChange = ($type === 'OUT') ? "-$qty" : "+$qty";

        $updateStmt = $this->db->prepare("UPDATE product_stock SET stock = stock $stockChange WHERE product_id = ? AND branch_id = ?");
        $updateStmt->execute([$productId, $branchId]);
    }

    // --- Transfers ---
    public function getTransfers($page = 1, $perPage = 10, $search = '', $status = '')
    {
        $offset = ($page - 1) * $perPage;

        $whereClause = "WHERE 1=1";
        $params = [];

        if (!empty($search)) {
            $whereClause .= " AND it.id = :search";
            $params[':search'] = $search;
        }

        if (!empty($status)) {
            $whereClause .= " AND it.status = :status";
            $params[':status'] = $status;
        }

        // Count total for pagination
        $countQuery = "SELECT COUNT(*) FROM inventory_transfers it $whereClause";
        $stmtCount = $this->db->prepare($countQuery);
        $stmtCount->execute($params);
        $total = $stmtCount->fetchColumn();

        // Get data
        $query = "SELECT it.*, 
                         fb.name as from_branch, tb.name as to_branch, u.name as user_name,
                         (SELECT COUNT(*) FROM inventory_transfer_details WHERE transfer_id = it.id) as items_count
                  FROM inventory_transfers it
                  JOIN branches fb ON it.from_branch_id = fb.id
                  JOIN branches tb ON it.to_branch_id = tb.id
                  JOIN users u ON it.user_id = u.id
                  $whereClause
                  ORDER BY it.created_at DESC
                  LIMIT $perPage OFFSET $offset";

        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Calculate stats (with NO filters except search if applicable, or maybe global?)
        // The reference usually shows global stats for the cards.
        $statsQuery = "SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN status = 'Pendiente' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status = 'En Tránsito' THEN 1 ELSE 0 END) as in_transit,
            SUM(CASE WHEN status = 'Completado' THEN 1 ELSE 0 END) as completed
            FROM inventory_transfers";
        $stmtStats = $this->db->query($statsQuery);
        $stats = $stmtStats->fetch(PDO::FETCH_ASSOC);

        return [
            'data' => $data,
            'total' => (int)$total,
            'pages' => ceil($total / $perPage),
            'current_page' => $page,
            'stats' => [
                'total' => (int)($stats['total'] ?? 0),
                'pending' => (int)($stats['pending'] ?? 0),
                'in_transit' => (int)($stats['in_transit'] ?? 0),
                'completed' => (int)($stats['completed'] ?? 0)
            ]
        ];
    }

    public function createTransfer($data, $items)
    {
        try {
            $this->db->beginTransaction();

            $sql = "INSERT INTO inventory_transfers (from_branch_id, to_branch_id, user_id, status, notes) 
                    VALUES (:from_branch_id, :to_branch_id, :user_id, 'Pendiente', :notes)";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':from_branch_id' => $data['from_branch_id'],
                ':to_branch_id' => $data['to_branch_id'],
                ':user_id' => $data['user_id'],
                ':notes' => $data['notes']
            ]);

            $transferId = $this->db->lastInsertId();

            $sqlDetails = "INSERT INTO inventory_transfer_details (transfer_id, product_id, qty) VALUES (?, ?, ?)";
            $stmtDetails = $this->db->prepare($sqlDetails);

            foreach ($items as $item) {
                $stmtDetails->execute([$transferId, $item['product_id'], $item['qty']]);
            }

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Error creating transfer: " . $e->getMessage());
            return false;
        }
    }

    public function getTransferDetails($id)
    {
        // Get header
        $sql = "SELECT it.*, fb.name as from_branch, tb.name as to_branch, u.name as user_name
                FROM inventory_transfers it
                JOIN branches fb ON it.from_branch_id = fb.id
                JOIN branches tb ON it.to_branch_id = tb.id
                JOIN users u ON it.user_id = u.id
                WHERE it.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $transfer = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$transfer) return null;

        // Get items with cost info
        $sqlItems = "SELECT itd.*, p.name as product_name, p.sku, p.purchase_price
                    FROM inventory_transfer_details itd
                    JOIN products p ON itd.product_id = p.id
                    WHERE itd.transfer_id = ?";
        $stmtItems = $this->db->prepare($sqlItems);
        $stmtItems->execute([$id]);
        $items = $stmtItems->fetchAll(PDO::FETCH_ASSOC);

        $totalInvestment = 0;
        foreach ($items as &$item) {
            $totalInvestment += $item['qty'] * ($item['purchase_price'] ?? 0);
        }

        $transfer['items'] = $items;
        $transfer['total_investment'] = $totalInvestment;

        return $transfer;
    }

    public function completeTransfer($id)
    {
        try {
            $this->db->beginTransaction();

            // Check current status
            $stmt = $this->db->prepare("SELECT * FROM inventory_transfers WHERE id = ?");
            $stmt->execute([$id]);
            $transfer = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$transfer || $transfer['status'] !== 'Pendiente') {
                $this->db->rollBack();
                return false;
            }

            // Get items
            $stmtItems = $this->db->prepare("SELECT * FROM inventory_transfer_details WHERE transfer_id = ?");
            $stmtItems->execute([$id]);
            $items = $stmtItems->fetchAll(PDO::FETCH_ASSOC);

            // Execute movements
            foreach ($items as $item) {
                // OUT from origin
                $this->createMovement([
                    'product_id' => $item['product_id'],
                    'branch_id' => $transfer['from_branch_id'],
                    'user_id' => $_SESSION['user_id'] ?? $transfer['user_id'],
                    'type' => 'OUT',
                    'qty' => $item['qty'],
                    'reason' => 'Transfer #' . $id
                ]);

                // IN to destination
                $this->createMovement([
                    'product_id' => $item['product_id'],
                    'branch_id' => $transfer['to_branch_id'],
                    'user_id' => $_SESSION['user_id'] ?? $transfer['user_id'],
                    'type' => 'IN',
                    'qty' => $item['qty'],
                    'reason' => 'Transfer #' . $id
                ]);
            }

            // Update status
            $updateStmt = $this->db->prepare("UPDATE inventory_transfers SET status = 'Completado' WHERE id = ?");
            $updateStmt->execute([$id]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            error_log("Error completing transfer: " . $e->getMessage());
            return false;
        }
    }

    // --- Kardex ---
    public function getDashboardStats($startDate = '', $endDate = '')
    {
        $whereClause = "";
        $params = [];

        if (!empty($startDate) && !empty($endDate)) {
            $whereClause = " WHERE DATE(im.created_at) BETWEEN :start AND :end";
            $params[':start'] = $startDate;
            $params[':end'] = $endDate;
        } else {
            $whereClause = " WHERE MONTH(im.created_at) = MONTH(CURRENT_DATE())
                             AND YEAR(im.created_at) = YEAR(CURRENT_DATE())";
        }

        $query = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN im.type = 'IN' OR im.type = 'Ajuste+' THEN 1 ELSE 0 END) as entries,
                    SUM(CASE WHEN im.type = 'OUT' OR im.type = 'Ajuste-' THEN 1 ELSE 0 END) as exits,
                    SUM(CASE WHEN im.type = 'TRANSFER' THEN 1 ELSE 0 END) as adjustments
                  FROM inventory_movements im
                  $whereClause";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getTopActivityProducts($limit = 10, $startDate = '', $endDate = '')
    {
        $whereClause = "";
        $params = [];

        if (!empty($startDate) && !empty($endDate)) {
            $whereClause = " WHERE DATE(created_at) BETWEEN :start AND :end";
            $params[':start'] = $startDate;
            $params[':end'] = $endDate;
        } else {
            $whereClause = " WHERE MONTH(created_at) = MONTH(CURRENT_DATE())
                             AND YEAR(created_at) = YEAR(CURRENT_DATE())";
        }

        $query = "SELECT p.id, p.name, p.sku, 
                         (SELECT COALESCE(SUM(stock), 0) FROM product_stock WHERE product_id = p.id) as total_stock,
                         act.m_count as movement_count
                  FROM products p
                  JOIN (
                      SELECT product_id, COUNT(*) as m_count
                      FROM inventory_movements
                      $whereClause
                      GROUP BY product_id
                  ) act ON p.id = act.product_id
                  ORDER BY movement_count DESC, p.name ASC
                  LIMIT :limit";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getKardex($productId, $startDate = '', $endDate = '', $branchId = '')
    {
        $whereClause = "WHERE im.product_id = :product_id";
        $params = [':product_id' => $productId];

        if (!empty($branchId)) {
            $whereClause .= " AND im.branch_id = :branch_id";
            $params[':branch_id'] = $branchId;
        }

        if (!empty($startDate) && !empty($endDate)) {
            $whereClause .= " AND DATE(im.created_at) BETWEEN :start AND :end";
            $params[':start'] = $startDate;
            $params[':end'] = $endDate;
        }

        $query = "SELECT im.*, b.name as branch_name, u.name as user_name, p.sku
                  FROM inventory_movements im
                  JOIN branches b ON im.branch_id = b.id
                  JOIN users u ON im.user_id = u.id
                  JOIN products p ON im.product_id = p.id
                  $whereClause
                  ORDER BY im.created_at ASC";

        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        $movements = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fetch product info
        $prodQuery = "SELECT name, sku, barcode, purchase_price FROM products WHERE id = ?";
        $stmtProd = $this->db->prepare($prodQuery);
        $stmtProd->execute([$productId]);
        $product = $stmtProd->fetch(PDO::FETCH_ASSOC);

        // Initial Balance calculation (before start date)
        $initialBalance = 0;
        $prevAverageCost = $product['purchase_price'] ?? 0;
        $prevTotalValuation = 0;

        $historyParams = [':product_id' => $productId];
        $historyQuery = "SELECT type, qty, unit_cost FROM inventory_movements 
                         WHERE product_id = :product_id";
        
        if (!empty($branchId)) {
            $historyQuery .= " AND branch_id = :branch_id";
            $historyParams[':branch_id'] = $branchId;
        }

        if (!empty($startDate)) {
            $historyQuery .= " AND DATE(created_at) < :start";
            $historyParams[':start'] = $startDate;
        } else {
            // If no start date, we still need to calculate the initial state from the very beginning
            // But if we want the rows from the start, initial balance is 0.
            $historyQuery .= " AND 1=0"; 
        }

        $historyStmt = $this->db->prepare($historyQuery);
        $historyStmt->execute($historyParams);
        $history = $historyStmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($history as $h) {
            $qty = (int)$h['qty'];
            if ($h['type'] == 'IN' || $h['type'] == 'TRANSFER') {
                $unitCost = $h['unit_cost'] ?: $prevAverageCost;
                $newValuation = $prevTotalValuation + ($qty * $unitCost);
                $initialBalance += $qty;
                $prevAverageCost = $initialBalance > 0 ? ($newValuation / $initialBalance) : $prevAverageCost;
                $prevTotalValuation = $newValuation;
            } else {
                $initialBalance -= $qty;
                $prevTotalValuation = $initialBalance * $prevAverageCost;
            }
        }

        $runningBalance = $initialBalance;
        $currentAverageCost = $prevAverageCost;
        $currentTotalValuation = $prevTotalValuation;

        $totalEntries = 0;
        $totalExits = 0;

        // Process movements in the period
        foreach ($movements as &$mov) {
            $qty = (int)$mov['qty'];
            $movUnitCost = $mov['unit_cost'] ?: $currentAverageCost;

            if ($mov['type'] == 'IN' || $mov['type'] == 'Ajuste+' || $mov['type'] == 'TRANSFER') {
                $totalEntries += $qty;
                $newValuation = $currentTotalValuation + ($qty * $movUnitCost);
                $runningBalance += $qty;
                $currentAverageCost = $runningBalance > 0 ? ($newValuation / $runningBalance) : $currentAverageCost;
                $currentTotalValuation = $newValuation;
            } else {
                $totalExits += $qty;
                $runningBalance -= $qty;
                $currentTotalValuation = $runningBalance * $currentAverageCost;
            }

            $mov['balance'] = $runningBalance;
            $mov['avg_cost'] = $currentAverageCost;
            $mov['total_valuation'] = $currentTotalValuation;
            $mov['unit_cost'] = $movUnitCost;
        }

        return [
            'product' => $product,
            'initial_balance' => $initialBalance,
            'initial_avg_cost' => $prevAverageCost,
            'movements' => $movements,
            'final_balance' => $runningBalance,
            'final_avg_cost' => $currentAverageCost,
            'final_valuation' => $currentTotalValuation,
            'total_entries' => $totalEntries,
            'total_exits' => $totalExits,
            'variation' => $totalEntries - $totalExits
        ];
    }
}
