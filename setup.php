<?php
if (PHP_SAPI !== 'cli') exit;
require __DIR__.'/db.php';
$database = new Database('');
$db = $database->connect();
foreach ([1, 2, 3, 4] as $n) {
    $name = $n === 4 ? "mdk25_web426" : "mdk25_$n";
    $path = $n === 4 ? "/3/web426.sql" : "/$n/schema.sql";
    $db->exec("CREATE DATABASE IF NOT EXISTS $name CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
    $db->exec("USE $name");
    if ($db->query('SHOW TABLES')->fetch()) {
        echo "$name уже содержит таблицы, пропускаю.\n";
        continue;
    }
    $db->exec(file_get_contents(__DIR__.$path));
    echo "$name готова.\n";
}
