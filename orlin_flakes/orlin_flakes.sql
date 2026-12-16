-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 21 Okt 2026 pada 10.14
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `orlin_flakes`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `image`, `status`, `created_at`) VALUES
(1, 'Kue', 'Produk kue Orlin Flakes', NULL, 'aktif', '2026-10-12 02:33:43'),
(2, 'Cemilan', 'Produk cemilan Orlin Flakes', NULL, 'aktif', '2026-10-12 02:33:43'),
(3, 'Pasta', 'Produk olahan pasta Orlin Flakes', NULL, 'aktif', '2026-10-12 02:33:43');

-- --------------------------------------------------------

--
-- Struktur dari tabel `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(160) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('baru','diproses','dibalas','selesai') NOT NULL DEFAULT 'baru',
  `admin_notes` text DEFAULT NULL,
  `handled_by` int(11) DEFAULT NULL,
  `handled_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `customers`
--

INSERT INTO `customers` (`id`, `name`, `phone`, `email`, `address`, `created_at`, `updated_at`, `password`) VALUES
(1, 'Muhammad Fadli', '085722232253', 'fadli@gmail.com', 'jl.sadar 1, Kelurahan Lubang Buaya, Kecamatab Cipayung, jakarta timur 13810', '2026-10-15 05:47:01', '2026-10-21 07:18:24', '$2y$10$dz0.q/x7DTrDzeBx70BFr.TRKildDdlXgetClwPj8aExYyEkbhMLi');

-- --------------------------------------------------------

--
-- Struktur dari tabel `customer_interactions`
--

CREATE TABLE `customer_interactions` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `type` enum('chat','telepon','whatsapp','email','lainnya') NOT NULL,
  `notes` text DEFAULT NULL,
  `interaction_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `expenses`
--

CREATE TABLE `expenses` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `description` varchar(255) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `expense_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_code` varchar(30) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `order_date` datetime NOT NULL DEFAULT current_timestamp(),
  `preorder_date` date DEFAULT NULL,
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `shipping_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `shipping_distance_km` decimal(8,2) DEFAULT NULL,
  `shipping_service` enum('instant','regular','self_pickup') DEFAULT NULL,
  `discount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `order_status` enum('menunggu','diproses','siap','dikirim','selesai','dibatalkan') NOT NULL DEFAULT 'menunggu',
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `orders`
--

INSERT INTO `orders` (`id`, `order_code`, `customer_id`, `order_date`, `preorder_date`, `subtotal`, `shipping_cost`, `shipping_distance_km`, `shipping_service`, `discount`, `total`, `order_status`, `notes`) VALUES
(1, 'OF261021AE9B8C', 1, '2026-10-21 13:10:13', NULL, 10000.00, 4000.00, 2.00, 'regular', 0.00, 14000.00, 'menunggu', ''),
(2, 'OF2610215A5CD9', 1, '2026-10-21 14:18:24', NULL, 40000.00, 3500.00, 1.00, 'instant', 0.00, 43500.00, 'menunggu', '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_details`
--

CREATE TABLE `order_details` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `order_details`
--

