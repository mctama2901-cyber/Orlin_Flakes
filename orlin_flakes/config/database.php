<?php
declare(strict_types=1);

$host = 'localhost';
$db   = 'orlin_flakes';
$user = 'root';
$pass = ''; // Default XAMPP biasanya kosong. Sesuaikan jika MySQL kamu memakai password.
$charset = 'utf8mb4';

$dsn = "mysql:host={$host};dbname={$db};charset={$charset}";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    http_response_code(500);
    exit('Koneksi database gagal. Periksa MySQL XAMPP dan pengaturan config/database.php.');
}
