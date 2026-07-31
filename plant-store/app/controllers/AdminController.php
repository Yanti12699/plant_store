<?php
/**
 * Admin Panel Controller
 * Handles administration dashboards, CRUD products/categories, sales reports, settings, and database backups
 */

class AdminController extends Controller {
    private $productModel;
    private $categoryModel;
    private $orderModel;
    private $voucherModel;
    private $settingModel;
    private $userModel;

    public function __construct() {
        Session::requireAdmin();
        $this->productModel = $this->model('ProductModel');
        $this->categoryModel = $this->model('CategoryModel');
        $this->orderModel = $this->model('OrderModel');
        $this->voucherModel = $this->model('VoucherModel');
        $this->settingModel = $this->model('SettingModel');
        $this->userModel = $this->model('UserModel');
    }

    // Admin Dashboard landing page (with interactive metrics and Chart.js stats)
    public function index() {
        $data['title'] = 'Admin Dashboard - FloraPremium';
        $data['summary'] = $this->orderModel->getSalesSummary();
        $data['total_products'] = $this->productModel->getProductsCount();
        $data['total_users'] = $this->userModel->getTotalUsers();
        $data['recent_orders'] = $this->orderModel->getAllOrders('');
        $data['settings'] = $this->settingModel->getSettings();
        
        // Revenue chart data (last 7 days default)
        $start = date('Y-m-d', strtotime('-7 days'));
        $end = date('Y-m-d');
        $data['chart_data'] = $this->orderModel->getRevenueReport($start, $end);

        $this->view('templates/admin_header', $data);
        $this->view('admin/dashboard', $data);
        $this->view('templates/admin_footer', $data);
    }

    // --------------------------------------------------------
    // CATEGORY CRUD
    // --------------------------------------------------------
    public function categories() {
        $data['title'] = 'Kelola Kategori - Admin Panel';
        $data['categories'] = $this->categoryModel->getAllCategories();
        $data['settings'] = $this->settingModel->getSettings();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();
            $action = $_POST['action'] ?? '';

            $catData = [
                'name' => $this->sanitize($_POST['name']),
                'slug' => strtolower(str_replace(' ', '-', $this->sanitize($_POST['name']))),
                'description' => $this->sanitize($_POST['description'])
            ];

            if (empty($catData['name'])) {
                Flasher::setFlash('Nama kategori wajib diisi.', 'warning', 'Peringatan');
            } else {
                if ($action === 'add') {
                    if ($this->categoryModel->addCategory($catData)) {
                        Flasher::setFlash('Kategori baru berhasil ditambahkan!', 'success', 'Berhasil');
                    } else {
                        Flasher::setFlash('Gagal menambahkan kategori.', 'error', 'Error');
                    }
                } elseif ($action === 'edit') {
                    $id = (int)$_POST['id'];
                    if ($this->categoryModel->updateCategory($id, $catData)) {
                        Flasher::setFlash('Kategori berhasil diperbarui!', 'success', 'Berhasil');
                    } else {
                        Flasher::setFlash('Gagal memperbarui kategori.', 'error', 'Error');
                    }
                }
            }
            header('Location: ' . BASEURL . '/admin/categories');
            exit;
        }

