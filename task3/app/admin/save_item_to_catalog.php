<?php

$title = Cleaner::str($_POST['title'] ?? '');
$author = Cleaner::str($_POST['author'] ?? '');
$pubyear = Cleaner::uint($_POST['pubyear'] ?? 0);
$price = (float) ($_POST['price'] ?? 0); 

if (!empty($title) && !empty($author) && $pubyear > 0 && $price > 0) {

    $book = new Book($title, $author, $price, $pubyear);

    Eshop::addItemToCatalog($book);
    
    header('Location: /admin/add_item_to_catalog');
    exit;
} else {
    echo "<h1>Ошибка!</h1><p>Пожалуйста, заполните все поля корректно.</p>";
    echo "<a href='/admin/add_item_to_catalog'>Вернуться назад</a>";
}