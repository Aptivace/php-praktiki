<?php
require __DIR__ . '/Monster.php';

// PHP вызывает reward() у того объекта, который сюда передали.
function victory(Monster $monster): void
{
    echo "<p>Получено {$monster->reward()} опыта</p>";
}

function takeOff(Flyable $object): void
{
    $object->rise(50);
    echo " Высота — {$object->altitude()} м. ";
}

$zombie = new Zombie('Зомби', 4, 30, 2);
$dragon = new Dragon('Дракон Аргон', 20, 200, '#ff5017');
$slime = new Slime('Слизень', 1, 10, 160);
$bat = new Bat('Летучая мышь', 2, 15);
$balloon = new Balloon();
$slime->shrink();
$zombie->takeDamage(5);
?>
<!doctype html>
<html lang="ru">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Монстры в игре</title>
<link rel="stylesheet" href="../style.css">
<a href="../">← Все практики</a>
<h1>05 / Монстры в игре</h1>
<small>Вариант 25</small>
<p>
<?= $zombie->groan() ?> Получив 5 урона, он сохранил 25 здоровья.
<?= $dragon->breathe() ?> Слизень уменьшился со 160 до 80 пикселей.</p>
<h2>Награды за победу</h2>
<div class="grid">
<?php foreach ([$zombie, $dragon, $slime, $bat] as $monster): ?>
<div>
<?php
    $monster->show();
    victory($monster);
 ?>
</div>
<?php endforeach ?>
</div>
<h2>Бестиарий</h2>
<?php $dragon->describe(); ?>
<h2>Полёт</h2>
<section>
<p>Дракон. <?php
for ($i = 0; $i < 3; $i++) {
    takeOff($dragon);
}
 ?>
</p>
<p>Летучая мышь. <?php takeOff($bat); ?>
</p>
<p>Воздушный шар. <?php takeOff($balloon); ?>
</p>
</section>
<details>
<summary>Проверка ограничений PHP</summary>
<?php
try {
    $zombie->strength = 50;
} catch (Error $e) {
    echo '<p>'.$e->getMessage().'</p>';
}

try {
    new Monster('Тест', 1, 1);
} catch (Error $e) {
    echo '<p>'.$e->getMessage().'</p>';
}

try {
    takeOff($zombie);
} catch (TypeError $e) {
    echo '<p>'.htmlspecialchars(explode(', called in', $e->getMessage())[0]).'</p>';
}

?>
<p>Если убрать метод <code>Bat::reward()</code>, PHP остановится при объявлении класса. Для проверки в отдельном процессе запусти <code>php 5/check.php</code>.</p>
</details>

</html>
