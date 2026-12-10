<?php
require BASE_PATH . '/views/layouts/sidebar_panel.php';
$csrf = Session::csrfToken();
?>

<div class="sp-page-head">
    <div>
        <h1>Pesanan Masuk</h1>
        <p>Verifikasi bukti pembayaran pembeli, proses pesanan, lalu klik kirim. Saldo toko otomatis bertambah saat pembeli mengonfirmasi pesanan diterima.</p>
    </div>
</div>

<!-- Tab Filter Status Pesanan -->
<div class="sp-tabs">
    <a href="<?= BASE_URL ?>/penjual/pesanan" class="sp-tab <?= $filterStatus === '' ? 'is-active' : '' ?>">Semua</a>
    <a href="<?= BASE_URL ?>/penjual/pesanan?status=paid" class="sp-tab <?= $filterStatus === 'paid' ? 'is-active' : '' ?>">Menunggu Verifikasi</a>
    <a href="<?= BASE_URL ?>/penjual/pesanan?status=pending" class="sp-tab <?= $filterStatus === 'pending' ? 'is-active' : '' ?>">Menunggu Bayar</a>
    <a href="<?= BASE_URL ?>/penjual/pesanan?status=processing" class="sp-tab <?= $filterStatus === 'processing' ? 'is-active' : '' ?>">Diproses</a>
    <a href="<?= BASE_URL ?>/penjual/pesanan?status=shipped" class="sp-tab <?= $filterStatus === 'shipped' ? 'is-active' : '' ?>">Dikirim</a>
    <a href="<?= BASE_URL ?>/penjual/pesanan?status=completed" class="sp-tab <?= $filterStatus === 'completed' ? 'is-active' : '' ?>">Selesai</a>
</div>

