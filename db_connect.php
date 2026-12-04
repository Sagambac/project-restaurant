<?php
// Database configuration for XAMPP / WAMP / Laragon local environment
$host = 'localhost';
$dbname = 'restaurant_db';
$username = 'root';
$password = '';

// Create connection using MySQLi with error handling
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $username, $password, $dbname);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("Database connection failed: " . htmlspecialchars($e->getMessage()) . ". Please ensure MySQL is running in XAMPP and 'database/restaurant_db.sql' has been imported.");
}
?>
