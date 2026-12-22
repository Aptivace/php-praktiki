<!doctype html>
<html lang="ru">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>
<?= $titles[$page] ?>
</title>
<link rel="stylesheet" href="style.css">
<body>
    <header class="header">
        <div class="header__inner">
            <a class="logo" href="../">Витрина<span>.</span>
        </a>
        <ul class="nav">
            <li>
                <a href="index.php">Товары</a>
            </li>
            <li>
                <a href="?page=create">Добавить товар</a>
            </li>
        </ul>
    </div>
</header>
<main class="container">
