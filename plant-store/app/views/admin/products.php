<?php
/**
 * Admin View: Kelola Produk Tanaman
 * Menampilkan tabel semua produk dengan modal tambah/edit dan aksi hapus
 * Produk yang ditambahkan langsung tampil di halaman admin dan beranda user
 */
?>
<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold text-dark mb-1">Kelola Produk Tanaman</h1>
            <p class="text-muted small mb-0">Daftar semua produk tanaman hias premium. Produk baru langsung tampil di toko.</p>
        </div>
        <button type="button" class="btn btn-success px-4 py-2 rounded-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#productModal">
            <i class="fa-solid fa-plus me-2"></i>Tambah Produk Baru
        </button>
    </div>

    <!-- Flash Messages -->
    <?php Flasher::flash(); ?>

    <!-- Products Table -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="py-3 ps-4" style="width: 50px;">No</th>
                            <th class="py-3" style="width: 70px;">Gambar</th>
                            <th class="py-3">Nama Produk</th>
                            <th class="py-3">Kategori</th>
                            <th class="py-3">Harga</th>
                            <th class="py-3 text-center">Stok</th>
                            <th class="py-3 text-center">Flash Sale</th>
                            <th class="py-3 text-center">Best Seller</th>
                            <th class="py-3 text-center">Premium</th>
                            <th class="py-3 text-end pe-4" style="width: 160px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data['products'])): ?>
                        <tr>
                            <td colspan="10" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-seedling fa-3x mb-3 d-block text-secondary opacity-50"></i>
                                <p class="mb-0">Belum ada produk tanaman.</p>
                                <button type="button" class="btn btn-success btn-sm mt-2 rounded-pill" data-bs-toggle="modal" data-bs-target="#productModal">
                                    <i class="fa-solid fa-plus me-1"></i> Tambah Produk Pertama
                                </button>
                            </td>
                        </tr>
                        <?php else: ?>
                            <?php $no = 1; ?>
                            <?php foreach ($data['products'] as $product): ?>
                            <tr>
                                <td class="ps-4 text-muted"><?= $no++ ?></td>
                                <td>
                                    <?php if (!empty($product['image_url'])): ?>
                                    <img src="<?= $product['image_url'] ?>" alt="<?= $product['name'] ?>" 
                                         class="rounded-3 border" style="width: 55px; height: 55px; object-fit: cover;"
                                         onerror="this.src='https://images.unsplash.com/photo-1545167622-3a6ac756afa4?w=100&auto=format&fit=crop&q=60'">
                                    <?php else: ?>
                                    <div class="bg-light rounded-3 d-flex align-items-center justify-content-center border" 
                                         style="width: 55px; height: 55px;">
                                        <i class="fa-solid fa-leaf text-success opacity-50"></i>
                                    </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark"><?= $product['name'] ?></div>
                                    <small class="text-muted"><?= substr(strip_tags($product['description'] ?? ''), 0, 60) ?>...</small>
                                </td>
                                <td>
                                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                                        <?= $product['category_name'] ?? 'Tanpa Kategori' ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="fw-semibold">Rp <?= number_format($product['price'], 0, ',', '.') ?></span>
                                    <?php if (!empty($product['flash_sale_price'])): ?>
                                    <br><small class="text-danger">Diskon: Rp <?= number_format($product['flash_sale_price'], 0, ',', '.') ?></small>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($product['stock'] > 0): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
                                        <?= $product['stock'] ?>
                                    </span>
                                    <?php else: ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill">
                                        Habis
                                    </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($product['is_flash_sale']): ?>
                                    <span class="badge bg-danger px-3 py-2 rounded-pill">
                                        <i class="fa-solid fa-bolt me-1"></i> Flash Sale
                                    </span>
                                    <?php else: ?>
                                    <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($product['is_best_seller']): ?>
                                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">
                                        <i class="fa-solid fa-star me-1"></i> Best Seller
                                    </span>
                                    <?php else: ?>
                                    <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($product['is_premium']): ?>
                                    <span class="badge bg-dark px-3 py-2 rounded-pill">
                                        <i class="fa-solid fa-crown me-1"></i> Premium
                                    </span>
                                    <?php else: ?>
                                    <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 me-1"
                                            onclick="editProduct(<?= htmlspecialchars(json_encode($product)) ?>)">
                                        <i class="fa-solid fa-pen me-1"></i> Edit
                                    </button>
                                    <a href="<?= BASEURL ?>/admin/delete_product/<?= $product['id'] ?>" 
                                       class="btn btn-sm btn-outline-danger rounded-pill px-3"
                                       onclick="return confirm('Yakin ingin menghapus produk <?= $product['name'] ?>?')">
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
    </div>

    <!-- Back Button -->
    <div class="mt-4">
        <a href="<?= BASEURL ?>/admin" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="fa-solid fa-arrow-left me-2"></i>Kembali ke Dashboard
        </a>
    </div>
