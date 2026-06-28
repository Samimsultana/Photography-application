<?php
$servername = "localhost";
$username = "root";
$password = "";   // default XAMPP password is empty
$dbname = "lenscraft_db";

$conn = new mysqli($servername, $username, $password, $dbname, 3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

