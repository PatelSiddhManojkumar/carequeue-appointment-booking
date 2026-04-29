<section class="page-head">
    <div>
        <p class="eyebrow">Request #<?= e((string) $appointment['id']) ?></p>
        <h1><?= e($appointment['name']) ?></h1>
    </div>
    <a class="button" href="/admin/appointments">Back to list</a>
</section>

<section class="detail-grid">
    <article class="panel">
        <h2>Customer request</h2>
        <dl>
            <dt>Email</dt><dd><?= e($appointment['email']) ?></dd>
            <dt>Phone</dt><dd><?= e($appointment['phone']) ?></dd>
            <dt>Preferred time</dt><dd><?= e($appointment['preferred_datetime']) ?></dd>
            <dt>Reason</dt><dd><?= e($appointment['reason']) ?></dd>
            <dt>Current status</dt><dd><span class="badge <?= strtolower($appointment['status']) ?>"><?= e($appointment['status']) ?></span></dd>
        </dl>
    </article>

    <form method="post" action="/admin/appointments/update" class="panel stack">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= e((string) $appointment['id']) ?>">
        <h2>Admin decision</h2>
        <label>Status
            <select name="status" required>
                <?php foreach ($statuses as $status): ?>
                    <option value="<?= e($status) ?>" <?= $appointment['status'] === $status ? 'selected' : '' ?>><?= e($status) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Suggested date and time
            <input type="datetime-local" name="suggested_datetime">
        </label>
        <label>Admin note
            <textarea name="admin_note" rows="5"><?= e($appointment['admin_note'] ?? '') ?></textarea>
        </label>
        <button class="button primary" type="submit">Save decision</button>
    </form>
</section>
