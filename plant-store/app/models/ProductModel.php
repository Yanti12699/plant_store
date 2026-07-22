<?php
/**
 * Product Data Model
 * Handles CRUD operations, advanced filters, pagination, and sorting for plants
 */

class ProductModel {
    private $db;
    private $table = 'products';

    public function __construct() {
        $this->db = new Database();
    }

    // Get all products with category names
    public function getAllProducts($limit = null, $offset = null, $search = '', $category_id = '', $sort = '', $price_min = '', $price_max = '') {
        $sql = "SELECT p.*, c.name AS category_name 
                FROM " . $this->table . " p 
                JOIN categories c ON p.category_id = c.id";
        
        $conditions = [];
        $params = [];

        if (!empty($search)) {
            $conditions[] = "(p.name LIKE :search OR p.description LIKE :search)";
            $params[':search'] = '%' . $search . '%';
        }

        if (!empty($category_id)) {
            $conditions[] = "p.category_id = :category_id";
            $params[':category_id'] = $category_id;
        }

        if ($price_min !== '') {
            $conditions[] = "p.price >= :price_min";
            $params[':price_min'] = $price_min;
        }

        if ($price_max !== '') {
            $conditions[] = "p.price <= :price_max";
            $params[':price_max'] = $price_max;
        }

        if (count($conditions) > 0) {
            $sql .= " WHERE " . implode(' AND ', $conditions);
        }

        // Sorting
        switch ($sort) {
            case 'price_asc':
                $sql .= " ORDER BY p.price ASC";
                break;
            case 'price_desc':
                $sql .= " ORDER BY p.price DESC";
                break;
            case 'best':
                $sql .= " ORDER BY p.is_best_seller DESC, p.created_at DESC";
                break;
            case 'oldest':
                $sql .= " ORDER BY p.id ASC";
                break;
            default:
                $sql .= " ORDER BY p.created_at DESC";
        }

        if ($limit !== null && $offset !== null) {
            $sql .= " LIMIT :limit OFFSET :offset";
        }

        $this->db->query($sql);

        // Bind variables
        foreach ($params as $param => $value) {
            $this->db->bind($param, $value);
        }

        if ($limit !== null && $offset !== null) {
            $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);
            $this->db->bind(':offset', (int)$offset, PDO::PARAM_INT);
        }

        return $this->db->resultSet();
    }

    // Get count of filtered products (for pagination)
    public function getProductsCount($search = '', $category_id = '', $price_min = '', $price_max = '') {
        $sql = "SELECT COUNT(*) as total FROM " . $this->table . " p";
        
        $conditions = [];
        $params = [];

        if (!empty($search)) {
            $conditions[] = "(p.name LIKE :search OR p.description LIKE :search)";
            $params[':search'] = '%' . $search . '%';
        }

        if (!empty($category_id)) {
            $conditions[] = "p.category_id = :category_id";
            $params[':category_id'] = $category_id;
        }

        if ($price_min !== '') {
            $conditions[] = "p.price >= :price_min";
            $params[':price_min'] = $price_min;
        }

        if ($price_max !== '') {
            $conditions[] = "p.price <= :price_max";
            $params[':price_max'] = $price_max;
        }

        if (count($conditions) > 0) {
            $sql .= " WHERE " . implode(' AND ', $conditions);
        }

        $this->db->query($sql);

        foreach ($params as $param => $value) {
            $this->db->bind($param, $value);
        }

        $row = $this->db->single();
        return $row['total'];
    }

    // Get single product by ID
    public function getProductById($id) {
        $this->db->query("SELECT p.*, c.name as category_name 
                          FROM " . $this->table . " p 
                          JOIN categories c ON p.category_id = c.id 
                          WHERE p.id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Get single product by Slug
    public function getProductBySlug($slug) {
        $this->db->query("SELECT p.*, c.name as category_name 
                          FROM " . $this->table . " p 
                          JOIN categories c ON p.category_id = c.id 
                          WHERE p.slug = :slug");
        $this->db->bind(':slug', $slug);
        return $this->db->single();
    }

    // Get Best Selling / Featured Products
    public function getBestSellers($limit = 4) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE is_best_seller = 1 LIMIT :limit");
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }

    // Get Flash Sale Products
    public function getFlashSales() {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE is_flash_sale = 1 AND stock > 0");
        return $this->db->resultSet();
    }

    // Add a new product
    public function addProduct($data) {
        $sql = "INSERT INTO " . $this->table . " 
                (category_id, name, slug, price, description, care_instructions, image_url, stock, is_flash_sale, flash_sale_price, is_best_seller, is_premium) 
                VALUES 
                (:category_id, :name, :slug, :price, :description, :care_instructions, :image_url, :stock, :is_flash_sale, :flash_sale_price, :is_best_seller, :is_premium)";
        
        $this->db->query($sql);
        $this->db->bind(':category_id', $data['category_id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':slug', $data['slug']);
        $this->db->bind(':price', $data['price']);
        $this->db->bind(':description', $data['description']);
        $this->db->bind(':care_instructions', $data['care_instructions']);
        $this->db->bind(':image_url', $data['image_url']);
        $this->db->bind(':stock', $data['stock']);
        $this->db->bind(':is_flash_sale', $data['is_flash_sale']);
        $this->db->bind(':flash_sale_price', $data['flash_sale_price']);
        $this->db->bind(':is_best_seller', $data['is_best_seller']);
        $this->db->bind(':is_premium', $data['is_premium']);

        return $this->db->execute();
    }

    // Update product
    public function updateProduct($id, $data) {
        $sql = "UPDATE " . $this->table . " SET 
                category_id = :category_id,
                name = :name,
                slug = :slug,
                price = :price,
                description = :description,
                care_instructions = :care_instructions,
                image_url = :image_url,
                stock = :stock,
                is_flash_sale = :is_flash_sale,
                flash_sale_price = :flash_sale_price,
                is_best_seller = :is_best_seller,
                is_premium = :is_premium
                WHERE id = :id";
        
        $this->db->query($sql);
        $this->db->bind(':id', $id);
        $this->db->bind(':category_id', $data['category_id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':slug', $data['slug']);
        $this->db->bind(':price', $data['price']);
        $this->db->bind(':description', $data['description']);
        $this->db->bind(':care_instructions', $data['care_instructions']);
        $this->db->bind(':image_url', $data['image_url']);
        $this->db->bind(':stock', $data['stock']);
        $this->db->bind(':is_flash_sale', $data['is_flash_sale']);
        $this->db->bind(':flash_sale_price', $data['flash_sale_price']);
        $this->db->bind(':is_best_seller', $data['is_best_seller']);
        $this->db->bind(':is_premium', $data['is_premium']);

        return $this->db->execute();
    }

    // Update product stock directly
    public function reduceStock($id, $quantity) {
        $this->db->query("UPDATE " . $this->table . " SET stock = stock - :qty WHERE id = :id AND stock >= :qty");
        $this->db->bind(':id', $id);
        $this->db->bind(':qty', $quantity);
        return $this->db->execute();
    }

    // Delete a product
    public function deleteProduct($id) {
        $this->db->query("DELETE FROM " . $this->table . " WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
