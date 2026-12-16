<?php require BASE_PATH . '/views/layouts/admin_panel.php'; ?>

<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Kelola Flash Sale</h1>
    <p class="adm-page-sub">Atur produk diskon waktu terbatas, stok khusus Flash Sale, dan jadwal mulai/selesai yang langsung tampil di Beranda Pembeli.</p>
  </div>
  <button type="button" class="adm-btn adm-btn-primary" onclick="openFsModal(null)">+ Tambah Produk Flash Sale</button>
</div>

<div class="adm-card">
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead>
        <tr>
          <th>Produk UMKM</th>
          <th>Harga Normal &rarr; Flash Sale</th>
          <th>Stok &amp; Terjual</th>
          <th>Jadwal Tayang</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
      <?php if (empty($flashSales)): ?>
        <tr><td colspan="6" class="adm-empty">Belum ada produk Flash Sale. Klik "+ Tambah Produk Flash Sale".</td></tr>
      <?php else: foreach ($flashSales as $fs):
        $discPct = (float)$fs['normal_price'] > 0 ? round((1 - ((float)$fs['sale_price'] / (float)$fs['normal_price'])) * 100) : 0;
        $isLive = !empty($fs['is_active']) && strtotime($fs['start_at']) <= time() && strtotime($fs['end_at']) >= time();
      ?>
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:10px;">
              <img class="adm-thumb" src="<?= e(product_image_url(['slug'=>$fs['product_slug'],'name'=>$fs['product_name'],'image'=>$fs['product_image'],'category_slug'=>$fs['category_slug']])) ?>" alt="">
              <div>
                <div style="font-weight:700;"><?= e($fs['product_name']) ?></div>
                <div style="font-size:12px;color:var(--adm-muted);"><?= e($fs['store_name']) ?> &middot; <?= e($fs['city']) ?></div>
              </div>
            </div>
          </td>
          <td>
            <div style="font-size:12px;text-decoration:line-through;color:var(--adm-muted);"><?= rupiah($fs['normal_price']) ?></div>
            <div style="font-weight:800;color:#dc2626;"><?= rupiah($fs['sale_price']) ?> <span class="adm-badge red">-<?= max(0, (int)$discPct) ?>%</span></div>
          </td>
          <td>
            <div style="font-weight:700;">Terjual <?= (int)$fs['sold_count'] ?> / <?= (int)$fs['flash_stock'] ?></div>
            <?php $bar = min(100, (int)round(((int)$fs['sold_count'] / max(1, (int)$fs['flash_stock'])) * 100)); ?>
            <div class="adm-progress" style="width:120px;"><span style="width:<?= $bar ?>%;background:#ef4444;"></span></div>
          </td>
          <td style="font-size:12px;">
            Mulai: <?= date('d M Y H:i', strtotime($fs['start_at'])) ?><br>
            Selesai: <?= date('d M Y H:i', strtotime($fs['end_at'])) ?>
          </td>
          <td>
            <?php if ($isLive): ?>
              <span class="adm-badge green">Sedang Berjalan</span>
            <?php elseif (!$fs['is_active']): ?>
              <span class="adm-badge gray">Nonaktif</span>
            <?php else: ?>
              <span class="adm-badge amber">Terjadwal / Berakhir</span>
            <?php endif; ?>
          </td>
          <td>
            <div class="adm-actions">
              <button type="button" class="adm-btn adm-btn-sm adm-btn-outline"
                      onclick='openFsModal(<?= json_encode([
                        "id" => (int)$fs["id"],
                        "product_id" => (int)$fs["product_id"],
                        "normal_price" => (float)$fs["normal_price"],
                        "sale_price" => (float)$fs["sale_price"],
                        "flash_stock" => (int)$fs["flash_stock"],
                        "start_at" => date("Y-m-d\TH:i", strtotime($fs["start_at"])),
                        "end_at" => date("Y-m-d\TH:i", strtotime($fs["end_at"])),
                        "is_active" => (int)$fs["is_active"],
                      ], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Edit</button>
              <form method="POST" action="<?= BASE_URL ?>/admin/toggleFlashsale">
                <input type="hidden" name="_csrf" value="<?= e(Session::csrfToken()) ?>">
                <input type="hidden" name="id" value="<?= (int)$fs['id'] ?>">
                <button type="submit" class="adm-btn adm-btn-sm <?= $fs['is_active'] ? 'adm-btn-warn' : 'adm-btn-success' ?>">
                  <?= $fs['is_active'] ? 'Hentikan' : 'Aktifkan' ?>
                </button>
              </form>
              <form method="POST" action="<?= BASE_URL ?>/admin/hapusFlashsale" onsubmit="return confirm('Hapus item Flash Sale ini?');">
                <input type="hidden" name="_csrf" value="<?= e(Session::csrfToken()) ?>">
                <input type="hidden" name="id" value="<?= (int)$fs['id'] ?>">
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

