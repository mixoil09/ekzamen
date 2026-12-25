<h1><?= $course ? 'Редактировать курс' : 'Новый курс' ?></h1>

<form method="post" action="<?= e($action) ?>">
    <label>Название</label>
    <input type="text" name="title" required
           value="<?= e($course['title'] ?? '') ?>">

    <label>Описание</label>
    <textarea name="description" rows="3"><?= e($course['description'] ?? '') ?></textarea>

    <label>Уровень</label>
    <select name="level_id" required>
        <?php foreach ($levels as $lvl): ?>
            <option value="<?= (int)$lvl['id'] ?>"
                <?= ($course && $course['level_id'] == $lvl['id']) ? 'selected' : '' ?>>
                <?= e($lvl['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Всего уроков</label>
    <input type="number" name="total_lessons" min="1"
           value="<?= (int)($course['total_lessons'] ?? 10) ?>">

    <p style="margin-top:15px;">
        <button class="btn btn-success" type="submit">Сохранить</button>
        <a class="btn" href="/courses/list">Назад</a>
    </p>
</form>