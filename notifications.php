<?php
// Запускаем сессию, только если она еще не запущена
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($pdo)) {
    require 'db.php';
}

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Каталог - Moxie</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    <main class="container" style="padding-top:40px; text-align:center;">
        <h1>📚 Каталог карт</h1>
        <p>Здесь скоро будет поиск и фильтрация карт.</p>
    </main>
    <script src="script.js"></script>
</body>
</html>