</div>

<!-- Modal Tambah/Edit Produk -->
<div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom-0 px-4 pt-4">
                <div>
                    <h5 class="modal-title fw-bold" id="productModalLabel">Tambah Produk Baru</h5>
                    <p class="text-muted small mb-0">Produk baru akan langsung tampil di halaman toko dan beranda user.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body px-4">
                <form action="<?= BASEURL ?>/admin/products" method="POST" enctype="multipart/form-data" id="productForm">
                    <input type="hidden" name="csrf_token" value="<?= CSRF_TOKEN ?>">
                    <input type="hidden" name="id" id="product_id" value="0">

                    <div class="row g-4">
                        <!-- Kolom Kiri: Informasi Utama -->
                        <div class="col-lg-8">
                            <!-- Nama Produk -->
                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-lg rounded-3" id="name" name="name" 
                                       placeholder="Contoh: Monstera Variegata Albo" required>
                            </div>

                            <!-- Kategori -->
                            <div class="mb-3">
                                <label for="category_id" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                                <select class="form-select form-select-lg rounded-3" id="category_id" name="category_id" required>
                                    <option value="">— Pilih Kategori —</option>
                                    <?php foreach ($data['categories'] as $cat): ?>
                                    <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Harga -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="price" class="form-label fw-semibold">Harga (Rp) <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control form-control-lg rounded-3" id="price" name="price" 
                                           min="1" step="500" placeholder="Contoh: 1500000" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="stock" class="form-label fw-semibold">Stok Barang</label>
                                    <input type="number" class="form-control form-control-lg rounded-3" id="stock" name="stock" 
                                           min="0" value="1" placeholder="Jumlah stok">
                                </div>
                            </div>

                            <!-- Deskripsi -->
                            <div class="mb-3">
                                <label for="description" class="form-label fw-semibold">Deskripsi Produk <span class="text-danger">*</span></label>
                                <textarea class="form-control rounded-3" id="description" name="description" rows="5" 
                                          placeholder="Jelaskan detail produk, keunggulan, ukuran, dll..." required></textarea>
                                <small class="text-muted">Anda bisa menggunakan HTML dasar (h5, p, ul, li, strong, em, br).</small>
                            </div>

                            <!-- Cara Perawatan -->
                            <div class="mb-3">
                                <label for="care_instructions" class="form-label fw-semibold">Panduan Perawatan</label>
                                <textarea class="form-control rounded-3" id="care_instructions" name="care_instructions" rows="3" 
                                          placeholder="Tips penyiraman, sinar matahari, media tanam, dll..."></textarea>
                            </div>
                        </div>

                        <!-- Kolom Kanan: Gambar & Pengaturan -->
                        <div class="col-lg-4">
                            <!-- Upload Gambar -->
                            <div class="card border-0 bg-light rounded-4 mb-3">
                                <div class="card-body p-3">
                                    <h6 class="fw-bold mb-3"><i class="fa-solid fa-image me-2 text-success"></i> Foto Produk</h6>
                                    
                                    <!-- Preview Gambar -->
                                    <div class="mb-3">
                                        <div class="bg-white rounded-3 d-flex align-items-center justify-content-center border" 
                                             style="width: 100%; height: 200px; overflow: hidden;" id="imagePreview">
                                            <i class="fa-solid fa-cloud-arrow-up fa-3x text-secondary opacity-50"></i>
                                        </div>
                                    </div>

                                    <!-- Upload dari File Lokal -->
                                    <div class="mb-3">
                                        <label for="product_image" class="form-label fw-semibold small">Upload dari File</label>
                                        <input type="file" class="form-control form-control-sm rounded-3" id="product_image" name="product_image"
                                               accept="image/jpeg,image/png,image/webp,image/gif"
                                               onchange="previewImage(this)">
                                        <small class="text-muted">Format: JPG, PNG, WEBP, GIF. Maks: 5MB</small>
                                    </div>

                                    <!-- Atau URL Gambar -->
                                    <div class="mb-2">
                                        <label for="image_url" class="form-label fw-semibold small">Atau URL Gambar</label>
                                        <input type="url" class="form-control form-control-sm rounded-3" id="image_url" name="image_url" 
                                               placeholder="https://contoh.com/gambar.jpg"
                                               onchange="previewFromUrl(this.value)">
                                        <small class="text-muted">Gunakan URL gambar dari internet</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Pengaturan Produk -->
                            <div class="card border-0 bg-light rounded-4 mb-3">
                                <div class="card-body p-3">
                                    <h6 class="fw-bold mb-3"><i class="fa-solid fa-gear me-2 text-success"></i> Label & Promo</h6>
                                    
                                    <!-- Flash Sale -->
                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" role="switch" 
                                                   id="is_flash_sale" name="is_flash_sale" value="1"
                                                   onchange="toggleFlashSale(this)">
                                            <label class="form-check-label fw-semibold small" for="is_flash_sale">
                                                <i class="fa-solid fa-bolt text-danger me-1"></i> Flash Sale
                                            </label>
                                        </div>
                                        <div id="flashSalePriceGroup" class="mt-2 d-none">
                                            <label for="flash_sale_price" class="form-label fw-semibold small">Harga Flash Sale (Rp)</label>
                                            <input type="number" class="form-control form-control-sm rounded-3" id="flash_sale_price" 
                                                   name="flash_sale_price" min="1" step="500" placeholder="Harga diskon">
                                        </div>
                                    </div>

                                    <!-- Best Seller -->
                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" role="switch" 
                                                   id="is_best_seller" name="is_best_seller" value="1">
                                            <label class="form-check-label fw-semibold small" for="is_best_seller">
                                                <i class="fa-solid fa-star text-warning me-1"></i> Best Seller
                                            </label>
                                        </div>
                                        <small class="text-muted d-block mt-1">Tandai sebagai produk terlaris</small>
                                    </div>

                                    <!-- Premium -->
                                    <div class="mb-2">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" role="switch" 
                                                   id="is_premium" name="is_premium" value="1">
                                            <label class="form-check-label fw-semibold small" for="is_premium">
                                                <i class="fa-solid fa-crown text-dark me-1"></i> Premium
                                            </label>
                                        </div>
                                        <small class="text-muted d-block mt-1">Produk kelas premium eksklusif</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Informasi -->
                            <div class="card border-0 bg-light rounded-4">
                                <div class="card-body p-3">
                                    <h6 class="fw-bold mb-3"><i class="fa-solid fa-circle-info me-2 text-success"></i> Informasi</h6>
                                    <ul class="small text-muted mb-0 ps-3" style="line-height: 1.8;">
                                        <li>Produk baru langsung <strong>tampil</strong> di halaman toko dan beranda user</li>
                                        <li>Gunakan foto berkualitas tinggi dengan latar bersih</li>
                                        <li>Isi deskripsi yang informatif dan menarik</li>
                                        <li>Cantumkan panduan perawatan agar pembeli puas</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="d-flex gap-2 pt-4 mt-4 border-top justify-content-end">
                        <button type="button" class="btn btn-outline-secondary px-4 py-2 rounded-3" data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-success px-5 py-2 rounded-3" id="submitBtn">
                            <i class="fa-solid fa-save me-2"></i>Simpan Produk
                        </button>
                    </div>
                </form>
            </div>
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

