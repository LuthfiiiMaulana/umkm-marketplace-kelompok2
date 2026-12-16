<?php
require_once __DIR__ . '/helpers.php';
$activeMenu = $activeMenu ?? 'dashboard';
$pageTitle  = $pageTitle ?? 'Dashboard Admin';
$adminUser  = Session::user();
$flashSuccess = Session::flash('success');
$flashError   = Session::flash('error');
$pendingBadges = $pendingBadges ?? ['stores' => 0, 'reports' => 0, 'orders' => 0];
$totalAlerts = (int)($pendingBadges['stores'] ?? 0) + (int)($pendingBadges['reports'] ?? 0);
$adminInitial = strtoupper(substr($adminUser['name'] ?? 'A', 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title><?= e($pageTitle) ?> — SIRakyat Admin Panel</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/admin.css?v=<?= time() ?>">
</head>
<body>
<div class="adm-drawer-backdrop" id="admDrawerBackdrop" onclick="toggleAdmDrawer(false)"></div>

<div class="adm-shell">
  <aside class="adm-sidebar" id="admSidebar">
    <a href="<?= BASE_URL ?>/admin" class="adm-brand">
      <div class="adm-brand-icon">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
          <line x1="3" y1="6" x2="21" y2="6"></line>
          <path d="M16 10a4 4 0 0 1-8 0"></path>
        </svg>
      </div>
      <div>
        <div class="adm-brand-title">SIRakyat</div>
        <div class="adm-brand-sub">Admin Panel</div>
      </div>
    </a>

    <nav class="adm-nav">
      <a href="<?= BASE_URL ?>/admin" class="adm-nav-link <?= $activeMenu === 'dashboard' ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        <span>Dashboard</span>
      </a>

      <div class="adm-nav-group">Manajemen</div>
      <a href="<?= BASE_URL ?>/admin/pengguna" class="adm-nav-link <?= $activeMenu === 'pengguna' ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        <span>Kelola Pengguna</span>
      </a>
      <a href="<?= BASE_URL ?>/admin/toko" class="adm-nav-link <?= $activeMenu === 'toko' ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l1-5h16l1 5"/><path d="M4 9v11a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1V9"/><path d="M9 21V13h6v8"/></svg>
        <span>Kelola Toko</span>
        <?php if ((int)($pendingBadges['stores'] ?? 0) > 0): ?>
          <span class="adm-nav-pill warn"><?= (int)$pendingBadges['stores'] ?></span>
        <?php endif; ?>
      </a>
      <a href="<?= BASE_URL ?>/admin/produk" class="adm-nav-link <?= $activeMenu === 'produk' ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
        <span>Kelola Produk</span>
      </a>
      <a href="<?= BASE_URL ?>/admin/kategori" class="adm-nav-link <?= $activeMenu === 'kategori' ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
        <span>Kelola Kategori</span>
      </a>
      <a href="<?= BASE_URL ?>/admin/pesanan" class="adm-nav-link <?= $activeMenu === 'pesanan' ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/></svg>
        <span>Kelola Pesanan</span>
      </a>
      <a href="<?= BASE_URL ?>/admin/transaksi" class="adm-nav-link <?= $activeMenu === 'transaksi' ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
        <span>Kelola Transaksi</span>
      </a>

      <div class="adm-nav-group">Marketing</div>
      <a href="<?= BASE_URL ?>/admin/iklan" class="adm-nav-link <?= $activeMenu === 'iklan' ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 11l18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/></svg>
        <span>Kelola Ads / Iklan</span>
        <span class="adm-nav-pill">New</span>
      </a>
      <a href="<?= BASE_URL ?>/admin/banner" class="adm-nav-link <?= $activeMenu === 'banner' ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
        <span>Kelola Banner</span>
      </a>
      <a href="<?= BASE_URL ?>/admin/voucher" class="adm-nav-link <?= $activeMenu === 'voucher' ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
        <span>Kode Voucher</span>
      </a>
      <a href="<?= BASE_URL ?>/admin/promo" class="adm-nav-link <?= $activeMenu === 'promo' ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
        <span>Kelola Promo</span>
      </a>
      <a href="<?= BASE_URL ?>/admin/flashsale" class="adm-nav-link <?= $activeMenu === 'flashsale' ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
        <span>Flash Sale</span>
      </a>

      <div class="adm-nav-group">Monitoring</div>
      <a href="<?= BASE_URL ?>/admin/monitoring" class="adm-nav-link <?= $activeMenu === 'monitoring' ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        <span>Ulasan &amp; Laporan</span>
        <?php if ((int)($pendingBadges['reports'] ?? 0) > 0): ?>
          <span class="adm-nav-pill"><?= (int)$pendingBadges['reports'] ?></span>
        <?php endif; ?>
      </a>
      <a href="<?= BASE_URL ?>/admin/laporan" class="adm-nav-link <?= $activeMenu === 'laporan' ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
        <span>Laporan Pendapatan</span>
      </a>

      <div class="adm-nav-group">Pengaturan</div>
      <a href="<?= BASE_URL ?>/admin/pengaturan" class="adm-nav-link <?= $activeMenu === 'pengaturan' ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.85 1 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
        <span>Pengaturan &amp; Log</span>
      </a>
    </nav>

    <div class="adm-sidebar-foot">
      <a href="<?= BASE_URL ?>/" class="adm-foot-btn">
        <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
        Lihat Marketplace
      </a>
      <a href="<?= BASE_URL ?>/auth/logout" class="adm-foot-btn logout">
        <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        Logout
      </a>
    </div>
  </aside>

  <div class="adm-main">
    <header class="adm-topbar">
      <button type="button" class="adm-burger" onclick="toggleAdmDrawer(true)" aria-label="Menu">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
      </button>

      <form class="adm-search" action="<?= BASE_URL ?>/admin/produk" method="GET">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" name="q" placeholder="Cari produk, toko, atau transaksi..." value="<?= e($_GET['q'] ?? '') ?>">
      </form>

      <div class="adm-topbar-right">
        <a href="<?= BASE_URL ?>/admin/monitoring" class="adm-bell" title="Laporan &amp; Verifikasi Tertunda">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
          <?php if ($totalAlerts > 0): ?>
            <span class="adm-bell-badge"><?= $totalAlerts ?></span>
          <?php endif; ?>
        </a>
        <a href="<?= BASE_URL ?>/admin/pengaturan" class="adm-user-chip">
          <div class="adm-avatar">
            <?php if (!empty($adminUser['avatar'])): ?>
              <img src="<?= e(avatar_image_url($adminUser['avatar'])) ?>" alt="">
            <?php else: ?>
              <?= e($adminInitial) ?>
            <?php endif; ?>
          </div>
          <div class="adm-user-meta">
            <div class="adm-user-name"><?= e($adminUser['name'] ?? 'Super Admin') ?></div>
            <div class="adm-user-role">Administrator</div>
          </div>
        </a>
      </div>
    </header>

    <main class="adm-content">
      <?php if ($flashSuccess): ?>
        <div class="adm-alert success">
          <span><?= e($flashSuccess) ?></span>
          <button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;font-size:18px;cursor:pointer;color:inherit;">&times;</button>
        </div>
      <?php endif; ?>
      <?php if ($flashError): ?>
        <div class="adm-alert error">
          <span><?= e($flashError) ?></span>
          <button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;font-size:18px;cursor:pointer;color:inherit;">&times;</button>
        </div>
      <?php endif; ?>
