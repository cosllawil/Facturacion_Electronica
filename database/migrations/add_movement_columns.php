<?php
/**
 * Migration: Add notes, unit_cost, reason_description columns to inventory_movements
 */

require_once __DIR__ . '/../../app/Core/Env.php';
require_once __DIR__ . '/../../app/Core/Database.php';

\app\Core\Env::load(__DIR__ . '/../../.env');

$db = \app\Core\Database::getInstance()->getConnection();

$columns = [
    'reason_description' => "ALTER TABLE inventory_movements ADD COLUMN reason_description VARCHAR(255) NULL AFTER reason",
    'notes'              => "ALTER TABLE inventory_movements ADD COLUMN notes TEXT NULL AFTER reason_description",
    'unit_cost'          => "ALTER TABLE inventory_movements ADD COLUMN unit_cost DECIMAL(10,2) NULL AFTER notes"
];

foreach ($columns as $col => $sql) {
    // Check if column already exists
    $check = $db->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'inventory_movements' AND COLUMN_NAME = ?");
    $check->execute([$col]);
    if ($check->fetchColumn() == 0) {
        $db->exec($sql);
        echo "Added column: $col\n";
    } else {
        echo "Column already exists: $col\n";
    }
}

echo "Migration complete!\n";
