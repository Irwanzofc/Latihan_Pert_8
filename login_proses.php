<?php

// Latihan 2, RBAC, 4, 5, dan tugas mandiri: verifikasi login dan buat session aman.
require_once 'session.php';

require_once 'user.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode request tidak diizinkan.');
}

if (
    !isset($_POST['nama'], $_POST['password'])
    || !is_string($_POST['nama'])
    || !is_string($_POST['password'])
    || trim($_POST['nama']) === ''
    || $_POST['password'] === ''
) {
    $_SESSION['flash'] = 'Nama dan password wajib diisi.';
    header('Location: login.php');
    exit();
}

$user = new user();
$dataUser = $user->authenticateUserBynama(trim($_POST['nama']), $_POST['password']);

if ($dataUser) {
    session_regenerate_id(true);
    $_SESSION['login'] = true;
    $_SESSION['user_id'] = (int) $dataUser['id'];
    $_SESSION['user'] = $dataUser['nama'];
    $_SESSION['role'] = $dataUser['role'];
    $_SESSION['last_activity'] = time();
    $_SESSION['user_agent_hash'] = hash('sha256', (string) ($_SERVER['HTTP_USER_AGENT'] ?? ''));

    // Latihan cookie: hitung login berhasil pada browser ini.
    $loginCount = isset($_COOKIE['login_count']) && is_numeric($_COOKIE['login_count'])
        ? (int) $_COOKIE['login_count'] + 1
        : 1;
    $secureCookie = !empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off';
    setcookie('login_count', (string) $loginCount, [
        'expires' => time() + 30 * 24 * 60 * 60,
        'path' => '/',
        'secure' => $secureCookie,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    header("Location: dashboard.php");
    exit();
} else {
    $_SESSION['flash'] = 'Login gagal. Nama atau password salah.';
    header('Location: login.php');
    exit();
}
