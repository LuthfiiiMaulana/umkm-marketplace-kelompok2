<?php
require BASE_PATH . '/views/layouts/header.php';
$csrf         = Session::csrfToken();
$filterStatus = $filterStatus ?? '';
$reviewedKeys = $reviewedKeys ?? [];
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
<?php $tc = $tabCounts ?? ['all'=>0,'pending'=>0,'paid'=>0,'processing'=>0,'shipped'=>0,'completed'=>0]; ?>
<div class="sh-order-tabs-wrap">
    <div class="container">
        <div class="sh-order-tabs" role="tablist">
            <a href="<?= BASE_URL ?>/pembeli/riwayat" class="sh-order-tab <?= $filterStatus === '' ? 'is-active' : '' ?>">Semua<?= $tc['all'] > 0 ? ' (' . (int)$tc['all'] . ')' : '' ?></a>
            <a href="<?= BASE_URL ?>/pembeli/riwayat?status=pending" class="sh-order-tab <?= $filterStatus === 'pending' ? 'is-active' : '' ?>">Belum Bayar<?= $tc['pending'] > 0 ? ' (' . (int)$tc['pending'] . ')' : '' ?></a>
            <a href="<?= BASE_URL ?>/pembeli/riwayat?status=paid" class="sh-order-tab <?= $filterStatus === 'paid' ? 'is-active' : '' ?>">Verifikasi<?= $tc['paid'] > 0 ? ' (' . (int)$tc['paid'] . ')' : '' ?></a>
            <a href="<?= BASE_URL ?>/pembeli/riwayat?status=processing" class="sh-order-tab <?= $filterStatus === 'processing' ? 'is-active' : '' ?>">Dikemas<?= $tc['processing'] > 0 ? ' (' . (int)$tc['processing'] . ')' : '' ?></a>
            <a href="<?= BASE_URL ?>/pembeli/riwayat?status=shipped" class="sh-order-tab <?= $filterStatus === 'shipped' ? 'is-active' : '' ?>">Dikirim<?= $tc['shipped'] > 0 ? ' (' . (int)$tc['shipped'] . ')' : '' ?></a>
            <a href="<?= BASE_URL ?>/pembeli/riwayat?status=completed" class="sh-order-tab <?= $filterStatus === 'completed' ? 'is-active' : '' ?>">Selesai<?= $tc['completed'] > 0 ? ' (' . (int)$tc['completed'] . ')' : '' ?></a>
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

                        <?php if ($stCode === 'completed' && $firstItem):
                            $unreviewedItems = [];
                            foreach ($items as $it) {
                                $rk = ((int) $ord['id']) . '_' . ((int) $it['product_id']);
                                if (empty($reviewedKeys[$rk])) {
                                    $unreviewedItems[] = [
                                        'product_id' => (int) $it['product_id'],
                                        'name'       => $it['name'],
                                        'store_name' => $it['store_name'],
                                        'img'        => product_image($it['image'] ?? null, $it['slug'] ?? '', $it['name'] ?? '', $it['category_slug'] ?? ''),
                                    ];
                                }
                            }
                        ?>
                            <a href="<?= BASE_URL ?>/home/detail/<?= rawurlencode($firstItem['slug']) ?>" class="sh-btn sh-btn--outline">
                                Beli Lagi
                            </a>
                            <?php if (!empty($unreviewedItems)): ?>
                                <button type="button" class="sh-btn sh-btn--primary js-open-review"
                                        data-order-id="<?= (int) $ord['id'] ?>"
                                        data-order-code="#<?= e($ord['order_code']) ?>"
                                        data-items='<?= e(json_encode($unreviewedItems)) ?>'>
                                    &#9733; Beri Ulasan
                                </button>
                            <?php else: ?>
                                <span class="sh-reviewed-badge">&#10003; Sudah Diulas</span>
                            <?php endif; ?>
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

