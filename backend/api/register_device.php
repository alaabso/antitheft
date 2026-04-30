<?php
// register_device.php
require_once '../config/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method not allowed"]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['device_id']) || !isset($data['trusted_number'])) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Missing device_id or trusted_number. Ensure it's a JSON payload."]);
    exit;
}

$device_id = $data['device_id'];
$trusted_number = $data['trusted_number'];

$stmt = $pdo->prepare("INSERT INTO devices (device_id, trusted_number) VALUES (?, ?) ON DUPLICATE KEY UPDATE trusted_number = ?");

if ($stmt->execute([$device_id, $trusted_number, $trusted_number])) {
    echo json_encode(["status" => "success", "message" => "Device registered successfully"]);
} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Failed to register device"]);
}
?>
