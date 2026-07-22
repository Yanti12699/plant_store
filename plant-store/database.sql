-- Website E-Commerce Tanaman Hias Premium Database Dump
-- Created for XAMPP (MySQL) - Production Ready
-- Target Database: `plant_store_db`

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------
-- Create Database if not exists
-- --------------------------------------------------------
CREATE DATABASE IF NOT EXISTS `plant_store_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `plant_store_db`;

-- --------------------------------------------------------
-- Table structure for table `users`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL UNIQUE,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `categories`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `slug` varchar(50) NOT NULL UNIQUE,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `products`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL UNIQUE,
  `price` decimal(12,2) NOT NULL,
  `description` text NOT NULL,
  `care_instructions` text DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `is_flash_sale` tinyint(1) NOT NULL DEFAULT 0,
  `flash_sale_price` decimal(12,2) DEFAULT NULL,
  `is_best_seller` tinyint(1) NOT NULL DEFAULT 0,
  `is_premium` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_product_category` (`category_id`),
  CONSTRAINT `fk_product_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `vouchers`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `vouchers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(20) NOT NULL UNIQUE,
  `discount_percent` int(11) NOT NULL,
  `max_discount` decimal(12,2) NOT NULL,
  `min_purchase` decimal(12,2) NOT NULL DEFAULT 0.00,
  `expires_at` date NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `orders`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_code` varchar(20) NOT NULL UNIQUE,
  `user_id` int(11) NOT NULL,
  `recipient_name` varchar(100) NOT NULL,
  `recipient_phone` varchar(20) NOT NULL,
  `shipping_address` text NOT NULL,
  `shipping_city` varchar(100) NOT NULL,
  `courier` varchar(20) NOT NULL,
  `shipping_cost` decimal(12,2) NOT NULL,
  `discount_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `subtotal` decimal(12,2) NOT NULL,
  `total_payment` decimal(12,2) NOT NULL,
  `payment_method` varchar(30) NOT NULL,
  `payment_status` enum('pending','paid','failed') NOT NULL DEFAULT 'pending',
  `order_status` enum('pending','processing','shipped','completed','cancelled') NOT NULL DEFAULT 'pending',
  `tracking_number` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_order_user` (`user_id`),
  CONSTRAINT `fk_order_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `order_items`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `total_price` decimal(12,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_item_order` (`order_id`),
  KEY `fk_item_product` (`product_id`),
  CONSTRAINT `fk_item_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_item_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `wishlist`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `wishlist` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_wishlist` (`user_id`,`product_id`),
  KEY `fk_wishlist_product` (`product_id`),
  CONSTRAINT `fk_wishlist_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_wishlist_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `articles`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `articles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `slug` varchar(150) NOT NULL UNIQUE,
  `content` text NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `author` varchar(50) NOT NULL DEFAULT 'Admin',
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `faqs`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `faqs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `question` varchar(255) NOT NULL,
  `answer` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `testimonials`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `rating` int(11) NOT NULL,
  `comment` text NOT NULL,
  `is_visible` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_testimonial_user` (`user_id`),
  CONSTRAINT `fk_testimonial_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `settings`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `app_name` varchar(100) NOT NULL DEFAULT 'FloraPremium',
  `app_description` text DEFAULT NULL,
  `bank_name` varchar(50) NOT NULL DEFAULT 'BCA',
  `bank_account_no` varchar(30) NOT NULL DEFAULT '8920194812',
  `bank_recipient` varchar(100) NOT NULL DEFAULT 'Siti Nurbayanti',
  `qris_url` varchar(255) DEFAULT 'qris_siti.png',
  `ewallet_no` varchar(30) NOT NULL DEFAULT '081234567890',
  `whatsapp_no` varchar(20) NOT NULL DEFAULT '6281234567890',
  `address` text DEFAULT NULL,
  `shipping_cost_flat` decimal(12,2) NOT NULL DEFAULT 15000.00,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Seeding Initial Data
-- --------------------------------------------------------

-- Seeding Default Users (Password: 'admin123' and 'user123' encrypted with password_hash)
INSERT INTO `users` (`id`, `username`, `password`, `full_name`, `email`, `phone`, `address`, `role`) VALUES
(1, 'admin', '$2y$10$9vFOnA/C6M9B92NfL2eRtu8uHn8WwK.H.7pA0TkyY/wB0.B0CgWwK', 'Siti Nurbayanti', 'admin@florapremium.com', '081298765432', 'Kec. Bogor Selatan, Kota Bogor, Jawa Barat', 'admin'),
(2, 'budi', '$2y$10$7v1bS.oIisTqWv9Nq2C6/eM/Msc827p1A0TkyY/wB0.B0CgWwK', 'Budi Santoso', 'budi@gmail.com', '085712345678', 'Jl. Pajajaran No. 45, Baranangsiang, Kota Bogor', 'user');

-- Seeding Categories
INSERT INTO `categories` (`id`, `name`, `slug`, `description`) VALUES
(1, 'Monstera', 'monstera', 'Tanaman hias berdaun indah dan ikonik dengan lubang estetis alami.'),
(2, 'Bonsai', 'bonsai', 'Seni mengerdilkan pohon hias premium dengan struktur s-shape bernilai seni tinggi.'),
(3, 'Calathea', 'calathea', 'Tanaman doa dengan motif daun yang eksotis dan bergerak mengikuti sinar matahari.'),
(4, 'Succulent', 'succulent', 'Tanaman hias berukuran mini yang mudah dirawat dan menyimpan air di daunnya.'),
(5, 'Aglonema', 'aglonema', 'Tanaman pembawa hoki dengan warna daun yang cerah kemerahan.');

-- Seeding Products
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `price`, `description`, `care_instructions`, `image_url`, `stock`, `is_flash_sale`, `flash_sale_price`, `is_best_seller`, `is_premium`) VALUES
(1, 1, 'Monstera Variegata Albo', 'monstera-variegata-albo', 1500000.00, 'Monstera Variegata Albo Premium dengan mutasi warna putih yang stabil dan sehat. Memiliki 4-5 daun aktif berukuran sedang.', 'Penyiraman: 1-2 kali seminggu\nSinar matahari: Bright indirect light\nKelembaban: Tinggi (>60%)', 'https://images.unsplash.com/photo-1614594975525-e45190c55d0b?w=600&auto=format&fit=crop&q=80', 5, 0, NULL, 1, 1),
(2, 2, 'Bonsai Beringin Kimeng S-Shape', 'bonsai-beringin-kimeng-s-shape', 3500000.00, 'Bonsai Beringin Kimeng dengan batang kokoh meliuk artistik (S-Shape) yang diproses selama bertahun-tahun. Pot keramik eksklusif.', 'Penyiraman: Setiap hari (pagi/sore)\nSinar matahari: Full sun\nPemangkasan: Berkala setiap bulan', 'https://images.unsplash.com/photo-1512428813824-f713c2411abb?w=600&auto=format&fit=crop&q=80', 2, 0, NULL, 1, 1),
(3, 3, 'Calathea Crimson Premium', 'calathea-crimson-premium', 450000.00, 'Calathea Crimson dengan daun berwarna ungu gelap menyala dipadu pinggiran hitam pekat. Tanaman segar dengan 6-8 helai daun rimbun.', 'Penyiraman: 2 hari sekali\nSinar matahari: Partial shade (teduh)\nMedia tanam: Humus lembab', 'https://images.unsplash.com/photo-1545167622-3a6ac756afa4?w=600&auto=format&fit=crop&q=80', 12, 1, 380000.00, 1, 0),
(4, 5, 'Aglonema Khanza Exotic', 'aglonema-khanza-exotic', 1200000.00, 'Aglonema Khanza merupakan jenis aglonema langka dengan tulang daun berwarna pink menyala dipadu warna hijau kekuningan yang sangat anggun.', 'Penyiraman: 3 hari sekali\nSinar matahari: Filtered sun\nPupuk: Dekastar 6 bulan sekali', 'https://images.unsplash.com/photo-1596547609652-9cf5d8d76921?w=600&auto=format&fit=crop&q=80', 4, 0, NULL, 0, 1),
(5, 4, 'Haworthia Cooperi Variegata', 'haworthia-cooperi-variegata', 250000.00, 'Sukulen Haworthia Cooperi dengan daun transparan menyerupai kristal air (window) dan memiliki guratan mutasi putih (variegata).', 'Penyiraman: 1 kali seminggu\nSinar matahari: Teras teduh\nMedia tanam: Pasir malang porous', 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=600&auto=format&fit=crop&q=80', 20, 1, 195000.00, 0, 0),
(6, 1, 'Monstera Thai Constellation', 'monstera-thai-constellation', 2800000.00, 'Monstera Thai Constellation dengan corak percikan krem (creamy) bagaikan rasi bintang di angkasa. Akar mapan, siap pajang.', 'Penyiraman: Seminggu sekali\nSinar matahari: Bright indirect light\nMedia tanam: Moss mix perlite', 'https://images.unsplash.com/photo-1614594975525-e45190c55d0b?w=600&auto=format&fit=crop&q=80', 3, 0, NULL, 1, 1);

-- Seeding Vouchers
INSERT INTO `vouchers` (`id`, `code`, `discount_percent`, `max_discount`, `min_purchase`, `expires_at`, `is_active`) VALUES
(1, 'PLANTLOVER', 20, 100000.00, 150000.00, '2026-12-31', 1),
(2, 'FLORAPREMIUM', 10, 500000.00, 1000000.00, '2026-12-31', 1),
(3, 'NEWUSER', 15, 30000.00, 50000.00, '2026-12-31', 1);

-- Seeding Web Settings
INSERT INTO `settings` (`id`, `app_name`, `app_description`, `bank_name`, `bank_account_no`, `bank_recipient`, `qris_url`, `ewallet_no`, `whatsapp_no`, `address`, `shipping_cost_flat`) VALUES
(1, 'FloraPremium', 'E-commerce penyedia tanaman hias premium terkurasi dan berkualitas tinggi untuk hunian mewah Anda.', 'Bank Central Asia (BCA)', '8920194812', 'Siti Nurbayanti', 'qris_siti.png', '081298765432', '6281298765432', 'Jl. Tajur Indah No. 12, Kel. Tajur, Kec. Bogor Timur, Kota Bogor, Jawa Barat 16141', 25000.00);

-- Seeding Articles
INSERT INTO `articles` (`id`, `title`, `slug`, `content`, `image_url`, `author`, `is_published`) VALUES
(1, '5 Cara Merawat Monstera Variegata Agar Mutasi Putih Tetap Stabil', 'cara-merawat-monstera-variegata', '<p>Monstera variegata merupakan salah satu tanaman hias premium paling populer di kalangan kolektor tanaman hias. Corak putihnya yang eksotis membuat harga tanaman ini melonjak tinggi. Namun, jika tidak dirawat dengan benar, mutasi putihnya bisa memudar atau bahkan mengalami pembusukan (gosong) karena kurangnya klorofil.</p><h5>1. Sinar Matahari yang Cukup dan Terang</h5><p>Tempatkan Monstera Variegata Anda di area yang menerima cahaya terang tetapi tidak langsung terpapar sinar matahari terik (Bright Indirect Light). Sinar matahari langsung akan membakar daun putih, sedangkan tempat yang terlalu gelap akan memicu daun baru tumbuh dominan hijau.</p><h5>2. Media Tanam Super Porous</h5><p>Gunakan campuran media tanam yang sangat porous. Anda bisa memadukan sekam bakar, perlite, cocopeat, andam, dan sedikit pupuk kandang. Media yang padat akan menahan air terlalu lama, berisiko menyebabkan busuk akar.</p><h5>3. Penyiraman Hanya Saat Kering</h5><p>Siram tanaman hanya ketika 2-3 cm lapisan atas media tanam sudah kering. Anda bisa menggunakan jari atau tusuk sate kayu untuk memastikannya. Air yang berlebihan adalah musuh utama tanaman ini.</p>', 'https://images.unsplash.com/photo-1614594975525-e45190c55d0b?w=600&auto=format&fit=crop&q=80', 'Siti Nurbayanti', 1),
(2, 'Panduan Memilih Media Tanam Terbaik Untuk Bonsai Beringin Kimeng', 'media-tanam-bonsai-kimeng', '<p>Memiliki Bonsai Beringin Kimeng dengan bentuk artistik memerlukan perawatan rutin, salah satunya adalah pemilihan media tanam. Bonsai tumbuh dalam pot yang sangat terbatas, sehingga media tanam yang dipilih harus mampu mensuplai nutrisi sekaligus menjaga kelembapan tanpa memicu genangan air.</p><h5>Karakteristik Media Tanam Bonsai</h5><p>Bonsai membutuhkan media yang memiliki aerasi yang baik dan retensi air yang cukup. Bahan yang sering direkomendasikan adalah Pasir Malang, Tanah Humus, dan Kompos dengan perbandingan 2:1:1.</p>', 'https://images.unsplash.com/photo-1512428813824-f713c2411abb?w=600&auto=format&fit=crop&q=80', 'Siti Nurbayanti', 1);

-- Seeding FAQs
INSERT INTO `faqs` (`id`, `question`, `answer`) VALUES
(1, 'Bagaimana proses pengiriman tanaman agar tetap aman sampai tujuan?', 'Setiap tanaman dibungkus dengan media tanam yang lembab (moss/cocopeat) dibalut plastik, daun dilindungi dengan kertas tebal, dan dikemas menggunakan box kardus tebal berserat ganda yang kokoh (double-wall box) atau kayu (opsional untuk tanaman besar). Kami menjamin kesegaran tanaman selama masa pengiriman maksimal 4 hari.'),
(2, 'Apakah ada garansi jika tanaman mati atau rusak saat diterima?', 'Ya, kami memberikan Garansi 100% Ganti Baru jika tanaman diterima dalam keadaan mati, busuk total, atau patah batang utama. Syarat klaim wajib menyertakan video unboxing utuh tanpa edit/jeda maksimal 24 jam sejak paket dinyatakan diterima oleh kurir.'),
(3, 'Bagaimana metode pembayaran yang didukung?', 'Kami mendukung pembayaran melalui Transfer Bank Otomatis (BCA), QRIS untuk semua e-wallet (DANA, OVO, GoPay, ShopeePay, LinkAja), dan Bayar di Tempat (COD) untuk wilayah Jabodetabek.');

-- Seeding Testimonials
INSERT INTO `testimonials` (`id`, `user_id`, `name`, `rating`, `comment`) VALUES
(1, 2, 'Budi Santoso', 5, 'Sangat puas belanja di FloraPremium! Monstera Variegata Albo sampai dalam keadaan sangat segar, packingnya juara rapi banget dibungkus kayu tebal. Seller juga ramah memberi panduan perawatan via WA. Recommended seller!'),
(2, 2, 'Santi Wijaya', 5, 'Bonsai Kimeng batangnya meliuk indah sekali persis di foto produk. Sudah dapet pot keramik tebal yang cantik. Sangat berkelas dipajang di ruang tamu.');

-- Seeding Sample Orders
INSERT INTO `orders` (`id`, `order_code`, `user_id`, `recipient_name`, `recipient_phone`, `shipping_address`, `shipping_city`, `courier`, `shipping_cost`, `discount_amount`, `subtotal`, `total_payment`, `payment_method`, `payment_status`, `order_status`, `tracking_number`) VALUES
(1, 'INV202607010001', 2, 'Budi Santoso', '085712345678', 'Jl. Pajajaran No. 45, Baranangsiang, Kota Bogor', 'Bogor', 'JNE YES', 25000.00, 100000.00, 1500000.00, 1425000.00, 'Transfer Bank (BCA)', 'paid', 'completed', 'REG-892019481'),
(2, 'INV202607130002', 2, 'Budi Santoso', '085712345678', 'Jl. Pajajaran No. 45, Baranangsiang, Kota Bogor', 'Bogor', 'JNE REG', 25000.00, 0.00, 450000.00, 475000.00, 'DANA', 'paid', 'processing', NULL);

-- Seeding Sample Order Items
INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`, `total_price`) VALUES
(1, 1, 1, 1, 1500000.00, 1500000.00),
(2, 2, 3, 1, 450000.00, 450000.00);

COMMIT;
