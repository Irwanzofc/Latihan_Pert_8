<?php

// Tugas mandiri: operasi data pengguna.
require_once 'database.php';

class user extends Database
{
    public function __construct()
    {
        parent::__construct();
    }

    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email, role FROM users ORDER BY id");
        $users = [];

        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }

        return $users;
    }

    public function getUserById($id)
    {
        $stmt = $this->conn->prepare("SELECT id, nama, email, role FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        return $user;
    }

    public function createUser($nama, $email, $password, $role)
    {
        $this->validateRole($role);
        $this->checkDuplicate($nama, $email);

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nama, $email, $hashedPassword, $role);
        $stmt->execute();
        $stmt->close();

        return $this->conn->insert_id;
    }

    public function updateUser($id, $nama, $email, $role, $password)
    {
        $this->validateRole($role);
        $this->checkDuplicate($nama, $email, $id);

        if ($password !== '') {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->conn->prepare("UPDATE users SET nama = ?, email = ?, role = ?, password = ? WHERE id = ?");
            $stmt->bind_param("ssssi", $nama, $email, $role, $hashedPassword, $id);
        } else {
            $stmt = $this->conn->prepare("UPDATE users SET nama = ?, email = ?, role = ? WHERE id = ?");
            $stmt->bind_param("sssi", $nama, $email, $role, $id);
        }

        $stmt->execute();
        $stmt->close();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }

    public function countAdmins()
    {
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM users WHERE role = 'admin'");
        $row = $result->fetch_assoc();

        return (int) $row['total'];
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

    private function validateRole($role)
    {
        if (!in_array($role, ['admin', 'editor', 'viewer'], true)) {
            throw new InvalidArgumentException('Role pengguna tidak valid.');
        }
    }

    private function checkDuplicate($nama, $email, $excludeId = 0)
    {
        $stmt = $this->conn->prepare("SELECT id FROM users WHERE (nama = ? OR email = ?) AND id <> ? LIMIT 1");
        $stmt->bind_param("ssi", $nama, $email, $excludeId);
        $stmt->execute();
        $result = $stmt->get_result();
        $duplicate = $result->fetch_assoc();
        $stmt->close();

        if ($duplicate) {
            throw new InvalidArgumentException('Nama atau email sudah digunakan.');
        }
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
            // Migrasi password plaintext lama ke hash setelah kecocokan pertama.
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