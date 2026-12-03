<?php require_once __DIR__ . '/helpers.php'; $authUser = Session::user(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Beranda') ?> - SIRakyat Marketplace</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css">
    <script>
    // onerror berantai: foto cadangan (data-fallback) -> placeholder lokal
    function imgFallback(img) {
        if (!img.dataset.tried && img.dataset.fallback) {
            img.dataset.tried = '1';
            img.src = img.dataset.fallback;
            return;
        }
        img.onerror = null;
        img.src = '<?= BASE_URL ?>/public/img/ui/placeholder.svg';
    }
    </script>
</head>
<body>
<div class="topbar">
    <div class="container topbar__inner">
        <div class="topbar__links">
            <a href="<?= BASE_URL ?>/penjual">Pusat Penjual</a>
            <span class="sep">|</span>
            <a href="<?= BASE_URL ?>/auth/register">Mulai Berjualan</a>
            <span class="sep">|</span>
            <a href="#">Unduh Aplikasi</a>
        </div>
        <div class="topbar__links">
            <a href="#">Bantuan</a>
            <span class="sep">|</span>
            <?php if ($authUser): ?>
                <span class="topbar__user">Halo, <?= e($authUser['name']) ?></span>
                <span class="sep">|</span>
                <a href="<?= e(Session::homeFor($authUser['role'])) ?>">Dashboard</a>
                <span class="sep">|</span>
                <a href="<?= BASE_URL ?>/auth/logout" class="topbar__logout">Logout</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/auth/register">Daftar</a>
                <span class="sep">|</span>
                <a href="<?= BASE_URL ?>/auth/login">Masuk</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<header class="header">
    <div class="container header__inner">
        <a href="<?= BASE_URL ?>/" class="logo">
            <span class="logo__main">SIRakyat</span>
            <span class="logo__sub">MARKETPLACE</span>
        </a>
        <form class="search" action="<?= BASE_URL ?>/home/cari" method="get">
            <input type="text" name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Cari batik, kopi, kerajinan, dan produk UMKM lainnya" autocomplete="off">
            <button type="submit">Cari</button>
        </form>
        <a href="<?= BASE_URL ?>/pembeli/keranjang" class="cart-link" aria-label="Keranjang belanja">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>
            <span>Keranjang</span>
            <?php if (!empty($cartCount)): ?><span class="cart-badge"><?= (int) $cartCount ?></span><?php endif; ?>
        </a>
    </div>
</header>

<?php
$flashSuccess = Session::flash('success');
$flashError = Session::flash('error');
if ($flashSuccess || $flashError): ?>
<div class="container">
    <div class="flash <?= $flashError ? 'flash--error' : 'flash--success' ?>"><?= e($flashError ?: $flashSuccess) ?></div>
</div>
<?php endif; ?>
