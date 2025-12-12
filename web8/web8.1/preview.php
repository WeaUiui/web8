<?php
// preview.php — безопасный и надёжный вариант
// Если нужно, можно вызвать: preview.php?url=http://localhost/web8/web8.1/json.php

// Получаем источник JSON: либо ?url=..., либо локальный json.php в той же папке
$source = isset($_GET['url']) && trim($_GET['url']) !== '' ? trim($_GET['url']) : 'json.php';

$json = false;
$error = null;

// Если передан внешний URL (http/https) — попытаемся получить его через file_get_contents или cURL
if (preg_match('#^https?://#i', $source)) {
    // попробуем file_get_contents
    if (ini_get('allow_url_fopen')) {
        $json = @file_get_contents($source);
        if ($json === false) {
            $error = "Не удалось получить JSON по адресу: $source (file_get_contents вернул false).";
        }
    }
    // если file_get_contents не сработал — пробуем cURL
    if ($json === false && function_exists('curl_init')) {
        $ch = curl_init($source);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 8);
        $json = curl_exec($ch);
        $curlErr = curl_error($ch);
        curl_close($ch);
        if ($json === false) {
            $error = "Ошибка cURL при обращении к $source: $curlErr";
        }
    }
} else {
    // локальный файл: хотим выполнить json.php и захватить его вывод
    $localPath = __DIR__ . DIRECTORY_SEPARATOR . $source;
    if (!file_exists($localPath)) {
        $error = "Локальный файл не найден: $localPath";
    } else {
        // выполнить файл и захватить вывод
        ob_start();
        // Чтобы include работал корректно, убедимся, что current dir = __DIR__
        $cwd = getcwd();
        chdir(__DIR__);
        // Включаем файл. Если в json.php используются относительные пути — они будут работать.
        include $localPath;
        // Восстанавливаем рабочую папку
        chdir($cwd);
        $json = ob_get_clean();
        // Сбросим заголовки, установленные json.php, и установим правильный Content-Type
        header_remove();
        header('Content-Type: text/html; charset=utf-8');
        if ($json === false || $json === '') {
            $error = "json.php выполнился, но вернул пустой вывод.";
        }
    }
}

// Если к этому моменту нет JSON — покажем ошибку
if ($json === false || $json === null || trim($json) === '') {
    header_remove();
    header('Content-Type: text/html; charset=utf-8');
    echo "<h2>Анкети з ЛР6</h2>";
    echo "<p style='color:red;'>Ошибка получения JSON.</p>";
    if ($error) echo "<pre style='color:darkred;'>$error</pre>";
    echo "<p>Убедитесь, что <code>json.php</code> существует в папке <code>" . htmlspecialchars(__DIR__) . "</code> или передайте URL ?url=http://...</p>";
    exit;
}

// Попробуем распарсить JSON
$data = json_decode($json, true);
if ($data === null && json_last_error() !== JSON_ERROR_NONE) {
    header_remove();
    header('Content-Type: text/html; charset=utf-8');
    echo "<h2>Анкети з ЛР6</h2>";
    echo "<p style='color:red;'>Ошибка разбора JSON: " . htmlspecialchars(json_last_error_msg()) . "</p>";
    echo "<h3>Сырые данные JSON (первые 1000 символов):</h3>";
    echo "<pre>" . htmlspecialchars(mb_substr($json, 0, 1000)) . "</pre>";
    exit;
}

// Теперь $data корректный массив — защитимся на случай пустого массива
if (!is_array($data) || count($data) === 0) {
    header_remove();
    header('Content-Type: text/html; charset=utf-8');
    echo "<h2>Анкети з ЛР6</h2>";
    echo "<p>JSON корректен, но массив пустой (нет анкет).</p>";
    exit;
}

// Определим колонки: объединяем ключи первой записи (и доп. ключи при необходимости)
$columns = [];
foreach ($data as $rec) {
    if (is_array($rec)) {
        foreach ($rec as $k => $v) {
            if (!in_array($k, $columns, true)) $columns[] = $k;
        }
    }
}

// Выводим таблицу
?><!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<title>Перегляд анкет (ЛР6 → ЛР8)</title>
<style>
    body { font-family: Arial, sans-serif; padding: 16px; }
    table { border-collapse: collapse; width: 100%; max-width: 1100px; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: left; vertical-align: top; }
    th { background: #f5f5f5; }
    pre { margin:0; font-family: monospace; white-space: pre-wrap; word-wrap: break-word; }
</style>
</head>
<body>
<h2>Анкети з ЛР6</h2>
<p>Источник: <code><?php echo htmlspecialchars($source); ?></code></p>

<table>
    <thead>
        <tr>
            <th>#</th>
            <?php foreach ($columns as $col): ?>
                <th><?php echo htmlspecialchars($col); ?></th>
            <?php endforeach; ?>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($data as $i => $rec): ?>
        <tr>
            <td><?php echo $i + 1; ?></td>
            <?php foreach ($columns as $col): ?>
                <td>
                <?php
                    if (!isset($rec[$col])) { echo ''; continue; }
                    $val = $rec[$col];
                    if (is_array($val) || is_object($val)) {
                        echo '<pre>' . htmlspecialchars(json_encode($val, JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT)) . '</pre>';
                    } else {
                        echo htmlspecialchars((string)$val);
                    }
                ?>
                </td>
            <?php endforeach; ?>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>