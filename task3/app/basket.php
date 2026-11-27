<p>Вернуться в <a href='/catalog'>каталог</a></p>
<h1>Ваша корзина</h1>

<?php
$items = Eshop::getItemsFromBasket();
$count = 0;
$total = 0;

if (empty($items)): ?>
    <p>Ваша корзина пуста.</p>
<?php else: ?>
    <table>
        <tr>
            <th>N п/п</th>
            <th>Название</th>
            <th>Автор</th>
            <th>Год издания</th>
            <th>Цена, руб.</th>
            <th>Количество</th>
            <th>Удалить</th>
        </tr>
        
        <?php foreach ($items as $book): 
            $total += $book->price * $book->quantity;
        ?>
        <tr>
            <td><?= ++$count ?></td>
            <td><?= htmlspecialchars($book->title) ?></td>
            <td><?= htmlspecialchars($book->author) ?></td>
            <td><?= htmlspecialchars($book->pubyear) ?></td>
            <td><?= htmlspecialchars($book->price) ?></td>
            <td><?= $book->quantity ?></td>
            <td><a href="/remove_item_from_basket?id=<?= $book->id ?>">Удалить</a></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <p>Всего товаров в корзине на сумму: <b><?= $total ?> руб.</b></p>

    <div style="text-align:center">
        <input type="button" value="Оформить заказ!" onclick="location.href='/create_order'" />
    </div>
<?php endif; ?>