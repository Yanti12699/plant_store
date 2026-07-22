<?php
/**
 * Article/Blog Data Model
 * Manages botanical resources, plant-care articles, slugs, authors, and publish states
 */

class ArticleModel {
    private $db;
    private $table = 'articles';

    public function __construct() {
        $this->db = new Database();
    }

    // Get published articles
    public function getPublishedArticles($limit = null) {
        $sql = "SELECT * FROM " . $this->table . " WHERE is_published = 1 ORDER BY created_at DESC";
        if ($limit !== null) {
            $sql .= " LIMIT :limit";
        }
        $this->db->query($sql);
        if ($limit !== null) {
            $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        }
        return $this->db->resultSet();
    }

    // Get all articles (for admin)
    public function getAllArticles() {
        $this->db->query("SELECT * FROM " . $this->table . " ORDER BY created_at DESC");
        return $this->db->resultSet();
    }

    // Get single article by ID
    public function getArticleById($id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Get single article by Slug
    public function getArticleBySlug($slug) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE slug = :slug AND is_published = 1");
        $this->db->bind(':slug', $slug);
        return $this->db->single();
    }

    // Add article
    public function addArticle($data) {
        $this->db->query("INSERT INTO " . $this->table . " (title, slug, content, image_url, author, is_published) VALUES (:title, :slug, :content, :image_url, :author, :is_published)");
        $this->db->bind(':title', $data['title']);
        $this->db->bind(':slug', $data['slug']);
        $this->db->bind(':content', $data['content']);
        $this->db->bind(':image_url', $data['image_url']);
        $this->db->bind(':author', $data['author']);
        $this->db->bind(':is_published', $data['is_published']);
        return $this->db->execute();
    }

    // Update article
    public function updateArticle($id, $data) {
        $this->db->query("UPDATE " . $this->table . " SET title = :title, slug = :slug, content = :content, image_url = :image_url, author = :author, is_published = :is_published WHERE id = :id");
        $this->db->bind(':id', $id);
        $this->db->bind(':title', $data['title']);
        $this->db->bind(':slug', $data['slug']);
        $this->db->bind(':content', $data['content']);
        $this->db->bind(':image_url', $data['image_url']);
        $this->db->bind(':author', $data['author']);
        $this->db->bind(':is_published', $data['is_published']);
        return $this->db->execute();
    }

    // Delete article
    public function deleteArticle($id) {
        $this->db->query("DELETE FROM " . $this->table . " WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
