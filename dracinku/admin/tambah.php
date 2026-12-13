<?php
require_once __DIR__ . '/../includes/auth.php';
$err = '';
$d = ['judul'=>'','genre'=>'','tahun'=>date('Y'),'episode'=>1,'rating'=>0,'poster'=>'','video_url'=>'','sinopsis'=>''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) die('Token tidak valid');
    $d = [
        'judul' => trim($_POST['judul']), 'genre' => trim($_POST['genre']),
        'tahun' => (int)$_POST['tahun'], 'episode' => max(1, (int)$_POST['episode']),
        'rating' => min(10, max(0, (float)$_POST['rating'])),
        'poster' => trim($_POST['poster']), 'video_url' => trim($_POST['video_url']),
        'sinopsis' => trim($_POST['sinopsis'])
    ];
    if ($d['judul'] === '' || $d['genre'] === '') {
        $err = 'Judul dan genre wajib diisi';
    } else {
        $s = $conn->prepare("INSERT INTO dramas(judul,genre,tahun,episode,rating,poster,video_url,sinopsis) VALUES(?,?,?,?,?,?,?,?)");
        $s->bind_param('ssiidsss', $d['judul'], $d['genre'], $d['tahun'], $d['episode'], $d['rating'], $d['poster'], $d['video_url'], $d['sinopsis']);
        $s->execute();
        header('Location: data.php');
        exit;
    }
}
$base = '../';
$title = 'Tambah Drama';
include '../includes/header.php';
?>
<h2>Tambah Drama</h2>
<form class="form box" method="post">
  <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
  <?php if ($err): ?><div class="alert"><?= e($err) ?></div><?php endif; ?>
  <label>Judul</label>
  <input name="judul" required maxlength="150" value="<?= e($d['judul']) ?>">
  <label>Genre</label>
  <input name="genre" required maxlength="60" value="<?= e($d['genre']) ?>">
  <label>Tahun</label>
  <input type="number" name="tahun" min="1950" max="2100" required value="<?= e($d['tahun']) ?>">
  <label>Jumlah Episode</label>
  <input type="number" name="episode" min="1" required value="<?= e($d['episode']) ?>">
  <label>Rating (0-10)</label>
  <input type="number" step="0.1" min="0" max="10" name="rating" required value="<?= e($d['rating']) ?>">
  <label>URL Poster</label>
  <input name="poster" value="<?= e($d['poster']) ?>">
  <label>URL Video (embed)</label>
  <input name="video_url" value="<?= e($d['video_url']) ?>">
  <label>Sinopsis</label>
  <textarea name="sinopsis" rows="5"><?= e($d['sinopsis']) ?></textarea>
  <button class="btn">Simpan</button> <a class="btn-sm" href="data.php">Batal</a>
</form>
<?php include '../includes/footer.php'; ?>