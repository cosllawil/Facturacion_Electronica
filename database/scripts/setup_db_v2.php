<?php
// Expanded database setup for IntiFact Clone
$host = 'localhost';
$username = 'root';
$password = 'Y]8sL]QBH!@lujbw';
$dbname = 'db_intifact_clone';

try {
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Creating database...\n";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$dbname` ");

    echo "Creating categories table...\n";
    $pdo->exec("CREATE TABLE IF NOT EXISTS categories (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    echo "Creating brands table...\n";
    $pdo->exec("CREATE TABLE IF NOT EXISTS brands (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    echo "Creating products table...\n";
    $pdo->exec("CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        description TEXT,
        sku VARCHAR(50) UNIQUE,
        barcode VARCHAR(100) UNIQUE,
        category_id INT,
        brand_id INT,
        sale_price DECIMAL(10, 2) NOT NULL,
        purchase_price DECIMAL(10, 2),
        igv_type VARCHAR(50) DEFAULT 'Afecto',
        is_visible TINYINT(1) DEFAULT 1,
        is_featured TINYINT(1) DEFAULT 0,
        stock_min INT DEFAULT 10,
        current_stock INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (category_id) REFERENCES categories(id),
        FOREIGN KEY (brand_id) REFERENCES brands(id)
    )");

    echo "Creating customers table...\n";
    $pdo->exec("CREATE TABLE IF NOT EXISTS customers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        type ENUM('DNI', 'RUC') NOT NULL,
        document_id VARCHAR(20) UNIQUE NOT NULL,
        name VARCHAR(255) NOT NULL,
        last_name VARCHAR(255),
        email VARCHAR(150),
        phone VARCHAR(20),
        address TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    echo "Creating sales table...\n";
    $pdo->exec("CREATE TABLE IF NOT EXISTS sales (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        customer_id INT,
        series VARCHAR(10),
        number INT,
        total DECIMAL(10, 2),
        status VARCHAR(50),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (customer_id) REFERENCES customers(id)
    )");

    echo "Setup COMPLETED successfully.\n";

} catch (PDOException $e) {
    die("DB Setup Error: " . $e->getMessage());
}
