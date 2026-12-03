<?php
require BASE_PATH . '/views/layouts/header.php';
$csrf = Session::csrfToken();
$content = product_content($product);
$reviewList = !empty($reviews) ? $reviews : $content['reviews'];
$avgRating = 4.9;
if (!empty($reviews)) {
    $sum = 0;
    foreach ($reviews as $rv) { $sum += (int) ($rv['rating'] ?? 5); }
    $avgRating = round($sum / count($reviews), 1);
}
?>
<main class="container page">
    <nav class="breadcrumb">
        <a href="<?= BASE_URL ?>/">Beranda</a> /
        <a href="<?= BASE_URL ?>/?category=<?= rawurlencode($product['category_slug']) ?>"><?= e($product['category_name']) ?></a> /
        <span><?= e($product['name']) ?></span>
    </nav>

    <section class="card detail">
        <div class="detail__photo">
            <img <?= product_img_attrs($product) ?>>
        </div>

        <div class="detail__info">
            <span class="badge"><?= e($product['category_name']) ?></span>
            <h1><?= e($product['name']) ?></h1>
            <div class="detail__price"><?= rupiah($product['price']) ?></div>

            <div class="detail__stats">
                <span class="detail__rating">&#9733; <?= number_format($avgRating, 1) ?></span>
                <span class="sep">&bull;</span>
                <span><?= e(sold_label($product['sold'])) ?></span>
                <span class="sep">&bull;</span>
                <span>Stok tersedia: <b><?= (int) $product['stock'] ?></b></span>
            </div>

            <div class="store-box">
                <div class="store-box__avatar"><?= e(strtoupper(substr($product['store_name'], 0, 1))) ?></div>
                <div class="store-box__meta">
                    <div class="store-box__name">
                        <?= e($product['store_name']) ?>
                        <span class="verified-chip">
                            <img src="https://img.icons8.com/fluency/48/verified-badge.png" alt="" width="14" height="14"> Terverifikasi
                        </span>
                    </div>
                    <div class="store-box__city">Kota asal UMKM: <b><?= e($product['city']) ?></b></div>
                </div>
            </div>

            <div class="detail__actions">
                <form method="post" action="<?= BASE_URL ?>/pembeli/tambahKeranjang" class="detail__cartform">
                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                    <div class="qty-box" aria-label="Jumlah beli">
                        <button type="button" data-step="-" aria-label="Kurangi jumlah">&minus;</button>
                        <input type="number" name="quantity" value="1" min="1" max="<?= max(1, (int) $product['stock']) ?>" class="qty">
                        <button type="button" data-step="+" aria-label="Tambah jumlah">+</button>
                    </div>
                    <button type="submit" class="btn btn--primary btn--lg" <?= $product['stock'] < 1 ? 'disabled' : '' ?>>
                        <?= $product['stock'] < 1 ? 'Stok Habis' : '+ Tambah ke Keranjang' ?>
                    </button>
                </form>

                <form method="post" action="<?= BASE_URL ?>/pembeli/wishlist">
                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                    <button type="submit" class="btn btn--outline btn--lg <?= $wished ? 'is-active' : '' ?>">
                        <?= $wished ? 'Tersimpan di Favorit' : 'Simpan ke Favorit' ?>
                    </button>
                </form>
            </div>

            <div class="guarantee-box">
                <img src="https://img.icons8.com/fluency/48/verified-badge.png" alt="" width="22" height="22" class="guarantee-box__img">
                <p><?= e($content['guarantee']) ?></p>
            </div>
        </div>
    </section>

    <!-- Deskripsi lengkap, spesifikasi, dan panduan perawatan -->
    <section class="card detail-rich">
        <div class="detail-rich__col">
            <h2 class="section-label">DESKRIPSI PRODUK UMKM</h2>
            <?php foreach ($content['paragraphs'] as $para): ?>
                <p class="detail__desc"><?= e($para) ?></p>
            <?php endforeach; ?>

            <h3 class="detail-subhead">Saran Penyimpanan &amp; Perawatan</h3>
            <p class="detail__desc"><?= e($content['care']) ?></p>
        </div>

        <aside class="detail-rich__specs">
            <h2 class="section-label">SPESIFIKASI PRODUK</h2>
            <dl class="spec-list">
                <?php foreach ($content['specs'] as $label => $val): ?>
                    <div class="spec-row">
                        <dt><?= e($label) ?></dt>
                        <dd><?= e($val) ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>
        </aside>
    </section>

    <!-- Ulasan pembeli (terhubung dengan tabel reviews) -->
    <section class="card reviews">
        <div class="reviews__head">
            <h2 class="section-label">ULASAN PEMBELI (<?= count($reviewList) ?>)</h2>
            <span class="reviews__score">&#9733; <?= number_format($avgRating, 1) ?> / 5.0</span>
        </div>

        <?php if (Session::isLoggedIn() && in_array(Session::role(), ['buyer', 'seller'], true)): ?>
            <form method="post" action="<?= BASE_URL ?>/pembeli/ulasan" class="review-form">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                <div class="review-form__row">
                    <select name="rating" aria-label="Rating produk">
                        <option value="5">5 Bintang - Sangat Puas</option>
                        <option value="4">4 Bintang - Puas</option>
                        <option value="3">3 Bintang - Cukup</option>
                        <option value="2">2 Bintang - Kurang</option>
                        <option value="1">1 Bintang - Kecewa</option>
                    </select>
                    <input type="text" name="comment" placeholder="Bagikan pengalaman belanja produk UMKM ini..." required>
                    <button type="submit" class="btn btn--primary">Kirim Ulasan</button>
                </div>
            </form>
        <?php endif; ?>

        <?php if ($reviewList): ?>
            <div class="review-list">
                <?php foreach ($reviewList as $r):
                    $dateText = $r['date'] ?? (!empty($r['created_at']) ? date('d M Y', strtotime($r['created_at'])) : '');
                ?>
                    <article class="review">
                        <div class="review__avatar"><?= e(strtoupper(substr($r['name'], 0, 1))) ?></div>
                        <div class="review__body">
                            <div class="review__top">
                                <b><?= e($r['name']) ?></b>
                                <span class="review__stars"><?= str_repeat('&#9733;', max(1, min(5, (int) ($r['rating'] ?? 5)))) ?></span>
                                <?php if ($dateText !== ''): ?><span class="review__date"><?= e($dateText) ?></span><?php endif; ?>
                            </div>
                            <p><?= e($r['comment']) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="empty">Belum ada ulasan untuk produk ini.</p>
        <?php endif; ?>
    </section>

    <?php if ($related): ?>
    <section class="card recommend">
        <div class="recommend__head">
            <h2>PRODUK UMKM SERUPA</h2>
            <a href="<?= BASE_URL ?>/?category=<?= rawurlencode($product['category_slug']) ?>" class="link-red">Lihat kategori</a>
        </div>
        <div class="product-grid">
            <?php foreach ($related as $p): include BASE_PATH . '/views/layouts/product_card.php'; endforeach; ?>
        </div>
    </section>
    <?php endif; ?>
</main>
<?php require BASE_PATH . '/views/layouts/footer.php'; ?>
