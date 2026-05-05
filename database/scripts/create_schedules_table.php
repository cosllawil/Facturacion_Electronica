<?php
require_once __DIR__ . '/../../app/Core/Env.php';
require_once __DIR__ . '/../../app/Core/Database.php';

$db = \app\Core\Database::getInstance()->getConnection();

$sql = "CREATE TABLE IF NOT EXISTS shipping_schedules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    branch_id INT NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (branch_id) REFERENCES branches(id) ON DELETE CASCADE
)";

try {
    $db->exec($sql);
    echo "Table 'shipping_schedules' created successfully.";
} catch (PDOException $e) {
    echo "Error creating table: " . $e->getMessage();
}
