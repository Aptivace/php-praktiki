<?php
$id = (int) $request->get('id');
$query = $connect->prepare($select . " WHERE p.id = ?");
$query->execute([$id]);
$item = $query->fetch();
$images = [];
if ($lesson && $item) {
    $query = $connect->prepare("SELECT url FROM images WHERE product_id = ? ORDER BY id");
    $query->execute([$id]);
    $images = $query->fetchAll();
}
?>
<a class="btn btn--ghost" href="<?= linkTo() ?>">← К результатам</a>
<?php if (!$item): ?>
    <h1>Товар не найден</h1>
<?php else: ?>
    <section class="filters" style="margin-top:24px">
        <span class="badge"><?= h($item['category_title']??'Без категории') ?></span>
        <h1><?= h($item['title']) ?></h1>
        <p><?= h($item['description']) ?></p>
        <p class="price"><?= number_format($item['price'],0,'',' ') ?> ₽</p>
        <?php foreach ($images as $pic): ?>
            <img style="max-width:100%;width:240px" src="<?= h($pic['url']) ?>" alt="<?= h($item['title']) ?>">
        <?php endforeach; ?>
    </section>
<?php endif; ?>
