<?php
require BASE_PATH . '/views/layouts/header.php';
$csrf         = Session::csrfToken();
$filterStatus = $filterStatus ?? '';
?>

<!-- Mobile Sticky Header Pesanan Saya (Persis Referensi Shopee Foto 3) -->
<div class="sh-mobile-bar">
    <a href="<?= BASE_URL ?>/" class="sh-mobile-bar__back" aria-label="Kembali">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
    </a>
    <h1>Pesanan Saya</h1>
    <div class="sh-mobile-bar__right">
        <button type="button" class="sh-mobile-bar__icon" id="sh-toggle-search" aria-label="Cari pesanan">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        </button>
        <a href="<?= BASE_URL ?>/pembeli/notifikasi" class="sh-mobile-bar__icon" aria-label="Notifikasi">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
        </a>
    </div>
</div>

<!-- Tab Garis Bawah Horizontal Gaya Shopee (Mobile Sticky & Desktop Card) -->
<div class="sh-order-tabs-wrap">
    <div class="container">
        <div class="sh-order-tabs" role="tablist">
            <a href="<?= BASE_URL ?>/pembeli/riwayat" class="sh-order-tab <?= $filterStatus === '' ? 'is-active' : '' ?>">Semua</a>
            <a href="<?= BASE_URL ?>/pembeli/riwayat?status=pending" class="sh-order-tab <?= $filterStatus === 'pending' ? 'is-active' : '' ?>">Belum Bayar</a>
            <a href="<?= BASE_URL ?>/pembeli/riwayat?status=paid" class="sh-order-tab <?= $filterStatus === 'paid' ? 'is-active' : '' ?>">Verifikasi</a>
            <a href="<?= BASE_URL ?>/pembeli/riwayat?status=processing" class="sh-order-tab <?= $filterStatus === 'processing' ? 'is-active' : '' ?>">Dikemas</a>
            <a href="<?= BASE_URL ?>/pembeli/riwayat?status=shipped" class="sh-order-tab <?= $filterStatus === 'shipped' ? 'is-active' : '' ?>">Dikirim</a>
            <a href="<?= BASE_URL ?>/pembeli/riwayat?status=completed" class="sh-order-tab <?= $filterStatus === 'completed' ? 'is-active' : '' ?>">Selesai</a>
        </div>
    </div>
</div>

