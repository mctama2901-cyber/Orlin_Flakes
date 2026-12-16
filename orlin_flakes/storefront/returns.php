<?php
require __DIR__.'/bootstrap.php';require_customer();
$error='';$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $order=(int)($_POST['order_id']??0);$type=$_POST['type']??'';$reason=trim($_POST['reason']??'');
 $q=$pdo->prepare('SELECT id FROM orders WHERE id=? AND customer_id=?');$q->execute([$order,$_SESSION['customer_id']]);
 if(!$q->fetch()||!in_array($type,['pengembalian','penukaran'],true)||$reason==='')$error='Pilih pesanan dan lengkapi alasan pengajuan.';
 else {$q=$pdo->prepare('INSERT INTO returns(order_id,customer_id,reason,type) VALUES(?,?,?,?)');$q->execute([$order,$_SESSION['customer_id'],$reason,$type]);$msg='Pengajuan berhasil dikirim. Admin akan memprosesnya.';}
}
$q=$pdo->prepare('SELECT id,order_code,order_date,order_status FROM orders WHERE customer_id=? ORDER BY order_date DESC');$q->execute([$_SESSION['customer_id']]);$orders=$q->fetchAll();
$q=$pdo->prepare('SELECT r.*,o.order_code FROM returns r JOIN orders o ON o.id=r.order_id WHERE r.customer_id=? ORDER BY r.created_at DESC');$q->execute([$_SESSION['customer_id']]);$rows=$q->fetchAll();
page_start('Pengembalian & Penukaran');?>
<div class="page-wrap"><div class="breadcrumb"><a href="account.php">Akun Saya</a> / Pengembalian & Penukaran</div><h1 class="page-title">Pengembalian & penukaran.</h1><p class="page-intro">Ajukan permintaan untuk pesananmu dan pantau statusnya di bawah.</p>
<?php if($msg):?><div class="notice"><?=e($msg)?></div><?php endif;?><?php if($error):?><div class="notice error"><?=e($error)?></div><?php endif;?>
<section class="panel"><h2>Buat pengajuan</h2><form method="post" class="stack"><div class="field"><label>Pesanan</label><select name="order_id" required><option value="">Pilih pesanan</option><?php foreach($orders as $o):?><option value="<?=(int)$o['id']?>"><?=e($o['order_code'].' — '.$o['order_date'].' ('.$o['order_status'].')')?></option><?php endforeach;?></select></div><div class="field"><label>Jenis pengajuan</label><select name="type" required><option value="pengembalian">Pengembalian</option><option value="penukaran">Penukaran</option></select></div><div class="field"><label>Alasan pengajuan</label><textarea name="reason" rows="4" required maxlength="2000" placeholder="Jelaskan alasan pengembalian atau penukaran"></textarea></div><button class="btn">Kirim Pengajuan</button></form></section>
<section class="panel" style="margin-top:20px"><h2>Riwayat pengajuan</h2><div class="table-wrap"><table><thead><tr><th>Pesanan</th><th>Jenis</th><th>Alasan</th><th>Tanggal</th><th>Status</th></tr></thead><tbody><?php if(!$rows):?><tr><td colspan="5" class="empty-state">Belum ada pengajuan.</td></tr><?php endif;?><?php foreach($rows as $r):?><tr><td><?=e($r['order_code'])?></td><td><?=e(ucfirst($r['type']))?></td><td><?=e($r['reason'])?></td><td><?=e($r['created_at'])?></td><td><span class="badge"><?=e($r['status'])?></span></td></tr><?php endforeach;?></tbody></table></div></section></div><?php page_end();?>