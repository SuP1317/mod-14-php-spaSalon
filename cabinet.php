<?php
require_once 'functions.php';

$user = getCurrentUser();
if (!$user) {
    header('Location: login.php');
    exit;
}

$info = getUserInfo($user);
$timeLeft = getDiscountTimeLeft();
$daysToBday = daysToBirthday($user);
$isBday = isBirthdayToday($user);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Кабинет - Satori SPA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <h1>Личный кабинет</h1>
        <p>Добро пожаловать, <?= htmlspecialchars($user) ?>! | <a href="index.php" style="color: #FFECB3;">На главную</a></p>
    </div>
    
    <div class="container">
        <!-- Персональная скидка -->
        <?php if (hasDiscount()): ?>
        <div class="card">
            <h3>🎁 Ваша персональная скидка</h3>
            <div style="background: #FFF8E1; padding: 15px; border-radius: 5px;">
                <p>Скидка действует еще:</p>
                <div class="timer-big" id="timer">
                    <?= $timeLeft['h'] ?>:<?= $timeLeft['m'] ?>:<?= $timeLeft['s'] ?>
                </div>
                <p>Запишитесь на любую услугу со скидкой!</p>
            </div>
        </div>
        <?php endif; ?>

        <!-- День рождения -->
        <div class="card">
            <h3>🎂 День рождения</h3>
            <?php if ($isBday): ?>
                <div style="background: #FFECB3; padding: 20px; border-radius: 5px; text-align: center;">
                    <h2>С Днем Рождения! 🎉</h2>
                    <p>Сегодня для вас скидка 5% на все услуги!</p>
                </div>
            <?php elseif ($daysToBday !== null): ?>
                <div class="info-line">
                    <p>До вашего дня рождения: <strong><?= $daysToBday ?> дней</strong></p>
                    <p>В день рождения получите скидку 5%</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Информация -->
        <div class="card">
            <h3>📋 Ваши данные</h3>
            <div class="info-line"><strong>Логин:</strong> <?= htmlspecialchars($user) ?></div>
            <div class="info-line"><strong>Дата рождения:</strong> <?= $info && $info['birthdate'] ? date('d.m.Y', strtotime($info['birthdate'])) : 'Не указана' ?></div>
            <div class="info-line"><strong>Дата регистрации:</strong> <?= $info ? date('d.m.Y', strtotime($info['created'])) : '' ?></div>
        </div>

        <!-- Запись -->
        <div class="card">
            <h3>📅 Запись на услугу</h3>
            <div style="margin: 15px 0;">
                <select style="width: 100%; padding: 10px; margin: 10px 0;">
                    <option>Массаж - 3000₽</option>
                    <option>SPA для лица - 4000₽</option>
                    <option>Ароматерапия - 2500₽</option>
                    <option>Сауна - 2000₽</option>
                </select>
                <input type="date" style="width: 100%; padding: 10px; margin: 10px 0;" min="<?= date('Y-m-d') ?>">
                <button class="btn" onclick="alert('Запись отправлена! Мы перезвоним.')">Записаться</button>
            </div>
        </div>

        <!-- Выход -->
        <div class="card" style="text-align: center;">
            <a href="logout.php" class="btn logout-btn">Выйти из аккаунта</a>
        </div>
    </div>

    <script>
        <?php if (hasDiscount()): ?>
        let h = <?= $timeLeft['h'] ?>, m = <?= $timeLeft['m'] ?>, s = <?= $timeLeft['s'] ?>;
        function updateTimer() {
            if (s > 0) s--; else if (m > 0) { m--; s = 59; } else if (h > 0) { h--; m = 59; s = 59; }
            else { location.reload(); return; }
            document.getElementById('timer').textContent = h + ':' + (m<10?'0':'') + m + ':' + (s<10?'0':'') + s;
            setTimeout(updateTimer, 1000);
        }
        updateTimer();
        <?php endif; ?>
    </script>
</body>
</html>
