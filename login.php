<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>

<body>
    <form action="login_proses.php" method="POST">
        <h2>Login</h2>
        <label for="nama">Nama:</label>
        <input type="text" id="nama" name="nama" autocomplete="username" required><br><br>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" autocomplete="current-password" required><br><br>

        <input type="submit" value="Login">
    </form>
</body>

</html>