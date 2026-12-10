<?php
require BASE_PATH . '/views/layouts/header.php';
$csrf    = Session::csrfToken();
$channel = find_payment_channel($order['payment_category'] ?? 'bank_transfer', $order['payment_method'] ?? 'BCA');
$stMeta  = order_status_meta($order['status'] ?? 'pending', $order['payment_proof'] ?? null);
$proofUrl = !empty($order['payment_proof']) ? BASE_URL . '/public/img/bukti/' . rawurlencode($order['payment_proof']) : '';
$canUpload = in_array($order['status'] ?? 'pending', ['pending', 'paid'], true);
$deadlineIso = !empty($order['payment_deadline']) ? date('c', strtotime($order['payment_deadline'])) : date('c', strtotime('+24 hours'));
$deadlineDisplay = !empty($order['payment_deadline']) ? date('d M Y, H:i', strtotime($order['payment_deadline'])) . ' WIB' : '24 jam sejak pemesanan';
$subtotalProduk = (float) ($order['subtotal_produk'] ?? 0);
if ($subtotalProduk <= 0) {
    foreach ($order['items'] as $it) {
        $subtotalProduk += (float) $it['subtotal'];
    }
}
$ongkir = (float) ($order['ongkir'] ?? 0);
$diskon = (float) ($order['discount_amount'] ?? 0);
$totalAmount = (float) ($order['total_amount'] ?? 0);
?>
<main class="container page">
    <!-- Stepper Progres Pembayaran -->
    <div class="checkout-steps" aria-label="Tahapan pembayaran">
        <a href="<?= BASE_URL ?>/pembeli/keranjang" class="checkout-step is-done"><span>&#10003;</span> Keranjang</a>
        <div class="checkout-step__line is-done"></div>
        <div class="checkout-step is-done"><span>&#10003;</span> Checkout</div>
        <div class="checkout-step__line is-done"></div>
        <div class="checkout-step is-active"><span>3</span> Pembayaran</div>
    </div>

    <div class="pay-page-grid">
        <!-- Kolom Kiri: Instruksi Pembayaran & Form Upload Bukti -->
        <div class="pay-page-main">
            <!-- Header Status & Batas Waktu -->
            <section class="card pay-banner-card">
                <div class="pay-banner-card__top">
                    <div>
                        <span class="pay-order-code">Pesanan #<?= e($order['order_code']) ?></span>
                        <h1>Selesaikan Pembayaran</h1>
                    </div>
                    <span class="status-badge <?= e($stMeta['buyer_cls']) ?>"><?= e($stMeta['label']) ?></span>
                </div>

                <?php if (($order['status'] ?? '') === 'pending'): ?>
                    <div class="pay-deadline-bar">
                        <div class="pay-deadline-bar__left">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            <span>Batas waktu pembayaran: <b><?= e($deadlineDisplay) ?></b></span>
                        </div>
                        <div class="pay-countdown" id="pay-countdown" data-deadline="<?= e($deadlineIso) ?>">23 : 59 : 59</div>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Kartu Rekening / E-Wallet Tujuan Escrow SIRakyat -->
            <section class="card pay-account-card">
                <div class="pay-account-card__head">
                    <span class="pay-transfer-preview__badge"><?= e($channel['badge']) ?></span>
                    <span class="pay-escrow-tag">Rekening Bersama Resmi SIRakyat</span>
                </div>

                <div class="pay-account-row">
                    <div>
                        <small class="pay-label">Tujuan Pembayaran</small>
                        <div class="pay-provider-brand">
                            <span class="pay-logo-frame pay-logo-frame--lg"><img src="<?= e($channel['logo']) ?>" alt="<?= e($channel['name']) ?>" class="pay-logo-img pay-logo-img--lg" onerror="this.onerror=null;this.src='<?= e($channel['fallback'] ?? '') ?>';"></span>
                            <div class="pay-provider-name"><?= e($channel['name']) ?></div>
                        </div>
                        <div class="pay-number-big" id="pay-target-num"><?= e($channel['number']) ?></div>
                        <div class="pay-holder">a.n. <b><?= e($channel['holder']) ?></b></div>
                    </div>
                    <button type="button" class="btn btn--outline pay-copy-btn" data-copy="<?= e($channel['number']) ?>">
                        Salin Nomor
                    </button>
                </div>

                <div class="pay-divider"></div>

                <div class="pay-account-row">
                    <div>
                        <small class="pay-label">Total Tagihan</small>
                        <div class="pay-amount-big"><?= rupiah($totalAmount) ?></div>
                        <small class="pay-subnote">Transfer sesuai nominal tepat agar verifikasi penjual lebih cepat.</small>
                    </div>
                    <button type="button" class="btn btn--outline pay-copy-btn" data-copy="<?= (int) round($totalAmount) ?>">
                        Salin Nominal
                    </button>
                </div>

                <ol class="pay-steps-list">
                    <li>Buka aplikasi m-Banking atau E-Wallet <b><?= e($channel['name']) ?></b> Anda.</li>
                    <li>Masukkan nomor tujuan <b><?= e($channel['number']) ?></b> a.n. <b><?= e($channel['holder']) ?></b>.</li>
                    <li>Lakukan transfer sebesar <b><?= rupiah($totalAmount) ?></b>, lalu simpan struk atau tangkapan layar bukti transfer.</li>
                    <li>Unggah foto bukti transfer pada formulir di bawah ini untuk diverifikasi penjual.</li>
                </ol>
            </section>

            <!-- Form Konfirmasi & Upload Bukti Pembayaran -->
            <section class="card pay-upload-card">
                <h2>Konfirmasi &amp; Upload Bukti Pembayaran</h2>

                <?php if ($proofUrl !== ''): ?>
                    <div class="pay-existing-proof">
                        <div class="pay-existing-proof__head">
                            <span class="pay-existing-proof__badge">Bukti Pembayaran Terunggah</span>
                            <a href="<?= e($proofUrl) ?>" target="_blank" rel="noopener" class="link-red">Buka Ukuran Penuh</a>
                        </div>
                        <img src="<?= e($proofUrl) ?>" alt="Bukti pembayaran" class="pay-existing-proof__img">
                        <?php if (($order['status'] ?? '') === 'paid'): ?>
                            <p class="pay-existing-proof__note">Bukti pembayaran Anda sedang diperiksa oleh penjual. Anda dapat mengganti foto di bawah ini jika perlu mengunggah ulang.</p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if ($canUpload): ?>
                    <form method="post" action="<?= BASE_URL ?>/pembeli/uploadBukti" enctype="multipart/form-data" class="pay-upload-form" id="pay-upload-form">
                        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                        <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">

                        <label class="pay-confirm-check">
                            <input type="checkbox" name="confirm_paid" value="1" required>
                            <span>Saya sudah melakukan pembayaran sebesar <b><?= rupiah($totalAmount) ?></b> ke <b><?= e($channel['name']) ?></b> a.n. <b><?= e($channel['holder']) ?></b>.</span>
                        </label>

                        <div class="upload-box">
                            <label for="pay_proof_file" class="upload-box__label">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="color:#C81E2B;margin-bottom:4px"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                                <b>Pilih Foto / Screenshot Bukti Pembayaran</b>
                                <span>Format JPG, PNG, atau WEBP &bull; Maksimal 2 MB</span>
                                <input type="file" id="pay_proof_file" name="payment_proof" accept="image/jpeg,image/png,image/webp" required>
                            </label>
                            <img id="pay-proof-preview" class="upload-box__preview" alt="Preview bukti pembayaran" hidden>
                        </div>

                        <div class="pay-upload-actions">
                            <button type="submit" class="btn btn--primary btn--lg">
                                <?= $proofUrl !== '' ? 'Perbarui Bukti Pembayaran' : 'Kirim Bukti Pembayaran' ?>
                            </button>
                            <a href="<?= BASE_URL ?>/pembeli/riwayat" class="btn btn--outline">Bayar Nanti (Ke Riwayat)</a>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="pay-done-info">
                        <p>Pembayaran untuk pesanan ini telah diproses. Pantau status pengiriman melalui halaman Riwayat Pesanan.</p>
                        <a href="<?= BASE_URL ?>/pembeli/riwayat" class="btn btn--primary">Lihat Status Pesanan</a>
                    </div>
                <?php endif; ?>
            </section>
        </div>

        <!-- Kolom Kanan: Rincian Pesanan -->
        <aside class="pay-page-side">
            <div class="card summary-card">
                <h2>Rincian Pesanan</h2>

                <div class="pay-meta-list">
                    <div><span>Kode Pesanan</span><b><?= e($order['order_code']) ?></b></div>
                    <div><span>Tanggal</span><b><?= e(date('d M Y, H:i', strtotime($order['created_at']))) ?></b></div>
                    <div><span>Kurir</span><b><?= e($order['courier'] ?: 'Reguler UMKM') ?></b></div>
                    <div><span>Metode</span><b><?= e($channel['badge'] . ' • ' . $channel['name']) ?></b></div>
                </div>

                <div class="pay-side-addr">
                    <small>Alamat Pengiriman</small>
                    <p><?= e($order['shipping_address']) ?></p>
                </div>

                <div class="pay-side-items">
                    <?php foreach ($order['items'] as $it): ?>
                        <div class="pay-side-item">
                            <img <?= product_img_attrs($it) ?> loading="lazy">
                            <div class="pay-side-item__info">
                                <div class="pay-side-item__name"><?= e($it['name']) ?></div>
                                <small><?= e($it['store_name']) ?> &bull; <?= (int) $it['quantity'] ?> &times; <?= rupiah($it['price']) ?></small>
                            </div>
                            <b><?= rupiah($it['subtotal']) ?></b>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="summary-rows">
                    <div class="summary-row">
                        <span>Subtotal Produk</span>
                        <b><?= rupiah($subtotalProduk) ?></b>
                    </div>
                    <div class="summary-row">
                        <span>Ongkos Kirim</span>
                        <b class="<?= $ongkir <= 0 ? 'text-green' : '' ?>"><?= $ongkir <= 0 ? 'Gratis' : rupiah($ongkir) ?></b>
                    </div>
                    <?php if ($diskon > 0): ?>
                        <div class="summary-row">
                            <span>Diskon Voucher<?= !empty($order['promo_code']) ? ' (' . e($order['promo_code']) . ')' : '' ?></span>
                            <b class="text-green">-<?= rupiah($diskon) ?></b>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="summary-total">
                    <span>Total Tagihan</span>
                    <b><?= rupiah($totalAmount) ?></b>
                </div>
            </div>
        </aside>
    </div>
</main>
<?php require BASE_PATH . '/views/layouts/footer.php'; ?>