INSERT INTO `order_details` (`id`, `order_id`, `product_id`, `quantity`, `price`, `subtotal`) VALUES
(1, 1, 8, 1, 10000.00, 10000.00),
(2, 2, 5, 10, 4000.00, 40000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `page_visits`
--

CREATE TABLE `page_visits` (
  `id` bigint(20) NOT NULL,
  `page_path` varchar(255) NOT NULL,
  `visited_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `payment_code` varchar(50) DEFAULT NULL,
  `method` enum('cash','transfer','qris','cod') NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `payment_date` datetime DEFAULT NULL,
  `status` enum('pending','dibayar','gagal','dikembalikan') NOT NULL DEFAULT 'pending',
  `proof` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `payments`
--

INSERT INTO `payments` (`id`, `order_id`, `payment_code`, `method`, `amount`, `payment_date`, `status`, `proof`) VALUES
(1, 1, 'OF261021AE9B8C-PAY', 'transfer', 14000.00, NULL, 'pending', 'uploads/payment_proofs/proof_1_8ed2eedb12fca440.png'),
(2, 2, 'OF2610215A5CD9-PAY', 'cod', 43500.00, NULL, 'pending', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `stock` int(11) NOT NULL DEFAULT 0,
  `min_stock` int(11) NOT NULL DEFAULT 0,
  `unit` varchar(30) NOT NULL DEFAULT 'pack',
  `image` varchar(255) DEFAULT NULL,
  `status` enum('tersedia','habis','nonaktif') NOT NULL DEFAULT 'tersedia',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `description`, `price`, `stock`, `min_stock`, `unit`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Brownies Fudgy', 'Brownies fudgy homemade', 35000.00, 20, 5, 'Pack', 'uploads/products/91bcf96b24a1904d0dcb2c73.jpg', 'tersedia', '2026-10-12 02:33:43', '2026-10-15 05:44:49'),
(2, 2, 'Soes Vla', 'Soes dengan isian vla', 3000.00, 20, 5, 'Pcs', 'uploads/products/f41e6789c3deb1b85a7dc7f2.jpg', 'tersedia', '2026-10-12 02:33:43', '2026-10-12 13:02:57'),
(3, 2, 'Soes Coklat', 'Soes dengan isian coklat', 4000.00, 20, 5, 'Pcs', 'uploads/products/b83a7ca74a0cda3e776e41e2.jpg', 'tersedia', '2026-10-12 02:33:43', '2026-10-12 13:02:02'),
(4, 2, 'Soes Buah', 'Soes dengan topping buah', 4000.00, 20, 5, 'Pcs', 'uploads/products/62a4a9ecbd1359772bb5ae5d.jpg', 'tersedia', '2026-10-12 02:33:43', '2026-10-15 05:44:49'),
(5, 2, 'Pie Buah', 'Pie dengan topping buah', 4000.00, 10, 5, 'Pcs', 'uploads/products/e3ba0375aaa892e98c1d97c8.jpg', 'habis', '2026-10-12 02:33:43', '2026-10-21 07:18:24'),
(6, 1, 'Roti Abon Gulung', 'Roti abon gulung homemade', 35000.00, 20, 5, 'Pack', 'uploads/products/a26da0d752912473302ac874.jpg', 'tersedia', '2026-10-12 02:33:43', '2026-10-15 05:44:49'),
(7, 1, 'Banana Crispy', 'Olahan pisang crispy', 35000.00, 20, 5, 'Pack', 'uploads/products/2472435b3c0b9b4d20603da3.jpg', 'tersedia', '2026-10-12 02:33:43', '2026-10-15 05:44:49'),
(8, 3, 'Makaroni Schotel', 'Makaroni schotel homemade', 10000.00, 19, 5, 'Pcs', 'uploads/products/206f994018af79c1378ede63.jpg', 'tersedia', '2026-10-12 02:33:43', '2026-10-21 06:10:13'),
(9, 3, 'Spaghetti Brulee', 'Spaghetti brulee homemade', 10000.00, 20, 5, 'Pcs', 'uploads/products/9386ab4a0e57fbf5ede8ec9b.jpg', 'tersedia', '2026-10-12 02:33:43', '2026-10-12 12:56:38'),
(10, 3, 'Beef Lasagna', 'Beef lasagna homemade', 13000.00, 20, 5, 'Pcs', 'uploads/products/037be97eeb6a25a048964613.jpg', 'tersedia', '2026-10-12 02:33:43', '2026-10-12 12:55:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `promos`
--

CREATE TABLE `promos` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `code` varchar(50) DEFAULT NULL,
  `discount_type` enum('persentase','nominal') NOT NULL,
  `discount_value` decimal(12,2) NOT NULL,
  `minimum_purchase` decimal(12,2) NOT NULL DEFAULT 0.00,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `promo_products`
--

CREATE TABLE `promo_products` (
  `id` int(11) NOT NULL,
  `promo_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `raw_materials`
--

CREATE TABLE `raw_materials` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `unit` varchar(30) NOT NULL,
  `stock` decimal(12,2) NOT NULL DEFAULT 0.00,
  `min_stock` decimal(12,2) NOT NULL DEFAULT 0.00,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `supplier` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `raw_materials`
--

INSERT INTO `raw_materials` (`id`, `name`, `unit`, `stock`, `min_stock`, `price`, `supplier`, `created_at`, `updated_at`) VALUES
(1, 'Terigu', 'kg', 10.00, 2.00, 14000.00, 'Supplier Umum', '2026-10-12 02:33:43', '2026-10-12 13:14:05'),
(2, 'Telur', 'kg', 10.00, 2.00, 26000.00, 'Supplier Umum', '2026-10-12 02:33:43', '2026-10-12 13:14:17'),
(3, 'Margarin', 'kg', 5.00, 1.00, 33000.00, 'Supplier Umum', '2026-10-12 02:33:43', '2026-10-12 13:14:33'),
(4, 'Maizena', 'kg', 5.00, 1.00, 22000.00, 'Supplier Umum', '2026-10-12 13:17:47', '2026-10-12 13:17:47'),
(5, 'Gula Pasir', 'kg', 7.00, 1.00, 17500.00, 'Supplier Umum', '2026-10-12 13:20:27', '2026-10-12 13:20:27'),
(6, 'Susu UHT', 'liter', 5.00, 1.00, 22000.00, 'Supplier Umum', '2026-10-12 13:21:08', '2026-10-12 13:21:08'),
(7, 'Puff Pastry', 'pack', 3.00, 1.00, 38000.00, 'Supplier Umum', '2026-10-12 13:21:57', '2026-10-12 13:23:14'),
(8, 'Keju', 'kg', 5.00, 1.00, 60000.00, 'Supplier Umum', '2026-10-12 13:23:06', '2026-10-12 13:23:06'),
(9, 'Abon Sapi', 'kg', 2.00, 1.00, 240000.00, 'Supplier Umum', '2026-10-12 13:23:47', '2026-10-12 13:23:47'),
(10, 'SKM', 'kaleng', 3.00, 1.00, 11000.00, 'Supplier Umum', '2026-10-12 13:24:37', '2026-10-12 13:24:37'),
(11, 'DCC', 'kg', 3.00, 1.00, 64000.00, 'Supplier Umum', '2026-10-12 13:25:18', '2026-10-12 13:25:18'),
(12, 'Coklat Bubuk', 'ons', 3.00, 1.00, 28000.00, 'Supplier Umum', '2026-10-12 13:26:23', '2026-10-12 13:26:23'),
(13, 'Spaghetti', 'kg', 3.00, 1.00, 23000.00, 'Supplier Umum', '2026-10-12 13:26:43', '2026-10-12 13:26:43'),
(14, 'Lasagna', 'pack', 3.00, 1.00, 23000.00, 'Supplier Umum', '2026-10-12 13:27:08', '2026-10-12 13:27:08'),
(15, 'Macaroni', 'kg', 3.00, 1.00, 22000.00, 'Supplier Umum', '2026-10-12 13:27:34', '2026-10-12 13:27:34'),
(16, 'Daging Giling', 'kg', 3.00, 1.00, 110000.00, 'Supplier Umum', '2026-10-12 13:28:23', '2026-10-12 13:28:23');

-- --------------------------------------------------------

--
-- Struktur dari tabel `returns`
--

CREATE TABLE `returns` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `reason` text NOT NULL,
  `type` enum('pengembalian','penukaran') NOT NULL,
  `status` enum('diajukan','diproses','disetujui','ditolak','selesai') NOT NULL DEFAULT 'diajukan',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `rating` tinyint(4) NOT NULL,
  `comment` text DEFAULT NULL,
  `status` enum('menunggu','ditampilkan','disembunyikan') NOT NULL DEFAULT 'menunggu',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `shipments`
--

CREATE TABLE `shipments` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `method` enum('self_pickup','delivery') NOT NULL,
  `address` text DEFAULT NULL,
  `shipping_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `shipping_distance_km` decimal(8,2) DEFAULT NULL,
  `shipping_service` enum('instant','regular','self_pickup') DEFAULT NULL,
  `recipient_name` varchar(100) DEFAULT NULL,
  `recipient_phone` varchar(20) DEFAULT NULL,
  `status` enum('menunggu','menunggu_konfirmasi','diproses','siap_diambil','sudah_diambil','dikirim','selesai') NOT NULL DEFAULT 'menunggu',
  `shipped_at` datetime DEFAULT NULL,
  `received_at` datetime DEFAULT NULL,
  `tracking_code` varchar(100) DEFAULT NULL,
  `pickup_time` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `shipments`
--

INSERT INTO `shipments` (`id`, `order_id`, `method`, `address`, `shipping_cost`, `shipping_distance_km`, `shipping_service`, `recipient_name`, `recipient_phone`, `status`, `shipped_at`, `received_at`, `tracking_code`, `pickup_time`) VALUES
(1, 1, 'delivery', 'jl.sadar 1, jakarta timur ', 4000.00, 2.00, 'regular', 'Muhammad Fadli', '085722232253', 'menunggu', NULL, NULL, NULL, NULL),
(2, 2, 'delivery', 'jl.sadar 1, Kelurahan Lubang Buaya, Kecamatab Cipayung, jakarta timur 13810', 3500.00, 1.00, 'instant', 'Muhammad Fadli', '085722232253', 'menunggu', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `stock_movements`
--

CREATE TABLE `stock_movements` (
  `id` int(11) NOT NULL,
  `material_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `type` enum('masuk','keluar','penyesuaian') NOT NULL,
  `quantity` decimal(12,2) NOT NULL,
  `description` text DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('owner','admin','kasir','produksi','stok','marketing') NOT NULL DEFAULT 'admin',
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `password`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Admin Orlin Flakes', 'admin', 'admin@orlinflakes.local', '$2y$10$0C0LZ9lRRLWl8gDF0M6ghuZmgT9HB5LzsKb/bsmD4gTngyPCNY50q', 'admin', 'aktif', '2026-10-12 03:06:55', '2026-10-12 03:06:55');

-- --------------------------------------------------------

--
-- Struktur dari tabel `website_settings`
--

CREATE TABLE `website_settings` (
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `website_settings`
--

INSERT INTO `website_settings` (`setting_key`, `setting_value`, `updated_at`) VALUES
('contact_address', 'Jl.rajawali 7 No.16,Perumnas 1 Bekasi Selatan', '2026-10-13 06:33:11'),
('contact_email', 'Orlin_Flakes@gmail.com', '2026-10-13 04:18:15'),
('contact_phone', '087869067889', '2026-10-13 04:28:30'),
('favicon_url', '', '2026-10-13 04:18:15'),
('logo_url', '', '2026-10-13 04:18:15'),
('map_url', 'https://maps.app.goo.gl/Hx4YuREoPLfrj36SA', '2026-10-14 08:45:36'),
('privacy_policy', '', '2026-10-13 04:18:15'),
('site_name', '', '2026-10-14 08:45:36'),
('tagline', '', '2026-10-14 08:45:36'),
('terms_conditions', '', '2026-10-13 04:18:15');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_contact_customer` (`customer_id`),
  ADD KEY `idx_contact_status` (`status`),
  ADD KEY `fk_contact_staff` (`handled_by`);

--
-- Indeks untuk tabel `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `customer_interactions`
--
ALTER TABLE `customer_interactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_code` (`order_code`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indeks untuk tabel `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indeks untuk tabel `page_visits`
--
ALTER TABLE `page_visits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_page_visits_date` (`visited_at`);

--
-- Indeks untuk tabel `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_product_category` (`category_id`);

--
-- Indeks untuk tabel `promos`
--
ALTER TABLE `promos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indeks untuk tabel `promo_products`
--
ALTER TABLE `promo_products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_promo_product` (`promo_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indeks untuk tabel `raw_materials`
--
ALTER TABLE `raw_materials`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `returns`
--
ALTER TABLE `returns`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indeks untuk tabel `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indeks untuk tabel `shipments`
--
ALTER TABLE `shipments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indeks untuk tabel `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `material_id` (`material_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `website_settings`
--
ALTER TABLE `website_settings`
  ADD PRIMARY KEY (`setting_key`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `customer_interactions`
--
ALTER TABLE `customer_interactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `page_visits`
--
ALTER TABLE `page_visits`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `promos`
--
ALTER TABLE `promos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `promo_products`
--
ALTER TABLE `promo_products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `raw_materials`
--
ALTER TABLE `raw_materials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `returns`
--
ALTER TABLE `returns`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `shipments`
--
ALTER TABLE `shipments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `stock_movements`
--
ALTER TABLE `stock_movements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD CONSTRAINT `fk_contact_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_contact_staff` FOREIGN KEY (`handled_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `customer_interactions`
--
ALTER TABLE `customer_interactions`
  ADD CONSTRAINT `customer_interactions_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `customer_interactions_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `expenses`
--
ALTER TABLE `expenses`
  ADD CONSTRAINT `expenses_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_product_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `promo_products`
--
ALTER TABLE `promo_products`
  ADD CONSTRAINT `promo_products_ibfk_1` FOREIGN KEY (`promo_id`) REFERENCES `promos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `promo_products_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `returns`
--
ALTER TABLE `returns`
  ADD CONSTRAINT `returns_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `returns_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_3` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `shipments`
--
ALTER TABLE `shipments`
  ADD CONSTRAINT `shipments_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD CONSTRAINT `stock_movements_ibfk_1` FOREIGN KEY (`material_id`) REFERENCES `raw_materials` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `stock_movements_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `stock_movements_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
