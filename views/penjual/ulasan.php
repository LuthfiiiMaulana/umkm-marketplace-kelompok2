<?php
require BASE_PATH . '/views/layouts/sidebar_panel.php';
$csrf = Session::csrfToken();
?>

<div class="sp-page-head">
    <div>
        <h1>Ulasan Pembeli</h1>
        <p>Pantau penilaian dan balas ulasan pembeli untuk seluruh produk <b><?= e($store['store_name']) ?></b>.</p>
    </div>
    <span class="sp-pill is-green" style="font-size:13.5px;padding:7px 14px">&#9733; Rating Toko: <?= number_format($stats['avg_rating'], 1) ?> / 5.0</span>
</div>

<section class="sp-card sp-box">
    <?php if ($reviews): ?>
        <div class="sp-review-list">
            <?php foreach ($reviews as $rv):
                $bName = !empty($rv['is_anonymous']) ? 'Pembeli Anonim' : ($rv['buyer_name'] ?? 'Pembeli');
                $rvPhotos = !empty($rv['photos']) ? json_decode((string) $rv['photos'], true) : [];
                $hasReply = trim((string) ($rv['seller_reply'] ?? '')) !== '';
            ?>
                <article class="sp-review-row">
                    <img src="<?= e(product_image($rv['product_image'], $rv['product_slug'])) ?>" alt="" class="sp-thumb" onerror="this.src='<?= BASE_URL ?>/public/img/ui/placeholder.svg';">
                    <div class="sp-review-row__body" style="flex:1;min-width:0">
                        <div class="sp-review-row__top">
                            <b><?= e($bName) ?></b>
                            <span class="sp-stars"><?= str_repeat('&#9733;', max(1, min(5, (int) $rv['rating']))) ?></span>
                            <small><?= e(date('d M Y', strtotime($rv['created_at']))) ?></small>
                        </div>
                        <div class="sp-review-row__prod">Produk: <a href="<?= BASE_URL ?>/home/detail/<?= rawurlencode($rv['product_slug']) ?>"><?= e($rv['product_name']) ?></a></div>
                        <p style="white-space:pre-line"><?= e($rv['comment']) ?></p>

                        <?php if (is_array($rvPhotos) && $rvPhotos): ?>
                            <div style="display:flex;gap:6px;flex-wrap:wrap;margin-top:8px">
                                <?php foreach ($rvPhotos as $ph): ?>
                                    <img src="<?= e($ph) ?>" alt="Foto ulasan" style="width:52px;height:52px;object-fit:cover;border-radius:7px;border:1px solid #EAECF2">
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($hasReply): ?>
                            <div class="sp-seller-reply-box">
                                <div class="sp-seller-reply-box__head">
                                    <b>Balasan Toko Anda</b>
                                    <?php if (!empty($rv['seller_reply_at'])): ?>
                                        <small><?= e(date('d M Y, H:i', strtotime($rv['seller_reply_at']))) ?></small>
                                    <?php endif; ?>
                                </div>
                                <p style="white-space:pre-line"><?= e($rv['seller_reply']) ?></p>
                            </div>
                        <?php endif; ?>

                        <div style="margin-top:9px">
                            <button type="button" class="sp-btn-xs sp-btn-xs--edit js-toggle-reply" data-target="reply-form-<?= (int) $rv['id'] ?>">
                                <?= $hasReply ? 'Edit Balasan' : 'Balas Ulasan' ?>
                            </button>
                        </div>

                        <form method="post" action="<?= BASE_URL ?>/penjual/balasUlasan" class="sp-reply-form" id="reply-form-<?= (int) $rv['id'] ?>" hidden>
                            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                            <input type="hidden" name="review_id" value="<?= (int) $rv['id'] ?>">
                            <textarea name="seller_reply" rows="2" maxlength="500" placeholder="Tulis balasan ramah untuk pembeli (mis. terima kasih atas ulasannya!)..." required><?= e($rv['seller_reply'] ?? '') ?></textarea>
                            <div class="sp-reply-form__actions">
                                <button type="button" class="sp-btn sp-btn--outline sp-btn--sm js-toggle-reply" data-target="reply-form-<?= (int) $rv['id'] ?>">Batal</button>
                                <button type="submit" class="sp-btn sp-btn--primary sp-btn--sm">Kirim Balasan</button>
                            </div>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="sp-empty">Belum ada ulasan pembeli yang masuk untuk produk toko Anda.</p>
    <?php endif; ?>
</section>

<script>
(function () {
    document.addEventListener('click', function (ev) {
        var btn = ev.target.closest('.js-toggle-reply');
        if (!btn) return;
        var form = document.getElementById(btn.getAttribute('data-target') || '');
        if (!form) return;
        form.hidden = !form.hidden;
        if (!form.hidden) {
            var ta = form.querySelector('textarea');
            if (ta) ta.focus();
        }
    });
})();
</script>

<?php require BASE_PATH . '/views/layouts/sidebar_panel_close.php'; ?>
