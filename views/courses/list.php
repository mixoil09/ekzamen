<h1>Каталог курсов</h1>

<form method="get" action="/courses/list" style="margin-bottom:15px;">
    <label>Уровень:</label>
    <select name="level" onchange="this.form.submit()">
        <option value="">Все уровни</option>
        <?php foreach ($levels as $lvl): ?>
            <option value="<?= e($lvl['name']) ?>"
                <?= $selectedLevel === $lvl['name'] ? 'selected' : '' ?>>
                <?= e($lvl['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
</form>

<table>
    <thead>
    <tr>
        <th>ID</th>
        <th>Название</th>
        <th>Уровень</th>
        <th>Студентов</th>
        <th>Средний прогресс, %</th>
        <th>Действия</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($courses as $c): ?>
        <tr>
            <td><?= (int)$c['id'] ?></td>
            <td><?= e($c['title']) ?></td>
            <td><?= e($c['level_name']) ?></td>
            <td><?= (int)$c['students_count'] ?></td>
            <td><?= e((string)$c['avg_progress']) ?>%</td>
            <td>
                <a class="btn" href="/courses/edit/<?= (int)$c['id'] ?>">Редактировать</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<p style="margin-top:15px;">
    <a class="btn btn-success" href="/courses/create">+ Добавить курс</a>
</p>

<?php if (!empty($viewed)): ?>
    <h3>Недавно просмотренные (сессия):</h3>
    <p>ID: <?= implode(', ', array_map('intval', $viewed)) ?></p>
<?php endif; ?>