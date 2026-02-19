<?php
$host = "localhost";
$user = "root";
$pass = "root";
$dbname = "uniquefashionestore";

// Connect
$conn = mysqli_connect($host, $user, $pass);
if (!$conn) die("Connection failed: " . mysqli_connect_error());

// Create DB if not exists
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS $dbname");
mysqli_select_db($conn, $dbname);

// Create table with BLOB for image
$product_images = "CREATE TABLE products_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(255) NOT NULL,
    product_desc TEXT NOT NULL,
    product_price DECIMAL(10,2) NOT NULL,
    product_image VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $product_images);
?>