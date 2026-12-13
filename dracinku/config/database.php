<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$conn = new mysqli('localhost', 'root', '', 'dracin_db');
if ($conn->connect_error) die('Koneksi gagal: ' . $conn->connect_error);
$conn->set_charset('utf8mb4');
if (!function_exists('e')) {
    function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
}