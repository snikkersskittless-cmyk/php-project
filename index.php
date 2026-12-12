
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мій PHP-проєкт</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <h1>Мій PHP-проєкт</h1>

        <?php
            echo "<p>Вітаю! Це мій навчальний PHP-сайт.</p>";
            echo "<p>Сьогодні: " . date("d.m.Y") . "</p>";
        ?>

        <h2>Про проєкт</h2>

        <p>
            Цей сайт створений для виконання
            індивідуального завдання №6.
        </p>

        <h2>Використані технології</h2>

        <ul>
            <li>PHP</li>
            <li>HTML</li>
            <li>CSS</li>
            <li>GitHub</li>
        </ul>
    </div>

</body>
</html>
