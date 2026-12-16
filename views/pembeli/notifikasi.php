<?php
require BASE_PATH . '/views/layouts/header.php';

// Siapkan teks notifikasi status pesanan dinamis
$statusCopy = static function (array $ord): array {
    $st   = $ord['status'] ?? 'pending';
    $code = $ord['order_code'] ?? '';
    $first = $ord['items'][0] ?? null;
    $pName = $first['name'] ?? 'Produk UMKM';
    $sName = $first['store_name'] ?? 'Mitra UMKM';
    $date  = !empty($ord['created_at']) ? date('d-m-Y H:i', strtotime($ord['created_at'])) : '';

    switch ($st) {
        case 'completed':
            return [
                'title'  => 'Pesanan Selesai',
                'body'   => "Pesanan <b>#{$code}</b> ({$pName}) dari <b>{$sName}</b> telah selesai. Terima kasih telah mendukung UMKM lokal!",
                'accent' => 'Pesanan berhasil diterima',
                'href'   => BASE_URL . '/pembeli/riwayat?status=completed',
                'time'   => $date,
                'unread' => true,
            ];
        case 'shipped':
            return [
                'title'  => 'Pesanan Sedang Dikirim',
                'body'   => "Paket <b>#{$code}</b> ({$pName}) sedang dalam perjalanan ke alamat Anda. Konfirmasi penerimaan saat paket tiba.",
                'accent' => 'Sedang diantar kurir',
                'href'   => BASE_URL . '/pembeli/riwayat?status=shipped',
                'time'   => $date,
                'unread' => true,
            ];
        case 'processing':
            return [
                'title'  => 'Pesanan Sedang Dikemas',
                'body'   => "Pembayaran untuk <b>#{$code}</b> telah terkonfirmasi. <b>{$sName}</b> sedang menyiapkan pesanan Anda.",
                'accent' => 'Sedang diproses penjual',
                'href'   => BASE_URL . '/pembeli/riwayat?status=processing',
                'time'   => $date,
                'unread' => true,
            ];
        case 'paid':
            return [
                'title'  => 'Menunggu Verifikasi Pembayaran',
                'body'   => "Bukti transfer untuk <b>#{$code}</b> telah kami terima dan sedang diperiksa oleh <b>{$sName}</b>.",
                'accent' => 'Bukti bayar terkirim',
                'href'   => BASE_URL . '/pembeli/riwayat?status=paid',
                'time'   => $date,
                'unread' => true,
            ];
        case 'cancelled':
            return [
                'title'  => 'Pesanan Dibatalkan',
                'body'   => "Pesanan <b>#{$code}</b> telah dibatalkan. Jelajahi kembali produk UMKM pilihan lainnya di beranda.",
                'accent' => 'Dibatalkan',
                'href'   => BASE_URL . '/pembeli/riwayat',
                'time'   => $date,
                'unread' => false,
            ];
        default:
            $dl = !empty($ord['payment_deadline']) ? date('d-m-Y H:i', strtotime($ord['payment_deadline'])) : '24 jam';
            return [
                'title'  => 'Menunggu Pembayaran',
                'body'   => "Selesaikan pembayaran untuk <b>#{$code}</b> paling lambat <span class=\"nt-teal\">{$dl}</span> agar pesanan segera diproses.",
                'accent' => 'Segera bayar',
                'href'   => BASE_URL . '/pembeli/pembayaran/' . (int) $ord['id'],
                'time'   => $date,
                'unread' => true,
            ];
    }
};

