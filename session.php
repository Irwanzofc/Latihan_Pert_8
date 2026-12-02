<?php

// Latihan 4 dan tugas mandiri: atur cookie session sebelum session dimulai.
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');

$secureCookie = !empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off';

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $secureCookie,
    'httponly' => true,
    'samesite' => 'Lax',
]);

session_start();
