<?php
require BASE_PATH . '/views/layouts/header.php';
$csrf = Session::csrfToken();
?>
<main class="container page rupa-cart-page">

    <!-- Banner Info Gratis Ongkir (Persis Strip Biru Lembut di Atas Keranjang Ruparupa) -->
    <div class="rc-info-strip">
        <span class="rc-info-strip__dot">i</span>
        <span>Gratis ongkir UMKM seluruh Nusantara untuk pengiriman reguler.</span>
        <a href="<?= BASE_URL ?>/home/bantuan#pengiriman">Syarat &amp; Ketentuan</a>
    </div>

    <div class="rc-page-head">
        <h1>Keranjang Belanja</h1>
        <a href="<?= BASE_URL ?>/" class="link-red">+ Lanjut Belanja</a>
    </div>

    <?php if ($items): ?>
        <div class="rc-layout" id="rc-cart-root">
            <!-- Kiri: Pilih Semua & Daftar Produk per Toko UMKM -->
            <div class="rc-main">
                <!-- Bar Pilih Semua -->
                <div class="card rc-select-bar">
                    <label class="rc-check-label">
                        <input type="checkbox" id="rc-select-all" checked>
                        <span>Pilih Semua (<b id="rc-selected-count"><?= count($items) ?></b>)</span>
                    </label>
                    <div class="rc-select-bar__actions">
                        <a href="<?= BASE_URL ?>/pembeli/favorit" class="rc-text-action">Lihat Wishlist</a>
                        <span class="sep">&middot;</span>
                        <a href="<?= BASE_URL ?>/" class="rc-text-action">Tambah Produk</a>
                    </div>
                </div>

                <?php foreach ($grouped as $storeId => $store): ?>
                    <section class="card rc-store" data-store-group="<?= (int) $storeId ?>">
                        <div class="rc-store__head">
                            <label class="rc-check-label">
                                <input type="checkbox" class="rc-store-check" checked>
                                <span class="rc-store__prefix">Diproses dari</span>
                                <b><?= e($store['store_name']) ?> &mdash; <?= e($store['city']) ?></b>
                            </label>
                            <span class="rc-store__ship">Gratis Ongkir</span>
                        </div>

                        <div class="rc-store__items">
                            <?php foreach ($store['items'] as $it):
                                $tk = tokopedia_card_meta($it);
                                $discPct = (int) $tk['discount'];
                                $price = (float) $it['price'];
                                $origPrice = round($price / (1 - ($discPct / 100)), -3);
                                $qty = (int) $it['quantity'];
                                $lineTotal = $price * $qty;
                                $lineOrig = $origPrice * $qty;
                            ?>
                                <div class="rc-item"
                                     data-price="<?= $price ?>"
                                     data-orig="<?= $origPrice ?>"
                                     data-qty="<?= $qty ?>">
                                    <div class="rc-item__top">
                                        <label class="rc-item__check">
                                            <input type="checkbox" class="rc-item-check" checked aria-label="Pilih <?= e($it['name']) ?>">
                                        </label>

                                        <a href="<?= BASE_URL ?>/home/detail/<?= rawurlencode($it['slug']) ?>" class="rc-item__img">
                                            <img <?= product_img_attrs($it) ?> loading="lazy">
                                        </a>

                                        <div class="rc-item__info">
                                            <a href="<?= BASE_URL ?>/home/detail/<?= rawurlencode($it['slug']) ?>" class="rc-item__name">
                                                <?= e($it['name']) ?>
                                            </a>
                                            <div class="rc-item__variant"><?= e($it['category_name']) ?> &bull; <?= e($store['city']) ?></div>

                                            <div class="rc-item__price-line">
                                                <b class="rc-item__price"><?= rupiah($price) ?></b>
                                                <span class="rc-item__strike"><?= rupiah($origPrice) ?></span>
                                                <span class="rc-item__disc"><?= $discPct ?>%</span>
                                            </div>

                                            <div class="rc-item__badges">
                                                <span class="rc-stock-chip">Sisa <?= (int) $it['stock'] ?></span>
                                                <span class="rc-umkm-chip"><span class="rw-info-dot">i</span> Produk UMKM Asli</span>
                                            </div>
                                        </div>

                                        <!-- Aksi kanan persis Ruparupa: Hapus, Favorit, Stepper Qty -->
                                        <div class="rc-item__actions">
                                            <div class="rc-item__icon-btns">
                                                <form method="post" action="<?= BASE_URL ?>/pembeli/hapusKeranjang">
                                                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                                    <input type="hidden" name="cart_id" value="<?= (int) $it['cart_id'] ?>">
                                                    <button type="submit" class="rc-icon-btn" title="Hapus produk" aria-label="Hapus produk">
                                                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                                                    </button>
                                                </form>
                                                <form method="post" action="<?= BASE_URL ?>/pembeli/wishlist">
                                                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                                    <input type="hidden" name="product_id" value="<?= (int) $it['product_id'] ?>">
                                                    <input type="hidden" name="redirect_to" value="keranjang">
                                                    <button type="submit" class="rc-icon-btn rc-icon-btn--heart" title="Pindahkan ke Wishlist" aria-label="Simpan ke Wishlist">
                                                        <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                                                    </button>
                                                </form>
                                            </div>

                                            <form method="post" action="<?= BASE_URL ?>/pembeli/updateKeranjang" class="rc-qty-form">
                                                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                                <input type="hidden" name="cart_id" value="<?= (int) $it['cart_id'] ?>">
                                                <div class="rc-qty-box">
                                                    <button type="button" class="rc-qty-step" data-delta="-1" aria-label="Kurangi">&minus;</button>
                                                    <input type="number" name="quantity" value="<?= $qty ?>" min="1" max="<?= max(1, (int) $it['stock']) ?>"
                                                           class="rc-qty-input" inputmode="numeric" aria-label="Jumlah beli">
                                                    <button type="button" class="rc-qty-step" data-delta="1" aria-label="Tambah">+</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>

                                    <!-- Tambah Catatan Per Item (Persis Ruparupa) -->
                                    <div class="rc-item__note-row">
                                        <button type="button" class="rc-note-toggle" data-toggle-note>Tambah Catatan</button>
                                        <div class="rc-note-input-wrap" hidden>
                                            <input type="text" placeholder="Contoh: Warna motif gelap, kemas bubble wrap tambahan..." maxlength="140">
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endforeach; ?>
            </div>

            <!-- Kanan Sticky: Detail Rincian Pembayaran Persis Ruparupa -->
            <aside class="rc-sidebar">
                <div class="card rc-summary">
                    <button type="button" class="rc-voucher-trigger" id="rc-voucher-toggle">
                        <span class="rc-voucher-trigger__icon">%</span>
                        <span>Makin hemat pakai voucher</span>
                        <span class="rc-voucher-trigger__arrow">&rsaquo;</span>
                    </button>

                    <div class="rc-voucher-drawer" id="rc-voucher-drawer" hidden>
                        <?php if (!empty($promos)): ?>
                            <?php foreach ($promos as $pr): ?>
                                <div class="rc-voucher-row">
                                    <div>
                                        <b><?= e($pr['code']) ?></b> &middot; Diskon <?= (int) $pr['discount_percent'] ?>%
                                        <small>Min. belanja <?= rupiah($pr['min_purchase']) ?></small>
                                    </div>
                                    <a href="<?= BASE_URL ?>/pembeli/checkout" class="rc-voucher-use">Pakai</a>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p style="font-size:12px;color:#777">Belum ada voucher aktif saat ini.</p>
                        <?php endif; ?>
                    </div>

                    <div class="rc-summary__title">Detail Rincian Pembayaran</div>

                    <div class="rc-summary__rows">
                        <div class="rc-summary__row">
                            <span>Subtotal Harga (<b id="rc-sum-qty"><?= (int) $totalQty ?></b> produk)</span>
                            <b id="rc-sum-orig"><?= rupiah($subtotal) ?></b>
                        </div>
                        <div class="rc-summary__subnote">Harga di atas belum termasuk potongan kode voucher di checkout</div>
                        <div class="rc-summary__row rc-summary__row--promo">
                            <span>Promo Produk</span>
                            <b id="rc-sum-promo">-Rp0</b>
                        </div>
                    </div>

                    <div class="rc-summary__total">
                        <div>
                            <span>Total Pembayaran</span>
                            <small>Belum termasuk ongkos kirim</small>
                        </div>
                        <b id="rc-sum-total"><?= rupiah($subtotal) ?></b>
                    </div>

                    <a href="<?= BASE_URL ?>/pembeli/checkout" class="btn btn--primary btn--lg rc-pay-btn" id="rc-pay-btn">
                        Lanjut Bayar
                    </a>
                </div>
            </aside>
        </div>

        <!-- Sticky Bottom Bar Mobile di Atas Bottom Nav -->
        <div class="rc-mobile-checkout-bar">
            <div class="rc-mobile-checkout-bar__total">
                <span>Total Pembayaran</span>
                <b id="rc-mobile-total"><?= rupiah($subtotal) ?></b>
            </div>
            <a href="<?= BASE_URL ?>/pembeli/checkout" class="btn btn--primary" id="rc-mobile-pay-btn">
                Lanjut Bayar (<span id="rc-mobile-qty"><?= (int) $totalQty ?></span>)
            </a>
        </div>
    <?php else: ?>
        <section class="card empty-state">
            <div class="empty-state__icon">
                <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>
            </div>
            <h2>Keranjang Belanja Anda Masih Kosong</h2>
            <p>Yuk dukung pengrajin dan pelaku UMKM Indonesia dengan mulai berbelanja produk lokal berkualitas.</p>
            <div class="empty-state__actions">
                <a href="<?= BASE_URL ?>/" class="btn btn--primary">Mulai Belanja</a>
                <a href="<?= BASE_URL ?>/pembeli/favorit" class="btn btn--outline">Buka Wishlist</a>
            </div>
        </section>
    <?php endif; ?>

    <!-- Rekomendasi Bawah Persis Referensi Ruparupa -->
    <?php if (!empty($recommended)): ?>
        <section class="card rw-extra-section">
            <div class="rw-extra-head">
                <h2>Lengkapi Belanjamu</h2>
                <a href="<?= BASE_URL ?>/home/cari" class="link-red">Lihat Semua</a>
            </div>
            <div class="rw-grid rw-grid--rec">
                <?php foreach ($recommended as $p): ?>
                    <article class="rw-card">
                        <a href="<?= BASE_URL ?>/home/detail/<?= rawurlencode($p['slug']) ?>" class="rw-card__img">
                            <img <?= product_img_attrs($p) ?> loading="lazy">
                        </a>
                        <div class="rw-card__body">
                            <a href="<?= BASE_URL ?>/home/detail/<?= rawurlencode($p['slug']) ?>" class="rw-card__name"><?= e($p['name']) ?></a>
                            <div class="rw-card__price-wrap">
                                <span class="rw-card__price"><?= rupiah($p['price']) ?></span>
                            </div>
                            <div class="rw-card__rating">
                                <span class="rw-star">&#9733;</span> <b>4.9</b>
                                <span>(<?= e(sold_label($p['sold'])) ?>)</span>
                            </div>
                            <form method="post" action="<?= BASE_URL ?>/pembeli/tambahKeranjang" class="rw-card__cart-form">
                                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
                                <input type="hidden" name="quantity" value="1">
                                <input type="hidden" name="redirect_to" value="keranjang">
                                <button type="submit" class="rw-cart-btn">+ Keranjang</button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</main>
<?php require BASE_PATH . '/views/layouts/footer.php'; ?>
