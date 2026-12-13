<?php
require_once __DIR__ . '/config/database.php';
$title = 'DracinKu - Nonton Drama China';
include 'includes/header.php';
$r = $conn->query("SELECT * FROM dramas ORDER BY id DESC LIMIT 12");
?>
<section class="hero">
  <h1>Nonton Drama China Favoritmu</h1>
  <p>Buka tanpa login</p>
  <a class="btn" href="daftar.php">Lihat Semua Drama</a>
</section>
<h2>Drama Terbaru</h2>
<div class="grid">
<?php while ($d = $r->fetch_assoc()): ?>
  <a class="card" href="detail.php?id=<?= (int)$d['id'] ?>">
    <img src="<?= e($d['poster']) ?>" alt="<?= e($d['judul']) ?>" onerror="this.style.visibility='hidden'">
    <div class="info">
      <h3><?= e($d['judul']) ?></h3>
      <small><?= e($d['genre']) ?> • <?= (int)$d['tahun'] ?></small>
    </div>
  </a>
<?php endwhile; ?>
</div>
<?php include 'includes/footer.php'; ?>