<h2><?= e($client['full_name']) ?></h2>
<p>Телефон: <strong><?= e($client['phone']) ?></strong></p>
<p class="actions">
    <a href="/client/edit/<?= e($client['id']) ?>" class="btn">Изменить</a>
    <a href="/client/list" class="btn btn-gray">К списку</a>
</p>

<h3>Оформить абонемент</h3>
<form method="post" action="/membership/create" class="card-form">
    <?= csrf_field() ?>
    <input type="hidden" name="client_id" value="<?= e($client['id']) ?>">

    <label for="plan">Вид абонемента</label>
    <select name="plan" id="plan">
        <?php foreach (MEMBERSHIP_PLANS as $code => [$label, $days, $price]): ?>
            <option value="<?= e($code) ?>"><?= e($label) ?> - <?= e($days) ?> дн., <?= e(money($price)) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="start_date">Дата начала</label>
    <input type="date" name="start_date" id="start_date" min="<?= e(date('Y-m-d')) ?>" value="<?= e(date('Y-m-d')) ?>" required>
    <div class="form-actions"><button type="submit" class="btn btn-success">Оформить</button></div>
</form>

<h3>Абонементы клиента</h3>
<?php if (!$memberships): ?>
    <p>Абонементов пока нет.</p>
<?php else: ?>
    <table>
        <thead><tr><th>Вид</th><th>С</th><th>По</th><th>Цена</th><th>Статус</th><th>Осталось дней</th></tr></thead>
        <tbody>
        <?php foreach ($memberships as $m): ?>
            <tr>
                <td><?= e($m['plan_label']) ?></td>
                <td><?= e($m['start_date']) ?></td>
                <td><?= e($m['end_date']) ?></td>
                <td><?= e(money($m['price'])) ?></td>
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