// Susun daftar feed Update Terbaru (Promo, Update Barang, Event UMKM, Keuangan)
$updates = [];
foreach ($promos as $pr) {
    $updates[] = [
        'cat'   => 'promo',
        'svg'   => 'voucher',
        'title' => 'Voucher ' . $pr['code'] . ' — Diskon ' . (int) $pr['discount_percent'] . '%!',
        'desc'  => ($pr['title'] ?: 'Promo Spesial UMKM') . '. Gunakan kode ' . $pr['code'] . ' saat checkout dengan minimal belanja ' . rupiah($pr['min_purchase']) . '.',
        'time'  => 'Berlaku s.d. ' . date('d M Y', strtotime($pr['valid_until'])),
        'href'  => BASE_URL . '/pembeli/keranjang',
        'cta'   => 'Pakai Voucher',
    ];
}
foreach (array_slice($newProducts, 0, 3) as $np) {
    $updates[] = [
        'cat'   => 'barang',
        'icon'  => product_image($np['image'] ?? null, $np['slug'] ?? '', $np['name'] ?? '', $np['category_slug'] ?? ''),
        'title' => 'Produk Baru UMKM: ' . $np['name'],
        'desc'  => 'Baru hadir dari ' . ($np['store_name'] ?? 'Mitra UMKM') . ' (' . ($np['city'] ?? 'Indonesia') . ') dengan harga ' . rupiah($np['price']) . '. Stok terbatas!',
        'time'  => 'Update Katalog Hari Ini',
        'href'  => BASE_URL . '/home/detail/' . rawurlencode($np['slug']),
        'cta'   => 'Lihat Produk',
    ];
}
$updates[] = [
    'cat'   => 'event',
    'svg'   => 'lokal',
    'title' => 'Festival Belanja Karya Rakyat & Gratis Ongkir UMKM',
    'desc'  => 'Nikmati subsidi Gratis Ongkir Reguler UMKM untuk seluruh pembelian produk pengrajin lokal Nusantara hari ini!',
    'time'  => 'Event Mingguan SIRakyat',
    'href'  => BASE_URL . '/#promo-section',
    'cta'   => 'Jelajahi Promo',
];
$updates[] = [
    'cat'   => 'keuangan',
    'svg'   => 'security',
    'title' => 'Perlindungan Rekening Bersama SIRakyat Marketplace',
    'desc'  => 'Pembayaran via Transfer Bank (BCA, BRI, Mandiri) & E-Wallet (OVO, DANA, GoPay) aman di rekening bersama hingga pesanan Anda terima.',
    'time'  => 'Info Keuangan',
    'href'  => BASE_URL . '/pembeli/riwayat',
    'cta'   => 'Lihat Pesanan',
];

$orderCount = count($orders);
?>

<!-- Mobile Sticky Header Notifikasi (Persis Shopee) -->
<div class="sh-mobile-bar">
    <a href="<?= BASE_URL ?>/" class="sh-mobile-bar__back" aria-label="Kembali">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
    </a>
    <h1>Notifikasi</h1>
    <div class="sh-mobile-bar__right">
        <a href="<?= BASE_URL ?>/pembeli/keranjang" class="sh-mobile-bar__icon" aria-label="Keranjang">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>
            <?php if (!empty($cartCount)): ?><span><?= (int) $cartCount ?></span><?php endif; ?>
        </a>
    </div>
</div>

