
<?php
require_once 'functions.php';

$user = getCurrentUser();
$timeLeft = getDiscountTimeLeft();
$isBday = $user ? isBirthdayToday($user) : false;
$daysToBday = $user ? daysToBirthday($user) : null;
?>



<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Satori SPA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <div class="container" style="display: flex; justify-content: space-between; align-items: center;">
            <h1>Satori SPA</h1>
            <nav>
                <a href="index.php">Главная</a>
                <?php if ($user): ?>
                    <a href="cabinet.php">Кабинет</a>
                    <a href="logout.php">Выйти</a>
                    <span style="color:#FFECB3;"><?= htmlspecialchars($user) ?></span>
                <?php else: ?>
                    <a href="login.php">Войти</a>
                    <a href="sign up.php">Регистрация</a>
                <?php endif; ?>
            </nav>
        </div>
    </div>

    <div class="container">
        <!-- Персональная инфо-->
        <?php if ($user): ?>
            <?php if (hasDiscount()): ?>
            <div class="alert">
                <strong>🎁 Ваша скидка активна!</strong>
                Осталось: <span id="timer" class="timer"><?= $timeLeft['h'] ?>:<?= $timeLeft['m'] ?>:<?= $timeLeft['s'] ?></span>
            </div>
            <?php endif; ?>
            
            <?php if ($isBday): ?>
            <div class="alert" style="background:#FFECB3; border-color:#FF9800;">
                <strong>🎂 С Днем Рождения!</strong> Ваша скидка 5% на все услуги салона активна сегодня!
            </div>
            <?php elseif ($daysToBday !== null && $daysToBday <= 30): ?>
            <div class="alert">
                До вашего дня рождения: <?= $daysToBday ?> дней. В ДР получите скидку 5% на все услуги салона!
            </div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- Услуги -->
        <h2 style="margin: 30px 0 20px 0;">Наши услуги</h2>
        <div class="services">
                       <div class="card">
                <img src="images/massage.jpg" alt="Массаж">
                <h3>Массаж</h3>
                <p>3000₽ • 60 мин</p>
                <button class="btn" <?= !$user ? 'disabled title="Войдите для записи"' : '' ?>>Записаться</button>
            </div>

            <div class="card">
                <img src="images/relax.jpg" alt="SPA для лица">
                <h3>SPA для лица</h3>             
                <p>4000₽ • 90 мин</p>
                <button class="btn" <?= !$user ? 'disabled title="Войдите для записи"' : '' ?>>Записаться</button>
            </div>
            <div class="card">
                <img src="images/style-salon.jpg" alt="Ароматерапия">
                <h3>Ароматерапия</h3>
                <p>2500₽ • 45 мин</p>
                <button class="btn" <?= !$user ? 'disabled title="Войдите для записи"' : '' ?>>Записаться</button>
            </div>
            <div class="card">
                <img src="images/saunaii.jpg" alt="Сауна">
                <h3>Сауна</h3>
                <p>2000₽ • 120 мин</p>
                <button class="btn" <?= !$user ? 'disabled title="Войдите для записи"' : '' ?>>Записаться</button>
            </div>
        </div>

        <!-- Акции -->
        <h2 style="margin: 40px 0 20px 0;">Акции</h2>
        <div class="services">
            <div class="card">
                <img src="images/firstVisit.jpg" alt="Приветственная скидка">
                <h3>Приветственная скидка</h3>
                <p>10% на первую процедуру</p>
            </div>
            <div class="card">
                <img src="images/couple.jpg" alt="SPA для двоих">
                <h3>SPA для двоих</h3>
                <p>15% скидка для пар</p>
            </div>
            <div class="card">
                <img src="images/morning.jpg" alt="Утренние часы">
                <h3>Утренние часы</h3>
                <p>Спец. цены до 12:00</p>
            </div>
            <div class="card">
                <img src="images/card.jpg" alt="Утренние часы">
                <h3>Подарочные сертификаты</h3>
                <p>При приобретении от 2х сертификатов -скидка 5%</p>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2023 Satori SPA | Москва, ул. Сатори, 8 | +7 (495) 123-45-67</p>
    </footer>

    <script>
        <?php if ($user && hasDiscount()): ?>
        let h = <?= $timeLeft['h'] ?>, m = <?= $timeLeft['m'] ?>, s = <?= $timeLeft['s'] ?>;
        function tick() {
            if (s > 0) s--; else if (m > 0) { m--; s = 59; } else if (h > 0) { h--; m = 59; s = 59; }
            else { location.reload(); return; }
            document.getElementById('timer').textContent = h + ':' + (m<10?'0':'') + m + ':' + (s<10?'0':'') + s;
            setTimeout(tick, 1000);
        }
        tick();
        <?php endif; ?>
    </script>
</body>
</html>