<?php
// db.php - database connection (included in every page that uses the database)
$conn = new mysqli("localhost", "root", "", "pharmacy_system");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>