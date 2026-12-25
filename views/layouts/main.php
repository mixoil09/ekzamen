<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Каталог курсов' ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <?php View::partial('partials/header'); ?>

    <main class="container">
        <?= $content ?>
    </main>

    <?php View::partial('partials/footer'); ?>

    <script src="/assets/js/app.js"></script>
</body>
</html>