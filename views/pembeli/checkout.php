<?php
require BASE_PATH . '/views/layouts/header.php';
$csrf        = Session::csrfToken();
$channels    = payment_channels();
$defaultBank = $channels['bank_transfer']['BCA'];
$defAddr     = $defaultAddress ?? ['id' => 0, 'label' => 'Utama', 'recipient_name' => $user['name'] ?? '', 'phone' => $user['phone'] ?? '', 'address' => $user['address'] ?? '', 'is_default' => 1];
$hasAddr     = trim((string) ($defAddr['address'] ?? '')) !== '';

// Kelompokkan produk per toko (gaya Shopee)
$groupedItems = [];
foreach ($items as $it) {
    $sid = (int) ($it['store_id'] ?? 0);
    if (!isset($groupedItems[$sid])) {
        $groupedItems[$sid] = [
            'store_name' => $it['store_name'] ?? 'Mitra UMKM',
            'city'       => $it['city'] ?? 'Indonesia',
            'items'      => [],
        ];
    }
    $groupedItems[$sid]['items'][] = $it;
}
?>

<!-- Header Mobile Khusus Checkout (Persis Referensi Shopee) -->
<div class="co-mobile-bar">
    <a href="<?= BASE_URL ?>/pembeli/keranjang" class="co-mobile-bar__back" aria-label="Kembali ke keranjang">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
    </a>
    <h1>Checkout</h1>
    <span class="co-mobile-bar__spacer"></span>
</div>

