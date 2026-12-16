<?php require BASE_PATH . '/views/layouts/admin_panel.php'; ?>

<?php
  $totImp = 0; $totClk = 0; $totCost = 0.0; $activeAds = 0;
  foreach ($ads as $a) {
    $totImp += (int)$a['impressions'];
    $totClk += (int)$a['clicks'];
    $totCost += (float)$a['cost'];
    if (!empty($a['is_active'])) $activeAds++;
  }
  $ctr = $totImp > 0 ? round(($totClk / $totImp) * 100, 2) : 0;
?>

<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Kelola Ads / Iklan</h1>
    <p class="adm-page-sub">Promosi berbayar produk &amp; toko UMKM yang tampil langsung di beranda marketplace lengkap dengan tracking tayangan &amp; klik.</p>
  </div>
  <button type="button" class="adm-btn adm-btn-primary" onclick="openAdModal(null)">+ Buat Iklan Baru</button>
</div>

<div class="adm-kpi-grid">
  <div class="adm-kpi tint-green">
    <div class="adm-kpi-icon green"><?= admin_kpi_svg('ads') ?></div>
    <div>
      <div class="adm-kpi-label">Iklan Aktif</div>
      <div class="adm-kpi-val"><?= $activeAds ?> / <?= count($ads) ?></div>
    </div>
  </div>
  <div class="adm-kpi tint-blue">
    <div class="adm-kpi-icon blue"><?= admin_kpi_svg('eye') ?></div>
    <div>
      <div class="adm-kpi-label">Total Tayangan</div>
      <div class="adm-kpi-val"><?= number_format($totImp, 0, ',', '.') ?></div>
    </div>
  </div>
  <div class="adm-kpi tint-orange">
    <div class="adm-kpi-icon orange"><?= admin_kpi_svg('click') ?></div>
    <div>
      <div class="adm-kpi-label">Total Klik &amp; CTR</div>
      <div class="adm-kpi-val"><?= number_format($totClk, 0, ',', '.') ?> <span style="font-size:13px;color:#059669;">(<?= $ctr ?>%)</span></div>
    </div>
  </div>
  <div class="adm-kpi tint-purple">
    <div class="adm-kpi-icon purple"><?= admin_kpi_svg('revenue') ?></div>
    <div>
      <div class="adm-kpi-label">Pendapatan Iklan</div>
      <div class="adm-kpi-val"><?= rupiah($totCost) ?></div>
    </div>
  </div>
</div>

