<form class="panel" method="post">
    <?= $token ?>
    <p>Удалить товар «<?= h($product['name']) ?>»?</p>
    <div class="panel__buttons">
        <button class="btn btn--red">Удалить</button>
        <a class="btn btn--gray" href="index.php">Отмена</a>
    </div>
</form>
