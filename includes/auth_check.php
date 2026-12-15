<?php
// ============================================================
// KIỂM TRA ĐĂNG NHẬP & PHÂN QUYỀN TRUY CẬP (AUTH MIDDLEWARE)
// ============================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isAuthenticated(): bool {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function requireLogin(): void {
    if (!isAuthenticated()) {
        header('Location: index.php?page=login');
        exit;
    }
}

function requireRole(string $role): void {
    requireLogin();
    if ($_SESSION['role'] !== $role) {
        if ($_SESSION['role'] === 'admin') {
            header('Location: index.php?page=rooms');
        } else {
            header('Location: index.php?page=my_room');
        }
        exit;
    }
}

function currentUserId(): ?int {
    return $_SESSION['user_id'] ?? null;
}

function currentUserRole(): ?string {
    return $_SESSION['role'] ?? null;
}

function currentUserName(): string {
    return $_SESSION['full_name'] ?? 'Người dùng';
}
