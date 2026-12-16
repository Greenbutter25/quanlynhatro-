<?php
/**
 * ajax/contract_handler.php - TRẠM ĐIỀU PHỐI AJAX HỢP ĐỒNG THUÊ PHÒNG
 * - 'create'      : Lập hợp đồng mới (bắt buộc xác nhận đã ký + hỗ trợ cấp tài khoản khách thuê trong cùng Transaction).
 * - 'terminate'   : Thanh lý hợp đồng & tự động trả trạng thái phòng về 'available' (Trống).
 * - 'get_options' : Nạp danh sách khách chưa có phòng & phòng đang trống mới nhất cho Modal tạo hợp đồng.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../models/Contract.php';
require_once __DIR__ . '/../models/Room.php';
require_once __DIR__ . '/../models/Tenant.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    jsonResponse(false, 'Bạn không có quyền thực hiện thao tác này!');
}

$action = $_POST['action'] ?? '';
$contractModel = new Contract();

switch ($action) {
    case 'create':
        $tenantId = (int)($_POST['tenant_id'] ?? 0);
        $roomId = (int)($_POST['room_id'] ?? 0);
        $startDate = $_POST['start_date'] ?? '';
        $rentPrice = (float)($_POST['rent_price'] ?? 0);

        if (!$tenantId || !$roomId || empty($startDate) || $rentPrice <= 0) {
            jsonResponse(false, 'Vui lòng chọn khách thuê, phòng và nhập ngày bắt đầu, giá thuê!');
        }
        if (($_POST['signed_confirmed'] ?? '') !== '1') {
            jsonResponse(false, 'Chỉ tạo hợp đồng sau khi hai bên đã đồng ý và ký hợp đồng!');
        }
        $accountUsername = trim($_POST['account_username'] ?? '');
        $accountPassword = (string)($_POST['account_password'] ?? '');
        if (($accountUsername === '') !== ($accountPassword === '')) {
            jsonResponse(false, 'Nếu cấp tài khoản, vui lòng nhập đủ tên đăng nhập và mật khẩu!');
        }
        if ($accountUsername !== '' && strlen($accountPassword) < 6) {
            jsonResponse(false, 'Mật khẩu tài khoản cần ít nhất 6 ký tự!');
        }

        $data = [
            'tenant_id'  => $tenantId,
            'room_id'    => $roomId,
            'start_date' => $startDate,
            'end_date'   => $_POST['end_date'] ?? null,
            'deposit'    => (float)($_POST['deposit'] ?? 0),
            'rent_price' => $rentPrice,
            'note'       => trim($_POST['note'] ?? ''),
            'signed_confirmed' => true,
            'account_username' => $accountUsername,
            'account_password' => $accountPassword
        ];

        try {
            $id = $contractModel->create($data);
            jsonResponse(true, 'Tạo hợp đồng thành công! Phòng đã được chuyển sang trạng thái "Đang thuê".', ['id' => $id]);
        } catch (Throwable $e) {
            jsonResponse(false, 'Lỗi tạo hợp đồng: ' . $e->getMessage());
        }
        break;

    case 'terminate':
        $id = (int)($_POST['id'] ?? 0);
        try {
            $ok = $contractModel->terminate($id);
            jsonResponse($ok, 'Kết thúc hợp đồng & trả phòng thành công! Phòng đã được chuyển về trạng thái "Trống".');
        } catch (Exception $e) {
            jsonResponse(false, 'Lỗi: ' . $e->getMessage());
        }
        break;

    case 'get_options':
        $roomModel = new Room();
        $tenantModel = new Tenant();
        jsonResponse(true, 'Thành công', [
            'rooms'   => $roomModel->getAvailableRooms(),
            'tenants' => $tenantModel->getAvailableTenants()
        ]);
        break;

    default:
        jsonResponse(false, 'Hành động không hợp lệ!');
}
