<?php

namespace app\Models;

use app\Core\Model;

class Category extends Model
{
    public function all()
    {
        $stmt = $this->db->query("SELECT * FROM categories ORDER BY name ASC");
        return $stmt->fetchAll();
    }

    public function getHierarchical()
    {
        // Simple hierarchy: parents first, then children
        $stmt = $this->db->query("SELECT c.*, 
            (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) as products_count 
            FROM categories c ORDER BY parent_id IS NOT NULL, name ASC");
        $all = $stmt->fetchAll();

        $parents = array_values(array_filter($all, function ($c) {
            return empty($c['parent_id']);
        }));
        $children = array_values(array_filter($all, function ($c) {
            return !empty($c['parent_id']);
        }));

        foreach ($parents as &$parent) {
            $parent['children'] = array_values(array_filter($children, function ($c) use ($parent) {
                return $c['parent_id'] == $parent['id'];
            }));
            $parent['hasChildren'] = count($parent['children']) > 0;
        }

        return $parents;
    }

    public function create($data)
    {
        $sql = "INSERT INTO categories (name, slug, description, parent_id, status) 
                VALUES (:name, :slug, :description, :parent_id, :status)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':name' => $data['name'],
            ':slug' => $data['slug'] ?? null,
            ':description' => $data['description'] ?? null,
            ':parent_id' => !empty($data['parent_id']) ? $data['parent_id'] : null,
            ':status' => $data['status'] ?? 'Activo'
        ]);
        return $this->db->lastInsertId();
    }

    public function find($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function update($id, $data)
    {
        $sql = "UPDATE categories SET 
                name = :name, 
                slug = :slug, 
                description = :description, 
                parent_id = :parent_id, 
                status = :status 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':name' => $data['name'],
            ':slug' => $data['slug'] ?? null,
            ':description' => $data['description'] ?? null,
            ':parent_id' => !empty($data['parent_id']) ? $data['parent_id'] : null,
            ':status' => $data['status'] ?? 'Activo'
        ]);
    }

    public function delete($id)
    {
        // Option 1: Hard delete (be careful with cascading)
        // Option 2: Soft delete / Deactivate (as seen in reference)
        // I'll implement soft delete (status = 'Inactivo') as the reference suggested deactivating.
        $stmt = $this->db->prepare("UPDATE categories SET status = 'Inactivo' WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
