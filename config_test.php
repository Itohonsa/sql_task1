<?php
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'product_db');

// Connect to MySQL
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD);

if (!$link) {
    die("ERROR: Could not connect. " . mysqli_connect_error());
}

// Create database if it doesn't exist
$sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;

if (!mysqli_query($link, $sql)) {
    die("ERROR: " . mysqli_error($link));
}
if (!mysqli_select_db($link, DB_NAME)) {
    die("ERROR: " . mysqli_error($link));
}

// Create product table if it doesn't exist
$sql = "CREATE TABLE IF NOT EXISTS products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL
)";

if (!mysqli_query($link, $sql)) {
    die("ERROR: " . mysqli_error($link));
}
?>
