<?php
include("../config/db.php");

$seller_id = $_POST['seller_id'] ?? '';

if (!$seller_id) {
    echo "Seller ID required";
    exit;
}

/* Block seller */
$conn->query("UPDATE users SET is_blocked=1 WHERE id='$seller_id' AND role='seller'");
echo "Seller blocked successfully";
?>
