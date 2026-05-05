<?php
namespace app\Controllers;

use app\Core\Controller;
use app\Models\Dashboard;

class DashboardController extends Controller {
    public function index() {
        $this->requireAuth();
        
        $branchId = ($_SESSION['user_role'] ?? '') === 'Super Admin' ? null : ($_SESSION['user_branch'] ?? null);
        
        $dashboardModel = new Dashboard();
        $kpis = $dashboardModel->getKPIs($branchId);
        $sales7Days = $dashboardModel->getSales7Days($branchId);
        $statusStats = $dashboardModel->getOrderStatusStats($branchId);
        
        // Paginación Pedidos
        $orderPage = isset($_GET['order_page']) ? (int)$_GET['order_page'] : 1;
        $orderLimit = 5;
        $totalOrders = $dashboardModel->countRecentOrders($branchId);
        $recentOrders = $dashboardModel->getRecentOrders($orderLimit, $branchId, ($orderPage - 1) * $orderLimit);
        
        // Paginación Stock Bajo
        $stockPage = isset($_GET['stock_page']) ? (int)$_GET['stock_page'] : 1;
        $stockLimit = 5;
        $totalLowStock = $dashboardModel->countLowStockProducts($branchId);
        $lowStockProducts = $dashboardModel->getLowStockProducts($stockLimit, $branchId, ($stockPage - 1) * $stockLimit);
        
        $sales6Months = $dashboardModel->getMonthlySalesData(6, $branchId);

        $this->render('dashboard/index', [
            'title' => "Dashboard",
            'kpis' => $kpis,
            'sales7Days' => $sales7Days,
            'statusStats' => $statusStats,
            'recentOrders' => $recentOrders,
            'lowStockProducts' => $lowStockProducts,
            'sales6Months' => $sales6Months,
            'orderPagination' => [
                'current' => $orderPage,
                'total' => ceil($totalOrders / $orderLimit),
                'total_records' => $totalOrders,
                'limit' => $orderLimit
            ],
            'stockPagination' => [
                'current' => $stockPage,
                'total' => ceil($totalLowStock / $stockLimit),
                'total_records' => $totalLowStock,
                'limit' => $stockLimit
            ]
        ]);
    }
}
