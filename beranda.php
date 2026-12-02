<?php
require_once 'auth.php';

$auth = new Auth();
$auth->wajibRole(['admin', 'editor', 'viewer']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda</title>
</head>
<body>
    <!-- Latihan RBAC: semua role dapat melihat beranda. -->
    <h1>Beranda</h1>
    <p>Selamat datang, <?= htmlspecialchars($_SESSION['user'], ENT_QUOTES, 'UTF-8') ?>.</p>
    <p>Anda sudah login sebanyak <?= isset($_COOKIE['login_count']) && is_numeric($_COOKIE['login_count']) ? (int) $_COOKIE['login_count'] : 0 ?> kali pada browser ini.</p>
    <a href="login_counter.php">Counter login</a><br>
    <a href="logout.php">Logout</a>
</body>
</html>
