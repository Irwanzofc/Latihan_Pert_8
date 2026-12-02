<?php
// Latihan counter login: baca jumlah login dari cookie.
$loginCount = isset($_COOKIE['login_count']) && is_numeric($_COOKIE['login_count'])
    ? (int) $_COOKIE['login_count']
    : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Counter Login Cookie</title>
</head>
<body>
    <h1>Counter login dengan cookie</h1>
    <p>Anda sudah login sebanyak <?= $loginCount ?> kali pada browser ini.</p>
    <p>Counter bertambah setelah login berhasil dan disimpan selama 30 hari. Nilai cookie dapat diubah pengguna, jadi tidak digunakan untuk data penting.</p>
    <p><a href="login.php">Login</a></p>
    <p><a href="index.php">Kembali ke daftar latihan</a></p>
</body>
</html>
