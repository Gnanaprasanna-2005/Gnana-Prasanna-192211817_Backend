<?php
include("../config/db.php");

$result = $conn->query("
    SELECT b.id, b.name, b.price, b.description, u.name AS seller_name
    FROM bouquets b
    JOIN users u ON b.seller_id = u.id
");

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>