<section class="sp-card sp-table-card">
    <div class="sp-table-wrap">
        <table class="sp-table">
            <thead>
                <tr>
                    <th>Kode Pesanan</th>
                    <th>Pembeli &amp; Produk</th>
                    <th>Pembayaran &amp; Bukti</th>
                    <th>Subtotal Toko</th>
                    <th>Status</th>
                    <th>Aksi Cepat</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($orders): ?>
                    <?php foreach ($orders as $ord):
                        $st       = order_status_meta($ord['status'] ?? 'pending', $ord['payment_proof'] ?? null);
                        $channel  = find_payment_channel($ord['payment_category'] ?? null, $ord['payment_method'] ?? '');
                        $isCod    = (($ord['payment_category'] ?? '') === 'cod' || stripos((string) ($ord['payment_method'] ?? ''), 'COD') !== false);
                        $payLabel = $isCod ? 'COD • Bayar di Tempat' : ($channel['badge'] . ' • ' . $channel['name']);
                        $proofUrl = !empty($ord['payment_proof']) ? BASE_URL . '/public/img/bukti/' . rawurlencode($ord['payment_proof']) : '';
                    ?>
                        <tr>
                            <td>
                                <b>#<?= e($ord['order_code']) ?></b><br>
                                <small><?= e(date('d M Y, H:i', strtotime($ord['created_at']))) ?></small>
                                <?php if (!empty($ord['courier'])): ?>
                                    <br><small style="color:#666"><?= e($ord['courier']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <b><?= e($ord['buyer_name']) ?></b><br>
                                <small><?= e($ord['first_product_name']) ?><?= (int) $ord['item_count'] > 1 ? ' +' . ((int) $ord['item_count'] - 1) . ' item lainnya' : '' ?> (<?= (int) $ord['total_qty'] ?> pcs)</small>
                            </td>
                            <td>
                                <span class="sp-pay-chip <?= $isCod ? 'is-cod' : '' ?>">
                                    <span class="sp-pay-logo-box"><img src="<?= e($channel['logo']) ?>" alt="<?= e($channel['name']) ?>" class="sp-pay-logo" onerror="this.onerror=null;this.src='<?= e($channel['fallback'] ?? '') ?>';"></span>
                                    <span><?= e($payLabel) ?></span>
                                </span><br>
                                <?php if ($proofUrl !== ''): ?>
                                    <button type="button" class="sp-link-btn" data-proof-url="<?= e($proofUrl) ?>" data-proof-meta="#<?= e($ord['order_code']) ?> • <?= e($payLabel) ?>">
                                        Lihat Bukti Bayar
                                    </button>
                                <?php elseif ($isCod): ?>
                                    <small style="color:#0F7A4D">Bayar tunai ke kurir</small>
                                <?php else: ?>
                                    <small style="color:#888">Belum upload bukti</small>
                                <?php endif; ?>
                            </td>
                            <td><b><?= rupiah($ord['store_subtotal']) ?></b></td>
                            <td><span class="sp-pill <?= e($st['seller_cls']) ?>"><?= e($st['label']) ?></span></td>
                            <td>
                                <div class="sp-order-actions">
                                    <?php if (($ord['status'] ?? '') === 'paid' || (($ord['status'] ?? '') === 'pending' && $proofUrl !== '')): ?>
                                        <button type="button" class="sp-btn-xs sp-btn-xs--green js-order-action"
                                                data-order-id="<?= (int) $ord['id'] ?>"
                                                data-order-code="#<?= e($ord['order_code']) ?>"
                                                data-buyer="<?= e($ord['buyer_name']) ?>"
                                                data-subtotal="<?= e(rupiah($ord['store_subtotal'])) ?>"
                                                data-pay="<?= e($payLabel) ?>"
                                                data-proof="<?= e($proofUrl) ?>"
                                                data-next-status="processing"
                                                data-action-title="Konfirmasi &amp; Proses Pesanan?"
                                                data-action-desc="Pastikan foto bukti pembayaran sudah sesuai. Pesanan akan masuk ke tahap pengemasan (Diproses)."
                                                data-action-btn="Ya, Konfirmasi &amp; Proses"
                                                data-action-tone="green">&#10003; Konfirmasi &amp; Proses</button>
                                        <button type="button" class="sp-btn-xs sp-btn-xs--del js-order-action"
                                                data-order-id="<?= (int) $ord['id'] ?>"
                                                data-order-code="#<?= e($ord['order_code']) ?>"
                                                data-buyer="<?= e($ord['buyer_name']) ?>"
                                                data-subtotal="<?= e(rupiah($ord['store_subtotal'])) ?>"
                                                data-pay="<?= e($payLabel) ?>"
                                                data-proof=""
                                                data-next-status="cancelled"
                                                data-action-title="Tolak &amp; Batalkan Pesanan?"
                                                data-action-desc="Pesanan akan dibatalkan dan tidak dilanjutkan ke tahap pengiriman."
                                                data-action-btn="Ya, Batalkan Pesanan"
                                                data-action-tone="red">Tolak</button>
                                    <?php elseif (($ord['status'] ?? '') === 'pending'): ?>
                                        <small style="color:#888">Menunggu bayar pembeli</small>
                                    <?php elseif (($ord['status'] ?? '') === 'processing'): ?>
                                        <button type="button" class="sp-btn-xs sp-btn-xs--primary js-order-action"
                                                data-order-id="<?= (int) $ord['id'] ?>"
                                                data-order-code="#<?= e($ord['order_code']) ?>"
                                                data-buyer="<?= e($ord['buyer_name']) ?>"
                                                data-subtotal="<?= e(rupiah($ord['store_subtotal'])) ?>"
                                                data-pay="<?= e($payLabel) ?>"
                                                data-proof=""
                                                data-next-status="shipped"
                                                data-action-title="Kirim Pesanan ke Pembeli?"
                                                data-action-desc="Status pesanan akan berubah menjadi Dikirim. Pembeli dapat segera mengonfirmasi penerimaan paket."
                                                data-action-btn="Ya, Kirim Sekarang"
                                                data-action-tone="primary">Kirim Pesanan</button>
                                    <?php elseif (($ord['status'] ?? '') === 'shipped'): ?>
                                        <small style="color:#B45309;font-weight:600">Menunggu konfirmasi pembeli</small>
                                    <?php elseif (($ord['status'] ?? '') === 'completed'): ?>
                                        <small style="color:#0F7A4D;font-weight:700">&#10003; Selesai &amp; Saldo Cair</small>
                                    <?php else: ?>
                                        <small style="color:#999">Dibatalkan</small>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="sp-empty">Belum ada pesanan pada filter status ini.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<!-- Modal Preview Bukti Pembayaran -->
<div class="sp-modal" id="sp-proof-modal" hidden>
    <div class="sp-modal__backdrop" data-close-proof></div>
    <div class="sp-modal__dialog sp-modal__dialog--sm sp-modal--pop">
        <div class="sp-modal__head">
            <h3 id="sp-proof-title">Bukti Pembayaran Pembeli</h3>
            <button type="button" class="sp-modal__close" data-close-proof>&times;</button>
        </div>
        <div class="sp-modal__body" style="text-align:center">
            <img id="sp-proof-img" src="" alt="Bukti transfer" style="max-height:420px;margin:0 auto;border-radius:10px;border:1px solid #eee">
        </div>
    </div>
</div>

<!-- Modal Interaktif Konfirmasi Aksi Pesanan Penjual -->
<div class="sp-modal" id="sp-order-action-modal" hidden>
    <div class="sp-modal__backdrop" data-close-action></div>
    <div class="sp-modal__dialog sp-modal__dialog--sm sp-modal--pop">
        <div class="sp-modal__head">
            <h3 id="oa-title">Konfirmasi Pesanan</h3>
            <button type="button" class="sp-modal__close" data-close-action>&times;</button>
        </div>
        <div class="sp-modal__body">
            <div class="sp-oa-summary">
                <div><span>Pesanan</span><b id="oa-code">#ORD</b></div>
                <div><span>Pembeli</span><b id="oa-buyer">-</b></div>
                <div><span>Pembayaran</span><b id="oa-pay">-</b></div>
                <div><span>Subtotal</span><b id="oa-subtotal">Rp0</b></div>
            </div>
            <div id="oa-proof-wrap" style="text-align:center;margin:12px 0" hidden>
                <small style="display:block;color:#6C7589;margin-bottom:6px;font-weight:700">Preview Bukti Transfer Pembeli:</small>
                <img id="oa-proof-img" src="" alt="Bukti bayar" style="max-height:190px;margin:0 auto;border-radius:10px;border:1px solid #EAECF2">
            </div>
            <p id="oa-desc" style="font-size:13.5px;color:#4A5162;line-height:1.55;margin:10px 0 16px"></p>
            <form method="post" action="<?= BASE_URL ?>/penjual/updateStatusPesanan" id="oa-form" class="sp-modal__foot">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <input type="hidden" name="order_id" id="oa-order-id" value="">
                <input type="hidden" name="status" id="oa-status" value="">
                <button type="button" class="sp-btn sp-btn--outline" data-close-action>Batal</button>
                <button type="submit" class="sp-btn sp-btn--primary" id="oa-submit-btn">Konfirmasi</button>
            </form>
        </div>
    </div>
</div>

<script>
(function () {
    var modal = document.getElementById('sp-proof-modal');
    var img = document.getElementById('sp-proof-img');
    var title = document.getElementById('sp-proof-title');

    var oaModal = document.getElementById('sp-order-action-modal');
    var oaSubmit = document.getElementById('oa-submit-btn');

    document.addEventListener('click', function (ev) {
        var pb = ev.target.closest('[data-proof-url]');
        if (pb && modal && img) {
            img.src = pb.getAttribute('data-proof-url');
            if (title) title.textContent = 'Bukti Bayar ' + (pb.getAttribute('data-proof-meta') || '');
            modal.hidden = false;
            return;
        }
        if (ev.target.closest('[data-close-proof]') && modal) {
            modal.hidden = true;
            return;
        }

        var ab = ev.target.closest('.js-order-action');
        if (ab && oaModal) {
            document.getElementById('oa-title').textContent = ab.getAttribute('data-action-title') || 'Konfirmasi';
            document.getElementById('oa-desc').textContent = ab.getAttribute('data-action-desc') || '';
            document.getElementById('oa-code').textContent = ab.getAttribute('data-order-code') || '';
            document.getElementById('oa-buyer').textContent = ab.getAttribute('data-buyer') || '';
            document.getElementById('oa-pay').textContent = ab.getAttribute('data-pay') || '';
            document.getElementById('oa-subtotal').textContent = ab.getAttribute('data-subtotal') || '';
            document.getElementById('oa-order-id').value = ab.getAttribute('data-order-id') || '';
            document.getElementById('oa-status').value = ab.getAttribute('data-next-status') || '';

            var pUrl = ab.getAttribute('data-proof') || '';
            var pWrap = document.getElementById('oa-proof-wrap');
            var pImg  = document.getElementById('oa-proof-img');
            if (pWrap && pImg) {
                pWrap.hidden = !pUrl;
                if (pUrl) pImg.src = pUrl;
            }

            if (oaSubmit) {
                oaSubmit.disabled = false;
                oaSubmit.textContent = ab.getAttribute('data-action-btn') || 'Konfirmasi';
                var tone = ab.getAttribute('data-action-tone') || 'primary';
                oaSubmit.className = 'sp-btn ' + (tone === 'green' ? 'sp-btn--green' : 'sp-btn--primary');
            }
            oaModal.hidden = false;
            return;
        }
        if (ev.target.closest('[data-close-action]') && oaModal) {
            oaModal.hidden = true;
        }
    });

    var oaForm = document.getElementById('oa-form');
    if (oaForm && oaSubmit) {
        oaForm.addEventListener('submit', function () {
            oaSubmit.disabled = true;
            oaSubmit.textContent = 'Memproses...';
        });
    }

    document.addEventListener('keydown', function (ev) {
        if (ev.key === 'Escape') {
            if (modal) modal.hidden = true;
            if (oaModal) oaModal.hidden = true;
        }
    });
})();
</script>

<?php require BASE_PATH . '/views/layouts/sidebar_panel_close.php'; ?>
