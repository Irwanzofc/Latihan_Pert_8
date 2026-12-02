<?php

// Latihan 2, 4, dan tugas mandiri: akhiri session dan hapus cookie session.
require_once 'auth.php';

$auth = new Auth();
$auth->logout();

header("Location: login.php");
exit;