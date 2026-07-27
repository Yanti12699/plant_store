<?php
/**
 * Admin View: Form Tambah/Edit Edukasi Perawatan
 * Mendukung upload foto dari file lokal
 */
$article = $data['article'];
$isEdit = !is_null($article);
?>
<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold text-dark mb-1"><?= $isEdit ? 'Edit' : 'Tambah' ?> Edukasi Perawatan</h1>
            <p class="text-muted small mb-0"><?= $isEdit ? 'Perbarui' : 'Buat' ?> artikel panduan merawat tanaman hias</p>
        </div>
        <a href="<?= BASEURL ?>/admin/articles" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="fa-solid fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <!-- Flash Messages -->
    <?php Flasher::flash(); ?>

    <div class="row g-4">
        <!-- Main Form Card -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <form action="<?= $isEdit ? BASEURL . '/admin/article_edit/' . $article['id'] : BASEURL . '/admin/article_add' ?>" 
                          method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?= CSRF_TOKEN ?>">

                        <!-- Judul Artikel -->
                        <div class="mb-4">
                            <label for="title" class="form-label fw-semibold">Judul Edukasi <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg rounded-3" id="title" name="title" 
                                   value="<?= $isEdit ? $article['title'] : '' ?>" 
                                   placeholder="Contoh: 5 Cara Merawat Monstera Agar Tumbuh Subur" required>
                        </div>

                        <!-- Konten / Isi Artikel -->
                        <div class="mb-4">
                            <label for="content" class="form-label fw-semibold">Isi Edukasi <span class="text-danger">*</span></label>
                            <textarea class="form-control rounded-3" id="content" name="content" rows="16" 
                                      placeholder="Tulis panduan perawatan, tips, atau edukasi di sini..." required><?= $isEdit ? htmlspecialchars($article['content']) : '' ?></textarea>
                            <small class="text-muted">Anda bisa menggunakan HTML dasar (h5, p, ul, li, strong, em, br) untuk format konten.</small>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex gap-2 pt-3 border-top">
                            <button type="submit" class="btn btn-success px-5 py-2 rounded-3">
                                <i class="fa-solid fa-save me-2"></i><?= $isEdit ? 'Simpan Perubahan' : 'Publikasikan Edukasi' ?>
                            </button>
                            <a href="<?= BASEURL ?>/admin/articles" class="btn btn-outline-secondary px-4 py-2 rounded-3">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
        </div>

        <!-- Sidebar: Settings Card -->
        <div class="col-lg-4">
            <!-- Upload Gambar -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="fa-solid fa-image me-2 text-success"></i> Foto Edukasi</h6>
                    
                    <form action="<?= $isEdit ? BASEURL . '/admin/article_edit/' . $article['id'] : BASEURL . '/admin/article_add' ?>" 
                          method="POST" enctype="multipart/form-data" id="imageForm">
                        <input type="hidden" name="csrf_token" value="<?= CSRF_TOKEN ?>">
                        
                        <!-- Preview Gambar -->
                        <div class="mb-3">
                            <div class="bg-light rounded-3 d-flex align-items-center justify-content-center border" 
                                 style="width: 100%; height: 200px; overflow: hidden;" id="imagePreview">
                                <?php if ($isEdit && !empty($article['image_url'])): ?>
                                <img src="<?= $article['image_url'] ?>" alt="Preview" 
                                     style="width: 100%; height: 100%; object-fit: cover;"
                                     onerror="this.parentElement.innerHTML='<i class=\'fa-solid fa-cloud-arrow-up fa-3x text-secondary opacity-50\'></i>'">
                                <?php else: ?>
                                <i class="fa-solid fa-cloud-arrow-up fa-3x text-secondary opacity-50"></i>
                                <?php endif; ?>
                            </div>

                        <!-- Upload dari File Lokal -->
                        <div class="mb-3">
                            <label for="article_image" class="form-label fw-semibold small">Upload dari File Lokal</label>
                            <input type="file" class="form-control form-control-sm rounded-3" id="article_image" name="article_image"
                                   accept="image/jpeg,image/png,image/webp,image/gif"
                                   onchange="previewImage(this)">
                            <small class="text-muted">Format: JPG, PNG, WEBP, GIF. Maks: 5MB</small>
                        </div>

                        <!-- Atau URL Gambar -->
                        <div class="mb-3">
                            <label for="image_url" class="form-label fw-semibold small">Atau Gunakan URL Gambar</label>
                            <input type="url" class="form-control form-control-sm rounded-3" id="image_url" name="image_url" 
                                   value="<?= $isEdit && !empty($article['image_url']) ? $article['image_url'] : '' ?>" 
                                   placeholder="https://contoh.com/gambar.jpg"
                                   onchange="previewFromUrl(this.value)">
                        </div>
                    </form>
                </div>

            <!-- Informasi Artikel -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="fa-solid fa-gear me-2 text-success"></i> Pengaturan</h6>
                    
                    <form action="<?= $isEdit ? BASEURL . '/admin/article_edit/' . $article['id'] : BASEURL . '/admin/article_add' ?>" 
                          method="POST" enctype="multipart/form-data" id="settingsForm">
                        <input type="hidden" name="csrf_token" value="<?= CSRF_TOKEN ?>">

                        <!-- Penulis -->
                        <div class="mb-3">
                            <label for="author" class="form-label fw-semibold small">Penulis</label>
                            <input type="text" class="form-control form-control-sm rounded-3" id="author" name="author" 
                                   value="<?= $isEdit ? $article['author'] : 'Admin' ?>">
                        </div>

                        <!-- Status Publikasi -->
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" 
                                       id="is_published" name="is_published" value="1" 
                                       <?= ($isEdit && $article['is_published']) ? 'checked' : '' ?>>
                                <label class="form-check-label fw-semibold small" for="is_published">
                                    Publikasikan segera
                                </label>
                            </div>
                            <small class="text-muted d-block mt-1">Nonaktifkan jika ingin menyimpan sebagai draft</small>
                        </div>

                        <!-- Info dibuat/diupdate -->
                        <?php if ($isEdit): ?>
                        <hr>
                        <small class="text-muted d-block">
                            <i class="fa-regular fa-calendar me-1"></i> Dibuat: <?= date('d M Y, H:i', strtotime($article['created_at'])) ?>
                        </small>
                        <?php endif; ?>
                    </form>
                </div>

            <!-- Tips Menulis -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="fa-solid fa-lightbulb me-2 text-warning"></i> Tips Menulis</h6>
                    <ul class="small text-muted mb-0 ps-3" style="line-height: 1.8;">
                        <li>Gunakan judul yang menarik dan deskriptif</li>
                        <li>Bagian perawatan: <strong>penyiraman, sinar matahari, media tanam, pemupukan</strong></li>
                        <li>Sertakan foto tanaman untuk ilustrasi</li>
                        <li>Gunakan paragraf pendek agar mudah dibaca</li>
                        <li>Aktifkan publikasi agar artikel tampil di halaman depan</li>
                    </ul>
                </div>
        </div>
</div>

<script>
// Preview image before upload
function previewImage(input) {
    const preview = document.getElementById('imagePreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = '<img src="' + e.target.result + '" style="width: 100%; height: 100%; object-fit: cover;" alt="Preview">';
        }
        reader.readAsDataURL(input.files[0]);
    }
}

// Preview image from URL
function previewFromUrl(url) {
    const preview = document.getElementById('imagePreview');
    if (url) {
        preview.innerHTML = '<img src="' + url + '" style="width: 100%; height: 100%; object-fit: cover;" alt="Preview" onerror="this.parentElement.innerHTML=\'<i class=\\\'fa-solid fa-image fa-3x text-secondary opacity-50\\\'></i><br><small class=\\\'text-danger\\\'>URL tidak valid</small>\'">';
    } else {
        preview.innerHTML = '<i class="fa-solid fa-cloud-arrow-up fa-3x text-secondary opacity-50"></i>';
    }
}
</script>
