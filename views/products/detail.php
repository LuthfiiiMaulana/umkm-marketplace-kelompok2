<?php
require BASE_PATH . '/views/layouts/header.php';
$csrf = Session::csrfToken();
$content = product_content($product);
$reviewList = $reviews ?? [];
$storeLogoSrc = store_logo_url($product['store_logo'] ?? null);

// Hitung statistik distribusi bintang 5..1 dari ulasan nyata di database
$totalReviews = count($reviewList);
$counts = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
$sumRating = 0;
$verifiedCount = 0;
$photoCount = 0;
foreach ($reviewList as $rv) {
    $rt = max(1, min(5, (int) ($rv['rating'] ?? 5)));
    $counts[$rt]++;
    $sumRating += $rt;
    if (!empty($rv['verified'])) $verifiedCount++;
    if (!empty($rv['photos'])) $photoCount++;
}
$avgRating = $totalReviews > 0 ? round($sumRating / $totalReviews, 1) : 0;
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
                <span class="detail__rating">&#9733; <?= $totalReviews > 0 ? number_format($avgRating, 1) : 'Baru' ?></span>
                <span class="sep">&bull;</span>
                <span><?= $totalReviews ?> ulasan</span>
                <span class="sep">&bull;</span>
                <span><?= e(sold_label($product['sold'])) ?></span>
                <span class="sep">&bull;</span>
                <span>Stok tersedia: <b><?= (int) $product['stock'] ?></b></span>
            </div>

            <div class="store-box">
                <div class="store-box__avatar">
                    <?php if ($storeLogoSrc !== ''): ?>
                        <img src="<?= e($storeLogoSrc) ?>"
                             alt="<?= e($product['store_name']) ?>"
                             onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                        <span style="display:none"><?= e(strtoupper(substr($product['store_name'], 0, 1))) ?></span>
                    <?php else: ?>
                        <span><?= e(strtoupper(substr($product['store_name'], 0, 1))) ?></span>
                    <?php endif; ?>
                </div>
                <div class="store-box__meta">
                    <div class="store-box__name">
                        <?= e($product['store_name']) ?>
                        <span class="verified-chip">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l2.4 2.2 3.2-.4.9 3.1 2.8 1.6-.9 3.1.9 3.1-2.8 1.6-.9 3.1-3.2-.4L12 22l-2.4-2.2-3.2.4-.9-3.1-2.8-1.6.9-3.1-.9-3.1 2.8-1.6.9-3.1 3.2.4L12 2zm-1.2 13.2l5-5-1.4-1.4-3.6 3.6-1.6-1.6-1.4 1.4 3 3z"/></svg>
                            Terverifikasi
                        </span>
                    </div>
                    <div class="store-box__city">Kota asal UMKM: <b><?= e($product['city']) ?></b></div>
                </div>
            </div>

            <?php if (Session::role() === 'admin'): ?>
                <div class="detail__actions">
                    <a href="<?= BASE_URL ?>/admin/produk" class="btn btn--lg" style="background:#0b4a36;color:#fff;">Kelola Produk di Panel Admin</a>
                </div>
            <?php else: ?>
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
            <?php endif; ?>

            <div class="guarantee-box">
                <span class="guarantee-box__svg" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L4 5v6.09c0 5.05 3.41 9.76 8 10.91 4.59-1.15 8-5.86 8-10.91V5l-8-3zm-1 14.5l-3.5-3.5 1.41-1.41L11 13.67l4.59-4.59L17 10.5 11 16.5z"/></svg>
                </span>
                <p><?= e($content['guarantee']) ?></p>
            </div>
        </div>
    </section>

    <!-- Deskripsi lengkap, spesifikasi, dan panduan perawatan -->
    <section class="card detail-rich">
        <div class="detail-rich__col">
            <h2 class="section-label">DESKRIPSI PRODUK UMKM</h2>
            <?php foreach ($content['paragraphs'] as $para): ?>
                <p class="detail__desc"><?= nl2br(e($para)) ?></p>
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

    <!-- Rating & Reviews Persis Referensi Modern (Distribusi Bar, Filter Pill, Kartu Ulasan + Foto) -->
    <section class="card rr-section" id="rating-reviews">
        <div class="rr-head">
            <h2>Rating &amp; Reviews</h2>
            <span class="rr-subnote">Ulasan terverifikasi dari pembeli SIRakyat Marketplace</span>
        </div>

        <!-- Ringkasan Distribusi Bintang 5..1 + Skor Besar -->
        <div class="rr-summary">
            <div class="rr-bars">
                <?php for ($star = 5; $star >= 1; $star--):
                    $pct = $totalReviews > 0 ? round(($counts[$star] / $totalReviews) * 100) : 0;
                ?>
                    <div class="rr-bar-row">
                        <span class="rr-bar-num"><?= $star ?></span>
                        <div class="rr-bar-track">
                            <div class="rr-bar-fill" style="width:<?= $pct ?>%"></div>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>

            <div class="rr-score-box">
                <div class="rr-score-big"><?= number_format($avgRating, 1) ?></div>
                <div class="rr-score-stars" aria-label="Rating <?= number_format($avgRating, 1) ?> dari 5">
                    <?php for ($s = 1; $s <= 5; $s++): ?>
                        <span class="<?= $s <= round($avgRating) ? 'is-on' : '' ?>">&#9733;</span>
                    <?php endfor; ?>
                </div>
                <div class="rr-score-count"><?= $totalReviews ?> ulasan</div>
            </div>
        </div>

        <!-- Bar Pill Filter & Urutkan Ulasan -->
        <div class="rr-filters" id="rr-filters">
            <button type="button" class="rr-pill is-active" data-rr-filter="all">Semua Ulasan</button>
            <button type="button" class="rr-pill" data-rr-filter="verified">Terverifikasi <span><?= $verifiedCount ?></span></button>
            <button type="button" class="rr-pill" data-rr-filter="photos">Dengan Foto <span><?= $photoCount ?></span></button>
            <button type="button" class="rr-pill" data-rr-filter="newest">Terbaru</button>
            <button type="button" class="rr-pill" data-rr-filter="highest">Rating Tertinggi</button>
            <button type="button" class="rr-pill" data-rr-filter="lowest">Rating Terendah</button>
        </div>

        <!-- Daftar Kartu Ulasan Nyata Pembeli -->
        <?php if ($reviewList): ?>
        <div class="rr-list" id="rr-list">
            <?php foreach ($reviewList as $idx => $r):
                $rt = max(1, min(5, (int) ($r['rating'] ?? 5)));
                $hasPhotos = !empty($r['photos']);
                $isVerified = !empty($r['verified']);
            ?>
                <article class="rr-card"
                         data-verified="<?= $isVerified ? '1' : '0' ?>"
                         data-photos="<?= $hasPhotos ? '1' : '0' ?>"
                         data-rating="<?= $rt ?>"
                         data-days="<?= (int) ($r['days_ago'] ?? ($idx + 1)) ?>"
                         data-idx="<?= $idx ?>">
                    <div class="rr-card__head">
                        <div class="rr-card__user">
                            <span class="rr-avatar">
                                <?php if (!empty($r['avatar'])): ?>
                                    <img src="<?= e($r['avatar']) ?>" alt="<?= e($r['name']) ?>" loading="lazy"
                                         onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                                    <span style="display:none"><?= e(strtoupper(substr($r['name'], 0, 1))) ?></span>
                                <?php else: ?>
                                    <span><?= e(strtoupper(substr($r['name'], 0, 1))) ?></span>
                                <?php endif; ?>
                            </span>
                            <div>
                                <div class="rr-name"><?= e($r['name']) ?></div>
                                <div class="rr-date"><?= e($r['date'] ?? 'Baru saja') ?></div>
                            </div>
                        </div>
                        <span class="rr-badge <?= $isVerified ? 'is-verified' : 'is-unverified' ?>">
                            <?= $isVerified ? 'Pembelian Terverifikasi' : 'Pembeli' ?>
                        </span>
                    </div>

                    <?php if (!empty($r['tags'])): ?>
                        <div class="rr-tags">
                            <?php foreach ($r['tags'] as $tg): ?>
                                <span class="rr-tag-chip"><?= e($tg) ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <p class="rr-comment"><?= nl2br(e($r['comment'])) ?></p>

                    <?php if ($hasPhotos): ?>
                        <div class="rr-photos">
                            <?php foreach ($r['photos'] as $ph): ?>
                                <button type="button" class="rr-photo-btn" data-zoom-photo="<?= e($ph) ?>" aria-label="Perbesar foto ulasan">
                                    <img src="<?= e($ph) ?>" alt="Foto ulasan <?= e($r['name']) ?>" loading="lazy"
                                         onerror="this.parentElement.style.display='none';">
                                </button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($r['seller_reply'])): ?>
                        <div class="rr-seller-reply">
                            <div class="rr-seller-reply__head">
                                <b>Balasan Penjual &middot; <?= e($product['store_name']) ?></b>
                                <?php if (!empty($r['seller_reply_at'])): ?>
                                    <span><?= e($r['seller_reply_at']) ?></span>
                                <?php endif; ?>
                            </div>
                            <p><?= nl2br(e($r['seller_reply'])) ?></p>
                        </div>
                    <?php endif; ?>

                    <div class="rr-card__foot">
                        <div class="rr-card__stars">
                            <?php for ($s = 1; $s <= 5; $s++): ?>
                                <span class="<?= $s <= $rt ? 'is-on' : '' ?>">&#9733;</span>
                            <?php endfor; ?>
                        </div>
                        <span class="rr-card__label"><?= number_format($rt, 1) ?> bintang</span>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <p class="empty" id="rr-empty" hidden>Belum ada ulasan yang cocok dengan filter ini.</p>
        <?php else: ?>
            <div class="rr-empty-real">
                <p>Belum ada ulasan untuk produk ini. Selesaikan pesanan Anda untuk menjadi pembeli pertama yang memberikan ulasan.</p>
            </div>
        <?php endif; ?>
    </section>

    <?php if ($related): ?>
    <section class="card recommend">
        <div class="recommend__head">
            <h2>PRODUK UMKM SERUPA</h2>
            <a href="<?= BASE_URL ?>/?category=<?= rawurlencode($product['category_slug']) ?>" class="link-red">Lihat kategori</a>
        </div>
        <div class="product-grid tk-grid">
            <?php foreach ($related as $p): include BASE_PATH . '/views/layouts/product_card.php'; endforeach; ?>
        </div>
    </section>
    <?php endif; ?>
</main>

<!-- Lightbox Zoom Foto Ulasan -->
<div class="rr-lightbox" id="rr-lightbox" hidden role="dialog" aria-modal="true" aria-label="Foto ulasan pembeli">
    <div class="rr-lightbox__backdrop" data-close-lightbox></div>
    <div class="rr-lightbox__content">
        <button type="button" class="rr-lightbox__close" data-close-lightbox aria-label="Tutup">&times;</button>
        <img id="rr-lightbox-img" src="" alt="Foto ulasan">
    </div>
</div>

<?php require BASE_PATH . '/views/layouts/footer.php'; ?>
