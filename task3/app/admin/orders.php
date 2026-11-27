<h1>Поступившие заказы:</h1>
<a href='/admin'>Назад в админку</a>
<hr>

<?php
$orders = Eshop::getOrders();

if (count(iterator_to_array($orders)) === 0) {
    echo "<p>Заказов пока нет.</p>";
}

foreach ($orders as $order): 
?>
    <h2>Заказ номер: <?= htmlspecialchars($order->order_id) ?></h2>
    <p><b>Заказчик</b>: <?= htmlspecialchars($order->customer) ?></p>
    <p><b>Email</b>: <?= htmlspecialchars($order->email) ?></p>
    <p><b>Телефон</b>: <?= htmlspecialchars($order->phone) ?></p>
    <p><b>Адрес доставки</b>: <?= htmlspecialchars($order->address) ?></p>
    <p><b>Дата размещения заказа</b>: <?= htmlspecialchars($order->created) ?></p>

    <h3>Купленные товары:</h3>
    <table>
        <tr>
            <th>N п/п</th>
            <th>Название</th>
            <th>Автор</th>
            <th>Год издания</th>
            <th>Цена, руб.</th>
            <th>Количество</th>
        </tr>
        <?php 
        $items = Eshop::getOrderedItems($order->order_id);
        $itemCount = 0;
        $total = 0;
        foreach ($items as $item):
            $total += $item['price'] * $item['quantity'];
        ?>
        <tr>
            <td><?= ++$itemCount ?></td>
            <td><?= htmlspecialchars($item['title']) ?></td>
            <td><?= htmlspecialchars($item['author']) ?></td>
            <td><?= htmlspecialchars($item['pubyear']) ?></td>
            <td><?= htmlspecialchars($item['price']) ?></td>
            <td><?= htmlspecialchars($item['quantity']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <p>Всего товаров в заказе на сумму: <b><?= $total ?> руб.</b></p>
    <hr>
<?php endforeach; ?>