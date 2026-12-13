<?php
require_once __DIR__ . '/../includes/auth.php';
$base = '../';
$title = 'Kelola Data';
include '../includes/header.php';
$r = $conn->query("SELECT * FROM dramas ORDER BY id DESC");
?>
<h2>Kelola Drama</h2>
<p><a class="btn" href="tambah.php">+ Tambah</a> <a class="btn-sm" href="dashboard.php">Dashboard</a></p>
<div class="scroll">
<table>
  <tr><th>#</th><th>Judul</th><th>Genre</th><th>Tahun</th><th>Eps</th><th>Aksi</th></tr>
  <?php $n = 1; while ($d = $r->fetch_assoc()): ?>
  <tr>
    <td><?= $n++ ?></td>
    <td><?= e($d['judul']) ?></td>
    <td><?= e($d['genre']) ?></td>
    <td><?= (int)$d['tahun'] ?></td>
    <td><?= (int)$d['episode'] ?></td>
    <td>
      <a class="btn-sm" href="edit.php?id=<?= (int)$d['id'] ?>">Edit</a>
      <form method="post" action="hapus.php" style="display:inline" onsubmit="return confirm('Hapus data ini?')">
        <input type="hidden" name="id" value="<?= (int)$d['id'] ?>">
        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
        <button class="btn-sm danger">Hapus</button>
      </form>
    </td>
  </tr>
  <?php endwhile; ?>
</table>
</div>
<?php include '../includes/footer.php'; ?>