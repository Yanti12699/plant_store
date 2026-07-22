<?php
/**
 * User Member Dashboard Controller
 * Manages order histories, profile updates, shipment tracking, and invoice exports
 */

class UserController extends Controller {
    private $userModel;
    private $orderModel;
    private $settingModel;

    public function __construct() {
        Session::requireLogin();
        $this->userModel = $this->model('UserModel');
        $this->orderModel = $this->model('OrderModel');
        $this->settingModel = $this->model('SettingModel');
    }

    // Member main dashboard landing
    public function index() {
        $user = $this->userModel->getUserById($_SESSION['user_id']);
        $orders = $this->orderModel->getOrdersByUserId($_SESSION['user_id']);

        $data['title'] = 'Dashboard Profil - FloraPremium';
        $data['user'] = $user;
        $data['orders'] = $orders;
        $data['settings'] = $this->settingModel->getSettings();

        $this->view('templates/header', $data);
        $this->view('user/dashboard', $data);
        $this->view('templates/footer', $data);
    }

    // Process Profile Info update
    public function updateProfile() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASEURL . '/user');
            exit;
        }

        $this->validateCSRF();

        $profileData = [
            'full_name' => $this->sanitize($_POST['full_name']),
            'email' => strtolower($this->sanitize($_POST['email'])),
            'phone' => $this->sanitize($_POST['phone']),
            'address' => $this->sanitize($_POST['address'])
        ];

        if (empty($profileData['full_name']) || empty($profileData['email'])) {
            Flasher::setFlash('Nama lengkap dan Email wajib diisi.', 'warning', 'Pembaruan Gagal');
        } else {
            if ($this->userModel->updateProfile($_SESSION['user_id'], $profileData)) {
                $_SESSION['full_name'] = $profileData['full_name']; // Update session name
                Flasher::setFlash('Profil Anda berhasil diperbarui!', 'success', 'Berhasil');
            } else {
                Flasher::setFlash('Gagal memperbarui profil. Silakan coba lagi.', 'error', 'Error');
            }
        }

        header('Location: ' . BASEURL . '/user');
        exit;
    }

    // Process Password revision
    public function changePassword() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASEURL . '/user');
            exit;
        }

        $this->validateCSRF();

        $current_pass = $_POST['current_password'];
        $new_pass = $_POST['new_password'];
        $confirm_pass = $_POST['confirm_password'];

        $user = $this->userModel->getUserById($_SESSION['user_id']);

        if (empty($current_pass) || empty($new_pass) || empty($confirm_pass)) {
            Flasher::setFlash('Semua kolom password wajib diisi.', 'warning', 'Input Kosong');
        } elseif (!password_verify($current_pass, $user['password'])) {
            Flasher::setFlash('Password saat ini tidak cocok.', 'error', 'Sandi Salah');
        } elseif (strlen($new_pass) < 6) {
            Flasher::setFlash('Password baru minimal 6 karakter.', 'warning', 'Sandi Terlalu Pendek');
        } elseif ($new_pass !== $confirm_pass) {
            Flasher::setFlash('Konfirmasi password tidak cocok.', 'warning', 'Sandi Berbeda');
        } else {
            if ($this->userModel->updatePassword($_SESSION['user_id'], $new_pass)) {
                Flasher::setFlash('Password Anda berhasil diubah!', 'success', 'Sandi Diperbarui');
            } else {
                Flasher::setFlash('Gagal mengubah password.', 'error', 'Error');
            }
        }

        header('Location: ' . BASEURL . '/user');
        exit;
    }

    // Order Tracking page
    public function track($code) {
        $order = $this->orderModel->getOrderByCode($code);
        if (!$order || $order['user_id'] !== $_SESSION['user_id']) {
            Flasher::setFlash('Pesanan tidak ditemukan atau akses dilarang.', 'error', 'Error');
            header('Location: ' . BASEURL . '/user');
            exit;
        }

        $data['title'] = 'Lacak Pengiriman - ' . $code;
        $data['order'] = $order;
        $data['items'] = $this->orderModel->getOrderItems($order['id']);
        $data['settings'] = $this->settingModel->getSettings();

        $this->view('templates/header', $data);
        $this->view('user/track', $data);
        $this->view('templates/footer', $data);
    }

    // Invoice View and Print (Integrates with PDF layout)
    public function invoice($code) {
        $order = $this->orderModel->getOrderByCode($code);
        
        // Allow both user self-view and admin viewing
        if (!$order) {
            Flasher::setFlash('Pesanan tidak ditemukan.', 'error', 'Error 404');
            header('Location: ' . BASEURL . '/home');
            exit;
        }

        if ($_SESSION['role'] !== 'admin' && $order['user_id'] !== $_SESSION['user_id']) {
            Flasher::setFlash('Akses ke invoice ditolak.', 'error', 'Akses Terlarang');
            header('Location: ' . BASEURL . '/home');
            exit;
        }

        $data['title'] = 'Invoice ' . $code;
        $data['order'] = $order;
        $data['items'] = $this->orderModel->getOrderItems($order['id']);
        $data['settings'] = $this->settingModel->getSettings();

        // If 'pdf' is passed in query, trigger browser print/PDF render
        if (isset($_GET['download'])) {
            // Emulating DomPDF output stream
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="Invoice_' . $code . '.pdf"');
            
            // In a standard PHP server with DomPDF installed:
            // $html = $this->view('user/invoice_pdf_layout', $data, true);
            // $dompdf = new Dompdf\Dompdf();
            // $dompdf->loadHtml($html);
            // $dompdf->render();
            // $dompdf->stream("Invoice_".$code.".pdf");
            
            echo "%%PDF-1.4 simulated binary data for " . $code; // Simulating PDF binary output
            exit;
        }

        // Default: Render HTML Invoice layout
        $this->view('user/invoice', $data);
    }
}
