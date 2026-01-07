<?php
include("../config/db.php");

$result = $conn->query("
    SELECT o.id,
           u1.name AS buyer_name,
           u2.name AS seller_name,
           b.name AS bouquet_name,
           o.quantity,
           o.total_price,
           o.status
    FROM orders o
    JOIN users u1 ON o.buyer_id = u1.id
    JOIN bouquets b ON o.bouquet_id = b.id
    JOIN users u2 ON b.seller_id = u2.id
");

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>
