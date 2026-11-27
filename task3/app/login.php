<?php
$login = Cleaner::str($_POST['login'] ?? '');
$password = $_POST['password'] ?? ''; 

if (!empty($login) && !empty($password)) {
    $user = new User($login, $password, '');
    
    if (Eshop::userCheck($user)) {
        Eshop::logIn($user);
        header('Location: /admin');
        exit;
    } else {
        echo "<h1>Ошибка!</h1><p>Неверный логин или пароль.</p><a href='/enter'>Попробовать снова</a>";
    }
} else {
    header('Location: /enter');
    exit;
}