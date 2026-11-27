<?php
$customer = Cleaner::str($_POST['customer'] ?? '');
$email = Cleaner::str($_POST['email'] ?? '');
$phone = Cleaner::str($_POST['phone'] ?? '');
$address = Cleaner::str($_POST['address'] ?? '');

if (!empty($customer) && !empty($email) && !empty($phone) && !empty($address)) {

    $order = new Order($customer, $email, $phone, $address);
    
    Eshop::saveOrder($order);
    
    header('Location: /catalog');
    exit;
} else {
    echo "<h1>Ошибка!</h1><p>Заполните все поля.</p><a href='/create_order'>Назад</a>";
}