        $this->view('templates/admin_header', $data);
        $this->view('admin/categories', $data);
        $this->view('templates/admin_footer', $data);
    }

    public function delete_category($id) {
        if ($this->categoryModel->deleteCategory($id)) {
            Flasher::setFlash('Kategori berhasil dihapus.', 'success', 'Terhapus');
        } else {
            Flasher::setFlash('Gagal menghapus kategori.', 'error', 'Gagal');
        }
        header('Location: ' . BASEURL . '/admin/categories');
        exit;
    }

    // --------------------------------------------------------
    // PRODUCT CRUD
    // --------------------------------------------------------
    public function products() {
        $data['title'] = 'Kelola Produk Tanaman - Admin Panel';
        $data['products'] = $this->productModel->getAllProducts();
        $data['categories'] = $this->categoryModel->getAllCategories();
        $data['settings'] = $this->settingModel->getSettings();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();
            
            // Handle file upload for product image
            $uploadedImageUrl = '';
            if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['product_image'];
                $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
                $maxSize = 5 * 1024 * 1024; // 5MB
                
                // Validate file type
                if (!in_array($file['type'], $allowedTypes)) {
                    Flasher::setFlash('Format gambar tidak didukung. Gunakan JPG, PNG, WEBP, atau GIF.', 'warning', 'Format Salah');
                    header('Location: ' . BASEURL . '/admin/products');
                    exit;
                }
                
                // Validate file size
                if ($file['size'] > $maxSize) {
                    Flasher::setFlash('Ukuran file maksimal 5MB.', 'warning', 'File Terlalu Besar');
                    header('Location: ' . BASEURL . '/admin/products');
                    exit;
                }
                
                // Create uploads directory if not exists
                $uploadDir = '../public/assets/uploads/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                
                // Generate unique filename
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = 'product_' . time() . '_' . uniqid() . '.' . $ext;
                $destination = $uploadDir . $filename;
                
                // Move uploaded file
                if (move_uploaded_file($file['tmp_name'], $destination)) {
                    $uploadedImageUrl = BASEURL . '/public/assets/uploads/' . $filename;
                } else {
                    Flasher::setFlash('Gagal mengupload gambar. Coba lagi.', 'error', 'Upload Gagal');
                    header('Location: ' . BASEURL . '/admin/products');
                    exit;
                }
            }
            
            $prodData = [
                'category_id' => (int)$_POST['category_id'],
                'name' => $this->sanitize($_POST['name']),
                'slug' => strtolower(str_replace(' ', '-', $this->sanitize($_POST['name']))),
                'price' => (float)$_POST['price'],
                'description' => $_POST['description'], // Keep HTML formatting if any
                'care_instructions' => $this->sanitize($_POST['care_instructions']),
                'stock' => (int)$_POST['stock'],
                'is_flash_sale' => isset($_POST['is_flash_sale']) ? 1 : 0,
                'flash_sale_price' => !empty($_POST['flash_sale_price']) ? (float)$_POST['flash_sale_price'] : null,
                'is_best_seller' => isset($_POST['is_best_seller']) ? 1 : 0,
                'is_premium' => isset($_POST['is_premium']) ? 1 : 0,
                'image_url' => !empty($uploadedImageUrl) ? $uploadedImageUrl : $this->sanitize($_POST['image_url']) // Support uploaded file or URL
            ];

            // Image URL check fallback
            if (empty($prodData['image_url'])) {
                $prodData['image_url'] = 'https://images.unsplash.com/photo-1545167622-3a6ac756afa4?w=600&auto=format&fit=crop&q=80';
            }

            if (empty($prodData['name']) || $prodData['price'] <= 0 || $prodData['category_id'] <= 0) {
                Flasher::setFlash('Silakan lengkapi data produk dengan benar.', 'warning', 'Gagal');
            } else {
                $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
                if ($id > 0) {
                    // Update
                    if ($this->productModel->updateProduct($id, $prodData)) {
                        Flasher::setFlash('Produk berhasil diperbarui!', 'success', 'Berhasil');
                    } else {
                        Flasher::setFlash('Gagal memperbarui produk.', 'error', 'Gagal');
                    }
                } else {
                    // Insert
                    if ($this->productModel->addProduct($prodData)) {
                        Flasher::setFlash('Produk baru berhasil ditambahkan!', 'success', 'Berhasil');
                    } else {
                        Flasher::setFlash('Gagal menambahkan produk baru.', 'error', 'Gagal');
                    }
                }
            }
            header('Location: ' . BASEURL . '/admin/products');
            exit;
        }

        $this->view('templates/admin_header', $data);
        $this->view('admin/products', $data);
        $this->view('templates/admin_footer', $data);
    }

    public function delete_product($id) {
        if ($this->productModel->deleteProduct($id)) {
            Flasher::setFlash('Produk berhasil dihapus dari katalog.', 'success', 'Terhapus');
        } else {
            Flasher::setFlash('Gagal menghapus produk.', 'error', 'Gagal');
        }
        header('Location: ' . BASEURL . '/admin/products');
        exit;
    }

    // --------------------------------------------------------
    // ORDERS VERIFICATION & SHIPMENT RESI
    // --------------------------------------------------------
    public function orders() {
        $data['title'] = 'Kelola Pesanan Masuk - Admin Panel';
        $statusFilter = $this->sanitize($_GET['status'] ?? '');
        $data['orders'] = $this->orderModel->getAllOrders($statusFilter);
        $data['settings'] = $this->settingModel->getSettings();

        // Ambil item untuk setiap order (untuk modal detail)
        foreach ($data['orders'] as &$order) {
            $order['items'] = $this->orderModel->getOrderItems($order['id']);
        }
        unset($order);

        $this->view('templates/admin_header', $data);
        $this->view('admin/orders', $data);
        $this->view('templates/admin_footer', $data);
    }

    // Update individual order details (Payment/Shipping/Tracking Resi)
    public function update_order() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();
            $orderId = (int)$_POST['order_id'];
            $payment_status = $this->sanitize($_POST['payment_status']);
            $order_status = $this->sanitize($_POST['order_status']);
            $tracking_number = $this->sanitize($_POST['tracking_number'] ?? '');

            // Update database states
            $this->orderModel->updatePaymentStatus($orderId, $payment_status);
            
            if ($order_status === 'shipped' && !empty($tracking_number)) {
                $this->orderModel->updateOrderStatus($orderId, $order_status, $tracking_number);
            } else {
                $this->orderModel->updateOrderStatus($orderId, $order_status);
            }

            Flasher::setFlash('Status pesanan berhasil diperbarui!', 'success', 'Berhasil');
            header('Location: ' . BASEURL . '/admin/orders');
            exit;
        }
    }

    // --------------------------------------------------------
    // WEBSITE SETTINGS (Atas Nama, Bank BCA, QRIS)
    // --------------------------------------------------------
    public function settings() {
        $data['title'] = 'Pengaturan Situs & Pembayaran - Admin Panel';
        $data['settings'] = $this->settingModel->getSettings();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();

            $settingData = [
                'app_name' => $this->sanitize($_POST['app_name']),
                'app_description' => $this->sanitize($_POST['app_description']),
                'bank_name' => $this->sanitize($_POST['bank_name']),
                'bank_account_no' => $this->sanitize($_POST['bank_account_no']),
                'bank_recipient' => $this->sanitize($_POST['bank_recipient']),
                'qris_url' => $this->sanitize($_POST['qris_url']),
                'ewallet_no' => $this->sanitize($_POST['ewallet_no']),
                'whatsapp_no' => $this->sanitize($_POST['whatsapp_no']),
                'address' => $this->sanitize($_POST['address']),
                'shipping_cost_flat' => (float)$_POST['shipping_cost_flat']
            ];

            if ($this->settingModel->updateSettings($settingData)) {
                Flasher::setFlash('Pengaturan website berhasil diperbarui!', 'success', 'Berhasil');
            } else {
                Flasher::setFlash('Gagal memperbarui pengaturan website.', 'error', 'Error');
            }
            header('Location: ' . BASEURL . '/admin/settings');
            exit;
        }

        $this->view('templates/admin_header', $data);
        $this->view('admin/settings', $data);
        $this->view('templates/admin_footer', $data);
    }

    // --------------------------------------------------------
    // SALES REPORTS
    // --------------------------------------------------------
    public function reports() {
        $data['title'] = 'Laporan Keuangan & Penjualan - Admin Panel';
        $data['settings'] = $this->settingModel->getSettings();
        
        $startDate = $this->sanitize($_GET['start_date'] ?? date('Y-m-d', strtotime('-30 days')));
        $endDate = $this->sanitize($_GET['end_date'] ?? date('Y-m-d'));
        
        $data['reports'] = $this->orderModel->getRevenueReport($startDate, $endDate);
        $data['start_date'] = $startDate;
        $data['end_date'] = $endDate;

        // Calculate sum totals
        $total_revenue = 0;
        $total_sales_count = 0;
        foreach ($data['reports'] as $day) {
            $total_revenue += $day['revenue'];
            $total_sales_count += $day['total_orders'];
        }
        $data['total_revenue'] = $total_revenue;
        $data['total_sales_count'] = $total_sales_count;

        $this->view('templates/admin_header', $data);
        $this->view('admin/reports', $data);
        $this->view('templates/admin_footer', $data);
    }


    public function backup() {
        $data['title'] = 'Backup & Restore Database';
        $data['settings'] = $this->settingModel->getSettings();

        // Download Dump Action
        if (isset($_GET['download'])) {
            header('Content-Type: application/sql');
            header('Content-Disposition: attachment; filename="plant_store_backup_' . date('Ymd_His') . '.sql"');
            
            // Simulating SQL export
            $sql_dump = file_get_contents('../database.sql');
            echo $sql_dump;
            exit;
        }

        // Restore SQL Action
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['backup_file'])) {
            $file = $_FILES['backup_file'];
            if ($file['error'] === UPLOAD_ERR_OK) {
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                if ($ext === 'sql') {
                    // Try execution
                    try {
                        $sql = file_get_contents($file['tmp_name']);
                        $db = new Database();
                        $db->query($sql);
                        $db->execute();
                        Flasher::setFlash('Database berhasil direstore sepenuhnya!', 'success', 'Berhasil');
                    } catch (Exception $e) {
                        Flasher::setFlash('Gagal merestore database: ' . $e->getMessage(), 'error', 'Error SQL');
                    }
                } else {
                    Flasher::setFlash('Format file wajib ber-ekstensi .sql.', 'warning', 'Format Salah');
                }
            } else {
                Flasher::setFlash('Gagal mengupload file backup.', 'error', 'Gagal');
            }
            header('Location: ' . BASEURL . '/admin/backup');
            exit;
        }

        $this->view('templates/admin_header', $data);
        $this->view('admin/backup', $data);
        $this->view('templates/admin_footer', $data);
    }
}
