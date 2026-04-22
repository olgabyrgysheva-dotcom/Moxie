<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($pdo)) {
    require 'db.php';
}

// Данные пользователя для меню
$userData = null;
$pending_count = 0;

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    
    // Получаем имя и аватар
    $stmt = $pdo->prepare("SELECT username, avatar FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $userData = $stmt->fetch();
    
    // Считаем уведомления
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM friends WHERE friend_id = ? AND status = 'pending'");
    $stmt->execute([$user_id]);
    $pending_count = $stmt->fetchColumn();
}
?>

<header class="navbar">
    <!-- ЛЕВАЯ ЧАСТЬ -->
    <div class="nav-left">
        <a href="index.php" class="logo">MOXIE</a>
        
        <nav class="main-menu">
            <a href="catalog.php" class="nav-link">📚 Каталог</a>
            <a href="chat.php" class="nav-link">💬 Чат</a>
            
            <!-- Выпадающее меню "Ещё" (ИСПРАВЛЕНО) -->
            <div class="dropdown">
                <!-- Кнопка теперь только с иконкой, класс изменен на drop-btn -->
                <button class="drop-btn">
                    <span>≡</span>
                </button>
                
                <!-- Класс меню изменен на универсальный dropdown-menu -->
                <div class="dropdown-menu">
                    <a href="games.php">🎮 Игры</a>
                    <a href="clan.php">🛡️ Клан</a>
                    <a href="top.php">🏆 Топ</a>
                    <a href="market.php">💰 Рынок</a>
                    <a href="rules.php">📜 Правила</a>
                    <a href="updates.php">📢 Обновления</a>
                </div>
            </div>
        </nav>
    </div>

    <!-- ПРАВАЯ ЧАСТЬ -->
    <div class="nav-right">
        <!-- Поиск -->
        <div class="search-box">
            <form action="search.php" method="GET">
                <input type="text" name="q" placeholder="Поиск..." class="search-input">
                <button type="submit" class="search-btn">🔍</button>
            </form>
        </div>

        <!-- Уведомления -->
        <?php if (isset($_SESSION['user_id'])): ?>
        <a href="notifications.php" class="nav-icon-btn" title="Уведомления">
            🔔
            <?php if ($pending_count > 0): ?>
                <span class="notif-badge"><?php echo $pending_count > 9 ? '9+' : $pending_count; ?></span>
            <?php endif; ?>
        </a>
        <?php endif; ?>

        <!-- Тема (ИСПРАВЛЕНО: убраны лишние стили, оставлен только класс) -->
        <button id="theme-toggle" class="nav-icon-btn" title="Сменить тему">🌙</button>
        
        <!-- ПРОФИЛЬ (ИСПРАВЛЕНО: Универсальная структура) -->
        <?php if (isset($_SESSION['user_id']) && $userData): ?>
        <div class="dropdown"> <!-- Заменили profile-dropdown на dropdown -->
            
            <!-- Кнопка-аватар -->
            <button class="profile-btn" title="Профиль">
                <?php if (!empty($userData['avatar'])): ?>
                    <img src="uploads/<?php echo $userData['avatar']; ?>" alt="Avatar">
                <?php else: ?>
                    <span><?php echo mb_strtoupper(mb_substr($userData['username'], 0, 1)); ?></span>
                <?php endif; ?>
            </button>
            
            <!-- Выпадающее меню (ИСПРАВЛЕНО: Класс dropdown-menu и внутренняя структура) -->
            <div class="dropdown-menu">
                <!-- Шапка меню -->
                <div class="menu-header">
                    <div class="mini-avatar">
                        <?php if (!empty($userData['avatar'])): ?>
                            <img src="uploads/<?php echo $userData['avatar']; ?>" alt="Avatar">
                        <?php else: ?>
                            <span><?php echo mb_strtoupper(mb_substr($userData['username'], 0, 1)); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="mini-info">
                        <span class="mini-name"><?php echo htmlspecialchars($userData['username']); ?></span>
                        <span class="mini-status">Онлайн</span>
                    </div>
                </div>
                
                <div class="menu-divider"></div>
                
                <!-- Пункты меню (Используем обычные ссылки, стили подтянутся сами) -->
                <a href="profile.php">👤 Профиль</a>
                <a href="collection.php">🃏 Моя коллекция</a>
                <a href="shop.php">🛒 Магазин</a>
                <a href="friends.php">🤝 Друзья</a>
                <a href="clan.php">🛡️ Клан</a>
                <a href="settings.php">⚙️ Настройки</a>
                
                <div class="menu-divider"></div>
                
                <a href="logout.php" class="logout">🚪 Выход</a>
            </div>
        </div>
        <?php else: ?>
            <!-- Если не вошел, показываем кнопку Войти -->
            <a href="login.php" class="nav-link" style="font-weight:bold; color:var(--primary-color); border: 1px solid var(--primary-color); padding: 6px 12px; border-radius: 4px;">Войти</a>
        <?php endif; ?>
    </div>
</header>