<?php

namespace app\Models;

use app\Core\Model;
use PDO;

class Product extends Model
{
    const UNITS = [
        'NIU' => 'Unidades',
        'KG' => 'Kilogramos',
        'GR' => 'Gramos',
        'LT' => 'Litros',
        'ML' => 'Mililitros',
        'MT' => 'Metros',
        'CM' => 'Centímetros',
        'CJ' => 'Caja',
        'PK' => 'Paquete'
    ];

    const TAX_TYPES = [
        '10' => 'Gravado - Operación Onerosa',
        '20' => 'Exonerado - Operación Onerosa',
        '30' => 'Inafecto - Operación Onerosa',
        '40' => 'Exportación'
    ];

    public function all($branchId = null)
    {
        $sql = "SELECT p.*, c.name as category_name,
                       COALESCE((SELECT SUM(stock) FROM product_stock WHERE product_id = p.id), 0) as current_stock,
                       COALESCE((SELECT price_regular FROM product_stock WHERE product_id = p.id AND price_regular > 0 LIMIT 1), 0) as sale_price
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE 1=1";
        
        if ($branchId) {
            $sql .= " AND EXISTS (SELECT 1 FROM product_stock WHERE product_id = p.id AND branch_id = :branch_id)";
        }

        $sql .= " ORDER BY p.name ASC";
        
        $stmt = $this->db->prepare($sql);
        if ($branchId) {
            $stmt->execute([':branch_id' => $branchId]);
        } else {
            $stmt->execute();
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT p.*, c.name as category_name, b.name as brand_name 
                                    FROM products p 
                                    LEFT JOIN categories c ON p.category_id = c.id 
                                    LEFT JOIN brands b ON p.brand_id = b.id 
                                    WHERE p.id = ?");
        $stmt->execute([$id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($product) {
            $stockData = $this->getStockByBranch($id);
            $prices = [];
            foreach ($stockData as $s) {
                $prices[$s['branch_id']] = [
                    'branch_id' => $s['branch_id'],
                    'branch_name' => $s['branch_name'],
                    'cost' => $s['cost'] ?? 0,
                    'price_regular' => $s['price_regular'] ?? 0,
                    'price_offer' => $s['price_offer'] ?? 0,
                    'stock' => $s['stock'] ?? 0,
                    // Compatibilidad con vistas que usan nombres antiguos
                    'regular' => $s['price_regular'] ?? 0,
                    'offer' => $s['price_offer'] ?? 0
                ];
            }
            $product['prices'] = $prices;
            $product['stock'] = $stockData; // Mantener para compatibilidad
        }

        return $product;
    }

    public function getStockByBranch($productId)
    {
        $stmt = $this->db->prepare("SELECT s.*, b.name as branch_name 
                                    FROM product_stock s 
                                    JOIN branches b ON s.branch_id = b.id 
                                    WHERE s.product_id = ?");
        $stmt->execute([$productId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $sql = "INSERT INTO products (name, sku, barcode, description, category_id, brand_id, unit, 
                tax_type_id, is_visible, is_featured, min_stock, image, image_secondary, status) 
                VALUES (:name, :sku, :barcode, :description, :category_id, :brand_id, :unit, 
                :tax_type_id, :is_visible, :is_featured, :min_stock, :image, :image_secondary, :status)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':name' => $data['name'],
            ':sku' => $data['sku'] ?? null,
            ':barcode' => $data['barcode'] ?? null,
            ':description' => $data['description'] ?? null,
            ':category_id' => $data['category_id'] ?? null,
            ':brand_id' => $data['brand_id'] ?? null,
            ':unit' => $data['unit'] ?? 'NIU',
            ':tax_type_id' => $data['tax_type_id'] ?? '10',
            ':is_visible' => $data['is_visible'] ?? 1,
            ':is_featured' => $data['is_featured'] ?? 0,
            ':min_stock' => $data['min_stock'] ?? 0,
            ':image' => $data['image'] ?? null,
            ':image_secondary' => $data['image_secondary'] ?? null,
            ':status' => $data['status'] ?? 'Activo'
        ]);

        $productId = $this->db->lastInsertId();

        // Save prices/stock per branch
        if (isset($data['prices']) && is_array($data['prices'])) {
            foreach ($data['prices'] as $branchId => $priceData) {
                $this->updateBranchPriceStock($productId, $branchId, $priceData);
            }
        }

        return $productId;
    }

    public function update($id, $data)
    {
        $sql = "UPDATE products SET 
                name = :name, sku = :sku, barcode = :barcode, description = :description, 
                category_id = :category_id, brand_id = :brand_id, unit = :unit, 
                tax_type_id = :tax_type_id, is_visible = :is_visible, is_featured = :is_featured, 
                min_stock = :min_stock, status = :status";

        if (isset($data['image'])) $sql .= ", image = :image";
        if (isset($data['image_secondary'])) $sql .= ", image_secondary = :image_secondary";

        $sql .= " WHERE id = :id";

        $params = [
            ':id' => $id,
            ':name' => $data['name'],
            ':sku' => $data['sku'] ?? null,
            ':barcode' => $data['barcode'] ?? null,
            ':description' => $data['description'] ?? null,
            ':category_id' => $data['category_id'] ?? null,
            ':brand_id' => $data['brand_id'] ?? null,
            ':unit' => $data['unit'] ?? 'NIU',
            ':tax_type_id' => $data['tax_type_id'] ?? '10',
            ':is_visible' => $data['is_visible'] ?? 1,
            ':is_featured' => $data['is_featured'] ?? 0,
            ':min_stock' => $data['min_stock'] ?? 0,
            ':status' => $data['status'] ?? 'Activo'
        ];

        if (isset($data['image'])) $params[':image'] = $data['image'];
        if (isset($data['image_secondary'])) $params[':image_secondary'] = $data['image_secondary'];

        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute($params);

        // Update prices/stock per branch
        if (isset($data['prices']) && is_array($data['prices'])) {
            foreach ($data['prices'] as $branchId => $priceData) {
                $this->updateBranchPriceStock($id, $branchId, $priceData);
            }
        }

        return $result;
    }

    private function updateBranchPriceStock($productId, $branchId, $data)
    {
        // Check if exists
        $stmt = $this->db->prepare("SELECT 1 FROM product_stock WHERE product_id = ? AND branch_id = ?");
        $stmt->execute([$productId, $branchId]);
        $exists = $stmt->fetchColumn();

        if ($exists) {
            $sql = "UPDATE product_stock SET 
                    price_regular = :price_regular, price_offer = :price_offer, 
                    stock = :stock, cost = :cost 
                    WHERE product_id = :p_id AND branch_id = :b_id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':p_id' => $productId,
                ':b_id' => $branchId,
                ':price_regular' => $data['price_regular'] ?? 0,
                ':price_offer' => $data['price_offer'] ?? 0,
                ':stock' => $data['stock'] ?? 0,
                ':cost' => $data['cost'] ?? 0
            ]);
        } else {
            $sql = "INSERT INTO product_stock (product_id, branch_id, price_regular, price_offer, 
                    stock, cost) 
                    VALUES (:product_id, :branch_id, :price_regular, :price_offer, 
                    :stock, :cost)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':product_id' => $productId,
                ':branch_id' => $branchId,
                ':price_regular' => $data['price_regular'] ?? 0,
                ':price_offer' => $data['price_offer'] ?? 0,
                ':stock' => $data['stock'] ?? 0,
                ':cost' => $data['cost'] ?? 0
            ]);
        }
    }

    public function delete($id)
    {
        // Check for dependencies before deleting (optional but recommended)
        $this->db->prepare("DELETE FROM product_stock WHERE product_id = ?")->execute([$id]);
        $stmt = $this->db->prepare("DELETE FROM products WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function updateStatus($id)
    {
        $stmt = $this->db->prepare("UPDATE products SET status = CASE WHEN status = 'Activo' THEN 'Inactivo' ELSE 'Activo' END WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getMetrics($branchId = null)
    {
        $metrics = [];
        $joinType = $branchId ? "JOIN" : "LEFT JOIN";
        $branchCond = $branchId ? " AND s.branch_id = :b_id" : " AND s.branch_id = 1";
        $params = $branchId ? [':b_id' => $branchId] : [];

        // Total products
        $stmt = $this->db->prepare("SELECT COUNT(DISTINCT p.id) FROM products p $joinType product_stock s ON p.id = s.product_id" . $branchCond);
        $stmt->execute($params);
        $metrics['total'] = $stmt->fetchColumn();

        // Visible products
        $stmt = $this->db->prepare("SELECT COUNT(DISTINCT p.id) FROM products p JOIN product_stock s ON p.id = s.product_id WHERE p.is_visible = 1" . ($branchId ? " AND s.branch_id = :b_id" : ""));
        $stmt->execute($params);
        $metrics['visible'] = $stmt->fetchColumn();

        // Total products
        $stmt = $this->db->prepare("SELECT COUNT(DISTINCT p.id) FROM products p " . ($branchId ? "JOIN product_stock s ON p.id = s.product_id WHERE s.branch_id = :b_id" : ""));
        $stmt->execute($params);
        $metrics['total'] = $stmt->fetchColumn();

        // Featured products
        $stmt = $this->db->prepare("SELECT COUNT(DISTINCT p.id) FROM products p JOIN product_stock s ON p.id = s.product_id WHERE p.is_featured = 1" . ($branchId ? " AND s.branch_id = :b_id" : ""));
        $stmt->execute($params);
        $metrics['featured'] = $stmt->fetchColumn();

        // Low stock products
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM (
                                    SELECT p.id FROM products p 
                                    JOIN product_stock s ON p.id = s.product_id" . ($branchId ? " WHERE s.branch_id = :b_id" : "") . "
                                    GROUP BY p.id, p.min_stock
                                    HAVING SUM(s.stock) <= p.min_stock
                                   ) as low_stock_items");
        $stmt->execute($params);
        $metrics['low_stock'] = $stmt->fetchColumn();

        return $metrics;
    }

    public function getAllPaginated($filters = [], $offset = 0, $limit = 10, $branchId = null)
    {
        $sql = "SELECT p.*, c.name as category_name, 
                       COALESCE((SELECT SUM(stock) FROM product_stock WHERE product_id = p.id " . ($branchId ? " AND branch_id = :branch_id" : "") . "), 0) as current_stock,
                       COALESCE((SELECT price_regular FROM product_stock WHERE product_id = p.id " . ($branchId ? " AND branch_id = :branch_id" : "") . " AND price_regular > 0 LIMIT 1), 0) as sale_price
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE 1=1";
        $params = $branchId ? [':branch_id' => $branchId] : [];

        if (!empty($filters['search'])) {
            $sql .= " AND (p.name LIKE :search OR p.sku LIKE :search OR p.barcode LIKE :search)";
            $params[':search'] = "%" . $filters['search'] . "%";
        }

        if (!empty($filters['category']) && $filters['category'] !== 'Todas') {
            $sql .= " AND c.name = :category";
            $params[':category'] = $filters['category'];
        }

        $sql .= " ORDER BY p.name ASC LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit', (int)$limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, \PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAllWithFilters($filters = [], $branchId = null)
    {
        $sql = "SELECT COUNT(*) FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE 1=1";
        $params = $branchId ? [':branch_id' => $branchId] : [];

        if ($branchId) {
            $sql .= " AND EXISTS (SELECT 1 FROM product_stock WHERE product_id = p.id AND branch_id = :branch_id)";
        }

        if (!empty($filters['search'])) {
            $sql .= " AND (p.name LIKE :search OR p.sku LIKE :search OR p.barcode LIKE :search)";
            $params[':search'] = "%" . $filters['search'] . "%";
        }

        if (!empty($filters['category']) && $filters['category'] !== 'Todas') {
            $sql .= " AND c.name = :category";
            $params[':category'] = $filters['category'];
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }

    public function search($query, $branchId = null)
    {
        $sql = "SELECT p.*, c.name as category_name, 
                       COALESCE((SELECT SUM(stock) FROM product_stock WHERE product_id = p.id " . ($branchId ? " AND branch_id = :branch_id" : "") . "), 0) as stock,
                       COALESCE((SELECT price_regular FROM product_stock WHERE product_id = p.id " . ($branchId ? " AND branch_id = :branch_id" : "") . " AND price_regular > 0 LIMIT 1), 0) as sale_price
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE (p.name LIKE :q OR p.sku LIKE :q OR p.barcode LIKE :q)";
        
        if ($branchId) {
            $sql .= " AND EXISTS (SELECT 1 FROM product_stock WHERE product_id = p.id AND branch_id = :branch_id)";
        }

        $sql .= " ORDER BY p.name ASC LIMIT 10";

        $stmt = $this->db->prepare($sql);
        $params = [':q' => "%$query%"];
        if ($branchId) $params[':branch_id'] = $branchId;
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function searchWithStock($query, $branchId)
    {
        $branchId = !empty($branchId) ? $branchId : 1;
        $sql = "SELECT p.*, 
                       COALESCE(s.stock, 0) as stock,
                       COALESCE(s.price_regular, 0) as sale_price
                FROM products p 
                LEFT JOIN product_stock s ON p.id = s.product_id AND s.branch_id = :branch_id
                WHERE (p.name LIKE :q OR p.sku LIKE :q OR p.barcode LIKE :q)
                AND p.status = 'Activo'
                LIMIT 15";
 
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':q' => "%$query%", ':branch_id' => $branchId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addComplement($productId, $complementId)
    {
        // Check if already exists
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM product_complements WHERE product_id = ? AND complement_id = ?");
        $stmt->execute([$productId, $complementId]);
        if ($stmt->fetchColumn() > 0) return false;

        $stmt = $this->db->prepare("INSERT INTO product_complements (product_id, complement_id) VALUES (?, ?)");
        return $stmt->execute([$productId, $complementId]);
    }

    public function removeComplement($productId, $complementId)
    {
        $stmt = $this->db->prepare("DELETE FROM product_complements WHERE product_id = ? AND complement_id = ?");
        return $stmt->execute([$productId, $complementId]);
    }

    public function getComplements($productId)
    {
        $sql = "SELECT p.*, c.name as category_name, s.stock, s.price_regular
                FROM product_complements pc
                JOIN products p ON pc.complement_id = p.id
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN product_stock s ON p.id = s.product_id AND s.branch_id = 1
                WHERE pc.product_id = ?
                ORDER BY pc.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$productId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
