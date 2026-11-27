<?php
$id = Cleaner::uint($_GET['id'] ?? 0);
if ($id > 0) {
    $users = Eshop::getAllUsers();
    foreach ($users as $u) {
        if ($u->id === $id && $u->login === $_SESSION['admin']) {
            die("<h1>Ошибка!</h1><p>Вы не можете удалить самого себя.</p><a href='/admin/users'>Назад</a>");
        }
    }
    Eshop::userDelete($id);
}
header('Location: /admin/users');
exit;