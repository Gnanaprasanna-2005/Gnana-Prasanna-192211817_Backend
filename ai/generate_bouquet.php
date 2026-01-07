<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

/*
 AI Bouquet Customization (Rule-Based)
 Inputs:
 - occasion
 - color
 - budget
 - emotion
*/

$occasion = $_GET['occasion'] ?? '';
$color    = $_GET['color'] ?? '';
$budget   = $_GET['budget'] ?? '';
$emotion  = $_GET['emotion'] ?? '';

if ($occasion == '' || $budget == '') {
    echo "Missing input";
    exit;
}

/* AI RULE ENGINE */
$flowers = [];
$message = "";

if ($occasion == "birthday") {
    $flowers = ["Roses", "Gerbera", "Lilies"];
    $message = "Bright and cheerful bouquet";
}
elseif ($occasion == "wedding") {
    $flowers = ["White Roses", "Orchids", "Tulips"];
    $message = "Elegant wedding bouquet";
}
elseif ($occasion == "love") {
    $flowers = ["Red Roses"];
    $message = "Romantic love bouquet";
}
elseif ($occasion == "sympathy") {
    $flowers = ["White Lilies", "Carnations"];
    $message = "Soft and calm bouquet";
}
else {
    $flowers = ["Mixed Flowers"];
    $message = "Custom bouquet";
}

/* Budget logic */
if ($budget < 300) {
    $size = "Small";
}
elseif ($budget <= 700) {
    $size = "Medium";
}
else {
    $size = "Large";
}

/* AI Response */
$response = [
    "occasion" => $occasion,
    "emotion"  => $emotion,
    "preferred_color" => $color,
    "bouquet_size" => $size,
    "suggested_flowers" => $flowers,
    "ai_message" => $message
];

echo json_encode($response);
?>
