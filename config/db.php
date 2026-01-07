<?php
$conn = new mysqli("localhost", "root", "", "flower_app");

if ($conn->connect_error) {
    die("Database connection failed");
}
?>
