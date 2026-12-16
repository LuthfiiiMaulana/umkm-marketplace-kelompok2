<?php require BASE_PATH . '/views/layouts/admin_panel.php'; ?>

<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Laporan Pendapatan &amp; Marketing</h1>
    <p class="adm-page-sub">Statistik penjualan, pendapatan marketplace, komisi penjual, diskon voucher, dan performa iklan berdasarkan rentang tanggal.</p>
  </div>
  <button type="button" class="adm-btn adm-btn-outline" onclick="window.print()">Cetak Laporan</button>
</div>

<div class="adm-card">
  <form class="adm-filter-bar" method="GET" action="<?= BASE_URL ?>/admin/laporan">
    <label style="font-weight:700;font-size:13px;">Periode:</label>
    <input type="date" name="from" class="adm-input" value="<?= e($from) ?>">
    <span>s/d</span>
    <input type="date" name="to" class="adm-input" value="<?= e($to) ?>">
    <button type="submit" class="adm-btn adm-btn-primary">Tampilkan Laporan</button>
  </form>
</div>

<div class="adm-kpi-grid">
  <div class="adm-kpi tint-green">
    <div class="adm-kpi-icon green"><?= admin_kpi_svg('revenue') ?></div>
    <div>
      <div class="adm-kpi-label">Omzet Transaksi Valid</div>
      <div class="adm-kpi-val"><?= rupiah($report['gross_revenue']) ?></div>
      <div class="adm-kpi-meta"><?= (int)$report['order_count'] ?> pesanan (<?= (int)$report['cancelled_count'] ?> batal)</div>
    </div>
  </div>
  <div class="adm-kpi tint-blue">
    <div class="adm-kpi-icon blue"><?= admin_kpi_svg('percent') ?></div>
    <div>
      <div class="adm-kpi-label">Komisi Marketplace (<?= e($report['commission_pct']) ?>%)</div>
      <div class="adm-kpi-val"><?= rupiah($report['commission_earn']) ?></div>
      <div class="adm-kpi-meta">Selesai: <?= rupiah($report['completed_rev']) ?></div>
    </div>
  </div>
  <div class="adm-kpi tint-amber">
    <div class="adm-kpi-icon amber"><?= admin_kpi_svg('voucher') ?></div>
    <div>
      <div class="adm-kpi-label">Total Subsidi Voucher</div>
      <div class="adm-kpi-val"><?= rupiah($report['total_discount']) ?></div>
      <div class="adm-kpi-meta">Potongan promo periode ini</div>
    </div>
  </div>
  <div class="adm-kpi tint-purple">
    <div class="adm-kpi-icon purple"><?= admin_kpi_svg('ads') ?></div>
    <div>
      <div class="adm-kpi-label">Pendapatan &amp; Performa Iklan</div>
      <div class="adm-kpi-val"><?= rupiah($report['ad_revenue']) ?></div>
      <div class="adm-kpi-meta"><?= number_format((int)$report['ad_impressions']) ?> tayang &middot; <?= number_format((int)$report['ad_clicks']) ?> klik</div>
    </div>
  </div>
</div>

<div class="adm-card">
  <div class="adm-card-head">
    <h2 class="adm-card-title">Rincian Transaksi (<?= e($from) ?> s/d <?= e($to) ?>)</h2>
  </div>
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead>
        <tr>
          <th>Tanggal</th>
          <th>Kode Pesanan</th>
          <th>Pembeli</th>
          <th>Metode</th>
          <th>Diskon</th>
          <th>Total</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
      <?php if (empty($report['orders'])): ?>
        <tr><td colspan="7" class="adm-empty">Tidak ada transaksi pada rentang tanggal ini.</td></tr>
      <?php else: foreach ($report['orders'] as $o): ?>
        <tr>
          <td><?= date('d M Y, H:i', strtotime($o['created_at'])) ?></td>
          <td style="font-weight:700;"><?= e($o['order_code']) ?></td>
          <td><?= e($o['buyer_name']) ?></td>
          <td><?= e($o['payment_method']) ?></td>
          <td style="color:var(--adm-success);"><?= rupiah($o['discount_amount'] ?? 0) ?></td>
          <td style="font-weight:800;"><?= rupiah($o['total_amount']) ?></td>
          <td><span class="adm-badge gray"><?= e(ucfirst($o['status'])) ?></span></td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require BASE_PATH . '/views/layouts/admin_panel_close.php'; ?>
