<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.html");
    exit;
}

$pdo = new PDO("mysql:host=localhost;dbname=lab6;charset=utf8", "root", "");

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM forms WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin.php");
}

$data = $pdo->query("SELECT * FROM forms ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Адмін-панель</title>
</head>
<body>

<h2>Список анкет</h2>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Ім’я</th>
        <th>Email</th>
        <th>Повідомлення</th>
        <th>Дія</th>
    </tr>

    <?php foreach ($data as $row): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= nl2br(htmlspecialchars($row['message'])) ?></td>
            <td>
                <a href="admin.php?delete=<?= $row['id'] ?>"
                   onclick="return confirm('Видалити анкету?')">
                    Видалити
                </a>
            </td>
        </tr>
    <?php endforeach; ?>

</table>

</body>
</html>