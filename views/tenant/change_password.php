<?php
// views/tenant/change_password.php
require_once __DIR__ . '/../../includes/header.php';
if (currentUserRole() === 'admin') {
    require_once __DIR__ . '/../../includes/sidebar_admin.php';
} else {
    require_once __DIR__ . '/../../includes/sidebar_tenant.php';
}
?>

<main class="main-content flex-grow-1">
    <div class="top-navbar">
        <div>
            <h4 class="fw-bold mb-1">Đổi Mật Khẩu</h4>
            <span class="text-muted small">Bảo mật tài khoản cá nhân của bạn</span>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form id="changePasswordForm">
                        <div class="mb-3">
                            <label for="oldPassword" class="form-label small fw-semibold">Mật khẩu hiện tại <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="oldPassword" name="old_password" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label for="newPassword" class="form-label small fw-semibold">Mật khẩu mới (tối thiểu 6 ký tự) <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="newPassword" name="new_password" required minlength="6">
                        </div>

                        <div class="mb-4">
                            <label for="confirmPassword" class="form-label small fw-semibold">Xác nhận mật khẩu mới <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="confirmPassword" name="confirm_password" required minlength="6">
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2">
                            <i class="bi bi-shield-lock me-1"></i> Cập nhật mật khẩu
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php $extraJs = ['assets/js/auth.php']; require_once __DIR__ . '/../../includes/footer.php'; ?>
