<?php
namespace app\Models;

use app\Core\Model;
use PDO;

class ShippingZone extends Model {
    protected $table = 'shipping_zones';

    public function getAll($onlyActive = false) {
        $sql = "SELECT sz.*, b.name as branch_name 
                FROM {$this->table} sz 
                LEFT JOIN branches b ON sz.branch_id = b.id";
        
        if ($onlyActive) {
            $sql .= " WHERE sz.status = 'Activo'";
        }
        
        $sql .= " ORDER BY b.name ASC, sz.name ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $sql = "INSERT INTO {$this->table} (branch_id, name, description, price, status) 
                VALUES (:branch_id, :name, :description, :price, :status)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':branch_id' => $data['branch_id'],
            ':name' => $data['name'],
            ':description' => $data['description'] ?? '',
            ':price' => $data['price'],
            ':status' => $data['status'] ?? 'Activo'
        ]);
    }

    public function update($id, $data) {
        $sql = "UPDATE {$this->table} 
                SET branch_id = :branch_id, 
                    name = :name, 
                    description = :description, 
                    price = :price 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':branch_id' => $data['branch_id'],
            ':name' => $data['name'],
            ':description' => $data['description'] ?? '',
            ':price' => $data['price']
        ]);
    }

    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    public function updateStatus($id, $status) {
        $sql = "UPDATE {$this->table} SET status = :status WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':status' => $status
        ]);
    }
}
