<?php require BASE_PATH . '/views/layouts/admin_panel.php'; ?>

<?php
  $vTotal = count($vouchers);
  $vActive = 0; $vUsed = 0; $vDisc = 0.0;
  foreach ($vouchers as $v) {
    if (!empty($v['is_active'])) $vActive++;
    $vUsed += max((int)($v['used_count'] ?? 0), (int)($v['orders_used'] ?? 0));
    $vDisc += (float)($v['total_discount_given'] ?? 0);
  }
?>

<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Kode Voucher</h1>
    <p class="adm-page-sub">Kelola kode voucher diskon persentase, nominal Rp, dan gratis ongkir yang langsung dapat dipakai pembeli saat checkout.</p>
  </div>
  <button type="button" class="adm-btn adm-btn-primary" onclick="openVoucherModal(null)">+ Tambah Voucher</button>
</div>

<div class="adm-kpi-grid">
  <div class="adm-kpi tint-green">
    <div class="adm-kpi-icon green"><?= admin_kpi_svg('voucher') ?></div>
    <div>
      <div class="adm-kpi-label">Total Voucher</div>
      <div class="adm-kpi-val"><?= $vTotal ?></div>
    </div>
  </div>
  <div class="adm-kpi tint-blue">
    <div class="adm-kpi-icon blue"><?= admin_kpi_svg('check') ?></div>
    <div>
      <div class="adm-kpi-label">Voucher Aktif</div>
      <div class="adm-kpi-val"><?= $vActive ?></div>
    </div>
  </div>
  <div class="adm-kpi tint-orange">
    <div class="adm-kpi-icon orange"><?= admin_kpi_svg('users') ?></div>
    <div>
      <div class="adm-kpi-label">Total Penggunaan</div>
      <div class="adm-kpi-val"><?= number_format($vUsed, 0, ',', '.') ?>x</div>
    </div>
  </div>
  <div class="adm-kpi tint-purple">
    <div class="adm-kpi-icon purple"><?= admin_kpi_svg('revenue') ?></div>
    <div>
      <div class="adm-kpi-label">Total Potongan Diberikan</div>
      <div class="adm-kpi-val"><?= rupiah($vDisc) ?></div>
    </div>
  </div>
</div>

