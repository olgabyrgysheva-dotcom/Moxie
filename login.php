<?php
// Запускаем сессию, только если она еще не запущена
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($pdo)) {
    require 'db.php';
}

// Если пользователь уже вошел, сразу кидаем в профиль
if (isset($_SESSION['user_id'])) {
    header("Location: profile.php");
    exit;
}

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $message = "Введите Email и пароль!";
        $messageType = "error";
    } else {
        // Ищем пользователя по Email
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            // Проверяем пароль
            if (password_verify($password, $user['password'])) {
                // Пароль верный! Создаем сессию
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                
                // Мгновенный переход в профиль
                header("Location: profile.php");
                exit;
            } else {
                $message = "Неверный пароль!";
                $messageType = "error";
            }
        } else {
            $message = "Пользователь с таким Email не найден!";
            $messageType = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moxie - Вход</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .message-box {
            text-align: center;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .error {
            background-color: rgba(231, 76, 60, 0.2);
            border: 2px solid #e74c3c;
            color: #e74c3c;
            box-shadow: 0 0 10px rgba(231, 76, 60, 0.3);
        }
        .register-link {
            text-align: center;
            margin-top: 20px;
            font-size: 0.95rem;
        }
        .register-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
        }
        .register-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <header class="navbar">
        <div class="logo">MOXIE</div>
        <nav class="menu">
            <button id="theme-toggle" class="theme-btn">🌙 Тема</button>
        </nav>
    </header>

    <main class="container">
        <div class="registration-card">
            <h2>Вход в аккаунт</h2>
            
            <?php if ($message): ?>
                <div class="message-box <?php echo $messageType; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required placeholder="example@mail.ru">
                </div>

                <div class="form-group">
                    <label for="password">Пароль</label>
                    <input type="password" id="password" name="password" required placeholder="Ваш пароль">
                </div>

                <button type="submit" class="submit-btn">Войти</button>
            </form>
            
            <p class="register-link">Нет аккаунта? <a href="register.php">Зарегистрироваться</a></p>
        </div>
    </main>

    <script src="script.js"></script>
</body>
</html>