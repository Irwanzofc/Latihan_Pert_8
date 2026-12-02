<?php
// Latihan 2: counter kunjungan, keranjang, dan total harga memakai session.
require_once 'session.php';

$products = [
    1 => ['name' => 'Buku', 'price' => 25000],
    2 => ['name' => 'Pulpen', 'price' => 5000],
    3 => ['name' => 'Buku tulis', 'price' => 10000],
];

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$resetCount = $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_count']);

if ($resetCount) {
    $_SESSION['visit_count'] = 0;
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['clear_cart'])) {
        $_SESSION['cart'] = [];
    } elseif (
        isset($_POST['product_id'], $_POST['quantity'])
        && is_string($_POST['product_id'])
        && is_string($_POST['quantity'])
    ) {
        $productId = filter_var($_POST['product_id'], FILTER_VALIDATE_INT);
        $quantity = filter_var($_POST['quantity'], FILTER_VALIDATE_INT);

        if ($productId !== false && isset($products[$productId]) && $quantity !== false && $quantity > 0) {
            $_SESSION['cart'][$productId] = ($_SESSION['cart'][$productId] ?? 0) + $quantity;
        }
    }

    header('Location: latihan_session.php');
    exit();
} else {
    $_SESSION['visit_count'] = ($_SESSION['visit_count'] ?? 0) + 1;
}

$total = 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan Session</title>
</head>
<body>
    <h1>Latihan 2: Session</h1>
    <p>Anda mengunjungi halaman ini <?= (int) $_SESSION['visit_count'] ?> kali.</p>
    <form method="post">
        <button type="submit" name="reset_count" value="1">Reset counter</button>
    </form>

    <h2>Keranjang</h2>
    <form method="post">
        <label for="product_id">Produk:</label>
        <select id="product_id" name="product_id">
            <?php foreach ($products as $id => $product): ?>
                <option value="<?= (int) $id ?>"><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endforeach; ?>
        </select>
        <label for="quantity">Jumlah:</label>
        <input id="quantity" type="number" name="quantity" min="1" value="1" required>
        <button type="submit">Tambah</button>
    </form>

    <?php if ($_SESSION['cart'] === []): ?>
        <p>Keranjang masih kosong.</p>
    <?php else: ?>
        <table border="1">
            <thead>
                <tr><th>Produk</th><th>Jumlah</th><th>Subtotal</th></tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['cart'] as $id => $quantity): ?>
                    <?php if (isset($products[$id])): ?>
                        <?php $subtotal = $products[$id]['price'] * (int) $quantity; ?>
                        <?php $total += $subtotal; ?>
                        <tr>
                            <td><?= htmlspecialchars($products[$id]['name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= (int) $quantity ?></td>
                            <td>Rp<?= number_format($subtotal, 0, ',', '.') ?></td>
                        </tr>
                    <?php endif; ?>
                <?php endforeach; ?>
                <tr><th colspan="2">Total</th><th>Rp<?= number_format($total, 0, ',', '.') ?></th></tr>
            </tbody>
        </table>
    <?php endif; ?>
    <form method="post">
        <button type="submit" name="clear_cart" value="1">Kosongkan keranjang</button>
    </form>
    <a href="index.php">Kembali</a>
</body>
</html>
