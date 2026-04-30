<?php
// log_location.php
require_once '../config/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method not allowed"]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['device_id']) || !isset($data['locations']) || !is_array($data['locations'])) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Invalid payload"]);
    exit;
}

$device_id = $data['device_id'];
$locations = $data['locations'];

$stmt = $pdo->prepare("INSERT INTO location_logs (device_id, latitude, longitude, logged_at) VALUES (?, ?, ?, ?)");

$inserted = 0;
foreach ($locations as $loc) {
    if (isset($loc['lat']) && isset($loc['lng']) && isset($loc['timestamp'])) {
        $stmt->execute([$device_id, $loc['lat'], $loc['lng'], date('Y-m-d H:i:s', $loc['timestamp'] / 1000)]);
        $inserted++;
    }
}

echo json_encode(["status" => "success", "message" => "$inserted locations logged"]);
?>
