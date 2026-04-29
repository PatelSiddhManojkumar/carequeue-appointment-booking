<section class="page-head">
    <div>
        <p class="eyebrow">Status tracker</p>
        <h1>My appointments</h1>
    </div>
    <a class="button primary" href="/appointments/create">New request</a>
</section>

<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>Preferred time</th>
                <th>Reason</th>
                <th>Status</th>
                <th>Suggested time</th>
                <th>Admin note</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($appointments as $appointment): ?>
                <tr>
                    <td><?= e($appointment['preferred_datetime']) ?></td>
                    <td><?= e($appointment['reason']) ?></td>
                    <td><span class="badge <?= strtolower($appointment['status']) ?>"><?= e($appointment['status']) ?></span></td>
                    <td><?= e($appointment['suggested_datetime'] ?? 'Not suggested') ?></td>
                    <td><?= e($appointment['admin_note'] ?? 'No note yet') ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$appointments): ?>
                <tr><td colspan="5" class="empty">No appointment requests yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
