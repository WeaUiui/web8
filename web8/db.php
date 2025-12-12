<?php
// Збережи цей файл як db.php і підключай у save.php, admin.php і т.д.
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$DB_HOST = '127.0.0.1'; 
$DB_NAME = 'lab6';      
$DB_USER = 'root';     
$DB_PASS = '';          

try {
    $pdo = new PDO("mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
                   $DB_USER, $DB_PASS,
                   [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) {
    // Коли налагоджуєш - покажи помилку, в продакшн прибери вивід
    http_response_code(500);
    echo json_encode(['status'=>'error', 'message' => 'DB connection failed: '.$e->getMessage()]);
    exit;
}