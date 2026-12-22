<?php
require __DIR__ . '/Printer.php';

// Три способа вызвать один конструктор.
$canon = new Printer('Canon', 10, 20);
$epson = new Printer('Epson', 100);
$hp = new Printer('HP');
$printers = [$canon, $epson, $hp];

function step(Printer $printer, $action, $result)
{
    echo "<li>$action — $result <small>{$printer->status()}</small></li>";
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Принтер</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<a href="../">← Все практики</a>
<h1>04 / Принтер</h1>
<small>Вариант 25</small>
<?php foreach ($printers as $printer): ?>
    <p><?= $printer->describe() ?></p>
<?php endforeach; ?>

<h2>Проверка Canon</h2>
<section>
    <ol>
        <?php
        // Сначала вызывается метод принтера, затем step выводит результат.
        step($canon, 'Печать 15 страниц', $canon->printPages(15));
        step($canon, 'Добавить 200 листов', $canon->addPaper(200));
        step($canon, 'Добавить 50 листов', $canon->addPaper(50));
        step($canon, 'Печать 15 страниц', $canon->printPages(15));
        step($canon, 'Печать 10 страниц', $canon->printPages(10));
        step($canon, 'Печать 0 страниц', $canon->printPages(0));
        step($canon, 'Заменить картридж', $canon->replaceCartridge());
        step($canon, 'Печать 10 страниц', $canon->printPages(10));
        ?>
    </ol>
</section>
<h2>Итог</h2>
<p>Для сравнения на Epson напечатали 95 страниц, а HP оставили с пустым лотком.</p>
<div class="grid">
    <?php
    $epson->printPages(95);
    foreach ($printers as $printer) {
        $printer->show();
    }
    // $canon->ink = 50; // Ошибка доступа к private-свойству Printer::$ink.
    ?>
</div>
</body>
</html>
