<?php
include("../config/db.php");

$buyer_id = $_GET['buyer_id'] ?? '';

$result = $conn->query("
    SELECT o.id, b.name AS bouquet_name, o.quantity, o.total_price, o.status
    FROM orders o
    JOIN bouquets b ON o.bouquet_id = b.id
    WHERE o.buyer_id = '$buyer_id'
");

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>
