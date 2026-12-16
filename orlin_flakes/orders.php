<?php
require __DIR__.'/config/database.php';require __DIR__.'/includes/auth.php';require_login();$pageTitle='Pesanan';
function ord_done($m){$_SESSION['flash']=$m;header('Location: orders.php');exit;}
if($_SERVER['REQUEST_METHOD']==='POST'){$act=$_POST['action']??'save';if($act==='status'){$id=(int)($_POST['id']??0);$status=$_POST['order_status']??'menunggu';$allowed=['menunggu','diproses','siap','dikirim','selesai','dibatalkan'];if(!in_array($status,$allowed,true))ord_done('Status tidak valid.');$s=$pdo->prepare('UPDATE orders SET order_status=? WHERE id=?');$s->execute([$status,$id]);ord_done('Status pesanan diperbarui.');}
$customer=(int)($_POST['customer_id']??0);$product=(int)($_POST['product_id']??0);$qty=(int)($_POST['quantity']??0);$preorder=$_POST['preorder_date']?:null;$method=$_POST['method']??'self_pickup';$address=trim($_POST['address']??'');$shipping=(float)($_POST['shipping_cost']??0);$notes=trim($_POST['notes']??'');
if(!$customer||!$product||$qty<1||$shipping<0)ord_done('Pelanggan, produk, jumlah, dan biaya pengiriman harus benar.');
try{$pdo->beginTransaction();$s=$pdo->prepare('SELECT id,name,price,stock FROM products WHERE id=? FOR UPDATE');$s->execute([$product]);$p=$s->fetch();if(!$p)throw new Exception('Produk tidak ditemukan.');if($p['stock']<$qty)throw new Exception('Stok produk tidak cukup.');
$code='OF-'.date('ymd').'-'.strtoupper(bin2hex(random_bytes(2)));$subtotal=(float)$p['price']*$qty;$total=$subtotal+$shipping;
$s=$pdo->prepare("INSERT INTO orders(order_code,customer_id,preorder_date,subtotal,shipping_cost,total,notes) VALUES(?,?,?,?,?,?,?)");$s->execute([$code,$customer,$preorder,$subtotal,$shipping,$total,$notes]);$orderId=(int)$pdo->lastInsertId();
$s=$pdo->prepare('INSERT INTO order_details(order_id,product_id,quantity,price,subtotal) VALUES(?,?,?,?,?)');$s->execute([$orderId,$product,$qty,$p['price'],$subtotal]);
$s=$pdo->prepare('UPDATE products SET stock=stock-?,status=IF(stock-?>0,"tersedia","habis") WHERE id=?');$s->execute([$qty,$qty,$product]);
$s=$pdo->prepare("INSERT INTO payments(order_id,method,amount,status) VALUES(?,?,?,'pending')");$s->execute([$orderId,$_POST['payment_method']??'transfer',$total]);
$s=$pdo->prepare('INSERT INTO shipments(order_id,method,address,shipping_cost,recipient_name,recipient_phone) VALUES(?,?,?,?,?,?)');$s->execute([$orderId,$method,$address,$shipping,trim($_POST['recipient_name']??''),trim($_POST['recipient_phone']??'')]);
$pdo->commit();ord_done("Pesanan $code berhasil dibuat. Stok produk telah dikurangi.");
}catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();ord_done('Pesanan gagal dibuat: '.$e->getMessage());}}
$customers=$pdo->query('SELECT id,name,phone FROM customers ORDER BY name')->fetchAll();$products=$pdo->query("SELECT id,name,price,stock FROM products WHERE status <> 'nonaktif' ORDER BY name")->fetchAll();
$rows=$pdo->query("
    SELECT
        o.*,
        c.name AS customer_name,
        GROUP_CONCAT(
            CONCAT(p.name, ' (', od.quantity, ' pcs)')
            SEPARATOR ', '
        ) AS product_names
    FROM orders o
    JOIN customers c ON c.id = o.customer_id
    LEFT JOIN order_details od ON od.order_id = o.id
    LEFT JOIN products p ON p.id = od.product_id
    GROUP BY o.id
    ORDER BY o.id DESC
")->fetchAll();require __DIR__.'/includes/header.php';?>
<div class="panel"><div class="panel-head"><h2>Buat Pesanan Baru</h2></div><?php if(!$customers||!$products):?><p>Tambahkan minimal satu pelanggan dan satu produk sebelum membuat pesanan.</p><?php else:?><form method="post"><div class="form-grid">
<div class="field"><label>Pelanggan *</label><select name="customer_id" required><option value="">Pilih pelanggan</option><?php foreach($customers as $c):?><option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name'].' — '.$c['phone']) ?></option><?php endforeach;?></select></div>
<div class="field"><label>Produk *</label><select name="product_id" required><?php foreach($products as $p):?><option value="<?= $p['id'] ?>" <?= $p['stock']<1?'disabled':'' ?>><?= htmlspecialchars($p['name']) ?> — Rp <?= number_format((float)$p['price'],0,',','.') ?> (stok <?= (int)$p['stock'] ?>)</option><?php endforeach;?></select></div>
<div class="field"><label>Jumlah *</label><input type="number" name="quantity" min="1" value="1" required></div><div class="field"><label>Tanggal pre-order</label><input type="date" name="preorder_date" min="<?= date('Y-m-d') ?>"></div>
<div class="field"><label>Metode pemenuhan</label><select name="method"><option value="self_pickup">Self pick-up</option><option value="delivery">Delivery</option></select></div><div class="field"><label>Metode pembayaran</label><select name="payment_method"><option value="transfer">Transfer</option><option value="qris">QRIS</option><option value="cash">Cash</option><option value="cod">COD</option></select></div>
<div class="field"><label>Nama penerima</label><input name="recipient_name"></div><div class="field"><label>Telepon penerima</label><input name="recipient_phone"></div><div class="field"><label>Biaya pengiriman (Rp)</label><input type="number" name="shipping_cost" min="0" value="0"></div><div class="field"><label>Alamat pengiriman / pickup</label><input name="address"></div><div class="field full"><label>Catatan</label><textarea name="notes" rows="2"></textarea></div></div><p style="color:#778198">Catatan: formulir ini membuat satu jenis produk per pesanan. Untuk keranjang multi-produk, perlu pengembangan lanjutan.</p><button class="btn">Simpan Pesanan</button></form><?php endif;?></div>
<div class="panel"><div class="panel-head"><h2>Daftar Pesanan</h2></div><div class="table-wrap"><table><thead><tr><th>Kode</th><th>Pelanggan</th><th>Produk</th><th>Tanggal</th><th>Total</th><th>Status</th><th>Ubah Status</th></tr></thead><tbody><?php if(!$rows):?><tr><td colspan="7" class="empty">Belum ada pesanan.</td></tr><?php endif;foreach($rows as $r):?><tr><td><b><?= htmlspecialchars($r['order_code']) ?></b></td><td><?= htmlspecialchars($r['customer_name']) ?></td><td><?= htmlspecialchars($r['product_names'] ?? '-') ?></td><td><?= htmlspecialchars($r['order_date']) ?></td><td>Rp <?= number_format((float)$r['total'],0,',','.') ?></td><td><span class="badge"><?= htmlspecialchars($r['order_status']) ?></span></td><td><form method="post" class="actions"><input type="hidden" name="action" value="status"><input type="hidden" name="id" value="<?= $r['id'] ?>"><select name="order_status"><?php foreach(['menunggu','diproses','siap','dikirim','selesai','dibatalkan'] as $st):?><option value="<?= $st ?>" <?= $st===$r['order_status']?'selected':'' ?>><?= $st ?></option><?php endforeach;?></select><button class="btn secondary small">Update</button></form></td></tr><?php endforeach;?></tbody></table></div></div>
<?php require __DIR__.'/includes/footer.php';?>
