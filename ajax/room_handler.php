<?php
/**
 * ajax/room_handler.php
 * Xử lý các yêu cầu AJAX quản lý phòng trọ (create, get, update, delete, list)
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../models/Room.php';

// Chỉ cho phép tài khoản Chủ trọ (admin) thao tác dữ liệu phòng
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    jsonResponse(false, 'Bạn không có quyền thực hiện thao tác này!');
}

$action = $_POST['action'] ?? '';
$roomModel = new Room();

switch ($action) {
    // Thêm phòng mới
    case 'create':
        $roomName = trim($_POST['room_name'] ?? '');
        $price = (float)($_POST['price'] ?? 0);

        if (empty($roomName) || $price <= 0) {
            jsonResponse(false, 'Tên phòng và giá thuê không được để trống!');
        }

        $data = [
            'room_name'   => $roomName,
            'floor'       => (int)($_POST['floor'] ?? 1),
            'area'        => (float)($_POST['area'] ?? 20),
            'price'       => $price,
            'status'      => $_POST['status'] ?? 'available',
            'description' => trim($_POST['description'] ?? ''),
            'image'       => trim($_POST['image'] ?? ''),
            'max_tenants' => (int)($_POST['max_tenants'] ?? 2)
        ];

        $id = $roomModel->create($data);
        if ($id) {
            jsonResponse(true, 'Thêm phòng mới thành công!', ['id' => $id]);
        } else {
            jsonResponse(false, 'Lỗi khi thêm phòng vào CSDL!');
        }
        break;

    // Lấy chi tiết 1 phòng theo ID để hiển thị lên Modal chỉnh sửa
    case 'get':
        $id = (int)($_POST['id'] ?? 0);
        $room = $roomModel->getById($id);
        if ($room) {
            jsonResponse(true, 'Thành công', $room);
        } else {
            jsonResponse(false, 'Không tìm thấy phòng!');
        }
        break;

    // Cập nhật thông tin phòng theo ID
    case 'update':
        $id = (int)($_POST['id'] ?? 0);
        $roomName = trim($_POST['room_name'] ?? '');
        $price = (float)($_POST['price'] ?? 0);

        if (empty($roomName) || $price <= 0) {
            jsonResponse(false, 'Tên phòng và giá thuê không được để trống!');
        }

        $data = [
            'room_name'   => $roomName,
            'floor'       => (int)($_POST['floor'] ?? 1),
            'area'        => (float)($_POST['area'] ?? 20),
            'price'       => $price,
            'status'      => $_POST['status'] ?? 'available',
            'description' => trim($_POST['description'] ?? ''),
            'image'       => trim($_POST['image'] ?? ''),
            'max_tenants' => (int)($_POST['max_tenants'] ?? 2)
        ];

        $ok = $roomModel->update($id, $data);
        if ($ok) {
            jsonResponse(true, 'Cập nhật phòng thành công!');
        } else {
            jsonResponse(false, 'Lỗi khi cập nhật phòng!');
        }
        break;

    // Xóa phòng theo ID (bắt Exception nếu phòng đang có ràng buộc hợp đồng)
    case 'delete':
        $id = (int)($_POST['id'] ?? 0);
        try {
            $ok = $roomModel->delete($id);
            if ($ok) {
                jsonResponse(true, 'Xóa phòng thành công!');
            } else {
                jsonResponse(false, 'Không thể xóa phòng!');
            }
        } catch (Exception $e) {
            jsonResponse(false, $e->getMessage());
        }
        break;

    // Truy vấn danh sách phòng theo các bộ lọc tìm kiếm
    case 'list':
        $filters = [
            'status' => $_POST['status'] ?? '',
            'floor'  => $_POST['floor'] ?? '',
            'search' => $_POST['search'] ?? ''
        ];
        $rooms = $roomModel->getAll($filters);
        jsonResponse(true, 'Thành công', $rooms);
        break;

    default:
        jsonResponse(false, 'Hành động không hợp lệ!');
}
