<?php
// Запускаем сессию, только если она еще не запущена
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($pdo)) {
    require 'db.php';
}


// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Получаем всех пользователей из БД
// Сортируем: сначала новые, или можно по уровню (ORDER BY level DESC)
$stmt = $pdo->prepare("SELECT id, username, avatar, level, current_xp, needed_xp FROM users WHERE id != ? ORDER BY id DESC");
$stmt->execute([$user_id]);
$users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moxie - Пользователи</title>
    <link rel="stylesheet" href="style.css">
    
    <!-- Стили специально для страницы пользователей -->
    <style>
        /* Отменяем центрирование контейнера для этой страницы */
        body:has(.users-container) .container {
            display: block;
            padding: 40px 20px;
            align-items: normal;
            justify-content: normal;
        }

        .users-container {
            width: 100%;
            max-width: 1400px; /* Подстраиваем под вашу ширину профиля */
            margin: 0 auto;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 30px;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Сетка пользователей */
        .users-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        /* Карточка пользователя */
        .user-card {
            background-color: var(--card-bg);
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            transition: transform 0.3s, box-shadow 0.3s;
            text-decoration: none; /* Чтобы ссылка не подчеркивалась */
            color: var(--text-color);
            display: block;
        }

        .user-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--neon-glow);
            border-color: var(--primary-color);
        }

        .user-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), #ff9999);
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            font-weight: 900;
            color: #fff;
            overflow: hidden;
            border: 3px solid var(--primary-color);
        }
        
        .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .user-name {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 5px;
            color: var(--text-color);
        }

        .user-level {
            font-size: 0.9rem;
            color: var(--primary-color);
            font-weight: bold;
            background: rgba(224, 62, 62, 0.1);
            padding: 4px 10px;
            border-radius: 12px;
            display: inline-block;
        }
        
        .empty-message {
            text-align: center;
            font-size: 1.2rem;
            color: var(--text-color);
            opacity: 0.6;
            grid-column: 1 / -1;
            padding: 40px;
        }
    </style>
</head>
<body>

    <!-- Подключаем шапку -->
    <?php include 'header.php'; ?>

    <main class="container">
        <div class="users-container">
            <h1 class="page-title">👥 Все пользователи</h1>
            
            <div class="users-grid">
                <?php if (count($users) > 0): ?>
                    <?php foreach ($users as $u): ?>
                        <?php
                            $name = htmlspecialchars($u['username']);
                            $initial = mb_strtoupper(mb_substr($name, 0, 1));
                            $avatar_src = !empty($u['avatar']) ? 'uploads/' . $u['avatar'] : null;
                            $lvl = $u['level'];
                        ?>
                        
                        <!-- Ссылка на профиль пользователя (пока ведет на свой, потом можно сделать dynamic) -->
                        <a href="profile.php" class="user-card">
                            <div class="user-avatar">
                                <?php if ($avatar_src): ?>
                                    <img src="<?php echo $avatar_src; ?>" alt="<?php echo $name; ?>">
                                <?php else: ?>
                                    <?php echo $initial; ?>
                                <?php endif; ?>
                            </div>
                            <div class="user-name"><?php echo $name; ?></div>
                            <div class="user-level">Уровень <?php echo $lvl; ?></div>
                        </a>

                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-message">Пока нет других пользователей. Будьте первыми!</div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- Подключаем скрипты -->
    <script src="script.js"></script>
</body>
</html>