<?php
// db.php
$host = 'localhost';
$db = 'antitheft_db';
$user = 'root'; // Replace with actual cPanel database user
$pass = ''; // Replace with actual cPanel database password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die(json_encode(["status" => "error", "message" => "Database connection failed"]));
}
?>
