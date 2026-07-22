<?php
/**
 * Public Home Controller
 * Manages the premium storefront landing pages, plant searches, and public pages
 */

class HomeController extends Controller {
    private $productModel;
    private $categoryModel;
    private $articleModel;
    private $settingModel;

    public function __construct() {
        $this->productModel = $this->model('ProductModel');
        $this->categoryModel = $this->model('CategoryModel');
        $this->articleModel = $this->model('ArticleModel');
        $this->settingModel = $this->model('SettingModel');
    }

    // Public Storefront Main Landing Page
    public function index() {
        $data['title'] = 'Nusantara Flora - Tanaman Hias Premium';
        $data['categories'] = $this->categoryModel->getAllCategories();
        $data['best_sellers'] = $this->productModel->getBestSellers(4);
        $data['flash_sales'] = $this->productModel->getFlashSales();
        $data['articles'] = $this->articleModel->getPublishedArticles(3);
        $data['settings'] = $this->settingModel->getSettings();
        
        // Fetch fresh arrivals (all products sorted by new)
        $data['new_products'] = $this->productModel->getAllProducts(6, 0, '', '', 'newest', '', '');

        $this->view('templates/header', $data);
        $this->view('home/index', $data);
        $this->view('templates/footer', $data);
    }

    // Catalog Page with AJAX Search, Filtering, and Pagination
    public function shop($page = 1) {
        $limit = 9;
        $offset = ($page - 1) * $limit;

        // Get filter params and sanitize
        $search = $this->sanitize($_GET['search'] ?? '');
        $category_id = $this->sanitize($_GET['category'] ?? '');
        $sort = $this->sanitize($_GET['sort'] ?? '');
        $price_min = $this->sanitize($_GET['price_min'] ?? '');
        $price_max = $this->sanitize($_GET['price_max'] ?? '');

        $data['title'] = 'Katalog Tanaman Hias';
        $data['categories'] = $this->categoryModel->getAllCategories();
        $data['products'] = $this->productModel->getAllProducts($limit, $offset, $search, $category_id, $sort, $price_min, $price_max);
        
        $total_products = $this->productModel->getProductsCount($search, $category_id, $price_min, $price_max);
        $data['total_pages'] = ceil($total_products / $limit);
        $data['current_page'] = $page;
        $data['settings'] = $this->settingModel->getSettings();

        // Pass filter states to views
        $data['filters'] = [
            'search' => $search,
            'category' => $category_id,
            'sort' => $sort,
            'price_min' => $price_min,
            'price_max' => $price_max
        ];

        $this->view('templates/header', $data);
        $this->view('home/shop', $data);
        $this->view('templates/footer', $data);
    }

    // Plant Detail View
    public function detail($slug) {
        $product = $this->productModel->getProductBySlug($slug);
        if (!$product) {
            Flasher::setFlash('Tanaman tidak ditemukan.', 'error', 'Error 404');
            header('Location: ' . BASEURL . '/home');
            exit;
        }

        $data['title'] = $product['name'] . ' - FloraPremium';
        $data['product'] = $product;
        $data['settings'] = $this->settingModel->getSettings();
        
        // Fetch related products (same category)
        $data['related_products'] = $this->productModel->getAllProducts(4, 0, '', $product['category_id'], '', '', '');

        $this->view('templates/header', $data);
        $this->view('home/detail', $data);
        $this->view('templates/footer', $data);
    }

    // Articles Blog Hub
    public function articles() {
        $data['title'] = 'Eksplorasi & Tips Perawatan Tanaman Hias';
        $data['articles'] = $this->articleModel->getPublishedArticles();
        $data['settings'] = $this->settingModel->getSettings();

        $this->view('templates/header', $data);
        $this->view('home/articles', $data);
        $this->view('templates/footer', $data);
    }

    // Article Detailed Post
    public function article_detail($slug) {
        $article = $this->articleModel->getArticleBySlug($slug);
        if (!$article) {
            Flasher::setFlash('Artikel tidak ditemukan.', 'error', 'Error 404');
            header('Location: ' . BASEURL . '/home/articles');
            exit;
        }

        $data['title'] = $article['title'] . ' - Artikel FloraPremium';
        $data['article'] = $article;
        $data['settings'] = $this->settingModel->getSettings();
        $data['recent_articles'] = $this->articleModel->getPublishedArticles(3);

        $this->view('templates/header', $data);
        $this->view('home/article_detail', $data);
        $this->view('templates/footer', $data);
    }

    // FAQ Page
    public function faq() {
        $data['title'] = 'Pertanyaan Umum (FAQ) - FloraPremium';
        $data['settings'] = $this->settingModel->getSettings();
        
        $db = new Database();
        $db->query("SELECT * FROM faqs ORDER BY id ASC");
        $data['faqs'] = $db->resultSet();

        $this->view('templates/header', $data);
        $this->view('home/faq', $data);
        $this->view('templates/footer', $data);
    }
}