<!-- Modal Flash Sale -->
<div class="adm-modal-backdrop" id="fsModal">
  <div class="adm-modal">
    <form method="POST" action="<?= BASE_URL ?>/admin/simpanFlashsale">
      <input type="hidden" name="_csrf" value="<?= e(Session::csrfToken()) ?>">
      <input type="hidden" name="id" id="fsId" value="0">
      <div class="adm-modal-head">
        <h3 id="fsModalTitle">Tambah Produk Flash Sale</h3>
        <button type="button" class="adm-modal-close" onclick="closeAdmModal('fsModal')">&times;</button>
      </div>
      <div class="adm-modal-body">
        <div class="adm-form-group">
          <label>Pilih Produk UMKM *</label>
          <select name="product_id" id="fsProduct" class="adm-select" required onchange="syncNormalPrice()">
            <option value="">-- Pilih Produk --</option>
            <?php foreach ($products as $p): ?>
              <option value="<?= (int)$p['id'] ?>" data-price="<?= (float)$p['price'] ?>"><?= e($p['name']) ?> (<?= rupiah($p['price']) ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="adm-form-row">
          <div class="adm-form-group">
            <label>Harga Normal (Rp)</label>
            <input type="number" name="normal_price" id="fsNormal" class="adm-input" min="0" required>
          </div>
          <div class="adm-form-group">
            <label>Harga Diskon Flash Sale (Rp) *</label>
            <input type="number" name="sale_price" id="fsSale" class="adm-input" min="100" required>
          </div>
        </div>
        <div class="adm-form-group">
          <label>Stok Khusus Flash Sale</label>
          <input type="number" name="flash_stock" id="fsStock" class="adm-input" min="1" value="15">
        </div>
        <div class="adm-form-row">
          <div class="adm-form-group">
            <label>Waktu Mulai *</label>
            <input type="datetime-local" name="start_at" id="fsStart" class="adm-input" required value="<?= date('Y-m-d\TH:i') ?>">
          </div>
          <div class="adm-form-group">
            <label>Waktu Selesai *</label>
            <input type="datetime-local" name="end_at" id="fsEnd" class="adm-input" required value="<?= date('Y-m-d\TH:i', time() + 86400) ?>">
          </div>
        </div>
        <div class="adm-form-group">
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
            <input type="checkbox" name="is_active" id="fsActive" value="1" checked> Aktifkan Flash Sale ini
          </label>
        </div>
      </div>
      <div class="adm-modal-foot">
        <button type="button" class="adm-btn adm-btn-outline" onclick="closeAdmModal('fsModal')">Batal</button>
        <button type="submit" class="adm-btn adm-btn-primary">Simpan Flash Sale</button>
      </div>
    </form>
  </div>
</div>

<script>
function syncNormalPrice() {
  var sel = document.getElementById('fsProduct');
  var opt = sel.options[sel.selectedIndex];
  var price = opt ? parseFloat(opt.getAttribute('data-price') || '0') : 0;
  if (price > 0) {
    document.getElementById('fsNormal').value = price;
    if (!document.getElementById('fsSale').value || parseFloat(document.getElementById('fsSale').value) >= price) {
      document.getElementById('fsSale').value = Math.round((price * 0.75) / 1000) * 1000;
    }
  }
}
function openFsModal(fs) {
  document.getElementById('fsId').value = fs ? fs.id : 0;
  document.getElementById('fsProduct').value = fs ? fs.product_id : '';
  document.getElementById('fsNormal').value = fs ? fs.normal_price : '';
  document.getElementById('fsSale').value = fs ? fs.sale_price : '';
  document.getElementById('fsStock').value = fs ? fs.flash_stock : 15;
  document.getElementById('fsStart').value = fs ? fs.start_at : '<?= date('Y-m-d\TH:i') ?>';
  document.getElementById('fsEnd').value = fs ? fs.end_at : '<?= date('Y-m-d\TH:i', time() + 86400) ?>';
  document.getElementById('fsActive').checked = fs ? !!fs.is_active : true;
  document.getElementById('fsModalTitle').textContent = fs ? 'Edit Flash Sale' : 'Tambah Produk Flash Sale';
  openAdmModal('fsModal');
}
</script>

<?php require BASE_PATH . '/views/layouts/admin_panel_close.php'; ?>
