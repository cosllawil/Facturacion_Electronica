<?php

namespace app\Controllers;

use app\Core\Controller;
use app\Models\Notification;

class NotificationController extends Controller {
    
    public function index() {
        $this->requireAuth();
        $notificationModel = new Notification();
        
        $userId = $_SESSION['user_id'];
        
        // Filter logic
        $filters = [
            'user_id' => $userId,
            'status' => $_GET['status'] ?? 'all',
            'type' => $_GET['type'] ?? 'all'
        ];
        
        // Pagination logic
        $limit = 10;
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $offset = ($page - 1) * $limit;
        
        $totalRecords = $notificationModel->getCount($filters);
        $totalPages = ceil($totalRecords / $limit);
        
        $notifications = $notificationModel->getAll($filters, $limit, $offset);
        
        $pagination = [
            'total_records' => $totalRecords,
            'total_pages' => $totalPages,
            'current_page' => $page,
            'limit' => $limit
        ];
        
        // Metrics for the header cards (Total overall for the user)
        $metrics = [
            'total' => $notificationModel->getCount(['user_id' => $userId]),
            'unread' => $notificationModel->getUnreadCount($userId),
            'low_stock' => $notificationModel->getCount(['user_id' => $userId, 'type' => 'LOW_STOCK', 'status' => 'unread']),
            'pending' => $notificationModel->getCount(['user_id' => $userId, 'type' => 'PENDING_PAYMENT', 'status' => 'unread'])
        ];

        $this->render('notifications/index', [
            'title' => 'Centro de Notificaciones',
            'notifications' => $notifications,
            'metrics' => $metrics,
            'filters' => $filters,
            'pagination' => $pagination
        ]);
    }

    public function apiGetLatest() {
        if (!isset($_SESSION['user'])) {
            return $this->jsonResponse(['success' => false, 'message' => 'Unauthorized'], 401);
        }
        
        $notificationModel = new Notification();
        $userId = $_SESSION['user_id'];
        
        $latest = $notificationModel->getLatest($userId, 5);
        $unreadCount = $notificationModel->getUnreadCount($userId);
        
        return $this->jsonResponse([
            'success' => true,
            'notifications' => $latest,
            'unread_count' => $unreadCount
        ]);
    }

    public function apiMarkAsRead() {
        if (!isset($_SESSION['user'])) {
            return $this->jsonResponse(['success' => false, 'message' => 'Unauthorized'], 401);
        }
        
        $data = $this->getJsonInput();
        $notificationModel = new Notification();
        $userId = $_SESSION['user_id'];
        
        if (isset($data['all']) && $data['all']) {
            $notificationModel->markAllAsRead($userId);
        } elseif (isset($data['id'])) {
            $notificationModel->markAsRead($data['id'], $userId);
        }
        
        return $this->jsonResponse(['success' => true]);
    }

    public function apiDelete() {
        if (!isset($_SESSION['user'])) {
            return $this->jsonResponse(['success' => false, 'message' => 'Unauthorized'], 401);
        }
        
        $data = $this->getJsonInput();
        $notificationModel = new Notification();
        $userId = $_SESSION['user_id'];
        
        if (isset($data['id'])) {
            $notificationModel->delete($data['id'], $userId);
        }
        
        return $this->jsonResponse(['success' => true]);
    }
}
