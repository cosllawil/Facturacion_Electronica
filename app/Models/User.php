<?php
namespace app\Models;

use app\Core\Model;
use PDO;

class User extends Model {
    private $table = 'users';

    public function findByEmail($email) {
        $query = "SELECT * FROM " . $this->table . " WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findByRuc($ruc) {
        if (empty($ruc)) return null;
        $query = "SELECT * FROM " . $this->table . " WHERE ruc = :ruc LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':ruc', $ruc);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (name, last_name, email, password, ruc, company_name, phone, role, branch, caja_id) 
                  VALUES (:name, :last_name, :email, :password, :ruc, :company_name, :phone, :role, :branch, :caja_id)";
        $stmt = $this->db->prepare($query);
        
        $password_hash = password_hash($data['password'], PASSWORD_BCRYPT);
        
        // Handle field mapping
        $name = $data['name'] ?? $data['nombre'] ?? '';
        $last_name = $data['last_name'] ?? $data['apellido'] ?? '';
        $phone = $data['phone'] ?? $data['telefono'] ?? '';
        $branch = $data['branch'] ?? $data['sucursal'] ?? 'Principal';
        $role = $data['role'] ?? 'Vendedor';
        $caja_id = isset($data['caja_id']) && $data['caja_id'] !== '' ? (int)$data['caja_id'] : null;

        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':last_name', $last_name);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':password', $password_hash);
        $stmt->bindParam(':ruc', $data['ruc']);
        $stmt->bindParam(':company_name', $data['company_name']);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':role', $role);
        $stmt->bindParam(':branch', $branch);
        $stmt->bindParam(':caja_id', $caja_id);
        
        if ($stmt->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    public function savePermissions($userId, $modules) {
        $query = "INSERT INTO user_permissions (user_id, module, p_view, p_create, p_edit, p_delete) 
                  VALUES (:user_id, :module, :p_view, :p_create, :p_edit, :p_delete)";
        $stmt = $this->db->prepare($query);

        foreach ($modules as $module) {
            $stmt->execute([
                ':user_id' => $userId,
                ':module' => $module['id'],
                ':p_view' => $module['permissions']['ver'] ? 1 : 0,
                ':p_create' => $module['permissions']['crear'] ? 1 : 0,
                ':p_edit' => $module['permissions']['editar'] ? 1 : 0,
                ':p_delete' => $module['permissions']['eliminar'] ? 1 : 0,
            ]);
        }
        return true;
    }

    public function getPermissions($userId) {
        $query = "SELECT module, p_view, p_create, p_edit, p_delete FROM user_permissions WHERE user_id = :user_id";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':user_id' => $userId]);
        $permissions = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $permissions[$row['module']] = $row;
        }
        return $permissions;
    }

    public function getUserStats() {
        $query = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN role = 'Super Admin' THEN 1 ELSE 0 END) as super_admins,
                    SUM(CASE WHEN role = 'Gerente' THEN 1 ELSE 0 END) as gerentes,
                    SUM(CASE WHEN role = 'Vendedor' THEN 1 ELSE 0 END) as vendedores
                  FROM " . $this->table;
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAllUsersWithDetails() {
        $query = "SELECT u.*, 
                    (SELECT COUNT(*) FROM user_permissions up WHERE up.user_id = u.id AND up.p_view = 1) as permission_count
                  FROM " . $this->table . " u
                  ORDER BY u.created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function update($data) {
        $fields = "name = :name, last_name = :last_name, email = :email, phone = :phone, role = :role, branch = :branch, status = :status, caja_id = :caja_id";
        if (isset($data['password'])) {
            $fields .= ", password = :password";
        }
        
        $query = "UPDATE " . $this->table . " SET " . $fields . " WHERE id = :id";
        $stmt = $this->db->prepare($query);
        
        $caja_id = isset($data['caja_id']) && $data['caja_id'] !== '' ? (int)$data['caja_id'] : null;

        $stmt->bindValue(':name', $data['name']);
        $stmt->bindValue(':last_name', $data['last_name']);
        $stmt->bindValue(':email', $data['email']);
        $stmt->bindValue(':phone', $data['phone']);
        $stmt->bindValue(':role', $data['role']);
        $stmt->bindValue(':branch', $data['branch']);
        $stmt->bindValue(':status', $data['status']);
        $stmt->bindValue(':caja_id', $caja_id);
        $stmt->bindValue(':id', $data['id']);
        
        if (isset($data['password'])) {
            $stmt->bindValue(':password', $data['password']);
        }
        
        return $stmt->execute();
    }

    public function deletePermissions($userId) {
        $query = "DELETE FROM user_permissions WHERE user_id = :user_id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([':user_id' => $userId]);
    }

    public function isCajaAssigned($cajaId, $excludeUserId = null) {
        if (!$cajaId) return false;
        $query = "SELECT COUNT(*) FROM " . $this->table . " WHERE caja_id = :caja_id";
        if ($excludeUserId) {
            $query .= " AND id != :user_id";
        }
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':caja_id', $cajaId);
        if ($excludeUserId) {
            $stmt->bindValue(':user_id', $excludeUserId);
        }
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }
}
