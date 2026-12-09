<?php
require BASE_PATH . '/views/layouts/header.php';
$csrf = Session::csrfToken();
?>
<main class="container page">
    <!-- Stepper Progres Checkout -->
    <div class="checkout-steps" aria-label="Tahapan checkout">
        <a href="<?= BASE_URL ?>/pembeli/keranjang" class="checkout-step is-done"><span>&#10003;</span> Keranjang Belanja</a>
        <div class="checkout-step__line is-done"></div>
        <div class="checkout-step is-active"><span>2</span> Review &amp; Checkout</div>
        <div class="checkout-step__line"></div>
        <div class="checkout-step"><span>3</span> Pesanan Dibuat</div>
    </div>

    <form method="post" action="<?= BASE_URL ?>/pembeli/prosesCheckout" enctype="multipart/form-data"
          class="checkout-layout" id="checkout-form"
          data-subtotal="<?= (float) $subtotal ?>"
          data-promo-url="<?= BASE_URL ?>/pembeli/cekPromo">
        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

        <!-- Kolom Kiri: Alamat, Produk, Kurir, dan Metode Pembayaran -->
        <div class="checkout-main">
            <!-- 1. Alamat Pengiriman (Strip Amplop Khas Marketplace) -->
            <section class="card checkout-card checkout-card--address">
                <div class="address-stripe"></div>
                <div class="checkout-card__body">
                    <div class="checkout-card__head">
                        <span class="step-pill">1</span>
                        <h2>Alamat Pengiriman</h2>
                    </div>
                    <div class="form-grid-2">
                        <div class="field">
                            <label for="recipient_name">Nama Penerima</label>
                            <input type="text" id="recipient_name" name="recipient_name"
                                   value="<?= e($user['name'] ?? '') ?>" required>
                        </div>
                        <div class="field">
                            <label for="recipient_phone">Nomor HP / WhatsApp</label>
                            <input type="text" id="recipient_phone" name="recipient_phone"
                                   value="<?= e($user['phone'] ?? '') ?>" placeholder="0812xxxxxxxx" required>
                        </div>
                    </div>
                    <div class="field">
                        <label for="shipping_address">Alamat Lengkap (Jalan, RT/RW, Kecamatan, Kota, Kode Pos)</label>
                        <textarea id="shipping_address" name="shipping_address" rows="3"
                                  placeholder="Tulis alamat pengiriman lengkap agar kurir mudah menemukan lokasi Anda..." required><?= e($user['address'] ?? '') ?></textarea>
                    </div>
                </div>
            </section>

            <!-- 2. Produk Dipesan & Opsi Pengiriman -->
            <section class="card checkout-card">
                <div class="checkout-card__body">
                    <div class="checkout-card__head">
                        <span class="step-pill">2</span>
                        <h2>Produk Dipesan (<?= (int) $totalQty ?> barang)</h2>
                        <a href="<?= BASE_URL ?>/pembeli/keranjang" class="link-red checkout-edit-link">Ubah Keranjang</a>
                    </div>

                    <div class="checkout-items">
                        <?php foreach ($items as $it): ?>
                            <div class="checkout-item">
                                <img <?= product_img_attrs($it) ?> class="checkout-item__img" loading="lazy">
                                <div class="checkout-item__info">
                                    <div class="checkout-item__store"><?= e($it['store_name']) ?> &bull; <?= e($it['city']) ?></div>
                                    <div class="checkout-item__name"><?= e($it['name']) ?></div>
                                    <div class="checkout-item__qty"><?= (int) $it['quantity'] ?> &times; <?= rupiah($it['price']) ?></div>
                                </div>
                                <div class="checkout-item__sub"><?= rupiah((float) $it['price'] * (int) $it['quantity']) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="courier-picker">
                        <label class="courier-option">
                            <input type="radio" name="courier" value="Reguler UMKM" data-cost="0" checked>
                            <div class="courier-option__box">
                                <div>
                                    <b>Reguler UMKM (2–4 Hari)</b>
                                    <span>Subsidi gratis ongkir seluruh Nusantara</span>
                                </div>
                                <strong class="text-green">Gratis</strong>
                            </div>
                        </label>
                        <label class="courier-option">
                            <input type="radio" name="courier" value="Kilat Next Day" data-cost="15000">
                            <div class="courier-option__box">
                                <div>
                                    <b>Kilat Next Day (1 Hari)</b>
                                    <span>Prioritas pengemasan &amp; pengiriman ekspres</span>
                                </div>
                                <strong>Rp15.000</strong>
                            </div>
                        </label>
                    </div>
                </div>
            </section>

            <!-- 3. Metode Pembayaran & Bukti Transfer -->
            <section class="card checkout-card">
                <div class="checkout-card__body">
                    <div class="checkout-card__head">
                        <span class="step-pill">3</span>
                        <h2>Metode Pembayaran</h2>
                    </div>

                    <div class="pay-methods">
                        <label class="pay-card">
                            <input type="radio" name="payment_method" value="Transfer Bank BCA" data-info="BCA 8291-0045-22 a.n. PT SIRakyat UMKM Nusantara" checked>
                            <div class="pay-card__inner">
                                <b>Transfer Bank (BCA / BRI / Mandiri)</b>
                                <span>Verifikasi cepat oleh penjual UMKM</span>
                            </div>
                        </label>
                        <label class="pay-card">
                            <input type="radio" name="payment_method" value="QRIS / E-Wallet" data-info="Scan QRIS SIRakyat atau transfer ke DANA/OVO/GoPay 0812-0000-8899">
                            <div class="pay-card__inner">
                                <b>QRIS / E-Wallet (GoPay, OVO, DANA)</b>
                                <span>Bebas biaya admin, instan</span>
                            </div>
                        </label>
                        <label class="pay-card">
                            <input type="radio" name="payment_method" value="COD (Bayar di Tempat)" data-info="Bayar tunai langsung ke kurir saat paket UMKM tiba di alamat Anda (tanpa perlu upload bukti transfer).">
                            <div class="pay-card__inner">
                                <b>COD (Bayar di Tempat)</b>
                                <span>Bayar saat barang diterima</span>
                            </div>
                        </label>
                    </div>

                    <div class="pay-instruction" id="pay-instruction">
                        <b>Instruksi Pembayaran:</b>
                        <span id="pay-instruction-text">BCA 8291-0045-22 a.n. PT SIRakyat UMKM Nusantara</span>
                    </div>

                    <div class="upload-box" id="proof-upload-wrap">
                        <label for="payment_proof" class="upload-box__label">
                            <b>Upload Bukti Transfer (Opsional saat checkout / maks 2 MB)</b>
                            <span>Format JPG, PNG, atau WEBP</span>
                            <input type="file" id="payment_proof" name="payment_proof" accept="image/jpeg,image/png,image/webp">
                        </label>
                        <img id="proof-preview" class="upload-box__preview" alt="Preview bukti bayar" hidden>
                    </div>
                </div>
            </section>
        </div>

        <!-- Kolom Kanan Sticky: Voucher Promo & Ringkasan Pembayaran -->
        <aside class="checkout-summary-col">
            <div class="card summary-card">
                <h2>Voucher &amp; Ringkasan</h2>

                <!-- Input Kode Voucher -->
                <div class="voucher-box">
                    <label for="promo_code">Kode Voucher Promo</label>
                    <div class="voucher-box__row">
                        <input type="text" id="promo_code" name="promo_code" placeholder="Contoh: UMKM10" autocomplete="off">
                        <button type="button" class="btn btn--outline" id="apply-voucher-btn">Pakai</button>
                    </div>
                    <div class="voucher-msg" id="voucher-msg" hidden></div>

                    <?php if (!empty($promos)): ?>
                        <div class="voucher-chips">
                            <?php foreach ($promos as $pr): ?>
                                <button type="button" class="voucher-chip" data-pick-voucher="<?= e($pr['code']) ?>">
                                    <b><?= e($pr['code']) ?></b> &middot; Diskon <?= (int) $pr['discount_percent'] ?>%
                                    <small>Min. <?= rupiah($pr['min_purchase']) ?></small>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Rincian Harga Real-time -->
                <div class="summary-rows">
                    <div class="summary-row">
                        <span>Subtotal (<?= (int) $totalQty ?> barang)</span>
                        <b><?= rupiah($subtotal) ?></b>
                    </div>
                    <div class="summary-row">
                        <span>Biaya Pengiriman</span>
                        <b id="co-shipping-text" class="text-green">Gratis</b>
                    </div>
                    <div class="summary-row" id="co-discount-row" hidden>
                        <span>Diskon Voucher</span>
                        <b id="co-discount-text" class="text-green">-Rp0</b>
                    </div>
                </div>

                <div class="summary-total">
                    <span>Total Pembayaran</span>
                    <b id="co-grand-total"><?= rupiah($subtotal) ?></b>
                </div>

                <button type="submit" class="btn btn--primary btn--lg summary-cta">
                    Buat Pesanan Sekarang
                </button>
                <p class="checkout-secure-note">
                    Transaksi dilindungi Garansi Uang Kembali SIRakyat Marketplace.
                </p>
            </div>
        </aside>
    </form>
</main>
<?php require BASE_PATH . '/views/layouts/footer.php'; ?>