<main class="container page nt-page">
    <div class="nt-desktop-head">
        <div>
            <nav class="breadcrumb"><a href="<?= BASE_URL ?>/">Beranda</a> / <span>Notifikasi</span></nav>
            <h1>Notifikasi Saya</h1>
        </div>
        <div class="nt-desktop-head__actions">
            <a href="<?= BASE_URL ?>/pembeli/riwayat" class="btn btn--outline btn--sm">Lihat Pesanan Saya</a>
            <button type="button" class="btn btn--primary btn--sm" id="nt-mark-read-top">Tandai Semua Dibaca</button>
        </div>
    </div>

    <!-- Banner Info Notifikasi (Persis Shopee, bisa ditutup) -->
    <div class="nt-tip-banner" id="nt-tip-banner">
        <span class="nt-tip-banner__icon">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
        </span>
        <p>Dapatkan pembaruan real-time untuk status pesanan, promo voucher UMKM, dan produk terbaru SIRakyat.</p>
        <button type="button" class="nt-tip-banner__close" id="nt-close-tip" aria-label="Tutup">&times;</button>
    </div>

    <!-- Bagian 1: Status Pesanan (Kartu Produk di Kanan + Lihat Semua) -->
    <section class="card nt-section">
        <div class="nt-section__head">
            <div class="nt-section__title">
                <h2>Status Pesanan</h2>
                <?php if ($orderCount > 0): ?>
                    <span class="nt-count-badge" id="nt-order-badge"><?= $orderCount ?></span>
                <?php endif; ?>
            </div>
            <a href="<?= BASE_URL ?>/pembeli/statusPesanan" class="nt-see-all">Lihat Semua &rsaquo;</a>
        </div>

        <?php if ($orders): ?>
            <div class="nt-order-list">
                <?php foreach (array_slice($orders, 0, 2) as $ord):
                    $info  = $statusCopy($ord);
                    $first = $ord['items'][0] ?? null;
                ?>
                    <a href="<?= e($info['href']) ?>" class="nt-order-card <?= $info['unread'] ? 'is-unread' : '' ?>">
                        <div class="nt-order-card__body">
                            <h3><?= e($info['title']) ?></h3>
                            <p><?= $info['body'] ?></p>
                            <div class="nt-order-card__foot">
                                <span><?= e($info['time']) ?></span>
                                <span class="nt-order-card__link">Lihat Pesanan &rsaquo;</span>
                            </div>
                        </div>
                        <?php if ($first): ?>
                            <img <?= product_img_attrs($first) ?> class="nt-order-card__img" loading="lazy">
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="nt-empty-inline">
                Belum ada pembaruan status pesanan. <a href="<?= BASE_URL ?>/" class="link-red">Mulai belanja produk UMKM &rarr;</a>
            </div>
        <?php endif; ?>
    </section>

    <!-- Bagian 2: Update Terbaru (5 Tab Ikon Gaya Shopee: Pilihan Teratas, Promo, Update Barang, Event, Keuangan) -->
    <section class="card nt-section">
        <div class="nt-section__head">
            <h2>Update Terbaru</h2>
            <button type="button" class="nt-mark-btn" id="nt-mark-read">Tandai Sudah Dibaca</button>
        </div>

        <div class="nt-cat-tabs" id="nt-cat-tabs" role="tablist">
            <button type="button" class="nt-cat-tab is-active" data-nt-filter="all">
                <span class="nt-cat-tab__ic">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"/></svg>
                    <em class="nt-tab-badge"><?= count($updates) ?></em>
                </span>
                <span>Pilihan Teratas</span>
            </button>
            <button type="button" class="nt-cat-tab" data-nt-filter="promo">
                <span class="nt-cat-tab__ic">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M13 5v2M13 17v2M13 11v2"/></svg>
                </span>
                <span>Promo SIRakyat</span>
            </button>
            <button type="button" class="nt-cat-tab" data-nt-filter="barang">
                <span class="nt-cat-tab__ic">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                </span>
                <span>Update Barang</span>
            </button>
            <button type="button" class="nt-cat-tab" data-nt-filter="event">
                <span class="nt-cat-tab__ic">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </span>
                <span>Event UMKM</span>
            </button>
            <button type="button" class="nt-cat-tab" data-nt-filter="keuangan">
                <span class="nt-cat-tab__ic">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                </span>
                <span>Keuangan</span>
            </button>
        </div>

        <div class="nt-feed" id="nt-feed">
            <?php foreach ($updates as $up): ?>
                <a href="<?= e($up['href']) ?>" class="nt-feed-item is-unread" data-nt-cat="<?= e($up['cat']) ?>">
                    <div class="nt-feed-item__thumb">
                        <?php if (!empty($up['svg'])): ?>
                            <?= service_flat_svg($up['svg']) ?>
                        <?php else: ?>
                            <img src="<?= e($up['icon']) ?>" alt="" onerror="this.src='<?= BASE_URL ?>/public/img/ui/placeholder.svg';">
                        <?php endif; ?>
                    </div>
                    <div class="nt-feed-item__body">
                        <b><?= e($up['title']) ?></b>
                        <p><?= e($up['desc']) ?></p>
                        <div class="nt-feed-item__foot">
                            <span><?= e($up['time']) ?></span>
                            <em><?= e($up['cta']) ?> &rsaquo;</em>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<script>
(function () {
    var tip = document.getElementById('nt-tip-banner');
    var closeTip = document.getElementById('nt-close-tip');
    if (tip && closeTip) {
        closeTip.addEventListener('click', function () { tip.hidden = true; });
    }

    var tabs = document.querySelectorAll('#nt-cat-tabs [data-nt-filter]');
    var items = document.querySelectorAll('#nt-feed .nt-feed-item');
    tabs.forEach(function (t) {
        t.addEventListener('click', function () {
            tabs.forEach(function (x) { x.classList.remove('is-active'); });
            t.classList.add('is-active');
            var cat = t.getAttribute('data-nt-filter') || 'all';
            items.forEach(function (it) {
                it.hidden = !(cat === 'all' || it.getAttribute('data-nt-cat') === cat);
            });
        });
    });

    function markAllRead() {
        document.querySelectorAll('.nt-order-card.is-unread, .nt-feed-item.is-unread').forEach(function (el) {
            el.classList.remove('is-unread');
        });
        document.querySelectorAll('.nt-tab-badge, #nt-order-badge').forEach(function (b) { b.hidden = true; });
        var btn = document.getElementById('nt-mark-read');
        if (btn) btn.textContent = 'Semua Sudah Dibaca ✓';
    }
    var m1 = document.getElementById('nt-mark-read');
    var m2 = document.getElementById('nt-mark-read-top');
    if (m1) m1.addEventListener('click', markAllRead);
    if (m2) m2.addEventListener('click', markAllRead);
})();
</script>
<?php require BASE_PATH . '/views/layouts/footer.php'; ?>
