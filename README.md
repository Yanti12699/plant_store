# Nusantara Flora - Premium Ornamental Plant E-Commerce (Website E-Commerce Tanaman Hias Premium)

Website E-Commerce premium berkelas tinggi untuk penjualan Tanaman Hias Premium menggunakan arsitektur **OOP MVC (Model-View-Controller) Native PHP 8.3+** dengan standar keamanan tinggi (PDO SQL Injection Protection, CSRF Tokens, XSS Sanitization, Password Hashing) dan visual modern responsif berbasis **Bootstrap 5**, **AJAX**, **Chart.js**, **SweetAlert2**, **Swiper.js**, **Font Awesome**, dan **DomPDF**.

---

## 🌟 Fitur Utama (Production Ready)

### 👤 Pelanggan (User)
- **Registrasi & Login**: Keamanan sandi menggunakan enkripsi `password_hash()` standard industri.
- **Katalog Premium**: Dilengkapi fitur Pencarian (Search), Filter berdasarkan Kategori dan Rentang Harga, serta Pengurutan (Sorting) Terlaris/Termurah/Terbaru.
- **Wishlist & Keranjang Belanja**: Didukung AJAX responsif tanpa reload halaman.
- **Flash Sale & Banners**: Sistem promosi otomatis dengan potongan harga khusus produk Flash Sale.
- **Kupon Voucher**: Potongan harga dinamis (persentase/maksimal diskon) dengan verifikasi syarat minimal belanja dan masa kedaluwarsa.
- **Checkout Sistem Terpadu**:
  - Formulir Alamat Pengiriman lengkap.
  - Simulasi hitung ongkos kirim (Flat Rate yang bisa disesuaikan).
  - Integrasi Multi-Metode Pembayaran: **Transfer Bank BCA**, **QRIS Mandiri/All E-Wallet**, **COD (Bayar di Tempat)**, DANA, OVO, ShopeePay, GoPay, dan LinkAja.
- **Lacak Resi & Riwayat Pesanan**: Pelacakan status pengiriman (`pending` ➔ `processing` ➔ `shipped` dengan nomor resi kurir ➔ `completed` / `cancelled`).
- **E-Invoice PDF**: Download nota belanja / invoice digital premium siap cetak (terintegrasi template DomPDF).
- **Artikel Botanical & FAQ**: Edukasi tips perawatan tanaman hias dan tanya-jawab umum.

### 👑 Administrator (Admin Panel)
- **Statistik Penjualan**: Dashboard interaktif yang menampilkan KPI (Total Penjualan, Total Pesanan, Stok Kritis, Pengguna Aktif) dan grafik omset bulanan menggunakan **Chart.js**.
- **CRUD Produk**: Manajemen katalog tanaman (deskripsi, spesifikasi perawatan, stok, harga reguler vs flash sale, status best seller, status premium).
- **CRUD Kategori**: Klasifikasi tanaman (Monstera, Bonsai, Aglonema, dll).
- **CRUD Kupon Voucher**: Pembuatan kode promo, masa berlaku, dan persentase diskon.
- **Manajemen Pesanan Masuk**: Konfirmasi pembayaran, pembaruan status, dan input Nomor Resi Pengiriman kurir.
- **Backup & Restore Database**: Fitur one-click untuk mencadangkan database menjadi file `.sql` atau memulihkan (restore) data dari file backup.
- **Pengaturan Website & Pembayaran**: Ubah data Atas Nama Rekening (**Siti Nurbayanti**), Nomor BCA, QRIS Upload, No WhatsApp CS, alamat toko fisik, dan tarif dasar ongkos kirim secara dinamis.

---

## 📂 Struktur Folder MVC (Model-View-Controller)

```text
plant-store/
│
├── app/                        # Direktori Kode Utama Aplikasi (Core MVC)
│   ├── core/                   # Kelas Inti Framework Native
│   │   ├── App.php             # Router/Routing URL Engine
│   │   ├── Controller.php      # Base Controller (Render view & sanitasi input)
│   │   ├── Database.php        # PDO Database wrapper (Prepared statements)
│   │   ├── Flasher.php         # Session-based alert manager (SweetAlert2)
│   │   └── Session.php         # Session guard & Auth checkpoint
│   │
│   ├── controllers/            # Logic & Aliran Data
│   │   ├── AdminController.php
│   │   ├── AuthController.php
│   │   ├── CartController.php
│   │   ├── CheckoutController.php
│   │   ├── HomeController.php
│   │   ├── UserController.php
│   │   └── WishlistController.php
│   │
│   ├── models/                 # Query Database (PDO)
│   │   ├── ArticleModel.php
│   │   ├── CategoryModel.php
│   │   ├── OrderModel.php
│   │   ├── ProductModel.php
│   │   ├── SettingModel.php
│   │   ├── UserModel.php
│   │   └── VoucherModel.php
│   │
│   └── views/                  # Layouts (HTML + Bootstrap 5 CSS/JS)
│       ├── admin/              # Halaman Dashboard Admin
│       ├── auth/               # Formulir Login & Registrasi
│       ├── cart/               # Keranjang Belanja
│       ├── checkout/           # Formulir Pengiriman & Metode Bayar
│       ├── home/               # Homepage, Shop Catalog, Blog, FAQ
│       ├── templates/          # Header, Footer, Admin Header, Admin Footer
│       └── user/               # Dashboard Member, Pelacakan, Invoice
│
├── config/                     # Pengaturan Global
│   └── config.php              # Kredensial DB, Base URL, SMTP Email, Default Rekening
│
├── public/                     # Direktori Publik (Akses Server Web)
│   ├── assets/                 # Berkas Desain
│   │   ├── css/                # Custom Stylesheet
│   │   ├── js/                 # AJAX global, Swiper, dan Chart.js initializer
│   │   └── uploads/            # Foto-foto tanaman hias premium
│   ├── .htaccess               # URL Rewriting untuk sub-folder public
│   └── index.php               # Front Controller (Master file pemanggil)
│
├── .htaccess                   # URL Rewriting utama (Redirect root ke /public)
├── database.sql                # Dump skema tabel MySQL beserta data awal lengkap
└── README.md                   # Petunjuk instalasi
```

