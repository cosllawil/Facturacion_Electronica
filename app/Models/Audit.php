<?php
namespace app\Models;

use app\Core\Model;
use PDO;

class Audit extends Model {
    protected $table = 'audit';

    public function getAll($filters = [], $offset = 0, $limit = 10) {
        $sql = "SELECT a.*, u.name as user_name, u.email as user_email 
                FROM " . $this->table . " a 
                LEFT JOIN users u ON a.user_id = u.id 
                WHERE 1=1";
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= " AND (u.name LIKE :search OR u.email LIKE :search OR a.entity LIKE :search OR a.action LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        $sql .= " ORDER BY a.created_at DESC LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        
        // Manual binding for numeric values in LIMIT/OFFSET
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAllWithFilters($filters = []) {
        $sql = "SELECT COUNT(*) FROM " . $this->table . " a WHERE 1=1";
        $params = [];

        if (!empty($filters['entity']) && $filters['entity'] !== 'Todas') {
            $sql .= " AND a.entity = :entity";
            $params[':entity'] = $filters['entity'];
        }

        if (!empty($filters['action']) && $filters['action'] !== 'Todas') {
            $sql .= " AND a.action = :action";
            $params[':action'] = $filters['action'];
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }

    public function create($data) {
        $sql = "INSERT INTO " . $this->table . " (user_id, action, entity, entity_id, ip_address, old_values, new_values) 
                VALUES (:user_id, :action, :entity, :entity_id, :ip_address, :old_values, :new_values)";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':user_id' => $data['user_id'] ?? null,
            ':action' => $data['action'],
            ':entity' => $data['entity'],
            ':entity_id' => $data['entity_id'] ?? null,
            ':ip_address' => $data['ip_address'] ?? null,
            ':old_values' => isset($data['old_values']) ? json_encode($data['old_values']) : null,
            ':new_values' => isset($data['new_values']) ? json_encode($data['new_values']) : null
        ]);
    }

    public function getUniqueEntities() {
        $sql = "SELECT DISTINCT entity FROM " . $this->table . " ORDER BY entity ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getStats() {
        $stats = [];
        
        // Total
        $sqlTotal = "SELECT COUNT(*) FROM " . $this->table;
        $stats['total'] = $this->db->query($sqlTotal)->fetchColumn();
        
        // Logins
        $sqlLogins = "SELECT COUNT(*) FROM " . $this->table . " WHERE action = 'LOGIN'";
        $stats['logins'] = $this->db->query($sqlLogins)->fetchColumn();
        
        // Critical (DELETE/ELIMINAR)
        $sqlCritical = "SELECT COUNT(*) FROM " . $this->table . " WHERE action = 'ELIMINAR'";
        $stats['critical'] = $this->db->query($sqlCritical)->fetchColumn();
        
        // Today
        $sqlToday = "SELECT COUNT(*) FROM " . $this->table . " WHERE DATE(created_at) = CURDATE()";
        $stats['today'] = $this->db->query($sqlToday)->fetchColumn();
        
        return $stats;
    }
}
