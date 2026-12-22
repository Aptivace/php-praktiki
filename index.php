<!doctype html><html lang="ru"><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Практические работы по PHP</title><link rel="stylesheet" href="style.css">
<main><small>WEB426 / Разработка веб-приложений</small>
<h1>Практические работы по PHP</h1>
<?php
$tasks = [
    1=>['Склад','Регистрация, вход, профиль и управление товарами'],
    2=>['Витрина','Загрузка фотографий и галерея товара'],
    3=>['Каталог','Поиск, фильтры, сортировка и страницы'],
    4=>['Принтер','Вариант 25 · Инкапсуляция, методы и счётчики'],
    5=>['Монстры в игре','Вариант 25 · Наследование, полиморфизм и интерфейсы'],
];
foreach ($tasks as $n=>[$title,$description]): ?>
<a href="<?= $n ?>/" class="card"><strong>0<?= $n ?> / <?= $title ?></strong><br><small><?= $description ?></small></a>
<?php endforeach ?>
</main></html>
