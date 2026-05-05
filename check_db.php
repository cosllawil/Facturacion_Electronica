<?php
require_once 'app/Core/Env.php';
require_once 'app/Core/Database.php';

use app\Core\Database;

$db = Database::getInstance()->getConnection();
$stmt = $db->query("SELECT * FROM company_config LIMIT 1");
$columns = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode($columns, JSON_PRETTY_PRINT);
