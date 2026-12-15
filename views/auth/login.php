<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Quản Lý Nhà Trọ</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">
    <link href="assets/vendor/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #EFF6FF 0%, #F8FAFC 100%);
            padding: 1.5rem;
        }
        .login-card {
            width: 100%;
            max-width: 440px;
            padding: 2.5rem;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01);
        }
    </style>
</head>
<body>

<div class="login-card card">
    <div class="text-center mb-4">
        <div class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-circle mb-3" style="width: 56px; height: 56px;">
            <i class="bi bi-houses-fill fs-3"></i>
        </div>
        <h4 class="fw-bold mb-1">Hệ Thống Nhà Trọ</h4>
        <p class="text-muted small">Đăng nhập tài khoản Chủ trọ hoặc Khách thuê</p>
    </div>

    <div id="loginAlert" class="alert alert-danger d-none py-2 px-3 small" role="alert"></div>

    <form id="loginForm">
        <div class="mb-3">
            <label for="username" class="form-label small fw-semibold text-muted">Tên đăng nhập</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-muted"></i></span>
                <input type="text" class="form-control border-start-0 ps-0" id="username" name="username" placeholder="Nhập username" required autofocus>
            </div>
        </div>

        <div class="mb-4">
            <label for="password" class="form-label small fw-semibold text-muted">Mật khẩu</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                <input type="password" class="form-control border-start-0 ps-0" id="password" name="password" placeholder="Nhập mật khẩu" required>
            </div>
        </div>

        <button type="submit" id="btnLogin" class="btn btn-primary w-100 py-2 fw-semibold">
            <span class="spinner-border spinner-border-sm me-2 d-none" role="status" aria-hidden="true"></span>
            <span>Đăng nhập</span>
        </button>
    </form>

    <div class="mt-4 p-3 bg-light rounded text-muted small">
        <div class="fw-semibold mb-1 text-dark"><i class="bi bi-info-circle me-1 text-primary"></i> Tài khoản mẫu dùng thử:</div>
        <div><strong>Chủ trọ (Admin):</strong> <code>admin</code> / <code>admin123</code></div>
        <div><strong>Khách thuê:</strong> <code>tenant1</code> / <code>123456</code></div>
    </div>

    <div class="text-center mt-4">
        <a href="index.php?page=home" class="text-decoration-none small text-muted">
            <i class="bi bi-arrow-left me-1"></i> Về trang chủ xem phòng còn trống
        </a>
    </div>
</div>

<script src="assets/vendor/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.php"></script>
<script src="assets/js/auth.php"></script>
</body>
</html>
