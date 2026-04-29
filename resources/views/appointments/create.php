<section class="page-head">
    <div>
        <p class="eyebrow">Customer workspace</p>
        <h1>Request an appointment</h1>
    </div>
    <a class="button" href="/appointments/mine">View my requests</a>
</section>

<form method="post" action="/appointments" class="panel form-grid">
    <?= csrf_field() ?>
    <label>Name
        <input name="name" value="<?= old('name', current_user()['name'] ?? '') ?>" required>
        <?php if (!empty($errors['name'])): ?><small><?= e($errors['name']) ?></small><?php endif; ?>
    </label>
    <label>Email
        <input type="email" name="email" value="<?= old('email') ?>" required>
        <?php if (!empty($errors['email'])): ?><small><?= e($errors['email']) ?></small><?php endif; ?>
    </label>
    <label>Phone
        <input name="phone" value="<?= old('phone') ?>" required>
        <?php if (!empty($errors['phone'])): ?><small><?= e($errors['phone']) ?></small><?php endif; ?>
    </label>
    <label>Preferred date and time
        <input type="datetime-local" name="preferred_datetime" value="<?= old('preferred_datetime') ?>" required>
        <?php if (!empty($errors['preferred_datetime'])): ?><small><?= e($errors['preferred_datetime']) ?></small><?php endif; ?>
    </label>
    <label class="span-2">Reason
        <textarea name="reason" rows="5" required><?= old('reason') ?></textarea>
        <?php if (!empty($errors['reason'])): ?><small><?= e($errors['reason']) ?></small><?php endif; ?>
    </label>
    <button class="button primary span-2" type="submit">Submit request</button>
</form>
