<?php
$host = "localhost";      // or 127.0.0.1
$user = "root";           // default user in XAMPP
$pass = "";               // usually empty in XAMPP
$db   = "gbv_reports";    // your database name

$conn = new mysqli($host, $user, $pass, $db);
include 'db_connect.php';
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
