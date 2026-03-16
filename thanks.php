<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Спасибо за заявку</title>

    <meta name="description" content="">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/main1.css">
</head>

<body>

<header class="header header-thanks">
    <div class="header-container">
        <div class="header-logo">
            <img src="img/logo.png" alt="Logo" class="logo">
            <img src="img/logo-mob.png" alt="Logo" class="logo logo-mob">
        </div>

        <nav class="header-nav">
            <a href="index.php#main" class="nav-link active">Главная</a>
            <a href="index.php#why-do-them-trust" class="nav-link active">О нас</a>
            <a href="index.php#registration-process" class="nav-link active">Гарантии</a>
            <a href="index.php#reviews" class="nav-link active">Отзывы</a>
            <a href="index.php#contacts" class="nav-link active">Контакты</a>
        </nav>

        <div class="header-actions">
            <a href="index.php#contacts" class="telegram-btn">Заполнить форму</a>
        </div>

        <button class="burger-menu" aria-label="Открыть меню">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>

    <div class="mobile-menu">
        <nav class="mobile-menu-nav">
            <a href="index.php#main" class="mobile-nav-link">Главная</a>
            <a href="index.php#why-do-them-trust" class="mobile-nav-link">О нас</a>
            <a href="index.php#registration-process" class="mobile-nav-link">Гарантии</a>
            <a href="index.php#reviews" class="mobile-nav-link">Отзывы</a>
            <a href="index.php#contacts" class="mobile-nav-link">Контакты</a>
        </nav>
        <div class="mobile-menu-buttons">
            <a href="index.php#contacts" class="mobile-menu-telegram">Заполнить форму</a>
        </div>
    </div>
</header>

<main>
    <section class="thanks-section">
        <div class="thanks-container">
            <div class="thanks-icon">
                <svg width="80" height="80" viewBox="0 0 80 80" fill="none">
                    <circle cx="40" cy="40" r="40" fill="#FFC107"/>
                    <path d="M24 40L35 51L56 30" stroke="white" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <h1 class="thanks-title">Спасибо за заявку!</h1>
            <p class="thanks-text">
                Ваша заявка успешно отправлена.<br>
                Наш менеджер свяжется с вами в ближайшее время.
            </p>
            <a href="index.php" class="btn btn-primary">Вернуться на главную</a>
        </div>
    </section>
</main>

<footer class="footer">
    <div class="footer-container">
        <div class="footer-content">
            <div class="footer-logo">
                <img src="img/logo.png" alt="Logo" class="logo">
            </div>

            <nav class="footer-nav">
                <a href="index.php#main" class="footer-link">Главная</a>
                <a href="index.php#why-do-them-trust" class="footer-link">О нас</a>
                <a href="index.php#registration-process" class="footer-link">Гарантии</a>
                <a href="index.php#reviews" class="footer-link">Отзывы</a>
                <a href="index.php#contacts" class="footer-link">Контакты</a>
            </nav>

            <div class="footer-social">
                <a href="index.php#contacts" class="btn btn-primary footer-telegram-btn">Заполнить форму</a>
            </div>
        </div>
    </div>
</footer>

<script src="js/main1.js"></script>
</body>

</html>
