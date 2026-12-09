<?php require_once BASE_PATH . '/views/layouts/helpers.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title><?= e($title ?? 'Daftar') ?> - SIRakyat Marketplace</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css">
</head>
<body class="auth">
<div class="auth-split">
    <div class="auth-visual">
        <img src="https://commons.wikimedia.org/wiki/Special:FilePath/Batik%20Artisan%20Applying%20Wax%20with%20Canting%20in%20Trusmi%20Cirebon%20Indonesia.jpg?width=1200" alt="Karya pengrajin UMKM" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1606722590583-6951b5ea92ad?w=1200&h=1400&fit=crop&q=80';">
        <div class="auth-visual__text">
            <div class="auth-visual__logo">SIRakyat<small>MARKETPLACE</small></div>
            <h2>Gabung bersama ribuan UMKM Indonesia.</h2>
            <p>Daftar sebagai pembeli, atau buka toko gratis dan mulai berjualan dalam 5 menit.</p>
        </div>
    </div>
    <div class="auth-panel">
        <div class="auth-card">
            <h1>Daftar Akun</h1>
            <p class="lead">Buat akun SIRakyat Anda.</p>

            <?php if (!empty($errors)): ?>
                <div class="alert alert--error"><ul>
                    <?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?>
                </ul></div>
            <?php endif; ?>

            <form method="post" action="<?= BASE_URL ?>/auth/register">
                <input type="hidden" name="csrf" value="<?= Session::csrfToken() ?>">
                <div class="field">
                    <label for="name">Nama lengkap</label>
                    <input type="text" id="name" name="name" value="<?= e($old['name'] ?? '') ?>" required>
                </div>
                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>" required>
                </div>
                <div class="field">
                    <label for="phone">No. telepon</label>
                    <input type="text" id="phone" name="phone" value="<?= e($old['phone'] ?? '') ?>">
                </div>
                <div class="field">
                    <label for="password">Password (min. 6 karakter)</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="field">
                    <label for="password_confirm">Konfirmasi password</label>
                    <input type="password" id="password_confirm" name="password_confirm" required>
                </div>
                <label class="check">
                    <input type="checkbox" name="as_seller" value="1" <?= !empty($old['as_seller']) ? 'checked' : '' ?>>
                    <span>Saya ingin membuka toko UMKM (daftar sebagai penjual)</span>
                </label>
                <button type="submit" class="btn btn--primary">Daftar</button>
            </form>

            <p class="auth-alt">Sudah punya akun? <a href="<?= BASE_URL ?>/auth/login">Masuk</a></p>
            <a class="auth-back" href="<?= BASE_URL ?>/">← Kembali ke beranda</a>
        </div>
    </div>
</div>
</body>
</html>
