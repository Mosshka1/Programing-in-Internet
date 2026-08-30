<h2>Історія заявок (останні <?= e($historyLimit) ?>)</h2>

<p>
    Фільтр: <a href="/">Показати всі</a> |
    <a href="/?urgency=standard">Звичайна</a> |
    <a href="/?urgency=same_day">Того ж дня</a> |
    <a href="/?urgency=urgent">Термінова</a>
</p>

<table border="1" cellpadding="6">
    <tr>
        <th>Одержувач</th>
        <th>Відстань</th>
        <th>Терміновість</th>
        <th>Дата</th>
        <th>Примітка</th>
        <th>Вартість</th>
    </tr>
    <?php foreach ($history as $row): ?>
        <tr>
            <td><?= e($row['recipient']) ?></td>
            <td><?= e($row['distance']) ?> км</td>
            <td><?= e($row['urgency']) ?></td>
            <td><?= e($row['date']) ?></td>
            <td><?= e($row['note'] ?? '') ?></td>
            <td><?= e($row['cost']) ?> грн</td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>