<form class="panel" method="post">
    <?= $token ?>
    <p style="color:crimson">
        <?php foreach ($errors as $error): ?>
            <?= h($error) ?>
            <br>
        <?php endforeach; ?>
    </p>
    <div class="field">
        <label>Название<input name="name" required value="<?= h($name) ?>">
        </label>
    </div>
    <div class="field">
        <label>Цена, ₽<input name="price" type="number" step="0.01" min="0" required value="<?= h($price) ?>">
        </label>
    </div>
    <div class="panel__buttons">
        <button class="btn">Сохранить</button>
        <a class="btn btn--gray" href="index.php">Отмена</a>
    </div>
</form>
