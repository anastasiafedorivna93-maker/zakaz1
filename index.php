<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Building Tagline</title>

    <meta name="description" content="">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/main1.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.8.2/build/css/intlTelInput.css">
</head>

<body>

<header class="header">
    <div class="header-container">
        <div class="header-logo">
            <img src="img/logo.png" alt="Logo" class="logo">
            <img src="img/logo-mob.png" alt="Logo" class="logo logo-mob">

        </div>
        
        <nav class="header-nav">
            <a href="#main" class="nav-link active">Главная</a>
            <a href="#why-do-them-trust" class="nav-link active">О нас</a>
            <a href="#registration-process" class="nav-link active">Гарантии</a>
            <a href="#reviews" class="nav-link active">Отзывы</a>
            <a href="#contacts" class="nav-link active">Контакты</a>
        </nav>
        
        <div class="header-actions">
            <a href="#contacts" class="telegram-btn">Заполнить форму</a>
        </div>

        <button class="burger-menu" aria-label="Открыть меню">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>

    <div class="mobile-menu">
        <nav class="mobile-menu-nav">
            <a href="#main" class="mobile-nav-link">Главная</a>
            <a href="#why-do-them-trust" class="mobile-nav-link">О нас</a>
            <a href="#registration-process" class="mobile-nav-link">Гарантии</a>
            <a href="#reviews" class="mobile-nav-link">Отзывы</a>
            <a href="#contacts" class="mobile-nav-link">Контакты</a>
        </nav>
        <div class="mobile-menu-buttons">
            <a href="#contacts" class="mobile-menu-telegram">Заполнить форму</a>
        </div>
    </div>
</header>

<main>
    <section id="main" class="hero-section">
        <div class="hero-background">
            <img src="img/main-bg.png" alt="Background" class="hero-bg-image">
        </div>
        
        <div class="hero-container">
            <div class="hero-content">
                <h1 class="hero-title">
                    Официальное<br>
                    трудоустройство<br>
                    в Великобритании
                </h1>
                
                <p class="hero-subtitle">
                    Поможем легально оформить рабочие документы и сопроводим<br>
                    вас до выхода на работу. Без посредников и скрытых условий.
                </p>
                
                <div class="hero-benefits">
                    <div class="benefit-item">
                        <span class="benefit-dot"></span>
                        <span>Работаем официально.</span>
                    </div>
                    <div class="benefit-item">
                        <span class="benefit-dot"></span>
                        <span>Оплата наших услуг — со стороны работодателя.</span>
                    </div>
                </div>
                
                <div class="hero-buttons">
                    <a href="#contacts" class="btn btn-primary">Заполнить форму</a>
