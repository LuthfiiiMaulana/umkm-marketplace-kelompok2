<?php require BASE_PATH . '/views/layouts/admin_panel.php'; ?>

<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Ulasan &amp; Laporan Produk</h1>
    <p class="adm-page-sub">Tinjau produk yang dilaporkan pembeli dan moderasi ulasan di marketplace.</p>
  </div>
  <div class="adm-breadcrumb">Monitoring &rsaquo; <strong>Ulasan &amp; Laporan</strong></div>
</div>

<!-- Laporan Produk Bermasalah -->
<div class="adm-card">
  <div class="adm-card-head">
    <h2 class="adm-card-title">Produk yang Dilaporkan (Reported Content)</h2>
    <span class="adm-badge amber"><?= count($reports) ?> Laporan</span>
  </div>
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead>
        <tr>
          <th>Produk &amp; Toko</th>
          <th>Pelapor &amp; Alasan</th>
          <th>Status</th>
          <th>Aksi Moderasi</th>
        </tr>
      </thead>
      <tbody>
      <?php if (empty($reports)): ?>
        <tr><td colspan="4" class="adm-empty">Tidak ada laporan produk bermasalah saat ini.</td></tr>
      <?php else: foreach ($reports as $r):
        $rMap = ['pending' => ['Pending', 'red'], 'reviewed' => ['Ditinjau', 'amber'], 'resolved' => ['Selesai', 'green']];
        $rb = $rMap[$r['status']] ?? [$r['status'], 'gray'];
      ?>
        <tr>
          <td>
            <a href="<?= BASE_URL ?>/home/detail/<?= rawurlencode($r['product_slug']) ?>" target="_blank" style="font-weight:700;color:var(--adm-primary);"><?= e($r['product_name']) ?></a>
            <div style="font-size:12px;color:var(--adm-muted);"><?= e($r['store_name']) ?> &middot; Produk: <?= e($r['product_status']) ?></div>
          </td>
          <td>
            <div style="font-weight:700;"><?= e($r['reason']) ?></div>
            <div style="font-size:12px;color:var(--adm-muted);"><?= e($r['description']) ?></div>
            <div style="font-size:11.5px;color:var(--adm-muted);margin-top:2px;">Oleh <?= e($r['reporter_name']) ?> &middot; <?= date('d M Y H:i', strtotime($r['created_at'])) ?></div>
          </td>
          <td><span class="adm-badge <?= $rb[1] ?>"><?= e($rb[0]) ?></span></td>
          <td>
            <div class="adm-actions">
              <form method="POST" action="<?= BASE_URL ?>/admin/updateLaporanProduk">
                <input type="hidden" name="_csrf" value="<?= e(Session::csrfToken()) ?>">
                <input type="hidden" name="report_id" value="<?= (int)$r['id'] ?>">
                <input type="hidden" name="status" value="resolved">
                <button type="submit" class="adm-btn adm-btn-sm adm-btn-success">Tandai Selesai</button>
              </form>
              <?php if ($r['product_status'] === 'active'): ?>
                <form method="POST" action="<?= BASE_URL ?>/admin/updateProdukStatus" onsubmit="return confirm('Nonaktifkan produk yang dilaporkan ini?');">
                  <input type="hidden" name="_csrf" value="<?= e(Session::csrfToken()) ?>">
                  <input type="hidden" name="product_id" value="<?= (int)$r['product_id'] ?>">
                  <input type="hidden" name="status" value="inactive">
                  <input type="hidden" name="redirect" value="/admin/monitoring">
                  <button type="submit" class="adm-btn adm-btn-sm adm-btn-danger">Nonaktifkan Produk</button>
                </form>
              <?php endif; ?>
            </div>
          </td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Moderasi Ulasan Pembeli -->
<div class="adm-card">
  <div class="adm-card-head">
    <h2 class="adm-card-title">Moderasi Ulasan Pembeli</h2>
  </div>
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead>
        <tr>
          <th>Pembeli &amp; Produk</th>
          <th>Rating &amp; Komentar</th>
          <th>Tanggal</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
      <?php if (empty($reviews)): ?>
        <tr><td colspan="4" class="adm-empty">Belum ada ulasan pembeli.</td></tr>
      <?php else: foreach ($reviews as $rv): ?>
        <tr>
          <td>
            <div style="font-weight:700;"><?= e($rv['buyer_name']) ?></div>
            <div style="font-size:12px;color:var(--adm-muted);"><?= e($rv['product_name']) ?> (<?= e($rv['store_name']) ?>)</div>
          </td>
          <td>
            <div style="color:#f59e0b;font-weight:800;"><?= str_repeat('★', (int)$rv['rating']) ?> <span style="color:var(--adm-muted);font-weight:600;"><?= (int)$rv['rating'] ?>/5</span></div>
            <div style="font-size:13px;"><?= e($rv['comment']) ?></div>
          </td>
          <td style="font-size:12px;"><?= date('d M Y', strtotime($rv['created_at'])) ?></td>
          <td>
            <form method="POST" action="<?= BASE_URL ?>/admin/hapusUlasan" onsubmit="return confirm('Hapus ulasan ini?');">
              <input type="hidden" name="_csrf" value="<?= e(Session::csrfToken()) ?>">
              <input type="hidden" name="review_id" value="<?= (int)$rv['id'] ?>">
              <button type="submit" class="adm-btn adm-btn-sm adm-btn-danger">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require BASE_PATH . '/views/layouts/admin_panel_close.php'; ?>
