<?php
session_start();
require __DIR__ . '/config/database.php';
if (!empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT id, name, username, password, role, status FROM users WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && $user['status'] === 'aktif' && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
        header('Location: index.php'); exit;
    }
    $error = 'Username atau password salah, atau akun tidak aktif.';
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login | Orlin Flakes ERP</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="login-page"><form class="login-card" method="post"><div class="brand" style="padding:0 0 22px;color:#17233d"><span class="brand-mark">OF</span><div><strong>ORLIN FLAKES</strong><small style="color:#778198">ERP MANAGEMENT</small></div></div><h1>Selamat datang</h1><p>Masuk untuk mengelola operasional Orlin Flakes.</p>
<?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<div class="field"><label>Username</label><input name="username" required autocomplete="username" autofocus></div><div class="field"><label>Password</label><input type="password" name="password" required autocomplete="current-password"></div><button class="btn" style="width:100%;margin-top:7px">Login ke ERP</button></form></body></html>
