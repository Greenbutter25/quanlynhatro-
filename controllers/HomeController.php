<?php
// controllers/HomeController.php
require_once __DIR__ . '/../models/Room.php';
require_once __DIR__ . '/../models/Service.php';
require_once __DIR__ . '/../includes/functions.php';

class HomeController {
    public function index(): void {
        $roomModel = new Room();
        $serviceModel = new Service();

        // Lấy danh sách các phòng còn trống
        $availableRooms = $roomModel->getAll(['status' => 'available']);

        // Thống kê phòng
        $roomCounts = $roomModel->getCountsByStatus();

        // Danh sách dịch vụ tiện ích
        $services = $serviceModel->getAll();

        $pageTitle = 'Hệ Thống Nhà Trọ Tiện Nghi & An Ninh';
        require_once __DIR__ . '/../views/home/index.php';
    }
}
