<?php

namespace app\Models;

use app\Core\Model;
use PDO;

class Dashboard extends Model
{
    public function getKPIs($branchId = null)
    {
        $today = date('Y-m-d');
        $yesterday = date('Y-m-d', strtotime('-1 day'));

        $where = $branchId ? " AND branch_id = :b_id" : "";
        $joinType = $branchId ? "JOIN" : "LEFT JOIN";
        $branchCond = $branchId ? " AND s.branch_id = :b_id" : " AND s.branch_id = 4";
        $whereP = $branchId ? " AND ps.branch_id = :b_id" : "";
        $params = $branchId ? [':b_id' => $branchId] : [];

        // 1. Today's Sales
        $stmt = $this->db->prepare("SELECT COALESCE(SUM(total), 0) as total, COUNT(*) as count FROM sales WHERE DATE(created_at) = :today AND status != 'Anulado'" . $where);
        $stmt->execute(array_merge([':today' => $today], $params));
        $hoy = $stmt->fetch(PDO::FETCH_ASSOC);

        $stmt = $this->db->prepare("SELECT COALESCE(SUM(total), 0) as total FROM sales WHERE DATE(created_at) = :yesterday AND status != 'Anulado'" . $where);
        $stmt->execute(array_merge([':yesterday' => $yesterday], $params));
        $ayer = $stmt->fetch(PDO::FETCH_ASSOC);

        $totalHoy = (float)$hoy['total'];
        $totalAyer = (float)$ayer['total'];
        $variacionVentas = $totalAyer > 0 ? (($totalHoy - $totalAyer) / $totalAyer) * 100 : ($totalHoy > 0 ? 100 : 0);

        // 2. Pending Orders
        $orderWhere = $branchId ? " WHERE status = 'Pendiente' AND branch_id = :b_id" : " WHERE status = 'Pendiente'";
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM orders" . $orderWhere);
        $stmt->execute($params);
        $pendientes = $stmt->fetchColumn();

        // 3. Low Stock
        $stmt = $this->db->prepare("
            SELECT COUNT(DISTINCT ps.product_id) 
            FROM product_stock ps 
            JOIN products p ON p.id = ps.product_id 
            WHERE ps.stock <= p.min_stock AND p.status = 'Activo' AND p.min_stock > 0" . $whereP);
        $stmt->execute($params);
        $lowStock = $stmt->fetchColumn();

        // 4. Total Products
        $stmt = $this->db->prepare("SELECT COUNT(DISTINCT p.id) FROM products p $joinType product_stock s ON p.id = s.product_id WHERE p.status = 'Activo'" . $branchCond);
        $paramsTP = $branchId ? [':b_id' => $branchId] : [];
        $stmt->execute($paramsTP);
        $totalProducts = $stmt->fetchColumn();

        return [
            'sales_today' => [
                'total' => $totalHoy,
                'count' => $hoy['count'],
                'variation' => round($variacionVentas, 1)
            ],
            'pending_orders' => (int)$pendientes,
            'low_stock' => (int)$lowStock,
            'total_products' => (int)$totalProducts
        ];
    }

    public function getSales7Days($branchId = null)
    {
        $data = [];
        $where = $branchId ? " AND branch_id = :b_id" : "";
        
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $label = ($i == 0) ? 'Hoy' : date('D d', strtotime($date));
            
            // Map labels to Spanish
            $daysEs = ['Mon' => 'lun', 'Tue' => 'mar', 'Wed' => 'mié', 'Thu' => 'jue', 'Fri' => 'vie', 'Sat' => 'sáb', 'Sun' => 'dom'];
            foreach ($daysEs as $en => $es) {
                $label = str_replace($en, $es, $label);
            }

            $params = [':date' => $date];
            if ($branchId) $params[':b_id'] = $branchId;

            $stmt = $this->db->prepare("SELECT COALESCE(SUM(total), 0) as total FROM sales WHERE DATE(created_at) = :date AND status != 'Anulado'" . $where);
            $stmt->execute($params);
            $total = (float)$stmt->fetchColumn();

            $data[] = [
                'label' => $label,
                'total' => $total
            ];
        }
        return $data;
    }

