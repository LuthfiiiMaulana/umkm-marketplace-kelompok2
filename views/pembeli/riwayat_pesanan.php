<?php
require BASE_PATH . '/views/layouts/header.php';
$statusLabels = [
    'pending'    => ['label' => 'Menunggu Konfirmasi', 'class' => 'is-pending'],
    'paid'       => ['label' => 'Sudah Dibayar',       'class' => 'is-paid'],
    'processing' => ['label' => 'Sedang Dikemas',      'class' => 'is-processing'],
    'shipped'    => ['label' => 'Dalam Pengiriman',    'class' => 'is-shipped'],
    'completed'  => ['label' => 'Selesai',             'class' => 'is-completed'],
    'cancelled'  => ['label' => 'Dibatalkan',          'class' => 'is-cancelled'],
];
?>
<main class="container page">
    <nav class="breadcrumb">
        <a href="<?= BASE_URL ?>/">Beranda</a> / <span>Pesanan Saya</span>
    </nav>

    <section class="shop-hero-bar">
        <div class="shop-hero-bar__left">
            <span class="shop-hero-bar__icon">
                <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            </span>
            <div>
                <h1>Riwayat &amp; Status Pesanan</h1>
                <p>Pantau perkembangan pesanan produk UMKM Anda secara transparan.</p>
            </div>
        </div>
        <div class="shop-hero-bar__right">
            <a href="<?= BASE_URL ?>/" class="btn btn--primary">Belanja Lagi</a>
        </div>
    </section>

    <?php if ($orders): ?>
        <div class="order-list">
            <?php foreach ($orders as $ord):
                $st = $statusLabels[$ord['status']] ?? ['label' => ucfirst($ord['status']), 'class' => 'is-pending'];
            ?>
                <article class="card order-card">
                    <div class="order-card__head">
                        <div class="order-card__meta">
                            <b><?= e($ord['order_code']) ?></b>
                            <span><?= e(date('d M Y, H:i', strtotime($ord['created_at']))) ?></span>
                            <span>&bull; <?= e($ord['payment_method'] ?: '-') ?></span>
                        </div>
                        <span class="status-badge <?= e($st['class']) ?>"><?= e($st['label']) ?></span>
                    </div>

                    <div class="order-card__items">
                        <?php foreach ($ord['items'] as $it): ?>
                            <div class="order-item-row">
                                <a href="<?= BASE_URL ?>/home/detail/<?= rawurlencode($it['slug']) ?>" class="order-item-row__img">
                                    <img <?= product_img_attrs($it) ?> loading="lazy">
                                </a>
                                <div class="order-item-row__info">
                                    <div class="order-item-row__store"><?= e($it['store_name']) ?> &bull; <?= e($it['city']) ?></div>
                                    <a href="<?= BASE_URL ?>/home/detail/<?= rawurlencode($it['slug']) ?>" class="order-item-row__name"><?= e($it['name']) ?></a>
                                    <div class="order-item-row__qty"><?= (int) $it['quantity'] ?> &times; <?= rupiah($it['price']) ?></div>
                                </div>
                                <div class="order-item-row__sub"><?= rupiah($it['subtotal']) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="order-card__foot">
                        <div class="order-card__addr">
                            <b>Tujuan:</b> <?= e($ord['shipping_address']) ?>
                            <?php if (!empty($ord['promo_code'])): ?>
                                <span class="order-card__promo">Voucher <?= e($ord['promo_code']) ?> (-<?= rupiah($ord['discount_amount']) ?>)</span>
                            <?php endif; ?>
                        </div>
                        <div class="order-card__total">
                            <span>Total Pesanan</span>
                            <b><?= rupiah($ord['total_amount']) ?></b>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <section class="card empty-state">
            <h2>Belum Ada Riwayat Pesanan</h2>
            <p>Anda belum memiliki transaksi. Mulai jelajahi produk-produk UMKM Nusantara sekarang.</p>
            <a href="<?= BASE_URL ?>/" class="btn btn--primary">Mulai Belanja</a>
        </section>
    <?php endif; ?>
</main>
<?php require BASE_PATH . '/views/layouts/footer.php'; ?>
