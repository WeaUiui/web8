<?php
session_start();

$login = $_POST['login'];
$pass = $_POST['pass'];

if ($login === "admin" && $pass === "123") {
    $_SESSION['admin'] = true;
    header("Location: admin.php");
    exit;
} else {
    echo "Невірний логін або пароль!";
}
?>