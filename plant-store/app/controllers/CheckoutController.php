<?php
/**
 * Checkout Process Controller
 * Orchestrates delivery info, automated shipping costs, vouchers, and order fulfillment
 */

class CheckoutController extends Controller {
    private $productModel;
    private $orderModel;
    private $voucherModel;
    private $settingModel;

    public function __construct() {
        Session::requireLogin();
        $this->productModel = $this->model('ProductModel');
        $this->orderModel = $this->model('OrderModel');
        $this->voucherModel = $this->model('VoucherModel');
        $this->settingModel = $this->model('SettingModel');
    }

    // Render Checkout Page
    public function index() {
        if (empty($_SESSION['cart'])) {
            Flasher::setFlash('Keranjang belanja Anda kosong.', 'warning', 'Perhatian');
            header('Location: ' . BASEURL . '/cart');
            exit;
        }

        $data['title'] = 'Proses Checkout Premium - FloraPremium';
        $data['settings'] = $this->settingModel->getSettings();
        $data['cart_items'] = $_SESSION['cart'];
        
        // Calculate Subtotal
        $subtotal = 0;
        foreach ($_SESSION['cart'] as $item) {
            $subtotal += $item['price'] * $item['qty'];
        }
        $data['subtotal'] = $subtotal;
        $data['shipping_cost'] = $data['settings']['shipping_cost_flat'];

        $this->view('templates/header', $data);
        $this->view('checkout/index', $data);
        $this->view('templates/footer', $data);
    }

    // Apply Voucher (AJAX Endpoint)
    public function applyVoucher() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['status' => false, 'message' => 'Invalid Request Method']);
        }

        $code = $this->sanitize($_POST['code'] ?? '');
        $subtotal = (float)($_POST['subtotal'] ?? 0);

        if (empty($code)) {
            $this->json(['status' => false, 'message' => 'Masukkan kode voucher terlebih dahulu.']);
        }

        $result = $this->voucherModel->checkVoucher($code, $subtotal);
        $this->json($result);
    }

    // Process Purchase Submission (Form Submit)
    public function submit() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASEURL . '/checkout');
            exit;
        }

        $this->validateCSRF();

        if (empty($_SESSION['cart'])) {
            Flasher::setFlash('Sesi keranjang kosong, silakan pilih produk.', 'warning', 'Gagal');
            header('Location: ' . BASEURL . '/home');
            exit;
        }

        $settings = $this->settingModel->getSettings();

        // Retrieve and Sanitize Form Inputs
        $recipient_name = $this->sanitize($_POST['recipient_name']);
        $recipient_phone = $this->sanitize($_POST['recipient_phone']);
        $shipping_city = $this->sanitize($_POST['shipping_city']);
        $shipping_address = $this->sanitize($_POST['shipping_address']);
        $courier = $this->sanitize($_POST['courier']);
        $payment_method = $this->sanitize($_POST['payment_method']);
        $voucher_code = $this->sanitize($_POST['voucher_code'] ?? '');

        // Validation
        if (empty($recipient_name) || empty($recipient_phone) || empty($shipping_city) || empty($shipping_address) || empty($courier) || empty($payment_method)) {
            Flasher::setFlash('Semua kolom alamat dan metode pembayaran wajib diisi.', 'warning', 'Formulir Belum Lengkap');
            header('Location: ' . BASEURL . '/checkout');
            exit;
        }

        // Calculate checkout pricing
        $subtotal = 0;
        foreach ($_SESSION['cart'] as $item) {
            $subtotal += $item['price'] * $item['qty'];
            
            // Re-validate stock limits
            $prod = $this->productModel->getProductById($item['id']);
            if ($prod['stock'] < $item['qty']) {
                Flasher::setFlash('Maaf, stok ' . $item['name'] . ' tidak mencukupi untuk pesanan Anda.', 'error', 'Stok Habis');
                header('Location: ' . BASEURL . '/cart');
                exit;
            }
        }

        // Flat Shipping rates
        $shipping_cost = $settings['shipping_cost_flat'];

        // Process voucher discount if present
        $discount_amount = 0.00;
        if (!empty($voucher_code)) {
            $checkVoucher = $this->voucherModel->checkVoucher($voucher_code, $subtotal);
            if ($checkVoucher['status']) {
                $discount_amount = $checkVoucher['discount_amount'];
            }
        }

        $total_payment = ($subtotal + $shipping_cost) - $discount_amount;

        // Create Order Code (Unique invoice id)
        $order_code = 'INV' . date('Ymd') . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);

        // Prep Order parameters
        $orderData = [
            'order_code' => $order_code,
            'user_id' => $_SESSION['user_id'],
            'recipient_name' => $recipient_name,
            'recipient_phone' => $recipient_phone,
            'shipping_address' => $shipping_address,
            'shipping_city' => $shipping_city,
            'courier' => $courier,
            'shipping_cost' => $shipping_cost,
            'discount_amount' => $discount_amount,
            'subtotal' => $subtotal,
            'total_payment' => $total_payment,
            'payment_method' => $payment_method,
            'payment_status' => ($payment_method === 'COD') ? 'pending' : 'pending' // Pending for transfer, wait verification
        ];

        // Save order via Transaction Model
        $orderId = $this->orderModel->createOrder($orderData, $_SESSION['cart']);

        if ($orderId) {
            // Clear checkout cart
            $_SESSION['cart'] = [];
            
            // Store order code in session for success landing page reference
            $_SESSION['last_order_code'] = $order_code;
            
            header('Location: ' . BASEURL . '/checkout/success');
            exit;
        } else {
            Flasher::setFlash('Sistem gagal memproses order Anda. Silakan hubungi kami.', 'error', 'Error Sistem');
            header('Location: ' . BASEURL . '/checkout');
            exit;
        }
    }

    // Render Order Success Landing Page
    public function success() {
        if (!isset($_SESSION['last_order_code'])) {
            header('Location: ' . BASEURL . '/home');
            exit;
        }

        $orderCode = $_SESSION['last_order_code'];
        unset($_SESSION['last_order_code']); // Clear variable

        $data['title'] = 'Pesanan Berhasil Dipesan!';
        $data['order'] = $this->orderModel->getOrderByCode($orderCode);
        $data['settings'] = $this->settingModel->getSettings();

        $this->view('templates/header', $data);
        $this->view('checkout/success', $data);
        $this->view('templates/footer', $data);
    }
}
