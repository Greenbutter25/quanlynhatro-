<?php
// controllers/TenantController.php
require_once __DIR__ . '/../models/Tenant.php';
require_once __DIR__ . '/../includes/functions.php';

class TenantController {
    public function index(): void {
        $tenantModel = new Tenant();
        $search = $_GET['search'] ?? '';

        $tenants = $tenantModel->getAll($search);
        $pageTitle = 'Quản Lý Khách Thuê';
        $extraJs = ['assets/js/tenants.php'];

        require_once __DIR__ . '/../views/admin/tenants.php';
    }
}
