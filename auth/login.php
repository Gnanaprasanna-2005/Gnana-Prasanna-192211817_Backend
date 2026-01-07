<?php
include("../config/db.php");

$email    = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

/* Fetch user */
$result = $conn->query("SELECT * FROM users WHERE email='$email'");
$user = $result->fetch_assoc();

/* Invalid credentials */
if (!$user || !password_verify($password, $user['password'])) {
    echo "INVALID_LOGIN";
    exit;
}

/* ROLE BASED LOGIN */
if ($user['role'] === 'admin') {
    echo "ADMIN_LOGIN";
}
elseif ($user['role'] === 'buyer') {
    echo "BUYER_LOGIN";
}
elseif ($user['role'] === 'seller') {

    /* Seller blocked check */
    if (isset($user['is_blocked']) && $user['is_blocked'] == 1) {
        echo "SELLER_BLOCKED";
    }
    /* Seller approval check */
    elseif ($user['is_approved'] == 0) {
        echo "SELLER_NOT_APPROVED";
    }
    else {
        echo "SELLER_LOGIN";
    }
}
else {
    echo "INVALID_ROLE";
}
?>
