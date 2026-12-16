<?php require_once BASE_PATH . '/views/layouts/helpers.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title><?= e($title ?? 'Masuk') ?> - SIRakyat Marketplace</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css?v=<?= @filemtime(BASE_PATH . '/public/css/style.css') ?: 1 ?>">
</head>
<body class="auth">
<div class="auth-split">
    <div class="auth-visual">
        <img src="https://commons.wikimedia.org/wiki/Special:FilePath/Batik%20Artisan%20Applying%20Wax%20with%20Canting%20in%20Trusmi%20Cirebon%20Indonesia.jpg?width=1200" alt="Karya pengrajin UMKM" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1606722590583-6951b5ea92ad?w=1200&h=1400&fit=crop&q=80';">
        <div class="auth-visual__text">
            <div class="auth-visual__logo">SIRakyat<small>MARKETPLACE</small></div>
            <h2>Belanja karya rakyat, langsung dari pengrajinnya.</h2>
            <p>Masuk untuk mulai belanja produk UMKM lokal atau kelola toko Anda.</p>
        </div>
    </div>
    <div class="auth-panel">
        <div class="auth-card">
            <h1>Masuk</h1>
            <p class="lead">Selamat datang kembali di SIRakyat.</p>

            <?php if (!empty($success)): ?><div class="alert alert--success"><?= e($success) ?></div><?php endif; ?>
            <?php if (!empty($error)): ?><div class="alert alert--error"><?= e($error) ?></div><?php endif; ?>

            <form method="post" action="<?= BASE_URL ?>/auth/login">
                <input type="hidden" name="csrf" value="<?= Session::csrfToken() ?>">
                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>" placeholder="nama@email.com" required>
                </div>
                <div class="field">
                    <div class="auth-field-row">
                        <label for="password">Password</label>
                        <a href="<?= BASE_URL ?>/auth/lupaPassword" class="auth-forgot-link">Lupa password?</a>
                    </div>
                    <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                </div>
                <button type="submit" class="btn btn--primary">Masuk</button>
            </form>

            <p class="auth-alt">Belum punya akun? <a href="<?= BASE_URL ?>/auth/register">Daftar sekarang</a></p>
            <a class="auth-back" href="<?= BASE_URL ?>/">← Kembali ke beranda</a>
        </div>
    </div>
</div>
</body>
</html>
