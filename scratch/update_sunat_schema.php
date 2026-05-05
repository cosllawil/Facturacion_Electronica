<?php
require_once __DIR__ . '/../app/Core/Env.php';
\app\Core\Env::load(__DIR__ . '/../.env');

$host = getenv('DB_HOST');
$db   = getenv('DB_NAME');
$user = getenv('DB_USER');
$pass = getenv('DB_PASS');
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
     
     echo "Updating sales table...\n";
     $sqlSales = "ALTER TABLE sales 
        ADD COLUMN external_id VARCHAR(50) NULL AFTER status,
        ADD COLUMN hash_cpe VARCHAR(100) NULL AFTER external_id,
        ADD COLUMN xml_path TEXT NULL AFTER hash_cpe,
        ADD COLUMN cdr_path TEXT NULL AFTER xml_path,
        ADD COLUMN sunat_response_code VARCHAR(10) NULL AFTER cdr_path,
        ADD COLUMN sunat_response_description TEXT NULL AFTER sunat_response_code";
     $pdo->exec($sqlSales);
     
     echo "Updating company_config table...\n";
     $sqlCompany = "ALTER TABLE company_config 
        ADD COLUMN sol_user VARCHAR(50) NULL,
        ADD COLUMN sol_pass VARCHAR(50) NULL,
        ADD COLUMN cert_path TEXT NULL,
        ADD COLUMN cert_password VARCHAR(100) NULL,
        ADD COLUMN sunat_mode ENUM('beta', 'production') DEFAULT 'beta'";
     $pdo->exec($sqlCompany);

     echo "Schema updated successfully!\n";

} catch (\PDOException $e) {
     echo "Error updating schema: " . $e->getMessage() . "\n";
}
