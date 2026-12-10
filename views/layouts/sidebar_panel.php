<?php
/**
 * Layout pembuka Panel Penjual SIRakyat Marketplace (sidebar merah marun + topbar + drawer mobile).
 * Variabel: $title, $activeMenu, $store, $stats.
 */
require_once BASE_PATH . '/views/layouts/helpers.php';
$activeMenu = $activeMenu ?? 'dashboard';
$pendingBadge = (int) ($stats['pending_orders'] ?? 0);
$storeName = $store['store_name'] ?? 'Toko UMKM';
$storeLogo = !empty($store['logo']) ? BASE_URL . '/public/img/toko/' . rawurlencode($store['logo']) : '';
$flashSuccess = Session::flash('success');
$flashError   = Session::flash('error');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title><?= e($title ?? 'Panel Penjual') ?> - SIRakyat Seller Panel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/dashboard.css?v=<?= @filemtime(BASE_PATH . '/public/css/dashboard.css') ?: 1 ?>">
</head>
<body class="sp-body">
<div class="sp-shell">
    <!-- Backdrop Sidebar Mobile -->
    <div class="sp-backdrop" id="sp-backdrop"></div>

    <!-- Sidebar Kiri Merah Marun SIRakyat (Persis Gaya Referensi) -->
    <aside class="sp-sidebar" id="sp-sidebar" aria-label="Menu Panel Penjual">
        <div class="sp-sidebar__top">
            <a href="<?= BASE_URL ?>/penjual" class="sp-brand">
                <span class="sp-brand__icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                </span>
                <div>
                    <span class="sp-brand__name">SIRakyat</span>
                    <span class="sp-brand__sub">Seller Panel</span>
                </div>
            </a>
            <button type="button" class="sp-close-mobile" id="sp-close-mobile" aria-label="Tutup menu">&times;</button>
        </div>

        <nav class="sp-nav">
            <a href="<?= BASE_URL ?>/penjual" class="sp-nav__item <?= $activeMenu === 'dashboard' ? 'is-active' : '' ?>">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                <span>Dashboard</span>
            </a>
            <a href="<?= BASE_URL ?>/penjual/produk" class="sp-nav__item <?= $activeMenu === 'produk' ? 'is-active' : '' ?>">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                <span>Produk</span>
            </a>
            <a href="<?= BASE_URL ?>/penjual/pesanan" class="sp-nav__item <?= $activeMenu === 'pesanan' ? 'is-active' : '' ?>">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                <span>Pesanan</span>
                <?php if ($pendingBadge > 0): ?><span class="sp-nav__badge"><?= $pendingBadge ?></span><?php endif; ?>
            </a>
            <a href="<?= BASE_URL ?>/penjual/saldo" class="sp-nav__item <?= $activeMenu === 'saldo' ? 'is-active' : '' ?>">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                <span>Saldo &amp; Rekening</span>
            </a>
            <a href="<?= BASE_URL ?>/penjual/profil" class="sp-nav__item <?= $activeMenu === 'profil' ? 'is-active' : '' ?>">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l1.5-5h15L21 9"/><path d="M3 9v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9"/><path d="M9 21V13h6v8"/></svg>
                <span>Toko Saya</span>
            </a>
            <a href="<?= BASE_URL ?>/penjual/ulasan" class="sp-nav__item <?= $activeMenu === 'ulasan' ? 'is-active' : '' ?>">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                <span>Ulasan</span>
            </a>
            <a href="<?= BASE_URL ?>/" class="sp-nav__item">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>
                <span>Belanja di Beranda</span>
            </a>
        </nav>

        <!-- Kartu CTA Bawah Sidebar (Persis Referensi) -->
        <div class="sp-sidebar__promo">
            <div class="sp-sidebar__promo-icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 9l1.5-5h15L21 9"/><path d="M3 9v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9"/><path d="M9 21v-6h6v6"/></svg>
            </div>
            <p>Kembangkan Toko Anda bersama <b>SIRakyat Marketplace</b>!</p>
            <a href="<?= BASE_URL ?>/home/bantuan#panduan-umkm" class="sp-promo-btn">Lihat Tips &rarr;</a>
        </div>

        <div class="sp-sidebar__foot">
            <a href="<?= BASE_URL ?>/auth/logout" class="sp-nav__item sp-nav__logout">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                <span>Logout</span>
            </a>
        </div>
    </aside>

    <!-- Area Konten Utama -->
    <div class="sp-main">
        <!-- Topbar Header Panel -->
        <header class="sp-topbar">
            <div class="sp-topbar__left">
                <button type="button" class="sp-burger" id="sp-burger" aria-label="Buka menu">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                </button>
                <form class="sp-search" action="<?= BASE_URL ?>/penjual/produk" method="get">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Cari produk, pesanan, atau fitur...">
                </form>
            </div>

            <div class="sp-topbar__right">
                <a href="<?= BASE_URL ?>/penjual/pesanan" class="sp-notif-btn" title="Pesanan Masuk" aria-label="Pesanan Masuk">
                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    <?php if ($pendingBadge > 0): ?><span class="sp-notif-badge"><?= $pendingBadge ?></span><?php endif; ?>
                </a>
                <a href="<?= BASE_URL ?>/penjual/profil" class="sp-store-chip">
                    <span class="sp-store-chip__avatar">
                        <?php if ($storeLogo !== ''): ?>
                            <img src="<?= e($storeLogo) ?>" alt="<?= e($storeName) ?>" onerror="this.style.display='none';">
                        <?php else: ?>
                            <?= e(strtoupper(substr($storeName, 0, 1))) ?>
                        <?php endif; ?>
                    </span>
                    <span class="sp-store-chip__text">
                        <b><?= e($storeName) ?> <span class="sp-v-dot" title="Terverifikasi">&#10003;</span></b>
                        <small>Penjual UMKM</small>
                    </span>
                </a>
            </div>
        </header>

        <div class="sp-content">
            <?php if ($flashSuccess || $flashError): ?>
                <div class="sp-alert <?= $flashError ? 'sp-alert--error' : 'sp-alert--success' ?>">
                    <?= e($flashError ?: $flashSuccess) ?>
                </div>
            <?php endif; ?>
