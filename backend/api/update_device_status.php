<?php
// update_device_status.php
require_once '../config/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method not allowed"]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['device_id']) || !isset($data['is_stolen'])) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Missing device_id or is_stolen"]);
    exit;
}

$device_id = $data['device_id'];
$is_stolen = (int) filter_var($data['is_stolen'], FILTER_VALIDATE_BOOLEAN);

try {
    $stmt = $pdo->prepare("UPDATE devices SET is_stolen = ? WHERE device_id = ?");
    $stmt->execute([$is_stolen, $device_id]);
    
    echo json_encode(["status" => "success"]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Database error"]);
}
?>
