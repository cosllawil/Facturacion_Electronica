<?php
require_once __DIR__ . '/app/Core/Database.php';
try {
    $db = \app\Core\Database::getInstance()->getConnection();
    $db->exec("ALTER TABLE users MODIFY COLUMN role ENUM('Super Admin', 'Gerente', 'Vendedor', 'Administrador', 'Almacenero') DEFAULT 'Vendedor'");
    echo "Role enum updated successfully.\n";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
