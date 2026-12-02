<?php

// Latihan RBAC dan 5: akses user dengan prepared statement dan verifikasi hash password.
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

        return password_verify($password, $user['password']) ? $user : null;
    }
}

?>