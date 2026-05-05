<?php

namespace app\Models;

use app\Core\Model;

class Brand extends Model
{
    public function all()
    {
        $sql = "SELECT b.*, 
                (SELECT COUNT(*) FROM products p WHERE p.brand_id = b.id) as products_count 
                FROM brands b ORDER BY b.name ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function find($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM brands WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function create($data)
    {
        $sql = "INSERT INTO brands (name, slug, description, website, status, logo) 
                VALUES (:name, :slug, :description, :website, :status, :logo)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':name' => $data['name'],
            ':slug' => $data['slug'] ?? null,
            ':description' => $data['description'] ?? null,
            ':website' => $data['website'] ?? null,
            ':status' => $data['status'] ?? 'Activo',
            ':logo' => $data['logo'] ?? null
        ]);
        return $this->db->lastInsertId();
    }

    public function update($id, $data)
    {
        $sql = "UPDATE brands SET 
                name = :name, 
                slug = :slug, 
                description = :description, 
                website = :website, 
                status = :status, 
                logo = :logo 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':name' => $data['name'],
            ':slug' => $data['slug'] ?? null,
            ':description' => $data['description'] ?? null,
            ':website' => $data['website'] ?? null,
            ':status' => $data['status'] ?? 'Activo',
            ':logo' => $data['logo'] ?? null
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM brands WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
