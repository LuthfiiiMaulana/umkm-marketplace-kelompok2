<?php
require BASE_PATH . '/views/layouts/header.php';
$csrf = Session::csrfToken();
$firstName = explode(' ', trim($user['name'] ?? (Session::user()['name'] ?? 'Pembeli')))[0];
?>
<main class="container page rupa-wish-page">

    <!-- Header Khusus Mobile Persis Referensi (← Wishlist | Ubah) -->
    <div class="rw-mobile-bar">
        <a href="<?= BASE_URL ?>/" class="rw-mobile-bar__back" aria-label="Kembali ke beranda">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        </a>
        <h1>Wishlist</h1>
        <?php if ($items): ?>
            <button type="button" class="rw-edit-toggle" data-wish-edit-toggle>Ubah</button>
        <?php else: ?>
            <span></span>
        <?php endif; ?>
    </div>

    <div class="rw-layout">
        <!-- Sidebar Kiri Desktop (Persis Referensi Ruparupa Desktop, Tema Merah & Putih SIRakyat) -->
        <aside class="rw-sidebar">
            <div class="card rw-member-card">
                <div class="rw-member-card__top">
                    <div class="rw-brand-rewards">
                        <span class="rw-rewards-title">SIRakyat <b>rewards</b></span>
                        <span class="rw-tier-badge">Member</span>
                    </div>
                    <div class="rw-member-name"><?= e($user['name'] ?? (Session::user()['name'] ?? 'Pembeli')) ?></div>
                </div>
                <div class="rw-member-rows">
                    <a href="<?= BASE_URL ?>/pembeli/checkout" class="rw-member-row">
                        <span class="rw-member-row__icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                        </span>
                        <div>
                            <b>Voucher Saya</b>
                            <span><?= (int) ($promoCount ?? 2) ?> voucher UMKM siap pakai</span>
                        </div>
                        <span class="rw-chevron">&rsaquo;</span>
                    </a>
                    <a href="<?= BASE_URL ?>/#ppob-widget" class="rw-member-row">
                        <span class="rw-member-row__icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                        </span>
                        <div>
                            <b>Layanan PPOB Rakyat</b>
                            <span>Bayar listrik PLN, pulsa &amp; PDAM</span>
                        </div>
                        <span class="rw-chevron">&rsaquo;</span>
                    </a>
                </div>
            </div>

            <div class="card rw-menu-card">
                <div class="rw-menu-heading">Aktivitas</div>
                <a href="<?= BASE_URL ?>/pembeli/riwayat" class="rw-menu-link">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                    <span>Riwayat Transaksi</span>
                </a>
                <a href="<?= BASE_URL ?>/pembeli/favorit" class="rw-menu-link is-active">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                    <span>Wishlist</span>
                </a>
                <a href="<?= BASE_URL ?>/pembeli/keranjang" class="rw-menu-link">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>
                    <span>Keranjang Belanja</span>
                </a>
                <a href="<?= BASE_URL ?>/#promo-section" class="rw-menu-link">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="15" x2="15.01" y2="15"/></svg>
                    <span>Promo Menarik</span>
                    <span class="rw-new-tag">HOT</span>
                </a>

                <div class="rw-menu-heading">Akun</div>
                <a href="<?= BASE_URL ?>/pembeli/akun" class="rw-menu-link">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    <span>Pengaturan Akun Saya</span>
                </a>
                <a href="<?= BASE_URL ?>/penjual" class="rw-menu-link">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    <span>Pusat Penjual UMKM</span>
                </a>
            </div>
        </aside>

        <!-- Konten Utama Wishlist -->
        <div class="rw-main">
            <section class="card rw-panel" id="rw-panel">
                <div class="rw-panel__head">
                    <div>
                        <h1 class="rw-desktop-title">Wishlist</h1>
                        <p class="rw-note">*Perbedaan harga mungkin terjadi, harga terbaru tertera pada halaman detail produk</p>
                    </div>
                    <?php if ($items): ?>
                        <button type="button" class="rw-edit-toggle rw-edit-toggle--desktop" data-wish-edit-toggle>Ubah</button>
                    <?php endif; ?>
                </div>

                <?php if ($items): ?>
                    <!-- Toolbar Pencarian, Filter & Urutkan (Persis Referensi Desktop & Mobile) -->
                    <div class="rw-toolbar">
                        <div class="rw-search">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                            <input type="text" id="rw-search-input" placeholder="Cari wishlist" autocomplete="off">
                            <button type="button" id="rw-search-clear" class="rw-search__clear" hidden aria-label="Hapus pencarian">&times;</button>
                        </div>
                        <div class="rw-toolbar__btns">
                            <button type="button" class="rw-tool-btn" id="rw-open-filter">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/></svg>
                                <span>Filter</span>
                            </button>
                            <button type="button" class="rw-tool-btn" id="rw-open-sort">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="6" y1="12" x2="18" y2="12"/><line x1="9" y1="18" x2="15" y2="18"/></svg>
                                <span id="rw-sort-label">Urutkan</span>
                            </button>
                        </div>
                    </div>

                    <!-- Grid Kartu Wishlist (4 Kolom Desktop, 2 Kolom Mobile) -->
                    <div class="rw-grid" id="rw-grid">
                        <?php foreach ($items as $idx => $p):
                            $inStock = (int) $p['stock'] > 0;
                        ?>
                            <article class="rw-card"
                                     data-name="<?= e(strtolower($p['name'])) ?>"
                                     data-cat="<?= e($p['category_slug']) ?>"
                                     data-stock="<?= $inStock ? '1' : '0' ?>"
                                     data-price="<?= (float) $p['price'] ?>"
                                     data-sold="<?= (int) $p['sold'] ?>"
                                     data-idx="<?= $idx ?>">
                                <form method="post" action="<?= BASE_URL ?>/pembeli/wishlist" class="rw-card__del-form">
                                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                    <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
                                    <input type="hidden" name="redirect_to" value="favorit">
                                    <button type="submit" class="rw-card__del" title="Hapus dari Wishlist" aria-label="Hapus dari Wishlist">&times;</button>
                                </form>

                                <a href="<?= BASE_URL ?>/home/detail/<?= rawurlencode($p['slug']) ?>" class="rw-card__img">
                                    <img <?= product_img_attrs($p) ?> loading="lazy">
                                    <?php if (!$inStock): ?><span class="rw-card__oos">Stok Habis</span><?php endif; ?>
                                </a>

                                <div class="rw-card__body">
                                    <a href="<?= BASE_URL ?>/home/detail/<?= rawurlencode($p['slug']) ?>" class="rw-card__name">
                                        <?= e($p['name']) ?>
                                    </a>
                                    <div class="rw-card__price-wrap">
                                        <span class="rw-card__price"><?= rupiah($p['price']) ?></span>
                                        <span class="rw-card__umkm-tag">UMKM</span>
                                    </div>
                                    <div class="rw-card__special">
                                        <span class="rw-info-dot">i</span> Produk Lokal &bull; <?= e($p['city']) ?>
                                    </div>
                                    <div class="rw-card__rating">
                                        <span class="rw-star">&#9733;</span> <b>4.9</b>
                                        <span>(<?= e(sold_label($p['sold'])) ?>)</span>
                                    </div>

                                    <form method="post" action="<?= BASE_URL ?>/pembeli/tambahKeranjang" class="rw-card__cart-form">
                                        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                        <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
                                        <input type="hidden" name="quantity" value="1">
                                        <input type="hidden" name="redirect_to" value="favorit">
                                        <button type="submit" class="rw-cart-btn" <?= !$inStock ? 'disabled' : '' ?>>
                                            <?= $inStock ? '+ Keranjang' : 'Stok Habis' ?>
                                        </button>
                                    </form>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                    <p class="empty" id="rw-no-match" hidden>Tidak ada produk wishlist yang cocok dengan filter atau pencarian Anda.</p>
                <?php else: ?>
                    <!-- Empty State Persis Referensi Desktop Ruparupa -->
                    <div class="rw-empty">
                        <div class="rw-empty__illus">
                            <svg width="72" height="72" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="4" width="20" height="16" rx="3"/><path d="M2 9h20"/><path d="M9 14l2 2 4-4"/></svg>
                        </div>
                        <h2>Belum Ada Wishlist</h2>
                        <p>Jangan sampai ketinggalan. Masukkan produk UMKM favoritmu dan beli kapan saja.</p>
                        <a href="<?= BASE_URL ?>/" class="btn btn--primary">Cari Produk Sekarang</a>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Kategori Pilihan Untuk [Nama] (Seperti Referensi Mobile Ruparupa) -->
            <?php if (!empty($categories)): ?>
                <section class="card rw-extra-section">
                    <div class="rw-extra-head">
                        <h2>Kategori Pilihan untuk <?= e($firstName) ?></h2>
                    </div>
                    <div class="rw-cat-scroll">
                        <?php foreach (array_slice($categories, 0, 8) as $cat): ?>
                            <a href="<?= BASE_URL ?>/?category=<?= rawurlencode($cat['slug']) ?>" class="rw-cat-pill-card">
                                <span class="rw-cat-pill-card__icon">
                                    <img src="<?= e(category_icon_url($cat['slug'])) ?>" alt="<?= e($cat['name']) ?>" loading="lazy">
                                </span>
                                <span><?= e($cat['name']) ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            <!-- Produk Yang Mungkin Kamu Suka (Dengan Tombol + Keranjang Persis Referensi) -->
            <?php if (!empty($recommended)): ?>
                <section class="card rw-extra-section">
                    <div class="rw-extra-head">
                        <div>
                            <h2>Produk Yang Mungkin Kamu Suka</h2>
                            <p class="rw-note">*Perbedaan harga mungkin terjadi, harga terbaru tertera pada halaman detail produk</p>
                        </div>
                        <a href="<?= BASE_URL ?>/home/cari" class="link-red">Lihat semua</a>
                    </div>
                    <div class="rw-grid rw-grid--rec">
                        <?php foreach ($recommended as $p): ?>
                            <article class="rw-card">
                                <a href="<?= BASE_URL ?>/home/detail/<?= rawurlencode($p['slug']) ?>" class="rw-card__img">
                                    <img <?= product_img_attrs($p) ?> loading="lazy">
                                </a>
                                <div class="rw-card__body">
                                    <a href="<?= BASE_URL ?>/home/detail/<?= rawurlencode($p['slug']) ?>" class="rw-card__name">
                                        <?= e($p['name']) ?>
                                    </a>
                                    <div class="rw-card__price-wrap">
                                        <span class="rw-card__price"><?= rupiah($p['price']) ?></span>
                                    </div>
                                    <div class="rw-card__special">
                                        <span class="rw-info-dot">i</span> Produk Lokal &bull; <?= e($p['city']) ?>
                                    </div>
                                    <div class="rw-card__rating">
                                        <span class="rw-star">&#9733;</span> <b>4.9</b>
                                        <span>(<?= e(sold_label($p['sold'])) ?>)</span>
                                    </div>
                                    <form method="post" action="<?= BASE_URL ?>/pembeli/tambahKeranjang" class="rw-card__cart-form">
                                        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                        <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
                                        <input type="hidden" name="quantity" value="1">
                                        <input type="hidden" name="redirect_to" value="favorit">
                                        <button type="submit" class="rw-cart-btn">+ Keranjang</button>
                                    </form>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>
        </div>
    </div>