<main class="container page co-page">
    <!-- Stepper Progres Checkout (Tampil di Desktop) -->
    <div class="checkout-steps" aria-label="Tahapan checkout">
        <a href="<?= BASE_URL ?>/pembeli/keranjang" class="checkout-step is-done"><span>&#10003;</span> Keranjang</a>
        <div class="checkout-step__line is-done"></div>
        <div class="checkout-step is-active"><span>2</span> Checkout</div>
        <div class="checkout-step__line"></div>
        <div class="checkout-step"><span>3</span> Pembayaran</div>
    </div>

    <form method="post" action="<?= BASE_URL ?>/pembeli/prosesCheckout"
          class="checkout-layout" id="checkout-form"
          data-subtotal="<?= (float) $subtotal ?>"
          data-promo-url="<?= BASE_URL ?>/pembeli/cekPromo"
          data-save-addr-url="<?= BASE_URL ?>/pembeli/simpanAlamat"
          data-csrf="<?= e($csrf) ?>">
        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
        <input type="hidden" name="payment_category" id="co-pay-category" value="bank_transfer">
        <input type="hidden" name="recipient_name" id="co-h-name" value="<?= e($defAddr['recipient_name'] ?? '') ?>">
        <input type="hidden" name="recipient_phone" id="co-h-phone" value="<?= e($defAddr['phone'] ?? '') ?>">
        <input type="hidden" name="shipping_address" id="co-h-address" value="<?= e($defAddr['address'] ?? '') ?>">

        <!-- Kolom Kiri: Alamat Otomatis, Produk per Toko, Pengiriman, Metode Pembayaran -->
        <div class="checkout-main">

            <!-- 1. Kartu Alamat Pengiriman (Langsung Pakai Alamat Utama Pengaturan Akun - Klik untuk Pilih/Ubah) -->
            <section class="card co-addr-card" id="co-open-addr-btn" role="button" tabindex="0" aria-label="Pilih atau ubah alamat pengiriman">
                <div class="address-stripe"></div>
                <div class="co-addr-card__body">
                    <span class="co-addr-card__pin" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/></svg>
                    </span>
                    <div class="co-addr-card__content">
                        <div class="co-addr-card__head">
                            <span class="co-addr-card__tag" id="co-addr-label"><?= e($defAddr['label'] ?: 'Utama') ?></span>
                            <b id="co-addr-name"><?= e($defAddr['recipient_name'] ?: ($user['name'] ?? 'Pembeli')) ?></b>
                            <span class="co-addr-card__phone" id="co-addr-phone"><?= !empty($defAddr['phone']) ? '(' . e($defAddr['phone']) . ')' : '' ?></span>
                        </div>
                        <p class="co-addr-card__text <?= !$hasAddr ? 'is-empty' : '' ?>" id="co-addr-text">
                            <?= $hasAddr ? e($defAddr['address']) : 'Belum ada alamat utama. Ketuk di sini untuk menambahkan alamat pengiriman Anda.' ?>
                        </p>
                    </div>
                    <span class="co-addr-card__action">
                        <span class="co-addr-card__ubah">Ubah</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                    </span>
                </div>
            </section>

            <!-- 2. Produk Dipesan per Toko & Opsi Pengiriman (Gaya Shopee) -->
            <section class="card co-shop-card">
                <?php foreach ($groupedItems as $grp): ?>
                    <div class="co-shop-group">
                        <div class="co-shop-group__head">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l1.5-5h15L21 9"/><path d="M3 9v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9"/><path d="M9 21V13h6v8"/></svg>
                            <b><?= e($grp['store_name']) ?></b>
                            <span>&bull; <?= e($grp['city']) ?></span>
                        </div>

                        <?php foreach ($grp['items'] as $it): ?>
                            <div class="co-shop-item">
                                <img <?= product_img_attrs($it) ?> class="co-shop-item__img" loading="lazy">
                                <div class="co-shop-item__info">
                                    <div class="co-shop-item__name"><?= e($it['name']) ?></div>
                                    <div class="co-shop-item__meta"><?= e($it['category_name'] ?? 'Produk UMKM Lokal') ?></div>
                                    <div class="co-shop-item__price-row">
                                        <b class="co-shop-item__price"><?= rupiah($it['price']) ?></b>
                                        <span class="co-shop-item__qty">&times;<?= (int) $it['quantity'] ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>

                <!-- Opsi Pengiriman Gaya Shopee -->
                <div class="co-shipping-block">
                    <div class="co-shipping-block__head">
                        <b>Opsi Pengiriman</b>
                        <span>Gratis Ongkir UMKM Tersedia</span>
                    </div>
                    <div class="co-courier-list">
                        <label class="co-courier-card">
                            <input type="radio" name="courier" value="Reguler UMKM" data-cost="0" data-orig="10000" checked>
                            <div class="co-courier-card__box">
                                <span class="co-courier-card__tick">&#10003;</span>
                                <div class="co-courier-card__top">
                                    <div>
                                        <b>Reguler UMKM</b>
                                        <span class="co-courier-card__eta">Estimasi tiba 2–4 hari</span>
                                    </div>
                                    <div class="co-courier-card__price">
                                        <del>Rp10.000</del>
                                        <strong class="text-green">Rp0</strong>
                                    </div>
                                </div>
                                <div class="co-courier-card__perk">Anda mendapatkan subsidi Gratis Ongkir UMKM!</div>
                            </div>
                        </label>

                        <label class="co-courier-card">
                            <input type="radio" name="courier" value="Hemat UMKM" data-cost="5000" data-orig="12000">
                            <div class="co-courier-card__box">
                                <span class="co-courier-card__tick">&#10003;</span>
                                <div class="co-courier-card__top">
                                    <div>
                                        <b>Hemat UMKM</b>
                                        <span class="co-courier-card__eta">Estimasi tiba 3–5 hari</span>
                                    </div>
                                    <div class="co-courier-card__price">
                                        <del>Rp12.000</del>
                                        <strong>Rp5.000</strong>
                                    </div>
                                </div>
                                <div class="co-courier-card__perk">Termasuk perlindungan asuransi paket dasar</div>
                            </div>
                        </label>

                        <label class="co-courier-card">
                            <input type="radio" name="courier" value="Kilat Next Day" data-cost="15000" data-orig="23000">
                            <div class="co-courier-card__box">
                                <span class="co-courier-card__tick">&#10003;</span>
                                <div class="co-courier-card__top">
                                    <div>
                                        <b>Kilat Next Day</b>
                                        <span class="co-courier-card__eta">Estimasi tiba Besok (1 hari)</span>
                                    </div>
                                    <div class="co-courier-card__price">
                                        <del>Rp23.000</del>
                                        <strong>Rp15.000</strong>
                                    </div>
                                </div>
                                <div class="co-courier-card__perk">Prioritas pengemasan &amp; pengiriman ekspres</div>
                            </div>
                        </label>
                    </div>
                </div>
            </section>

            <!-- 3. Voucher Promo (Muncul Inline untuk Mobile & Desktop) -->
            <section class="card co-voucher-card">
                <div class="co-voucher-card__head">
                    <div class="co-voucher-card__title">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M13 5v2M13 17v2M13 11v2"/></svg>
                        <b>Voucher SIRakyat</b>
                    </div>
                    <span class="co-voucher-badge" id="co-voucher-badge-top">Pilih / Ketik Kode</span>
                </div>
                <div class="voucher-box__row">
                    <input type="text" id="promo_code" name="promo_code" placeholder="Masukkan kode voucher (mis. UMKM10)" autocomplete="off">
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
            </section>

            <!-- 4. Metode Pembayaran dengan Logo Resmi Bank & E-Wallet (Gaya Shopee) -->
            <section class="card co-pay-card">
                <div class="co-pay-card__head">
                    <h2>Metode Pembayaran</h2>
                    <span class="co-pay-card__sub">Rekening Bersama SIRakyat</span>
                </div>

                <!-- Grup 1: Transfer Bank -->
                <div class="pay-group">
                    <div class="pay-group__title">
                        <span>Transfer Bank</span>
                        <div class="pay-mini-logos">
                            <?php foreach ($channels['bank_transfer'] as $ch): ?>
                                <img src="<?= e($ch['logo']) ?>" alt="<?= e($ch['name']) ?>" onerror="this.onerror=null;this.src='<?= e($ch['fallback']) ?>';">
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="pay-list">
                        <?php $firstBank = true; foreach ($channels['bank_transfer'] as $code => $ch): ?>
                            <label class="pay-option-row">
                                <input type="radio" name="payment_method" value="<?= e($code) ?>"
                                       data-category="bank_transfer"
                                       data-name="<?= e($ch['name']) ?>"
                                       data-number="<?= e($ch['number']) ?>"
                                       data-holder="<?= e($ch['holder']) ?>"
                                       data-badge="<?= e($ch['badge']) ?>"
                                       data-logo="<?= e($ch['logo']) ?>"
                                       <?= $firstBank ? 'checked' : '' ?>>
                                <div class="pay-option-row__box">
                                    <span class="pay-logo-frame"><img src="<?= e($ch['logo']) ?>" alt="<?= e($ch['name']) ?>" class="pay-logo-img" onerror="this.onerror=null;this.src='<?= e($ch['fallback']) ?>';"></span>
                                    <div class="pay-option-row__info">
                                        <b><?= e($ch['name']) ?></b>
                                        <span>No. Rek: <?= e($ch['number']) ?> &bull; a.n. <?= e($ch['holder']) ?></span>
                                    </div>
                                    <span class="pay-radio-dot" aria-hidden="true"></span>
                                </div>
                            </label>
                        <?php $firstBank = false; endforeach; ?>
                    </div>
                </div>

                <!-- Grup 2: E-Wallet -->
                <div class="pay-group">
                    <div class="pay-group__title">
                        <span>E-Wallet (Instan)</span>
                        <div class="pay-mini-logos">
                            <?php foreach ($channels['ewallet'] as $ch): ?>
                                <img src="<?= e($ch['logo']) ?>" alt="<?= e($ch['name']) ?>" onerror="this.onerror=null;this.src='<?= e($ch['fallback']) ?>';">
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="pay-list">
                        <?php foreach ($channels['ewallet'] as $code => $ch): ?>
                            <label class="pay-option-row">
                                <input type="radio" name="payment_method" value="<?= e($code) ?>"
                                       data-category="ewallet"
                                       data-name="<?= e($ch['name']) ?>"
                                       data-number="<?= e($ch['number']) ?>"
                                       data-holder="<?= e($ch['holder']) ?>"
                                       data-badge="<?= e($ch['badge']) ?>"
                                       data-logo="<?= e($ch['logo']) ?>">
                                <div class="pay-option-row__box">
                                    <span class="pay-logo-frame"><img src="<?= e($ch['logo']) ?>" alt="<?= e($ch['name']) ?>" class="pay-logo-img" onerror="this.onerror=null;this.src='<?= e($ch['fallback']) ?>';"></span>
                                    <div class="pay-option-row__info">
                                        <b><?= e($ch['name']) ?></b>
                                        <span>No. <?= e($ch['name']) ?>: <?= e($ch['number']) ?> &bull; a.n. <?= e($ch['holder']) ?></span>
                                    </div>
                                    <span class="pay-radio-dot" aria-hidden="true"></span>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Grup 3: Bayar di Tempat (COD) -->
                <div class="pay-group">
                    <div class="pay-group__title"><span>Bayar di Tempat</span></div>
                    <div class="pay-list">
                        <?php $cod = $channels['cod']['COD']; ?>
                        <label class="pay-option-row">
                            <input type="radio" name="payment_method" value="COD"
                                   data-category="cod"
                                   data-name="<?= e($cod['name']) ?>"
                                   data-number=""
                                   data-holder="<?= e($cod['holder']) ?>"
                                   data-badge="COD"
                                   data-logo="<?= e($cod['logo']) ?>">
                            <div class="pay-option-row__box">
                                <span class="pay-logo-frame"><img src="<?= e($cod['logo']) ?>" alt="COD" class="pay-logo-img" onerror="this.onerror=null;this.src='<?= e($cod['fallback']) ?>';"></span>
                                <div class="pay-option-row__info">
                                    <b><?= e($cod['name']) ?></b>
                                    <span>Bayar tunai langsung ke kurir saat barang diterima (tanpa upload bukti transfer)</span>
                                </div>
                                <span class="pay-radio-dot" aria-hidden="true"></span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Kotak Info Tujuan Transfer Terpilih (Otomatis Hilang saat Pilih COD) -->
                <div class="pay-transfer-preview" id="pay-transfer-preview">
                    <div class="pay-transfer-preview__left">
                        <div class="pay-transfer-preview__brand">
                            <span class="pay-logo-frame pay-logo-frame--lg"><img src="<?= e($defaultBank['logo']) ?>" alt="<?= e($defaultBank['name']) ?>" id="co-pay-logo" class="pay-logo-img pay-logo-img--lg" onerror="this.onerror=null;this.src='<?= e($defaultBank['fallback']) ?>';"></span>
                            <div>
                                <span class="pay-transfer-preview__badge" id="co-pay-badge"><?= e($defaultBank['badge']) ?></span>
                                <div class="pay-transfer-preview__title">Tujuan: <strong id="co-pay-name"><?= e($defaultBank['name']) ?></strong></div>
                            </div>
                        </div>
                        <div class="pay-transfer-preview__num" id="co-pay-number"><?= e($defaultBank['number']) ?></div>
                        <div class="pay-transfer-preview__holder">a.n. <strong id="co-pay-holder"><?= e($defaultBank['holder']) ?></strong></div>
                    </div>
                    <button type="button" class="btn btn--outline pay-copy-btn" id="co-copy-number" data-copy="<?= e($defaultBank['number']) ?>">
                        Salin Nomor
                    </button>
                </div>

                <!-- Info COD -->
                <div class="pay-cod-note" id="pay-cod-note" hidden>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    <div>
                        <b>Pembayaran Tunai di Tempat (COD)</b>
                        <p>Tidak perlu transfer sekarang. Pesanan akan langsung berstatus <b>Diproses</b> oleh penjual.</p>
                    </div>
                </div>
            </section>
        </div>

        <!-- Kolom Kanan (Desktop Sticky) & Rincian Pembayaran (Mobile Card) -->
        <aside class="checkout-summary-col">
            <div class="card summary-card">
                <h2>Rincian Pembayaran</h2>

                <div class="summary-rows">
                    <div class="summary-row">
                        <span>Subtotal Pesanan (<?= (int) $totalQty ?> barang)</span>
                        <b><?= rupiah($subtotal) ?></b>
                    </div>
                    <div class="summary-row">
                        <span>Subtotal Pengiriman</span>
                        <b id="co-shipping-text" class="text-green">Gratis</b>
                    </div>
                    <div class="summary-row" id="co-discount-row" hidden>
                        <span>Total Diskon Voucher</span>
                        <b id="co-discount-text" class="text-green">-Rp0</b>
                    </div>
                </div>

                <div class="summary-total">
                    <span>Total Pembayaran</span>
                    <b id="co-grand-total"><?= rupiah($subtotal) ?></b>
                </div>

                <button type="submit" class="btn btn--primary btn--lg summary-cta co-desktop-cta" id="co-submit-btn">
                    Buat Pesanan &amp; Lanjut Bayar
                </button>
                <p class="checkout-secure-note">
                    Dana pembeli aman di rekening bersama SIRakyat Marketplace dan baru diteruskan ke penjual setelah pesanan Anda konfirmasi diterima.
                </p>
            </div>
        </aside>

        <!-- Sticky Bottom Checkout Bar Versi Mobile (Persis Shopee) -->
        <div class="co-mobile-sticky">
            <div class="co-mobile-sticky__info">
                <div class="co-mobile-sticky__total">Total <b id="co-mob-total"><?= rupiah($subtotal) ?></b></div>
                <div class="co-mobile-sticky__save" id="co-mob-save">Hemat Rp10.000</div>
            </div>
            <button type="submit" class="co-mobile-sticky__btn" id="co-mob-submit-btn">Buat Pesanan</button>
        </div>
    </form>
