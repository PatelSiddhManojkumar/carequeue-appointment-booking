<section class="panel narrow">
    <p class="eyebrow"><?= e(ucfirst($role)) ?> access</p>
    <h1><?= e($title) ?></h1>
    <form method="post" action="<?= e($action) ?>" class="stack">
        <?= csrf_field() ?>
        <label>Email
            <input type="email" name="email" value="<?= old('email') ?>" required>
        </label>
        <label>Password
            <input type="password" name="password" required>
        </label>
        <button class="button primary" type="submit">Sign in</button>
    </form>
</section>
