<?php
// Latihan 2: simpan isi keranjang dan hitung total melalui session.
require_once 'session.php';

$products = [
    1 => ['name' => 'Buku', 'price' => 25000],
    2 => ['name' => 'Pulpen', 'price' => 5000],
    3 => ['name' => 'Buku tulis', 'price' => 10000],
];

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['clear'])) {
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

    header('Location: cart.php');
    exit();
}

$total = 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan 2 - Keranjang</title>
</head>
<body>
    <h1>Latihan 2: Keranjang belanja session</h1>

    <form method="post">
        <label for="product_id">Produk:</label>
        <select id="product_id" name="product_id">
            <?php foreach ($products as $id => $product): ?>
                <option value="<?= (int) $id ?>"><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endforeach; ?>
        </select>
        <label for="quantity">Jumlah:</label>
        <input id="quantity" type="number" name="quantity" min="1" value="1" required>
        <button type="submit">Tambah ke keranjang</button>
    </form>

    <h2>Isi keranjang</h2>
    <?php if ($_SESSION['cart'] === []): ?>
        <p>Keranjang masih kosong.</p>
    <?php else: ?>
        <table border="1">
            <thead>
                <tr><th>Produk</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th></tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['cart'] as $id => $quantity): ?>
                    <?php if (isset($products[$id])): ?>
                        <?php $subtotal = $products[$id]['price'] * (int) $quantity; ?>
                        <?php $total += $subtotal; ?>
                        <tr>
                            <td><?= htmlspecialchars($products[$id]['name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= (int) $quantity ?></td>
                            <td>Rp<?= number_format($products[$id]['price'], 0, ',', '.') ?></td>
                            <td>Rp<?= number_format($subtotal, 0, ',', '.') ?></td>
                        </tr>
                    <?php endif; ?>
                <?php endforeach; ?>
                <tr><th colspan="3">Total</th><th>Rp<?= number_format($total, 0, ',', '.') ?></th></tr>
            </tbody>
        </table>
    <?php endif; ?>

    <form method="post">
        <button type="submit" name="clear" value="1">Kosongkan keranjang</button>
    </form>
    <p><a href="index.php">Kembali ke daftar latihan</a></p>
</body>
</html>