// Toggle flash sale price input
function toggleFlashSale(checkbox) {
    const priceGroup = document.getElementById('flashSalePriceGroup');
    if (checkbox.checked) {
        priceGroup.classList.remove('d-none');
    } else {
        priceGroup.classList.add('d-none');
        document.getElementById('flash_sale_price').value = '';
    }
}

// Edit product - populate modal form with product data
function editProduct(product) {
    // Reset form first
    document.getElementById('productForm').reset();
    document.getElementById('product_id').value = product.id;
    document.getElementById('imagePreview').innerHTML = '<i class="fa-solid fa-cloud-arrow-up fa-3x text-secondary opacity-50"></i>';
    
    // Update modal title
    document.getElementById('productModalLabel').textContent = 'Edit Produk';
    document.getElementById('submitBtn').innerHTML = '<i class="fa-solid fa-save me-2"></i>Simpan Perubahan';
    
    // Populate fields
    document.getElementById('name').value = product.name || '';
    document.getElementById('category_id').value = product.category_id || '';
    document.getElementById('price').value = product.price || '';
    document.getElementById('stock').value = product.stock || 0;
    document.getElementById('description').value = product.description || '';
    document.getElementById('care_instructions').value = product.care_instructions || '';
    
    // Image preview
    if (product.image_url) {
        document.getElementById('imagePreview').innerHTML = '<img src="' + product.image_url + '" style="width: 100%; height: 100%; object-fit: cover;" alt="Preview">';
        document.getElementById('image_url').value = product.image_url;
    }
    
    // Toggle switches
    if (product.is_flash_sale == 1) {
        document.getElementById('is_flash_sale').checked = true;
        document.getElementById('flashSalePriceGroup').classList.remove('d-none');
        document.getElementById('flash_sale_price').value = product.flash_sale_price || '';
    } else {
        document.getElementById('is_flash_sale').checked = false;
        document.getElementById('flashSalePriceGroup').classList.add('d-none');
    }
    
    if (product.is_best_seller == 1) {
        document.getElementById('is_best_seller').checked = true;
    }
    
    if (product.is_premium == 1) {
        document.getElementById('is_premium').checked = true;
    }
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('productModal'));
    modal.show();
}

// Reset form when modal is closed (for add new)
document.getElementById('productModal').addEventListener('hidden.bs.modal', function() {
    if (document.getElementById('product_id').value === '0') {
        document.getElementById('productForm').reset();
        document.getElementById('imagePreview').innerHTML = '<i class="fa-solid fa-cloud-arrow-up fa-3x text-secondary opacity-50"></i>';
        document.getElementById('flashSalePriceGroup').classList.add('d-none');
    }
});

// Reset modal title on open for new product
document.getElementById('productModal').addEventListener('show.bs.modal', function() {
    if (document.getElementById('product_id').value === '0') {
        document.getElementById('productModalLabel').textContent = 'Tambah Produk Baru';
        document.getElementById('submitBtn').innerHTML = '<i class="fa-solid fa-save me-2"></i>Simpan Produk';
        document.getElementById('productForm').reset();
        document.getElementById('imagePreview').innerHTML = '<i class="fa-solid fa-cloud-arrow-up fa-3x text-secondary opacity-50"></i>';
        document.getElementById('flashSalePriceGroup').classList.add('d-none');
    }
});
</script>