<!-- Modal Interaktif "Ulasan Produk" Gaya Ruparupa (Bintang, Tag Keunggulan, Maks. 3 Foto & Anonim) -->
<div class="proof-modal rv-modal" id="review-modal" hidden role="dialog" aria-modal="true" aria-labelledby="rv-modal-title">
    <div class="proof-modal__backdrop" data-close-review></div>
    <div class="proof-modal__dialog rv-dialog">
        <div class="rv-dialog__head">
            <h3 id="rv-modal-title">Ulasan Produk</h3>
            <button type="button" class="rv-dialog__close" data-close-review aria-label="Tutup">&times;</button>
        </div>
        <form method="post" action="<?= BASE_URL ?>/pembeli/kirimUlasan" enctype="multipart/form-data" id="rv-form" class="rv-dialog__body">
            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
            <input type="hidden" name="order_id" id="rv-order-id" value="">
            <input type="hidden" name="product_id" id="rv-product-id" value="">
            <input type="hidden" name="rating" id="rv-rating" value="5">

            <!-- Pemilih Produk (muncul jika pesanan berisi > 1 produk belum diulas) -->
            <div class="rv-item-picker" id="rv-item-picker" hidden></div>

            <!-- Info Produk Terpilih + 5 Bintang Interaktif -->
            <div class="rv-prod-row">
                <img id="rv-prod-img" src="" alt="Produk" class="rv-prod-img">
                <div class="rv-prod-info">
                    <b id="rv-prod-name">Nama Produk</b>
                    <div class="rv-stars" id="rv-stars" role="radiogroup" aria-label="Pilih rating bintang">
                        <button type="button" class="rv-star is-on" data-star="1" aria-label="1 bintang">&#9733;</button>
                        <button type="button" class="rv-star is-on" data-star="2" aria-label="2 bintang">&#9733;</button>
                        <button type="button" class="rv-star is-on" data-star="3" aria-label="3 bintang">&#9733;</button>
                        <button type="button" class="rv-star is-on" data-star="4" aria-label="4 bintang">&#9733;</button>
                        <button type="button" class="rv-star is-on" data-star="5" aria-label="5 bintang">&#9733;</button>
                        <span class="rv-star-label" id="rv-star-label">Sangat Baik</span>
                    </div>
                </div>
            </div>

            <!-- Apa saja yang baik? (Tag Pill Multi-Select) -->
            <div class="rv-group">
                <label class="rv-label">Apa saja yang baik?</label>
                <div class="rv-tags" id="rv-tags">
                    <label class="rv-tag"><input type="checkbox" name="tags[]" value="Kualitas produk baik"><span>Kualitas produk baik</span></label>
                    <label class="rv-tag"><input type="checkbox" name="tags[]" value="Produk sangat membantu"><span>Produk sangat membantu</span></label>
                    <label class="rv-tag"><input type="checkbox" name="tags[]" value="Sesuai dengan deskripsi"><span>Sesuai dengan deskripsi</span></label>
                    <label class="rv-tag"><input type="checkbox" name="tags[]" value="Pengiriman cepat &amp; aman"><span>Pengiriman cepat &amp; aman</span></label>
                </div>
            </div>

            <!-- Ceritakan Pengalaman Anda + Counter 0/250 -->
            <div class="rv-group">
                <div class="rv-label-row">
                    <label class="rv-label" for="rv-comment">Ceritakan pengalaman Anda</label>
                    <span class="rv-counter" id="rv-counter">0/250</span>
                </div>
                <textarea id="rv-comment" name="comment" rows="3" maxlength="250"
                          placeholder="Tulis ulasan jujur tentang kualitas barang, kemasan, dan pelayanan toko UMKM..." required></textarea>
            </div>

            <!-- Unggah Foto (Maksimal 3 Foto + Preview & Tombol Hapus) -->
            <div class="rv-group">
                <label class="rv-label">Unggah Foto</label>
                <div class="rv-photo-grid" id="rv-photo-grid">
                    <label class="rv-photo-add" id="rv-photo-add-btn" for="rv-photo-input" title="Tambah foto ulasan">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                        <span>Tambah</span>
                    </label>
                </div>
                <input type="file" id="rv-photo-input" name="review_photos[]" accept="image/png,image/jpeg,image/webp" multiple hidden>
                <small class="rv-photo-hint">Unggah maksimal 3 foto dengan format PNG, JPG, atau WEBP (maks. 2 MB per foto).</small>
            </div>

            <!-- Checkbox Mode Anonim -->
            <label class="rv-anon-check">
                <input type="checkbox" name="is_anonymous" value="1" id="rv-anon">
                <span>Jangan tampilkan nama saya</span>
            </label>

            <button type="submit" class="btn btn--primary btn--lg rv-submit-btn" id="rv-submit-btn">Kirim Ulasan</button>
        </form>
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
            var rvM = document.getElementById('review-modal');
            if (rvM) rvM.hidden = true;
        }
    });

    // ---- Interaktivitas Modal "Beri Ulasan" Gaya Ruparupa ----
    var rvModal   = document.getElementById('review-modal');
    var rvForm    = document.getElementById('rv-form');
    var rvOrderId = document.getElementById('rv-order-id');
    var rvProdId  = document.getElementById('rv-product-id');
    var rvProdImg = document.getElementById('rv-prod-img');
    var rvProdNm  = document.getElementById('rv-prod-name');
    var rvPicker  = document.getElementById('rv-item-picker');
    var rvRating  = document.getElementById('rv-rating');
    var rvStarLbl = document.getElementById('rv-star-label');
    var rvComment = document.getElementById('rv-comment');
    var rvCounter = document.getElementById('rv-counter');
    var rvFileInp = document.getElementById('rv-photo-input');
    var rvGrid    = document.getElementById('rv-photo-grid');
    var rvAddBtn  = document.getElementById('rv-photo-add-btn');
    var rvSubmit  = document.getElementById('rv-submit-btn');
    var starLabels = { 1: 'Sangat Kurang', 2: 'Kurang', 3: 'Cukup', 4: 'Baik', 5: 'Sangat Baik' };
    var pickedFiles = [];

    function paintStars(val) {
        if (rvRating) rvRating.value = String(val);
        if (rvStarLbl) rvStarLbl.textContent = starLabels[val] || 'Sangat Baik';
        document.querySelectorAll('#rv-stars .rv-star').forEach(function (s) {
            s.classList.toggle('is-on', (+s.getAttribute('data-star')) <= val);
        });
    }

    function selectReviewItem(item) {
        if (!item) return;
        if (rvProdId) rvProdId.value = String(item.product_id || '');
        if (rvProdImg) rvProdImg.src = item.img || '';
        if (rvProdNm) rvProdNm.textContent = item.name || 'Produk UMKM';
    }

    function syncFileInput() {
        if (!rvFileInp || typeof DataTransfer === 'undefined') return;
        var dt = new DataTransfer();
        pickedFiles.forEach(function (f) { dt.items.add(f); });
        rvFileInp.files = dt.files;
    }

    function renderPhotoThumbs() {
        if (!rvGrid || !rvAddBtn) return;
        rvGrid.querySelectorAll('.rv-photo-thumb').forEach(function (el) { el.remove(); });
        pickedFiles.forEach(function (file, idx) {
            var wrap = document.createElement('div');
            wrap.className = 'rv-photo-thumb';
            var img = document.createElement('img');
            img.alt = 'Foto ulasan';
            var rd = new FileReader();
            rd.onload = function (e) { img.src = e.target.result; };
            rd.readAsDataURL(file);

            var del = document.createElement('button');
            del.type = 'button';
            del.className = 'rv-photo-del';
            del.setAttribute('aria-label', 'Hapus foto');
            del.innerHTML = '&#128465;';
            del.addEventListener('click', function () {
                pickedFiles.splice(idx, 1);
                syncFileInput();
                renderPhotoThumbs();
            });
            wrap.appendChild(img);
            wrap.appendChild(del);
            rvGrid.insertBefore(wrap, rvAddBtn);
        });
        rvAddBtn.hidden = pickedFiles.length >= 3;
    }

    document.querySelectorAll('#rv-stars .rv-star').forEach(function (stBtn) {
        stBtn.addEventListener('click', function () {
            paintStars(parseInt(stBtn.getAttribute('data-star') || '5', 10));
        });
    });

    if (rvComment && rvCounter) {
        rvComment.addEventListener('input', function () {
            rvCounter.textContent = rvComment.value.length + '/250';
        });
    }

    if (rvFileInp) {
        rvFileInp.addEventListener('change', function () {
            var list = Array.prototype.slice.call(rvFileInp.files || []);
            list.forEach(function (f) {
                if (pickedFiles.length < 3 && f.size <= 2 * 1024 * 1024) {
                    pickedFiles.push(f);
                }
            });
            syncFileInput();
            renderPhotoThumbs();
        });
    }

    document.addEventListener('click', function (ev) {
        var openRv = ev.target.closest('.js-open-review');
        if (openRv && rvModal) {
            var items = [];
            try { items = JSON.parse(openRv.getAttribute('data-items') || '[]'); } catch (e) {}
            if (!items.length) return;

            if (rvForm) rvForm.reset();
            if (rvOrderId) rvOrderId.value = openRv.getAttribute('data-order-id') || '';
            pickedFiles = [];
            syncFileInput();
            renderPhotoThumbs();
            paintStars(5);
            if (rvCounter) rvCounter.textContent = '0/250';
            if (rvSubmit) { rvSubmit.disabled = false; rvSubmit.textContent = 'Kirim Ulasan'; }

            selectReviewItem(items[0]);
            if (rvPicker) {
                if (items.length > 1) {
                    rvPicker.hidden = false;
                    rvPicker.innerHTML = items.map(function (it, i) {
                        return '<button type="button" class="rv-pick-pill ' + (i === 0 ? 'is-active' : '') + '" data-rv-idx="' + i + '">' +
                            String(it.name || '').replace(/</g, '&lt;') + '</button>';
                    }).join('');
                    rvPicker.querySelectorAll('[data-rv-idx]').forEach(function (pb) {
                        pb.addEventListener('click', function () {
                            rvPicker.querySelectorAll('[data-rv-idx]').forEach(function (x) { x.classList.remove('is-active'); });
                            pb.classList.add('is-active');
                            selectReviewItem(items[parseInt(pb.getAttribute('data-rv-idx'), 10)]);
                        });
                    });
                } else {
                    rvPicker.hidden = true;
                    rvPicker.innerHTML = '';
                }
            }
            rvModal.hidden = false;
            return;
        }
        if (ev.target.closest('[data-close-review]') && rvModal) {
            rvModal.hidden = true;
        }
    });

    if (rvForm && rvSubmit) {
        rvForm.addEventListener('submit', function () {
            rvSubmit.disabled = true;
            rvSubmit.textContent = 'Mengirim Ulasan...';
        });
    }
})();
</script>
<?php require BASE_PATH . '/views/layouts/footer.php'; ?>
