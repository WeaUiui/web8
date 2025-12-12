<?php
header('Content-Type: application/json; charset=utf-8');

// Папка с JSON файлами
$jsonDir = __DIR__ . '/json_data';
$allFormsFile = $jsonDir . '/all_forms.json';

$forms = [];

// Если существует общий файл со всеми анкетами, читаем его
if (file_exists($allFormsFile)) {
    $forms = json_decode(file_get_contents($allFormsFile), true);
    if (!is_array($forms)) {
        $forms = [];
    }
} else {
    // Если общего файла нет, собираем данные из индивидуальных файлов
    if (is_dir($jsonDir)) {
        $files = glob($jsonDir . '/form_*.json');
        foreach ($files as $file) {
            $content = file_get_contents($file);
            $formData = json_decode($content, true);
            if (is_array($formData)) {
                $forms[] = $formData;
            }
        }
        
        // Сортируем по ID в порядке убывания
        usort($forms, function($a, $b) {
            return $b['id'] - $a['id'];
        });
    }
}

// Выводим JSON
echo json_encode($forms, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);