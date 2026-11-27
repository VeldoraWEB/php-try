<?php
$id = Cleaner::uint($_GET['id'] ?? 0);
if ($id > 0) {
    Basket::add($id);
}
header('Location: /catalog');
exit;