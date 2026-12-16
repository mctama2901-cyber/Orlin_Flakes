<?php
require __DIR__.'/config/database.php'; require __DIR__.'/includes/auth.php'; require_login();
$pageTitle='Analitik & Statistik';
$selectedMonth=isset($_GET['month'])?(int)$_GET['month']:(int)date('n');
$selectedYear=isset($_GET['year'])?(int)$_GET['year']:(int)date('Y');
if($selectedMonth<1||$selectedMonth>12)$selectedMonth=(int)date('n');
if($selectedYear<2020||$selectedYear>(int)date('Y')+2)$selectedYear=(int)date('Y');
$visits=(int)$pdo->query("SELECT COUNT(*) FROM page_visits WHERE MONTH(visited_at)=MONTH(CURRENT_DATE()) AND YEAR(visited_at)=YEAR(CURRENT_DATE())")->fetchColumn();
$orders=(int)$pdo->query("SELECT COUNT(*) FROM orders WHERE order_status<>'dibatalkan' AND MONTH(order_date)=MONTH(CURRENT_DATE()) AND YEAR(order_date)=YEAR(CURRENT_DATE())")->fetchColumn();
$sales=(float)$pdo->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE order_status<>'dibatalkan' AND MONTH(order_date)=MONTH(CURRENT_DATE()) AND YEAR(order_date)=YEAR(CURRENT_DATE())")->fetchColumn();
$best=$pdo->query("SELECT p.name,SUM(od.quantity) qty,SUM(od.subtotal) revenue FROM order_details od JOIN products p ON p.id=od.product_id JOIN orders o ON o.id=od.order_id WHERE o.order_status<>'dibatalkan' GROUP BY p.id,p.name ORDER BY qty DESC LIMIT 10")->fetchAll();
$start=sprintf('%04d-%02d-01',$selectedYear,$selectedMonth);
$end=date('Y-m-d',strtotime($start.' +1 month'));
$stmt=$pdo->prepare("SELECT DATE_FORMAT(o.order_date,'%Y-%m') month_label,p.name product_name,SUM(od.quantity) qty,COUNT(DISTINCT o.id) orders_count,SUM(od.subtotal) revenue FROM orders o JOIN order_details od ON od.order_id=o.id JOIN products p ON p.id=od.product_id WHERE o.order_status<>'dibatalkan' AND o.order_date>=? AND o.order_date<? GROUP BY DATE_FORMAT(o.order_date,'%Y-%m'),p.id,p.name ORDER BY p.name");
$stmt->execute([$start,$end]); $monthlyProducts=$stmt->fetchAll();
$monthNames=[1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
require __DIR__.'/includes/header.php';?>
<div class="stats"><div class="stat"><div class="label">Kunjungan Bulan Ini</div><div class="value"><?=$visits?></div><div class="hint">Jumlah page visit yang tercatat sejak pelacakan dipasang</div></div><div class="stat"><div class="label">Pesanan Bulan Ini</div><div class="value"><?=$orders?></div><div class="hint">Tidak termasuk pesanan batal</div></div><div class="stat"><div class="label">Penjualan Bulan Ini</div><div class="value" style="font-size:22px">Rp <?=number_format($sales,0,',','.')?></div><div class="hint">Nilai pesanan tidak dibatalkan</div></div></div>
<div class="panel"><div class="panel-head"><h2>Laporan Penjualan per Bulan</h2></div>
<form method="get" class="form-grid" style="padding:16px;align-items:end"><div class="field"><label for="month">Bulan</label><select id="month" name="month"><?php foreach($monthNames as $num=>$label):?><option value="<?=$num?>" <?=$selectedMonth===$num?'selected':''?>><?=htmlspecialchars($label)?></option><?php endforeach;?></select></div><div class="field"><label for="year">Tahun</label><select id="year" name="year"><?php for($y=(int)date('Y')-5;$y<=(int)date('Y')+1;$y++):?><option value="<?=$y?>" <?=$selectedYear===$y?'selected':''?>><?=$y?></option><?php endfor;?></select></div><div class="field"><button class="btn" type="submit">Tampilkan Laporan</button></div></form>
<div class="table-wrap"><table><thead><tr><th>Bulan</th><th>Nama Produk</th><th>Jumlah Terjual</th><th>Jumlah Pesanan</th><th>Nilai Penjualan</th></tr></thead><tbody><?php if(!$monthlyProducts):?><tr><td colspan="5" class="empty">Belum ada penjualan pada periode ini.</td></tr><?php endif;foreach($monthlyProducts as $r):?><tr><td><?=htmlspecialchars($monthNames[$selectedMonth].' '.$selectedYear)?></td><td><?=htmlspecialchars($r['product_name'])?></td><td><?=(int)$r['qty']?></td><td><?=(int)$r['orders_count']?></td><td>Rp <?=number_format((float)$r['revenue'],0,',','.')?></td></tr><?php endforeach;?></tbody></table></div></div>
<div class="panel"><div class="panel-head"><h2>Produk Terlaris</h2></div><div class="table-wrap"><table><thead><tr><th>Produk</th><th>Jumlah Terjual</th><th>Nilai Penjualan</th></tr></thead><tbody><?php if(!$best):?><tr><td colspan="3" class="empty">Belum ada penjualan.</td></tr><?php endif;foreach($best as $r):?><tr><td><?=htmlspecialchars($r['name'])?></td><td><?=$r['qty']?></td><td>Rp <?=number_format((float)$r['revenue'],0,',','.')?></td></tr><?php endforeach;?></tbody></table></div></div>
<?php require __DIR__.'/includes/footer.php';?>
