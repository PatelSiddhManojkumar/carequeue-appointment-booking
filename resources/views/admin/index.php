<section class="page-head">
    <div>
        <p class="eyebrow">Review queue</p>
        <h1>Appointments</h1>
    </div>
    <a class="button" href="/admin/appointments/export?<?= e(http_build_query($filters)) ?>">Export CSV</a>
</section>

<form method="get" class="filters">
    <input name="q" placeholder="Search name, email, phone, reason" value="<?= e($filters['q']) ?>">
    <select name="status">
        <option value="">All statuses</option>
        <?php foreach ($statuses as $status): ?>
            <option value="<?= e($status) ?>" <?= $filters['status'] === $status ? 'selected' : '' ?>><?= e($status) ?></option>
        <?php endforeach; ?>
    </select>
    <button class="button primary" type="submit">Filter</button>
</form>

<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Preferred time</th>
                <th>Status</th>
                <th>Phone</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($appointments as $appointment): ?>
                <tr>
                    <td>#<?= e((string) $appointment['id']) ?></td>
                    <td><?= e($appointment['name']) ?><br><small><?= e($appointment['email']) ?></small></td>
                    <td><?= e($appointment['preferred_datetime']) ?></td>
                    <td><span class="badge <?= strtolower($appointment['status']) ?>"><?= e($appointment['status']) ?></span></td>
                    <td><?= e($appointment['phone']) ?></td>
                    <td><a class="button small" href="/admin/appointments/show?id=<?= e((string) $appointment['id']) ?>">Open</a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$appointments): ?>
                <tr><td colspan="6" class="empty">No appointments match this filter.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<nav class="pagination">
    <?php for ($i = 1; $i <= $pages; $i++): ?>
        <a class="<?= $i === $page ? 'active' : '' ?>" href="/admin/appointments?<?= e(http_build_query(array_merge($filters, ['page' => $i]))) ?>"><?= $i ?></a>
    <?php endfor; ?>
</nav>
