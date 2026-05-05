<?php
require_once __DIR__ . '/../app/Core/Database.php';

use app\Core\Database;

$db = Database::getInstance()->getConnection();

try {
    $sql = "ALTER TABLE users 
            ADD COLUMN reset_token VARCHAR(100) NULL AFTER password,
            ADD COLUMN reset_expires DATETIME NULL AFTER reset_token";
    
    $db->exec($sql);
    echo "Successfully updated users table with reset token columns.\n";
} catch (PDOException $e) {
    if ($e->getCode() == '42S21') {
        echo "Columns already exist.\n";
    } else {
        echo "Error: " . $e->getMessage() . "\n";
    }
}
