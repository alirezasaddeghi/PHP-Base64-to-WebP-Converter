<?php

$input = file_get_contents('php://input');
if (!$input) {
    http_response_code(400);
    echo json_encode(['error' => 'No data received']);
    exit;
}


if (preg_match('/^data:image\/(\w+);base64,/', $input, $type)) {
    $input = substr($input, strpos($input, ',') + 1);
    $type = strtolower($type[1]); // png, jpg, gif
} else {
    $type = 'png';
}

// decode Base64
$input = base64_decode($input);
if ($input === false) {
    http_response_code(400);
    echo json_encode(['error' => 'Base64 decode failed']);
    exit;
}


$image = @imagecreatefromstring($input);
if (!$image) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid image data']);
    exit;
}

$uploadDir = __DIR__ . '/uploads/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);


$filename = 'img_' . time() . '_' . rand(1000,9999) . '.webp';
$filePath = $uploadDir . $filename;

imagewebp($image, $filePath, 80);
imagedestroy($image);

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
$basePath = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
$imageUrl = "$protocol://$host$basePath/uploads/$filename";

echo json_encode([
    'url' => $imageUrl,
    'filename' => $filename
]);
?>