<div class="adm-grid-2">
  <div class="adm-card">
    <div class="adm-card-head">
      <h2 class="adm-card-title">Daftar Voucher</h2>
      <form method="GET" action="<?= BASE_URL ?>/admin/voucher" style="display:flex;gap:8px;">
        <input type="text" name="q" class="adm-input" placeholder="Cari kode voucher..." value="<?= e($q) ?>" style="padding:6px 10px;">
        <button type="submit" class="adm-btn adm-btn-sm adm-btn-outline">Cari</button>
      </form>
    </div>
    <div class="adm-table-wrap">
      <table class="adm-table">
        <thead>
          <tr>
            <th>Kode &amp; Judul</th>
            <th>Jenis &amp; Nilai</th>
            <th>Syarat &amp; Kuota</th>
            <th>Periode</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
        <?php if (empty($vouchers)): ?>
          <tr><td colspan="6" class="adm-empty">Belum ada voucher.</td></tr>
        <?php else: foreach ($vouchers as $v):
          $dtype = $v['discount_type'] ?? 'percent';
          $dval  = (float)($v['discount_value'] ?: $v['discount_percent']);
          $valLabel = $dtype === 'free_shipping' ? 'Gratis Ongkir' : ($dtype === 'fixed' ? rupiah($dval) : ((int)$dval . '%'));
          $usedNow = max((int)($v['used_count'] ?? 0), (int)($v['orders_used'] ?? 0));
        ?>
          <tr>
            <td>
              <div style="font-weight:800;color:var(--adm-primary);letter-spacing:0.03em;"><?= e($v['code']) ?></div>
              <div style="font-size:12px;color:var(--adm-muted);"><?= e($v['title']) ?></div>
            </td>
            <td>
              <span class="adm-badge <?= $dtype==='free_shipping'?'green':($dtype==='fixed'?'purple':'blue') ?>"><?= e($valLabel) ?></span>
              <?php if ($dtype === 'percent' && (float)($v['max_discount'] ?? 0) > 0): ?>
                <div style="font-size:11px;color:var(--adm-muted);margin-top:3px;">Maks <?= rupiah($v['max_discount']) ?></div>
              <?php endif; ?>
            </td>
            <td>
              <div style="font-size:12.5px;">Min. <?= rupiah($v['min_purchase']) ?></div>
              <div style="font-size:11.5px;color:var(--adm-muted);">Dipakai <?= $usedNow ?> / <?= (int)($v['quota'] ?? 100) ?> &middot; <?= ($v['target_audience'] ?? 'all') === 'new_user' ? 'Pengguna Baru' : 'Semua' ?></div>
            </td>
            <td style="font-size:12px;">
              <?= e($v['start_date'] ?: 'Sekarang') ?><br>s/d <?= e($v['valid_until'] ?: '-') ?>
            </td>
            <td><span class="adm-badge <?= $v['is_active'] ? 'green' : 'gray' ?>"><?= $v['is_active'] ? 'Aktif' : 'Nonaktif' ?></span></td>
            <td>
              <div class="adm-actions">
                <button type="button" class="adm-btn adm-btn-sm adm-btn-outline"
                        onclick='openVoucherModal(<?= json_encode([
                          "id" => (int)$v["id"],
                          "code" => $v["code"],
                          "title" => $v["title"],
                          "discount_type" => $dtype,
                          "discount_value" => $dval,
                          "min_purchase" => (float)$v["min_purchase"],
                          "max_discount" => (float)($v["max_discount"] ?? 0),
                          "quota" => (int)($v["quota"] ?? 100),
                          "start_date" => $v["start_date"] ?? "",
                          "valid_until" => $v["valid_until"] ?? "",
                          "target_audience" => $v["target_audience"] ?? "all",
                          "is_active" => (int)$v["is_active"],
                        ], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Edit</button>
                <form method="POST" action="<?= BASE_URL ?>/admin/toggleVoucher">
                  <input type="hidden" name="_csrf" value="<?= e(Session::csrfToken()) ?>">
                  <input type="hidden" name="id" value="<?= (int)$v['id'] ?>">
                  <button type="submit" class="adm-btn adm-btn-sm <?= $v['is_active'] ? 'adm-btn-warn' : 'adm-btn-success' ?>">
                    <?= $v['is_active'] ? 'Off' : 'On' ?>
                  </button>
                </form>
                <form method="POST" action="<?= BASE_URL ?>/admin/hapusVoucher" onsubmit="return confirm('Hapus voucher ini?');">
                  <input type="hidden" name="_csrf" value="<?= e(Session::csrfToken()) ?>">
                  <input type="hidden" name="id" value="<?= (int)$v['id'] ?>">
                  <button type="submit" class="adm-btn adm-btn-sm adm-btn-danger">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="adm-card">
    <div class="adm-card-head">
      <h2 class="adm-card-title">Riwayat Penggunaan Voucher</h2>
    </div>
    <?php if (empty($history)): ?>
      <div class="adm-empty">Belum ada transaksi yang memakai kode voucher.</div>
    <?php else: foreach ($history as $h): ?>
      <div class="adm-list-row">
        <div style="flex:1;">
          <div><strong style="color:var(--adm-primary);"><?= e($h['voucher_code']) ?></strong> &middot; <?= e($h['order_code']) ?></div>
          <div style="font-size:12px;color:var(--adm-muted);"><?= e($h['buyer_name']) ?> &middot; <?= date('d M Y, H:i', strtotime($h['created_at'])) ?></div>
        </div>
        <div style="text-align:right;">
          <div style="font-weight:800;color:#15803d;">-<?= rupiah($h['discount_amount']) ?></div>
          <div style="font-size:11.5px;color:var(--adm-muted);">Total <?= rupiah($h['total_amount']) ?></div>
        </div>
      </div>
    <?php endforeach; endif; ?>
  </div>
</div>

