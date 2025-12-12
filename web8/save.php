<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'db.php';

// Приймаємо POST дані
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

// Базова валідація
if ($name === '' || $email === '' || $message === '') {
    echo json_encode(['status'=>'error', 'message' => 'Усі поля мають бути заповнені.']);
    exit;
}

// Серверна валідація email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['status'=>'error', 'message' => 'Невірний формат email.']);
    exit;
}

try {
    // Сохранение в базу данных
    $stmt = $pdo->prepare("INSERT INTO forms (name, email, message) VALUES (?, ?, ?)");
    $stmt->execute([$name, $email, $message]);
    
    // Получаем ID последней записи
    $lastId = $pdo->lastInsertId();
    
    // Создаем данные для JSON файла
    $formData = [
        'id' => $lastId,
        'name' => $name,
        'email' => $email,
        'message' => $message,
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    // Создаем папку для JSON файлов, если она не существует
    $jsonDir = __DIR__ . '/json_data';
    if (!is_dir($jsonDir)) {
        mkdir($jsonDir, 0755, true);
    }
    
    // Сохраняем в индивидуальный JSON файл
    $jsonFile = $jsonDir . '/form_' . $lastId . '.json';
    file_put_contents($jsonFile, json_encode($formData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    
    // Добавляем в общий JSON файл со всеми анкетами
    $allFormsFile = $jsonDir . '/all_forms.json';
    $allForms = [];
    if (file_exists($allFormsFile)) {
        $allForms = json_decode(file_get_contents($allFormsFile), true);
    }
    $allForms[] = $formData;
    file_put_contents($allFormsFile, json_encode($allForms, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

    echo json_encode(['status'=>'ok', 'message'=>'Збережено', 'id'=>$lastId]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status'=>'error', 'message' => 'Помилка збереження: '.$e->getMessage()]);
}