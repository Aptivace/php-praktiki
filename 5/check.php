<?php
// Запускать отдельно, чтобы намеренная ошибка не прерывала страницу.
if (PHP_SAPI !== 'cli') exit;
require __DIR__.'/Monster.php';
class BatWithoutReward extends Monster implements Flyable
{
    use Flight;
    public function rarity(): string { return 'редкий'; }
}
