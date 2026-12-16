<?php require BASE_PATH . '/views/layouts/admin_panel.php'; ?>

<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Kelola Kategori</h1>
    <p class="adm-page-sub">Tambah, ubah, dan kelola master kategori produk SIRakyat Marketplace.</p>
  </div>
  <button type="button" class="adm-btn adm-btn-primary" onclick="openCatModal(0, '', '')">+ Tambah Kategori</button>
</div>

<div class="adm-card">
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead>
        <tr>
          <th style="width:60px;">ID</th>
          <th>Foto &amp; Nama Kategori</th>
          <th>Slug URL</th>
          <th>Jumlah Produk</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($categories as $c):
        $catImg = category_icon_url((string)($c['slug'] ?? ''));
      ?>
        <tr>
          <td>#<?= (int)$c['id'] ?></td>
          <td>
            <div style="display:flex;align-items:center;gap:10px;">
              <img class="adm-thumb" src="<?= e($catImg) ?>" alt="<?= e($c['name']) ?>" onerror="this.src='<?= e(category_icon_url('')) ?>'">
              <span style="font-weight:700;"><?= e($c['name']) ?></span>
            </div>
          </td>
          <td><code><?= e($c['slug']) ?></code></td>
          <td><span class="adm-badge blue"><?= (int)$c['product_count'] ?> Produk</span></td>
          <td>
            <div class="adm-actions">
              <button type="button" class="adm-btn adm-btn-sm adm-btn-outline"
                      onclick='openCatModal(<?= (int)$c["id"] ?>, <?= json_encode($c["name"]) ?>, <?= json_encode($c["icon"] ?? "") ?>, <?= json_encode($catImg) ?>)'>Edit</button>
              <form method="POST" action="<?= BASE_URL ?>/admin/hapusKategori" onsubmit="return confirm('Hapus kategori ini?');">
                <input type="hidden" name="_csrf" value="<?= e(Session::csrfToken()) ?>">
                <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                <button type="submit" class="adm-btn adm-btn-sm adm-btn-danger" <?= (int)$c['product_count'] > 0 ? 'disabled title="Masih memiliki produk"' : '' ?>>Hapus</button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Kategori -->
<div class="adm-modal-backdrop" id="catModal">
  <div class="adm-modal" style="max-width:480px;">
    <form method="POST" action="<?= BASE_URL ?>/admin/simpanKategori" enctype="multipart/form-data">
      <input type="hidden" name="_csrf" value="<?= e(Session::csrfToken()) ?>">
      <input type="hidden" name="id" id="catId" value="0">
      <div class="adm-modal-head">
        <h3 id="catModalTitle">Tambah Kategori Baru</h3>
        <button type="button" class="adm-modal-close" onclick="closeAdmModal('catModal')">&times;</button>
      </div>
      <div class="adm-modal-body">
        <div style="display:flex;align-items:center;gap:14px;margin-bottom:14px;padding:12px;background:#f7faf9;border-radius:12px;border:1px solid var(--adm-border);">
          <img id="catPreview" src="<?= e(category_icon_url('')) ?>" alt="Preview" style="width:60px;height:60px;border-radius:12px;object-fit:cover;border:1px solid var(--adm-border);">
          <div style="font-size:12px;color:var(--adm-muted);">
            <strong style="color:var(--adm-text);display:block;margin-bottom:2px;">Foto Kategori Sinkron</strong>
            Perubahan foto di sini langsung memperbarui tampilan di <strong>Beranda</strong> &amp; <strong>Wishlist</strong>.
          </div>
        </div>
        <div class="adm-form-group">
          <label>Nama Kategori *</label>
          <input type="text" name="name" id="catName" class="adm-input" required placeholder="Contoh: Elektronik UMKM">
        </div>
        <div class="adm-form-group">
          <label>Upload Foto Kategori (JPG/PNG/WEBP, maks 3MB)</label>
          <input type="file" name="icon_file" id="catFile" accept="image/*" class="adm-input" onchange="previewCatFile(this)">
        </div>
        <div class="adm-form-group">
          <label>Atau URL Foto Kategori (Opsional)</label>
          <input type="text" name="icon" id="catIcon" class="adm-input" placeholder="https://..." oninput="if(this.value)document.getElementById('catPreview').src=this.value;">
        </div>
      </div>
      <div class="adm-modal-foot">
        <button type="button" class="adm-btn adm-btn-outline" onclick="closeAdmModal('catModal')">Batal</button>
        <button type="submit" class="adm-btn adm-btn-primary">Simpan Kategori</button>
      </div>
    </form>
  </div>
</div>

<script>
function previewCatFile(input) {
  if (input.files && input.files[0]) {
    var r = new FileReader();
    r.onload = function(e) { document.getElementById('catPreview').src = e.target.result; };
    r.readAsDataURL(input.files[0]);
  }
}
function openCatModal(id, name, icon, previewUrl) {
  document.getElementById('catId').value = id;
  document.getElementById('catName').value = name;
  document.getElementById('catFile').value = '';
  document.getElementById('catIcon').value = (icon && icon.indexOf('data:') !== 0) ? icon : '';
  document.getElementById('catPreview').src = previewUrl || '<?= e(category_icon_url('')) ?>';
  document.getElementById('catModalTitle').textContent = id > 0 ? 'Edit Kategori' : 'Tambah Kategori Baru';
  openAdmModal('catModal');
}
</script>

<?php require BASE_PATH . '/views/layouts/admin_panel_close.php'; ?>
