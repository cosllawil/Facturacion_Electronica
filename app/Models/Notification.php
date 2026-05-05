<?php

namespace app\Models;

use app\Core\Model;
use PDO;

class Notification extends Model {
    
    public static function log($type, $title, $message, $userId = null, $data = null) {
        $model = new self();
        return $model->create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => $data
        ]);
    }

    public function create($data) {
        $sql = "INSERT INTO notifications (user_id, type, title, message, data, created_at) 
                VALUES (:user_id, :type, :title, :message, :data, NOW())";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':user_id' => $data['user_id'] ?? null,
            ':type' => $data['type'],
            ':title' => $data['title'],
            ':message' => $data['message'],
            ':data' => isset($data['data']) ? json_encode($data['data']) : null
        ]);
    }

    public function getLatest($userId = null, $limit = 5) {
        $sql = "SELECT * FROM notifications WHERE (user_id = :user_id OR user_id IS NULL) 
                ORDER BY created_at DESC LIMIT :limit";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($notifications as &$n) {
            $n['data'] = json_decode($n['data'], true);
        }
        return $notifications;
    }

    public function getUnreadCount($userId = null) {
        $sql = "SELECT COUNT(*) FROM notifications WHERE (user_id = :user_id OR user_id IS NULL) AND read_at IS NULL";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchColumn();
    }

    public function markAsRead($id, $userId = null) {
        $sql = "UPDATE notifications SET read_at = NOW() WHERE id = :id";
        if ($userId) $sql .= " AND (user_id = :user_id OR user_id IS NULL)";
        
        $stmt = $this->db->prepare($sql);
        $params = [':id' => $id];
        if ($userId) $params[':user_id'] = $userId;
        
        return $stmt->execute($params);
    }

    public function markAllAsRead($userId = null) {
        $sql = "UPDATE notifications SET read_at = NOW() WHERE read_at IS NULL";
        if ($userId) $sql .= " AND (user_id = :user_id OR user_id IS NULL)";
        
        $stmt = $this->db->prepare($sql);
        $params = [];
        if ($userId) $params[':user_id'] = $userId;
        
        return $stmt->execute($params);
    }

    public function getCount($filters = []) {
        $sql = "SELECT COUNT(*) FROM notifications WHERE 1=1";
        $params = [];

        if (isset($filters['user_id'])) {
            $sql .= " AND (user_id = :user_id OR user_id IS NULL)";
            $params[':user_id'] = $filters['user_id'];
        }

        if (isset($filters['status'])) {
            if ($filters['status'] === 'unread') {
                $sql .= " AND read_at IS NULL";
            } elseif ($filters['status'] === 'read') {
                $sql .= " AND read_at IS NOT NULL";
            }
        }

        if (isset($filters['type']) && $filters['type'] !== 'all') {
            $sql .= " AND type = :type";
            $params[':type'] = $filters['type'];
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function getAll($filters = [], $limit = null, $offset = 0) {
        $sql = "SELECT * FROM notifications WHERE 1=1";
        $params = [];

        if (isset($filters['user_id'])) {
            $sql .= " AND (user_id = :user_id OR user_id IS NULL)";
            $params[':user_id'] = $filters['user_id'];
        }

        if (isset($filters['status'])) {
            if ($filters['status'] === 'unread') {
                $sql .= " AND read_at IS NULL";
            } elseif ($filters['status'] === 'read') {
                $sql .= " AND read_at IS NOT NULL";
            }
        }

        if (isset($filters['type']) && $filters['type'] !== 'all') {
            $sql .= " AND type = :type";
            $params[':type'] = $filters['type'];
        }

        $sql .= " ORDER BY created_at DESC";
        
        if ($limit !== null) {
            $sql .= " LIMIT :limit OFFSET :offset";
        }
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        
        if ($limit !== null) {
            $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
        }
        
        $stmt->execute();
        $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($notifications as &$n) {
            $n['data'] = json_decode($n['data'], true);
        }
        return $notifications;
    }

    public function delete($id, $userId = null) {
        $sql = "DELETE FROM notifications WHERE id = :id";
        if ($userId) $sql .= " AND (user_id = :user_id OR user_id IS NULL)";
        
        $stmt = $this->db->prepare($sql);
        $params = [':id' => $id];
        if ($userId) $params[':user_id'] = $userId;
        
        return $stmt->execute($params);
    }
}
