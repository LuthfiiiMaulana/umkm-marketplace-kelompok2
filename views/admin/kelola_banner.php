<?php require BASE_PATH . '/views/layouts/admin_panel.php'; ?>

<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Kelola Banner Homepage</h1>
    <p class="adm-page-sub">Atur gambar banner hero, judul, deskripsi, link tujuan, urutan tampil, dan jadwal tayang yang langsung muncul di beranda pembeli.</p>
  </div>
  <button type="button" class="adm-btn adm-btn-primary" onclick="openBannerModal(null)">+ Tambah Banner</button>
</div>

<div class="adm-card">
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead>
        <tr>
          <th>Urutan</th>
          <th>Preview</th>
          <th>Judul &amp; Deskripsi</th>
          <th>Link &amp; Jadwal</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
      <?php if (empty($banners)): ?>
        <tr><td colspan="6" class="adm-empty">Belum ada banner. Klik "+ Tambah Banner".</td></tr>
      <?php else: foreach ($banners as $b):
        $imgSrc = (!empty($b['image']) && (strpos($b['image'], 'http') === 0 || strpos($b['image'], 'data:') === 0))
          ? $b['image']
          : 'https://images.unsplash.com/photo-1606722590583-6951b5ea92ad?w=800&h=450&fit=crop&q=80';
      ?>
        <tr>
          <td><strong>#<?= (int)($b['sort_order'] ?? 0) ?></strong></td>
          <td><img class="adm-thumb-wide" src="<?= e($imgSrc) ?>" alt=""></td>
          <td>
            <div style="font-weight:700;"><?= e($b['title']) ?></div>
            <div style="font-size:12px;color:var(--adm-muted);max-width:300px;"><?= e($b['description'] ?: 'Banner promosi homepage SIRakyat') ?></div>
          </td>
          <td>
            <div style="font-size:12.5px;"><code><?= e($b['link_url'] ?: '/home/cari') ?></code></div>
            <div style="font-size:11.5px;color:var(--adm-muted);"><?= e($b['start_date'] ?: 'Sekarang') ?> s/d <?= e($b['end_date'] ?: 'Selamanya') ?></div>
          </td>
          <td><span class="adm-badge <?= $b['is_active'] ? 'green' : 'gray' ?>"><?= $b['is_active'] ? 'Aktif' : 'Nonaktif' ?></span></td>
          <td>
            <div class="adm-actions">
              <button type="button" class="adm-btn adm-btn-sm adm-btn-outline"
                      onclick='openBannerModal(<?= json_encode([
                        "id" => (int)$b["id"],
                        "title" => $b["title"],
                        "description" => $b["description"] ?? "",
                        "link_url" => $b["link_url"] ?? "",
                        "position" => $b["position"] ?? "hero",
                        "sort_order" => (int)($b["sort_order"] ?? 0),
                        "start_date" => $b["start_date"] ?? "",
                        "end_date" => $b["end_date"] ?? "",
                        "is_active" => (int)$b["is_active"],
                        "preview" => $imgSrc,
                      ], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Edit</button>
              <form method="POST" action="<?= BASE_URL ?>/admin/toggleBanner">
                <input type="hidden" name="_csrf" value="<?= e(Session::csrfToken()) ?>">
                <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
                <button type="submit" class="adm-btn adm-btn-sm <?= $b['is_active'] ? 'adm-btn-warn' : 'adm-btn-success' ?>">
                  <?= $b['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?>
                </button>
              </form>
              <form method="POST" action="<?= BASE_URL ?>/admin/hapusBanner" onsubmit="return confirm('Hapus banner ini?');">
                <input type="hidden" name="_csrf" value="<?= e(Session::csrfToken()) ?>">
                <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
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

<!-- Modal Tambah/Edit Banner -->
<div class="adm-modal-backdrop" id="bannerModal">
  <div class="adm-modal">
    <form method="POST" action="<?= BASE_URL ?>/admin/simpanBanner" enctype="multipart/form-data">
      <input type="hidden" name="_csrf" value="<?= e(Session::csrfToken()) ?>">
      <input type="hidden" name="id" id="bnId" value="0">
      <div class="adm-modal-head">
        <h3 id="bnModalTitle">Tambah Banner Baru</h3>
        <button type="button" class="adm-modal-close" onclick="closeAdmModal('bannerModal')">&times;</button>
      </div>
      <div class="adm-modal-body">
        <div style="margin-bottom:12px;">
          <img id="bnPreview" src="https://images.unsplash.com/photo-1606722590583-6951b5ea92ad?w=900&h=400&fit=crop&q=80"
               style="width:100%;height:150px;object-fit:cover;border-radius:12px;border:1px solid var(--adm-border);">
        </div>
        <div class="adm-form-group">
          <label>Judul Banner *</label>
          <input type="text" name="title" id="bnTitle" class="adm-input" required placeholder="Promo Belanja SIRakyat, Diskon hingga 50%">
        </div>
        <div class="adm-form-group">
          <label>Deskripsi Singkat</label>
          <textarea name="description" id="bnDesc" class="adm-textarea" placeholder="Dukung karya pengrajin lokal langsung dari seluruh Nusantara."></textarea>
        </div>
        <div class="adm-form-row">
          <div class="adm-form-group">
            <label>Upload Gambar Banner</label>
            <input type="file" name="image_file" accept="image/*" class="adm-input" onchange="previewBannerFile(this)">
          </div>
          <div class="adm-form-group">
            <label>Atau URL Gambar (Opsional)</label>
            <input type="text" name="image_url" id="bnImgUrl" class="adm-input" placeholder="https://..." oninput="if(this.value)document.getElementById('bnPreview').src=this.value;">
          </div>
        </div>
        <div class="adm-form-row">
          <div class="adm-form-group">
            <label>Link Tujuan</label>
            <input type="text" name="link_url" id="bnLink" class="adm-input" value="/home/cari">
          </div>
          <div class="adm-form-group">
            <label>Urutan Tampil (Angka kecil tampil duluan)</label>
            <input type="number" name="sort_order" id="bnOrder" class="adm-input" value="1" min="0">
          </div>
        </div>
        <div class="adm-form-row">
          <div class="adm-form-group">
            <label>Jadwal Mulai</label>
            <input type="date" name="start_date" id="bnStart" class="adm-input">
          </div>
          <div class="adm-form-group">
            <label>Jadwal Selesai</label>
            <input type="date" name="end_date" id="bnEnd" class="adm-input">
          </div>
        </div>
        <div class="adm-form-group">
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
            <input type="checkbox" name="is_active" id="bnActive" value="1" checked> Publikasikan banner ke Homepage
          </label>
        </div>
      </div>
      <div class="adm-modal-foot">
        <button type="button" class="adm-btn adm-btn-outline" onclick="closeAdmModal('bannerModal')">Batal</button>
        <button type="submit" class="adm-btn adm-btn-primary">Simpan Banner</button>
      </div>
    </form>
  </div>
</div>

<script>
function previewBannerFile(input) {
  if (input.files && input.files[0]) {
    var reader = new FileReader();
    reader.onload = function(e) { document.getElementById('bnPreview').src = e.target.result; };
    reader.readAsDataURL(input.files[0]);
  }
}
function openBannerModal(b) {
  document.getElementById('bnId').value = b ? b.id : 0;
  document.getElementById('bnTitle').value = b ? b.title : '';
  document.getElementById('bnDesc').value = b ? b.description : '';
  document.getElementById('bnImgUrl').value = '';
  document.getElementById('bnLink').value = b ? b.link_url : '/home/cari';
  document.getElementById('bnOrder').value = b ? b.sort_order : 1;
  document.getElementById('bnStart').value = b && b.start_date ? b.start_date : '';
  document.getElementById('bnEnd').value = b && b.end_date ? b.end_date : '';
  document.getElementById('bnActive').checked = b ? !!b.is_active : true;
  document.getElementById('bnPreview').src = b ? b.preview : 'https://images.unsplash.com/photo-1606722590583-6951b5ea92ad?w=900&h=400&fit=crop&q=80';
  document.getElementById('bnModalTitle').textContent = b ? 'Edit Banner Homepage' : 'Tambah Banner Baru';
  openAdmModal('bannerModal');
}
</script>

<?php require BASE_PATH . '/views/layouts/admin_panel_close.php'; ?>
