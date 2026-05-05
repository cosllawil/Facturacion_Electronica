<?php
namespace app\Models;

use app\Core\Model;

class Branch extends Model {
    private $table = 'branches';

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (type, name, city, address, phone, whatsapp, schedule, vende_online, tiene_pos, status, created_at) 
                  VALUES (:type, :name, :city, :address, :phone, :whatsapp, :schedule, :vende_online, :tiene_pos, :status, :created_at)";
        $stmt = $this->db->prepare($query);
        
        $vende_online = $data['vendeOnline'] ? 1 : 0;
        $tiene_pos = $data['tienePOS'] ? 1 : 0;
        $status = 'Activo';
        $created_at = date('Y-m-d H:i:s');

        $stmt->bindParam(':type', $data['type']);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':city', $data['city']);
        $stmt->bindParam(':address', $data['address']);
        $stmt->bindParam(':phone', $data['phone']);
        $stmt->bindParam(':whatsapp', $data['whatsapp']);
        $stmt->bindParam(':schedule', $data['schedule']);
        $stmt->bindParam(':vende_online', $vende_online);
        $stmt->bindParam(':tiene_pos', $tiene_pos);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':created_at', $created_at);
        
        return $stmt->execute();
    }

    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " 
                  SET type = :type, name = :name, city = :city, address = :address, 
                      phone = :phone, whatsapp = :whatsapp, schedule = :schedule, 
                      vende_online = :vende_online, tiene_pos = :tiene_pos 
                  WHERE id = :id";
        $stmt = $this->db->prepare($query);
        
        $vende_online = $data['vendeOnline'] ? 1 : 0;
        $tiene_pos = $data['tienePOS'] ? 1 : 0;

        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':type', $data['type']);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':city', $data['city']);
        $stmt->bindParam(':address', $data['address']);
        $stmt->bindParam(':phone', $data['phone']);
        $stmt->bindParam(':whatsapp', $data['whatsapp']);
        $stmt->bindParam(':schedule', $data['schedule']);
        $stmt->bindParam(':vende_online', $vende_online);
        $stmt->bindParam(':tiene_pos', $tiene_pos);
        
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function updateStatus($id, $status) {
        $query = "UPDATE " . $this->table . " SET status = :status WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':status', $status);
        return $stmt->execute();
    }

    public function getAll($onlyActive = false) {
        $where = $onlyActive ? " WHERE status = 'Activo' " : "";
        $query = "SELECT * FROM " . $this->table . $where . " ORDER BY created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
