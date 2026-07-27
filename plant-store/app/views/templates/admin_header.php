<?php
/**
 * PHP View Template: Admin Header
 * Bootstrap 5 layout khusus panel admin dengan sidebar navigasi
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['title'] ?? 'Admin Panel - FloraPremium' ?></title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,400&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Custom CSS -->
    <link href="<?= BASEURL ?>/assets/css/style.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Inter', sans-serif;
        }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #0d6e2d 0%, #166534 100%);
            width: 260px;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            transition: all 0.3s;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            border-radius: 10px;
            margin: 2px 10px;
            transition: all 0.2s;
        }
        .sidebar .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,0.15);
        }
        .sidebar .nav-link.active {
            color: #166534;
            background: #fff;
            font-weight: 600;
        }
        .sidebar .nav-link i {
            width: 22px;
            text-align: center;
        }
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
        }
        .navbar-admin {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
        }
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar d-none d-md-block p-3">
    <div class="text-center mb-4 pt-3">
        <a href="<?= BASEURL ?>/admin" class="text-white text-decoration-none">
            <span class="fs-4 fw-bold font-serif">Flora<span class="text-warning">Premium</span>
            <div class="small text-white-50 mt-1"><i class="fa-solid fa-shield-halved me-1"></i> Admin Panel</div>
        </a>
    </div>
    <hr class="border-white border-opacity-25 my-3">
    
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link <?= ($_GET['url'] ?? '') === 'admin' || ($_GET['url'] ?? '') === 'admin/index' ? 'active' : '' ?>" 
               href="<?= BASEURL ?>/admin">
                <i class="fa-solid fa-gauge me-2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= strpos($_GET['url'] ?? '', 'admin/products') !== false ? 'active' : '' ?>" 
               href="<?= BASEURL ?>/admin/products">
                <i class="fa-solid fa-seedling me-2"></i> Produk Tanaman
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= strpos($_GET['url'] ?? '', 'admin/categories') !== false ? 'active' : '' ?>" 
               href="<?= BASEURL ?>/admin/categories">
                <i class="fa-solid fa-tags me-2"></i> Kategori
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= strpos($_GET['url'] ?? '', 'admin/articles') !== false ? 'active' : '' ?>" 
               href="<?= BASEURL ?>/admin/articles">
                <i class="fa-solid fa-book-open me-2"></i> Edukasi Perawatan
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= strpos($_GET['url'] ?? '', 'admin/orders') !== false ? 'active' : '' ?>" 
               href="<?= BASEURL ?>/admin/orders">
                <i class="fa-solid fa-truck me-2"></i> Pesanan
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= strpos($_GET['url'] ?? '', 'admin/reports') !== false ? 'active' : '' ?>" 
               href="<?= BASEURL ?>/admin/reports">
                <i class="fa-solid fa-chart-line me-2"></i> Laporan
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= strpos($_GET['url'] ?? '', 'admin/settings') !== false ? 'active' : '' ?>" 
               href="<?= BASEURL ?>/admin/settings">
                <i class="fa-solid fa-gear me-2"></i> Pengaturan
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= strpos($_GET['url'] ?? '', 'admin/backup') !== false ? 'active' : '' ?>" 
               href="<?= BASEURL ?>/admin/backup">
                <i class="fa-solid fa-database me-2"></i> Backup DB
            </a>
        </li>
    </ul>
    
    <hr class="border-white border-opacity-25 my-3">
    
    <div class="mt-auto">
        <a href="<?= BASEURL ?>/home" class="nav-link text-white-50">
            <i class="fa-solid fa-store me-2"></i> Lihat Toko
        </a>
        <a href="<?= BASEURL ?>/auth/logout" class="nav-link text-white-50">
            <i class="fa-solid fa-right-from-bracket me-2"></i> Keluar
        </a>
    </div>
</aside>

<!-- Main Content Area -->
<main class="main-content">
    <!-- Top Navbar (Mobile) -->
    <nav class="navbar navbar-admin d-md-none px-3 py-2">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-success font-serif" href="<?= BASEURL ?>/admin">Flora<span class="text-dark">Premium</span></a>
            <button class="btn btn-sm btn-outline-success" type="button" data-bs-toggle="collapse" data-bs-target="#adminMobileMenu">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
        <div class="collapse" id="adminMobileMenu">
            <ul class="nav flex-column mt-2 border-top pt-2">
                <li class="nav-item"><a class="nav-link" href="<?= BASEURL ?>/admin"><i class="fa-solid fa-gauge me-2"></i> Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASEURL ?>/admin/products"><i class="fa-solid fa-seedling me-2"></i> Produk</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASEURL ?>/admin/articles"><i class="fa-solid fa-book-open me-2"></i> Edukasi</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASEURL ?>/admin/orders"><i class="fa-solid fa-truck me-2"></i> Pesanan</a></li>
                <li class="nav-item"><a class="nav-link text-danger" href="<?= BASEURL ?>/auth/logout"><i class="fa-solid fa-right-from-bracket me-2"></i> Keluar</a></li>
            </ul>
        </div>
    </nav>
    
    <!-- Page Content -->
    <div class="content-wrapper">