<!--                    <a href="#contacts" class="btn btn-secondary">Оставить заявку</a>-->
                </div>
            </div>
            <div class="mobile-photo">
                <img src="img/main-bg.png" class="mobile-photo-img">
            </div>
            <div class="mobile-slider-nav">
                <button class="mobile-slider-btn mobile-slider-prev">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                <div class="mobile-slider-dots"></div>
                <button class="mobile-slider-btn mobile-slider-next">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M9 18L15 12L9 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
        </div>
        
        <div class="hero-slider">
            <div class="slider-container">
                <button class="slider-btn slider-prev">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                
                <div class="slider-track">
                    <div class="slider-slide active">
                        <img src="img/main-bg.png" alt="Worker 0">
                    </div>

                    <div class="slider-slide">
                        <img src="img/slide1.png" alt="Worker 1">
                    </div>
                    <div class="slider-slide">
                        <img src="img/slide2.png" alt="Worker 2">
                    </div>
                    <div class="slider-slide">
                        <img src="img/slide3.png" alt="Worker 3">
                    </div>
                </div>
                
                <button class="slider-btn slider-next">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M9 18L15 12L9 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
        </div>
    </section>

    <section id="why-do-them-trust" class="trust-section">
        <div class="trust-container">
            <h2 class="trust-title">Почему нам доверяют</h2>
            
            <div class="trust-grid">
                <div class="trust-item">
                    <div class="trust-image">
                        <img src="img/trust1.png" alt="Легальное оформление">
                    </div>
                    <h3 class="trust-item-title">Легальное оформление</h3>
                    <p class="trust-item-text">работаем официально и в рамках действующих правил.</p>
                </div>
                
                <div class="trust-item">
                    <div class="trust-image">
                        <img src="img/trust2.png" alt="Без посредников">
                    </div>
                    <h3 class="trust-item-title">Без посредников</h3>
                    <p class="trust-item-text">прямое сотрудничество клиента.</p>
                </div>
                
                <div class="trust-item">
                    <div class="trust-image">
                        <img src="img/trust3.png" alt="Полное сопровождение">
                    </div>
                    <h3 class="trust-item-title">Полное сопровождение</h3>
                    <p class="trust-item-text">от консультации до выхода на работу.</p>
                </div>
                
                <div class="trust-item">
                    <div class="trust-image">
                        <img src="img/trust4.png" alt="Безопасность клиента">
                    </div>
                    <h3 class="trust-item-title">Безопасность клиента</h3>
                    <p class="trust-item-text">мы не берем оплату за трудоустройство.</p>
                </div>
                
                <div class="trust-item">
                    <div class="trust-image">
                        <img src="img/trust5.png" alt="Постоянная связь">
                    </div>
                    <h3 class="trust-item-title">Постоянная связь</h3>
                    <p class="trust-item-text">основной канал общения Telegram.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="registration-process" class="registration-section">
        <div class="registration-container">
            <h2 class="registration-title">Как проходит оформление</h2>
            
            <div class="registration-content">
                <div class="registration-steps">
                    <div class="step-item active">
                        <div class="step-number">1</div>
                        <div class="step-text">
                            <h3>Консультация и первичная проверка</h3>
                        </div>
                    </div>
                    
                    <div class="step-item  active">
                        <div class="step-number">2</div>
                        <div class="step-text">
                            <h3>Подбор вакансии и работодателя</h3>
                        </div>
                    </div>
                    
                    <div class="step-item active">
                        <div class="step-number">3</div>
                        <div class="step-text">
                            <h3>Оформление документов и визы</h3>
                        </div>
                    </div>
                    
                    <div class="step-item active">
                        <div class="step-number">4</div>
                        <div class="step-text">
                            <h3>Выезд и сопровождение до начала работы</h3>
                        </div>
                    </div>
                </div>
                
                <div class="registration-image">
                    <img src="img/registration.png" alt="Работник в защитных очках">
                </div>
            </div>
        </div>
    </section>

    <section id="reviews" class="reviews-section">
        <div class="reviews-container">
            <h2 class="reviews-title">Отзывы</h2>
            <p class="reviews-subtitle">
                Здесь собраны отзывы клиентов о нашем сервисе. Каждый отзыв основан на реальном опыте работы с нашей компанией и отражает качество предоставляемых услуг.
            </p>

            <div class="reviews-grid">
                <div class="review-item">
                    <div class="review-header">
                        <div class="review-avatar">
                            <img src="img/avatar1.png" alt="Андрей Миронов">
                        </div>
                        <h3 class="review-name">
                            <span>Андрей</span>
                            <span>Миронов</span>
                        </h3>
                    </div>
                    <p class="review-text">Отличная компания! Помогли с оформлением всех документов для работы в Великобритании. Процесс прошел быстро и без проблем. Рекомендую всем, кто хочет легально работать за границей.</p>
                </div>

                <div class="review-item">
                    <div class="review-header">
                        <div class="review-avatar">
                            <img src="img/avatar2.png" alt="Сергей Игоревич">
                        </div>
                        <h3 class="review-name">
                            <span>Сергей</span>
                            <span>Игоревич</span>
                        </h3>
                    </div>
                    <p class="review-text">Очень доволен сотрудничеством! Специалисты компании профессионально подошли к решению моих вопросов. Все документы оформили быстро, работу нашли хорошую.</p>
                </div>

                <div class="review-item">
                    <div class="review-header">
                        <div class="review-avatar">
                            <img src="img/avatar3.png" alt="Исламиддин Джалилшоевич">
                        </div>
                        <h3 class="review-name">
                            <span>Исламиддин</span>
                            <span>Джалилшоевич</span>
                        </h3>
                    </div>
                    <p class="review-text">Благодарю за качественную работу! Помогли с трудоустройством в Великобритании. Все прошло честно и прозрачно, никаких скрытых платежей.</p>
                </div>

                <div class="review-item">
                    <div class="review-header">
                        <div class="review-avatar">
                            <img src="img/avatar4.png" alt="Игорь Смирнов">
                        </div>
                        <h3 class="review-name">
                            <span>Игорь</span>
                            <span>Смирнов</span>
                        </h3>
                    </div>
                    <p class="review-text">Профессиональный подход к работе, оперативное решение всех вопросов. Помогли найти работу мечты в Лондоне. Спасибо за отличный сервис!</p>
                </div>

                <div class="review-item">
                    <div class="review-header">
                        <div class="review-avatar">
                            <img src="img/avatar5.png" alt="Наталья Иванова">
                        </div>
                        <h3 class="review-name">
                            <span>Наталья</span>
                            <span>Иванова</span>
                        </h3>
                    </div>
                    <p class="review-text">Все оформление прошло в соответствии с обещаниями. Быстро, качественно и без лишних вопросов. Теперь работаю официально в Великобритании.</p>
                </div>

                <div class="review-item">
                    <div class="review-header">
                        <div class="review-avatar">
                            <img src="img/avatar6.png" alt="Фарух Абдурахмонович">
                        </div>
                        <h3 class="review-name">
                            <span>Фарух</span>
                            <span>Абдурахмонович</span>
                        </h3>
                    </div>
                    <p class="review-text">Отличный сервис по трудоустройству. Помогли с визой, документами и поиском работы. Все честно и профессионально. Рекомендую!</p>
                </div>
            </div>
            
            <div class="reviews-gallery">
                <div class="gallery-container">
                    <div class="gallery-track">
                        <div class="gallery-slide">
                            <img src="img/slider2-1.png" alt="Фото отзыв 1">
                        </div>
                        <div class="gallery-slide">
                            <img src="img/slider2-2.png" alt="Фото отзыв 2">
                        </div>
                        <div class="gallery-slide">
                            <img src="img/slider2-3.png" alt="Фото отзыв 3">
                        </div>
                        <div class="gallery-slide">
                            <img src="img/slider2-4.png" alt="Фото отзыв 4">
                        </div>
                    </div>
                    
                    <div class="gallery-controls">
                        <button class="gallery-btn gallery-prev">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M12.5 15L7.5 10L12.5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                        <button class="gallery-btn gallery-next">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M7.5 15L12.5 10L7.5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="contacts" class="contacts-section">
        <div class="contacts-container">
            <div class="contacts-content">
                <div class="contacts-image">
                    <img src="img/contact.png" alt="Работник на стройке">
                </div>
                
                <div class="contacts-form-wrapper">
                    <h2 class="contacts-title">Контакты</h2>
                    <p class="contacts-subtitle">
                        Оставьте заявку, и наш менеджер свяжется<br>
                        с вами в ближайшее время.
                    </p>

                    <form class="contacts-form" id="contactForm" novalidate>
                        <div class="form-group">
                            <label for="name">Ваше имя</label>
                            <input type="text" id="name" name="name" placeholder="Введите ваше имя" required>
                            <span class="form-error" id="name-error"></span>
                        </div>

                        <div class="form-group form-group-phone">
                            <label for="phone">Номер телефона</label>
                            <input type="tel" id="phone" name="phone" required>
                            <span class="form-error" id="phone-error"></span>
                        </div>

                        <div class="form-group">
                            <label for="email">E-mail</label>
                            <input type="email" id="email" name="email" placeholder="example@mail.com" required>
                            <span class="form-error" id="email-error"></span>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary btn-submit">Отправить</button>
                        </div>
                    </form>
                </div>
            </div>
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
                <a href="#main" class="footer-link">Главная</a>
                <a href="#why-do-them-trust" class="footer-link">О нас</a>
                <a href="#registration-process" class="footer-link">Гарантии</a>
                <a href="#reviews" class="footer-link">Отзывы</a>
                <a href="#contacts" class="footer-link">Контакты</a>
            </nav>
            
            <div class="footer-social">
