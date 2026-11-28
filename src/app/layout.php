<!DOCTYPE html>
<html lang="ro">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($pageTitle ?? 'Flower Studio') ?>
    </title>

    <link rel="stylesheet"
          href="/Flower-studio/css/style.css">

</head>

<body>

    <?php require __DIR__ . '/../components/header.php'; ?>

    <?= $content ?? '' ?>

    <?php require __DIR__ . '/../components/footer.php'; ?>

    <script src="/Flower-studio/js/api.js"></script>

    <script src="/Flower-studio/js/script.js"></script>

    <script src="/Flower-studio/js/catalog.js"></script>

</body>

</html>