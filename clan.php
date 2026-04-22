<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require 'db.php';

// Заглушка: получаем список кланов (пока пусто, но структура готова)
// В будущем здесь будет SQL запрос: SELECT * FROM clans ORDER BY rating DESC
$clans = []; 
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Кланы - Moxie</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .clan-page { max-width: 1000px; margin: 0 auto; padding: 40px 20px; }
        .clan-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .btn-create { background: var(--primary-color); color: #fff; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: bold; transition: 0.3s; }
        .btn-create:hover { background: #ff5c5c; transform: translateY(-2px); }
        
        .clan-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; }
        .clan-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 20px;
            transition: 0.3s;
            position: relative;
            overflow: hidden;
        }
        .clan-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); border-color: var(--primary-color); }
        .clan-name { font-size: 1.2rem; font-weight: bold; color: var(--text-color); margin-bottom: 10px; }
        .clan-info { font-size: 0.9rem; color: var(--text-color); opacity: 0.7; margin-bottom: 15px; }
        .clan-rating { position: absolute; top: 20px; right: 20px; background: rgba(224, 62, 62, 0.1); color: var(--primary-color); padding: 4px 10px; border-radius: 20px; font-weight: bold; font-size: 0.85rem; }
        .empty-state { text-align: center; padding: 60px 20px; opacity: 0.6; }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <main class="container" style="display:block;">
        <div class="clan-page">
            <div class="clan-header">
                <h1>🛡️ Зал Кланов</h1>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="#" class="btn-create">+ Создать клан</a>
                <?php else: ?>
                    <a href="login.php" class="btn-create">Войти для создания</a>
                <?php endif; ?>
            </div>

            <div class="clan-grid">
                <?php if (count($clans) > 0): ?>
                    <!-- Здесь будет цикл вывода кланов -->
                <?php else: ?>
                    <div class="empty-state" style="grid-column: 1/-1;">
                        <div style="font-size: 4rem; margin-bottom: 20px;">🏰</div>
                        <h2>Пока нет активных кланов</h2>
                        <p>Станьте первым основателем легендарного клана в Moxie!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
    <script src="script.js"></script>
</body>
</html>