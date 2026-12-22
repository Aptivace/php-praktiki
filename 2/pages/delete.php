<a class="back" href="index.php">← Все товары</a>
<div class="topbar">
    <h1>
        <?= $titles[$page] ?>
    </h1>
</div>
<form class="panel" method="post" enctype="multipart/form-data">
    <?= $token ?>
    <?php if ($photos): ?>
        <div class="images">
            <?php foreach ($photos as $url): ?>
                <div class="image">
                    <?php photo($url,'Фото'); ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <p>Удалить «<?= h($product['name']) ?>» вместе со всеми фото (<?= count($photos) ?>)?</p>
    <div class="panel__buttons">
        <button class="btn btn--red">Удалить</button>
        <a class="btn btn--gray" href="index.php">Отмена</a>
    </div>
</form>
