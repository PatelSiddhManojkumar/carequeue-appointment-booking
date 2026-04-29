<section class="page-head">
    <div>
        <p class="eyebrow">Admin command room</p>
        <h1>Dashboard</h1>
    </div>
    <a class="button primary" href="/admin/appointments">Manage appointments</a>
</section>

<section class="stats">
    <?php foreach ($counts as $label => $value): ?>
        <article>
            <span><?= e(ucfirst($label)) ?></span>
            <strong><?= e((string) $value) ?></strong>
        </article>
    <?php endforeach; ?>
</section>
