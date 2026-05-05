<?php
require_once __DIR__ . '/app/Core/Database.php';
require_once __DIR__ . '/app/Core/Env.php';

use app\Core\Database;

$db = Database::getInstance()->getConnection();

echo "--- SALE COLUMNS ---\n";
$stmt = $db->query("DESCRIBE sales");
foreach($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
    echo $row['Field'] . " (" . $row['Type'] . ")\n";
}

echo "\n--- PAYMENT METHODS ---\n";
$stmt = $db->query("SELECT * FROM payment_methods");
foreach($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
    echo $row['id'] . ": " . $row['name'] . "\n";
}
