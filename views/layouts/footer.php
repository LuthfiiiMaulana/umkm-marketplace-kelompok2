<footer class="footer">
    <div class="container footer__grid">
        <div>
            <h4 class="footer__brand">SIRakyat Marketplace</h4>
            <p>Pasar digital untuk UMKM Indonesia.</p>
        </div>
        <div>
            <h5>Layanan</h5>
            <ul>
                <li><a href="<?= BASE_URL ?>/home/bantuan#cara-belanja">Cara berbelanja</a></li>
                <li><a href="<?= BASE_URL ?>/home/bantuan#pengiriman">Pengiriman</a></li>
                <li><a href="<?= BASE_URL ?>/home/bantuan#pembayaran">Pembayaran</a></li>
            </ul>
        </div>
        <div>
            <h5>Penjual</h5>
            <ul>
                <li><a href="<?= BASE_URL ?>/penjual/bukaToko">Buka toko</a></li>
                <li><a href="<?= BASE_URL ?>/penjual">Pusat Penjual</a></li>
                <li><a href="<?= BASE_URL ?>/home/bantuan#panduan-umkm">Panduan UMKM</a></li>
            </ul>
        </div>
        <div>
            <h5>Bantuan</h5>
            <ul>
                <li><a href="<?= BASE_URL ?>/home/bantuan">Pusat Bantuan</a></li>
                <li><a href="<?= BASE_URL ?>/home/bantuan#hubungi-kami">Hubungi kami</a></li>
                <li><a href="<?= BASE_URL ?>/home/bantuan#privasi">Kebijakan privasi</a></li>
            </ul>
        </div>
    </div>
</footer>

<?php
// Tentukan tab aktif untuk Bottom Navigation Mobile (gaya Ruparupa)
$reqUrl = strtolower(trim($_GET['url'] ?? '', '/'));
$navActive = 'home';
if (strpos($reqUrl, 'pembeli/favorit') === 0) $navActive = 'favorit';
elseif (strpos($reqUrl, 'pembeli/riwayat') === 0) $navActive = 'transaksi';
elseif (strpos($reqUrl, 'pembeli/akun') === 0 || strpos($reqUrl, 'auth/') === 0) $navActive = 'akun';
elseif (strpos($reqUrl, 'pembeli/keranjang') === 0 || strpos($reqUrl, 'pembeli/checkout') === 0) $navActive = 'transaksi';
$isAdminNav = (Session::role() === 'admin');
$akunHref = $isAdminNav
    ? BASE_URL . '/admin/pengaturan'
    : (Session::isLoggedIn() ? BASE_URL . '/pembeli/akun' : BASE_URL . '/auth/login');
?>

<!-- Bottom Navigation Bar Versi HP (Khusus Admin: hanya Beranda, Dashboard & Akun Saya agar tidak muncul menu 403) -->
<nav class="mobile-bottom-nav" aria-label="Navigasi Utama Mobile">
    <a href="<?= BASE_URL ?>/" class="mnav-item <?= $navActive === 'home' ? 'is-active' : '' ?>">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        <span>Beranda</span>
    </a>
    <?php if ($isAdminNav): ?>
        <a href="<?= BASE_URL ?>/admin" class="mnav-item mnav-item--admin">
            <span class="mnav-admin-box">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>
            </span>
            <span>Dashboard</span>
        </a>
    <?php else: ?>
        <a href="<?= BASE_URL ?>/pembeli/favorit" class="mnav-item <?= $navActive === 'favorit' ? 'is-active' : '' ?>">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
            <span>Favorit</span>
        </a>
        <button type="button" class="mnav-item mnav-item--scan" id="open-scan-modal" aria-label="Scan QR & Voucher">
            <span class="mnav-scan-box">
                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7V5a2 2 0 0 1 2-2h2"/><path d="M17 3h2a2 2 0 0 1 2 2v2"/><path d="M21 17v2a2 2 0 0 1-2 2h-2"/><path d="M7 21H5a2 2 0 0 1-2-2v-2"/><line x1="7" y1="12" x2="17" y2="12"/></svg>
            </span>
            <span>Scan</span>
        </button>
        <a href="<?= BASE_URL ?>/pembeli/riwayat" class="mnav-item <?= $navActive === 'transaksi' ? 'is-active' : '' ?>">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
            <span>Transaksi</span>
        </a>
    <?php endif; ?>
    <a href="<?= e($akunHref) ?>" class="mnav-item <?= $navActive === 'akun' ? 'is-active' : '' ?>">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        <span>Akun Saya</span>
    </a>
</nav>

<!-- Modal Scan QR / Kode Voucher / Cari Produk -->
<div class="ppob-modal" id="scan-modal" hidden role="dialog" aria-modal="true" aria-labelledby="scan-modal-title">
    <div class="ppob-modal__backdrop" data-close-scan></div>
    <div class="ppob-modal__dialog scan-dialog">
        <div class="ppob-modal__header">
            <h3 id="scan-modal-title">Scan QR UMKM &amp; Voucher</h3>
            <button type="button" class="ppob-modal__close" data-close-scan aria-label="Tutup">&times;</button>
        </div>
        <div class="ppob-modal__body">
            <div class="scan-frame">
                <div class="scan-frame__line"></div>
                <svg width="54" height="54" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><path d="M14 14h3v3h-3z"/><path d="M20 14v6h-6"/></svg>
                <p>Arahkan kamera ke QR produk UMKM, QRIS pembayaran, atau masukkan kode di bawah</p>
            </div>
            <form action="<?= BASE_URL ?>/home/cari" method="get" class="scan-quick-form">
                <input type="text" name="q" placeholder="Ketik kode / nama produk UMKM (mis. Batik, Kopi)..." required>
                <button type="submit" class="btn btn--primary">Cari</button>
            </form>
            <div class="scan-shortcuts">
                <a href="<?= BASE_URL ?>/#ppob-widget" data-close-scan>Bayar Token PLN / Tagihan</a>
                <a href="<?= BASE_URL ?>/pembeli/checkout">Klaim Voucher UMKM10</a>
            </div>
        </div>
    </div>
</div>

<script src="<?= BASE_URL ?>/public/js/main.js?v=<?= @filemtime(BASE_PATH . '/public/js/main.js') ?: 1 ?>"></script>
</body>
</html>
