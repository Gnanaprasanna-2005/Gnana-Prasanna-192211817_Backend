<?php
include("../config/db.php");

$order_id = $_POST['order_id'] ?? '';

if (!$order_id) {
    echo "Order ID required";
    exit;
}

/* Check order status */
$result = $conn->query("SELECT status FROM orders WHERE id='$order_id'");
$order = $result->fetch_assoc();

if (!$order) {
    echo "Order not found";
    exit;
}

if ($order['status'] !== 'Placed') {
    echo "Order cannot be cancelled";
    exit;
}

/* Cancel order */
$conn->query("UPDATE orders SET status='Cancelled' WHERE id='$order_id'");
echo "Order cancelled successfully";
?>
