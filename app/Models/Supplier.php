<?php

namespace app\Models;

use app\Core\Database;
use PDO;
use Exception;

class Supplier
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll($page = 1, $perPage = 10, $search = '', $status = '')
    {
        $offset = ($page - 1) * $perPage;
        $whereClause = "WHERE 1=1";
        $params = [];

        if (!empty($search)) {
            $whereClause .= " AND (name LIKE :search OR ruc LIKE :search OR comercial_name LIKE :search)";
            $params[':search'] = "%$search%";
        }

        if (!empty($status) && $status !== 'Todos') {
            $whereClause .= " AND status = :status";
            $params[':status'] = $status;
        }

        // Count total
        $countQuery = "SELECT COUNT(*) FROM suppliers $whereClause";
        $stmtCount = $this->db->prepare($countQuery);
        $stmtCount->execute($params);
        $total = $stmtCount->fetchColumn();

        // Get data
        $query = "SELECT * FROM suppliers $whereClause 
                  ORDER BY name ASC 
                  LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($query);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit', (int)$perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Stats
        $statsQuery = "SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN status = 'Activo' THEN 1 ELSE 0 END) as activos,
            SUM(CASE WHEN credit_days > 0 THEN 1 ELSE 0 END) as con_credito
            FROM suppliers";
        $stats = $this->db->query($statsQuery)->fetch(PDO::FETCH_ASSOC);

        return [
            'data' => $data,
            'total' => (int)$total,
            'per_page' => (int)$perPage,
            'current_page' => (int)$page,
            'last_page' => (int)ceil($total / $perPage),
            'stats' => [
                'total' => (int)($stats['total'] ?? 0),
                'activos' => (int)($stats['activos'] ?? 0),
                'con_credito' => (int)($stats['con_credito'] ?? 0)
            ]
        ];
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM suppliers WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $sql = "INSERT INTO suppliers (ruc, name, comercial_name, contact_name, contact_phone, email, phone, address, credit_days, status) 
                VALUES (:ruc, :name, :comercial_name, :contact_name, :contact_phone, :email, :phone, :address, :credit_days, :status)";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':ruc' => $data['ruc'],
            ':name' => $data['name'],
            ':comercial_name' => $data['comercial_name'] ?? null,
            ':contact_name' => $data['contact_name'] ?? null,
            ':contact_phone' => $data['contact_phone'] ?? null,
            ':email' => $data['email'] ?? null,
            ':phone' => $data['phone'] ?? null,
            ':address' => $data['address'] ?? null,
            ':credit_days' => $data['credit_days'] ?? 0,
            ':status' => $data['status'] ?? 'Activo'
        ]);
    }

    public function update($id, $data)
    {
        $sql = "UPDATE suppliers SET 
                ruc = :ruc, 
                name = :name, 
                comercial_name = :comercial_name, 
                contact_name = :contact_name, 
                contact_phone = :contact_phone, 
                email = :email, 
                phone = :phone, 
                address = :address, 
                credit_days = :credit_days, 
                status = :status 
                WHERE id = :id";
        
        $stmt = $this->db->prepare($sql);
        $data[':id'] = $id;
        return $stmt->execute([
            ':ruc' => $data['ruc'],
            ':name' => $data['name'],
            ':comercial_name' => $data['comercial_name'] ?? null,
            ':contact_name' => $data['contact_name'] ?? null,
            ':contact_phone' => $data['contact_phone'] ?? null,
            ':email' => $data['email'] ?? null,
            ':phone' => $data['phone'] ?? null,
            ':address' => $data['address'] ?? null,
            ':credit_days' => $data['credit_days'] ?? 0,
            ':status' => $data['status'] ?? 'Activo',
            ':id' => $id
        ]);
    }

    public function updateStatus($id, $status)
    {
        $stmt = $this->db->prepare("UPDATE suppliers SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM suppliers WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
