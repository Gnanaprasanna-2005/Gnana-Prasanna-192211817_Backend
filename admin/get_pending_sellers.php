<?php
include("../config/db.php");

$result = $conn->query("
    SELECT id, name, email 
    FROM users 
    WHERE role='seller' AND is_approved=0
");

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>
