<?php
// controllers/ContractController.php
require_once __DIR__ . '/../models/Contract.php';
require_once __DIR__ . '/../models/Room.php';
require_once __DIR__ . '/../models/Tenant.php';
require_once __DIR__ . '/../includes/functions.php';

class ContractController {
    public function index(): void {
        $contractModel = new Contract();
        $roomModel = new Room();
        $tenantModel = new Tenant();

        $status = $_GET['status'] ?? '';
        $search = $_GET['search'] ?? '';

        $contracts = $contractModel->getAll(['status' => $status, 'search' => $search]);
        $availableRooms = $roomModel->getAvailableRooms();
        $availableTenants = $tenantModel->getAvailableTenants();

        $pageTitle = 'Quản Lý Hợp Đồng Thuê';
        $extraJs = ['assets/js/contracts.php'];

        require_once __DIR__ . '/../views/admin/contracts.php';
    }

    public function tenantContract(): void {
        $userId = currentUserId();
        $tenantModel = new Tenant();
        $contractModel = new Contract();

        $tenant = $tenantModel->getByUserId($userId);
        $contract = null;
        if ($tenant) {
            $contract = $contractModel->getActiveByTenantId($tenant['id']);
        }

        $pageTitle = 'Hợp Đồng Của Tôi';
        require_once __DIR__ . '/../views/tenant/contract.php';
    }
}
