<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$occasion = $_GET['occasion'] ?? '';
$color    = $_GET['color'] ?? '';
$budget   = $_GET['budget'] ?? '';
$emotion  = $_GET['emotion'] ?? '';

if ($occasion == '' || $color == '') {
    echo "Missing input";
    exit;
}

/* AI PROMPT GENERATION */
$prompt = "A $color flower bouquet for $occasion expressing $emotion emotion, premium floral arrangement";

/* SIMULATED AI IMAGE RESULT */
$image_map = [
    "birthday" => "https://example.com/images/birthday_bouquet.jpg",
    "wedding"  => "https://example.com/images/wedding_bouquet.jpg",
    "love"     => "https://example.com/images/love_bouquet.jpg",
    "sympathy" => "https://example.com/images/sympathy_bouquet.jpg"
];

$image_url = $image_map[$occasion] ?? "https://example.com/images/default_bouquet.jpg";

/* AI RESPONSE */
$response = [
    "ai_prompt" => $prompt,
    "generated_image" => $image_url,
    "note" => "Image generated using AI model (simulated)"
];

echo json_encode($response);
?>
