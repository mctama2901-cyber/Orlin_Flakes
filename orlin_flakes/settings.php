<?php
require __DIR__.'/config/database.php';require __DIR__.'/includes/auth.php';require_login();$pageTitle='Pengaturan Website';
function set_done($m){$_SESSION['flash']=$m;header('Location: settings.php');exit;}
if($_SERVER['REQUEST_METHOD']==='POST'){
 $fields=['site_name','tagline','logo_url','favicon_url','contact_address','contact_phone','contact_email','map_url','privacy_policy','terms_conditions'];
 $s=$pdo->prepare('INSERT INTO website_settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
 foreach($fields as $k){$s->execute([$k,trim($_POST[$k]??'')]);}set_done('Pengaturan website disimpan.');
}
$settings=[];foreach($pdo->query('SELECT setting_key,setting_value FROM website_settings')->fetchAll() as $r)$settings[$r['setting_key']]=$r['setting_value'];
$defaults=['contact_address'=>'Jl.rajawali 7 No.16,Perumnas 1 Bekasi Selatan','contact_phone'=>'087869067889','contact_email'=>'Orlin_Flakes@gmail.com'];$val=fn($k)=>htmlspecialchars($settings[$k]??$defaults[$k]??'');
require __DIR__.'/includes/header.php';?>
<div class="panel"><div class="panel-head"><h2>Pengaturan Umum, Logo, dan Informasi Kontak</h2></div><form method="post"><div class="form-grid">
<div class="field"><label>Nama website</label><input name="site_name" value="<?=$val('site_name')?>" placeholder="Orlin Flakes"></div><div class="field"><label>Slogan</label><input name="tagline" value="<?=$val('tagline')?>"></div>
<div class="field"><label>URL Logo</label><input name="logo_url" value="<?=$val('logo_url')?>" placeholder="assets/logo.png"></div><div class="field"><label>URL Favicon</label><input name="favicon_url" value="<?=$val('favicon_url')?>" placeholder="assets/favicon.ico"></div>
<div class="field"><label>Alamat</label><input name="contact_address" value="<?=$val('contact_address')?>"></div><div class="field"><label>Nomor telepon</label><input name="contact_phone" value="<?=$val('contact_phone')?>"></div><div class="field"><label>Email kontak</label><input type="email" name="contact_email" value="<?=$val('contact_email')?>"></div><div class="field"><label>URL peta lokasi</label><input name="map_url" value="<?=$val('map_url')?>"></div>
<div class="field full"><label>Syarat dan ketentuan</label><textarea name="terms_conditions" rows="4"><?= $val('terms_conditions') ?></textarea></div><div class="field full"><label>Kebijakan privasi</label><textarea name="privacy_policy" rows="4"><?= $val('privacy_policy') ?></textarea></div>
</div><p><button class="btn">Simpan Pengaturan</button></p></form></div>
<?php require __DIR__.'/includes/footer.php';?>