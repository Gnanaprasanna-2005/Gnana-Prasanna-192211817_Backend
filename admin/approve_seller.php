<?php
include("../config/db.php");

$seller_id = $_POST['seller_id'] ?? '';

if ($seller_id == '') {
    echo "Missing seller id";
    exit;
}

$sql = "UPDATE users SET is_approved=1 WHERE id='$seller_id' AND role='seller'";

if ($conn->query($sql)) {
    echo "Seller approved successfully";
} else {
    echo "DB error";
}
?>
