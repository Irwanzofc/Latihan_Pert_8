<?php
// Latihan 3: simpan tema, nama pengunjung, dan persetujuan di cookie.
require_once 'session.php';

$secureCookie = !empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off';
$cookieOptions = [
    'path' => '/',
    'secure' => $secureCookie,
    'httponly' => true,
    'samesite' => 'Lax',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'theme' && isset($_POST['theme']) && in_array($_POST['theme'], ['terang', 'gelap'], true)) {
        setcookie('tema', $_POST['theme'], $cookieOptions + ['expires' => time() + 30 * 24 * 60 * 60]);
    } elseif ($action === 'reset-theme') {
        setcookie('tema', '', $cookieOptions + ['expires' => time() - 42000]);
    } elseif ($action === 'visitor' && isset($_POST['visitor_name']) && is_string($_POST['visitor_name'])) {
        $name = trim($_POST['visitor_name']);
        if ($name !== '' && strlen($name) <= 80) {
            setcookie('visitor_name', $name, $cookieOptions + ['expires' => time() + 30 * 24 * 60 * 60]);
        }
    } elseif ($action === 'consent') {
        setcookie('consent', 'yes', $cookieOptions + ['expires' => time() + 365 * 24 * 60 * 60]);
    }

    header('Location: cookie.php');
    exit();
}

$theme = isset($_COOKIE['tema']) && in_array($_COOKIE['tema'], ['terang', 'gelap'], true)
    ? $_COOKIE['tema']
    : 'terang';
$background = $theme === 'gelap' ? '#222' : '#fff';
$foreground = $theme === 'gelap' ? '#fff' : '#000';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan 3 - Operasi Cookie</title>
</head>
<body style="background-color: <?= $background ?>; color: <?= $foreground ?>;">
    <h1>Latihan 3: Operasi cookie</h1>

    <section>
        <h2>Pilihan tema</h2>
        <form method="post">
            <input type="hidden" name="action" value="theme">
            <label for="theme">Tema:</label>
            <select id="theme" name="theme">
                <option value="terang">Terang</option>
                <option value="gelap">Gelap</option>
            </select>
            <button type="submit">Simpan tema</button>
        </form>
        <form method="post">
            <button type="submit" name="action" value="reset-theme">Reset tema</button>
        </form>
    </section>

    <section>
        <h2>Sapaan pengunjung</h2>
        <?php if (isset($_COOKIE['visitor_name']) && is_string($_COOKIE['visitor_name'])): ?>
            <p>Selamat datang kembali, <?= htmlspecialchars($_COOKIE['visitor_name'], ENT_QUOTES, 'UTF-8') ?>.</p>
        <?php endif; ?>
        <form method="post">
            <input type="hidden" name="action" value="visitor">
            <label for="visitor_name">Nama:</label>
            <input id="visitor_name" name="visitor_name" maxlength="80" required>
            <button type="submit">Simpan nama</button>
        </form>
    </section>

    <section>
        <h2>Persetujuan cookie</h2>
        <?php if (!isset($_COOKIE['consent'])): ?>
            <p>Halaman ini menggunakan cookie untuk menyimpan preferensi latihan.</p>
            <form method="post">
                <button type="submit" name="action" value="consent">Setuju</button>
            </form>
        <?php else: ?>
            <p>Persetujuan telah disimpan.</p>
        <?php endif; ?>
    </section>

    <p><a href="index.php">Kembali ke daftar latihan</a></p>
</body>
</html>
