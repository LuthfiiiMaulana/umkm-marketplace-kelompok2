<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'Daftar') ?> - <?= APP_NAME ?></title>
</head>
<body>
    <h1>Daftar Akun</h1>

    <?php if (!empty($errors)): ?>
        <ul style="color:red">
            <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="<?= BASE_URL ?>/auth/register">
        <input type="hidden" name="csrf" value="<?= Session::csrfToken() ?>">
        <p><label>Nama lengkap<br><input type="text" name="name" value="<?= htmlspecialchars($old['name'] ?? '') ?>" required></label></p>
        <p><label>Email<br><input type="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" required></label></p>
        <p><label>No. telepon<br><input type="text" name="phone" value="<?= htmlspecialchars($old['phone'] ?? '') ?>"></label></p>
        <p><label>Password (min. 6 karakter)<br><input type="password" name="password" required></label></p>
        <p><label>Konfirmasi password<br><input type="password" name="password_confirm" required></label></p>
        <p><label><input type="checkbox" name="as_seller" value="1" <?= !empty($old['as_seller']) ? 'checked' : '' ?>> Saya ingin membuka toko UMKM (daftar sebagai penjual)</label></p>
        <p><button type="submit">Daftar</button></p>
    </form>

    <p>Sudah punya akun? <a href="<?= BASE_URL ?>/auth/login">Masuk</a></p>
</body>
</html>
