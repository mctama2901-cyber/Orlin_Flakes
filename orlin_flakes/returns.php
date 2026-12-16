<?php
require __DIR__.'/config/database.php'; require __DIR__.'/includes/auth.php'; require_login();
$pageTitle='Pengembalian & Penukaran';
function ret_done($m){$_SESSION['flash']=$m;header('Location: returns.php');exit;}
if($_SERVER['REQUEST_METHOD']==='POST'){
 $act=$_POST['action']??'save'; $id=(int)($_POST['id']??0);
 if($act==='status'){
  $st=$_POST['status']??'diajukan';
  if(!in_array($st,['diajukan','diproses','disetujui','ditolak','selesai'],true))ret_done('Status tidak valid.');
  $q=$pdo->prepare('UPDATE returns SET status=? WHERE id=?');$q->execute([$st,$id]);ret_done('Status pengembalian diperbarui.');
 }
 if($act==='delete'){$q=$pdo->prepare('DELETE FROM returns WHERE id=?');$q->execute([$id]);ret_done('Pengajuan dihapus.');}
 $order=(int)($_POST['order_id']??0);$customer=(int)($_POST['customer_id']??0);$type=$_POST['type']??'pengembalian';$reason=trim($_POST['reason']??'');
 if(!$order||!$customer||$reason===''||!in_array($type,['pengembalian','penukaran'],true))ret_done('Lengkapi data pengajuan.');
 $q=$pdo->prepare('INSERT INTO returns(order_id,customer_id,reason,type) VALUES(?,?,?,?)');$q->execute([$order,$customer,$reason,$type]);ret_done('Pengajuan ditambahkan.');
}
$orders=$pdo->query('SELECT o.id,o.order_code,o.customer_id,c.name FROM orders o JOIN customers c ON c.id=o.customer_id ORDER BY o.id DESC')->fetchAll();
$rows=$pdo->query('SELECT r.*,o.order_code,c.name customer_name FROM returns r JOIN orders o ON o.id=r.order_id JOIN customers c ON c.id=r.customer_id ORDER BY r.id DESC')->fetchAll();
require __DIR__.'/includes/header.php';?>
<div class="panel"><div class="panel-head"><h2>Tambah Pengembalian / Penukaran</h2></div><form method="post"><div class="form-grid">
<div class="field"><label>Pesanan *</label><select name="order_id" required><option value="">Pilih pesanan</option><?php foreach($orders as $o):?><option value="<?=$o['id']?>"><?=htmlspecialchars($o['order_code'].' — '.$o['name'])?></option><?php endforeach;?></select></div>
<div class="field"><label>Jenis *</label><select name="type"><option value="pengembalian">Pengembalian</option><option value="penukaran">Penukaran</option></select></div>
<div class="field full"><label>Alasan *</label><textarea name="reason" rows="2" required></textarea></div></div><p><button class="btn">Simpan Pengajuan</button></p></form></div>
<div class="panel"><div class="panel-head"><h2>Daftar Pengembalian & Penukaran</h2></div><div class="table-wrap"><table><thead><tr><th>Pesanan</th><th>Pelanggan</th><th>Jenis</th><th>Alasan</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php if(!$rows):?><tr><td colspan="7" class="empty">Belum ada pengajuan.</td></tr><?php endif;foreach($rows as $r):?><tr><td><?=htmlspecialchars($r['order_code'])?></td><td><?=htmlspecialchars($r['customer_name'])?></td><td><?=htmlspecialchars(ucfirst($r['type']))?></td><td><?=htmlspecialchars($r['reason'])?></td><td><?=htmlspecialchars($r['created_at'])?></td><td><form method="post" class="actions"><input type="hidden" name="action" value="status"><input type="hidden" name="id" value="<?=$r['id']?>"><select name="status"><?php foreach(['diajukan','diproses','disetujui','ditolak','selesai'] as $st):?><option value="<?=$st?>" <?=$st===$r['status']?'selected':''?>><?=$st?></option><?php endforeach;?></select><button class="btn secondary small">Update</button></form></td><td><form method="post" onsubmit="return confirm('Hapus pengajuan ini?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$r['id']?>"><button class="btn danger small">Hapus</button></form></td></tr><?php endforeach;?></tbody></table></div></div>
<?php require __DIR__.'/includes/footer.php';?>