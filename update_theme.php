<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require 'db.php';

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['theme_color'])) {
    $color = $_POST['theme_color'];
    $user_id = $_SESSION['user_id'];
    
    // Разрешенные цвета
    $allowed_colors = ['red', 'blue', 'green', 'purple', 'gold', 'orange'];
    
    if (in_array($color, $allowed_colors)) {
        // Обновляем в базе
        $stmt = $pdo->prepare("UPDATE users SET theme_color = ? WHERE id = ?");
        $stmt->execute([$color, $user_id]);
        
        // Обновляем сессию, чтобы цвет применился сразу
        $_SESSION['theme_color'] = $color;
    }
    
    // Возвращаемся в профиль
    header("Location: profile.php");
    exit;
} else {
    header("Location: profile.php");
    exit;
}
?>