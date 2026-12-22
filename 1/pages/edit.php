<?php
$name = $product['name'];
$price = $product['price'];
// Если в форме ошибка, оставляем введённые значения.
if ($request->isPost()) {
    $name = $request->post('name');
    $price = $request->post('price');
}
include __DIR__ . '/../includes/form.php';