</main>

<!-- Filter & Urutkan Drawer / Modal (Persis Layar Kanan di Referensi Mobile Ruparupa) -->
<div class="rw-drawer" id="rw-filter-drawer" hidden role="dialog" aria-modal="true" aria-labelledby="rw-drawer-title">
    <div class="rw-drawer__backdrop" data-close-rw-drawer></div>
    <div class="rw-drawer__sheet">
        <div class="rw-drawer__head">
            <button type="button" class="rw-drawer__close" data-close-rw-drawer aria-label="Tutup">&times;</button>
            <h3 id="rw-drawer-title">Filter &amp; Urutkan</h3>
            <button type="button" class="rw-drawer__reset" id="rw-filter-reset">Reset</button>
        </div>

        <div class="rw-drawer__body">
            <div class="rw-filter-group">
                <div class="rw-filter-group__title">Urutkan</div>
                <div class="rw-sort-chips" id="rw-sort-chips">
                    <button type="button" class="rw-chip is-active" data-sort="default">Paling Sesuai</button>
                    <button type="button" class="rw-chip" data-sort="popular">Produk Populer</button>
                    <button type="button" class="rw-chip" data-sort="price_asc">Harga Terendah</button>
                    <button type="button" class="rw-chip" data-sort="price_desc">Harga Tertinggi</button>
                </div>
            </div>

            <div class="rw-filter-group">
                <div class="rw-filter-group__title">Ketersediaan Stok</div>
                <label class="rw-radio-row">
                    <span>Semua Produk</span>
                    <input type="radio" name="rw_stock" value="all" checked>
                </label>
                <label class="rw-radio-row">
                    <span>Tersedia</span>
                    <input type="radio" name="rw_stock" value="1">
                </label>
                <label class="rw-radio-row">
                    <span>Stok Habis</span>
                    <input type="radio" name="rw_stock" value="0">
                </label>
            </div>

            <?php if (!empty($categories)): ?>
                <div class="rw-filter-group">
                    <div class="rw-filter-group__title">Kategori</div>
                    <div class="rw-cat-checks">
                        <?php foreach ($categories as $cat): ?>
                            <label class="rw-check-row">
                                <span><?= e($cat['name']) ?></span>
                                <input type="checkbox" name="rw_cat" value="<?= e($cat['slug']) ?>">
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="rw-drawer__foot">
            <button type="button" class="btn btn--primary rw-apply-btn" id="rw-filter-apply">Terapkan</button>
        </div>
    </div>
</div>

<?php require BASE_PATH . '/views/layouts/footer.php'; ?>
