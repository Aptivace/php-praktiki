<?php
// Фильтры. У каждого вопросительного знака своё значение в массиве params.
$conditions = [];
$params = [];
if ($q !== '') {
    $conditions[] = "(p.$title LIKE ? OR p.$description LIKE ?)";
    $params[] = "%$q%";
    $params[] = "%$q%";
}
if ($categoryId) {
    $conditions[] = 'p.category_id=?';
    $params[] = $categoryId;
}
if ($min !== '') {
    $conditions[] = 'p.price>=?';
    $params[] = $min;
}
if ($max !== '') {
    $conditions[] = 'p.price<=?';
    $params[] = $max;
}

$where = '';
if (count($conditions) > 0) {
    $where = ' WHERE ' . implode(' AND ', $conditions);
}

// Сортировка. При равной цене учитываем номер товара.
if ($sort == 'cheap') {
    $orderBy = 'p.price ASC, p.id ASC';
} elseif ($sort == 'expensive') {
    $orderBy = 'p.price DESC, p.id ASC';
} else {
    $orderBy = 'p.id DESC';
}

// Для подсчёта и вывода берём одни и те же условия.
$query = $connect->prepare("SELECT COUNT(*) FROM products p $where");
$query->execute($params);
$total = $query->fetchColumn();
$limit = $lesson ? 3 : 6;
$totalPage = ceil($total / $limit);
if ($pageNumber > $totalPage) {
    $pageNumber = max(1, (int) $totalPage);
}
$filters['p'] = $pageNumber;
$offset = ($pageNumber - 1) * $limit;

$sql = "$select $where ORDER BY $orderBy LIMIT $limit OFFSET $offset";
$query = $connect->prepare($sql);
$query->execute($params);
$products = $query->fetchAll();
$categories = $connect->query("SELECT id,$title AS title FROM categories ORDER BY id")->fetchAll();
?>
<div class="page-title">
    <h1>Каталог товаров</h1>
    <p class="page-title__count">Найдено товаров <b><?= $total ?></b>
</p>
</div>
<div class="catalog">
    <aside class="filters">
        <form class="filters__form" method="get">
            <input type="hidden" name="page" value="catalog">
            <input type="hidden" name="source" value="<?= $filters['source'] ?>">
            <div class="filters__group">
                <label class="filters__title" for="q">Поиск</label>
                <div class="search">
                    <input class="input" type="search" id="q" name="q" value="<?= h($q) ?>" placeholder="Название или описание">
                </div>
            </div>
            <fieldset class="filters__group">
                <legend class="filters__title">Категория</legend>
                <?php foreach (array_merge([['id'=>0,'title'=>'Все категории']],$categories) as $cat): ?>
                    <label class="radio">
                        <input type="radio" name="category_id" value="<?= $cat['id'] ?>" <?= $categoryId==$cat['id']?'checked':'' ?>>
                        <span><?= h($cat['title']) ?></span>
                    </label>
                <?php endforeach; ?>
            </fieldset>
            <fieldset class="filters__group">
                <legend class="filters__title">Цена, ₽</legend>
                <div class="price-range">
                    <input class="input" type="number" min="0" name="min_price" value="<?= h($min) ?>" placeholder="от" aria-label="Цена от">
                    <span class="price-range__dash">—</span>
                    <input class="input" type="number" min="0" name="max_price" value="<?= h($max) ?>" placeholder="до" aria-label="Цена до">
                </div>
            </fieldset>
            <div class="filters__group">
                <label class="filters__title" for="sort">Сортировка</label>
                <select class="input" id="sort" name="sort">
                    <?php foreach (['new'=>'Сначала новые','cheap'=>'Сначала дешёвые','expensive'=>'Сначала дорогие'] as $key=>$label): ?>
                        <option value="<?= $key ?>" <?= $sort===$key?'selected':'' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filters__actions">
                <button class="btn">Применить</button>
                <a class="btn btn--ghost" href="<?= $reset ?>">Сбросить</a>
            </div>
        </form>
    </aside>
    <section class="results">
        <?php if (!$products): ?>
            <div class="empty">
                <h2>Ничего не найдено</h2>
                <p>Попробуйте изменить запрос или сбросить фильтры.</p>
                <a class="btn" href="<?= $reset ?>">Сбросить фильтры</a>
            </div>
        <?php else: ?>
            <div class="products">
                <?php foreach ($products as $item): ?>
                    <?php $url = linkTo(['page'=>'product','id'=>$item['id']]); ?>
                    <article class="card">
                        <a class="card__image card__image--cat-<?= (int)$item['category_id'] ?>" href="<?= $url ?>">
                            <?php if ($item['photo']): ?>
                                <img src="<?= h($item['photo']) ?>" style="width:100%;height:100%;object-fit:cover" alt="<?= h($item['title']) ?>">
                            <?php else: ?>
                                <?= h(mb_substr($item['title'], 0, 1)) ?>
                            <?php endif; ?>
                        </a>
                        <div class="card__body">
                            <span class="badge"><?= h($item['category_title']??'Без категории') ?></span>
                            <h2 class="card__title">
                                <a href="<?= $url ?>"><?= h($item['title']) ?></a>
                            </h2>
                            <p class="card__text"><?= h($item['description']) ?></p>
                            <div class="card__footer">
                                <span class="price"><?= number_format($item['price'],0,'',' ') ?> ₽</span>
                                <a class="btn btn--small" href="<?= $url ?>">Подробнее</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <?php if ($totalPage > 1): ?>
            <nav class="pagination" aria-label="Страницы">
                <?php if ($pageNumber > 1): ?>
                    <a class="pagination__item" href="<?= linkTo(['p' => $pageNumber - 1]) ?>">← Назад</a>
                <?php else: ?>
                    <span class="pagination__item pagination__item--disabled">← Назад</span>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPage; $i++): ?>
                    <?php if ($i == $pageNumber): ?>
                        <span class="pagination__item pagination__item--active" aria-current="page"><?= $i ?></span>
                    <?php else: ?>
                        <a class="pagination__item" href="<?= linkTo(['p' => $i]) ?>"><?= $i ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($pageNumber < $totalPage): ?>
                    <a class="pagination__item" href="<?= linkTo(['p' => $pageNumber + 1]) ?>">Вперёд →</a>
                <?php else: ?>
                    <span class="pagination__item pagination__item--disabled">Вперёд →</span>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    </section>
</div>
