<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "bookshop_management_system";   // 👈 yahan change kiya

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
