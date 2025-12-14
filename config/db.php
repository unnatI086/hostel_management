<?php
// Step 1: Connect to MySQL Server
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "hostel_management";

$conn = mysqli_connect($servername, $username, $password);

// Check connection
if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

// Step 2: Create Database
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
mysqli_query($conn, $sql);

// Step 3: Select Database
mysqli_select_db($conn, $dbname);

// Step 4: Create Students Table
// Create admin table if not exists
$adminTable = "CREATE TABLE IF NOT EXISTS admin (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
)";
mysqli_query($conn, $adminTable);


// Success Message
//echo "Database and tables created successfully";
?>
