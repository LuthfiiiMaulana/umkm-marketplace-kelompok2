<?php
/** Kartu produk. Variabel: $p (baris produk), opsional $activeSlug (filter kategori aktif). */
$hiddenByFilter = !empty($activeSlug) && $activeSlug !== $p['category_slug'];
?>
<a class="product-card" data-category="<?= e($p['category_slug']) ?>" <?= $hiddenByFilter ? 'hidden' : '' ?>
   href="<?= BASE_URL ?>/home/detail/<?= rawurlencode($p['slug']) ?>">
    <div class="product-card__img">
        <img <?= product_img_attrs($p) ?> loading="lazy">
    </div>
    <div class="product-card__body">
        <h3 class="product-card__name"><?= e($p['name']) ?></h3>
        <div class="product-card__price"><?= rupiah($p['price']) ?></div>
        <div class="product-card__meta">
            <span><?= e(sold_label($p['sold'])) ?></span>
            <span><?= e($p['city']) ?></span>
        </div>
    </div>
</a>