<div class="adm-card">
  <form class="adm-filter-bar" method="GET" action="<?= BASE_URL ?>/admin/iklan">
    <input type="text" name="q" class="adm-input" placeholder="Cari judul iklan, produk, atau toko..." value="<?= e($q) ?>" style="min-width:220px;flex:1;">
    <select name="position" class="adm-select">
      <option value="">Semua Posisi</option>
      <option value="homepage" <?= $position==='homepage'?'selected':'' ?>>Homepage</option>
      <option value="sidebar" <?= $position==='sidebar'?'selected':'' ?>>Sidebar</option>
      <option value="banner" <?= $position==='banner'?'selected':'' ?>>Banner</option>
    </select>
    <button type="submit" class="adm-btn adm-btn-primary">Filter</button>
    <a href="<?= BASE_URL ?>/admin/iklan" class="adm-btn adm-btn-outline">Reset</a>
  </form>

  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead>
        <tr>
          <th>Judul Iklan</th>
          <th>Tipe &amp; Posisi</th>
          <th>Biaya &amp; Jadwal</th>
          <th>Performa (Imp / Klik / CTR)</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
      <?php if (empty($ads)): ?>
        <tr><td colspan="6" class="adm-empty">Belum ada data iklan. Klik "+ Buat Iklan Baru" untuk memulai.</td></tr>
      <?php else: foreach ($ads as $a):
        $rowCtr = (int)$a['impressions'] > 0 ? round(((int)$a['clicks'] / (int)$a['impressions']) * 100, 1) : 0;
      ?>
        <tr>
          <td>
            <div style="font-weight:700;"><?= e($a['title']) ?></div>
            <div style="font-size:12px;color:var(--adm-muted);">
              <?= e($a['product_name'] ?: ($a['store_name'] ?: 'Iklan Banner')) ?>
            </div>
          </td>
          <td>
            <span class="adm-badge blue"><?= e(strtoupper($a['ad_type'])) ?></span>
            <span class="adm-badge gray"><?= e(ucfirst($a['position'])) ?></span>
          </td>
          <td>
            <div style="font-weight:700;"><?= rupiah($a['cost']) ?></div>
            <div style="font-size:11.5px;color:var(--adm-muted);"><?= e($a['start_date'] ?: '-') ?> s/d <?= e($a['end_date'] ?: '-') ?></div>
          </td>
          <td>
            <div><strong><?= number_format((int)$a['impressions']) ?></strong> tayang &middot; <strong><?= number_format((int)$a['clicks']) ?></strong> klik</div>
            <div style="font-size:12px;color:#059669;font-weight:700;">CTR <?= $rowCtr ?>%</div>
          </td>
          <td>
            <span class="adm-badge <?= $a['is_active'] ? 'green' : 'gray' ?>"><?= $a['is_active'] ? 'Aktif' : 'Nonaktif' ?></span>
          </td>
          <td>
            <div class="adm-actions">
              <button type="button" class="adm-btn adm-btn-sm adm-btn-outline"
                      onclick='openAdModal(<?= json_encode([
                        "id" => (int)$a["id"],
                        "title" => $a["title"],
                        "ad_type" => $a["ad_type"],
                        "product_id" => $a["product_id"],
                        "store_id" => $a["store_id"],
                        "link_url" => $a["link_url"],
                        "position" => $a["position"],
                        "cost" => $a["cost"],
                        "start_date" => $a["start_date"],
                        "end_date" => $a["end_date"],
                        "is_active" => (int)$a["is_active"],
                      ], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Edit</button>
              <form method="POST" action="<?= BASE_URL ?>/admin/toggleIklan">
                <input type="hidden" name="_csrf" value="<?= e(Session::csrfToken()) ?>">
                <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
                <button type="submit" class="adm-btn adm-btn-sm <?= $a['is_active'] ? 'adm-btn-warn' : 'adm-btn-success' ?>">
                  <?= $a['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?>
                </button>
              </form>
              <form method="POST" action="<?= BASE_URL ?>/admin/hapusIklan" onsubmit="return confirm('Hapus iklan ini?');">
                <input type="hidden" name="_csrf" value="<?= e(Session::csrfToken()) ?>">
                <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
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

<!-- Modal Tambah/Edit Iklan -->
<div class="adm-modal-backdrop" id="adModal">
  <div class="adm-modal">
    <form method="POST" action="<?= BASE_URL ?>/admin/simpanIklan" enctype="multipart/form-data">
      <input type="hidden" name="_csrf" value="<?= e(Session::csrfToken()) ?>">
      <input type="hidden" name="id" id="adId" value="0">
      <div class="adm-modal-head">
        <h3 id="adModalTitle">Buat Iklan Baru</h3>
        <button type="button" class="adm-modal-close" onclick="closeAdmModal('adModal')">&times;</button>
      </div>
      <div class="adm-modal-body">
        <div class="adm-form-group">
          <label>Judul Iklan *</label>
          <input type="text" name="title" id="adTitle" class="adm-input" required placeholder="Contoh: Sorotan Batik Tulis Pekalongan">
        </div>
        <div class="adm-form-row">
          <div class="adm-form-group">
            <label>Jenis Iklan</label>
            <select name="ad_type" id="adType" class="adm-select">
              <option value="product">Iklan Produk</option>
              <option value="store">Iklan Toko</option>
              <option value="banner">Iklan Banner</option>
            </select>
          </div>
          <div class="adm-form-group">
            <label>Posisi Tayang</label>
            <select name="position" id="adPosition" class="adm-select">
              <option value="homepage">Homepage (Beranda)</option>
              <option value="sidebar">Sidebar</option>
              <option value="banner">Banner Utama</option>
            </select>
          </div>
        </div>
        <div class="adm-form-row">
          <div class="adm-form-group">
            <label>Pilih Produk (Opsional)</label>
            <select name="product_id" id="adProduct" class="adm-select">
              <option value="">-- Tidak dipilih --</option>
              <?php foreach ($products as $p): ?>
                <option value="<?= (int)$p['id'] ?>"><?= e($p['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="adm-form-group">
            <label>Pilih Toko (Opsional)</label>
            <select name="store_id" id="adStore" class="adm-select">
              <option value="">-- Tidak dipilih --</option>
              <?php foreach ($stores as $s): ?>
                <option value="<?= (int)$s['id'] ?>"><?= e($s['store_name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="adm-form-row">
          <div class="adm-form-group">
            <label>Biaya Iklan (Rp)</label>
            <input type="number" name="cost" id="adCost" class="adm-input" min="0" value="100000">
          </div>
          <div class="adm-form-group">
            <label>Link Tujuan (Opsional)</label>
            <input type="text" name="link_url" id="adLink" class="adm-input" placeholder="/home/detail/slug-produk">
          </div>
        </div>
        <div class="adm-form-row">
          <div class="adm-form-group">
            <label>Tanggal Mulai</label>
            <input type="date" name="start_date" id="adStart" class="adm-input" value="<?= date('Y-m-d') ?>">
          </div>
          <div class="adm-form-group">
            <label>Tanggal Berakhir</label>
            <input type="date" name="end_date" id="adEnd" class="adm-input" value="<?= date('Y-m-d', strtotime('+30 days')) ?>">
          </div>
        </div>
        <div class="adm-form-group">
          <label>Upload Gambar Iklan (Opsional, maks 3MB)</label>
          <input type="file" name="image_file" accept="image/*" class="adm-input">
        </div>
        <div class="adm-form-group">
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
            <input type="checkbox" name="is_active" id="adActive" value="1" checked> Aktifkan iklan sekarang
          </label>
        </div>
      </div>
      <div class="adm-modal-foot">
        <button type="button" class="adm-btn adm-btn-outline" onclick="closeAdmModal('adModal')">Batal</button>
        <button type="submit" class="adm-btn adm-btn-primary">Simpan Iklan</button>
      </div>
    </form>
  </div>
</div>

<script>
function openAdModal(a) {
  document.getElementById('adId').value = a ? a.id : 0;
  document.getElementById('adTitle').value = a ? a.title : '';
  document.getElementById('adType').value = a ? a.ad_type : 'product';
  document.getElementById('adPosition').value = a ? a.position : 'homepage';
  document.getElementById('adProduct').value = a && a.product_id ? a.product_id : '';
  document.getElementById('adStore').value = a && a.store_id ? a.store_id : '';
  document.getElementById('adCost').value = a ? a.cost : 100000;
  document.getElementById('adLink').value = a && a.link_url ? a.link_url : '';
  document.getElementById('adStart').value = a && a.start_date ? a.start_date : '<?= date('Y-m-d') ?>';
  document.getElementById('adEnd').value = a && a.end_date ? a.end_date : '<?= date('Y-m-d', strtotime('+30 days')) ?>';
  document.getElementById('adActive').checked = a ? !!a.is_active : true;
  document.getElementById('adModalTitle').textContent = a ? 'Edit Iklan' : 'Buat Iklan Baru';
  openAdmModal('adModal');
}
</script>

<?php require BASE_PATH . '/views/layouts/admin_panel_close.php'; ?>
