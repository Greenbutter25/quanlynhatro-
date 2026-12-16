<?php
/**
 * ajax/invoice_handler.php - TRẠM ĐIỀU PHỐI AJAX HÓA ĐƠN HÀNG THÁNG
 * - 'create'            : Lập hóa đơn mới (tự động chụp JSON snapshot các dịch vụ khách đang dùng tại thời điểm lập).
 * - 'update_status'     : Đổi trạng thái Đã thanh toán / Chưa thanh toán.
 * - 'get'               : Xem chi tiết hóa đơn kèm danh sách dịch vụ đã chốt.
 * - 'delete'            : Xóa hóa đơn.
 * - 'get_last_readings' : Tự lấy chỉ số điện/nước mới của tháng gần nhất làm chỉ số cũ cho tháng này.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../models/Invoice.php';
require_once __DIR__ . '/../models/ContractService.php';

if (!isset($_SESSION['user_id'])) {
    jsonResponse(false, 'Vui lòng đăng nhập!');
}

$action = $_POST['action'] ?? '';
$invoiceModel = new Invoice();
$contractServiceModel = new ContractService();

if ($_SESSION['role'] !== 'admin') {
    jsonResponse(false, 'Bạn không có quyền thực hiện thao tác này!');
}

switch ($action) {
    case 'create':
        $contractId = (int)($_POST['contract_id'] ?? 0);
        $billingMonth = trim($_POST['billing_month'] ?? '');
        $roomPrice = (float)($_POST['room_price'] ?? 0);

        if (!$contractId || empty($billingMonth)) {
            jsonResponse(false, 'Vui lòng chọn hợp đồng và tháng lập hóa đơn!');
        }

        $data = [
            'contract_id'    => $contractId,
            'billing_month'  => $billingMonth,
            'room_price'     => $roomPrice,
            'old_electric'   => (int)($_POST['old_electric'] ?? 0),
            'new_electric'   => (int)($_POST['new_electric'] ?? 0),
            'electric_price' => (float)($_POST['electric_price'] ?? 3500),
            'old_water'      => (int)($_POST['old_water'] ?? 0),
            'new_water'      => (int)($_POST['new_water'] ?? 0),
            'water_price'    => (float)($_POST['water_price'] ?? 15000),
            'service_total'  => (float)($_POST['service_total'] ?? 0),
            'payment_status' => $_POST['payment_status'] ?? 'unpaid',
            'note'           => trim($_POST['note'] ?? '')
        ];

        try {
            $id = $invoiceModel->create($data);
            jsonResponse(true, 'Lập hóa đơn thành công!', ['id' => $id]);
        } catch (Exception $e) {
            jsonResponse(false, $e->getMessage());
        }
        break;

    case 'update_status':
        $id = (int)($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? 'paid';

        $ok = $invoiceModel->updatePaymentStatus($id, $status);
        if ($ok) {
            $msg = ($status === 'paid') ? 'Đã đánh dấu Đã thanh toán!' : 'Đã chuyển thành Chưa thanh toán!';
            jsonResponse(true, $msg);
        } else {
            jsonResponse(false, 'Lỗi khi cập nhật trạng thái hóa đơn!');
        }
        break;

    case 'get_last_readings':
        $contractId = (int)($_POST['contract_id'] ?? 0);
        $readings = $invoiceModel->getLastReadings($contractId);
        $services = $contractServiceModel->getActiveServices($contractId);
        $serviceTotal = $contractServiceModel->getMonthlyTotal($contractId);
        $readings['services'] = $services;
        $readings['service_total'] = $serviceTotal;
        jsonResponse(true, 'Thành công', $readings);
        break;

    case 'get':
        $id = (int)($_POST['id'] ?? 0);
        $inv = $invoiceModel->getById($id);
        if ($inv) {
            // Hóa đơn cũ không có snapshot: không gán nhầm đăng ký hiện tại cho tháng cũ.
            $inv['services'] = $inv['service_details'] === null
                ? null
                : json_decode($inv['service_details'], true);
            jsonResponse(true, 'Thành công', $inv);
        } else {
            jsonResponse(false, 'Không tìm thấy hóa đơn!');
        }
        break;

    case 'delete':
        $id = (int)($_POST['id'] ?? 0);
        $ok = $invoiceModel->delete($id);
        jsonResponse($ok, $ok ? 'Xóa hóa đơn thành công!' : 'Lỗi khi xóa hóa đơn!');
        break;

    default:
        jsonResponse(false, 'Hành động không hợp lệ!');
}
