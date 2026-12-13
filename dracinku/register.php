<?php
require_once __DIR__ . '/config/database.php';
if (!empty($_SESSION['admin_id'])) { header('Location: index.php'); exit; }
$err = '';
$u = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u  = trim($_POST['username'] ?? '');
    $p  = $_POST['password'] ?? '';
    $p2 = $_POST['password2'] ?? '';
    if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $u)) {
        $err = 'Username 3-30 karakter: huruf, angka, atau _';
    } elseif (strlen($p) < 6) {
        $err = 'Password minimal 6 karakter';
    } elseif ($p !== $p2) {
        $err = 'Konfirmasi password tidak sama';
    } else {
        $c = $conn->prepare("SELECT id FROM admins WHERE username=?");
        $c->bind_param('s', $u);
        $c->execute();
        if ($c->get_result()->num_rows > 0) {
            $err = 'Username sudah dipakai';
        } else {
            $h = password_hash($p, PASSWORD_DEFAULT);
            $s = $conn->prepare("INSERT INTO admins(username, password, role) VALUES(?, ?, 'user')");
            $s->bind_param('ss', $u, $h);
            $s->execute();
            header('Location: login.php?daftar=ok');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Daftar - DracinKu</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="gerbang">
<form class="gerbang-box form" method="post">
  <h1>💗DracinKu</h1>
  <p>Buat akun baru</p>
  <?php if ($err): ?><div class="alert"><?= e($err) ?></div><?php endif; ?>
  <label>Username</label>
  <input name="username" required value="<?= e($u) ?>">
  <label>Password</label>
  <input type="password" name="password" required>
  <label>Ulangi Password</label>
  <input type="password" name="password2" required>
  <button class="btn lebar">Daftar</button>
  <p class="tautan">Sudah punya akun? <a href="login.php">Login</a></p>
  <p class="tautan"><a href="index.php">&larr; Kembali ke daftar drama</a></p>
</form>
</body>
</html>