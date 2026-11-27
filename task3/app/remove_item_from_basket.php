<?php
$id = Cleaner::uint($_GET['id'] ?? 0);
if ($id > 0) {
    Basket::remove($id);
}
header('Location: /basket');
exit;