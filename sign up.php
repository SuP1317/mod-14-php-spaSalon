<?php

require_once 'functions.php';

if (getCurrentUser()) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';
    $birthdate = $_POST['birthdate'] ?? '';
    
  
    if (empty($login) || empty($password) || empty($confirm) || empty($birthdate)) {
        $error = 'Заполните все поля';
    } elseif (strlen($login) < 3) {
        $error = 'Логин минимум 3 символа';
    } elseif (strlen($password) < 6) {
        $error = 'Пароль минимум 6 символов';
    } elseif ($password !== $confirm) {
        $error = 'Пароли не совпадают';
    } elseif (existsUser($login))  { 
        $error = 'Логин уже занят';
    } else {
        if (createUser($login, $password, $birthdate)) {
            $success = 'Регистрация успешна! Теперь войдите.';
        } else {
            $error = 'Ошибка регистрации';
        }
    }
}
?>




<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Регистрация - Satori SPA</title>
    <style>
        body { font-family: Arial; background: #F5F5DC; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .sign-up-box { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 20px rgba(141, 110, 99, 0.2); width: 400px; }
        h2 { text-align: center; color: #8D6E63; margin-bottom: 20px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #D7CCC8; border-radius: 5px; }
        button { width: 100%; padding: 12px; background: #8D6E63; color: white; border: none; border-radius: 5px; cursor: pointer; margin-top: 10px; }
        .error { background: #FFEBEE; color: #C62828; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
        .success { background: #E8F5E9; color: #2E7D32; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
        .links { text-align: center; margin-top: 15px; color: #8D6E63; }
        .links a { color: #8D6E63; text-decoration: none; font-weight: bold; }
        .benefits { background: #FFF8E1; padding: 15px; border-radius: 5px; margin: 15px 0; font-size: 14px; }
    </style>
</head>
<body>
    <div class="sign-up-box">
        <h2>Регистрация в Satori SPA</h2>
        
        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <input type="text" name="login" placeholder="Логин (мин. 3 символа)" required>
            <input type="password" name="password" placeholder="Пароль (мин. 6 символов)" required>
            <input type="password" name="confirm" placeholder="Повторите пароль" required>
            <input type="date" name="birthdate" required max="<?= date('Y-m-d') ?>">
            <small style="color: #8D6E63;">Для скидки в день рождения</small>
            
            <div class="benefits">
                <p><strong>Регистрация даёт:</strong></p>
                <p>• Персональную скидку на 24 часа</p>
                <p>• Скидку 5% в день рождения</p>
                <p>• Онлайн-запись на услуги</p>
            </div>
            
            <button type="submit">Зарегистрироваться</button>
        </form>
        
        <div class="links">
            <p>Уже есть аккаунт? <a href="login.php">Войти</a></p>
            <p><a href="index.php">На главную</a></p>
        </div>
    </div>
</body>
</html>


