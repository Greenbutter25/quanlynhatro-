<?php
/**
 * ajax/room_handler.php - TRẠM ĐIỀU PHỐI AJAX CỦA PHÂN HỆ PHÒNG TRỌ
 * -----------------------------------------------------------------
 * Nhận yêu cầu HTTP POST từ callApi('room', ...), kiểm tra phiên đăng nhập Admin,
 * sau đó rẽ nhánh theo $_POST['action'] tương ứng với 4 Flow:
 *   - 'create' : Flow Thêm phòng mới
 *   - 'get'    : Flow Sửa (Pha 1 - Lấy thông tin cũ của 1 phòng theo ID)
 *   - 'update' : Flow Sửa (Pha 2 - Lưu thông tin đã chỉnh sửa xuống CSDL)
 *   - 'delete' : Flow Xóa phòng (có bắt Exception nếu phòng từng phát sinh hợp đồng)
 *   - 'list'   : Flow Tìm kiếm & Lọc phòng theo từ khóa, trạng thái, số tầng
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../models/Room.php';

// Chốt bảo mật: Chỉ tài khoản Chủ trọ (role === 'admin') mới được phép gọi API quản lý phòng
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    jsonResponse(false, 'Bạn không có quyền thực hiện thao tác này!');
}

$action = $_POST['action'] ?? '';
$roomModel = new Room();

switch ($action) {
    // [FLOW 3 - THÊM MỚI]: Kiểm tra dữ liệu đầu vào (tên phòng & giá thuê > 0) rồi gọi Model INSERT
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

    // [FLOW 1 - SỬA (Pha 1)]: Lấy dữ liệu hiện tại của phòng theo ID trả về cho Modal
    case 'get':
        $id = (int)($_POST['id'] ?? 0);
        $room = $roomModel->getById($id);
        if ($room) {
            jsonResponse(true, 'Thành công', $room);
        } else {
            jsonResponse(false, 'Không tìm thấy phòng!');
        }
        break;

    // [FLOW 1 - SỬA (Pha 2)]: Validate dữ liệu mới và cập nhật bản ghi theo ID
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

    // [FLOW 2 - XÓA]: Bọc try/catch để bắt thông báo lỗi nghiệp vụ nếu phòng đã từng có hợp đồng thuê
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

    // [FLOW 4 - TÌM KIẾM & LỌC]: Gom các điều kiện lọc từ $_POST chuyển xuống Room::getAll()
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
