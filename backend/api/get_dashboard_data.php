<?php
// get_dashboard_data.php
require_once '../config/db.php';

header('Content-Type: application/json');

try {
    $stmt = $pdo->query("SELECT * FROM devices ORDER BY created_at DESC");
    $devices = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $dashboardData = [];
    
    foreach ($devices as $device) {
        $deviceId = $device['device_id'];
        
        // Latest Locations
        $locStmt = $pdo->prepare("SELECT latitude, longitude, logged_at FROM location_logs WHERE device_id = ? ORDER BY logged_at DESC LIMIT 5");
        $locStmt->execute([$deviceId]);
        $device['locations'] = $locStmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Latest Photos
        $photoStmt = $pdo->prepare("SELECT photo_url, captured_at FROM photos WHERE device_id = ? ORDER BY captured_at DESC LIMIT 10");
        $photoStmt->execute([$deviceId]);
        $device['photos'] = $photoStmt->fetchAll(PDO::FETCH_ASSOC);
        
        $dashboardData[] = $device;
    }

    echo json_encode(["status" => "success", "data" => $dashboardData]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Failed to fetch dashboard data"]);
}
?>
