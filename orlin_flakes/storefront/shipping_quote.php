<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';
require_customer();
header('Content-Type: application/json; charset=utf-8');
function quote_response(array $data, int $status=200): never { http_response_code($status); echo json_encode($data,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES); exit; }
if(($_SERVER['REQUEST_METHOD']??'')!=='POST') quote_response(['ok'=>false,'message'=>'Metode permintaan tidak valid.'],405);
$service=(string)($_POST['service']??'regular');
$distance=(float)($_POST['distance_km']??0);
$address=trim((string)($_POST['address']??''));
$city=trim((string)($_POST['city']??''));
$postal=trim((string)($_POST['postal_code']??''));
if(!in_array($service,['instant','regular'],true)) quote_response(['ok'=>false,'message'=>'Pilih layanan Instant atau Reguler.'],422);
if($address===''||$city==='') quote_response(['ok'=>false,'message'=>'Isi alamat pengiriman dan kota terlebih dahulu.'],422);
if($distance<=0||$distance>50) quote_response(['ok'=>false,'message'=>'Isi estimasi jarak lebih dari 0 sampai 50 km.'],422);
$distance=round($distance,2);
$rate=$service==='instant'?3500:2000;
$cost=(int)round($distance*$rate);
$key=hash('sha256',mb_strtolower(preg_replace('/\s+/',' ',implode('|',[$service,$distance,$address,$city,$postal]))));
$_SESSION['shipping_quote']=['key'=>$key,'service'=>$service,'distance_km'=>$distance,'shipping_cost'=>$cost,'expires'=>time()+1800];
quote_response(['ok'=>true,'service'=>$service,'distance_km'=>$distance,'rate'=>$rate,'shipping_cost'=>$cost,'message'=>'Estimasi ongkir berhasil dihitung. Ongkir akan diverifikasi oleh kedai.']);
