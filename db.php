<?php
// При первом обращении к классу PHP ищет файл с таким же именем.
spl_autoload_register(function ($class) {
    foreach (['classes', 'models', 'controllers'] as $folder) {
        $file = __DIR__ . "/$folder/$class.php";
        if (file_exists($file)) {
            require $file;
            return;
        }
    }
});

function h($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
