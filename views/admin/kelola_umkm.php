<?php require BASE_PATH . '/views/layouts/admin_panel.php'; ?>

<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Kelola Toko UMKM</h1>
    <p class="adm-page-sub">Verifikasi pendaftaran toko baru, pantau saldo &amp; omzet penjualan tiap mitra UMKM.</p>
  </div>
  <div class="adm-breadcrumb">Manajemen &rsaquo; <strong>Kelola Toko</strong></div>
</div>

<div class="adm-card">
  <form class="adm-filter-bar" method="GET" action="<?= BASE_URL ?>/admin/toko">
    <input type="text" name="q" class="adm-input" placeholder="Cari nama toko, kota, atau pemilik..." value="<?= e($q) ?>" style="min-width:240px;flex:1;">
    <select name="status" class="adm-select">
      <option value="">Semua Status</option>
      <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>Menunggu Verifikasi</option>
      <option value="approved" <?= $status === 'approved' ? 'selected' : '' ?>>Terverifikasi (Aktif)</option>
      <option value="rejected" <?= $status === 'rejected' ? 'selected' : '' ?>>Ditolak</option>
    </select>
    <button type="submit" class="adm-btn adm-btn-primary">Filter</button>
    <a href="<?= BASE_URL ?>/admin/toko" class="adm-btn adm-btn-outline">Reset</a>
  </form>

  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead>
        <tr>
          <th>Toko UMKM</th>
          <th>Pemilik</th>
          <th>Produk &amp; Omzet</th>
          <th>Saldo Toko</th>
          <th>Status</th>
          <th>Aksi Verifikasi</th>
        </tr>
      </thead>
      <tbody>
      <?php if (empty($stores)): ?>
        <tr><td colspan="6" class="adm-empty">Belum ada toko UMKM terdaftar.</td></tr>
      <?php else: foreach ($stores as $s): ?>
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:10px;">
              <?php $logoSrc = store_logo_url($s['logo'] ?? null); ?>
              <?php if ($logoSrc !== ''): ?>
                <img class="adm-thumb" src="<?= e($logoSrc) ?>" alt="<?= e($s['store_name']) ?>">
              <?php else: ?>
                <div class="adm-thumb" style="display:flex;align-items:center;justify-content:center;font-weight:800;color:#0f7657;background:#ecfdf5;">
                  <?= e(strtoupper(substr($s['store_name'], 0, 1))) ?>
                </div>
              <?php endif; ?>
              <div>
                <div style="font-weight:700;"><?= e($s['store_name']) ?></div>
                <div style="font-size:12px;color:var(--adm-muted);"><?= e($s['city'] ?: 'Indonesia') ?></div>
              </div>
            </div>
          </td>
          <td>
            <div style="font-weight:600;"><?= e($s['owner_name']) ?></div>
            <div style="font-size:12px;color:var(--adm-muted);"><?= e($s['owner_email']) ?></div>
          </td>
          <td>
            <div style="font-weight:700;"><?= (int)$s['product_count'] ?> Produk</div>
            <div style="font-size:12px;color:var(--adm-success);">Omzet <?= rupiah($s['total_sales']) ?></div>
          </td>
          <td style="font-weight:700;"><?= rupiah($s['balance'] ?? 0) ?></td>
          <td>
            <?php
              $stMap = ['approved' => ['Terverifikasi', 'green'], 'pending' => ['Pending', 'amber'], 'rejected' => ['Ditolak', 'red']];
              $sb = $stMap[$s['status']] ?? [$s['status'], 'gray'];
            ?>
            <span class="adm-badge <?= $sb[1] ?>"><?= e($sb[0]) ?></span>
          </td>
          <td>
            <div class="adm-actions">
              <button type="button" class="adm-btn adm-btn-sm adm-btn-outline"
                      onclick='showStoreDetail(<?= json_encode([
                        "store_name" => $s["store_name"],
                        "city" => $s["city"],
                        "owner_name" => $s["owner_name"],
                        "owner_email" => $s["owner_email"],
                        "owner_phone" => $s["owner_phone"],
                        "description" => $s["description"],
                        "status" => $s["status"],
                        "balance" => rupiah($s["balance"] ?? 0),
                        "sales" => rupiah($s["total_sales"] ?? 0),
                        "nib" => $s["nib_number"] ?? "-",
                        "ktp" => $s["ktp_number"] ?? "-",
                        "bank" => trim(($s["bank_name"] ?? "") . " " . ($s["bank_account"] ?? "") . " " . ($s["bank_holder"] ?? "")) ?: "-",
                      ], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Detail</button>
              <?php if ($s['status'] !== 'approved'): ?>
                <form method="POST" action="<?= BASE_URL ?>/admin/updateTokoStatus">
                  <input type="hidden" name="_csrf" value="<?= e(Session::csrfToken()) ?>">
                  <input type="hidden" name="store_id" value="<?= (int)$s['id'] ?>">
                  <input type="hidden" name="status" value="approved">
                  <button type="submit" class="adm-btn adm-btn-sm adm-btn-success">Setujui</button>
                </form>
              <?php endif; ?>
              <?php if ($s['status'] !== 'rejected'): ?>
                <form method="POST" action="<?= BASE_URL ?>/admin/updateTokoStatus" onsubmit="return confirm('Tolak/nonaktifkan toko ini?');">
                  <input type="hidden" name="_csrf" value="<?= e(Session::csrfToken()) ?>">
                  <input type="hidden" name="store_id" value="<?= (int)$s['id'] ?>">
                  <input type="hidden" name="status" value="rejected">
                  <button type="submit" class="adm-btn adm-btn-sm adm-btn-danger">Tolak</button>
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

<!-- Modal Detail Toko -->
<div class="adm-modal-backdrop" id="storeDetailModal">
  <div class="adm-modal">
    <div class="adm-modal-head">
      <h3 id="sdName">Detail Toko UMKM</h3>
      <button type="button" class="adm-modal-close" onclick="closeAdmModal('storeDetailModal')">&times;</button>
    </div>
    <div class="adm-modal-body" id="sdBody"></div>
    <div class="adm-modal-foot">
      <button type="button" class="adm-btn adm-btn-outline" onclick="closeAdmModal('storeDetailModal')">Tutup</button>
    </div>
  </div>
</div>

<script>
function showStoreDetail(s) {
  document.getElementById('sdName').textContent = s.store_name;
  document.getElementById('sdBody').innerHTML =
    '<div style="display:grid;gap:10px;font-size:13.5px;">' +
    '<div><strong>Pemilik:</strong> ' + s.owner_name + ' (' + s.owner_email + ')</div>' +
    '<div><strong>Kontak:</strong> ' + (s.owner_phone || '-') + ' &middot; <strong>Kota:</strong> ' + (s.city || '-') + '</div>' +
    '<div><strong>NIK / KTP:</strong> ' + s.ktp + ' &middot; <strong>NIB:</strong> ' + s.nib + '</div>' +
    '<div><strong>Rekening Pencairan:</strong> ' + s.bank + '</div>' +
    '<div><strong>Saldo Aktif:</strong> ' + s.balance + ' &middot; <strong>Total Omzet:</strong> ' + s.sales + '</div>' +
    '<div><strong>Deskripsi Toko:</strong><div style="margin-top:4px;padding:10px;background:#f7faf9;border-radius:8px;white-space:pre-line;">' + (s.description || '-') + '</div></div>' +
    '</div>';
  openAdmModal('storeDetailModal');
}
</script>

<?php require BASE_PATH . '/views/layouts/admin_panel_close.php'; ?>
