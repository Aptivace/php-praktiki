<div class="grid">
    <?php
    $items = $productModel->all();
    if (empty($items)) {
        echo 'Товаров пока нет.';
    }
    ?>
    <?php foreach ($items as $item): ?>
        <div class="item">
            <div class="item__body">
                <h2 class="item__name">
                    <?= h($item['name']) ?>
                </h2>
                <div class="item__price">
                    <?= price($item['price']) ?>
                </div>
            </div>
            <div class="item__actions">
                <a href="?page=edit&id=<?= $item['id'] ?>">Изменить</a>
                <a class="del" href="?page=delete&id=<?= $item['id'] ?>">Удалить</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>
