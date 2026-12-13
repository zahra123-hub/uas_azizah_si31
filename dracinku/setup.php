<?php
require_once __DIR__ . '/config/database.php';
$h = password_hash('admin123', PASSWORD_DEFAULT);
$conn->query("DELETE FROM admins WHERE username='admin'");
$s = $conn->prepare("INSERT INTO admins(username, password, role) VALUES('admin', ?, 'admin')");
$s->bind_param('s', $h);
echo $s->execute() ? 'Admin dibuat (admin/admin123). HAPUS file setup.php sekarang!' : 'Gagal: ' . $conn->error;