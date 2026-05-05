<?php

namespace app\Models;

use app\Core\Model;
use PDO;

class Customer extends Model {
    /**
     * Get all customers with their purchase count and last sale date (Paginated)
     */
    public function getAllWithStats($search = '', $status = '', $offset = 0, $limit = 10) {
        $sql = "SELECT c.*, 
                COUNT(s.id) as total_purchases,
                MAX(s.created_at) as last_purchase_date
                FROM customers c
                LEFT JOIN sales s ON c.id = s.customer_id
                WHERE 1=1";
        
        $params = [];
        
        if (!empty($search)) {
            $sql .= " AND (c.name LIKE ? OR c.document_number LIKE ? OR c.email LIKE ? OR c.phone LIKE ?)";
            $searchTerm = "%$search%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        if (!empty($status)) {
            $sql .= " AND c.status = ?";
            $params[] = $status;
        }
        
        $sql .= " GROUP BY c.id ORDER BY c.created_at DESC LIMIT $offset, $limit";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Count total customers matching the filters
     */
    public function countAllWithFilters($search = '', $status = '') {
        $sql = "SELECT COUNT(*) as total FROM customers c WHERE 1=1";
        $params = [];
        
        if (!empty($search)) {
            $sql .= " AND (c.name LIKE ? OR c.document_number LIKE ? OR c.email LIKE ? OR c.phone LIKE ?)";
            $searchTerm = "%$search%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        if (!empty($status)) {
            $sql .= " AND c.status = ?";
            $params[] = $status;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }

    /**
     * Get general statistics for the Clientes dashboard
     */
    public function getStats() {
        $stats = [];
        
        // Total customers
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM customers");
        $stmt->execute();
        $stats['total'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
        
        // Active customers
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM customers WHERE status = 'Activo'");
        $stmt->execute();
        $stats['active'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
        
        // Customers with email (Mock for Newsletter)
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM customers WHERE email IS NOT NULL AND email != ''");
        $stmt->execute();
        $stats['with_email'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
        
        // New customers this month
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM customers 
                                    WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) 
                                    AND YEAR(created_at) = YEAR(CURRENT_DATE())");
        $stmt->execute();
        $stats['new_this_month'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
        
        return $stats;
    }

    /**
     * Get customer by ID
     */
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM customers WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get detailed statistics for a specific customer
     */
    public function getDetailedStats($id) {
        $sql = "SELECT 
                COUNT(id) as total_sales,
                SUM(total) as total_spent,
                AVG(total) as average_ticket,
                MAX(created_at) as last_sale
                FROM sales 
                WHERE customer_id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get sales history for a specific customer
     */
    public function getSalesHistory($id) {
        $sql = "SELECT * FROM sales WHERE customer_id = ? ORDER BY created_at DESC LIMIT 10";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Create a new customer record
     */
    public function create($data) {
        $sql = "INSERT INTO customers (type, document_number, name, email, phone, address, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $params = [
            $data['type'] ?? 'DNI',
            $data['document_number'],
            $data['name'],
            $data['email'] ?? null,
            $data['phone'] ?? null,
            $data['address'] ?? null,
            $data['status'] ?? 'Activo'
        ];
        
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute($params);
        
        if ($result) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Update an existing customer record
     */
    public function update($id, $data) {
        $sql = "UPDATE customers SET 
                type = ?, 
                document_number = ?, 
                name = ?, 
                email = ?, 
                phone = ?, 
                address = ?, 
                status = ?
                WHERE id = ?";
        
        $params = [
            $data['type'],
            $data['document_number'],
            $data['name'],
            $data['email'],
            $data['phone'],
            $data['address'],
            $data['status'] ?? 'Activo',
            $id
        ];
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
    /**
     * Get customer by document number (DNI or RUC)
     */
    public function getByDocument($number) {
        $stmt = $this->db->prepare("SELECT * FROM customers WHERE document_number = ? LIMIT 1");
        $stmt->execute([$number]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
