<?php require BASE_PATH . '/views/layouts/admin_panel.php'; ?>

<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Kelola Produk</h1>
    <p class="adm-page-sub">Moderasi seluruh produk UMKM yang tayang di SIRakyat Marketplace.</p>
  </div>
  <div class="adm-breadcrumb">Manajemen &rsaquo; <strong>Kelola Produk</strong></div>
</div>

<div class="adm-card">
  <form class="adm-filter-bar" method="GET" action="<?= BASE_URL ?>/admin/produk">
    <input type="text" name="q" class="adm-input" placeholder="Cari nama produk atau toko..." value="<?= e($q) ?>" style="min-width:220px;flex:1;">
    <select name="category_id" class="adm-select">
      <option value="0">Semua Kategori</option>
      <?php foreach ($categories as $c): ?>
        <option value="<?= (int)$c['id'] ?>" <?= (int)$catId === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <select name="status" class="adm-select">
      <option value="">Semua Status</option>
      <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Aktif (Tayang)</option>
      <option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
    </select>
    <button type="submit" class="adm-btn adm-btn-primary">Filter</button>
    <a href="<?= BASE_URL ?>/admin/produk" class="adm-btn adm-btn-outline">Reset</a>
  </form>

  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead>
        <tr>
          <th>Produk</th>
          <th>Toko &amp; Kategori</th>
          <th>Harga &amp; Stok</th>
          <th>Status</th>
          <th>Aksi Moderasi</th>
        </tr>
      </thead>
      <tbody>
      <?php if (empty($products)): ?>
        <tr><td colspan="5" class="adm-empty">Tidak ada produk yang cocok.</td></tr>
      <?php else: foreach ($products as $p): ?>
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:10px;">
              <img class="adm-thumb" src="<?= e(product_image_url($p)) ?>" alt="" onerror="this.src='<?= e(product_fallback_image($p['category_slug'] ?? '')) ?>'">
              <div>
                <a href="<?= BASE_URL ?>/home/detail/<?= rawurlencode($p['slug']) ?>" target="_blank" style="font-weight:700;color:var(--adm-primary);"><?= e($p['name']) ?></a>
                <?php if ((int)$p['report_count'] > 0): ?>
                  <div><span class="adm-badge red"><?= (int)$p['report_count'] ?> Laporan Pending</span></div>
                <?php endif; ?>
              </div>
            </div>
          </td>
          <td>
            <div style="font-weight:600;"><?= e($p['store_name']) ?></div>
            <div style="font-size:12px;color:var(--adm-muted);"><?= e($p['category_name']) ?> &middot; <?= e($p['city']) ?></div>
          </td>
          <td>
            <div style="font-weight:700;"><?= rupiah($p['price']) ?></div>
            <div style="font-size:12px;color:var(--adm-muted);">Stok: <?= (int)$p['stock'] ?></div>
          </td>
          <td>
            <span class="adm-badge <?= $p['status'] === 'active' ? 'green' : 'gray' ?>">
              <?= $p['status'] === 'active' ? 'Aktif' : 'Nonaktif' ?>
            </span>
          </td>
          <td>
            <div class="adm-actions">
              <form method="POST" action="<?= BASE_URL ?>/admin/updateProdukStatus">
                <input type="hidden" name="_csrf" value="<?= e(Session::csrfToken()) ?>">
                <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                <input type="hidden" name="status" value="<?= $p['status'] === 'active' ? 'inactive' : 'active' ?>">
                <button type="submit" class="adm-btn adm-btn-sm <?= $p['status'] === 'active' ? 'adm-btn-warn' : 'adm-btn-success' ?>">
                  <?= $p['status'] === 'active' ? 'Nonaktifkan' : 'Tayangkan' ?>
                </button>
              </form>
              <form method="POST" action="<?= BASE_URL ?>/admin/hapusProduk" onsubmit="return confirm('Hapus produk ini secara permanen?');">
                <input type="hidden" name="_csrf" value="<?= e(Session::csrfToken()) ?>">
                <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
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

<?php require BASE_PATH . '/views/layouts/admin_panel_close.php'; ?>
