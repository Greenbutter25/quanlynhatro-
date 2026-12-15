<?php
// ajax/service_handler.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../models/Service.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    jsonResponse(false, 'Bạn không có quyền thực hiện thao tác này!');
}

$action = $_POST['action'] ?? '';
$serviceModel = new Service();

switch ($action) {
    case 'get':
        $id = (int)($_POST['id'] ?? 0);
        $s = $serviceModel->getById($id);
        $s ? jsonResponse(true, 'Thành công', $s) : jsonResponse(false, 'Không tìm thấy dịch vụ!');
        break;

    case 'create':
        $name = trim($_POST['service_name'] ?? '');
        $price = (float)($_POST['unit_price'] ?? 0);
        if (empty($name)) {
            jsonResponse(false, 'Tên dịch vụ không được để trống!');
        }
        $data = [
            'service_name' => $name,
            'unit'         => trim($_POST['unit'] ?? ''),
            'unit_price'   => $price,
            'is_metered'   => (int)($_POST['is_metered'] ?? 0),
            'is_active'    => (int)($_POST['is_active'] ?? 1)
        ];
        $id = $serviceModel->create($data);
        jsonResponse($id ? true : false, $id ? 'Thêm dịch vụ thành công!' : 'Lỗi khi thêm dịch vụ!');
        break;

    case 'update':
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['service_name'] ?? '');
        $price = (float)($_POST['unit_price'] ?? 0);
        if (empty($name)) {
            jsonResponse(false, 'Tên dịch vụ không được để trống!');
        }
        $data = [
            'service_name' => $name,
            'unit'         => trim($_POST['unit'] ?? ''),
            'unit_price'   => $price,
            'is_metered'   => (int)($_POST['is_metered'] ?? 0),
            'is_active'    => (int)($_POST['is_active'] ?? 1)
        ];
        $ok = $serviceModel->update($id, $data);
        jsonResponse($ok, $ok ? 'Cập nhật dịch vụ thành công!' : 'Lỗi khi cập nhật dịch vụ!');
        break;

    case 'delete':
        $id = (int)($_POST['id'] ?? 0);
        $ok = $serviceModel->delete($id);
        jsonResponse($ok, $ok ? 'Xóa dịch vụ thành công!' : 'Không thể xóa dịch vụ!');
        break;

    case 'list':
        $services = $serviceModel->getAll();
        jsonResponse(true, 'Thành công', $services);
        break;

    default:
        jsonResponse(false, 'Hành động không hợp lệ!');
}
