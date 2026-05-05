<?php
namespace app\Models;

use app\Core\Model;
use PDO;

class Company extends Model {
    protected $table = 'company_config';

    public function getConfig() {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = 1");
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateConfig($data) {
        $fields = [];
        $params = [];

        $allowedFields = [
            'company_name', 'ruc', 'address', 'phone', 'email', 
            'logo', 'website', 'igv_rate', 'currency_symbol', 
            'currency_name', 'commercial_name'
        ];

        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $fields[] = "{$field} = :{$field}";
                $params[":{$field}"] = $data[$field];
            }
        }

        if (empty($fields)) return false;

        $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . " WHERE id = 1";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
}
