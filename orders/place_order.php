<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../config/db.php");

$buyer_id   = $_POST['buyer_id'] ?? '';
$bouquet_id = $_POST['bouquet_id'] ?? '';
$quantity   = $_POST['quantity'] ?? 1;


if ($buyer_id == '' || $bouquet_id == '') {
    echo "Missing order data";
    exit;
}

/* Get bouquet price */
$result = $conn->query("SELECT price FROM bouquets WHERE id='$bouquet_id'");
$row = $result->fetch_assoc();

if (!$row) {
    echo "Bouquet not found";
    exit;
}

$total_price = $row['price'] * $quantity;

/* Insert order */
$sql = "INSERT INTO orders (buyer_id, bouquet_id, quantity, total_price)
        VALUES ('$buyer_id', '$bouquet_id', '$quantity', '$total_price')";

if ($conn->query($sql)) {
    echo "Order placed successfully";
} else {
    echo "DB error: " . $conn->error;
}
?>
