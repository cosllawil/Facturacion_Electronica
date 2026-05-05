<?php
require_once __DIR__ . '/config/database.php';
$config = require __DIR__ . '/config/database.php';
$dsn = "mysql:host={$config['host']};dbname={$config['db_name']};charset=utf8";
$pdo = new PDO($dsn, $config['user'], $config['pass']);

$stmt = $pdo->prepare("SELECT id, status, sunat_response_code, xml_path, cdr_path FROM sales WHERE voucher_number = 'B001-000020'");
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);
print_r($row);
