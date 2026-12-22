<!doctype html>
<html lang="ru">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>
<?= $titles[$page] ?>
</title>
<link rel="stylesheet" href="style.css">
<body>
    <?php if ($page != 'login' && $page != 'register'): ?>
        <div class="layout">
            <aside class="sidebar">
                <a class="auth__brand" href="../">Склад<span>.</span>
            </a>
            <ul class="menu">
                <?php foreach (['products'=>'Товары','create'=>'Добавить','profile'=>'Профиль'] as $key=>$label): ?>
                    <li>
                        <a class="<?= $page===$key?'active':'' ?>" href="?page=<?= $key ?>">
                            <?= $label ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="sidebar__user">
                <?= h($user['name']) ?>
                <form method="post" action="?page=logout">
                    <?= $token ?>
                    <button class="btn btn--gray">Выйти</button>
                </form>
            </div>
        </aside>
        <main class="content">
            <div class="topbar">
                <h1>
                    <?= $titles[$page] ?>
                </h1>
                <?php if ($page==='products'): ?>
                    <a class="btn" href="?page=create">+ Добавить</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
