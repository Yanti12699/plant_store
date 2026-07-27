<?php
/**
 * Admin View: Daftar Edukasi Perawatan (Articles)
 * Menampilkan tabel semua artikel dengan aksi edit/hapus
 */
?>
<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold text-dark mb-1">Edukasi Perawatan Tanaman</h1>
            <p class="text-muted small mb-0">Kelola artikel perawatan, tips, dan panduan tanaman hias</p>
        </div>
        <a href="<?= BASEURL ?>/admin/article_add" class="btn btn-success px-4 py-2 rounded-3 shadow-sm">
            <i class="fa-solid fa-plus me-2"></i>Tambah Edukasi Baru
        </a>
    </div>

    <!-- Flash Messages -->
    <?php Flasher::flash(); ?>

    <!-- Articles Table -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="py-3 ps-4" style="width: 60px;">No</th>
                            <th class="py-3" style="width: 80px;">Gambar</th>
                            <th class="py-3">Judul Edukasi</th>
                            <th class="py-3">Penulis</th>
                            <th class="py-3 text-center">Status</th>
                            <th class="py-3">Tanggal</th>
                            <th class="py-3 text-end pe-4" style="width: 180px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data['articles'])): ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-book-open fa-3x mb-3 d-block text-secondary opacity-50"></i>
                                <p class="mb-0">Belum ada edukasi perawatan.</p>
                                <a href="<?= BASEURL ?>/admin/article_add" class="btn btn-success btn-sm mt-2 rounded-pill">
                                    <i class="fa-solid fa-plus me-1"></i> Tambah Edukasi Baru
                                </a>
                            </td>
                        </tr>
                        <?php else: ?>
                            <?php $no = 1; ?>
                            <?php foreach ($data['articles'] as $article): ?>
                            <tr>
                                <td class="ps-4 text-muted"><?= $no++ ?></td>
                                <td>
                                    <?php if (!empty($article['image_url'])): ?>
                                    <img src="<?= $article['image_url'] ?>" alt="<?= $article['title'] ?>" 
                                         class="rounded-3 border" style="width: 60px; height: 60px; object-fit: cover;"
                                         onerror="this.src='https://images.unsplash.com/photo-1545167622-3a6ac756afa4?w=100&auto=format&fit=crop&q=60'">
                                    <?php else: ?>
                                    <div class="bg-light rounded-3 d-flex align-items-center justify-content-center border" 
                                         style="width: 60px; height: 60px;">
                                        <i class="fa-solid fa-leaf text-success opacity-50"></i>
                                    </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark"><?= $article['title'] ?></div>
                                    <small class="text-muted"><?= substr(strip_tags($article['content']), 0, 80) ?>...</small>
                                </td>
                                <td><?= $article['author'] ?? 'Admin' ?></td>
                                <td class="text-center">
                                    <?php if ($article['is_published']): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
                                        <i class="fa-solid fa-check-circle me-1"></i> Publik
                                    </span>
                                    <?php else: ?>
                                    <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill">
                                        <i class="fa-solid fa-eye-slash me-1"></i> Draft
                                    </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        <?= date('d M Y', strtotime($article['created_at'])) ?>
                                    </small>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="<?= BASEURL ?>/admin/article_edit/<?= $article['id'] ?>" 
                                       class="btn btn-sm btn-outline-primary rounded-pill px-3 me-1">
                                        <i class="fa-solid fa-pen me-1"></i> Edit
                                    </a>
                                    <a href="<?= BASEURL ?>/admin/article_delete/<?= $article['id'] ?>" 
                                       class="btn btn-sm btn-outline-danger rounded-pill px-3"
                                       onclick="return confirm('Yakin ingin menghapus artikel ini?')">
                                        <i class="fa-solid fa-trash me-1"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
    </div>

    <!-- Back Button -->
    <div class="mt-4">
        <a href="<?= BASEURL ?>/admin" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="fa-solid fa-arrow-left me-2"></i>Kembali ke Dashboard
        </a>
    </div>
