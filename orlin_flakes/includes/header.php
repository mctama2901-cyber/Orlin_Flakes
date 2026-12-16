<?php
require_once __DIR__ . '/auth.php';
require_login();
$pageTitle = $pageTitle ?? 'Dashboard';
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($pageTitle) ?> | Orlin Flakes ERP</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="app">
<aside class="sidebar">
  <div class="brand"><span class="brand-mark">OF</span><div><strong>ORLIN FLAKES</strong><small>ERP MANAGEMENT</small></div></div>
  <nav>
    <a href="index.php">▦ Dashboard</a>
    <a href="products.php">▣ Manajemen Produk</a>
    <a href="categories.php">▤ Manajemen Kategori</a>
    <a href="stock.php">▥ Manajemen Stok</a>
    <a href="materials.php">▥ Bahan Baku</a>
    <a href="customers.php">♙ Manajemen Pelanggan</a>
    <a href="crm.php">♡ CRM Pelanggan</a>
    <a href="contact_messages.php">✉ Manajemen Pesan Kontak</a>
    <a href="testimonials.php">★ Manajemen Testimoni</a>
    <a href="orders.php">▧ Manajemen Pesanan</a>
    <a href="returns.php">↩ Pengembalian & Penukaran</a>
    <a href="payments.php">◇ Manajemen Pembayaran</a>
    <a href="shipments.php">➤ Manajemen Pengiriman</a>
    <a href="track_order.php" target="_blank">⌕ Lacak Pesanan</a>
    <a href="users.php">♟ Pengguna & Hak Akses</a>
    <a href="settings.php">⚙ Pengaturan Website</a>
    <a href="reports.php">Rp Laporan Keuangan</a>
    <a href="analytics.php">▥ Analitik & Statistik</a>
    <a href="expenses.php">Rp Pengeluaran</a>
  </nav>
  <div class="sidebar-bottom"><small>Masuk sebagai</small><strong><?= htmlspecialchars(current_user_name()) ?></strong><a href="logout.php">Keluar ↗</a></div>
</aside>
<main class="main">
<header class="topbar"><div><small>ERP / ORLIN FLAKES</small><h1><?= htmlspecialchars($pageTitle) ?></h1></div><div class="user-chip">● <?= htmlspecialchars(current_user_name()) ?></div></header>
<?php if (!empty($_SESSION['flash'])): ?><div class="notice"><?= htmlspecialchars($_SESSION['flash']); unset($_SESSION['flash']); ?></div><?php endif; ?>
