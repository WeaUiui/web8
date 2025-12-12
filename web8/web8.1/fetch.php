<?php

// Формируем URL с GET-параметрами
$url = "http://lab.vntu.org/api-server/lab8.php?user=student&pass=p@ssw0rd";

// Способ 1 — file_get_contents()
$json = file_get_contents($url);

// Если file_get_contents не работает, используем cURL
if ($json === false) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $json = curl_exec($ch);
    curl_close($ch);
}

$data = json_decode($json, true);

// Проверяем, успешно ли декодирован JSON
if ($data === null) {
    die("Ошибка декодирования JSON");
}

// Объединяем всех людей в один массив
$allPeople = [];

// JSON приходит в виде массива массивов, каждый подмассив содержит записи о людях
foreach ($data as $block) {
    if (is_array($block)) {
        foreach ($block as $person) {
            $allPeople[] = $person;
        }
    }
}

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Лабораторна №8 – Основне завдання</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { border-collapse: collapse; width: 70%; margin: 20px auto; }
        th, td { border: 1px solid #333; padding: 8px 12px; text-align: left; }
        th { background: #f5f5f5; }
        .debug { background: #fffacd; padding: 10px; margin: 20px auto; width: 70%; border: 1px solid #ddd; }
        .error { background: #ffcccc; padding: 10px; margin: 20px auto; width: 70%; border: 1px solid #ff0000; }
    </style>
</head>
<body>

<h2 style="text-align:center;">Дані з REST API</h2>

<?php if (empty($allPeople)): ?>
    <div class="error">
        <p><strong>Ошибка:</strong> Нет данных для отображения</p>
        <p>Возможные причины:</p>
        <ul>
            <li>Не удалось получить данные с API</li>
            <li>Неверный формат JSON</li>
            <li>Отсутствуют записи о людях</li>
        </ul>
    </div>
<?php else: ?>
    <table>
        <tr>
            <th>Ім'я</th>
            <th>Приналежність</th>
            <th>Звання</th>
            <th>Місце розташування</th>
        </tr>

        <?php foreach ($allPeople as $p): ?>
            <tr>
                <td><?= htmlspecialchars($p['name'] ?? '') ?></td>
                <td><?= htmlspecialchars($p['affiliation'] ?? '') ?></td>
                <td><?= htmlspecialchars($p['rank'] ?? '') ?></td>
                <td><?= htmlspecialchars($p['location'] ?? '') ?></td>
            </tr>
        <?php endforeach; ?>

    </table>
<?php endif; ?>

<div class="debug">
    <h3>Отладочная информация:</h3>
    <p><strong>URL:</strong> <?= htmlspecialchars($url) ?></p>
    <p><strong>Получено записей:</strong> <?= count($allPeople) ?></p>
    <p><strong>Сырой JSON:</strong></p>
    <pre><?= htmlspecialchars($json ?: 'Не удалось получить данные') ?></pre>
</div>

</body>
</html>