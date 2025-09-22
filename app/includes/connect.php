<?php
// Autoload Composer packages (like vlucas/phpdotenv)
require_once __DIR__ . '/../../vendor/autoload.php';

use Dotenv\Dotenv;

// Load .env variables
$dotenv = Dotenv::createImmutable(__DIR__ . '/../../');
$dotenv->load();

// Read DB settings from .env
$serverName = $_ENV['DB_HOST'] ?? 'localhost\SQLEXPRESS';
$connectionOptions = [
    "Database"     => $_ENV['DB_DATABASE'] ?? 'erms_db',
    "Uid"          => $_ENV['DB_USERNAME'] ?? 'sa',
    "PWD"          => $_ENV['DB_PASSWORD'] ?? '',
    "CharacterSet" => "UTF-8"
];

// Connect to SQL Server
$conn = sqlsrv_connect($serverName, $connectionOptions);

// Handle errors gracefully
if (!$conn) {
    error_log("Database connection failed: " . print_r(sqlsrv_errors(), true));
    die("❌ Database connection error. Please contact admin.");
}
?>
