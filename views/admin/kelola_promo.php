<?php require BASE_PATH . '/views/layouts/admin_panel.php'; ?>

<?php
  $totP = count($campaigns);
  $actP = 0; $totUse = 0;
  foreach ($campaigns as $c) {
    if (!empty($c['is_active'])) $actP++;
    $totUse += (int)($c['usage_count'] ?? 0);
  }
  $typeLabels = [
    'marketplace'   => ['Promo Marketplace', 'green'],
    'product'       => ['Diskon Produk', 'blue'],
    'category'      => ['Promo Kategori', 'purple'],
    'free_shipping' => ['Gratis Ongkir', 'amber'],
    'store'         => ['Promo Toko UMKM', 'gray'],
  ];
?>

<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Kelola Promo</h1>
    <p class="adm-page-sub">Atur kampanye promosi marketplace, diskon kategori, gratis ongkir, dan promo toko UMKM.</p>
  </div>
  <button type="button" class="adm-btn adm-btn-primary" onclick="openPromoModal(null)">+ Tambah Promo</button>
</div>

<div class="adm-kpi-grid">
  <div class="adm-kpi tint-green">
    <div class="adm-kpi-icon green"><?= admin_kpi_svg('promo') ?></div>
    <div>
      <div class="adm-kpi-label">Total Promo</div>
      <div class="adm-kpi-val"><?= $totP ?> Promo</div>
    </div>
  </div>
  <div class="adm-kpi tint-blue">
    <div class="adm-kpi-icon blue"><?= admin_kpi_svg('check') ?></div>
    <div>
      <div class="adm-kpi-label">Promo Aktif</div>
      <div class="adm-kpi-val"><?= $actP ?> Promo</div>
    </div>
  </div>
  <div class="adm-kpi tint-orange">
    <div class="adm-kpi-icon orange"><?= admin_kpi_svg('orders') ?></div>
    <div>
      <div class="adm-kpi-label">Total Partisipasi</div>
      <div class="adm-kpi-val"><?= number_format($totUse, 0, ',', '.') ?>x</div>
    </div>
  </div>
  <div class="adm-kpi tint-purple">
    <div class="adm-kpi-icon purple"><?= admin_kpi_svg('flash') ?></div>
    <div>
      <div class="adm-kpi-label">Flash Sale Terhubung</div>
      <div class="adm-kpi-val"><a href="<?= BASE_URL ?>/admin/flashsale" style="font-size:15px;color:var(--adm-primary);">Kelola Flash Sale &rarr;</a></div>
    </div>
  </div>
</div>

<div class="adm-promo-hero" style="margin-bottom:18px;">
  <div>
    <h3>Kampanye Promo Aktif SIRakyat Marketplace</h3>
    <p>Semua kampanye aktif otomatis tampil sebagai sorotan promo di halaman beranda pembeli.</p>
  </div>
  <a href="<?= BASE_URL ?>/" target="_blank" class="adm-btn" style="background:#fff;color:#0b4a36;">Lihat di Beranda &rarr;</a>
</div>

<div class="adm-card">
  <form class="adm-filter-bar" method="GET" action="<?= BASE_URL ?>/admin/promo">
    <input type="text" name="q" class="adm-input" placeholder="Cari nama promo..." value="<?= e($q) ?>" style="min-width:220px;flex:1;">
    <select name="type" class="adm-select">
      <option value="">Semua Jenis Promo</option>
      <?php foreach ($typeLabels as $k => $tl): ?>
        <option value="<?= e($k) ?>" <?= $type===$k?'selected':'' ?>><?= e($tl[0]) ?></option>
      <?php endforeach; ?>
    </select>
    <select name="status" class="adm-select">
      <option value="">Semua Status</option>
      <option value="1" <?= $status==='1'?'selected':'' ?>>Aktif</option>
      <option value="0" <?= $status==='0'?'selected':'' ?>>Nonaktif</option>
    </select>
    <button type="submit" class="adm-btn adm-btn-primary">Filter</button>
    <a href="<?= BASE_URL ?>/admin/promo" class="adm-btn adm-btn-outline">Reset</a>
  </form>

  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead>
        <tr>
          <th>Nama Promo</th>
          <th>Jenis Promo</th>
          <th>Diskon / Label</th>
          <th>Min. Belanja</th>
          <th>Periode</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
      <?php if (empty($campaigns)): ?>
        <tr><td colspan="7" class="adm-empty">Belum ada kampanye promo.</td></tr>
      <?php else: foreach ($campaigns as $c):
        $tl = $typeLabels[$c['promo_type']] ?? [$c['promo_type'], 'gray'];
      ?>
        <tr>
          <td style="font-weight:700;"><?= e($c['name']) ?></td>
          <td><span class="adm-badge <?= $tl[1] ?>"><?= e($tl[0]) ?></span></td>
          <td><strong><?= e($c['discount_label']) ?></strong><?= (int)$c['discount_percent'] > 0 ? ' (' . (int)$c['discount_percent'] . '%)' : '' ?></td>
          <td><?= rupiah($c['min_purchase']) ?></td>
          <td style="font-size:12px;"><?= e($c['start_date'] ?: '-') ?> s/d <?= e($c['end_date'] ?: '-') ?></td>
          <td><span class="adm-badge <?= $c['is_active'] ? 'green' : 'gray' ?>"><?= $c['is_active'] ? 'Aktif' : 'Nonaktif' ?></span></td>
          <td>
            <div class="adm-actions">
              <button type="button" class="adm-btn adm-btn-sm adm-btn-outline"
                      onclick='openPromoModal(<?= json_encode([
                        "id" => (int)$c["id"],
                        "name" => $c["name"],
                        "promo_type" => $c["promo_type"],
                        "discount_label" => $c["discount_label"],
                        "discount_percent" => (int)$c["discount_percent"],
                        "min_purchase" => (float)$c["min_purchase"],
                        "start_date" => $c["start_date"] ?? "",
                        "end_date" => $c["end_date"] ?? "",
                        "is_active" => (int)$c["is_active"],
                      ], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Edit</button>
              <form method="POST" action="<?= BASE_URL ?>/admin/togglePromo">
                <input type="hidden" name="_csrf" value="<?= e(Session::csrfToken()) ?>">
                <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                <button type="submit" class="adm-btn adm-btn-sm <?= $c['is_active'] ? 'adm-btn-warn' : 'adm-btn-success' ?>">
                  <?= $c['is_active'] ? 'Off' : 'On' ?>
                </button>
              </form>
              <form method="POST" action="<?= BASE_URL ?>/admin/hapusPromo" onsubmit="return confirm('Hapus promo ini?');">
                <input type="hidden" name="_csrf" value="<?= e(Session::csrfToken()) ?>">
                <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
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

