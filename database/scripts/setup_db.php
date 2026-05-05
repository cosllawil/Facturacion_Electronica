<?php
/**
 * FactuRix Clone - Database Setup Script
 * Use this to initialize the database and create the initial user.
 */

$host = 'localhost';
$username = 'root';
$password = 'Y]8sL]QBH!@lujbw'; // Updated with user credentials

try {
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create Database
    echo "Creating database...\n";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS db_facturix_clone CHARACTER SET utf8 COLLATE utf8_general_ci");
    $pdo->exec("USE db_facturix_clone");

    // Create Users Table
    echo "Creating users table...\n";
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Create initial user
    echo "Creating initial user (wilmercoscol@gmail.com)...\n";
    $email = 'wilmercoscol@gmail.com';
    $name = 'Wilmer Coscol';
    $pass = password_hash('Sis@2026', PASSWORD_BCRYPT);

    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if (!$stmt->fetch()) {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $pass]);
        echo "User created successfully.\n";
    } else {
        echo "User already exists.\n";
    }

    echo "Setup COMPLETED successfully.\n";

} catch (PDOException $e) {
    die("ERROR: " . $e->getMessage());
}
