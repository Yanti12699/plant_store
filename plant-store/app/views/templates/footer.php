<?php
/**
 * PHP View Template: Public Footer
 * Closes content wrapper, includes Bootstrap, Swiper, SweetAlert libraries, and custom AJAX handlers
 */
?>
</div> <!-- Close Content Wrapper -->

<!-- Footer Section -->
<footer class="bg-dark text-white pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row">
            <!-- App Branding -->
            <div class="col-md-4 col-sm-12 mb-4 mb-md-0">
                <h5 class="text-success fw-bold fs-4 font-serif mb-3">FloraPremium</h5>
                <p class="text-secondary fs-6"><?= $data['settings']['app_description'] ?? 'E-commerce tanaman hias premium terkurasi berkualitas tinggi.' ?></p>
                <div class="d-flex gap-3 fs-5 mt-3 text-secondary">
                    <a href="#" class="text-secondary hover-success"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="text-secondary hover-success"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#" class="text-secondary hover-success"><i class="fa-brands fa-youtube"></i></a>
                    <a href="#" class="text-secondary hover-success"><i class="fa-brands fa-tiktok"></i></a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="col-md-4 col-sm-6 mb-4 mb-md-0 px-md-5">
                <h6 class="text-uppercase fw-semibold mb-3">Navigasi Cepat</h6>
                <ul class="list-unstyled text-secondary d-flex flex-column gap-2 fs-6">
                    <li><a href="<?= BASEURL ?>/home" class="text-secondary text-decoration-none hover-white">Beranda Utama</a></li>
                    <li><a href="<?= BASEURL ?>/home/shop" class="text-secondary text-decoration-none hover-white">Katalog Tanaman</a></li>
                    <li><a href="<?= BASEURL ?>/home/articles" class="text-secondary text-decoration-none hover-white">Tips Botanical</a></li>
                    <li><a href="<?= BASEURL ?>/home/faq" class="text-secondary text-decoration-none hover-white">Tanya Jawab FAQ</a></li>
                </ul>
            </div>
            
            <!-- Support & Address -->
            <div class="col-md-4 col-sm-6 mb-4 mb-md-0">
                <h6 class="text-uppercase fw-semibold mb-3">Hubungi Layanan</h6>
                <p class="text-secondary mb-2 fs-6"><i class="fa-solid fa-location-dot me-2 text-success"></i> <?= $data['settings']['address'] ?? 'Kota Bogor, Jawa Barat' ?></p>
                <p class="text-secondary mb-2 fs-6"><i class="fa-solid fa-envelope me-2 text-success"></i> support@florapremium.com</p>
                <p class="text-secondary fs-6"><i class="fa-brands fa-whatsapp me-2 text-success"></i> +<?= $data['settings']['whatsapp_no'] ?? '6281298765432' ?> (WhatsApp Helpline)</p>
            </div>
        </div>
        
        <hr class="border-secondary my-4">
        
        <!-- Copyright -->
        <div class="row align-items-center">
            <div class="col-md-7 col-sm-12 text-secondary fs-7 text-center text-md-start">
                <p class="mb-0">&copy; 2026 FloraPremium Store. Atas Nama Rekening Pembayaran: <strong><?= $data['settings']['bank_recipient'] ?? 'Siti Nurbayanti' ?></strong>. All Rights Reserved.</p>
            </div>
            <div class="col-md-5 col-sm-12 text-center text-md-end mt-2 mt-md-0 text-secondary fs-7">
                <span>Made for Production Release | PHP 8.3 Native OOP MVC</span>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Swiper JS Slider -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-- SweetAlert2 Plugin -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Core Global AJAX JS Code -->
<script>
const BASEURL = '<?= BASEURL ?>';

// AJAX Add to Cart Handler
function addToCart(productId, qty = 1) {
    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('qty', qty);

    fetch(`${BASEURL}/cart/add`, {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.status) {
            Swal.fire({
                icon: 'success',
                title: 'Dimasukkan!',
                text: data.message,
                showConfirmButton: false,
                timer: 1500
            }).then(() => {
                location.reload(); // Refresh to update navbar badge
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: data.message
            });
        }
    })
    .catch(err => {
        console.error('Cart Error:', err);
        Swal.fire({
            icon: 'error',
            title: 'Kesalahan Sistem',
            text: 'Gagal menghubungi server.'
        });
    });
}

// AJAX Toggle Wishlist Handler
function toggleWishlist(productId, btnElement) {
    const formData = new FormData();
    formData.append('product_id', productId);

    fetch(`${BASEURL}/wishlist/toggle`, {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.status) {
            Swal.fire({
                icon: 'success',
                title: data.action === 'added' ? 'Ditambahkan!' : 'Dihapus!',
                text: data.message,
                showConfirmButton: false,
                timer: 1200
            });
            if (btnElement) {
                if (data.action === 'added') {
                    btnElement.innerHTML = '<i class="fa-solid fa-heart text-danger"></i>';
                } else {
                    btnElement.innerHTML = '<i class="fa-regular fa-heart"></i>';
                }
            }
        } else {
            Swal.fire({
                icon: 'warning',
                title: 'Akses Terbatas',
                text: data.message
            });
        }
    })
    .catch(err => console.error('Wishlist Error:', err));
}
</script>

<!-- Flash Alerts Injector -->
<?php Flasher::flash(); ?>

</body>
</html>
