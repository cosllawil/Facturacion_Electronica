<?php
namespace app\Models;

use app\Core\Model;
use PDO;

class Series extends Model {
    private $table = 'voucher_series';

    public function getAll() {
        $query = "SELECT s.*, b.name as branch_name 
                  FROM " . $this->table . " s
                  LEFT JOIN branches b ON s.branch_id = b.id 
                  ORDER BY s.voucher_type ASC, s.series ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (branch_id, voucher_type, series, current_number, is_default, status) 
                  VALUES (:branch_id, :voucher_type, :series, :current_number, :is_default, :status)";
        $stmt = $this->db->prepare($query);
        
        $is_default = !empty($data['is_default']) ? 1 : 0;
        $status = !empty($data['status']) ? 'Activo' : 'Inactivo';
        $series = strtoupper(trim($data['series']));

        // SUNAT Prefix Validation
        if ($data['voucher_type'] === 'FACTURA' && substr($series, 0, 1) !== 'F') {
            return false;
        }
        if ($data['voucher_type'] === 'BOLETA' && substr($series, 0, 1) !== 'B') {
            return false;
        }

        $stmt->bindParam(':branch_id', $data['branch_id']);
        $stmt->bindParam(':voucher_type', $data['voucher_type']);
        $stmt->bindParam(':series', $series);
        $stmt->bindParam(':current_number', $data['current_number']);
        $stmt->bindParam(':is_default', $is_default);
        $stmt->bindParam(':status', $status);
        
        if ($stmt->execute()) {
            if ($is_default) {
                $this->clearOtherDefaults($data['branch_id'], $data['voucher_type'], $this->db->lastInsertId());
            }
            return true;
        }
        return false;
    }

    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " 
                  SET current_number = :current_number, is_default = :is_default, status = :status 
                  WHERE id = :id";
        $stmt = $this->db->prepare($query);
        
        $is_default = !empty($data['is_default']) ? 1 : 0;
        $status = !empty($data['status']) ? 'Activo' : 'Inactivo';

        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':current_number', $data['current_number']);
        $stmt->bindParam(':is_default', $is_default);
        $stmt->bindParam(':status', $status);
        
        if ($stmt->execute()) {
            if ($is_default) {
                $seriesData = $this->getById($id);
                $this->clearOtherDefaults($seriesData['branch_id'], $seriesData['voucher_type'], $id);
            }
            return true;
        }
        return false;
    }

    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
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

    private function clearOtherDefaults($branch_id, $voucher_type, $excludeId) {
        $query = "UPDATE " . $this->table . " 
                  SET is_default = 0 
                  WHERE branch_id = :branch_id AND voucher_type = :voucher_type AND id != :exclude_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':branch_id', $branch_id);
        $stmt->bindParam(':voucher_type', $voucher_type);
        $stmt->bindParam(':exclude_id', $excludeId);
        $stmt->execute();
    }
}
