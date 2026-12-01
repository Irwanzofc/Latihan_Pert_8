<!-- Note: -->
<!-- require_once hanya nyertakan/mengcopy code sekali saja ke php tujuan -->
<!-- parent:: fungsinya untuk mengcopy instruksi/perintah sebelumnya/mewarisi di class sebelumnya -->
<!-- Untuk menampilkan getAllUsers tambahkan $user = new user(); yang fungsinya untuk memanggil method getAllUsers -->
<!-- $user = new user(); fungsi untuk memanggil method getAllUsers -->
<!-- $user->getAllUsers(); fungsi untuk menampilkan semua pengguna -->
<!-- $stmt yaitu statement -->
<!-- password_hash() fungsinya untuk menghash password atau mengenkripsi password -->
<!-- VALUES (?, ?, ?) fungsinya untuk menentukan nilai yang akan dimasukkan ke dalam kolom-kolom tertentu,cara kerjanya php bertanya ke database -->
<!-- $stmt->bind_param() fungsinya untuk mengikat parameter ke statement -->
<!-- "sss" fungsinya untuk menentukan tipe data dari parameter yang diikat -->
<?php

require_once 'database.php';

class user extends Database
{
    public function __construct()
    {
        parent::__construct();
    }

    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT * FROM users");
        while ($row = $result->fetch_assoc()) {
            echo "ID: " . htmlspecialchars($row["id"], ENT_QUOTES, 'UTF-8')
                . "<br> - nama: " . htmlspecialchars($row["nama"], ENT_QUOTES, 'UTF-8')
                . "<br> - Role: " . htmlspecialchars($row["role"], ENT_QUOTES, 'UTF-8') . "<br>";
        }
    }
    public function createUser($nama, $password, $role)
    {
        if (!in_array($role, ['admin', 'editor', 'viewer'], true)) {
            throw new InvalidArgumentException('Role pengguna tidak valid.');
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("INSERT INTO users (nama, password, role) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nama, $hashedPassword, $role);
        $stmt->execute();
        $stmt->close();
        return $this->conn->insert_id;
    }
    public function getUserBynama($nama)
    {
        $stmt = $this->conn->prepare("SELECT id, nama, password, role FROM users WHERE nama = ?");
        $stmt->bind_param("s", $nama);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        return $user;
    }

    public function authenticateUserBynama($nama, $password)
    {
        $user = $this->getUserBynama($nama);

        if (!$user) {
            return null;
        }

        if (password_verify($password, $user['password'])) {
            return $user;
        }

        $passwordInfo = password_get_info($user['password']);
        if (
            ($passwordInfo['algo'] === null || $passwordInfo['algo'] === 0)
            && hash_equals($user['password'], $password)
        ) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->bind_param("si", $hashedPassword, $user['id']);
            $stmt->execute();
            $stmt->close();
            $user['password'] = $hashedPassword;
            return $user;
        }

        return null;
    }
}

?>