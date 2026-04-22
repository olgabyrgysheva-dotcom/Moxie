<?php
// Запускаем сессию, только если она еще не запущена
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($pdo)) {
    require 'db.php';
}


$user_id = $_SESSION['user_id'];
$message = "";
$msgType = "";

// Система уровней
if (file_exists('level_system.php')) {
    require 'level_system.php';
    $levelUpData = checkDailyLogin($pdo, $user_id);
} else {
    $levelUpData = false;
}


// --- ОБРАБОТКА ЗАГРУЗКИ (АВАТАР ИЛИ ОБОИ) ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['image_upload'])) {
    $type = $_POST['upload_type']; // 'avatar' или 'cover'
    $file = $_FILES['image_upload'];
    
    if ($file['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $userDir = 'uploads/' . $user_id;
            if (!file_exists($userDir)) {
                mkdir($userDir, 0777, true);
            }
            
            // Фиксированные имена файлов: avatar.jpg и cover.jpg
            // Это гарантирует, что старый файл будет перезаписан
            $fileName = $type . '.' . $ext;
            $uploadPath = $userDir . '/' . $fileName;
            
            // Удаляем старый файл перед записью нового (для чистоты)
            if (file_exists($uploadPath)) {
                unlink($uploadPath);
            }
            
            if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                $dbPath = $user_id . '/' . $fileName;
                $column = ($type == 'avatar') ? 'avatar' : 'cover';
                
                $stmt = $pdo->prepare("UPDATE users SET $column = ? WHERE id = ?");
                $stmt->execute([$dbPath, $user_id]);
                
                header("Location: profile.php");
                exit;
            } else {
                $message = "Ошибка сохранения файла.";
                $msgType = "error";
            }
        } else {
            $message = "Неверный формат (JPG, PNG, GIF, WEBP).";
            $msgType = "error";
        }
    } else {
        $message = "Ошибка загрузки (код: " . $file['error'] . ").";
        $msgType = "error";
    }
}

// Получение данных
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$username = htmlspecialchars($user['username']);
$initial = mb_strtoupper(mb_substr($username, 0, 1));
$avatar_src = !empty($user['avatar']) ? 'uploads/' . $user['avatar'] : null;
$cover_src = !empty($user['cover']) ? 'uploads/' . $user['cover'] : null;

$level = $user['level'];
$currentXp = $user['current_xp'];
$neededXp = $user['needed_xp'];
$progressPercent = ($neededXp > 0) ? ($currentXp / $neededXp) * 100 : 0;
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moxie - Профиль</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<main class="container">
    <div class="profile-wrapper">
        
        <?php if ($message): ?>
            <div class="upload-message <?php echo $msgType; ?>"><?php echo $message; ?></div>
        <?php endif; ?>

        <!-- ОБОИ -->
        <div class="profile-cover <?php echo $cover_src ? '' : 'default'; ?>" 
             style="<?php echo $cover_src ? 'background-image: url(' . $cover_src . ');' : ''; ?>">
            
            <!-- Форма загрузки обоев -->
            <form id="cover-form" method="POST" enctype="multipart/form-data" style="display: none;">
                <input type="hidden" name="upload_type" value="cover">
                <input type="file" id="cover-input" name="image_upload" accept="image/*">
            </form>
            
            <button class="cover-edit-btn" type="button" id="cover-btn">📷 Сменить обои</button>
        </div>

        <!-- ШАПКА ПРОФИЛЯ -->
        <div class="profile-header-content">
            <div class="avatar-container">
                <!-- Аватарка -->
                <div class="avatar-circle" style="<?php echo $avatar_src ? 'background-image: url(' . $avatar_src . ');' : ''; ?>">
                    <?php if (!$avatar_src) echo $initial; ?>
                </div>
                
                <!-- Форма загрузки аватарки -->
                <form id="avatar-form" method="POST" enctype="multipart/form-data" style="display: none;">
                    <input type="hidden" name="upload_type" value="avatar">
                    <input type="file" id="avatar-input" name="image_upload" accept="image/*">
                </form>
                
                <button class="avatar-edit-btn" type="button" id="avatar-btn">✏️</button>
            </div>

            <div class="profile-info">
                <h1 class="profile-name">
                    <?php echo $username; ?>
                    <span class="level-badge">Lvl <?php echo $level; ?></span>
                </h1>
                
                <div class="xp-container">
                    <div class="xp-bar" style="width: <?php echo $progressPercent; ?>%;"></div>
                </div>
                <div class="xp-text">
                    <span>Опыт: <b><?php echo $currentXp; ?></b> / <?php echo $neededXp; ?></span>
                    <span><?php echo number_format($progressPercent, 1); ?>%</span>
                </div>

                <?php if ($levelUpData && $levelUpData['level_up']): ?>
                    <div class="level-up-alert">🎉 Уровень повышен!</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- СЕТКА КОНТЕНТА -->
        <div class="profile-grid">
            <div class="main-column">
                <div class="pet-zone">
                    <div class="section-title">🐾 Мой питомец</div>
                    <div class="pet-placeholder">🥚</div>
                    <p style="font-size: 0.9rem; opacity: 0.7;">Здесь скоро появится ваш компаньон!</p>
                </div>
                
                <div class="cards-showcase">
                    <div class="section-title">🃏 Коллекция карт</div>
                    <div class="empty-cards">
                        <div style="font-size: 2rem; margin-bottom: 10px;">🗂️</div>
                        <p>Ваша коллекция пуста.</p>
                    </div>
                </div>
            </div>

            <div class="side-column">
                <div class="friends-list">
                    <div class="section-title">👥 Друзья</div>
                    <div class="friend-item">
                        <div class="friend-avatar">A</div><span>AlexGamer</span>
                    </div>
                    <div class="friend-item">
                        <div class="friend-avatar">M</div><span>MangaFan</span>
                    </div>
                    <a href="users.php" class="view-all-friends">Показать всех →</a>
                </div>
                
                <div style="margin-top: 20px; background: var(--input-bg); padding: 15px; border-radius: 12px; border: 1px solid var(--border-color);">
                    <div class="section-title">ℹ️ Инфо</div>
                    <p style="font-size: 0.9rem;"><strong>Уровень:</strong> <?php echo $level; ?></p>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="script.js"></script>

</body>
</html>