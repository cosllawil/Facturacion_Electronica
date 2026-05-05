<?php
namespace app\Models;

use app\Core\Model;

class Schedule extends Model {
    private $table = 'shipping_schedules';

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (branch_id, start_time, end_time, is_active, created_at) 
                  VALUES (:branch_id, :start_time, :end_time, :is_active, :created_at)";
        $stmt = $this->db->prepare($query);
        
        $is_active = isset($data['is_active']) ? (int)$data['is_active'] : 1;
        $created_at = date('Y-m-d H:i:s');

        $stmt->bindParam(':branch_id', $data['branch_id']);
        $stmt->bindParam(':start_time', $data['start_time']);
        $stmt->bindParam(':end_time', $data['end_time']);
        $stmt->bindParam(':is_active', $is_active);
        $stmt->bindParam(':created_at', $created_at);
        
        return $stmt->execute();
    }

    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " 
                  SET start_time = :start_time, end_time = :end_time 
                  WHERE id = :id";
        $stmt = $this->db->prepare($query);

        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':start_time', $data['start_time']);
        $stmt->bindParam(':end_time', $data['end_time']);
        
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function updateStatus($id, $status) {
        $query = "UPDATE " . $this->table . " SET is_active = :status WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':status', $status);
        return $stmt->execute();
    }

    public function getAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY start_time ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    public function getAllWithBranches() {
        $query = "SELECT s.*, b.name as branch_name 
                  FROM " . $this->table . " s
                  JOIN branches b ON s.branch_id = b.id
                  ORDER BY b.name ASC, s.start_time ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
