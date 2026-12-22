<?php
$name = $request->post('name');
$email = $request->post('email');
?>
<div class="auth">
    <aside class="auth__side">
        <div class="auth__brand">Склад<span>.</span>
    </div>
    <p class="auth__quote">Учёт товаров<br>в одном месте</p>
</aside>
<main class="auth__main">
    <form method="post" class="auth__form">
        <?= $token ?>
        <h1>
            <?= $titles[$page] ?>
        </h1>
        <p role="alert" style="color:crimson">
            <?php foreach ($errors as $error): ?>
                <?= h($error) ?>
                <br>
            <?php endforeach; ?>
        </p>
        <div class="field">
            <label>Email<input name="email" type="email" value="<?= h($email ?? '') ?>" required>
            </label>
        </div>
        <div class="field">
            <label>Пароль<input name="password" type="password" required>
            </label>
        </div>
        <button class="btn">Войти</button>
        <p class="auth__switch">Нет аккаунта? <a href="?page=register">Регистрация</a>
    </p>
    <a href="../">← Все практики</a>
</form>
</main>
</div>