    public function getOrderStatusStats($branchId = null)
    {
        $whereO = $branchId ? " WHERE branch_id = :b_id" : "";
        $whereS = $branchId ? " WHERE branch_id = :b_id" : "";
        $params = $branchId ? [':b_id' => $branchId] : [];

        // Try to get from orders table first
        $stmt = $this->db->prepare("SELECT status, COUNT(*) as count FROM orders" . $whereO . " GROUP BY status");
        $stmt->execute($params);
        $stats = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (empty($stats)) {
            // Fallback to sales status
            $stmt = $this->db->prepare("SELECT status, COUNT(*) as count FROM sales" . $whereS . " GROUP BY status");
            $stmt->execute($params);
            $stats = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        
        return $stats;
    }

    public function getRecentOrders($limit = 5, $branchId = null, $offset = 0)
    {
        $where = $branchId ? " WHERE s.branch_id = :b_id" : "";
        $sql = "SELECT s.id, s.voucher_number, s.total, s.status, s.created_at, c.name as customer_name
                FROM sales s
                LEFT JOIN customers c ON s.customer_id = c.id
                $where
                ORDER BY s.created_at DESC
                LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        if ($branchId) {
            $stmt->bindValue(':b_id', $branchId);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countRecentOrders($branchId = null)
    {
        $where = $branchId ? " WHERE branch_id = :b_id" : "";
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM sales" . $where);
        if ($branchId) $stmt->bindValue(':b_id', $branchId);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    public function getLowStockProducts($limit = 5, $branchId = null, $offset = 0)
    {
        $where = $branchId ? " AND ps.branch_id = :b_id" : "";
        $sql = "SELECT p.name, p.sku, ps.stock, p.min_stock, b.name as branch_name
                FROM product_stock ps
                JOIN products p ON p.id = ps.product_id
                JOIN branches b ON b.id = ps.branch_id
                WHERE ps.stock <= p.min_stock 
                AND p.status = 'Activo'
                AND p.min_stock > 0
                $where
                ORDER BY ps.stock ASC
                LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        if ($branchId) {
            $stmt->bindValue(':b_id', $branchId);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countLowStockProducts($branchId = null)
    {
        $where = $branchId ? " AND ps.branch_id = :b_id" : "";
        $stmt = $this->db->prepare("
            SELECT COUNT(DISTINCT ps.product_id) 
            FROM product_stock ps 
            JOIN products p ON p.id = ps.product_id 
            WHERE ps.stock <= p.min_stock AND p.status = 'Activo' AND p.min_stock > 0" . $where);
        if ($branchId) $stmt->bindValue(':b_id', $branchId);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    public function getMonthlySalesData($months = 6, $branchId = null)
    {
        $data = [];
        $where = $branchId ? " AND branch_id = :b_id" : "";
        
        for ($i = $months - 1; $i >= 0; $i--) {
            $monthStart = date('Y-m-01', strtotime("-$i months"));
            $monthEnd = date('Y-m-t', strtotime("-$i months"));
            $label = date('M', strtotime($monthStart));

            // Map labels to Spanish
            $monthsEs = ['Jan' => 'Ene', 'Feb' => 'Feb', 'Mar' => 'Mar', 'Apr' => 'Abr', 'May' => 'May', 'Jun' => 'Jun', 'Jul' => 'Jul', 'Aug' => 'Ago', 'Sep' => 'Sep', 'Oct' => 'Oct', 'Nov' => 'Nov', 'Dec' => 'Dic'];
            $label = $monthsEs[$label] ?? $label;

            $params = [':start' => $monthStart, ':end' => $monthEnd];
            if ($branchId) $params[':b_id'] = $branchId;

            $stmt = $this->db->prepare("SELECT COALESCE(SUM(total), 0) as total FROM sales WHERE DATE(created_at) BETWEEN :start AND :end AND status != 'Anulado'" . $where);
            $stmt->execute($params);
            $total = (float)$stmt->fetchColumn();

            $data[] = [
                'label' => $label,
                'total' => $total,
                'is_current' => ($i == 0)
            ];
        }
        return $data;
    }
}
