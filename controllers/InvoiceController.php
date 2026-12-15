<?php
// controllers/InvoiceController.php
require_once __DIR__ . '/../models/Invoice.php';
require_once __DIR__ . '/../models/Contract.php';
require_once __DIR__ . '/../models/Service.php';
require_once __DIR__ . '/../models/Tenant.php';
require_once __DIR__ . '/../includes/functions.php';

class InvoiceController {
    public function index(): void {
        $invoiceModel = new Invoice();
        $contractModel = new Contract();
        $serviceModel = new Service();

        $month = $_GET['month'] ?? '';
        $paymentStatus = $_GET['status'] ?? '';
        $search = $_GET['search'] ?? '';

        $invoices = $invoiceModel->getAll([
            'month'          => $month,
            'payment_status' => $paymentStatus,
            'search'         => $search
        ]);

        $activeContracts = $contractModel->getActiveContracts();
        $tariffs = $serviceModel->getTariffs();

        $pageTitle = 'Quản Lý Hóa Đơn Hàng Tháng';
        $extraJs = ['assets/js/invoices.php'];

        require_once __DIR__ . '/../views/admin/invoices.php';
    }

    public function tenantInvoices(): void {
        $userId = currentUserId();
        $tenantModel = new Tenant();
        $invoiceModel = new Invoice();

        $tenant = $tenantModel->getByUserId($userId);
        $invoices = [];
        if ($tenant) {
            $invoices = $invoiceModel->getByTenantId($tenant['id']);
        }

        $pageTitle = 'Hóa Đơn Của Tôi';
        require_once __DIR__ . '/../views/tenant/invoices.php';
    }
}
