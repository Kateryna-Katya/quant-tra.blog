<?php

$fullDomain = strtolower($_SERVER['HTTP_HOST'] ?? '');
$fullDomain = explode(':', $fullDomain)[0];

$parts = explode('.', $fullDomain);
$domainSlug = count($parts) >= 2
        ? $parts[count($parts) - 2]
        : $fullDomain;

$domainTitle = ucwords(str_replace('-', ' ', $domainSlug));

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $domainTitle ?> — Инновационная разработка AI-ботов</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect x='8' y='8' width='16' height='16' rx='4' transform='rotate(45 16 16)' fill='%230062ff'/%3E%3Ccircle cx='16' cy='16' r='3' fill='%2300f2ff'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="header" id="header">
        <div class="container">
            <nav class="nav">
                <a href="./#hero" class="logo">
                    <span class="logo__dot"></span>
                    <span class="logo__text"><?= $domainTitle ?></span>
                </a>
                
                <ul class="menu">
                    <li class="menu__item"><a href="./#hero" class="menu__link">Главная</a></li>
                    <li class="menu__item"><a href="./#tech" class="menu__link">Технологии</a></li>
                    <li class="menu__item"><a href="./#cases" class="menu__link">Кейсы</a></li>
                    <li class="menu__item"><a href="./#process" class="menu__link">Процесс</a></li>
                    <li class="menu__item"><a href="./#blog" class="menu__link">Блог</a></li>
                </ul>

                <div class="header__actions">
                    <a href="./#contact" class="btn btn--primary">Связаться</a>
                    <button class="burger" id="burger">
                        <span></span>
                    </button>
                </div>
            </nav>
        </div>
    </header>

    <main class="legal-page">
    <section class="pages">
        <div class="container">
            <span class="section-tag" data-aos="fade-right">Privacy & Security</span>
            <h1 data-aos="fade-up">Политика обработки персональных данных</h1>

            <div class="legal-content" data-aos="fade-up" data-aos-delay="100">
                <div class="policy-intro">
                    <h2>1. Общие положения</h2>
                    <p>
                        Настоящая политика (далее — «Политика») определяет порядок и условия обработки персональных
                        данных, предпринимаемые командой платформы <strong><?= $domainTitle ?></strong> (далее — «Оператор»), 
                        расположенной в Великобритании, и устанавливает меры по обеспечению безопасности этих данных.
                    </p>
                    <p>
                        1.1. Важнейшей целью Оператора является соблюдение прав и свобод человека при обработке его данных, 
                        включая защиту прав на неприкосновенность частной жизни и профессиональную тайну в сфере разработки AI-решений.
                    </p>
                    <p>
                        1.2. Политика применяется ко всей информации, которую Оператор может получить о посетителях 
                        веб-сайта <strong><?= $fullDomain ?></strong>.
                    </p>
                </div>

                <div class="policy-section">
                    <h2>2. Основные понятия</h2>
                    <ul class="terminology-list">
                        <li>
                            <strong>Веб-сайт</strong> — совокупность графических и информационных материалов, размещенных на <strong><?= $fullDomain ?></strong>.
                        </li>
                        <li><strong>Пользователь</strong> — любое лицо, взаимодействующее с контентом платформы.</li>
                        <li>
                            <strong>Персональные данные</strong> — любая информация, относящаяся к Пользователю (имя, контакты, технические идентификаторы).
                        </li>
                        <li>
                            <strong>Обработка данных</strong> — сбор, систематизация, хранение и использование данных для предоставления экспертной поддержки.
                        </li>
                    </ul>
                </div>

                <div class="policy-section">
                    <h2>3. Данные, которые мы обрабатываем</h2>
                    <div class="data-grid">
                        <div class="data-item">
                            <i class="fas fa-user-shield"></i>
                            <div>
                                <strong>Личные данные:</strong>
                                <span>Имя, Email, контактный номер телефона.</span>
                            </div>
                        </div>
                        <div class="data-item">
                            <i class="fas fa-microchip"></i>
                            <div>
                                <strong>Технические данные:</strong>
                                <span>Cookies, IP-адрес, тип браузера, данные об устройстве.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="policy-section">
                    <h2>4. Цели обработки данных</h2>
                    <ul class="legal-list">
                        <li>Установление обратной связи и консультации по разработке ботов.</li>
                        <li>Предоставление доступа к AI-инструментам для реальных задач.</li>
                        <li>Анализ эффективности методологий и стратегий роста проекта.</li>
                        <li>Информирование о новых решениях, которые меняют правила игры.</li>
                    </ul>
                </div>

                <div class="policy-section">
                    <h2>5. Правовые основания</h2>
                    <p>
                        Оператор обрабатывает данные только в случае их заполнения Пользователем через формы на сайте или 
                        если использование файлов cookie разрешено в настройках вашего браузера. Продолжая использовать платформу 
                        <strong><?= $domainTitle ?></strong>, вы выражаете свое согласие.
                    </p>
                </div>

                <div class="policy-section contact-footer-policy">
                    <h2>6. Вопросы и отзывы</h2>
                    <p>Для запроса на удаление данных или уточнения деталей политики, напишите нам:</p>
                    <div class="policy-contacts">
                        <a href="mailto:hello@<?= $fullDomain ?>" class="policy-mail">
                            <i class="fas fa-envelope"></i> hello@<?= $fullDomain ?>
                        </a>
                        <address class="policy-address">
                            <i class="fas fa-map-marker-alt"></i> 15 Old Bailey, London, EC4M 7EF, UK
                        </address>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

    <footer class="footer">
        <div class="container">
            <div class="footer__grid">
                <div class="footer__col">
                    <a href="./#hero" class="logo footer__logo">
                        <span class="logo__dot"></span>
                        <span class="logo__text"><?= $domainTitle ?></span>
                    </a>
                    <p class="footer__desc">
                        Переосмыслите подход к развитию через передовую цифровую инфраструктуру и AI-инструменты для реальных задач.
                    </p>

                </div>

                <div class="footer__col">
                    <h4 class="footer__title">Навигация</h4>
                    <ul class="footer__list">
                        <li><a href="./#hero">Главная</a></li>
                        <li><a href="./#tech">Технологии</a></li>
                        <li><a href="./#cases">Проекты</a></li>
                        <li><a href="./#blog">Блог</a></li>
                    </ul>
                </div>

                <div class="footer__col">
                    <h4 class="footer__title">Документы</h4>
                    <ul class="footer__list">
                        <li><a href="./privacy.php">Privacy Policy</a></li>
                        <li><a href="./cookies.php">Cookie Policy</a></li>
                        <li><a href="./terms.php">Terms of Service</a></li>
                        <li><a href="./return.php">Return Policy</a></li>
                        <li><a href="./disclaimer.php">Disclaimer</a></li>
                        <li><a href="./contact.php">Contact Us</a></li>
                        <li><a href="./personal-data-policy.php">Data Policy</a></li>
                    </ul>
                </div>

                <div class="footer__col">
                    <h4 class="footer__title">Контакты</h4>
                    <ul class="footer__contacts">
                        <li>
                            <i class="fas fa-phone-alt"></i>
                            <a href="tel:+442024374325">+44 20 2437 4325</a>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <a href="mailto:team@<?= $fullDomain ?>">team@<?= $fullDomain ?></a>
                        </li>
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <span>15 Old Bailey, London, EC4M 7EF, United Kingdom</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="footer__bottom">
                <p>&copy; 2026 <?= $domainTitle ?>. Все права защищены. Платформа уже доступна в Европе.</p>
            </div>
        </div>
    </footer>
    <div class="mobile-menu" id="mobile-menu">
        <ul class="mobile-menu__list">
            <li><a href="./#hero" class="mobile-menu__link">Главная</a></li>
            <li><a href="./#tech" class="mobile-menu__link">Технологии</a></li>
            <li><a href="./#cases" class="mobile-menu__link">Кейсы</a></li>
            <li><a href="./#process" class="mobile-menu__link">Процесс</a></li>
            <li><a href="./#blog" class="mobile-menu__link">Блог</a></li>
            <li><a href="./#contact" class="mobile-menu__link btn btn--primary">Связаться</a></li>
        </ul>
    </div>
    
    <div class="cookie-popup" id="cookie-popup">
        <div class="cookie-popup__content">
            <p>Этот сайт использует cookies для улучшения работы. Подробнее — в нашей <a href="./cookies.php">Cookie политике</a>.</p>
            <button class="btn btn--primary btn--small" id="cookie-accept">Принять</button>
        </div>
    </div>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script src="script.js"></script>
</body>
</html>