<?php

session_start();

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
    http_response_code(400);
    exit('nama dan password wajib diisi.');
}

$user = new user();
$dataUser = $user->authenticateUserBynama(trim($_POST['nama']), $_POST['password']);

if ($dataUser) {
    session_regenerate_id(true);
    $_SESSION['is_login'] = true;
    $_SESSION['nama'] = $dataUser['nama'];
    $_SESSION['role'] = $dataUser['role'];

    header("Location: dashboard.php");
    exit();
} else {
    http_response_code(401);
    exit('Login gagal. Nama atau password salah.');
}
