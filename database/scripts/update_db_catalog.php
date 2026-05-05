<?php
$host = 'localhost';
$username = 'root';
$password = 'Y]8sL]QBH!@lujbw';
$dbname = 'db_intifact_clone';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Updating categories table...\n";
    $catColumns = [
        'slug' => 'VARCHAR(100) UNIQUE NULL AFTER name',
        'description' => 'TEXT NULL AFTER slug',
        'parent_id' => 'INT NULL AFTER description',
        'status' => 'VARCHAR(20) DEFAULT "Activo" AFTER parent_id'
    ];
    foreach ($catColumns as $col => $def) {
        $check = $pdo->query("SHOW COLUMNS FROM categories LIKE '$col'");
        if ($check->rowCount() == 0) {
            echo "Adding column $col to categories...\n";
            $pdo->exec("ALTER TABLE categories ADD COLUMN $col $def");
        }
    }

    echo "Updating brands table...\n";
    $brandColumns = [
        'slug' => 'VARCHAR(100) UNIQUE NULL AFTER name',
        'description' => 'TEXT NULL AFTER slug',
        'status' => 'VARCHAR(20) DEFAULT "Activo" AFTER description'
    ];
    foreach ($brandColumns as $col => $def) {
        $check = $pdo->query("SHOW COLUMNS FROM brands LIKE '$col'");
        if ($check->rowCount() == 0) {
            echo "Adding column $col to brands...\n";
            $pdo->exec("ALTER TABLE brands ADD COLUMN $col $def");
        }
    }

    echo "Update COMPLETED successfully.\n";

} catch (PDOException $e) {
    die("DB Update Error: " . $e->getMessage());
}
