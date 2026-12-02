<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'Masuk') ?> - <?= APP_NAME ?></title>
</head>
<body>
    <h1>Masuk</h1>

    <?php if (!empty($success)): ?><p style="color:green"><?= htmlspecialchars($success) ?></p><?php endif; ?>
    <?php if (!empty($error)): ?><p style="color:red"><?= htmlspecialchars($error) ?></p><?php endif; ?>

    <form method="post" action="<?= BASE_URL ?>/auth/login">
        <input type="hidden" name="csrf" value="<?= Session::csrfToken() ?>">
        <p><label>Email<br><input type="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" required></label></p>
        <p><label>Password<br><input type="password" name="password" required></label></p>
        <p><button type="submit">Masuk</button></p>
    </form>

    <p>Belum punya akun? <a href="<?= BASE_URL ?>/auth/register">Daftar</a></p>
</body>
</html>
