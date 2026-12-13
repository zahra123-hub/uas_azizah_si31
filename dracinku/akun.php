<?php
require_once __DIR__ . '/config/database.php';
if (empty($_SESSION['zahratuljannah_id'])) { header('Location: login.php'); exit; }
$title = 'Akun';
include 'includes/header.php';
?>
<h2>Akun Saya</h2>
<div class="box">
  <p>Login sebagai: <b><?= e($_SESSION['zahratuljannah_user']) ?></b> (<?= e($_SESSION['role']) ?>)</p>
  <p>
    <?php if (($_SESSION['role'] ?? '') === 'zahratuljannah'): ?>
      <a class="btn" href="admin/dashboard.php">Dashboard Admin</a>
    <?php endif; ?>
    <a class="btn danger" href="logout.php">Logout</a>
  </p>
</div>
<?php include 'includes/footer.php'; ?>