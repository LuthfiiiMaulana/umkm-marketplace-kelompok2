<?php
require BASE_PATH . '/views/layouts/sidebar_panel.php';
$csrf = Session::csrfToken();
$statusMap = [
    'pending'    => ['label' => 'Menunggu Konfirmasi', 'cls' => 'is-warn'],
    'paid'       => ['label' => 'Sudah Dibayar',       'cls' => 'is-blue'],
    'processing' => ['label' => 'Diproses',            'cls' => 'is-blue'],
    'shipped'    => ['label' => 'Dikirim',             'cls' => 'is-amber'],
    'completed'  => ['label' => 'Selesai',             'cls' => 'is-green'],
    'cancelled'  => ['label' => 'Dibatalkan',          'cls' => 'is-red'],
];
?>

<div class="sp-page-head">
    <div>
        <h1>Pesanan Masuk</h1>
        <p>Verifikasi bukti transfer pembeli dan perbarui status pengiriman pesanan toko Anda.</p>
    </div>
</div>

<!-- Tab Filter Status Pesanan -->
<div class="sp-tabs">
    <a href="<?= BASE_URL ?>/penjual/pesanan" class="sp-tab <?= $filterStatus === '' ? 'is-active' : '' ?>">Semua</a>
    <a href="<?= BASE_URL ?>/penjual/pesanan?status=pending" class="sp-tab <?= $filterStatus === 'pending' ? 'is-active' : '' ?>">Menunggu Konfirmasi</a>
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
                    <th>Update Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($orders): ?>
                    <?php foreach ($orders as $ord):
                        $st = $statusMap[$ord['status']] ?? ['label' => ucfirst($ord['status']), 'cls' => 'is-warn'];
                        $proofUrl = !empty($ord['payment_proof']) ? BASE_URL . '/public/img/bukti/' . rawurlencode($ord['payment_proof']) : '';
                    ?>
                        <tr>
                            <td>
                                <b>#<?= e($ord['order_code']) ?></b><br>
                                <small><?= e(date('d M Y, H:i', strtotime($ord['created_at']))) ?></small>
                            </td>
                            <td>
                                <b><?= e($ord['buyer_name']) ?></b><br>
                                <small><?= e($ord['first_product_name']) ?><?= (int) $ord['item_count'] > 1 ? ' +' . ((int) $ord['item_count'] - 1) . ' item lainnya' : '' ?> (<?= (int) $ord['total_qty'] ?> pcs)</small>
                            </td>
                            <td>
                                <div><?= e($ord['payment_method'] ?: '-') ?></div>
                                <?php if ($proofUrl !== ''): ?>
                                    <button type="button" class="sp-link-btn" data-proof-url="<?= e($proofUrl) ?>">Lihat Bukti Transfer</button>
                                <?php else: ?>
                                    <small style="color:#888">Belum ada foto bukti</small>
                                <?php endif; ?>
                            </td>
                            <td><b><?= rupiah($ord['store_subtotal']) ?></b></td>
                            <td><span class="sp-pill <?= e($st['cls']) ?>"><?= e($st['label']) ?></span></td>
                            <td>
                                <form method="post" action="<?= BASE_URL ?>/penjual/updateStatusPesanan" class="sp-status-form">
                                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                    <input type="hidden" name="order_id" value="<?= (int) $ord['id'] ?>">
                                    <select name="status">
                                        <option value="pending" <?= $ord['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="paid" <?= $ord['status'] === 'paid' ? 'selected' : '' ?>>Paid (Dibayar)</option>
                                        <option value="processing" <?= $ord['status'] === 'processing' ? 'selected' : '' ?>>Processing (Diproses)</option>
                                        <option value="shipped" <?= $ord['status'] === 'shipped' ? 'selected' : '' ?>>Shipped (Dikirim)</option>
                                        <option value="completed" <?= $ord['status'] === 'completed' ? 'selected' : '' ?>>Completed (Selesai)</option>
                                        <option value="cancelled" <?= $ord['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                    </select>
                                    <button type="submit" class="sp-btn-xs sp-btn-xs--edit">Simpan</button>
                                </form>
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
    <div class="sp-modal__dialog sp-modal__dialog--sm">
        <div class="sp-modal__head">
            <h3>Bukti Pembayaran Pembeli</h3>
            <button type="button" class="sp-modal__close" data-close-proof>&times;</button>
        </div>
        <div class="sp-modal__body" style="text-align:center">
            <img id="sp-proof-img" src="" alt="Bukti transfer" style="max-height:420px;margin:0 auto;border-radius:10px;border:1px solid #eee">
        </div>
    </div>
</div>

<script>
(function () {
    var modal = document.getElementById('sp-proof-modal');
    var img = document.getElementById('sp-proof-img');
    document.querySelectorAll('[data-proof-url]').forEach(function (b) {
        b.addEventListener('click', function () {
            img.src = b.getAttribute('data-proof-url');
            modal.hidden = false;
        });
    });
    document.querySelectorAll('[data-close-proof]').forEach(function (el) {
        el.addEventListener('click', function () { modal.hidden = true; });
    });
})();
</script>

<?php require BASE_PATH . '/views/layouts/sidebar_panel_close.php'; ?>
