<?php
/**
 * Authentication Controller
 * Manages Registration, Login, and Session Termination
 */

class AuthController extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = $this->model('UserModel');
    }

    // Render Login Page & Process Form
    public function login() {
        if (Session::isLoggedIn()) {
            header('Location: ' . BASEURL . '/home');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();
            $username = $this->sanitize($_POST['username']);
            $password = $_POST['password'];

            if (empty($username) || empty($password)) {
                Flasher::setFlash('Username dan password wajib diisi.', 'warning', 'Input Kosong');
            } else {
                $user = $this->userModel->login($username, $password);
                if (is_array($user)) {
                    // Set Session variables
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['full_name'] = $user['full_name'];
                    $_SESSION['role'] = $user['role'];

                    Flasher::setFlash('Login berhasil. Selamat datang, ' . $user['full_name'] . '.', 'success', 'Login Berhasil');

                    // Route based on role
                    if ($user['role'] === 'admin') {
                        header('Location: ' . BASEURL . '/admin');
                    } else {
                        header('Location: ' . BASEURL . '/home');
                    }
                    exit;
                } elseif ($user === 'wrong_password') {
                    Flasher::setFlash('Password yang Anda masukkan salah.', 'error', 'Login Gagal');
                } else {
                    Flasher::setFlash('Email tidak terdaftar.', 'error', 'Login Gagal');
                }
            }
        }

        $data['title'] = 'Masuk Akun - FloraPremium';
        $this->view('templates/header', $data);
        $this->view('auth/login', $data);
        $this->view('templates/footer', $data);
    }

    // Render Registration Page & Process Form
    public function register() {
        if (Session::isLoggedIn()) {
            header('Location: ' . BASEURL . '/home');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();
            
            $regData = [
                'username' => strtolower($this->sanitize($_POST['username'])),
                'email' => strtolower($this->sanitize($_POST['email'])),
                'full_name' => $this->sanitize($_POST['full_name']),
                'phone' => $this->sanitize($_POST['phone']),
                'address' => $this->sanitize($_POST['address']),
                'password' => $_POST['password'],
                'confirm_password' => $_POST['confirm_password']
            ];

            // Validation checks
            if (empty($regData['username']) || empty($regData['email']) || empty($regData['full_name']) || empty($regData['password'])) {
                Flasher::setFlash('Semua kolom bertanda bintang wajib diisi.', 'warning', 'Kolom Kosong');
            } elseif (!filter_var($regData['email'], FILTER_VALIDATE_EMAIL)) {
                Flasher::setFlash('Format email tidak valid.', 'warning', 'Email Invalid');
            } elseif (strlen($regData['password']) < 6) {
                Flasher::setFlash('Password minimal 6 karakter.', 'warning', 'Sandi Terlalu Pendek');
            } elseif ($regData['password'] !== $regData['confirm_password']) {
                Flasher::setFlash('Konfirmasi password tidak cocok.', 'warning', 'Sandi Berbeda');
            } elseif ($this->userModel->isUsernameExists($regData['username'])) {
                Flasher::setFlash('Username sudah digunakan.', 'error', 'Pendaftaran Gagal');
            } elseif ($this->userModel->isEmailExists($regData['email'])) {
                Flasher::setFlash('Email sudah terdaftar.', 'error', 'Pendaftaran Gagal');
            } else {
                // Perform Registration
                if ($this->userModel->register($regData)) {
                    Flasher::setFlash('Registrasi berhasil. Silakan login menggunakan akun Anda.', 'success', 'Registrasi Berhasil');
                    header('Location: ' . BASEURL . '/auth/login');
                    exit;
                } else {
                    Flasher::setFlash('Terjadi kesalahan teknis. Silakan coba lagi.', 'error', 'Registrasi Gagal');
                }
            }
        }

        $data['title'] = 'Daftar Akun Baru - FloraPremium';
        $this->view('templates/header', $data);
        $this->view('auth/register', $data);
        $this->view('templates/footer', $data);
    }

    // Log Out Session Clearance
    public function logout() {
        $_SESSION = [];
        session_destroy();
        
        // Start a fresh session to hold any future flash messages
        session_start();
        Flasher::setFlash('Anda telah berhasil keluar dari sistem.', 'info', 'Logout Sukses');
        header('Location: ' . BASEURL . '/home');
        exit;
    }
}
