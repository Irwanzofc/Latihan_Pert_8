<?php

// Latihan RBAC: arahkan pengguna ke halaman sesuai role.
require_once 'auth.php';

$auth = new Auth();
$auth->wajibLogin();

switch ($_SESSION['role'] ?? '') {
    case 'admin':
        header('Location: admin.php');
        break;
    case 'editor':
        header('Location: editor.php');
        break;
    case 'viewer':
        header('Location: beranda.php');
        break;
    default:
        http_response_code(403);
        exit('403 - Role pengguna tidak dikenal.');
}
exit();