<?php
$login = Cleaner::str($_POST['login'] ?? '');
$password = $_POST['password'] ?? '';
$email = Cleaner::str($_POST['email'] ?? '');

if (!empty($login) && !empty($password) && !empty($email)) {

    $hashedPassword = Eshop::createHash($password);

    $user = new User($login, $hashedPassword, $email);
    
    try {
        Eshop::userAdd($user);
        header('Location: /admin');
        exit;
    } catch (PDOException $e) {
        echo "<h1>Ошибка!</h1><p>Пользователь с таким логином уже существует.</p><a href='/admin/create_user'>Назад</a>";
    }
} else {
    echo "<h1>Ошибка!</h1><p>Заполните все поля.</p><a href='/admin/create_user'>Назад</a>";
}