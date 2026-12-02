<?php
// Latihan 2 dan 5: form login dan flash message satu kali.
require_once 'session.php';

$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>

<body>
    <!-- Latihan 2 dan 5: form login dan flash message yang hanya tampil sekali. -->
    <form action="login_proses.php" method="POST">
        <h2>Login</h2>
        <?php if (isset($_GET['expired'])): ?>
            <p>Sesi Anda berakhir.</p>
        <?php endif; ?>
        <?php if ($flash !== ''): ?>
            <p><?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <label for="nama">Nama:</label>
        <input type="text" id="nama" name="nama" autocomplete="username" required><br><br>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" autocomplete="current-password" required><br><br>

        <input type="submit" value="Login">
    </form>
</body>

</html>