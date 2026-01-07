<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../config/db.php");

$name = $_POST['name'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$role = $_POST['role'];

$sql = "INSERT INTO users (name,email,password,role)
        VALUES ('$name','$email','$password','$role')";

if ($conn->query($sql)) {
    echo "Registered successfully";
} else {
    echo "Error: " . $conn->error;
}
?>
