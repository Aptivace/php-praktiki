<?php
require __DIR__ . '/../common.php';

$database = new Database('mdk25_1');
$connect = $database->connect();
$userModel = new User($connect);
$userController = new UserController($userModel, $request);
$productModel = new Product($connect);
$productController = new ProductController($productModel, $request);

$titles = [
    'products' => 'Товары',
    'profile' => 'Профиль',
    'create' => 'Новый товар',
    'edit' => 'Изменить товар',
    'delete' => 'Удаление товара',
    'login' => 'Вход',
    'register' => 'Регистрация'
];

include __DIR__ . '/includes/session.php';
if (!isset($titles[$page])) {
    missing();
}

// Сначала обрабатываем форму, чтобы можно было сделать перенаправление до вывода HTML.
if ($page == 'edit' || $page == 'delete') {
    $product = $productModel->find($id);
    if (!$product) {
        missing();
    }
}

if ($request->isPost()) {
    if ($page == 'create') {
        $errors = $productController->create();
    } elseif ($page == 'edit') {
        $errors = $productController->update($id);
    } elseif ($page == 'delete') {
        $productController->delete($id);
    } elseif ($page == 'register') {
        $errors = $userController->register();
    } elseif ($page == 'login') {
        $errors = $userController->login();
    }
}

include __DIR__ . '/includes/header.php';
include __DIR__ . "/pages/$page.php";
include __DIR__ . '/includes/footer.php';