<!-- Modal Tambah / Edit Voucher -->
<div class="adm-modal-backdrop" id="voucherModal">
  <div class="adm-modal">
    <form method="POST" action="<?= BASE_URL ?>/admin/simpanVoucher">
      <input type="hidden" name="_csrf" value="<?= e(Session::csrfToken()) ?>">
      <input type="hidden" name="id" id="vcId" value="0">
      <div class="adm-modal-head">
        <h3 id="vcModalTitle">Tambah Voucher Baru</h3>
        <button type="button" class="adm-modal-close" onclick="closeAdmModal('voucherModal')">&times;</button>
      </div>
      <div class="adm-modal-body">
        <div class="adm-form-row">
          <div class="adm-form-group">
            <label>Kode Voucher *</label>
            <input type="text" name="code" id="vcCode" class="adm-input" required placeholder="UMKM2026" style="text-transform:uppercase;">
          </div>
          <div class="adm-form-group">
            <label>Nama / Judul Voucher *</label>
            <input type="text" name="title" id="vcTitle" class="adm-input" required placeholder="Diskon Belanja UMKM">
          </div>
        </div>
        <div class="adm-form-row">
          <div class="adm-form-group">
            <label>Jenis Diskon *</label>
            <select name="discount_type" id="vcType" class="adm-select" onchange="toggleVcFields()">
              <option value="percent">Persentase (%)</option>
              <option value="fixed">Nominal (Rp)</option>
              <option value="free_shipping">Gratis Ongkir</option>
            </select>
          </div>
          <div class="adm-form-group" id="vcValWrap">
            <label id="vcValLabel">Nilai Diskon (%)</label>
            <input type="number" name="discount_value" id="vcVal" class="adm-input" min="0" value="15">
          </div>
        </div>
        <div class="adm-form-row">
          <div class="adm-form-group">
            <label>Minimal Pembelian (Rp)</label>
            <input type="number" name="min_purchase" id="vcMin" class="adm-input" min="0" value="50000">
          </div>
          <div class="adm-form-group" id="vcMaxWrap">
            <label>Maksimal Potongan (Rp, 0 = tanpa batas)</label>
            <input type="number" name="max_discount" id="vcMax" class="adm-input" min="0" value="30000">
          </div>
        </div>
        <div class="adm-form-row">
          <div class="adm-form-group">
            <label>Kuota Penggunaan</label>
            <input type="number" name="quota" id="vcQuota" class="adm-input" min="1" value="500">
          </div>
          <div class="adm-form-group">
            <label>Target Pengguna</label>
            <select name="target_audience" id="vcAudience" class="adm-select">
              <option value="all">Semua Pengguna</option>
              <option value="new_user">Pengguna Baru (Pesanan Pertama)</option>
              <option value="selected">Pengguna Tertentu</option>
            </select>
          </div>
        </div>
        <div class="adm-form-row">
          <div class="adm-form-group">
            <label>Berlaku Dari</label>
            <input type="date" name="start_date" id="vcStart" class="adm-input" value="<?= date('Y-m-d') ?>">
          </div>
          <div class="adm-form-group">
            <label>Berlaku Sampai *</label>
            <input type="date" name="valid_until" id="vcEnd" class="adm-input" required value="<?= date('Y-m-d', strtotime('+60 days')) ?>">
          </div>
        </div>
        <div class="adm-form-group">
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
            <input type="checkbox" name="is_active" id="vcActive" value="1" checked> Status Aktif (Bisa langsung dipakai pembeli)
          </label>
        </div>
      </div>
      <div class="adm-modal-foot">
        <button type="button" class="adm-btn adm-btn-outline" onclick="closeAdmModal('voucherModal')">Batal</button>
        <button type="submit" class="adm-btn adm-btn-primary">Simpan Voucher</button>
      </div>
    </form>
  </div>
</div>

<script>
function toggleVcFields() {
  var t = document.getElementById('vcType').value;
  var valWrap = document.getElementById('vcValWrap');
  var maxWrap = document.getElementById('vcMaxWrap');
  var valLabel = document.getElementById('vcValLabel');
  if (t === 'free_shipping') {
    valWrap.style.display = 'none';
    maxWrap.style.display = 'none';
  } else if (t === 'fixed') {
    valWrap.style.display = 'block';
    maxWrap.style.display = 'none';
    valLabel.textContent = 'Nominal Potongan (Rp)';
  } else {
    valWrap.style.display = 'block';
    maxWrap.style.display = 'block';
    valLabel.textContent = 'Nilai Diskon (%)';
  }
}
function openVoucherModal(v) {
  document.getElementById('vcId').value = v ? v.id : 0;
  document.getElementById('vcCode').value = v ? v.code : '';
  document.getElementById('vcTitle').value = v ? v.title : '';
  document.getElementById('vcType').value = v ? v.discount_type : 'percent';
  document.getElementById('vcVal').value = v ? v.discount_value : 15;
  document.getElementById('vcMin').value = v ? v.min_purchase : 50000;
  document.getElementById('vcMax').value = v ? v.max_discount : 30000;
  document.getElementById('vcQuota').value = v ? v.quota : 500;
  document.getElementById('vcAudience').value = v ? v.target_audience : 'all';
  document.getElementById('vcStart').value = v && v.start_date ? v.start_date : '<?= date('Y-m-d') ?>';
  document.getElementById('vcEnd').value = v && v.valid_until ? v.valid_until : '<?= date('Y-m-d', strtotime('+60 days')) ?>';
  document.getElementById('vcActive').checked = v ? !!v.is_active : true;
  document.getElementById('vcModalTitle').textContent = v ? 'Edit Voucher ' + v.code : 'Tambah Voucher Baru';
  toggleVcFields();
  openAdmModal('voucherModal');
}
</script>

<?php require BASE_PATH . '/views/layouts/admin_panel_close.php'; ?>
