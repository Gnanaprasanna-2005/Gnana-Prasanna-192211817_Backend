<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../config/db.php");

/* TEMP: using GET for easy testing */
$seller_id   = $_POST['seller_id'] ?? '';
$name        = $_POST['name'] ?? '';
$price       = $_POST['price'] ?? '';
$description = $_POST['description'] ?? '';

if ($seller_id == '' || $name == '') {
    echo "Missing data";
    exit;
}

/* Check seller approval */
$check = $conn->query("SELECT is_approved FROM users WHERE id='$seller_id' AND role='seller'");
$row = $check->fetch_assoc();

if (!$row) {
    echo "Seller not found";
    exit;
}

if ($row['is_approved'] == 0) {
    echo "Seller not approved";
    exit;
}

/* Insert bouquet */
$sql = "INSERT INTO bouquets (seller_id, name, price, description)
        VALUES ('$seller_id', '$name', '$price', '$description')";

if ($conn->query($sql)) {
    echo "Bouquet added successfully";
} else {
    echo "DB error: " . $conn->error;
}
?>