<!--                <a href="#" class="social-link ">-->
<!--                    <svg width="65" height="65" viewBox="0 0 65 65" fill="none" xmlns="http://www.w3.org/2000/svg">-->
<!--                        <path d="M32.0625 0C14.364 0 0 14.364 0 32.0625C0 49.761 14.364 64.125 32.0625 64.125C49.761 64.125 64.125 49.761 64.125 32.0625C64.125 14.364 49.761 0 32.0625 0ZM46.9395 21.8025C46.4586 26.8684 44.3745 39.1804 43.3164 44.8554C42.8676 47.2601 41.9698 48.0617 41.1362 48.1579C39.2766 48.3182 37.8658 46.9395 36.0703 45.7532C33.2488 43.8936 31.6457 42.7393 28.9204 40.9438C25.7462 38.8598 27.7982 37.7055 29.6257 35.8459C30.1067 35.3649 38.3147 27.8944 38.475 27.2211C38.4973 27.1191 38.4943 27.0132 38.4664 26.9126C38.4384 26.8121 38.3864 26.7198 38.3147 26.6439C38.1223 26.4836 37.8658 26.5477 37.6414 26.5798C37.3528 26.6439 32.8641 29.6257 24.111 35.5252C22.8285 36.3909 21.6742 36.8398 20.6482 36.8077C19.494 36.7757 17.3137 36.1665 15.6786 35.6214C13.6586 34.9802 12.0876 34.6275 12.2158 33.5053C12.2799 32.9282 13.0815 32.3511 14.5884 31.7419C23.9507 27.6699 30.1708 24.9767 33.2809 23.6942C42.1942 19.9749 44.0218 19.3337 45.2402 19.3337C45.4967 19.3337 46.1059 19.3978 46.4906 19.7184C46.8112 19.9749 46.9074 20.3276 46.9395 20.5841C46.9074 20.7765 46.9716 21.3536 46.9395 21.8025Z" fill="#FFC421"/>-->
<!--                    </svg>-->
<!--                </a>-->
<!--                <a href="#" class="social-link ">-->
<!--                    <svg width="66" height="66" viewBox="0 0 66 66" fill="none" xmlns="http://www.w3.org/2000/svg">-->
<!--                        <path fill-rule="evenodd" clip-rule="evenodd" d="M32.7452 0C50.8289 0 65.489 14.6601 65.489 32.7438C65.489 50.8276 50.8289 65.4877 32.7452 65.4877C27.0797 65.4877 21.7493 64.0469 17.0982 61.5127L2.66046 63.9342C2.3046 63.9936 1.93974 63.9679 1.59574 63.8591C1.25175 63.7503 0.93841 63.5616 0.681377 63.3085C0.424344 63.0553 0.230928 62.7449 0.116966 62.4025C0.00300335 62.0602 -0.0282649 61.6958 0.0257214 61.3391L2.46247 45.2261C0.830075 41.2674 -0.00622879 37.0259 0.00135388 32.7438C0.00135388 14.6601 14.6615 0 32.7452 0ZM20.3878 16.6004C18.149 16.6004 16.2941 18.4888 16.6413 20.822C17.2992 25.196 19.2425 33.2555 25.0237 39.0794C31.0669 45.1682 39.7143 47.7725 44.3959 48.799C46.8205 49.332 48.8887 47.4131 48.8887 45.0464V39.4906C48.8887 39.306 48.8329 39.1257 48.7285 38.9735C48.6241 38.8212 48.4761 38.7042 48.3038 38.6377L42.3338 36.3441C42.1727 36.2825 41.9974 36.2677 41.8282 36.3015L35.8064 37.4772C31.9228 35.4669 29.5713 33.2129 28.161 29.8167L29.2941 23.6791C29.3245 23.5158 29.3097 23.3473 29.2515 23.1918L27.0127 17.1943C26.9477 17.0204 26.8313 16.8704 26.679 16.7643C26.5266 16.6582 26.3455 16.601 26.1599 16.6004H20.3878Z" fill="white"/>-->
<!--                    </svg>-->
<!--                </a>-->
<!--                <a href="#" class="social-link ">-->
<!--                    <svg width="65" height="64" viewBox="0 0 65 64" fill="none" xmlns="http://www.w3.org/2000/svg">-->
<!--                        <path d="M64.125 32.0625C64.125 14.364 49.761 0 32.0625 0C14.364 0 0 14.364 0 32.0625C0 47.5807 11.0295 60.5019 25.65 63.4837V41.6812H19.2375V32.0625H25.65V24.0469C25.65 17.8588 30.6838 12.825 36.8719 12.825H44.8875V22.4438H38.475C36.7116 22.4438 35.2687 23.8866 35.2687 25.65V32.0625H44.8875V41.6812H35.2687V63.9647C51.4603 62.3616 64.125 48.7029 64.125 32.0625Z" fill="white"/>-->
<!--                    </svg>-->
<!--                </a>-->
                
                <a href="#contacts" class="btn btn-primary footer-telegram-btn">Заполнить форму</a>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.8.2/build/js/intlTelInput.min.js"></script>
<script src="js/main1.js"></script>
</body>

</html>
