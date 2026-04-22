<?php
// Запускаем сессию, только если она еще не запущена
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($pdo)) {
    require 'db.php';
}

session_destroy(); // Уничтожаем сессию
header("Location: login.php"); // Перекидываем на вход
exit;
?>