<?php
/*
 * Database connection for Voteko.
 * Update these values if your MySQL username, password, or database name changes.
 */

$host = 'localhost';
$database = 'voteko';
$username = 'root';
$password = 'AXZbMU@2128-AEX$$';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$database;charset=utf8mb4",
        $username,
        $password
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $error) {
    die('Database connection failed: ' . $error->getMessage());
}
