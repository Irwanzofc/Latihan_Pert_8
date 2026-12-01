<?php

function wajibLogin()
{
    if (empty($_SESSION['is_login'])) {
        header("Location: login.php");
        exit();
    }
}

function wajibRole(array $boleh)
{
    wajibLogin();

    if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $boleh, true)) {
        http_response_code(403);
        exit("403 - Akses ditolak. Anda tidak memiliki izin untuk mengakses halaman ini.");
    }
}