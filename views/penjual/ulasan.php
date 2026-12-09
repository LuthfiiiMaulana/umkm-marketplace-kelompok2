<?php
require BASE_PATH . '/views/layouts/sidebar_panel.php';
?>

<div class="sp-page-head">
    <div>
        <h1>Ulasan Pembeli</h1>
        <p>Pantau penilaian dan masukan pembeli untuk seluruh produk <b><?= e($store['store_name']) ?></b>.</p>
    </div>
    <span class="sp-pill is-green" style="font-size:13.5px;padding:7px 14px">&#9733; Rating Toko: <?= number_format($stats['avg_rating'], 1) ?> / 5.0</span>
</div>

<section class="sp-card sp-box">
    <?php if ($reviews): ?>
        <div class="sp-review-list">
            <?php foreach ($reviews as $rv): ?>
                <article class="sp-review-row">
                    <img src="<?= e(product_image($rv['product_image'], $rv['product_slug'])) ?>" alt="" class="sp-thumb" onerror="this.src='<?= BASE_URL ?>/public/img/ui/placeholder.svg';">
                    <div class="sp-review-row__body">
                        <div class="sp-review-row__top">
                            <b><?= e($rv['buyer_name']) ?></b>
                            <span class="sp-stars"><?= str_repeat('&#9733;', max(1, min(5, (int) $rv['rating']))) ?></span>
                            <small><?= e(date('d M Y', strtotime($rv['created_at']))) ?></small>
                        </div>
                        <div class="sp-review-row__prod">Produk: <a href="<?= BASE_URL ?>/home/detail/<?= rawurlencode($rv['product_slug']) ?>"><?= e($rv['product_name']) ?></a></div>
                        <p><?= e($rv['comment']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="sp-empty">Belum ada ulasan pembeli yang masuk untuk produk toko Anda.</p>
    <?php endif; ?>
</section>

<?php require BASE_PATH . '/views/layouts/sidebar_panel_close.php'; ?>