</main>

<!-- Modal / Drawer "Pilih Alamat" Gaya Shopee (Persis Referensi Foto 2) -->
<div class="addr-sheet" id="addr-sheet" hidden role="dialog" aria-modal="true" aria-labelledby="addr-sheet-title">
    <div class="addr-sheet__backdrop" data-close-addr></div>
    <div class="addr-sheet__panel">
        <div class="addr-sheet__head">
            <button type="button" class="addr-sheet__back" id="addr-sheet-back" aria-label="Tutup">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            </button>
            <h3 id="addr-sheet-title">Pilih Alamat</h3>
        </div>

        <!-- View 1: Daftar Alamat Tersimpan -->
        <div class="addr-sheet__list-view" id="addr-list-view">
            <div class="addr-sheet__section-label">Alamat</div>
            <div class="addr-list" id="addr-list-container">
                <?php if (!empty($addresses)): ?>
                    <?php foreach ($addresses as $idx => $ad): ?>
                        <div class="addr-item <?= $idx === 0 ? 'is-selected' : '' ?>"
                             data-addr-id="<?= (int) $ad['id'] ?>"
                             data-addr-label="<?= e($ad['label']) ?>"
                             data-addr-name="<?= e($ad['recipient_name']) ?>"
                             data-addr-phone="<?= e($ad['phone']) ?>"
                             data-addr-text="<?= e($ad['address']) ?>"
                             data-addr-default="<?= (int) $ad['is_default'] ?>">
                            <button type="button" class="addr-item__pick" data-pick-addr>
                                <span class="addr-radio"></span>
                                <div class="addr-item__info">
                                    <div class="addr-item__top">
                                        <b><?= e($ad['recipient_name']) ?></b>
                                        <?php if (!empty($ad['phone'])): ?>
                                            <span>| <?= e($ad['phone']) ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <p><?= e($ad['address']) ?></p>
                                    <?php if (!empty($ad['is_default'])): ?>
                                        <span class="addr-default-pill">Utama</span>
                                    <?php else: ?>
                                        <span class="addr-label-pill"><?= e($ad['label']) ?></span>
                                    <?php endif; ?>
                                </div>
                            </button>
                            <button type="button" class="addr-item__edit" data-edit-addr>Ubah</button>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="addr-empty">Belum ada alamat tersimpan. Tambahkan alamat pengiriman pertama Anda di bawah ini.</div>
                <?php endif; ?>
            </div>

            <div class="addr-sheet__foot">
                <button type="button" class="addr-add-btn" id="addr-open-add">
                    <span>+</span> Tambah Alamat Baru
                </button>
            </div>
        </div>

        <!-- View 2: Form Tambah / Ubah Alamat -->
        <div class="addr-sheet__form-view" id="addr-form-view" hidden>
            <div class="addr-form-inner">
                <input type="hidden" id="af-id" value="0">
                <div class="field">
                    <label for="af-name">Nama Penerima *</label>
                    <input type="text" id="af-name" placeholder="Nama lengkap penerima" required>
                </div>
                <div class="field">
                    <label for="af-phone">Nomor HP / WhatsApp *</label>
                    <input type="text" id="af-phone" placeholder="Contoh: 081234567890" required>
                </div>
                <div class="field">
                    <label for="af-label">Label Alamat</label>
                    <div class="addr-label-chips">
                        <button type="button" class="addr-lchip is-active" data-set-label="Utama">Rumah / Utama</button>
                        <button type="button" class="addr-lchip" data-set-label="Kantor">Kantor</button>
                        <button type="button" class="addr-lchip" data-set-label="Kos">Kos / Lainnya</button>
                    </div>
                    <input type="hidden" id="af-label" value="Utama">
                </div>
                <div class="field">
                    <label for="af-address">Alamat Lengkap (Jalan, RT/RW, Patokan, Kecamatan, Kota, Kode Pos) *</label>
                    <textarea id="af-address" rows="3" placeholder="Tulis alamat pengiriman lengkap..." required></textarea>
                </div>
                <label class="addr-default-check">
                    <input type="checkbox" id="af-default" checked>
                    <span>Jadikan sebagai alamat utama di Pengaturan Akun</span>
                </label>
                <div class="voucher-msg" id="af-msg" hidden></div>
                <div class="addr-form-actions">
                    <button type="button" class="btn btn--outline" id="af-cancel">Kembali</button>
                    <button type="button" class="btn btn--primary" id="af-save">Simpan &amp; Gunakan Alamat</button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require BASE_PATH . '/views/layouts/footer.php'; ?>
