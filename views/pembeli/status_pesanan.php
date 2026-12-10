<?php
require BASE_PATH . '/views/layouts/header.php';
?>

<!-- Mobile Sticky Header Status Pesanan (Persis Shopee Foto 1) -->
<div class="sh-mobile-bar">
    <a href="<?= BASE_URL ?>/pembeli/notifikasi" class="sh-mobile-bar__back" aria-label="Kembali ke Notifikasi">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
    </a>
    <h1>Status Pesanan</h1>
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
            <nav class="breadcrumb"><a href="<?= BASE_URL ?>/">Beranda</a> / <a href="<?= BASE_URL ?>/pembeli/notifikasi">Notifikasi</a> / <span>Status Pesanan</span></nav>
            <h1>Status Pesanan</h1>
        </div>
        <a href="<?= BASE_URL ?>/pembeli/riwayat" class="btn btn--primary btn--sm">Buka Pesanan Saya</a>
    </div>

    <?php if ($orders): ?>
        <div class="nt-status-full-list">
            <?php foreach ($orders as $idx => $ord):
                $stMeta = order_status_meta($ord['status'] ?? 'pending', $ord['payment_proof'] ?? null);
                $first  = $ord['items'][0] ?? null;
                $pName  = $first['name'] ?? 'Produk UMKM';
                $sName  = $first['store_name'] ?? 'Mitra UMKM';
                $st     = $ord['status'] ?? 'pending';
                $href   = ($st === 'pending' && ($ord['payment_category'] ?? '') !== 'cod')
                    ? BASE_URL . '/pembeli/pembayaran/' . (int) $ord['id']
                    : BASE_URL . '/pembeli/riwayat?status=' . rawurlencode($st);
                $headline = [
                    'completed'  => 'Pesanan Selesai',
                    'shipped'    => 'Pesanan Dikirim',
                    'processing' => 'Pesanan Dikemas',
                    'paid'       => 'Menunggu Verifikasi',
                    'pending'    => 'Menunggu Pembayaran',
                    'cancelled'  => 'Pesanan Dibatalkan',
                ][$st] ?? $stMeta['label'];
            ?>
                <a href="<?= e($href) ?>" class="nt-order-card nt-order-card--standalone <?= $idx === 0 ? 'is-unread' : '' ?>">
                    <div class="nt-order-card__body">
                        <h3><?= e($headline) ?></h3>
                        <p>
                            Pesanan <span class="nt-teal">#<?= e($ord['order_code']) ?></span> (<?= e($pName) ?>) dari <b><?= e($sName) ?></b>
                            &mdash; Total <b><?= rupiah($ord['total_amount']) ?></b>.
                        </p>
                        <div class="nt-order-card__foot">
                            <span><?= e(date('d-m-Y H:i', strtotime($ord['created_at']))) ?></span>
                            <span class="nt-order-card__link">Riwayat Status &rsaquo;</span>
                        </div>
                    </div>
                    <?php if ($first): ?>
                        <img <?= product_img_attrs($first) ?> class="nt-order-card__img" loading="lazy">
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </div>
        <p class="nt-end-caption">Sudah menampilkan semua hasil</p>
    <?php else: ?>
        <section class="card empty-state">
            <h2>Belum Ada Status Pesanan</h2>
            <p>Riwayat notifikasi status pesanan Anda akan muncul di sini setelah Anda berbelanja.</p>
            <a href="<?= BASE_URL ?>/" class="btn btn--primary">Mulai Belanja</a>
        </section>
    <?php endif; ?>
</main>
<?php require BASE_PATH . '/views/layouts/footer.php'; ?>
