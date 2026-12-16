<?php
require __DIR__ . '/config/database.php';
$username = 'admin';
$check = $pdo->prepare('SELECT id FROM users WHERE username = ?');
$check->execute([$username]);
if (!$check->fetch()) {
    $stmt = $pdo->prepare('INSERT INTO users (name, username, email, password, role) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute(['Admin Orlin Flakes', 'admin', 'admin@orlinflakes.local', password_hash('AdminOF123!', PASSWORD_DEFAULT), 'admin']);
    $message = 'Admin berhasil dibuat.';
} else {
    $message = 'Akun admin sudah ada, tidak dibuat ulang.';
}
?><!doctype html><html lang="id"><meta charset="utf-8"><title>Setup Admin</title><body style="font-family:Arial;padding:35px"><h2><?= htmlspecialchars($message) ?></h2><p>Username: <b>admin</b></p><p>Password awal: <b>AdminOF123!</b></p><p>Setelah berhasil login, hapus file <code>setup_admin.php</code> dari folder project.</p><p><a href="login.php">Buka halaman login</a></p></body></html>
