<?php
require_once __DIR__ . '/../config/database.php';
$base = $base ?? '';
$isAdmin = !empty($_SESSION['admin_id']) && ($_SESSION['role'] ?? '') === 'admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'DracinKu') ?></title>
<link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
</head>
<body>
<header class="nav">
  <a class="logo" href="<?= $base ?>index.php">🎬 DracinKu</a>
  <nav>
    <a href="<?= $base ?>daftar.php">Drama</a>
    <a href="<?= $base ?>tentang.php">Tentang</a>
    <?php if ($isAdmin): ?>
      <a href="<?= $base ?>admin/dashboard.php">Dashboard</a>
      <a class="btn-sm danger" href="<?= $base ?>admin/logout.php">Logout</a>
    <?php else: ?>
      <a class="btn-sm" href="<?= $base ?>admin/login.php">Admin</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">