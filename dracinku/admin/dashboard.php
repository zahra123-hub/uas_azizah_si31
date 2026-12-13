<?php
require_once __DIR__ . '/../includes/auth.php';
$base = '../';
$title = 'Dashboard Admin';
include '../includes/header.php';
$t = $conn->query("SELECT COUNT(*) c FROM dramas")->fetch_assoc();
$u = $conn->query("SELECT COUNT(*) c FROM admins")->fetch_assoc();
?>
<h2>Dashboard Admin</h2>
<p>Halo, <?= e($_SESSION['admin_user']) ?></p>
<div class="stats">
  <div class="stat"><b><?= (int)$t['c'] ?></b>Total Drama</div>
  <div class="stat"><b><?= (int)$u['c'] ?></b>Total Akun</div>
</div>
<p>
  <a class="btn" href="data.php">Kelola Data</a>
  <a class="btn" href="daftar_admin.php">Daftar Admin</a>
  <a class="btn danger" href="../logout.php">Logout</a>
</p>
<?php include '../includes/footer.php'; ?>