---

## 🛠️ Panduan Instalasi di XAMPP (Localhost)

Ikuti langkah-langkah mudah berikut untuk menjalankan website e-commerce ini di komputer lokal Anda menggunakan **XAMPP**:

### Langkah 1: Pindahkan Project ke htdocs
1. Pastikan Anda sudah mengunduh / menyalin seluruh folder `plant-store`.
2. Pindahkan folder `plant-store` ke dalam direktori instalasi XAMPP Anda:
   - **Windows**: `C:\xampp\htdocs\plant-store`
   - **macOS**: `/Applications/XAMPP/xamppfiles/htdocs/plant-store`

### Langkah 2: Nyalakan Service Apache & MySQL
1. Buka **XAMPP Control Panel**.
2. Klik tombol **Start** pada modul **Apache** dan **MySQL**.

### Langkah 3: Import Database MySQL (`plant_store_db`)
1. Buka browser Anda dan akses: `http://localhost/phpmyadmin/`
2. Klik tab **New** di menu sebelah kiri untuk membuat database baru.
3. Beri nama database: **`plant_store_db`** lalu klik tombol **Create**.
4. Pilih database **`plant_store_db`** tersebut, kemudian klik tab **Import** di bagian atas.
5. Klik tombol **Choose File** (Pilih File) dan arahkan ke file **`database.sql`** yang ada di dalam folder `C:\xampp\htdocs\plant-store\database.sql`.
6. Gulir ke bawah lalu klik tombol **Import** / **Go** di bagian pojok kanan bawah. Tunggu hingga semua skema dan data berhasil ter-import.

### Langkah 4: Sesuaikan Konfigurasi (Opsional)
- Kredensial database bawaan dikonfigurasi untuk `localhost` (User: `root`, Password: ``, nama DB: `plant_store_db`).
- Jika Anda mengganti kredensial tersebut, sesuaikan di file `/config/config.php` baris ke-13 sampai ke-16.
- Base URL default diatur ke `http://localhost/plant-store`. Jika Anda mengganti nama folder root, harap ubah nilai `BASEURL` di `/config/config.php` baris ke-19.

### Langkah 5: Jalankan Website di Browser!
Buka browser kesayangan Anda lalu kunjungi:
👉 **`http://localhost/plant-store`**

---

## 🔑 Akun Uji Coba Default (Ready-To-Use)

Gunakan kredensial berikut untuk masuk dan menguji sistem:

### 1. Akun Administrator (Akses Penuh Dashboard Admin)
- **URL Login**: `http://localhost/plant-store/auth/login`
- **Username**: `admin`
- **Password**: `admin123`
- **Hak Akses**: Mengubah data rekening, Atas Nama Siti Nurbayanti, upload produk, kategori, menyetujui pesanan, mencetak laporan, mengunduh backup SQL.

### 2. Akun Pelanggan / User (Simulasi Belanja)
- **URL Login**: `http://localhost/plant-store/auth/login`
- **Username**: `budi`
- **Password**: `user123`
- **Hak Akses**: Menambahkan produk ke keranjang/wishlist, menerapkan voucher diskon, checkout order, melacak resi pengiriman, serta mengunduh E-Invoice PDF.

---

## 🔒 Standar Keamanan & Performa (Best Practices)
1. **PDO Prepared Statements**: Mencegah serangan *SQL Injection* secara mutlak pada seluruh query database.
2. **CSRF Tokens Validation**: Mencegah eksploitasi form dari situs luar (*Cross-Site Request Forgery*) dengan menggunakan token acak 32-bit yang disimpan pada variabel session.
3. **XSS Protection Filter**: Mencegah injeksi script berbahaya (*Cross-Site Scripting*) dengan memfilter semua parameter input `$_POST` dan `$_GET` menggunakan pembungkus `htmlspecialchars` khusus di Base Controller.
4. **Password Hashing**: Keamanan sandi user dilindungi dengan algoritma hashing satu arah `BCRYPT` terkuat bawaan PHP Core.
5. **No Reload AJAX**: Sesi belanja (Wishlist, Tambah ke keranjang, Pembaruan kuantitas) dirancang super responsif untuk meminimalkan beban bandwidth server.

---
*Dikembangkan dengan dedikasi penuh untuk ekosistem tanaman hias nusantara yang premium.*