<!-- Modal Tambah/Edit Promo -->
<div class="adm-modal-backdrop" id="promoModal">
  <div class="adm-modal">
    <form method="POST" action="<?= BASE_URL ?>/admin/simpanPromo">
      <input type="hidden" name="_csrf" value="<?= e(Session::csrfToken()) ?>">
      <input type="hidden" name="id" id="prId" value="0">
      <div class="adm-modal-head">
        <h3 id="prModalTitle">Tambah Kampanye Promo</h3>
        <button type="button" class="adm-modal-close" onclick="closeAdmModal('promoModal')">&times;</button>
      </div>
      <div class="adm-modal-body">
        <div class="adm-form-group">
          <label>Nama Kampanye Promo *</label>
          <input type="text" name="name" id="prName" class="adm-input" required placeholder="Contoh: Promo Harbolnas 12.12 SIRakyat">
        </div>
        <div class="adm-form-row">
          <div class="adm-form-group">
            <label>Jenis Promo</label>
            <select name="promo_type" id="prType" class="adm-select">
              <option value="marketplace">Promo Marketplace</option>
              <option value="product">Diskon Produk</option>
              <option value="category">Promo Kategori</option>
              <option value="free_shipping">Gratis Ongkir</option>
              <option value="store">Promo Toko UMKM</option>
            </select>
          </div>
          <div class="adm-form-group">
            <label>Label Promo *</label>
            <input type="text" name="discount_label" id="prLabel" class="adm-input" required placeholder="Diskon s.d. 30%">
          </div>
        </div>
        <div class="adm-form-row">
          <div class="adm-form-group">
            <label>Persentase Diskon (%)</label>
            <input type="number" name="discount_percent" id="prPct" class="adm-input" min="0" max="90" value="15">
          </div>
          <div class="adm-form-group">
            <label>Minimal Pembelian (Rp)</label>
            <input type="number" name="min_purchase" id="prMin" class="adm-input" min="0" value="50000">
          </div>
        </div>
        <div class="adm-form-row">
          <div class="adm-form-group">
            <label>Tanggal Mulai</label>
            <input type="date" name="start_date" id="prStart" class="adm-input" value="<?= date('Y-m-d') ?>">
          </div>
          <div class="adm-form-group">
            <label>Tanggal Berakhir</label>
            <input type="date" name="end_date" id="prEnd" class="adm-input" value="<?= date('Y-m-d', strtotime('+30 days')) ?>">
          </div>
        </div>
        <div class="adm-form-group">
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
            <input type="checkbox" name="is_active" id="prActive" value="1" checked> Aktifkan promo ini
          </label>
        </div>
      </div>
      <div class="adm-modal-foot">
        <button type="button" class="adm-btn adm-btn-outline" onclick="closeAdmModal('promoModal')">Batal</button>
        <button type="submit" class="adm-btn adm-btn-primary">Simpan Promo</button>
      </div>
    </form>
  </div>
</div>

<script>
function openPromoModal(c) {
  document.getElementById('prId').value = c ? c.id : 0;
  document.getElementById('prName').value = c ? c.name : '';
  document.getElementById('prType').value = c ? c.promo_type : 'marketplace';
  document.getElementById('prLabel').value = c ? c.discount_label : 'Diskon Spesial';
  document.getElementById('prPct').value = c ? c.discount_percent : 15;
  document.getElementById('prMin').value = c ? c.min_purchase : 50000;
  document.getElementById('prStart').value = c && c.start_date ? c.start_date : '<?= date('Y-m-d') ?>';
  document.getElementById('prEnd').value = c && c.end_date ? c.end_date : '<?= date('Y-m-d', strtotime('+30 days')) ?>';
  document.getElementById('prActive').checked = c ? !!c.is_active : true;
  document.getElementById('prModalTitle').textContent = c ? 'Edit Kampanye Promo' : 'Tambah Kampanye Promo';
  openAdmModal('promoModal');
}
</script>

<?php require BASE_PATH . '/views/layouts/admin_panel_close.php'; ?>
