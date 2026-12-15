<?php
// ajax/contract_service_handler.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../models/ContractService.php';
require_once __DIR__ . '/../models/Tenant.php';
require_once __DIR__ . '/../models/Contract.php';

if (!isset($_SESSION['user_id'])) {
    jsonResponse(false, 'Vui lòng đăng nhập!');
}

$tenantModel = new Tenant();
$contractModel = new Contract();
$contractServiceModel = new ContractService();

$action = $_POST['action'] ?? '';
$isAdmin = $_SESSION['role'] === 'admin';
if ($isAdmin) {
    if ($action !== 'get_services') {
        jsonResponse(false, 'Chỉ khách thuê được đăng ký hoặc hủy dịch vụ của mình!');
    }
    $contractId = (int)($_POST['contract_id'] ?? 0);
    if (!$contractId || !$contractModel->getById($contractId)) {
        jsonResponse(false, 'Hợp đồng không tồn tại!');
    }
} else {
    if ($_SESSION['role'] !== 'tenant') {
        jsonResponse(false, 'Vai trò tài khoản không hợp lệ!');
    }
    $tenant = $tenantModel->getByUserId((int)$_SESSION['user_id']);
    if (!$tenant) {
        jsonResponse(false, 'Hồ sơ người thuê không tồn tại!');
    }
    $contract = $contractModel->getActiveByTenantId((int)$tenant['id']);
    $contractId = $contract ? (int)$contract['id'] : 0;
    if (!$contractId) {
        jsonResponse(false, 'Bạn chưa có hợp đồng thuê phòng nào đang hoạt động!');
    }
}

$serviceId = (int)($_POST['service_id'] ?? 0);

switch ($action) {
    case 'subscribe':
        if (!$serviceId) {
            jsonResponse(false, 'Vui lòng chọn dịch vụ hợp lệ!');
        }
        $ok = $contractServiceModel->subscribe($contractId, $serviceId);
        $total = $contractServiceModel->getMonthlyTotal($contractId);
        if ($ok) {
            jsonResponse(true, 'Đăng ký dịch vụ thành công! Dịch vụ sẽ được tính vào hóa đơn hàng tháng.', ['total' => $total, 'total_formatted' => formatVND($total)]);
        } else {
            jsonResponse(false, 'Không thể đăng ký dịch vụ lúc này!');
        }
        break;

    case 'unsubscribe':
        if (!$serviceId) {
            jsonResponse(false, 'Vui lòng chọn dịch vụ hợp lệ!');
        }
        $ok = $contractServiceModel->unsubscribe($contractId, $serviceId);
        $total = $contractServiceModel->getMonthlyTotal($contractId);
        if ($ok) {
            jsonResponse(true, 'Đã hủy dịch vụ thành công!', ['total' => $total, 'total_formatted' => formatVND($total)]);
        } else {
            jsonResponse(false, 'Không thể hủy dịch vụ lúc này!');
        }
        break;

    case 'get_services':
        $services = $contractServiceModel->getServicesWithStatus($contractId);
        $total = $contractServiceModel->getMonthlyTotal($contractId);
        jsonResponse(true, 'Thành công', ['services' => $services, 'total' => $total, 'total_formatted' => formatVND($total)]);
        break;

    default:
        jsonResponse(false, 'Hành động không hợp lệ!');
}
