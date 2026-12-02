<?php
// Latihan 2: hitung kunjungan dengan session dan sediakan reset.
require_once 'session.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset'])) {
    $_SESSION['visit_count'] = 0;
} else {
    $_SESSION['visit_count'] = ($_SESSION['visit_count'] ?? 0) + 1;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan 2 - Counter Session</title>
</head>
<body>
    <h1>Latihan 2: Counter kunjungan</h1>
    <p>Anda mengunjungi halaman ini <?= (int) $_SESSION['visit_count'] ?> kali dalam session ini.</p>
    <form method="post">
        <button type="submit" name="reset" value="1">Reset counter</button>
    </form>
    <p><a href="index.php">Kembali ke daftar latihan</a></p>
</body>
</html>
