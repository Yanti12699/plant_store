<?php
/**
 * Shopping Cart AJAX Controller
 * Controls cart additions, modifications, and deletions utilizing PHP Sessions and AJAX
 */

class CartController extends Controller {
    private $productModel;

    public function __construct() {
        $this->productModel = $this->model('ProductModel');
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    // View shopping cart page
    public function index() {
        $data['title'] = 'Keranjang Belanja Anda - FloraPremium';
        $data['cart_items'] = $this->getCartDetails();
        $data['cart_total'] = $this->getCartTotal();

        $this->view('templates/header', $data);
        $this->view('cart/index', $data);
        $this->view('templates/footer', $data);
    }

    // Add item to cart (AJAX Endpoint)
    public function add() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['status' => false, 'message' => 'Invalid Request Method']);
        }

        $productId = (int)($_POST['product_id'] ?? 0);
        $qty = (int)($_POST['qty'] ?? 1);

        if ($productId <= 0 || $qty <= 0) {
            $this->json(['status' => false, 'message' => 'Produk atau kuantitas tidak valid.']);
        }

        $product = $this->productModel->getProductById($productId);
        if (!$product) {
            $this->json(['status' => false, 'message' => 'Produk tidak ditemukan.']);
        }

        if ($product['stock'] < $qty) {
            $this->json(['status' => false, 'message' => 'Stok produk tidak mencukupi. Tersedia: ' . $product['stock']]);
        }

        // Determine price (check flash sale active)
        $price = $product['price'];
        if ($product['is_flash_sale'] && $product['flash_sale_price'] !== null) {
            $price = $product['flash_sale_price'];
        }

        // Add to session cart
        if (isset($_SESSION['cart'][$productId])) {
            $newQty = $_SESSION['cart'][$productId]['qty'] + $qty;
            if ($product['stock'] < $newQty) {
                $this->json(['status' => false, 'message' => 'Batas maksimal pembelian terlampaui. Stok tersedia: ' . $product['stock']]);
            }
            $_SESSION['cart'][$productId]['qty'] = $newQty;
        } else {
            $_SESSION['cart'][$productId] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $price,
                'image_url' => $product['image_url'],
                'qty' => $qty
            ];
        }

        $cartCount = array_sum(array_column($_SESSION['cart'], 'qty'));
        $this->json(['status' => true, 'message' => 'Berhasil ditambahkan ke keranjang!', 'cart_count' => $cartCount]);
    }

    // Update cart item quantity (AJAX Endpoint)
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['status' => false, 'message' => 'Invalid Request Method']);
        }

        $productId = (int)($_POST['product_id'] ?? 0);
        $qty = (int)($_POST['qty'] ?? 0);

        if ($productId <= 0 || $qty <= 0) {
            $this->json(['status' => false, 'message' => 'Input tidak valid.']);
        }

        $product = $this->productModel->getProductById($productId);
        if (!$product || !isset($_SESSION['cart'][$productId])) {
            $this->json(['status' => false, 'message' => 'Item tidak ditemukan di keranjang.']);
        }

        if ($product['stock'] < $qty) {
            $this->json(['status' => false, 'message' => 'Stok tidak mencukupi. Tersedia: ' . $product['stock']]);
        }

        $_SESSION['cart'][$productId]['qty'] = $qty;

        $subtotal = $_SESSION['cart'][$productId]['price'] * $qty;
        $total = $this->getCartTotal();
        $cartCount = array_sum(array_column($_SESSION['cart'], 'qty'));

        $this->json([
            'status' => true, 
            'message' => 'Keranjang diperbarui.',
            'item_subtotal' => 'Rp' . number_format($subtotal, 0, ',', '.'),
            'cart_total' => 'Rp' . number_format($total, 0, ',', '.'),
            'cart_count' => $cartCount
        ]);
    }

    // Remove item from cart (AJAX Endpoint)
    public function remove() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['status' => false, 'message' => 'Invalid Request Method']);
        }

        $productId = (int)($_POST['product_id'] ?? 0);

        if (isset($_SESSION['cart'][$productId])) {
            unset($_SESSION['cart'][$productId]);
            $total = $this->getCartTotal();
            $cartCount = array_sum(array_column($_SESSION['cart'], 'qty'));

            $this->json([
                'status' => true, 
                'message' => 'Item berhasil dihapus.',
                'cart_total' => 'Rp' . number_format($total, 0, ',', '.'),
                'cart_count' => $cartCount
            ]);
        }

        $this->json(['status' => false, 'message' => 'Item tidak ditemukan.']);
    }

    // Helper: Map and verify cart details
    private function getCartDetails() {
        $details = [];
        foreach ($_SESSION['cart'] as $id => $item) {
            // Verify current database price & stock
            $product = $this->productModel->getProductById($id);
            if ($product) {
                $price = $product['price'];
                if ($product['is_flash_sale'] && $product['flash_sale_price'] !== null) {
                    $price = $product['flash_sale_price'];
                }

                $details[] = [
                    'id' => $product['id'],
                    'name' => $product['name'],
                    'price' => $price,
                    'image_url' => $product['image_url'],
                    'qty' => min($item['qty'], $product['stock']),
                    'stock' => $product['stock']
                ];
            }
        }
        return $details;
    }

    // Helper: Calculate total
    private function getCartTotal() {
        $total = 0;
        foreach ($this->getCartDetails() as $item) {
            $total += $item['price'] * $item['qty'];
        }
        return $total;
    }
}
