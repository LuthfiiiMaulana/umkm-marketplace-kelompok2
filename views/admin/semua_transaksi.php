<?php require BASE_PATH . '/views/layouts/admin_panel.php'; ?>

<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title"><?= $mode === 'transaksi' ? 'Kelola Transaksi &amp; Penarikan' : 'Kelola Pesanan' ?></h1>
    <p class="adm-page-sub">Pantau detail pesanan, bukti pembayaran pembeli, ubah status, pembatalan, hingga pencairan dana toko.</p>
  </div>
  <div class="adm-actions">
    <a href="<?= BASE_URL ?>/admin/pesanan" class="adm-btn <?= $mode === 'pesanan' ? 'adm-btn-primary' : 'adm-btn-outline' ?>">Pesanan</a>
    <a href="<?= BASE_URL ?>/admin/transaksi" class="adm-btn <?= $mode === 'transaksi' ? 'adm-btn-primary' : 'adm-btn-outline' ?>">Transaksi &amp; Penarikan</a>
  </div>
</div>

<div class="adm-card">
  <form class="adm-filter-bar" method="GET" action="<?= BASE_URL ?>/admin/<?= $mode === 'transaksi' ? 'transaksi' : 'pesanan' ?>">
    <input type="text" name="q" class="adm-input" placeholder="Cari kode pesanan, pembeli, atau metode..." value="<?= e($q) ?>" style="min-width:220px;flex:1;">
    <select name="status" class="adm-select">
      <option value="">Semua Status</option>
      <option value="pending" <?= $status==='pending'?'selected':'' ?>>Menunggu Bayar / Verifikasi</option>
      <option value="paid" <?= $status==='paid'?'selected':'' ?>>Dibayar</option>
      <option value="processing" <?= $status==='processing'?'selected':'' ?>>Diproses</option>
      <option value="shipped" <?= $status==='shipped'?'selected':'' ?>>Dikirim</option>
      <option value="completed" <?= $status==='completed'?'selected':'' ?>>Selesai</option>
      <option value="cancelled" <?= $status==='cancelled'?'selected':'' ?>>Dibatalkan / Refund</option>
    </select>
    <input type="date" name="from" class="adm-input" value="<?= e($from) ?>" title="Dari tanggal">
    <input type="date" name="to" class="adm-input" value="<?= e($to) ?>" title="Sampai tanggal">
    <button type="submit" class="adm-btn adm-btn-primary">Filter</button>
    <a href="<?= BASE_URL ?>/admin/<?= $mode === 'transaksi' ? 'transaksi' : 'pesanan' ?>" class="adm-btn adm-btn-outline">Reset</a>
  </form>

  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead>
        <tr>
          <th>Kode &amp; Tanggal</th>
          <th>Pembeli &amp; Toko</th>
          <th>Pembayaran</th>
          <th>Total</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
      <?php
        $badgeMap = [
          'pending'    => ['Menunggu', 'amber'],
          'paid'       => ['Dibayar', 'blue'],
          'processing' => ['Diproses', 'blue'],
          'shipped'    => ['Dikirim', 'purple'],
          'completed'  => ['Selesai', 'green'],
          'cancelled'  => ['Dibatalkan', 'red'],
        ];
      ?>
      <?php if (empty($orders)): ?>
        <tr><td colspan="6" class="adm-empty">Tidak ada pesanan yang cocok dengan filter.</td></tr>
      <?php else: foreach ($orders as $o):
        $b = $badgeMap[$o['status']] ?? [$o['status'], 'gray'];
        $proofUrl = '';
        if (!empty($o['payment_proof'])) {
            $proofUrl = (strpos($o['payment_proof'], 'data:') === 0 || strpos($o['payment_proof'], 'http') === 0)
                ? $o['payment_proof']
                : BASE_URL . '/public/uploads/payments/' . rawurlencode($o['payment_proof']);
        }
      ?>
        <tr>
          <td>
            <div style="font-weight:800;"><?= e($o['order_code']) ?></div>
            <div style="font-size:12px;color:var(--adm-muted);"><?= date('d M Y, H:i', strtotime($o['created_at'])) ?></div>
          </td>
          <td>
            <div style="font-weight:600;"><?= e($o['buyer_name']) ?></div>
            <div style="font-size:12px;color:var(--adm-muted);"><?= e($o['store_names'] ?: '-') ?> (<?= (int)$o['item_count'] ?> item)</div>
          </td>
          <td>
            <div style="font-weight:600;"><?= e($o['payment_method'] ?: 'Transfer') ?></div>
            <?php if (!empty($o['promo_code'])): ?>
              <span class="adm-badge green">Voucher: <?= e($o['promo_code']) ?></span>
            <?php endif; ?>
          </td>
          <td>
            <div style="font-weight:800;"><?= rupiah($o['total_amount']) ?></div>
            <?php if ((float)($o['discount_amount'] ?? 0) > 0): ?>
              <div style="font-size:11.5px;color:var(--adm-success);">Hemat <?= rupiah($o['discount_amount']) ?></div>
            <?php endif; ?>
          </td>
          <td><span class="adm-badge <?= $b[1] ?>"><?= e($b[0]) ?></span></td>
          <td>
            <div class="adm-actions">
              <button type="button" class="adm-btn adm-btn-sm adm-btn-outline"
                      onclick='showOrderDetail(<?= json_encode([
                        "code" => $o["order_code"],
                        "buyer" => $o["buyer_name"],
                        "email" => $o["buyer_email"],
                        "phone" => $o["buyer_phone"],
                        "address" => $o["shipping_address"],
                        "payment" => $o["payment_method"],
                        "proof" => $proofUrl,
                        "total" => rupiah($o["total_amount"]),
                        "discount" => rupiah($o["discount_amount"] ?? 0),
                        "ongkir" => rupiah($o["ongkir"] ?? 0),
                        "items" => $o["items"],
                      ], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Detail</button>
              <form method="POST" action="<?= BASE_URL ?>/admin/updatePesananStatus" style="display:inline-flex;gap:4px;">
                <input type="hidden" name="_csrf" value="<?= e(Session::csrfToken()) ?>">
                <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
                <input type="hidden" name="redirect" value="/admin/<?= $mode === 'transaksi' ? 'transaksi' : 'pesanan' ?>">
                <select name="status" class="adm-select" style="padding:5px 8px;font-size:12px;" onchange="this.form.submit()">
                  <?php foreach ($badgeMap as $sk => $sv): ?>
                    <option value="<?= e($sk) ?>" <?= $o['status']===$sk?'selected':'' ?>><?= e($sv[0]) ?></option>
                  <?php endforeach; ?>
                </select>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php if ($mode === 'transaksi'): ?>
