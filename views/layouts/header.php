<?php require_once __DIR__ . '/helpers.php'; $authUser = Session::user(); $isAdmin = ($authUser['role'] ?? '') === 'admin'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title><?= e($title ?? 'Beranda') ?> - SIRakyat Marketplace</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css?v=<?= @filemtime(BASE_PATH . '/public/css/style.css') ?: 1 ?>">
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
<body<?= !empty($bodyClass) ? ' class="' . e($bodyClass) . '"' : '' ?>>
<div class="topbar">
    <div class="container topbar__inner">
        <div class="topbar__links">
            <?php if ($isAdmin): ?>
                <a href="<?= BASE_URL ?>/admin">Panel Admin SIRakyat</a>
                <span class="sep">|</span>
                <a href="<?= BASE_URL ?>/home/bantuan">Pusat Bantuan</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/penjual">Pusat Penjual</a>
                <span class="sep">|</span>
                <a href="<?= BASE_URL ?>/penjual/bukaToko">Mulai Berjualan</a>
                <span class="sep">|</span>
                <a href="#">Unduh Aplikasi</a>
            <?php endif; ?>
        </div>
        <div class="topbar__links">
            <?php if (!$isAdmin): ?>
                <a href="<?= BASE_URL ?>/home/bantuan">Pusat Bantuan</a>
                <span class="sep">|</span>
            <?php endif; ?>
            <?php if ($authUser): ?>
                <a href="<?= $isAdmin ? BASE_URL . '/admin/pengaturan' : BASE_URL . '/pembeli/akun' ?>" class="topbar__user">Halo, <?= e($authUser['name']) ?></a>
                <span class="sep">|</span>
                <?php if (!$isAdmin): ?>
                    <a href="<?= BASE_URL ?>/pembeli/riwayat">Pesanan Saya</a>
                    <span class="sep">|</span>
                <?php endif; ?>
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
            <span class="search__icon" aria-hidden="true">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </span>
            <input type="text" name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Cari batik, kopi, kerajinan UMKM..." autocomplete="off">
            <button type="submit" class="search__btn">Cari</button>
        </form>

        <!-- Ikon Header: Hanya Logo/Ikon + Badge (Khusus Admin, sembunyikan Favorit/Notif/Keranjang agar tidak 403) -->
        <div class="header__actions">
            <?php if (!$isAdmin): ?>
                <a href="<?= BASE_URL ?>/pembeli/favorit" class="header-icon-btn" title="Favorit Saya" aria-label="Favorit Saya">
                    <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                    <?php if (!empty($wishCount)): ?><span class="icon-badge"><?= (int) $wishCount ?></span><?php endif; ?>
                </a>

                <a href="<?= BASE_URL ?>/pembeli/notifikasi" class="header-icon-btn header-icon-btn--bell" title="Notifikasi" aria-label="Notifikasi">
                    <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    <?php if ($authUser): ?><span class="icon-dot" aria-hidden="true"></span><?php endif; ?>
                </a>

                <a href="<?= BASE_URL ?>/pembeli/keranjang" class="header-icon-btn" title="Keranjang Belanja" aria-label="Keranjang Belanja">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>
                    <?php if (!empty($cartCount)): ?><span class="icon-badge"><?= (int) $cartCount ?></span><?php endif; ?>
                </a>
            <?php endif; ?>

            <a href="<?= $isAdmin ? BASE_URL . '/admin/pengaturan' : ($authUser ? BASE_URL . '/pembeli/akun' : BASE_URL . '/auth/login') ?>" class="header-icon-btn header-icon-btn--account" title="Akun Saya" aria-label="Akun Saya">
                <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </a>
        </div>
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
