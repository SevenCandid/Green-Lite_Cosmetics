<?php
/**
 * Database Configuration — Hostinger Production
 *
 * Fill in the values below from your Hostinger hPanel:
 *   hPanel → Hosting → Manage → MySQL Databases
 *
 * $host  → Always 'localhost' on Hostinger shared hosting
 * $db    → The database name you created (e.g. u123456789_glc)
 * $user  → The database username you created
 * $pass  → The password you set for that database user
 */
$host    = 'localhost';
$db      = 'YOUR_DATABASE_NAME';   // e.g. u123456789_glc
$user    = 'YOUR_DATABASE_USER';   // e.g. u123456789_glcuser
$pass    = 'YOUR_DATABASE_PASS';   // strong password set in hPanel
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // On production: log error rather than exposing it
    error_log('DB Connection Failed: ' . $e->getMessage());
    http_response_code(500);
    die('Service temporarily unavailable. Please try again later.');
}

// Global Shop ID (Default to 1 for this implementation)
define('SHOP_ID', 1);
?>