<div class="adm-card">
  <div class="adm-card-head">
    <h2 class="adm-card-title">Riwayat Penarikan Saldo Penjual (Withdrawals)</h2>
  </div>
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead>
        <tr>
          <th>Tanggal</th>
          <th>Toko UMKM</th>
          <th>Bank &amp; Rekening</th>
          <th>Nominal</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
      <?php if (empty($withdrawals)): ?>
        <tr><td colspan="5" class="adm-empty">Belum ada riwayat penarikan saldo penjual.</td></tr>
      <?php else: foreach ($withdrawals as $w): ?>
        <tr>
          <td><?= date('d M Y, H:i', strtotime($w['created_at'])) ?></td>
          <td style="font-weight:700;"><?= e($w['store_name']) ?></td>
          <td><?= e(($w['bank_name'] ?? '-') . ' • ' . ($w['bank_account'] ?? '-') . ' a.n. ' . ($w['bank_holder'] ?? '-')) ?></td>
          <td style="font-weight:800;color:var(--adm-primary);"><?= rupiah($w['amount']) ?></td>
          <td><span class="adm-badge green"><?= e(ucfirst($w['status'] ?? 'completed')) ?></span></td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<!-- Modal Detail Pesanan -->
<div class="adm-modal-backdrop" id="orderDetailModal">
  <div class="adm-modal">
    <div class="adm-modal-head">
      <h3 id="odTitle">Detail Pesanan</h3>
      <button type="button" class="adm-modal-close" onclick="closeAdmModal('orderDetailModal')">&times;</button>
    </div>
    <div class="adm-modal-body" id="odBody"></div>
    <div class="adm-modal-foot">
      <button type="button" class="adm-btn adm-btn-outline" onclick="closeAdmModal('orderDetailModal')">Tutup</button>
    </div>
  </div>
</div>

<script>
function showOrderDetail(o) {
  document.getElementById('odTitle').textContent = 'Detail Pesanan ' + o.code;
  var itemsHtml = (o.items || []).map(function(it) {
    return '<div style="display:flex;justify-content:space-between;padding:7px 0;border-bottom:1px solid #eef3f1;">' +
           '<div><strong>' + it.name + '</strong><div style="font-size:12px;color:#64746e;">' + it.store_name + ' &times; ' + it.quantity + '</div></div>' +
           '<div style="font-weight:700;">Rp' + Number(it.subtotal).toLocaleString('id-ID') + '</div></div>';
  }).join('');
  var proofHtml = o.proof
    ? '<div style="margin-top:12px;"><strong>Bukti Pembayaran:</strong><div style="margin-top:6px;"><img src="' + o.proof + '" style="max-width:100%;max-height:260px;border-radius:10px;border:1px solid #e5ece9;"></div></div>'
    : '<div style="margin-top:10px;font-size:12.5px;color:#64746e;">Belum ada bukti pembayaran diunggah (atau metode COD).</div>';
  document.getElementById('odBody').innerHTML =
    '<div style="display:grid;gap:8px;font-size:13.5px;">' +
    '<div><strong>Pembeli:</strong> ' + o.buyer + ' (' + o.email + ' / ' + (o.phone || '-') + ')</div>' +
    '<div><strong>Alamat Pengiriman:</strong> ' + (o.address || '-') + '</div>' +
    '<div><strong>Metode Bayar:</strong> ' + (o.payment || '-') + '</div>' +
    '<div style="margin-top:6px;"><strong>Daftar Produk:</strong>' + itemsHtml + '</div>' +
    '<div style="display:flex;justify-content:space-between;margin-top:6px;"><span>Ongkir</span><strong>' + o.ongkir + '</strong></div>' +
    '<div style="display:flex;justify-content:space-between;"><span>Diskon Voucher</span><strong style="color:#15803d;">-' + o.discount + '</strong></div>' +
    '<div style="display:flex;justify-content:space-between;font-size:16px;padding-top:6px;border-top:1px solid #e5ece9;"><strong>Total Tagihan</strong><strong style="color:#0f7657;">' + o.total + '</strong></div>' +
    proofHtml + '</div>';
  openAdmModal('orderDetailModal');
}
</script>

<?php require BASE_PATH . '/views/layouts/admin_panel_close.php'; ?>
