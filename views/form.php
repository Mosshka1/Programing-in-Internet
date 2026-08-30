<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Кур'єрське доставлення документів</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<h1>Замовлення кур'єрської доставки документів</h1>

<form method="post" action="/">
    <label>
        Одержувач
        <input name="recipient" value="<?= e($old['recipient']) ?>">
    </label>
    <?php if (isset($errors['recipient'])): ?>
        <p class="error"><?= e($errors['recipient']) ?></p>
    <?php endif; ?>

    <label>
        Відстань (км, 1–80)
        <input name="distance" type="number" min="1" max="80" value="<?= e($old['distance']) ?>">
    </label>
    <?php if (isset($errors['distance'])): ?>
        <p class="error"><?= e($errors['distance']) ?></p>
    <?php endif; ?>

    <label>
        Терміновість
        <select name="urgency">
            <option value="">— оберіть —</option>
            <option value="standard" <?= $old['urgency'] === 'standard' ? 'selected' : '' ?>>Звичайна</option>
            <option value="same_day" <?= $old['urgency'] === 'same_day' ? 'selected' : '' ?>>Того ж дня</option>
            <option value="urgent" <?= $old['urgency'] === 'urgent' ? 'selected' : '' ?>>Термінова</option>
        </select>
    </label>
    <?php if (isset($errors['urgency'])): ?>
        <p class="error"><?= e($errors['urgency']) ?></p>
    <?php endif; ?>

    <label>
        Дата
        <input name="date" type="date" value="<?= e($old['date']) ?>">
    </label>
    <?php if (isset($errors['date'])): ?>
        <p class="error"><?= e($errors['date']) ?></p>
    <?php endif; ?>

    <label>
        Примітка (необов'язково)
        <textarea name="note"><?= e($old['note']) ?></textarea>
    </label>

    <button type="submit">Оформити заявку</button>
</form>