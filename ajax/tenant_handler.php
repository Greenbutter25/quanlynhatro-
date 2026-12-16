<?php
/**
 * ajax/tenant_handler.php - TRẠM ĐIỀU PHỐI AJAX QUẢN LÝ KHÁCH THUÊ
 * Hỗ trợ đủ 4 Flow chuẩn: get + update (Sửa), delete (Xóa an toàn), create (Thêm hồ sơ), list (Tìm kiếm).
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../models/Tenant.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    jsonResponse(false, 'Bạn không có quyền thực hiện thao tác này!');
}

$action = $_POST['action'] ?? '';
$tenantModel = new Tenant();

switch ($action) {
    case 'get':
        $id = (int)($_POST['id'] ?? 0);
        $t = $tenantModel->getById($id);
        $t ? jsonResponse(true, 'Thành công', $t) : jsonResponse(false, 'Không tìm thấy khách thuê!');
        break;

    case 'create':
        $fullName = trim($_POST['full_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $cccd = trim($_POST['cccd'] ?? '');

        if (empty($fullName) || empty($phone) || empty($cccd)) {
            jsonResponse(false, 'Họ tên, số điện thoại và CCCD là bắt buộc!');
        }

        // Hồ sơ trước, tài khoản chỉ được cấp ở bước xác nhận đã ký hợp đồng.
        $data = [
            'user_id'       => null,
            'full_name'     => $fullName,
            'phone'         => $phone,
            'email'         => trim($_POST['email'] ?? ''),
            'cccd'          => $cccd,
            'gender'        => $_POST['gender'] ?? 'male',
            'date_of_birth' => $_POST['date_of_birth'] ?? null,
            'address'       => trim($_POST['address'] ?? '')
        ];

        $id = $tenantModel->create($data);
        if ($id) {
            jsonResponse(true, 'Thêm khách thuê thành công!', ['id' => $id]);
        } else {
            jsonResponse(false, 'Lỗi khi lưu thông tin khách thuê!');
        }
        break;

    case 'update':
        $id = (int)($_POST['id'] ?? 0);
        $fullName = trim($_POST['full_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $cccd = trim($_POST['cccd'] ?? '');

        if (empty($fullName) || empty($phone) || empty($cccd)) {
            jsonResponse(false, 'Họ tên, số điện thoại và CCCD là bắt buộc!');
        }

        $data = [
            'full_name'     => $fullName,
            'phone'         => $phone,
            'email'         => trim($_POST['email'] ?? ''),
            'cccd'          => $cccd,
            'gender'        => $_POST['gender'] ?? 'male',
            'date_of_birth' => $_POST['date_of_birth'] ?? null,
            'address'       => trim($_POST['address'] ?? '')
        ];

        $ok = $tenantModel->update($id, $data);
        jsonResponse($ok, $ok ? 'Cập nhật thông tin khách thuê thành công!' : 'Lỗi khi cập nhật!');
        break;

    case 'delete':
        $id = (int)($_POST['id'] ?? 0);
        try {
            $ok = $tenantModel->delete($id);
            jsonResponse($ok, $ok ? 'Xóa khách thuê thành công!' : 'Không thể xóa khách thuê!');
        } catch (Exception $e) {
            jsonResponse(false, $e->getMessage());
        }
        break;

    case 'list':
        $search = $_POST['search'] ?? '';
        $tenants = $tenantModel->getAll($search);
        jsonResponse(true, 'Thành công', $tenants);
        break;

    default:
        jsonResponse(false, 'Hành động không hợp lệ!');
}
