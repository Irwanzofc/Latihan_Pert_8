<?php
// Latihan 4: panduan eksperimen DevTools dan penjelasan timeout/fingerprint.
require_once 'session.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan 4 - Eksperimen dan Timeout</title>
</head>
<body>
    <h1>Latihan 4: Eksperimen dan timeout</h1>

    <section>
        <h2>Eksperimen DevTools</h2>
        <ol>
            <li>Login, lalu buka Application/Storage &gt; Cookies di DevTools browser.</li>
            <li>Ubah nilai cookie <?= htmlspecialchars(session_name(), ENT_QUOTES, 'UTF-8') ?> lalu buka halaman yang dilindungi, misalnya <a href="beranda.php">beranda</a>.</li>
            <li>Hapus cookie tersebut dan buka halaman terlindungi lagi.</li>
        </ol>
        <p>Dengan session ID yang tidak dikenal, server membuat session baru; halaman terlindungi mengarahkan pengguna yang belum login ke login. Tanpa cookie, browser tidak lagi mengirim session ID sebelumnya.</p>
    </section>

    <section>
        <h2>Idle timeout dan fingerprint</h2>
        <p>Halaman terlindungi memeriksa aktivitas terakhir setiap request. Setelah tidak aktif lebih dari dua menit, session dihapus dan login menampilkan pesan “Sesi Anda berakhir”. Hash User-Agent juga dibandingkan pada setiap request; bila berbeda, session diakhiri.</p>
        <p>Fingerprint User-Agent sederhana bukan identitas yang kuat: nilai User-Agent dapat ditiru, dan perubahan browser atau perangkat dapat mengakhiri session yang sah.</p>
    </section>

    <p><a href="index.php">Kembali ke daftar latihan</a></p>
</body>
</html>
