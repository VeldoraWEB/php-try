<?php
$id = Cleaner::uint($_GET['id'] ?? 0);
if ($id > 0) {
    Eshop::deleteItemFromCatalog($id);
}
header('Location: /catalog');
exit;