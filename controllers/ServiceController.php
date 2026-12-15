<?php
// controllers/ServiceController.php
require_once __DIR__ . '/../models/Service.php';
require_once __DIR__ . '/../models/ContractService.php';
require_once __DIR__ . '/../models/Tenant.php';
require_once __DIR__ . '/../models/Contract.php';
require_once __DIR__ . '/../includes/functions.php';

class ServiceController {
    public function index(): void {
        $serviceModel = new Service();
        $services = $serviceModel->getAll();
        $pageTitle = 'Cài Đặt Dịch Vụ & Đơn Giá';
        $extraJs = ['assets/js/services.php'];

        require_once __DIR__ . '/../views/admin/services.php';
    }

    public function tenantServices(): void {
        $userId = currentUserId();
        $tenantModel = new Tenant();
        $contractModel = new Contract();
        $contractServiceModel = new ContractService();

        $tenant = $tenantModel->getByUserId($userId);
        $contract = null;
        $services = [];
        $monthlyTotal = 0;

        if ($tenant) {
            $contract = $contractModel->getActiveByTenantId($tenant['id']);
            if ($contract) {
                $services = $contractServiceModel->getServicesWithStatus($contract['id']);
                $monthlyTotal = $contractServiceModel->getMonthlyTotal($contract['id']);
            }
        }

        $pageTitle = 'Đăng Ký Dịch Vụ Tiện Ích';
        require_once __DIR__ . '/../views/tenant/services.php';
    }
}
