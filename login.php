<?php
require_once 'functions.php';

if (getCurrentUser()) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($login) || empty($password)) {
        $error = 'Заполните все поля';
    } elseif (!existsUser($login)) {  
        $error = 'Пользователь не найден';
    } elseif (!checkPassword($login, $password)) {
        $error = 'Неверный пароль';
    } else {
        $_SESSION['user'] = $login;
        updateLoginTime($login);  
        header('Location: index.php');
        exit;
    }
}



?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Вход - Satori SPA</title>
    <style>
        body { font-family: Arial; background: #F5F5DC; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .login-box { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 20px rgba(141, 110, 99, 0.2); width: 350px; }
        h2 { text-align: center; color: #8D6E63; margin-bottom: 20px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #D7CCC8; border-radius: 5px; }
        button { width: 100%; padding: 12px; background: #8D6E63; color: white; border: none; border-radius: 5px; cursor: pointer; margin-top: 10px; }
        .error { background: #FFEBEE; color: #C62828; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
        .links { text-align: center; margin-top: 15px; color: #8D6E63; }
        .links a { color: #8D6E63; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Вход в Satori SPA</h2>
        
        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <input type="text" name="login" placeholder="Логин" required>
            <input type="password" name="password" placeholder="Пароль" required>
            <button type="submit">Войти</button>
        </form>
        
        <div class="links">
            <p>Нет аккаунта? <a href="sign up.php">Зарегистрироваться</a></p>
            <p><a href="index.php">На главную</a></p>
        </div>
    </div>
</body>
</html>