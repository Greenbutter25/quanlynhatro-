<?php
// ajax/auth_handler.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../models/User.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Phương thức yêu cầu không hợp lệ!');
}

$action = $_POST['action'] ?? '';
$userModel = new User();

switch ($action) {
    case 'login':
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($username) || empty($password)) {
            jsonResponse(false, 'Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu!');
        }

        $user = $userModel->authenticate($username, $password);
        if ($user) {
            $_SESSION['user_id']   = (int)$user['id'];
            $_SESSION['username']  = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role']      = $user['role'];

            $redirectUrl = ($user['role'] === 'admin') ? 'index.php?page=rooms' : 'index.php?page=my_room';
            jsonResponse(true, 'Đăng nhập thành công!', ['redirect' => $redirectUrl]);
        } else {
            jsonResponse(false, 'Tên đăng nhập hoặc mật khẩu không chính xác!');
        }
        break;

    case 'change_password':
        if (!isset($_SESSION['user_id'])) {
            jsonResponse(false, 'Vui lòng đăng nhập để thực hiện!');
        }

        $oldPassword = $_POST['old_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (empty($oldPassword) || empty($newPassword)) {
            jsonResponse(false, 'Vui lòng nhập đầy đủ thông tin mật khẩu!');
        }

        if ($newPassword !== $confirmPassword) {
            jsonResponse(false, 'Mật khẩu xác nhận không khớp!');
        }

        if (strlen($newPassword) < 6) {
            jsonResponse(false, 'Mật khẩu mới phải có ít nhất 6 ký tự!');
        }

        $ok = $userModel->changePassword($_SESSION['user_id'], $oldPassword, $newPassword);
        if ($ok) {
            jsonResponse(true, 'Đổi mật khẩu thành công!');
        } else {
            jsonResponse(false, 'Mật khẩu hiện tại không chính xác!');
        }
        break;

    default:
        jsonResponse(false, 'Hành động không hợp lệ!');
}
