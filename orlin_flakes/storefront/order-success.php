<?php
require __DIR__.'/bootstrap.php';require_customer();
$code=trim($_GET['code']??$_POST['code']??'');$error='';$msg='';
$s=$pdo->prepare('SELECT o.*,p.id payment_id,p.method,p.status payment_status,p.proof FROM orders o LEFT JOIN payments p ON p.order_id=o.id WHERE o.order_code=? AND o.customer_id=?');
$s->execute([$code,$_SESSION['customer_id']]);$o=$s->fetch();$pickupInfo=null;if($o){$q=$pdo->prepare("SELECT s.*,o.preorder_date FROM shipments s JOIN orders o ON o.id=s.order_id WHERE o.id=? AND s.method='self_pickup'");$q->execute([$o['id']]);$pickupInfo=$q->fetch();}
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_FILES['proof']) && $o){
 if(!in_array($o['method'],['transfer','qris'],true)) $error='Unggah bukti hanya tersedia untuk transfer bank atau QRIS.';
 elseif(($_FILES['proof']['error'] ?? UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_OK) {
   $uploadError=(int)($_FILES['proof']['error'] ?? UPLOAD_ERR_NO_FILE);
   $error=match($uploadError){UPLOAD_ERR_INI_SIZE,UPLOAD_ERR_FORM_SIZE=>'Ukuran file melebihi batas server. Coba gambar di bawah 2 MB.',UPLOAD_ERR_NO_FILE=>'Pilih gambar bukti pembayaran terlebih dahulu.',UPLOAD_ERR_PARTIAL=>'Upload terputus. Coba unggah ulang.',UPLOAD_ERR_NO_TMP_DIR=>'Folder temporary PHP tidak tersedia.',UPLOAD_ERR_CANT_WRITE=>'PHP gagal menulis file sementara.',default=>'Upload gagal (kode '.$uploadError.').'};
 }
 elseif($_FILES['proof']['size']>5*1024*1024) $error='Ukuran file maksimal 5 MB.';
 else {
  $tmp=$_FILES['proof']['tmp_name'];
  if(!is_uploaded_file($tmp)) $error='File upload tidak valid. Pilih file dari perangkatmu.';
  else {
   $mime=(new finfo(FILEINFO_MIME_TYPE))->file($tmp);
   $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','application/pdf'=>'pdf'][$mime]??'';
   if(!$ext)$error='Format file harus JPG, PNG, WEBP, atau PDF.';
   else {
    $dir=dirname(__DIR__).DIRECTORY_SEPARATOR.'uploads'.DIRECTORY_SEPARATOR.'payment_proofs';
    if(!is_dir($dir) && !@mkdir($dir,0775,true) && !is_dir($dir)) $error='Folder penyimpanan bukti tidak bisa dibuat: '.$dir.'. Periksa izin folder uploads.';
    elseif(!is_writable($dir)) $error='Folder penyimpanan bukti tidak bisa ditulis oleh Apache: '.$dir.'. Periksa izin folder uploads.';
    else {
     $name='proof_'.$o['payment_id'].'_'.bin2hex(random_bytes(8)).'.'.$ext;
     if(move_uploaded_file($tmp,$dir.DIRECTORY_SEPARATOR.$name)){
      $relative='uploads/payment_proofs/'.$name;
      try {$q=$pdo->prepare('UPDATE payments SET proof=? WHERE id=?');$q->execute([$relative,$o['payment_id']]);$msg='Bukti pembayaran berhasil disimpan dan masuk ke Manajemen Pembayaran ERP.';$s->execute([$code,$_SESSION['customer_id']]);$o=$s->fetch();$pickupInfo=null;if($o){$q=$pdo->prepare("SELECT s.*,o.preorder_date FROM shipments s JOIN orders o ON o.id=s.order_id WHERE o.id=? AND s.method='self_pickup'");$q->execute([$o['id']]);$pickupInfo=$q->fetch();}}
      catch(Throwable $e){@unlink($dir.DIRECTORY_SEPARATOR.$name);$error='File berhasil diterima tetapi database gagal menyimpan lokasinya. Periksa kolom payments.proof.';}
     } else $error='Apache gagal memindahkan file upload ke folder bukti. Periksa izin folder uploads/payment_proofs dan pengaturan upload_tmp_dir di PHP.';
    }
   }
  }
 }
}
page_start('Pesanan Berhasil');?>
<div class="page-wrap"><div class="panel" style="max-width:760px;margin:30px auto;padding:32px"><div style="font-size:38px;color:var(--brown)">✓</div><span class="eyebrow">Terima kasih telah berbelanja</span><h1 class="page-title">Pesananmu tercatat.</h1>
<?php if($o):?><p class="muted">Nomor pesanan</p><h2><?=e($o['order_code'])?></h2><p class="muted">Total: <b><?=rupiah($o['total'])?></b><br>Status pesanan: <?=e($o['order_status'])?> · Pembayaran: <?=e($o['payment_status']??'pending')?></p>
<?php if($msg):?><div class="notice"><?=e($msg)?></div><?php endif;?><?php if($error):?><div class="notice error"><?=e($error)?></div><?php endif;?>
<?php if(in_array($o['method'],['transfer','qris'],true)):?><section class="panel" style="margin:20px 0"><h2>Instruksi pembayaran <?=strtoupper(e($o['method']))?></h2>
<?php if($o['method']==='transfer'):?><p>Transfer ke rekening BCA berikut:</p><p style="font-size:22px"><b>6825623721</b></p><p class="muted">Pastikan nama pemilik rekening dikonfirmasi oleh pihak toko sebelum transfer.</p>
<?php else:?><p>QRIS dummy untuk keperluan tampilan/pengujian saja. Ini bukan kode pembayaran aktif.</p><img src="assets/qris-dummy.svg" alt="QRIS dummy, bukan untuk pembayaran" style="display:block;width:min(100%,300px);margin:16px auto"><?php endif;?>
<h3>Unggah bukti pembayaran</h3><p class="muted">File JPG, PNG, WEBP, atau PDF; maksimal 5 MB. Admin akan memeriksa bukti sebelum pembayaran dinyatakan lunas.</p><form method="post" enctype="multipart/form-data" class="stack"><input type="hidden" name="code" value="<?=e($o['order_code'])?>"><div class="field"><label>File bukti transfer/pembayaran</label><input type="file" name="proof" accept=".jpg,.jpeg,.png,.webp,.pdf" required></div><button class="btn">Unggah Bukti Pembayaran</button></form><?php if(!empty($o['proof'])):?><div class="notice">Bukti sudah tersimpan. <a href="../<?=e(ltrim($o['proof'],'/'))?>" target="_blank" rel="noopener">Lihat bukti yang diunggah</a></div><?php endif;?></section><?php endif;?>
<?php if($pickupInfo):?><div class="notice"><b>Jadwal ambil sendiri diajukan</b><p>Tanggal yang diminta: <?=e($pickupInfo['preorder_date']??'-')?> · Jam: <?=e($pickupInfo['pickup_time']?substr($pickupInfo['pickup_time'],0,5):'-')?></p><p>Jadwal menunggu konfirmasi admin. Cek halaman lacak pesanan untuk melihat status dan jadwal yang dikonfirmasi.</p></div><?php endif;?><a class="btn" href="track.php?code=<?=urlencode($o['order_code'])?>">Lacak Pesanan →</a> <a class="btn secondary" href="orders.php">Riwayat Pesanan</a><?php else:?><p class="muted">Pesanan tidak ditemukan atau bukan milik akun ini.</p><?php endif;?></div></div><?php page_end();?>