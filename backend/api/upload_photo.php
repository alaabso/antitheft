<?php
// upload_photo.php
require_once '../config/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method not allowed"]);
    exit;
}

if (!isset($_POST['device_id']) || !isset($_FILES['photo'])) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Missing device_id or photo data"]);
    exit;
}

$device_id = $_POST['device_id'];
$timestamp = isset($_POST['timestamp']) ? date('Y-m-d H:i:s', $_POST['timestamp'] / 1000) : date('Y-m-d H:i:s');

$upload_dir = '../uploads/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

$file_ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
$valid_exts = ['jpg', 'jpeg', 'png'];

if (!in_array($file_ext, $valid_exts)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Invalid file extension"]);
    exit;
}

$file_name = uniqid('thief_') . '.' . $file_ext;
$target_file = $upload_dir . $file_name;

if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_file)) {
    $photo_url = '/uploads/' . $file_name; // Relative URL for the frontend
    
    $stmt = $pdo->prepare("INSERT INTO photos (device_id, photo_url, captured_at) VALUES (?, ?, ?)");
    $stmt->execute([$device_id, $photo_url, $timestamp]);
    
    echo json_encode(["status" => "success", "message" => "Photo uploaded successfully"]);
} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Failed to save photo"]);
}
?>
