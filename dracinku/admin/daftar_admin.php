<?php
require_once __DIR__ . '/../includes/auth.php';
$err = '';
$ok = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) die('Token tidak valid');
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'tambah') {
        $u = trim($_POST['username'] ?? '');
        $p = $_POST['password'] ?? '';
        if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $u)) {
            $err = 'Username 3-30 karakter: huruf, angka, atau _';
        } elseif (strlen($p) < 6) {
            $err = 'Password minimal 6 karakter';
        } else {
            $c = $conn->prepare("SELECT id FROM admins WHERE username=?");
            $c->bind_param('s', $u);
            $c->execute();
            if ($c->get_result()->num_rows > 0) {
                $err = 'Username sudah dipakai';
            } else {
                $h = password_hash($p, PASSWORD_DEFAULT);
                $s = $conn->prepare("INSERT INTO admins(username, password, role) VALUES(?, ?, 'admin')");
                $s->bind_param('ss', $u, $h);
                $s->execute();
                $ok = 'Admin baru berhasil ditambahkan';
            }
        }
    }

    if ($aksi === 'hapus') {
        $id = (int)($_POST['id'] ?? 0);
        $jumlah = $conn->query("SELECT COUNT(*) c FROM admins WHERE role='admin'")->fetch_assoc()['c'];
        if ($id === (int)$_SESSION['admin_id']) {
            $err = 'Kamu tidak bisa menghapus akunmu sendiri';
        } elseif ($jumlah <= 1) {
            $err = 'Admin terakhir tidak boleh dihapus';
        } else {
            $s = $conn->prepare("DELETE FROM admins WHERE id=? AND role='admin'");
            $s->bind_param('i', $id);
            $s->execute();
            $ok = 'Admin berhasil dihapus';
        }
    }
}

$base = '../';
$title = 'Daftar Admin';
include '../includes/header.php';
$r = $conn->query("SELECT id, username FROM admins WHERE role='admin' ORDER BY id");
?>
<h2>Daftar Admin</h2>
<p><a class="btn-sm" href="dashboard.php">&larr; Dashboard</a></p>

<?php if ($err): ?><div class="alert"><?= e($err) ?></div><?php endif; ?>
<?php if ($ok): ?><div class="alert ok"><?= e($ok) ?></div><?php endif; ?>

<form class="form box" method="post">
  <h3>+ Tambah Admin Baru</h3>
  <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
  <input type="hidden" name="aksi" value="tambah">
  <label>Username</label>
  <input name="username" required>
  <label>Password (minimal 6 karakter)</label>
  <input type="password" name="password" required>
  <button class="btn">Tambah Admin</button>
</form>

  <?php
$r = $conn->query("SELECT id, username, role FROM admins ORDER BY id");

if (!$r) {
    die("Gagal mengambil data admin: " . $conn->error);
}
?>

<h2>Admin Terdaftar</h2>

<div class="scroll">
<table>
    <tr>
        <th>#</th>
        <th>Username</th>
        <th>Role</th>
        <th>Aksi</th>
    </tr>

    <?php $n = 1; while ($a = $r->fetch_assoc()): ?>
    <tr>
        <td><?= $n++ ?></td>

        <td>
            <?= e($a['username']) ?>
            <?= ((int)$a['id'] === (int)$_SESSION['admin_id']) ? ' (kamu)' : '' ?>
        </td>

        <td><?= e($a['role']) ?></td>

        <td>
            <?php if (
                (int)$a['id'] !== (int)$_SESSION['admin_id']
                && $a['role'] === 'admin'
            ): ?>
            <form method="post"
                  style="display:inline"
                  onsubmit="return confirm('Hapus admin ini?')">

                <input type="hidden" name="csrf"
                       value="<?= e($_SESSION['csrf']) ?>">

                <input type="hidden" name="aksi" value="hapus">

                <input type="hidden" name="id"
                       value="<?= (int)$a['id'] ?>">

                <button class="btn-sm danger">Hapus</button>
            </form>
            <?php endif; ?>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</div>
<?php include '../includes/footer.php'; ?>