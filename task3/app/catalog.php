<?php
$items = Eshop::getItemsFromCatalog();
$count = 0;
$isAdmin = Eshop::isAdmin(); 
?>

<h1>Каталог товаров</h1>
<p class='admin'><a href='/admin'>админка</a></p>
<p>Товаров в <a href='/basket'>корзине</a>: <?= Basket::getCount() ?></p>

<table>
    <tr>
        <th>N п/п</th>
        <th>Название</th>
        <th>Автор</th>
        <th>Год издания</th>
        <th>Цена, руб.</th>
        <th>В корзину</th>
        <?php if ($isAdmin): ?><th>Удалить (Админ)</th><?php endif; ?>
    </tr>
    
    <?php foreach ($items as $book): ?>
    <tr>
        <td><?= ++$count ?></td>
        <td><?= htmlspecialchars($book->title) ?></td>
        <td><?= htmlspecialchars($book->author) ?></td>
        <td><?= htmlspecialchars($book->pubyear) ?></td>
        <td><?= htmlspecialchars($book->price) ?></td>
        <td><a href="/add_item_to_basket?id=<?= $book->id ?>">В корзину</a></td>
        <?php if ($isAdmin): ?>
            <td><a href="/admin/delete_item?id=<?= $book->id ?>" onclick="return confirm('Удалить книгу?');">Удалить</a></td>
        <?php endif; ?>
    </tr>
    <?php endforeach; ?>
</table>