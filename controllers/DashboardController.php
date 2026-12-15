<?php
// controllers/DashboardController.php
require_once __DIR__ . '/../models/Room.php';
require_once __DIR__ . '/../models/Tenant.php';
require_once __DIR__ . '/../models/Contract.php';
require_once __DIR__ . '/../models/Invoice.php';

class DashboardController {
    public function index(): void {
        $roomModel = new Room();
        $tenantModel = new Tenant();
        $contractModel = new Contract();
        $invoiceModel = new Invoice();

        $roomCounts = $roomModel->getCountsByStatus();
        $totalTenants = $tenantModel->countTotal();
        $activeContracts = $contractModel->countActive();
        $finance = $invoiceModel->getFinancialSummary(date('Y-m'));

        $recentRooms = $roomModel->getAll();
        $recentRooms = array_slice($recentRooms, 0, 5);

        $recentInvoices = $invoiceModel->getAll(['month' => date('Y-m')]);
        $recentInvoices = array_slice($recentInvoices, 0, 5);

        $pageTitle = 'Tổng Quan Quản Lý';
        require_once __DIR__ . '/../views/admin/dashboard.php';
    }

    public function tenantRoom(): void {
        $userId = currentUserId();
        $tenantModel = new Tenant();
        $contractModel = new Contract();
        $invoiceModel = new Invoice();

        $tenant = $tenantModel->getByUserId($userId);
        $contract = null;
        $invoices = [];

        if ($tenant) {
            $contract = $contractModel->getActiveByTenantId($tenant['id']);
            if ($contract) {
                $invoices = $invoiceModel->getByTenantId($tenant['id']);
            }
        }

        $pageTitle = 'Phòng Của Tôi';
        require_once __DIR__ . '/../views/tenant/dashboard.php';
    }
}
