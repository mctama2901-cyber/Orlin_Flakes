<?php
require __DIR__.'/config/database.php'; require __DIR__.'/includes/auth.php'; require_login(); $pageTitle='Kategori';
function cat_done($m){$_SESSION['flash']=$m;header('Location: categories.php');exit;}
if($_SERVER['REQUEST_METHOD']==='POST'){
 $act=$_POST['action']??'save';$id=(int)($_POST['id']??0);
 if($act==='delete'){try{$s=$pdo->prepare('DELETE FROM categories WHERE id=?');$s->execute([$id]);cat_done('Kategori dihapus.');}catch(PDOException $e){cat_done('Kategori tidak dapat dihapus. Periksa produk terkait.');}}
 $name=trim($_POST['name']??'');$desc=trim($_POST['description']??'');$status=$_POST['status']??'aktif';
 if($name==='')cat_done('Nama kategori wajib diisi.');
 $oldImage=null;if($id){$q=$pdo->prepare('SELECT image FROM categories WHERE id=?');$q->execute([$id]);$oldImage=$q->fetchColumn();}
 $image=$oldImage?:null;
 if(isset($_FILES['image'])&&$_FILES['image']['error']!==UPLOAD_ERR_NO_FILE){
  if($_FILES['image']['error']!==UPLOAD_ERR_OK||$_FILES['image']['size']>4*1024*1024)cat_done('Gambar gagal diunggah atau lebih dari 4 MB.');
  $finfo=new finfo(FILEINFO_MIME_TYPE);$mime=$finfo->file($_FILES['image']['tmp_name']);$exts=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'];
  if(!isset($exts[$mime]))cat_done('Format gambar harus JPG, PNG, WEBP, atau GIF.');
  $dir=__DIR__.'/uploads/categories';if(!is_dir($dir))mkdir($dir,0755,true);$filename=bin2hex(random_bytes(12)).'.'.$exts[$mime];
  if(!move_uploaded_file($_FILES['image']['tmp_name'],$dir.'/'.$filename))cat_done('Tidak dapat menyimpan gambar.');$image='uploads/categories/'.$filename;
 }
 if($id){$s=$pdo->prepare('UPDATE categories SET name=?,description=?,status=?,image=? WHERE id=?');$s->execute([$name,$desc,$status,$image,$id]);cat_done('Kategori diperbarui.');}
 $s=$pdo->prepare('INSERT INTO categories(name,description,status,image) VALUES(?,?,?,?)');$s->execute([$name,$desc,$status,$image]);cat_done('Kategori ditambahkan.');
}
$edit=null;if(isset($_GET['edit'])){$s=$pdo->prepare('SELECT * FROM categories WHERE id=?');$s->execute([(int)$_GET['edit']]);$edit=$s->fetch();}
$rows=$pdo->query('SELECT c.*,COUNT(p.id) product_count FROM categories c LEFT JOIN products p ON p.category_id=c.id GROUP BY c.id ORDER BY c.id DESC')->fetchAll();
require __DIR__.'/includes/header.php'; ?>
<div class="panel"><div class="panel-head"><h2><?= $edit?'Edit Kategori':'Tambah Kategori' ?></h2></div><form method="post" enctype="multipart/form-data"><input type="hidden" name="id" value="<?= (int)($edit['id']??0) ?>"><div class="form-grid"><div class="field"><label>Nama kategori *</label><input name="name" required value="<?= htmlspecialchars($edit['name']??'') ?>"></div><div class="field"><label>Status</label><select name="status"><option value="aktif" <?= ($edit['status']??'aktif')==='aktif'?'selected':'' ?>>Aktif</option><option value="nonaktif" <?= ($edit['status']??'')==='nonaktif'?'selected':'' ?>>Nonaktif</option></select></div><div class="field"><label>Gambar kategori (maks. 4 MB)</label><input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif"><?php if(!empty($edit['image'])): ?><small>Gambar saat ini: <?= htmlspecialchars($edit['image']) ?></small><?php endif; ?></div><div class="field full"><label>Deskripsi</label><textarea name="description" rows="2"><?= htmlspecialchars($edit['description']??'') ?></textarea></div></div><div style="margin-top:15px"><button class="btn">Simpan Kategori</button></div></form></div>
<div class="panel"><div class="panel-head"><h2>Daftar Kategori</h2></div><div class="table-wrap"><table><thead><tr><th>Gambar</th><th>Nama</th><th>Deskripsi</th><th>Jumlah Produk</th><th>Status</th><th>Aksi</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?php if(!empty($r['image'])): ?><img src="<?= htmlspecialchars($r['image']) ?>" alt="" style="width:48px;height:48px;object-fit:cover;border-radius:8px"><?php else: ?>—<?php endif; ?></td><td><b><?= htmlspecialchars($r['name']) ?></b></td><td><?= htmlspecialchars($r['description']??'-') ?></td><td><?= (int)$r['product_count'] ?></td><td><span class="badge"><?= htmlspecialchars($r['status']) ?></span></td><td><div class="actions"><a class="btn secondary small" href="?edit=<?= $r['id'] ?>">Edit</a><form method="post" onsubmit="return confirm('Hapus kategori?')" style="display:inline"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn danger small">Hapus</button></form></div></td></tr><?php endforeach; ?></tbody></table></div></div>
<?php require __DIR__.'/includes/footer.php'; ?>
