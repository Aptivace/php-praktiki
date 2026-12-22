<?php
$items = $productModel->all();
// Группируем фото по номеру товара, чтобы не делать запрос в каждой карточке.
$images = [];
foreach ($productModel->allImages() as $row) {
    $images[$row['product_id']][] = $row['url'];
}
?>
<div class="topbar">
    <h1>Товары</h1>
    <a class="btn" href="?page=create">+ Добавить товар</a>
</div>
<?php if (!$items): ?>
    <div class="empty">Товаров пока нет.</div>
<?php endif; ?>
<div class="grid">
    <?php foreach ($items as $item):
    $id = $item['id'];
    $photos = $images[$id] ?? [];
    $link = '?page=product&id='.$id; ?>
    <article class="card">
        <a class="card__photo" href="<?= $link ?>">
            <?php photo($photos[0]??null,$item['name']); ?>
        </a>
        <?php if (count($photos)>1): ?>
            <div class="card__thumbs">
                <?php foreach ($photos as $url) photo($url,''); ?>
            </div>
        <?php endif; ?>
        <div class="card__body">
            <h2 class="card__name">
                <a href="<?= $link ?>">
                    <?= h($item['name']) ?>
                </a>
            </h2>
            <div class="card__price">
                <?= price($item['price']) ?>
            </div>
        </div>
        <div class="card__actions">
            <a href="?page=edit&id=<?= $id ?>">Изменить</a>
            <a class="del" href="?page=delete&id=<?= $id ?>">Удалить</a>
        </div>
    </article>
<?php endforeach; ?>
</div>
