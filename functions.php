<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();  
}

define('USERS_FILE', 'users.json');
define('BIRTHDAY_DISCOUNT', 5);



function getUsersList() {
    if (!file_exists(USERS_FILE)) {
        file_put_contents(USERS_FILE, json_encode([]));
        return [];
    }
    $data = file_get_contents(USERS_FILE);
    $users = json_decode($data, true);
    return is_array($users) ? $users : [];
}

function saveUsers($users) {
    return file_put_contents(USERS_FILE, json_encode($users, JSON_PRETTY_PRINT));
}

function existsUser($login) {
    $users = getUsersList();
    return isset($users[$login]);
}

function checkPassword($login, $password) {
    $users = getUsersList();
    if (!isset($users[$login])) {
        return false;
    }
    $hashedPassword = $users[$login]['password'];
    return password_verify($password, $hashedPassword);
}



function createUser($login, $password, $birthdate) {
    $users = getUsersList();
    if (existsUser($login)) return false;
    
    $users[$login] = [
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'birthdate' => $birthdate,
        'created' => date('Y-m-d'),
        'last_login' => date('Y-m-d H:i:s'),
        'discount_start' => date('Y-m-d H:i:s')
    ];
    
    saveUsers($users);
    return true;
}

function getCurrentUser() {
    return $_SESSION['user'] ?? null;
}

function getUserInfo($login) {
    $users = getUsersList();
    return $users[$login] ?? null;
}


function updateLoginTime($login) {
    $users = getUsersList();
    if (isset($users[$login])) {
        $users[$login]['last_login'] = date('Y-m-d H:i:s');
        $users[$login]['discount_start'] = date('Y-m-d H:i:s');
        saveUsers($users);
    }
}


function getDiscountTimeLeft() {
    $user = getCurrentUser();
    if (!$user) return ['h' => 0, 'm' => 0, 's' => 0];
    
    $info = getUserInfo($user);
    if (!$info || !isset($info['discount_start'])) return ['h' => 0, 'm' => 0, 's' => 0];
    
    $end = strtotime($info['discount_start']) + 86400;
    $left = $end - time();
    
    if ($left <= 0) return ['h' => 0, 'm' => 0, 's' => 0];
    
    return [
        'h' => floor($left / 3600),
        'm' => floor(($left % 3600) / 60),
        's' => $left % 60
    ];
}

function startDiscountTimer($login) {
    $users = getUsersList();
    if (isset($users[$login])) {
        $users[$login]['discount_start'] = date('Y-m-d H:i:s'); 
        saveUsers($users);
    }
}




function hasDiscount() {
    $time = getDiscountTimeLeft();
    return $time['h'] > 0 || $time['m'] > 0 || $time['s'] > 0;
}

function isBirthdayToday($login) {
    $info = getUserInfo($login);
    if (!$info || !$info['birthdate']) return false;
    return date('m-d') === substr($info['birthdate'], 5);
}

function daysToBirthday($login) {
    $info = getUserInfo($login);
    if (!$info || !$info['birthdate']) return null;
    
    $birth = $info['birthdate'];
    $today = date('Y-m-d');
    $bdayThisYear = date('Y') . substr($birth, 4);
    
    if ($bdayThisYear < $today) {
        $bdayThisYear = (date('Y') + 1) . substr($birth, 4);
    }
    
    return floor((strtotime($bdayThisYear) - strtotime($today)) / 86400);
}
?>


