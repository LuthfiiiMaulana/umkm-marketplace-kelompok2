<?php
require BASE_PATH . '/views/layouts/header.php';
$csrf = Session::csrfToken();
?>
<main class="container page">
    <!-- Stepper Progres Belanja -->
    <div class="checkout-steps" aria-label="Tahapan belanja">
        <div class="checkout-step is-active"><span>1</span> Keranjang Belanja</div>
        <div class="checkout-step__line"></div>
        <div class="checkout-step"><span>2</span> Review &amp; Checkout</div>
        <div class="checkout-step__line"></div>
        <div class="checkout-step"><span>3</span> Pesanan Dibuat</div>
    </div>

    <?php if ($items): ?>
        <div class="cart-layout">
            <!-- Kiri: Daftar Item Keranjang per Toko UMKM -->
            <div class="cart-main">
                <div class="card cart-header-bar">
                    <div>
                        <h1>Keranjang Belanja</h1>
                        <p>Total <b><?= (int) $totalQty ?></b> barang dari <b><?= count($grouped) ?></b> mitra UMKM terverifikasi.</p>
                    </div>
                    <a href="<?= BASE_URL ?>/" class="link-red">+ Lanjut Belanja</a>
                </div>

                <?php foreach ($grouped as $store): ?>
                    <section class="card cart-store">
                        <div class="cart-store__head">
                            <div class="cart-store__title">
                                <span class="cart-store__badge">UMKM</span>
                                <b><?= e($store['store_name']) ?></b>
                                <span class="cart-store__city">&bull; <?= e($store['city']) ?></span>
                            </div>
                            <span class="cart-store__shipping">Gratis Ongkir UMKM</span>
                        </div>

                        <div class="cart-store__list">
                            <?php foreach ($store['items'] as $it):
                                $lineTotal = (float) $it['price'] * (int) $it['quantity'];
                            ?>
                                <div class="cart-item">
                                    <a href="<?= BASE_URL ?>/home/detail/<?= rawurlencode($it['slug']) ?>" class="cart-item__img">
                                        <img <?= product_img_attrs($it) ?> loading="lazy">
                                    </a>

                                    <div class="cart-item__info">
                                        <span class="cart-item__cat"><?= e($it['category_name']) ?></span>
                                        <a href="<?= BASE_URL ?>/home/detail/<?= rawurlencode($it['slug']) ?>" class="cart-item__name">
                                            <?= e($it['name']) ?>
                                        </a>
                                        <div class="cart-item__unit">
                                            <?= rupiah($it['price']) ?> <span class="sep">&bull;</span> Stok <?= (int) $it['stock'] ?>
                                        </div>
                                    </div>

                                    <div class="cart-item__controls">
                                        <form method="post" action="<?= BASE_URL ?>/pembeli/updateKeranjang" class="cart-qty-form">
                                            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                            <input type="hidden" name="cart_id" value="<?= (int) $it['cart_id'] ?>">
                                            <div class="qty-box qty-box--sm">
                                                <button type="submit" name="quantity" value="<?= (int) $it['quantity'] - 1 ?>" aria-label="Kurangi">&minus;</button>
                                                <input type="number" value="<?= (int) $it['quantity'] ?>" min="1" max="<?= (int) $it['stock'] ?>" class="qty" readonly>
                                                <button type="submit" name="quantity" value="<?= min((int) $it['stock'], (int) $it['quantity'] + 1) ?>" aria-label="Tambah">+</button>
                                            </div>
                                        </form>

                                        <div class="cart-item__subtotal"><?= rupiah($lineTotal) ?></div>

                                        <form method="post" action="<?= BASE_URL ?>/pembeli/hapusKeranjang">
                                            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                            <input type="hidden" name="cart_id" value="<?= (int) $it['cart_id'] ?>">
                                            <button type="submit" class="cart-item__del" title="Hapus item" aria-label="Hapus produk">
                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endforeach; ?>
            </div>

            <!-- Kanan: Ringkasan Belanja Sticky -->
            <aside class="cart-summary-col">
                <div class="card summary-card">
                    <h2>Ringkasan Belanja</h2>

                    <?php if (!empty($promos)): ?>
                        <div class="promo-callout">
                            <b>Voucher UMKM Tersedia!</b>
                            <p>Gunakan kode <code><?= e($promos[0]['code']) ?></code> di halaman checkout untuk diskon <b><?= (int) $promos[0]['discount_percent'] ?>%</b>.</p>
                        </div>
                    <?php endif; ?>

                    <div class="summary-rows">
                        <div class="summary-row">
                            <span>Total Harga (<?= (int) $totalQty ?> barang)</span>
                            <b><?= rupiah($subtotal) ?></b>
                        </div>
                        <div class="summary-row">
                            <span>Estimasi Ongkir UMKM</span>
                            <b class="text-green">Gratis</b>
                        </div>
                    </div>

                    <div class="summary-total">
                        <span>Total Sementara</span>
                        <b><?= rupiah($subtotal) ?></b>
                    </div>

                    <a href="<?= BASE_URL ?>/pembeli/checkout" class="btn btn--primary btn--lg summary-cta">
                        Lanjut ke Checkout &rarr;
                    </a>
                    <a href="<?= BASE_URL ?>/pembeli/favorit" class="btn btn--outline summary-subcta">
                        Lihat Daftar Favorit
                    </a>
                </div>
            </aside>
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
                <a href="<?= BASE_URL ?>/pembeli/favorit" class="btn btn--outline">Buka Favorit Saya</a>
            </div>
        </section>
    <?php endif; ?>
</main>
<?php require BASE_PATH . '/views/layouts/footer.php'; ?>
