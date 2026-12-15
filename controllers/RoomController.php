<?php
// controllers/RoomController.php
require_once __DIR__ . '/../models/Room.php';
require_once __DIR__ . '/../includes/functions.php';

class RoomController {
    public function index(): void {
        $roomModel = new Room();
        $status = $_GET['status'] ?? '';
        $search = $_GET['search'] ?? '';

        $rooms = $roomModel->getAll(['status' => $status, 'search' => $search]);
        $pageTitle = 'Quản Lý Phòng Trọ';
        $extraJs = ['assets/js/rooms.php'];

        require_once __DIR__ . '/../views/admin/rooms.php';
    }
}
