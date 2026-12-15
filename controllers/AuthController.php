<?php
// controllers/AuthController.php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../includes/functions.php';

class AuthController {
    public function showLogin(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (isset($_SESSION['user_id'])) {
            if ($_SESSION['role'] === 'admin') {
                header('Location: index.php?page=rooms');
            } else {
                header('Location: index.php?page=my_room');
            }
            exit;
        }
        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function logout(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION = [];
        session_destroy();
        header('Location: index.php?page=login');
        exit;
    }

    public function showChangePassword(): void {
        $pageTitle = 'Đổi mật khẩu';
        require_once __DIR__ . '/../views/tenant/change_password.php';
    }
}
