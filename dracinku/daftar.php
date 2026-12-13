<?php
require_once __DIR__ . '/config/database.php';
$title = 'Daftar Drama';
include 'includes/header.php';
$kata = trim($_GET['q'] ?? '');
$q = '%' . $kata . '%';
$s = $conn->prepare("SELECT * FROM dramas WHERE judul LIKE ? OR genre LIKE ? ORDER BY judul");
$s->bind_param('ss', $q, $q);
$s->execute();
$r = $s->get_result();
?>
<h2>Daftar Drama</h2>
<form class="filter" method="get">
  <input name="q" placeholder="Cari judul atau genre..." value="<?= e($kata) ?>">
  <button class="btn">Cari</button>
</form>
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
<?php if ($r->num_rows === 0) echo '<p>Tidak ada hasil.</p>'; ?>
<?php include 'includes/footer.php'; ?>