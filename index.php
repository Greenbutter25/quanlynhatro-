<?php
/**
 * index.php - FRONT CONTROLLER & ROUTER TRUNG TÂM
 * ------------------------------------------------------------
 * [THUYẾT TRÌNH KIẾN TRÚC MVC]:
 * - Mọi yêu cầu tải trang (HTTP GET ?page=...) đều đi qua điểm vào duy nhất này.
 * - Tách bạch 3 nhóm quyền truy cập:
 *   1. Công khai (Public):  page=home (xem 40 phòng trống, lọc giá/tầng, đặt lịch Zalo)
 *   2. Xác thực (Auth):     page=login, logout, change_password
 *   3. Chủ trọ (Admin):     rooms, tenants, contracts, invoices, services (bảo vệ bởi requireRole('admin'))
 *   4. Khách thuê (Tenant): my_room, tenant_services, tenant_contract, tenant_invoices (requireRole('tenant'))
 * - Lưu ý: Các thao tác Thêm/Sửa/Xóa/Tìm kiếm không đi qua index.php mà gọi bất đồng bộ
 *   từ trình duyệt thẳng tới thư mục ajax/*_handler.php để không phải tải lại trang.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth_check.php';

require_once __DIR__ . '/controllers/HomeController.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/DashboardController.php';
require_once __DIR__ . '/controllers/RoomController.php';
require_once __DIR__ . '/controllers/TenantController.php';
require_once __DIR__ . '/controllers/ContractController.php';
require_once __DIR__ . '/controllers/InvoiceController.php';
require_once __DIR__ . '/controllers/ServiceController.php';

$page = $_GET['page'] ?? '';

// Nếu chưa chọn trang, điều hướng theo quyền đăng nhập
if (empty($page)) {
    if (!isAuthenticated()) {
        $page = 'home'; // Mặc định hiển thị Landing Page công khai xem phòng trống
    } else {
        $page = (currentUserRole() === 'admin') ? 'rooms' : 'my_room';
    }
}

switch ($page) {
    // --- Trang chủ công khai (Landing Page xem phòng trống) ---
    case 'home':
        (new HomeController())->index();
        break;

    // --- Xác thực ---
    case 'login':
        (new AuthController())->showLogin();
        break;

    case 'logout':
        (new AuthController())->logout();
        break;

    case 'change_password':
        requireLogin();
        (new AuthController())->showChangePassword();
        break;

    // --- Phân hệ Chủ trọ (Admin) ---
    case 'dashboard':
        requireRole('admin');
        header('Location: index.php?page=rooms');
        exit;

    case 'rooms':
        requireRole('admin');
        (new RoomController())->index();
        break;

    case 'tenants':
        requireRole('admin');
        (new TenantController())->index();
        break;

    case 'contracts':
        requireRole('admin');
        (new ContractController())->index();
        break;

    case 'invoices':
        requireRole('admin');
        (new InvoiceController())->index();
        break;

    case 'services':
        requireRole('admin');
        (new ServiceController())->index();
        break;

    // --- Phân hệ Khách thuê (Tenant) ---
    case 'my_room':
        requireRole('tenant');
        (new DashboardController())->tenantRoom();
        break;

    case 'tenant_services':
        requireRole('tenant');
        (new ServiceController())->tenantServices();
        break;

    case 'tenant_contract':
        requireRole('tenant');
        (new ContractController())->tenantContract();
        break;

    case 'tenant_invoices':
        requireRole('tenant');
        (new InvoiceController())->tenantInvoices();
        break;

    // --- Mặc định: 404 Không tìm thấy ---
    default:
        http_response_code(404);
        echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>404 Not Found</title><link href="assets/vendor/bootstrap.min.css" rel="stylesheet"></head><body class="p-5 text-center">';
        echo '<h1 class="display-4 fw-bold text-danger">404</h1>';
        echo '<p class="lead">Trang bạn yêu cầu không tồn tại hoặc bạn không có quyền truy cập!</p>';
        echo '<a href="index.php" class="btn btn-primary">Quay lại trang chủ</a>';
        echo '</body></html>';
        break;
}
