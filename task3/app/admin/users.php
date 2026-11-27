<h1>Управление пользователями</h1>
<p><a href='/admin'>Назад в админку</a></p>

<table>
    <tr>
        <th>ID</th>
        <th>Логин</th>
        <th>Email</th>
        <th>Дата регистрации</th>
        <th>Действие</th>
    </tr>
    <?php 
    $users = Eshop::getAllUsers();
    foreach ($users as $user): 
    ?>
    <tr>
        <td><?= $user->id ?></td>
        <td><?= htmlspecialchars($user->login) ?></td>
        <td><?= htmlspecialchars($user->email) ?></td>
        <td><?= htmlspecialchars($user->created) ?></td>
        <td>
            <?php if ($_SESSION['admin'] !== $user->login): // запретил удалять самого себя xd ?>
                <a href="/admin/delete_user?id=<?= $user->id ?>" onclick="return confirm('Удалить пользователя?');">Удалить</a>
            <?php else: ?>
                <span style="color: gray;">(Это вы)</span>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>