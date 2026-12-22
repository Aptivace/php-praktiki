<?php
require_once __DIR__ . '/db.php';
session_start();
$request = new Request();
$page = $request->get('page') ?: 'products';
$id = (int) $request->get('id');
$errors = [];

// Сравниваем скрытое поле формы с токеном из текущей сессии.
if (!isset($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(24));
}
if ($request->isPost() && !hash_equals($_SESSION['token'], $request->post('token'))) {
    http_response_code(403);
    exit('Форма устарела. Обновите страницу. Большую группу фото отправьте частями.');
}
$token = '<input type="hidden" name="token" value="' . $_SESSION['token'] . '">';

function missing()
{
    http_response_code(404);
    exit('Страница не найдена. <a href="index.php">К товарам</a>');
}

function price($amount)
{
    $digits = 0;
    if ((float)$amount != (int)$amount) {
        $digits = 2;
    }
    return number_format($amount, $digits, ',', ' ') . ' ₽';
}
