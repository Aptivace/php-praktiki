<?php
require __DIR__ . '/../db.php';
$request = new Request();
$lesson = $request->get('source') == 'web426';
if ($lesson) {
    $database = new Database('mdk25_web426');
} else {
    $database = new Database('mdk25_3');
}
$connect = $database->connect();
$page = $request->get('page') ?: 'catalog';
if (!in_array($page, ['catalog', 'product'])) {
    http_response_code(404);
    exit('Страница не найдена');
}

include __DIR__ . '/includes/filters.php';
include __DIR__ . '/includes/header.php';
include __DIR__ . "/pages/$page.php";
include __DIR__ . '/includes/footer.php';
