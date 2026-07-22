<?php
/**
 * Wishlist Controller (AJAX-Enabled)
 * Manages adding and removing products from the user's personal favorites list
 */

class WishlistController extends Controller {
    private $db;

    public function __construct() {
        Session::requireLogin();
        $this->db = new Database();
    }

    // Toggle Wishlist Status (AJAX Endpoint)
    public function toggle() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['status' => false, 'message' => 'Invalid Request Method']);
        }

        $userId = $_SESSION['user_id'];
        $productId = (int)($_POST['product_id'] ?? 0);

        if ($productId <= 0) {
            $this->json(['status' => false, 'message' => 'ID produk tidak valid.']);
        }

        // Check if already in wishlist
        $this->db->query("SELECT id FROM wishlist WHERE user_id = :user_id AND product_id = :product_id");
        $this->db->bind(':user_id', $userId);
        $this->db->bind(':product_id', $productId);
        $row = $this->db->single();

        if ($row) {
            // Remove
            $this->db->query("DELETE FROM wishlist WHERE id = :id");
            $this->db->bind(':id', $row['id']);
            $this->db->execute();
            $this->json(['status' => true, 'action' => 'removed', 'message' => 'Dihapus dari wishlist.']);
        } else {
            // Add
            $this->db->query("INSERT INTO wishlist (user_id, product_id) VALUES (:user_id, :product_id)");
            $this->db->bind(':user_id', $userId);
            $this->db->bind(':product_id', $productId);
            $this->db->execute();
            $this->json(['status' => true, 'action' => 'added', 'message' => 'Ditambahkan ke wishlist!']);
        }
    }

    // Get current items in wishlist for display
    public function index() {
        $data['title'] = 'Favorit Anda (Wishlist) - FloraPremium';
        
        // Fetch products in user's wishlist
        $this->db->query("SELECT p.*, c.name as category_name 
                          FROM wishlist w 
                          JOIN products p ON w.product_id = p.id 
                          JOIN categories c ON p.category_id = c.id
                          WHERE w.user_id = :user_id");
        $this->db->bind(':user_id', $_SESSION['user_id']);
        $data['wishlist_items'] = $this->db->resultSet();
        
        $settingModel = $this->model('SettingModel');
        $data['settings'] = $settingModel->getSettings();

        $this->view('templates/header', $data);
        $this->view('user/wishlist', $data);
        $this->view('templates/footer', $data);
    }
}
