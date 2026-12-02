<?php
// Latihan 5: catat celah, ancaman, dan perbaikan keamanan.
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan 5 - Audit Keamanan</title>
</head>
<body>
    <h1>Latihan 5: Audit keamanan</h1>
    <p>Contoh awal memiliki celah berikut. Perbaikannya diterapkan pada alur login dan halaman aplikasi ini.</p>

    <table border="1">
        <thead>
            <tr><th>Celah</th><th>Ancaman</th><th>Perbaikan pada proyek</th></tr>
        </thead>
        <tbody>
            <tr><td>Kredensial admin ditulis langsung di kode dan password plaintext.</td><td>Kredensial dapat ditemukan dan akun diambil alih.</td><td>Ambil user dari database, simpan password dengan password_hash(), dan verifikasi dengan password_verify().</td></tr>
            <tr><td>Session ID tidak diperbarui setelah login.</td><td>Session fixation memungkinkan ID lama dipakai setelah autentikasi.</td><td>Panggil session_regenerate_id(true) setelah login berhasil.</td></tr>
            <tr><td>Role disimpan dalam cookie.</td><td>Pengguna dapat mengubah cookie untuk mencoba memperoleh akses admin.</td><td>Role diambil dari database dan disimpan di session; otorisasi diperiksa di server.</td></tr>
            <tr><td>Cookie session tidak memakai HttpOnly, Secure, atau SameSite.</td><td>Cookie lebih mudah dicuri lewat skrip atau dikirim melalui koneksi yang tidak aman.</td><td>Konfigurasikan atribut session cookie; Secure aktif saat koneksi HTTPS.</td></tr>
            <tr><td>Nilai GET langsung ditampilkan.</td><td>Input berbahaya dapat menjalankan skrip pada browser (XSS).</td><td>Escape output dengan htmlspecialchars(..., ENT_QUOTES, 'UTF-8').</td></tr>
            <tr><td>Input POST dipakai tanpa validasi dan query bisa dirangkai langsung.</td><td>Input tidak valid atau SQL injection dapat merusak data dan proses login.</td><td>Validasi input dan gunakan prepared statement.</td></tr>
        </tbody>
    </table>

    <h2>Contoh output yang aman</h2>
    <pre><code>&lt;?= htmlspecialchars($_GET['nama'] ?? '', ENT_QUOTES, 'UTF-8') ?&gt;</code></pre>
    <p>Login aman, pengecekan role, regenerasi ID, timeout, dan logout lengkap ada pada <a href="login_proses.php">proses login</a>, <a href="auth.php">pemeriksaan akses</a>, dan <a href="logout.php">logout</a>.</p>
    <p><a href="index.php">Kembali ke daftar latihan</a></p>
</body>
</html>