<main class="container page sh-orders-page">
    <!-- Header Desktop & Bar Pencarian Pesanan -->
    <div class="sh-orders-desk-head">
        <div>
            <nav class="breadcrumb"><a href="<?= BASE_URL ?>/">Beranda</a> / <span>Pesanan Saya</span></nav>
            <h1>Pesanan Saya</h1>
        </div>
        <div class="sh-orders-desk-head__right">
            <a href="<?= BASE_URL ?>/pembeli/notifikasi" class="btn btn--outline btn--sm">Notifikasi</a>
            <a href="<?= BASE_URL ?>/" class="btn btn--primary btn--sm">Belanja Lagi</a>
        </div>
    </div>

    <div class="sh-orders-search" id="sh-orders-search">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" id="sh-order-search-input" placeholder="Cari berdasarkan nama toko, nama produk, atau kode pesanan (#SRK)..." autocomplete="off">
    </div>

    <?php if ($orders): ?>
        <div class="sh-order-list" id="sh-order-list">
            <?php foreach ($orders as $ord):
                $stCode   = $ord['status'] ?? 'pending';
                $st       = order_status_meta($stCode, $ord['payment_proof'] ?? null);
                $channel  = find_payment_channel($ord['payment_category'] ?? null, $ord['payment_method'] ?? '');
                $isCod    = (($ord['payment_category'] ?? '') === 'cod' || stripos((string) ($ord['payment_method'] ?? ''), 'COD') !== false);
                $proofUrl = !empty($ord['payment_proof']) ? BASE_URL . '/public/img/bukti/' . rawurlencode($ord['payment_proof']) : '';
                $payLabel = $isCod ? 'COD' : ($channel['badge'] . ' • ' . $channel['name']);

                $items      = $ord['items'] ?? [];
                $firstItem  = $items[0] ?? null;
                $extraItems = array_slice($items, 1);
                $totalQty   = 0;
                $searchHay  = strtolower(($ord['order_code'] ?? '') . ' ' . ($ord['payment_method'] ?? ''));
                foreach ($items as $it) {
                    $totalQty += (int) ($it['quantity'] ?? 1);
                    $searchHay .= ' ' . strtolower(($it['name'] ?? '') . ' ' . ($it['store_name'] ?? ''));
                }
                $storeName = $firstItem['store_name'] ?? 'Mitra UMKM SIRakyat';
                $shortStatus = [
                    'pending'    => 'Belum Bayar',
                    'paid'       => 'Menunggu Verifikasi',
                    'processing' => 'Dikemas',
                    'shipped'    => 'Dikirim',
                    'completed'  => 'Selesai',
                    'cancelled'  => 'Dibatalkan',
                ][$stCode] ?? $st['label'];

                $stripMsg = [
                    'pending'    => 'Selesaikan pembayaran agar penjual dapat segera mengemas pesanan Anda.',
                    'paid'       => 'Bukti pembayaran berhasil diunggah. Menunggu konfirmasi dari penjual.',
                    'processing' => 'Pembayaran terkonfirmasi. Penjual sedang mengemas pesanan UMKM Anda.',
                    'shipped'    => 'Paket sedang dalam pengiriman. Klik "Pesanan Diterima" setelah barang tiba.',
                    'completed'  => 'Pesanan selesai. Terima kasih telah mendukung karya UMKM Nusantara!',
                    'cancelled'  => 'Pesanan ini telah dibatalkan.',
                ][$stCode] ?? '';
            ?>
                <article class="card sh-order-card" data-search="<?= e($searchHay) ?>">
                    <!-- Header Kartu: Badge UMKM + Nama Toko (kiri) & Status Merah (kanan) -->
                    <div class="sh-order-card__head">
                        <div class="sh-order-card__shop">
                            <span class="sh-umkm-tag">UMKM</span>
                            <b><?= e($storeName) ?></b>
                        </div>
                        <span class="sh-order-card__status is-<?= e($stCode) ?>"><?= e($shortStatus) ?></span>
                    </div>

                    <!-- Produk Utama -->
                    <?php if ($firstItem):
                        $origPrice = round((float) $firstItem['price'] * 1.15);
                    ?>
                        <a href="<?= BASE_URL ?>/home/detail/<?= rawurlencode($firstItem['slug']) ?>" class="sh-order-item">
                            <img <?= product_img_attrs($firstItem) ?> class="sh-order-item__img" loading="lazy">
                            <div class="sh-order-item__info">
                                <div class="sh-order-item__name"><?= e($firstItem['name']) ?></div>
                                <div class="sh-order-item__meta">
                                    <span>#<?= e($ord['order_code']) ?> &bull; <?= e(date('d M Y, H:i', strtotime($ord['created_at']))) ?></span>
                                    <b>&times;<?= (int) $firstItem['quantity'] ?></b>
                                </div>
                                <div class="sh-order-item__price">
                                    <del><?= rupiah($origPrice) ?></del>
                                    <b><?= rupiah($firstItem['price']) ?></b>
                                </div>
                            </div>
                        </a>
                    <?php endif; ?>

                    <!-- Produk Tambahan (Expandable "Lihat Semua") -->
                    <?php if (!empty($extraItems)): ?>
                        <div class="sh-order-extra" hidden>
                            <?php foreach ($extraItems as $ex): ?>
                                <a href="<?= BASE_URL ?>/home/detail/<?= rawurlencode($ex['slug']) ?>" class="sh-order-item sh-order-item--sub">
                                    <img <?= product_img_attrs($ex) ?> class="sh-order-item__img" loading="lazy">
                                    <div class="sh-order-item__info">
                                        <div class="sh-order-item__name"><?= e($ex['name']) ?></div>
                                        <div class="sh-order-item__meta">
                                            <span><?= e($ex['store_name']) ?></span>
                                            <b>&times;<?= (int) $ex['quantity'] ?></b>
                                        </div>
                                        <div class="sh-order-item__price">
                                            <b><?= rupiah($ex['price']) ?></b>
                                        </div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" class="sh-expand-btn js-expand-order">
                            Lihat Semua (<?= count($items) ?> produk) &#9662;
                        </button>
                    <?php endif; ?>

                    <!-- Baris Metode Bayar Berlogo Asli + Total Pesanan -->
                    <div class="sh-order-summary">
                        <div class="sh-order-pay-meta">
                            <span class="sh-pay-logo-chip">
                                <img src="<?= e($channel['logo']) ?>" alt="<?= e($channel['name']) ?>" onerror="this.onerror=null;this.src='<?= e($channel['fallback'] ?? '') ?>';">
                            </span>
                            <span><?= e($channel['name']) ?></span>
                            <?php if (!empty($ord['courier'])): ?>
                                <small>&bull; <?= e($ord['courier']) ?></small>
                            <?php endif; ?>
                        </div>
                        <div class="sh-order-total">
                            <span>Total <?= (int) $totalQty ?> produk:</span>
                            <b><?= rupiah($ord['total_amount']) ?></b>
                        </div>
                    </div>

                    <!-- Strip Status Pesanan (Gaya Banner Tipis Shopee) -->
                    <?php if ($stripMsg !== ''): ?>
                        <div class="sh-order-strip is-<?= e($stCode) ?>">
                            <span class="sh-order-strip__dot"></span>
                            <span><?= e($stripMsg) ?></span>
                        </div>
                    <?php endif; ?>

                    <!-- Tombol Aksi Rata Kanan (Gaya Shopee) -->
                    <div class="sh-order-actions">
                        <?php if ($stCode === 'pending' && !$isCod): ?>
                            <a href="<?= BASE_URL ?>/pembeli/pembayaran/<?= (int) $ord['id'] ?>" class="sh-btn sh-btn--primary">
                                Bayar Sekarang
                            </a>
                        <?php endif; ?>

                        <?php if ($proofUrl !== ''): ?>
                            <button type="button" class="sh-btn sh-btn--outline js-open-proof"
                                    data-proof-url="<?= e($proofUrl) ?>"
                                    data-proof-code="#<?= e($ord['order_code']) ?>"
                                    data-proof-pay="<?= e($payLabel) ?>">
                                Lihat Bukti Bayar
                            </button>
                        <?php endif; ?>

                        <?php if ($stCode === 'shipped'): ?>
                            <button type="button" class="sh-btn sh-btn--green js-open-confirm-receive"
                                    data-order-id="<?= (int) $ord['id'] ?>"
                                    data-order-code="#<?= e($ord['order_code']) ?>"
                                    data-order-total="<?= e(rupiah($ord['total_amount'])) ?>">
                                Pesanan Diterima
                            </button>
                        <?php endif; ?>

                        <?php if ($stCode === 'completed' && $firstItem): ?>
                            <a href="<?= BASE_URL ?>/home/detail/<?= rawurlencode($firstItem['slug']) ?>" class="sh-btn sh-btn--outline-red">
                                Beli Lagi
                            </a>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <p class="nt-end-caption" id="sh-order-no-match" hidden>Tidak ada pesanan yang cocok dengan pencarian Anda.</p>
    <?php else: ?>
        <section class="card empty-state">
            <h2><?= $filterStatus !== '' ? 'Belum Ada Pesanan di Tab Ini' : 'Belum Ada Pesanan' ?></h2>
            <p><?= $filterStatus !== '' ? 'Coba lihat tab status lainnya atau mulai berbelanja produk UMKM lokal.' : 'Mulai jelajahi produk-produk pilihan UMKM Nusantara sekarang.' ?></p>
            <a href="<?= $filterStatus !== '' ? BASE_URL . '/pembeli/riwayat' : BASE_URL . '/' ?>" class="btn btn--primary">
                <?= $filterStatus !== '' ? 'Lihat Semua Pesanan' : 'Mulai Belanja' ?>
            </a>
        </section>
    <?php endif; ?>
</main>

<!-- Modal Preview Bukti Pembayaran -->
<div class="proof-modal" id="buyer-proof-modal" hidden role="dialog" aria-modal="true">
    <div class="proof-modal__backdrop" data-close-buyer-proof></div>
    <div class="proof-modal__dialog">
        <div class="proof-modal__head">
            <div>
                <h3 id="buyer-proof-title">Bukti Pembayaran</h3>
                <small id="buyer-proof-sub" style="opacity:.88;font-size:12px"></small>
            </div>
            <button type="button" class="proof-modal__close" data-close-buyer-proof aria-label="Tutup">&times;</button>
        </div>
        <div class="proof-modal__body">
            <img id="buyer-proof-img" src="" alt="Bukti pembayaran" onerror="this.alt='Gambar bukti tidak ditemukan';">
            <div class="proof-modal__foot">
                <a href="#" id="buyer-proof-full" target="_blank" rel="noopener" class="btn btn--outline btn--sm">Buka Ukuran Penuh</a>
                <button type="button" class="btn btn--primary btn--sm" data-close-buyer-proof>Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Interaktif Konfirmasi Pesanan Diterima -->
<div class="proof-modal" id="confirm-receive-modal" hidden role="dialog" aria-modal="true">
    <div class="proof-modal__backdrop" data-close-confirm-receive></div>
    <div class="proof-modal__dialog confirm-dialog">
        <div class="confirm-dialog__body">
            <div class="confirm-dialog__icon confirm-dialog__icon--green">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </div>
            <h3>Konfirmasi Pesanan Diterima?</h3>
            <p>Pastikan paket <b id="cr-order-code">#ORD</b> senilai <b id="cr-order-total">Rp0</b> sudah Anda terima dalam kondisi baik. Setelah dikonfirmasi, dana akan diteruskan ke saldo penjual UMKM.</p>
            <form method="post" action="<?= BASE_URL ?>/pembeli/terimaPesanan" id="cr-form" class="confirm-dialog__actions">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <input type="hidden" name="order_id" id="cr-order-id" value="">
                <button type="button" class="btn btn--outline" data-close-confirm-receive>Belum, Cek Lagi</button>
                <button type="submit" class="btn btn--green" id="cr-submit-btn">Ya, Pesanan Diterima</button>
            </form>
        </div>
    </div>
</div>

<script>
(function () {
    var pModal = document.getElementById('buyer-proof-modal');
    var pImg   = document.getElementById('buyer-proof-img');
    var pTitle = document.getElementById('buyer-proof-title');
    var pSub   = document.getElementById('buyer-proof-sub');
    var pFull  = document.getElementById('buyer-proof-full');
    var rModal = document.getElementById('confirm-receive-modal');

    document.addEventListener('click', function (ev) {
        var btn = ev.target.closest('.js-open-proof');
        if (btn && pModal && pImg) {
            var url = btn.getAttribute('data-proof-url') || '';
            pImg.src = url;
            if (pFull) pFull.href = url;
            if (pTitle) pTitle.textContent = 'Bukti Pembayaran ' + (btn.getAttribute('data-proof-code') || '');
            if (pSub) pSub.textContent = btn.getAttribute('data-proof-pay') || '';
            pModal.hidden = false;
            return;
        }
        if (ev.target.closest('[data-close-buyer-proof]') && pModal) {
            pModal.hidden = true;
            return;
        }

        var rBtn = ev.target.closest('.js-open-confirm-receive');
        if (rBtn && rModal) {
            document.getElementById('cr-order-id').value = rBtn.getAttribute('data-order-id') || '';
            document.getElementById('cr-order-code').textContent = rBtn.getAttribute('data-order-code') || '';
            document.getElementById('cr-order-total').textContent = rBtn.getAttribute('data-order-total') || '';
            rModal.hidden = false;
            return;
        }
        if (ev.target.closest('[data-close-confirm-receive]') && rModal) {
            rModal.hidden = true;
            return;
        }

        var exp = ev.target.closest('.js-expand-order');
        if (exp) {
            var extra = exp.previousElementSibling;
            if (extra) {
                var open = extra.hidden;
                extra.hidden = !open;
                exp.innerHTML = open ? 'Tutup &#9652;' : 'Lihat Semua &#9662;';
            }
        }
    });

    // Pencarian cepat di Pesanan Saya
    var sToggle = document.getElementById('sh-toggle-search');
    var sWrap = document.getElementById('sh-orders-search');
    var sInput = document.getElementById('sh-order-search-input');
    var noMatch = document.getElementById('sh-order-no-match');
    if (sToggle && sWrap && sInput) {
        sToggle.addEventListener('click', function () {
            sWrap.classList.toggle('is-open-mobile');
            if (sWrap.classList.contains('is-open-mobile')) sInput.focus();
        });
    }
    if (sInput) {
        sInput.addEventListener('input', function () {
            var q = sInput.value.trim().toLowerCase();
            var shown = 0;
            document.querySelectorAll('#sh-order-list .sh-order-card').forEach(function (card) {
                var ok = !q || (card.getAttribute('data-search') || '').indexOf(q) !== -1;
                card.hidden = !ok;
                if (ok) shown++;
            });
            if (noMatch) noMatch.hidden = shown > 0;
        });
    }

    var crForm = document.getElementById('cr-form');
    if (crForm) {
        crForm.addEventListener('submit', function () {
            var b = document.getElementById('cr-submit-btn');
            if (b) { b.disabled = true; b.textContent = 'Memproses...'; }
        });
    }

    document.addEventListener('keydown', function (ev) {
        if (ev.key === 'Escape') {
            if (pModal) pModal.hidden = true;
            if (rModal) rModal.hidden = true;
        }
    });
})();
</script>
<?php require BASE_PATH . '/views/layouts/footer.php'; ?>
