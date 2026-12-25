<h2>Клиенты</h2>

<form method="get" action="/client/list" class="filters">
    <div>
        <label for="status">Статус</label>
        <select name="status" id="status">
            <option value="">Все клиенты</option>
            <?php foreach (Client::STATUSES as $key => $label): ?>
                <option value="<?= e($key) ?>" <?= $status === $key ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <button type="submit" class="btn">Применить</button>
        <a href="/client/list?status=active" class="btn btn-gray">Только активные</a>
        <a href="/client/list" class="btn btn-gray">Сбросить</a>
    </div>
</form>

<?php if ($recent): ?>
    <p class="recent">Недавно просмотрено:
        <?php foreach ($recent as $rid => $rtitle): ?>
            <a href="/client/show/<?= e($rid) ?>"><?= e($rtitle) ?></a>
        <?php endforeach; ?>
    </p>
<?php endif; ?>

<?php if (!$clients): ?>
    <p>Клиентов не найдено.</p>
<?php else: ?>
    <table>
        <thead><tr><th>ФИО</th><th>Телефон</th><th>Абонементов</th><th>Действует до</th><th>Осталось дней</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($clients as $c): ?>
            <tr>
                <td><a href="/client/show/<?= e($c['id']) ?>"><?= e($c['full_name']) ?></a></td>
                <td><?= e($c['phone']) ?></td>
                <td><?= e($c['memberships_count']) ?></td>
                <td>
                    <?php if ($c['active']): ?><?= e($c['active_end']) ?>
                    <?php elseif ($c['last_end'] !== null): ?><span class="badge b-red">закончился <?= e($c['last_end']) ?></span>
                    <?php else: ?><span class="badge">нет абонемента</span><?php endif; ?>
                </td>
                <td>
                    <?php if ($c['active']): ?>
                        <span class="badge <?= $c['expiring'] ? 'b-orange' : 'b-green' ?>"><?= e($c['days_left']) ?></span>
                        <?= $c['expiring'] ? '<small>скоро закончится</small>' : '' ?>
                    <?php else: ?>—<?php endif; ?>
                </td>
                <td><a href="/client/edit/<?= e($c['id']) ?>" class="btn btn-small">Изменить</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
