<?php
// Latihan 1: tampilkan jawaban konsep session dan cookie.
require_once 'session.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan 1 - Konsep Session</title>
</head>
<body>
    <h1>Latihan 1: Konsep Session</h1>

    <section>
        <h2>Nama cookie session</h2>
        <p>Nama cookie session PHP pada aplikasi ini: <strong><?= htmlspecialchars(session_name(), ENT_QUOTES, 'UTF-8') ?></strong>.</p>
        <p>Periksa nilainya dan masa berlakunya melalui DevTools browser: Application/Storage &gt; Cookies.</p>
    </section>

    <section>
        <h2>Klasifikasi penyimpanan</h2>
        <table border="1">
            <thead>
                <tr><th>Data</th><th>Penyimpanan</th><th>Alasan</th></tr>
            </thead>
            <tbody>
                <tr><td>Tema gelap</td><td>Cookie</td><td>Preferensi kecil yang dapat bertahan antar kunjungan.</td></tr>
                <tr><td>Isi keranjang</td><td>Session untuk tamu; database setelah terkait ke akun</td><td>Session menyimpan keranjang sementara, database dapat mempertahankannya setelah browser ditutup.</td></tr>
                <tr><td>Password</td><td>Database dalam bentuk hash</td><td>Password tidak disimpan dalam session atau cookie, dan tidak disimpan sebagai teks biasa.</td></tr>
                <tr><td>Jumlah kunjungan</td><td>Session</td><td>Counter sementara per session; gunakan database jika perlu dihitung secara permanen.</td></tr>
                <tr><td>Role user</td><td>Database sebagai sumber data, session setelah login</td><td>Role dipakai untuk pengecekan akses di server dan tidak boleh dipercaya dari cookie.</td></tr>
            </tbody>
        </table>
    </section>

    <section>
        <h2>Mengapa keranjang tamu dapat hilang?</h2>
        <p>Keranjang tamu disimpan di session server dan browser membawa session ID melalui cookie PHPSESSID. Cookie session biasanya berakhir saat browser ditutup, sehingga browser tidak lagi mengirim ID tersebut. Setelah login, isi keranjang hanya tetap tersedia jika aplikasi mengaitkan atau menyimpannya ke database berdasarkan akun; session saja tidak otomatis menyimpannya secara permanen.</p>
    </section>

    <p><a href="index.php">Kembali ke daftar latihan</a></p>
</body>
</html>
