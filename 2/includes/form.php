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
    <div class="field__error" role="alert">
        <?php foreach ($errors as $error): ?>
            <?= h($error) ?>
            <br>
        <?php endforeach; ?>
    </div>
    <div class="field">
        <label for="name">Название</label>
        <input id="name" name="name" type="text" required value="<?= h($name) ?>">
    </div>
    <div class="field">
        <label for="price">Цена, ₽</label>
        <input id="price" name="price" type="number" step="0.01" min="0" required value="<?= h($price) ?>">
    </div>
    <div class="field">
        <label for="image">Добавить изображения</label>
        <div class="upload">
            <input id="image" type="file" name="image[]" multiple accept=".jpg,.jpeg,.png,.webp">
        </div>
        <div class="field__hint">JPG, PNG или WEBP, до 2 МБ каждый. Новые фото добавятся к текущим.</div>
    </div>
    <div class="panel__buttons">
        <button class="btn">Сохранить</button>
        <a class="btn btn--gray" href="index.php">Отмена</a>
    </div>
</form>
