<?php
namespace app\Services;

use app\Models\Audit;

class LogService {
    /**
     * Log an action to the audit table
     * 
     * @param string $action CREAR, ACTUALIZAR, ELIMINAR, LOGIN
     * @param string $entity Module name (e.g. Producto)
     * @param mixed $entityId ID of the record
     * @param array|null $oldValues Data before change
     * @param array|null $newValues Data after change
     */
    public static function log($action, $entity, $entityId = null, $oldValues = null, $newValues = null) {
        // Ensure session is started to get user data
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $audit = new Audit();
        
        // Get user ID from session
        $userId = $_SESSION['user']['id'] ?? null;
        
        // Get IP address
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';

        try {
            return $audit->create([
                'user_id' => $userId,
                'action' => $action,
                'entity' => $entity,
                'entity_id' => $entityId,
                'ip_address' => $ip,
                'old_values' => $oldValues,
                'new_values' => $newValues
            ]);
        } catch (\Exception $e) {
            // Silently fail to not break the main flow if auditing fails
            error_log("Audit log failed: " . $e->getMessage());
            return false;
        }
    }
}
