<?php
require_once __DIR__ . '/config/database.php';
$id = (int)($_GET['id'] ?? 0);
$s = $conn->prepare("SELECT * FROM dramas WHERE id=?");
$s->bind_param('i', $id);
$s->execute();
$d = $s->get_result()->fetch_assoc();
$title = $d ? $d['judul'] : 'Tidak ditemukan';
include 'includes/header.php';
if (!$d) {
    echo '<p>Drama tidak ditemukan.</p>';
    include 'includes/footer.php';
    exit;
}
?>
<div class="detail">
  <img src="<?= e($d['poster']) ?>" alt="">
  <div>
    <h1><?= e($d['judul']) ?></h1>
    <p>
      <span class="tag"><?= e($d['genre']) ?></span>
      <span class="tag"><?= (int)$d['tahun'] ?></span>
      <span class="tag"><?= (int)$d['episode'] ?> Episode</span>
      <?php if ($d['rating'] > 0): ?><span class="tag">⭐ <?= e($d['rating']) ?></span><?php endif; ?>
    </p>
    <p><?= nl2br(e($d['sinopsis'])) ?></p>
  </div>
</div>
<?php if ($d['video_url']): ?>
  <h2>Tonton</h2>
  <div class="video"><iframe src="<?= e($d['video_url']) ?>" allowfullscreen></iframe></div>
<?php endif; ?>
<p><a class="btn" href="daftar.php">&larr; Kembali</a></p>
<?php include 'includes/footer.php'; ?>