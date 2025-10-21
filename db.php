<?php
$servername = "localhost";   // or 127.0.0.1
$username = "root";          // default user in XAMPP
$password = "";              // usually empty for root
$dbname = "gbv_reports";     // must match your database name in phpMyAdmin

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
