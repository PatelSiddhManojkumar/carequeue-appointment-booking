<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'CareQueue') ?> - <?= e(config('app.name')) ?></title>
    <link rel="stylesheet" href="/assets/app.css">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="/">CareQueue</a>
        <nav>
            <?php if (current_user()): ?>
                <?php if (current_user()['role'] === 'admin'): ?>
                    <a href="/admin/dashboard">Dashboard</a>
                    <a href="/admin/appointments">Appointments</a>
                <?php else: ?>
                    <a href="/appointments/create">Request</a>
                    <a href="/appointments/mine">My Appointments</a>
                <?php endif; ?>
                <form method="post" action="/logout" class="inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="link-button">Logout</button>
                </form>
            <?php endif; ?>
        </nav>
    </header>

    <main class="shell">
        <?php if ($message = flash('success')): ?>
            <div class="notice success"><?= e($message) ?></div>
        <?php endif; ?>
        <?php if ($message = flash('error')): ?>
            <div class="notice error"><?= e($message) ?></div>
        <?php endif; ?>

        <?php require $viewFile; ?>
    </main>
</body>
</html>
