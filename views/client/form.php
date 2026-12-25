<h2><?= e($title) ?></h2>
<form method="post" action="<?= e($action) ?>" class="card-form">
    <?= csrf_field() ?>
    <label for="full_name">ФИО</label>
    <input type="text" name="full_name" id="full_name" maxlength="150" required value="<?= e($values['full_name'] ?? '') ?>">
    <?php if (isset($errors['full_name'])): ?><p class="field-error"><?= e($errors['full_name']) ?></p><?php endif; ?>

    <label for="phone">Телефон</label>
    <input type="text" name="phone" id="phone" maxlength="20" required value="<?= e($values['phone'] ?? '') ?>">
    <?php if (isset($errors['phone'])): ?><p class="field-error"><?= e($errors['phone']) ?></p><?php endif; ?>

    <div class="form-actions">
        <button type="submit" class="btn btn-success">Сохранить</button>
        <a href="/client/list" class="btn btn-gray">Отмена</a>
    </div>
</form>
