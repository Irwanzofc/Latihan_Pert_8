<?php

// Latihan RBAC, 4, dan tugas mandiri: autentikasi, role, timeout, dan logout.
require_once 'session.php';

class Auth
{
    public function wajibLogin()
    {
        if (empty($_SESSION['login']) || empty($_SESSION['user_id'])) {
            header('Location: login.php');
            exit();
        }

        $userAgent = (string) ($_SERVER['HTTP_USER_AGENT'] ?? '');
        $userAgentHash = hash('sha256', $userAgent);

        if (
            !isset($_SESSION['last_activity'], $_SESSION['user_agent_hash'])
            || time() - $_SESSION['last_activity'] > 120
        ) {
            $this->akhiriSession();
            header('Location: login.php?expired=1');
            exit();
        }

        if (!hash_equals($_SESSION['user_agent_hash'], $userAgentHash)) {
            $this->akhiriSession();
            header('Location: login.php');
            exit();
        }

        $_SESSION['last_activity'] = time();
    }

    public function wajibRole(array $boleh)
    {
        $this->wajibLogin();

        if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $boleh, true)) {
            http_response_code(403);
            exit('403 - Akses ditolak.');
        }
    }

    public function logout()
    {
        $this->akhiriSession();
    }

    private function akhiriSession()
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'],
            ]);
        }

        session_destroy();
    }
}
