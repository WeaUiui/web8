<?php
header("Content-Type: application/json; charset=UTF-8");

// Підключення до бази даних
require_once '../db.php';

try {
    // Отримуємо всі анкети з бази даних
    $stmt = $pdo->query("SELECT * FROM forms ORDER BY id DESC");
    $forms = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $result = [];
    
    foreach ($forms as $form) {
        $entry = [
            'id' => $form['id'],
            'name' => $form['name'],
            'email' => $form['email'],
            'message' => $form['message'],
            'created_at' => $form['created_at']
        ];
        
        $result[] = $entry;
    }
    
    echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Помилка отримання даних: ' . $e->getMessage()]);
}