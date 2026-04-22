<?php
/**
 * Система уровней и опыта для Moxie
 */

// Функция расчета необходимого опыта для следующего уровня
// Формула: 1000 * (Уровень ^ 1.5)
// Уровень 1 -> нужно 1000
// Уровень 2 -> нужно ~2828
// Уровень 3 -> нужно ~5196
function calculateNeededXp($level) {
    return floor(1000 * pow($level, 1.5));
}

// Функция добавления опыта
function addXp($pdo, $userId, $amount) {
    // 1. Получаем текущие данные
    $stmt = $pdo->prepare("SELECT level, current_xp, needed_xp FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();

    if (!$user) return false;

    $newXp = $user['current_xp'] + $amount;
    $newLevel = $user['level'];
    $neededXp = $user['needed_xp'];
    $levelUp = false;

    // 2. Проверка повышения уровня (цикл, если перепрыгнули несколько уровней)
    while ($newXp >= $neededXp) {
        $newXp -= $neededXp; // Остаток опыта переносится
        $newLevel++;
        $neededXp = calculateNeededXp($newLevel); // Считаем норму для нового уровня
        $levelUp = true;
    }

    // 3. Обновляем базу
    $updateStmt = $pdo->prepare("UPDATE users SET current_xp = ?, level = ?, needed_xp = ? WHERE id = ?");
    $updateStmt->execute([$newXp, $newLevel, $neededXp, $userId]);

    return [
        'level_up' => $levelUp,
        'new_level' => $newLevel,
        'current_xp' => $newXp,
        'needed_xp' => $neededXp
    ];
}

// Функция проверки ежедневного входа
function checkDailyLogin($pdo, $userId) {
    // Сначала проверим, есть ли столбец last_login_date (на всякий случай)
    // Если вы его еще не добавили, эта функция может выдать ошибку. 
    // Убедитесь, что столбец last_login_date добавлен в базу!
    
    $stmt = $pdo->prepare("SELECT last_login_date FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
    
    $today = date('Y-m-d');
    
    // Если дата входа не сегодня (или NULL)
    if ($user['last_login_date'] !== $today) {
        // Обновляем дату
        $update = $pdo->prepare("UPDATE users SET last_login_date = ? WHERE id = ?");
        $update->execute([$today, $userId]);
        
        // Начисляем 10 XP за вход (можно поменять число)
        return addXp($pdo, $userId, 10);
    }
    
    return false;
}
?>