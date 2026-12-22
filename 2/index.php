<?php
require __DIR__ . '/../common.php';
require __DIR__ . '/files.php';

$database = new Database('mdk25_2');
$connect = $database->connect();
$productModel = new ImageProduct($connect);
$productController = new ImageController($productModel, $request);

$titles = [
    'products' => 'Товары',
    'create' => 'Новый товар',
    'edit' => 'Изменить товар',
    'delete' => 'Удаление товара',
    'product' => 'Карточка товара'
];

if (!isset($titles[$page])) {
    missing();
}

$photos = [];
if (in_array($page, ['product', 'edit', 'delete'])) {
    $product = $productModel->find($id);
    if (!$product) {
        missing();
    }
    $photos = $productModel->findImages($id);
}

if ($request->isPost()) {
    if ($page == 'create') {
        $errors = $productController->save(0);
    } elseif ($page == 'edit') {
        $errors = $productController->save($id);
    } elseif ($page == 'delete') {
        $productController->delete($id);
    }
}

include __DIR__ . '/includes/header.php';
include __DIR__ . "/pages/$page.php";
include __DIR__ . '/includes/footer.php';
