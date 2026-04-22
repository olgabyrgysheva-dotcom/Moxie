<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MOXIE - Игровой портал</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .hero-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            min-height: 80vh;
            padding: 20px;
            animation: fadeIn 1s ease-in;
        }
        .hero-title {
            font-size: 4rem;
            font-weight: 900;
            color: var(--primary-color);
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 3px;
            text-shadow: 0 0 20px rgba(224, 62, 62, 0.5);
        }
        .hero-subtitle {
            font-size: 1.3rem;
            color: var(--text-color);
            opacity: 0.9;
            max-width: 700px;
            margin-bottom: 50px;
            line-height: 1.6;
        }
        .hero-buttons {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
            justify-content: center;
        }
        .btn-hero {
            padding: 16px 40px;
            border-radius: 50px;
            font-size: 1.2rem;
            font-weight: bold;
            text-decoration: none;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            display: inline-block;
        }
        .btn-primary {
            background: var(--primary-color);
            color: #fff;
            box-shadow: 0 5px 15px rgba(224, 62, 62, 0.4);
        }
        .btn-primary:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(224, 62, 62, 0.6);
        }
        .btn-secondary {
            background: transparent;
            color: var(--text-color);
            border: 2px solid var(--border-color);
        }
        .btn-secondary:hover {
            border-color: var(--primary-color);
            color: var(--primary-color);
            background: rgba(224, 62, 62, 0.05);
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <main class="container" style="display:block; width:100%; max-width:100%;">
        <div class="hero-section">
            <h1 class="hero-title">MOXIE</h1>
            <p class="hero-subtitle">
                Твой новый игровой мир. Коллекционируй карты, создавай кланы, общайся в чате и побеждай в турнирах.
            </p>
            <div class="hero-buttons">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="profile.php" class="btn-hero btn-primary">🚀 Мой профиль</a>
                    <a href="catalog.php" class="btn-hero btn-secondary">📚 Каталог карт</a>
                <?php else: ?>
                    <a href="login.php" class="btn-hero btn-primary">🔐 Войти</a>
                    <a href="register.php" class="btn-hero btn-secondary">📝 Регистрация</a>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <script src="script.js"></script>
</body>
</html>