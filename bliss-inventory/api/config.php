<?php
// Database configuration
$host = 'localhost';
$db_user = 'root';
$db_password = '';
$db_name = 'bliss_inventory';
$db_port = 3306;

// Create connection
$conn = new mysqli($host, $db_user, $db_password, $db_name, $db_port);

// Check connection
if ($conn->connect_error) {
    die(json_encode(['error' => 'Database connection failed: ' . $conn->connect_error]));
}

// Set charset
$conn->set_charset("utf8mb4");
?>
