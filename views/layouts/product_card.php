<?php
/** Kartu produk gaya Tokopedia (Mobile & Desktop). Variabel: $p (baris produk), opsional $activeSlug. */
$hiddenByFilter = !empty($activeSlug) && $activeSlug !== $p['category_slug'];
$tk = tokopedia_card_meta($p);
$soldNum = (int) ($p['sold'] ?? 0);
$soldShort = $soldNum >= 1000 ? number_format($soldNum / 1000, 1, ',', '') . 'rb+' : ($soldNum > 0 ? $soldNum . '+' : 'Baru');
?>
<article class="product-card tk-card" data-category="<?= e($p['category_slug']) ?>" <?= $hiddenByFilter ? 'hidden' : '' ?>>
    <?php if (Session::role() !== 'admin'): ?>
    <form method="post" action="<?= BASE_URL ?>/pembeli/wishlist" class="product-card__wish-form">
        <input type="hidden" name="csrf" value="<?= e(Session::csrfToken()) ?>">
        <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
        <input type="hidden" name="redirect_to" value="home">
        <button type="submit" class="product-card__wish" title="Simpan ke Favorit" aria-label="Simpan <?= e($p['name']) ?> ke Favorit">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
        </button>
    </form>
    <?php endif; ?>

    <a class="product-card__link" href="<?= BASE_URL ?>/home/detail/<?= rawurlencode($p['slug']) ?>">
        <div class="product-card__img">
            <img <?= product_img_attrs($p) ?> loading="lazy">
            <span class="tk-disc-badge"><?= (int) $tk['discount'] ?>%</span>
            <span class="tk-ongkir-ribbon">GRATIS ONGKIR</span>
        </div>

        <div class="product-card__body tk-card__body">
            <h3 class="product-card__name"><?= e($p['name']) ?></h3>
            <div class="product-card__price tk-card__price"><?= rupiah($p['price']) ?></div>

            <div class="tk-chips">
                <span class="tk-chip tk-chip--pink"><?= $tk['is_new'] ? 'Pembeli Baru' : 'Harga Diskon' ?></span>
                <?php if ($tk['cod']): ?>
                    <span class="tk-chip tk-chip--gray">Bisa COD</span>
                <?php endif; ?>
            </div>

            <div class="tk-bonus-pill">Hemat s.d <?= (int) $tk['bonus'] ?>% Pakai Voucher</div>

            <div class="tk-rating-row">
                <span class="tk-star">&#9733;</span>
                <span><?= e($tk['rating']) ?></span>
                <span class="tk-dot">&bull;</span>
                <span><?= e($soldShort) ?> terjual</span>
            </div>

            <div class="tk-store-row">
                <?php $sLogoUrl = store_logo_url($p['store_logo'] ?? null); ?>
                <?php if ($sLogoUrl !== ''): ?>
                    <img src="<?= e($sLogoUrl) ?>"
                         alt="" class="tk-store-logo" loading="lazy"
                         onerror="this.style.display='none';this.nextElementSibling.style.display='inline-flex';">
                    <span class="tk-verified-badge" style="display:none" aria-hidden="true">&#10003;</span>
                <?php else: ?>
                    <span class="tk-verified-badge" aria-hidden="true">&#10003;</span>
                <?php endif; ?>
                <span class="tk-store-city"><?= e($p['city']) ?> &middot; <?= e($p['store_name']) ?></span>
            </div>
        </div>
    </a>
</article>
