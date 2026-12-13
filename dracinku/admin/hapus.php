<?php
require_once __DIR__ . '/../includes/auth.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
    $id = (int)$_POST['id'];
    $s = $conn->prepare("DELETE FROM dramas WHERE id=?");
    $s->bind_param('i', $id);
    $s->execute();
}
header('Location: data.php');