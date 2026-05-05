<?php
require_once __DIR__ . '/app/Core/Database.php';

use app\Core\Database;

try {
    $db = Database::getInstance();
    $conn = $db->getConnection();
    
    // Check if branch_id exists
    $stmt = $conn->query("SHOW COLUMNS FROM shipping_zones LIKE 'branch_id'");
    if (!$stmt->fetch()) {
        $conn->exec("ALTER TABLE shipping_zones ADD COLUMN branch_id INT AFTER id");
        $conn->exec("ALTER TABLE shipping_zones ADD CONSTRAINT fk_shipping_zones_branch FOREIGN KEY (branch_id) REFERENCES branches(id) ON DELETE CASCADE");
        echo "Column 'branch_id' added to 'shipping_zones' table.\n";
    }

    // Check if description exists
    $stmt = $conn->query("SHOW COLUMNS FROM shipping_zones LIKE 'description'");
    if (!$stmt->fetch()) {
        $conn->exec("ALTER TABLE shipping_zones ADD COLUMN description TEXT AFTER name");
        echo "Column 'description' added to 'shipping_zones' table.\n";
    }

    echo "Database update completed successfully.\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
