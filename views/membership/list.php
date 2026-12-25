<h2>Абонементы</h2>
<p>
    <a href="/membership/list?expiring=1" class="btn btn-small btn-gray">Заканчиваются в ближайшие <?= e(EXPIRING_DAYS) ?> дней</a>
    <a href="/membership/list" class="btn btn-small btn-gray">Все</a>
</p>
<?php if (!$memberships): ?>
    <p>Абонементов не найдено.</p>
<?php else: ?>
    <table>
        <thead><tr><th>Клиент</th><th>Вид</th><th>С</th><th>По</th><th>Статус</th><th>Осталось дней</th></tr></thead>
        <tbody>
        <?php foreach ($memberships as $m): ?>
            <tr>
                <td><a href="/client/show/<?= e($m['client_id']) ?>"><?= e($m['full_name']) ?></a></td>
                <td><?= e($m['plan_label']) ?></td>
                <td><?= e($m['start_date']) ?></td>
                <td><?= e($m['end_date']) ?></td>
                <td>
                    <?php if ($m['status'] === 'active'): ?><span class="badge b-green">действует</span>
                    <?php elseif ($m['status'] === 'upcoming'): ?><span class="badge b-blue">ещё не начался</span>
                    <?php else: ?><span class="badge b-red">закончился</span><?php endif; ?>
                </td>
                <td><?= $m['status'] === 'expired' ? '—' : e($m['days_left']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
