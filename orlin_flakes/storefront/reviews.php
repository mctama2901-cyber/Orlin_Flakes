<?php
require __DIR__.'/bootstrap.php';
$error='';$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 require_customer();
 $product=(int)($_POST['product_id']??0);$rating=(int)($_POST['rating']??0);$comment=trim($_POST['comment']??'');
 $q=$pdo->prepare("SELECT id FROM products WHERE id=? AND status='tersedia'");$q->execute([$product]);
 if(!$q->fetch()||$rating<1||$rating>5||$comment==='')$error='Pilih produk, rating 1–5, dan tulis testimoni terlebih dahulu.';
 else {
  try{$q=$pdo->prepare("INSERT INTO reviews(customer_id,product_id,rating,comment,status) VALUES(?,?,?,?, 'menunggu')");$q->execute([$_SESSION['customer_id'],$product,$rating,$comment]);$msg='Terima kasih! Testimoni sudah dikirim dan menunggu persetujuan admin sebelum ditampilkan.';}
  catch(Throwable $e){$error='Testimoni belum berhasil disimpan. Pastikan tabel reviews tersedia di database.';}
 }
}
$reviews=$pdo->query("SELECT r.*,c.name customer_name,p.name product_name FROM reviews r JOIN customers c ON c.id=r.customer_id JOIN products p ON p.id=r.product_id WHERE r.status='ditampilkan' ORDER BY r.created_at DESC LIMIT 50")->fetchAll();
$products=$pdo->query("SELECT id,name FROM products WHERE status='tersedia' ORDER BY name")->fetchAll();
page_start('Testimoni Pelanggan');?>
<div class="page-wrap"><span class="eyebrow">Cerita pelanggan</span><h1 class="page-title">Kata mereka tentang Orlin.</h1><p class="page-intro">Punya pengalaman menikmati produk Orlin Flakes? Kirim testimoni kamu melalui formulir di bawah. Testimoni akan tampil setelah disetujui admin.</p>
<?php if($msg):?><div class="notice"><?=e($msg)?></div><?php endif;?><?php if($error):?><div class="notice error"><?=e($error)?></div><?php endif;?>
<section class="panel" style="margin-bottom:24px"><h2>Kirim Testimoni Pelanggan</h2>
<?php if(customer_logged_in()):?><form method="post" class="stack"><div class="field"><label>Produk yang diulas</label><select name="product_id" required><option value="">Pilih produk</option><?php foreach($products as $p):?><option value="<?=(int)$p['id']?>"><?=e($p['name'])?></option><?php endforeach;?></select></div><div class="field"><label>Penilaian</label><select name="rating" required><option value="">Pilih bintang</option><?php for($i=5;$i>=1;$i--):?><option value="<?=$i?>"><?=$i?> bintang</option><?php endfor;?></select></div><div class="field"><label>Testimoni kamu</label><textarea name="comment" rows="4" required maxlength="2000" placeholder="Ceritakan pengalamanmu dengan produk Orlin Flakes..."></textarea></div><button class="btn">Kirim Testimoni →</button></form><?php else:?><p class="muted">Silakan masuk atau daftar sebagai pelanggan terlebih dahulu untuk mengirim testimoni.</p><a class="btn" href="login.php?next=reviews.php">Masuk untuk Mengirim Testimoni</a><?php endif;?></section>
<h2 class="section-title">Testimoni pelanggan</h2><div class="products-grid" style="grid-template-columns:repeat(auto-fit,minmax(230px,1fr))"><?php foreach($reviews as $r):?><article class="panel"><div style="color:var(--brown);font-size:18px"><?=str_repeat('★',max(0,min(5,(int)$r['rating'])))?></div><p class="muted">“<?=e($r['comment'])?>”</p><b><?=e($r['customer_name'])?></b><p class="muted" style="font-size:11px">Produk: <?=e($r['product_name'])?></p></article><?php endforeach;?></div><?php if(!$reviews):?><div class="empty-state">Belum ada testimoni yang ditampilkan. Jadilah pelanggan pertama yang berbagi pengalaman!</div><?php endif;?></div><?php page_end();?>