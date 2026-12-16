<?php
require __DIR__ . '/config/database.php'; require __DIR__ . '/includes/auth.php'; require_login();
$pageTitle='Produk'; $error='';
function product_redirect(string $msg): never { $_SESSION['flash']=$msg; header('Location: products.php'); exit; }
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $action=$_POST['action']??'';
  if ($action==='delete') {
    $id=(int)($_POST['id']??0);
    try {$s=$pdo->prepare('DELETE FROM products WHERE id=?');$s->execute([$id]);product_redirect('Produk berhasil dihapus.');}
    catch(PDOException $e){product_redirect('Produk tidak bisa dihapus karena sudah digunakan pada transaksi.');}
  }
  $id=(int)($_POST['id']??0); $name=trim($_POST['name']??''); $category=(int)($_POST['category_id']??0);
  $price=(float)($_POST['price']??0); $stock=(int)($_POST['stock']??0); $min=(int)($_POST['min_stock']??0);
  $unit=trim($_POST['unit']??'pack'); $description=trim($_POST['description']??''); $image=null;
  if ($name==='' || $price<0 || $stock<0 || $min<0) { $_SESSION['flash']='Periksa nama, harga, dan jumlah stok.'; header('Location: products.php'); exit; }
  $oldImage=null;if($id){$q=$pdo->prepare('SELECT image FROM products WHERE id=?');$q->execute([$id]);$oldImage=$q->fetchColumn();}
  $image=$oldImage ?: null;
  if(isset($_FILES['image']) && $_FILES['image']['error']!==UPLOAD_ERR_NO_FILE){
    if($_FILES['image']['error']!==UPLOAD_ERR_OK || $_FILES['image']['size']>4*1024*1024) product_redirect('Gambar gagal diunggah atau ukurannya lebih dari 4 MB.');
    $finfo=new finfo(FILEINFO_MIME_TYPE);$mime=$finfo->file($_FILES['image']['tmp_name']);$exts=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'];
    if(!isset($exts[$mime])) product_redirect('Format gambar harus JPG, PNG, WEBP, atau GIF.');
    $dir=__DIR__.'/uploads/products';if(!is_dir($dir))mkdir($dir,0755,true);
    $filename=bin2hex(random_bytes(12)).'.'.$exts[$mime];
    if(!move_uploaded_file($_FILES['image']['tmp_name'],$dir.'/'.$filename))product_redirect('Tidak dapat menyimpan gambar.');
    $image='uploads/products/'.$filename;
  }
  $status=$stock>0?'tersedia':'habis';
  if ($id>0) {$s=$pdo->prepare('UPDATE products SET category_id=?,name=?,description=?,price=?,stock=?,min_stock=?,unit=?,image=?,status=? WHERE id=?');$s->execute([$category?:null,$name,$description,$price,$stock,$min,$unit,$image,$status,$id]);product_redirect('Produk berhasil diperbarui.');}
  $s=$pdo->prepare('INSERT INTO products(category_id,name,description,price,stock,min_stock,unit,image,status) VALUES(?,?,?,?,?,?,?,?,?)');$s->execute([$category?:null,$name,$description,$price,$stock,$min,$unit,$image,$status]);product_redirect('Produk berhasil ditambahkan.');
}
$edit=null;
if (isset($_GET['edit'])) {$s=$pdo->prepare('SELECT * FROM products WHERE id=?');$s->execute([(int)$_GET['edit']]);$edit=$s->fetch();}
$categories=$pdo->query("SELECT id,name FROM categories WHERE status='aktif' ORDER BY name")->fetchAll();
$q=trim($_GET['q']??'');
if($q!==''){$s=$pdo->prepare('SELECT p.*,c.name category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.name LIKE ? ORDER BY p.id DESC');$s->execute(['%'.$q.'%']);$products=$s->fetchAll();}
else {$products=$pdo->query('SELECT p.*,c.name category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id ORDER BY p.id DESC')->fetchAll();}
require __DIR__.'/includes/header.php';
?>
<div class="panel">
<div class="panel-head"><h2><?= $edit?'Edit Produk':'Tambah Produk' ?></h2><?php if($edit): ?><a class="btn secondary" href="products.php">Batal edit</a><?php endif; ?></div>
<form method="post" enctype="multipart/form-data"><input type="hidden" name="id" value="<?= (int)($edit['id']??0) ?>"><div class="form-grid">
<div class="field"><label>Nama produk *</label><input name="name" required value="<?= htmlspecialchars($edit['name']??'') ?>"></div>
<div class="field"><label>Kategori</label><select name="category_id"><option value="">Pilih kategori</option><?php foreach($categories as $c): ?><option value="<?= $c['id'] ?>" <?= (int)($edit['category_id']??0)===(int)$c['id']?'selected':'' ?>><?= htmlspecialchars($c['name']) ?></option><?php endforeach; ?></select></div>
<div class="field"><label>Harga (Rp) *</label><input type="number" name="price" min="0" step="0.01" required value="<?= htmlspecialchars((string)($edit['price']??'0')) ?>"></div>
<div class="field"><label>Stok saat ini *</label><input type="number" name="stock" min="0" required value="<?= htmlspecialchars((string)($edit['stock']??'0')) ?>"></div>
<div class="field"><label>Stok minimum</label><input type="number" name="min_stock" min="0" value="<?= htmlspecialchars((string)($edit['min_stock']??'5')) ?>"></div>
<div class="field"><label>Satuan</label><input name="unit" value="<?= htmlspecialchars($edit['unit']??'pack') ?>"></div>
<div class="field"><label>Gambar produk (JPG/PNG/WEBP/GIF, maks. 4 MB)</label><input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif"><?php if(!empty($edit['image'])): ?><small>Gambar saat ini: <?= htmlspecialchars($edit['image']) ?></small><?php endif; ?></div>
<div class="field full"><label>Deskripsi</label><textarea name="description" rows="3"><?= htmlspecialchars($edit['description']??'') ?></textarea></div>
</div><div style="margin-top:17px"><button class="btn"><?= $edit?'Simpan Perubahan':'Tambah Produk' ?></button></div></form>
</div>
<div class="panel"><div class="panel-head"><h2>Daftar Produk (<?= count($products) ?>)</h2><form class="toolbar" style="margin:0" method="get"><input name="q" placeholder="Cari nama produk..." value="<?= htmlspecialchars($q) ?>"><button class="btn secondary">Cari</button></form></div>
<div class="table-wrap"><table><thead><tr><th>Gambar</th><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php if(!$products): ?><tr><td colspan="7" class="empty">Produk tidak ditemukan.</td></tr><?php else: foreach($products as $p): ?><tr><td><?php if(!empty($p['image'])): ?><img src="<?= htmlspecialchars($p['image']) ?>" alt="" style="width:54px;height:54px;object-fit:cover;border-radius:8px"><?php else: ?>—<?php endif; ?></td><td><b><?= htmlspecialchars($p['name']) ?></b><br><small style="color:#778198"><?= htmlspecialchars($p['unit']) ?></small></td><td><?= htmlspecialchars($p['category_name']??'-') ?></td><td>Rp <?= number_format((float)$p['price'],0,',','.') ?></td><td><?= (int)$p['stock'] ?><?php if((int)$p['stock']<=(int)$p['min_stock']): ?> <span class="badge orange">Menipis</span><?php endif; ?></td><td><span class="badge <?= $p['status']==='tersedia'?'green':'red' ?>"><?= htmlspecialchars($p['status']) ?></span></td><td><div class="actions"><a class="btn secondary small" href="products.php?edit=<?= $p['id'] ?>">Edit</a><form method="post" onsubmit="return confirm('Hapus produk ini?')" style="display:inline"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $p['id'] ?>"><button class="btn danger small">Hapus</button></form></div></td></tr><?php endforeach; endif; ?>
</tbody></table></div></div>
<?php require __DIR__.'/includes/footer.php'; ?>
