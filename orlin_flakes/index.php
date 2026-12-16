<?php
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/auth.php';
require_login();
$pageTitle = 'Dashboard';
$productCount = (int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$customerCount = (int)$pdo->query('SELECT COUNT(*) FROM customers')->fetchColumn();
$orderCount = (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE order_status <> 'dibatalkan'")->fetchColumn();
$lowStock = (int)$pdo->query('SELECT COUNT(*) FROM products WHERE stock <= min_stock AND status <> "nonaktif"')->fetchColumn();
$sales = (float)$pdo->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE order_status <> 'dibatalkan' AND MONTH(order_date)=MONTH(CURRENT_DATE()) AND YEAR(order_date)=YEAR(CURRENT_DATE())")->fetchColumn();
$recent = $pdo->query("SELECT o.id,o.order_code,o.order_date,o.total,o.order_status,c.name customer_name FROM orders o JOIN customers c ON c.id=o.customer_id ORDER BY o.id DESC LIMIT 6")->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<div class="stats">
 <div class="stat"><div class="label">Total Produk</div><div class="value"><?= number_format($productCount) ?></div><div class="hint">Produk terdaftar</div></div>
 <div class="stat"><div class="label">Total Pelanggan</div><div class="value"><?= number_format($customerCount) ?></div><div class="hint">Pelanggan tersimpan</div></div>
 <div class="stat"><div class="label">Pesanan Aktif</div><div class="value"><?= number_format($orderCount) ?></div><div class="hint">Tidak termasuk pesanan batal</div></div>
 <div class="stat"><div class="label">Stok Menipis</div><div class="value"><?= number_format($lowStock) ?></div><div class="hint">Produk di bawah stok minimum</div></div>
</div>
<div class="panel"><div class="panel-head"><div><h2>Ringkasan Penjualan Bulan Ini</h2><p style="color:#778198;margin-bottom:0">Total nilai pesanan yang tidak dibatalkan.</p></div><strong style="font-size:24px;color:#536dfe">Rp <?= number_format($sales,0,',','.') ?></strong></div></div>
<div class="panel"><div class="panel-head"><h2>Pesanan Terbaru</h2><a class="btn secondary" href="orders.php">Lihat semua</a></div><div class="table-wrap"><table><thead><tr><th>Kode</th><th>Pelanggan</th><th>Tanggal</th><th>Total</th><th>Status</th></tr></thead><tbody>
<?php if (!$recent): ?><tr><td colspan="5" class="empty">Belum ada pesanan. Pesanan bisa ditambahkan dari menu Pesanan.</td></tr><?php else: foreach ($recent as $r): ?><tr><td><b><?= htmlspecialchars($r['order_code']) ?></b></td><td><?= htmlspecialchars($r['customer_name']) ?></td><td><?= htmlspecialchars($r['order_date']) ?></td><td>Rp <?= number_format((float)$r['total'],0,',','.') ?></td><td><span class="badge"><?= htmlspecialchars($r['order_status']) ?></span></td></tr><?php endforeach; endif; ?>
</tbody></table></div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
