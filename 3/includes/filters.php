<?php
// Приводим две схемы к общим именам полей.
$title = $lesson ? 'name' : 'title';
$description = $lesson ? 'text' : 'description';
$image = $lesson ? '(SELECT url FROM images WHERE product_id=p.id ORDER BY id LIMIT 1)' : 'NULL';
$select = "SELECT p.id,p.$title AS title,p.$description AS description,p.price,p.category_id,
           c.$title AS category_title,$image AS photo
           FROM products p LEFT JOIN categories c ON c.id=p.category_id";

// Сохраняем значения из адресной строки для ссылок и формы.
$q = $request->get('q');
$categoryId = max(0,(int)$request->get('category_id'));
$min = $request->get('min_price');
$max = $request->get('max_price');
if (!ctype_digit($min)) $min = '';
if (!ctype_digit($max)) $max = '';
$sort = $request->get('sort');
$pageNumber = max(1, (int) $request->get('p'));
if (!in_array($sort, ['new', 'cheap', 'expensive'])) {
    $sort = 'new';
}
$filters = ['page'=>'catalog','q'=>$q,'category_id'=>$categoryId,'min_price'=>$min,'max_price'=>$max,
            'sort'=>$sort,'p'=>$pageNumber,'source'=>$lesson?'web426':'catalog'];
function linkTo(array $changes=[]): string
{
    global $filters;
    return '?'.h(http_build_query($changes + $filters));
}
$reset = $lesson ? '?source=web426' : 'index.php';
