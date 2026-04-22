<?php
require 'db.php'; // Подключаем базу данных

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Простая валидация
    if (empty($username) || empty($email) || empty($password)) {
        $message = "Все поля обязательны для заполнения!";
        $messageType = "error";
    } else {
        // Проверяем, есть ли уже такой пользователь или email
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        
        if ($stmt->rowCount() > 0) {
            $message = "Пользователь с таким именем или Email уже существует!";
            $messageType = "error";
        } else {
            // Шифруем пароль (никогда не храните пароли в открытом виде!)
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            // Вставляем данные в базу
            $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            
            if ($stmt->execute([$username, $email, $passwordHash])) {
                $message = "Регистрация успешна! Добро пожаловать в Moxie, $username!";
                $messageType = "success";
                // Здесь можно сделать редирект на страницу входа через 2 секунды
                // header("refresh:2;url=login.php"); 
            } else {
                $message = "Ошибка при регистрации. Попробуйте позже.";
                $messageType = "error";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Результат регистрации</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .message-box {
            text-align: center;
            padding: 20px;
            margin-top: 50px;
            border-radius: 10px;
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
            font-weight: bold;
        }
        .success {
            background-color: rgba(46, 204, 113, 0.2);
            border: 2px solid #2ecc71;
            color: #2ecc71;
            box-shadow: 0 0 15px rgba(46, 204, 113, 0.4);
        }
        .error {
            background-color: rgba(231, 76, 60, 0.2);
            border: 2px solid #e74c3c;
            color: #e74c3c;
            box-shadow: 0 0 15px rgba(231, 76, 60, 0.4);
        }
        .back-link {
            display: block;
            margin-top: 20px;
            text-align: center;
            color: var(--primary-color);
            text-decoration: none;
        }
    </style>
</head>
<body class="<?php if(isset($_COOKIE['theme']) && $_COOKIE['theme'] == 'dark') echo 'dark-mode'; ?>">
    <!-- Меню (упрощенное) -->
    <header class="navbar">
        <div class="logo">MOXIE</div>
    </header>

    <main class="container">
        <div class="registration-card message-box <?php echo $messageType; ?>">
            <h2><?php echo $messageType == 'success' ? 'Успех!' : 'Ошибка'; ?></h2>
            <p><?php echo $message; ?></p>
            <a href="index.php" class="back-link">Вернуться на главную</a>
        </div>
    </main>
    
    <script src="script.js"></script>
</body>
</html>