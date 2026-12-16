
<?php
require __DIR__.'/bootstrap.php';

$products = get_products($pdo, 10);
$featured = $pdo->prepare(
    "SELECT price FROM products
     WHERE name LIKE ? AND status = 'tersedia'
     LIMIT 1"
);
$featured->execute(['%Brownies Fudgy%']);
$featuredProduct = $featured->fetch();

$categories = $pdo->query(
    "SELECT * FROM categories
     WHERE status = 'aktif'
     ORDER BY name"
)->fetchAll();

page_start('Beranda');
?>

<div class="container"><section class="hero"><div><span class="eyebrow">Etalase kue & hidangan panggang</span><h1>Sedikit manis.<br>Sedikit gurih.<br>Banyak pilihan.</h1><p>Dari brownies yang kaya cokelat hingga hidangan panggang yang hangat. Pilih camilan untuk diri sendiri, atau sesuatu untuk dinikmati bersama.</p><div class="hero-buttons"><a class="btn" href="#produk">Lihat Semua Produk →</a><a class="btn secondary" href="cara-belanja.php">Cara Belanja</a></div><small class="muted">✳ Pilihan manis & gurih dibuat dengan hati.</small></div><img class="hero-image"src="images/foto3.jpeg" alt="Aneka kue dan pastry"></section></div>
<section class="perks"><div class="perk"><span class="perk-icon">☕</span><div><b>Teman jeda sore</b><small>Camilan kecil, momen yang menyenangkan.</small></div></div><div class="perk"><span class="perk-icon">♧</span><div><b>Untuk berbagi</b><small>Pilihan kue untuk meja kebersamaan.</small></div></div><div class="perk"><span class="perk-icon">♨</span><div><b>Saat ingin yang gurih</b><small>Hidangan panggang dengan pilihan rasa.</small></div></div></section>
<div class="container"><section class="feature"><img src="images/foto2.jpeg" alt="Brownies fudgy"><div><span class="eyebrow">Pilihan yang jadi sorotan</span><h2>Brownies Fudgy,<br>si kaya cokelat.</h2><p class="muted">Permukaan tipis yang mengilap, bagian dalam yang padat dan lembut. Pilihan manis untuk menemani kopi, obrolan, atau jeda sejenak.</p>
<h2 style="font-size:25px">
    <?= $featuredProduct ? rupiah($featuredProduct['price']) : 'Rp35.000' ?>
</h2>
<a class="btn" href="index.php#produk">Jelajahi produk →</a></div></section>
<section class="section" id="produk"><div class="section-head"><div><span class="eyebrow">Temukan favoritmu</span><h2 class="section-title">Pilihan dari etalase kami</h2></div><a href="products.php" class="muted">Lihat semua →</a></div><?php if($categories):?><div class="filter-row"><a class="active" href="products.php">Semua Produk</a><?php foreach($categories as $c):?><a href="products.php?category=<?=(int)$c['id']?>"><?=e($c['name'])?></a><?php endforeach;?></div><?php endif;?><div class="products-grid"><?php foreach($products as $p):?><article class="product-card"><a href="product.php?id=<?=(int)$p['id']?>"><img src="<?=e(product_image($p['image']))?>" alt="<?=e($p['name'])?>"></a><div class="product-info"><span class="product-category"><?=e($p['category_name']??'Pilihan Orlin')?></span><h3><a href="product.php?id=<?=(int)$p['id']?>"><?=e($p['name'])?></a></h3><p><?=e(mb_strimwidth((string)$p['description'],0,75,'…'))?></p><div class="price"><?=rupiah($p['price'])?></div><form action="cart.php" method="post"><input type="hidden" name="action" value="add"><input type="hidden" name="product_id" value="<?=(int)$p['id']?>"><button class="btn">Tambah ke Keranjang ＋</button></form></div></article><?php endforeach;?></div><?php if(!$products):?><div class="empty-state">Belum ada produk tersedia. Silakan kembali lagi nanti.</div><?php endif;?><p class="muted" style="font-size:10px;margin-top:18px">Seluruh gambar merupakan ilustrasi produk. Konfirmasikan ketersediaan dan detail pesanan sebelum pembayaran.</p></section></div>
<section class="about-band"><div class="container feature" style="padding:0"><img src="images/foto3.jpeg" alt="Suasana dapur dan kue"><div><span class="eyebrow" style="color:#d9a58a">Tentang Orlin Flakes</span><h2>Ruang kecil untuk pilihan yang menyenangkan.</h2><p class="muted">Konsep Orlin Flakes mempertemukan camilan manis dan hidangan gurih dalam satu etalase. Untuk jeda hari, meja keluarga, dan momen berbagi.</p><p><b>Visi</b><br><span class="muted">Menjadi pilihan kue dan hidangan panggang yang dekat dengan keseharian.</span></p><p><b>Misi</b><br><span class="muted">Menghadirkan pilihan beragam dan informasi pemesanan yang mudah dipahami.</span></p><a class="btn" href="about.php">Kenali Kami →</a></div></div></section>
<div class="container"><section class="contact-band"><div><span class="eyebrow">Ada yang ingin ditanyakan?</span><h2 class="section-title">Mari bicarakan<br>pilihanmu.</h2><p class="muted">Tanyakan ketersediaan produk, detail sajian, atau pilihan pengiriman. Tinggalkan pesan melalui formulir kontak kami.</p></div><form class="form-card" action="contact.php" method="post"><div class="form-grid"><div class="field"><label>Nama</label><input name="name" required placeholder="Nama kamu"></div><div class="field"><label>Email</label><input type="email" name="email" required placeholder="Alamat email"></div><div class="field full"><label>Pesan</label><textarea name="message" required rows="3" placeholder="Apa yang ingin kamu tanyakan?"></textarea></div></div><button class="btn" style="margin-top:15px">Kirim Pesan →</button></form></section></div><?php page_end(); ?>