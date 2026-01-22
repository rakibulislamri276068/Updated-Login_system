<?php
$servername = "localhost:4306";
$username   = "root";        // DB username
$password   = "";  // DB password
$database   = "login_data";   // ✅ NEW database name

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
