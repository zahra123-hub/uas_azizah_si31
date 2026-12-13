<?php
require_once __DIR__ . '/../config/database.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!empty($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';
    $s = $conn->prepare("SELECT id, username, password FROM admins WHERE username=?");
    $s->bind_param('s', $u);
    $s->execute();
    $a = $s->get_result()->fetch_assoc();
    if ($a && password_verify($p, $a['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int)$a['id'];
        $_SESSION['admin_user'] = $a['username'];
        $_SESSION['role'] = 'admin';
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
        header('Location: dashboard.php');
        exit;
    }
    $err = 'Username atau password salah';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login Admin - DracinKu</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="gerbang">
<form class="gerbang-box form" method="post">
  <h1>💗 DracinKu</h1>
  <p>Login Admin</p>
  <?php if ($err): ?><div class="alert"><?= htmlspecialchars($err) ?></div><?php endif; ?>
  <label>Username</label>
  <input name="username" required>
  <label>Password</label>
  <input type="password" name="password" required>
  <button class="btn lebar">Masuk</button>
  <p class="tautan">Belum punya akun admin? <a href="../register_admin.php">Daftar jadi admin</a></p>
  <p class="tautan"><a href="../index.php">&larr; Kembali ke daftar drama</a></p>
</form>
</body>
</html>