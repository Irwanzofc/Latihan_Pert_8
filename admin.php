<?php
// admin.php
session_start();
require 'auth.php';
wajibRole(['admin']);
// editor.php
wajibRole(['editor', 'admin']);
// beranda.php
wajibRole(['admin', 'editor', 'viewer']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Admin</title>
</head>

<body>
    <h1>Halaman Admin</h1>
    <p>Selamat datang, <?= htmlspecialchars($_SESSION['nama'], ENT_QUOTES, 'UTF-8') ?>.</p>
    <a href="logout.php">Logout</a>
</body>

</html>