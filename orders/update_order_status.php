<?php
include("../config/db.php");

$order_id = $_GET['order_id'] ?? '';
$status   = $_GET['status'] ?? '';

if ($order_id == '' || $status == '') {
    echo "Missing data";
    exit;
}

$sql = "UPDATE orders SET status='$status' WHERE id='$order_id'";

if ($conn->query($sql)) {
    echo "Order status updated";
} else {
    echo "DB error";
}
?>
