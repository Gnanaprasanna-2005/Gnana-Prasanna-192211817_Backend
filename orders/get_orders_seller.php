<?php
include("../config/db.php");

$seller_id = $_GET['seller_id'] ?? '';

$result = $conn->query("
    SELECT o.id, b.name AS bouquet_name, o.quantity, o.total_price, o.status
    FROM orders o
    JOIN bouquets b ON o.bouquet_id = b.id
    WHERE b.seller_id = '$seller_id'
");

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>
