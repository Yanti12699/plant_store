<?php
/**
 * Admin View: Dashboard Landing Page
 */
?>
<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold text-dark mb-1">Dashboard Admin</h1>
            <p class="text-muted small mb-0">Selamat datang di panel manajemen FloraPremium</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= BASEURL ?>/admin/articles" class="btn btn-success px-4 py-2 rounded-3 shadow-sm">
                <i class="fa-solid fa-book-open me-2"></i>Kelola Edukasi Perawatan
            </a>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php Flasher::flash(); ?>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm rounded-4 bg-success bg-gradient text-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 small mb-1">Total Produk</h6>
                            <h2 class="fw-bold mb-0"><?= $data['total_products'] ?? 0 ?></h2>
                        </div>
                        <i class="fa-solid fa-seedling fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm rounded-4 bg-primary bg-gradient text-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 small mb-1">Total Pengguna</h6>
                            <h2 class="fw-bold mb-0"><?= $data['total_users'] ?? 0 ?></h2>
                        </div>
                        <i class="fa-solid fa-users fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm rounded-4 bg-warning bg-gradient text-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 small mb-1">Pesanan Baru</h6>
                            <h2 class="fw-bold mb-0"><?= count($data['recent_orders'] ?? []) ?></h2>
                        </div>
                        <i class="fa-solid fa-truck fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm rounded-4 bg-info bg-gradient text-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 small mb-1">Artikel Edukasi</h6>
                            <h2 class="fw-bold mb-0"><?= count($data['articles'] ?? []) ?></h2>
                        </div>
                        <i class="fa-solid fa-book-open fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row g-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">Akses Cepat</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-4 col-6">
                            <a href="<?= BASEURL ?>/admin/products" class="btn btn-outline-success w-100 py-3 rounded-3 text-start">
                                <i class="fa-solid fa-seedling me-2"></i> Kelola Produk
                            </a>
                        </div>
                        <div class="col-md-4 col-6">
                            <a href="<?= BASEURL ?>/admin/categories" class="btn btn-outline-primary w-100 py-3 rounded-3 text-start">
                                <i class="fa-solid fa-tags me-2"></i> Kelola Kategori
                            </a>
                        </div>
                        <div class="col-md-4 col-6">
                            <a href="<?= BASEURL ?>/admin/articles" class="btn btn-outline-warning w-100 py-3 rounded-3 text-start">
                                <i class="fa-solid fa-book-open me-2"></i> Edukasi Perawatan
                            </a>
                        </div>
                        <div class="col-md-4 col-6">
                            <a href="<?= BASEURL ?>/admin/orders" class="btn btn-outline-info w-100 py-3 rounded-3 text-start">
                                <i class="fa-solid fa-truck me-2"></i> Kelola Pesanan
                            </a>
                        </div>
                        <div class="col-md-4 col-6">
                            <a href="<?= BASEURL ?>/admin/settings" class="btn btn-outline-secondary w-100 py-3 rounded-3 text-start">
                                <i class="fa-solid fa-gear me-2"></i> Pengaturan Website
                            </a>
                        </div>
                        <div class="col-md-4 col-6">
                            <a href="<?= BASEURL ?>/admin/reports" class="btn btn-outline-danger w-100 py-3 rounded-3 text-start">
                                <i class="fa-solid fa-chart-line me-2"></i> Laporan Penjualan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

