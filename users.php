<?php

require_once 'auth.php';
require_once 'user.php';

$auth = new Auth();
$auth->wajibRole(['admin']);

$userModel = new user();
$error = '';

if (isset($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
} else {
    $flash = '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) && is_string($_POST['action']) ? $_POST['action'] : '';
    $id = isset($_POST['id']) && is_string($_POST['id'])
        ? filter_var($_POST['id'], FILTER_VALIDATE_INT)
        : false;

    if ($action === 'delete' && $id !== false) {
        if ($id === (int) $_SESSION['user_id']) {
            $error = 'Akun yang sedang digunakan tidak dapat dihapus.';
        } else {
            $userToDelete = $userModel->getUserById($id);
            if (!$userToDelete) {
                $error = 'Pengguna tidak ditemukan.';
            } elseif ($userToDelete['role'] === 'admin' && $userModel->countAdmins() <= 1) {
                $error = 'Admin terakhir tidak dapat dihapus.';
            } else {
                $userModel->deleteUser($id);
                $_SESSION['flash'] = 'Pengguna berhasil dihapus.';
                header('Location: users.php');
                exit();
            }
        }
    } elseif (in_array($action, ['create', 'update'], true)) {
        $nama = isset($_POST['nama']) && is_string($_POST['nama']) ? trim($_POST['nama']) : '';
        $email = isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';
        $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
        $role = isset($_POST['role']) && is_string($_POST['role']) ? $_POST['role'] : '';

        if ($nama === '' || strlen($nama) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
            $error = 'Nama atau email tidak valid.';
        } elseif (!in_array($role, ['admin', 'editor', 'viewer'], true)) {
            $error = 'Role tidak valid.';
        } elseif (($action === 'create' || $password !== '') && strlen($password) < 8) {
            $error = 'Password minimal 8 karakter.';
        } elseif ($action === 'update' && $id === false) {
            $error = 'ID pengguna tidak valid.';
        } elseif ($action === 'update' && !$userModel->getUserById($id)) {
            $error = 'Pengguna tidak ditemukan.';
        } elseif (
            $action === 'update'
            && $id === (int) $_SESSION['user_id']
            && $role !== 'admin'
            && $userModel->countAdmins() <= 1
        ) {
            $error = 'Admin terakhir tidak dapat mengubah role-nya.';
        } else {
            try {
                if ($action === 'create') {
                    $userModel->createUser($nama, $email, $password, $role);
                    $_SESSION['flash'] = 'Pengguna berhasil ditambahkan.';
                    $redirect = 'users.php';
                } else {
                    $userModel->updateUser($id, $nama, $email, $role, $password);
                    $_SESSION['flash'] = 'Pengguna berhasil diperbarui.';
                    $redirect = 'users.php';

                    if ($id === (int) $_SESSION['user_id']) {
                        $_SESSION['user'] = $nama;
                        $_SESSION['role'] = $role;
                        if ($role !== 'admin') {
                            $redirect = 'dashboard.php';
                        }
                    }
                }

                header('Location: ' . $redirect);
                exit();
            } catch (InvalidArgumentException $exception) {
                $error = $exception->getMessage();
            }
        }
    } else {
        $error = 'Permintaan tidak valid.';
    }
}

$editUser = null;
if (isset($_GET['edit']) && is_string($_GET['edit'])) {
    $editId = filter_var($_GET['edit'], FILTER_VALIDATE_INT);
    if ($editId !== false) {
        $editUser = $userModel->getUserById($editId);
    }
}

$users = $userModel->getAllUsers();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengguna</title>
</head>
<body>
    <h1>Kelola Pengguna</h1>
    <?php if ($flash !== ''): ?>
        <p><?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <?php if ($error !== ''): ?>
        <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <h2><?= $editUser ? 'Ubah pengguna' : 'Tambah pengguna' ?></h2>
    <form method="post">
        <input type="hidden" name="action" value="<?= $editUser ? 'update' : 'create' ?>">
        <?php if ($editUser): ?>
            <input type="hidden" name="id" value="<?= (int) $editUser['id'] ?>">
        <?php endif; ?>
        <label for="nama">Nama:</label>
        <input id="nama" name="nama" maxlength="100" value="<?= htmlspecialchars($editUser['nama'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required><br><br>
        <label for="email">Email:</label>
        <input id="email" type="email" name="email" maxlength="100" value="<?= htmlspecialchars($editUser['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required><br><br>
        <label for="password">Password<?= $editUser ? ' baru (kosongkan jika tidak diubah)' : '' ?>:</label>
        <input id="password" type="password" name="password" <?= $editUser ? '' : 'required' ?>><br><br>
        <label for="role">Role:</label>
        <select id="role" name="role" required>
            <?php foreach (['admin', 'editor', 'viewer'] as $role): ?>
                <option value="<?= $role ?>" <?= ($editUser['role'] ?? 'viewer') === $role ? 'selected' : '' ?>><?= ucfirst($role) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit"><?= $editUser ? 'Simpan perubahan' : 'Tambah pengguna' ?></button>
        <?php if ($editUser): ?>
            <a href="users.php">Batal</a>
        <?php endif; ?>
    </form>

    <h2>Daftar pengguna</h2>
    <table border="1">
        <thead>
            <tr><th>Nama</th><th>Email</th><th>Role</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            <?php foreach ($users as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($row['role'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <a href="users.php?edit=<?= (int) $row['id'] ?>">Ubah</a>
                        <?php if ((int) $row['id'] !== (int) $_SESSION['user_id']): ?>
                            <form method="post" style="display:inline">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                <button type="submit">Hapus</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p><a href="admin.php">Kembali</a> | <a href="logout.php">Logout</a></p>
</body>
</html>
