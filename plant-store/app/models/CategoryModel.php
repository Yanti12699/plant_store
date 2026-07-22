<?php
/**
 * Category Data Model
 * Handles database operations for Categories
 */

class CategoryModel {
    private $db;
    private $table = 'categories';

    public function __construct() {
        $this->db = new Database();
    }

    // Get all categories
    public function getAllCategories() {
        $this->db->query("SELECT * FROM " . $this->table . " ORDER BY name ASC");
        return $this->db->resultSet();
    }

    // Get single category by ID
    public function getCategoryById($id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Get single category by Slug
    public function getCategoryBySlug($slug) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE slug = :slug");
        $this->db->bind(':slug', $slug);
        return $this->db->single();
    }

    // Add category
    public function addCategory($data) {
        $this->db->query("INSERT INTO " . $this->table . " (name, slug, description) VALUES (:name, :slug, :description)");
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':slug', $data['slug']);
        $this->db->bind(':description', $data['description']);
        return $this->db->execute();
    }

    // Update category
    public function updateCategory($id, $data) {
        $this->db->query("UPDATE " . $this->table . " SET name = :name, slug = :slug, description = :description WHERE id = :id");
        $this->db->bind(':id', $id);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':slug', $data['slug']);
        $this->db->bind(':description', $data['description']);
        return $this->db->execute();
    }

    // Delete category
    public function deleteCategory($id) {
        $this->db->query("DELETE FROM " . $this->table . " WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
