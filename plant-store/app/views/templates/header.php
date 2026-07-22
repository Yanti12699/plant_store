<?php
/**
 * PHP View Template: Public Header
 * Premium Bootstrap 5 layout with responsive navbar and interactive elements
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['title'] ?? 'FloraPremium - Tanaman Hias Premium' ?></title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,400&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    
    <!-- Swiper.js Slider CSS -->
    <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet">
    
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="<?= BASEURL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="<?= BASEURL ?>/home">
            <span class="fs-4 fw-bold text-success font-serif">Flora<span class="text-dark">Premium</span></span>
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link px-3" href="<?= BASEURL ?>/home"><i class="fa-solid fa-house me-1"></i> Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3" href="<?= BASEURL ?>/home/shop"><i class="fa-solid fa-leaf me-1"></i> Katalog Tanaman</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3" href="<?= BASEURL ?>/home/articles"><i class="fa-solid fa-newspaper me-1"></i> Artikel Merawat</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3" href="<?= BASEURL ?>/home/faq"><i class="fa-solid fa-circle-question me-1"></i> FAQ</a>
                </li>
            </ul>
            
            <div class="d-flex align-items-center gap-3">
                <!-- Cart & Wishlist -->
                <a href="<?= BASEURL ?>/wishlist" class="btn btn-outline-secondary btn-sm position-relative rounded-pill px-3">
                    <i class="fa-regular fa-heart me-1 text-danger"></i> Wishlist
                </a>
                
                <a href="<?= BASEURL ?>/cart" class="btn btn-outline-success btn-sm position-relative rounded-pill px-3">
                    <i class="fa-solid fa-cart-shopping me-1"></i> Keranjang
                    <?php if (!empty($_SESSION['cart'])): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <?= array_sum(array_column($_SESSION['cart'], 'qty')) ?>
                        </span>
                    <?php endif; ?>
                </a>

                <div class="vr mx-1"></div>

                <!-- Auth Navigation -->
                <?php if (Session::isLoggedIn()): ?>
                    <div class="dropdown">
                        <button class="btn btn-success btn-sm dropdown-toggle rounded-pill px-3" type="button" data-bs-toggle="dropdown">
                            <i class="fa-regular fa-user me-1"></i> <?= $_SESSION['full_name'] ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                            <?php if (Session::isAdmin()): ?>
                                <li><a class="dropdown-item py-2" href="<?= BASEURL ?>/admin"><i class="fa-solid fa-gauge me-2 text-success"></i> Panel Admin</a></li>
                            <?php else: ?>
                                <li><a class="dropdown-item py-2" href="<?= BASEURL ?>/user"><i class="fa-solid fa-user me-2 text-success"></i> Profil Saya</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item py-2 text-danger" href="<?= BASEURL ?>/auth/logout"><i class="fa-solid fa-right-from-bracket me-2"></i> Keluar</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="<?= BASEURL ?>/auth/login" class="btn btn-outline-success btn-sm rounded-pill px-3">Masuk</a>
                    <a href="<?= BASEURL ?>/auth/register" class="btn btn-success btn-sm rounded-pill px-3">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- Main Container wrapper -->
<div class="content-wrapper min-vh-100">
