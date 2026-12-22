<?php
$selected = (int) $request->get('photo');
if (!isset($photos[$selected])) {
    $selected = 0;
}
?>
<a class="back" href="index.php">← Все товары</a>
<div class="product">
    <div class="gallery">
        <div class="gallery__main">
            <?php photo($photos[$selected]??null,$product['name']); ?>
        </div>
        <div class="gallery__thumbs">
            <?php foreach ($photos as $i=>$url): ?>
                <a class="<?= $i===$selected?'active':'' ?>" href="?page=product&id=<?= $id ?>&photo=<?= $i ?>">
                    <?php photo($url,'Фото '.($i+1)); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
    <div>
        <h1 class="product__name">
            <?= h($product['name']) ?>
        </h1>
        <div class="product__price">
            <?= price($product['price']) ?>
        </div>
        <div class="product__actions">
            <a class="btn" href="?page=edit&id=<?= $id ?>">Изменить</a>
            <a class="btn btn--red" href="?page=delete&id=<?= $id ?>">Удалить</a>
        </div>
    </div>
</div>
