<?php
require BASE_PATH . '/views/layouts/sidebar_panel.php';
$csrf = Session::csrfToken();
?>

<div class="sp-page-head">
    <div>
        <h1>Kelola Produk UMKM</h1>
        <p>Tambah, perbarui stok/harga, atau nonaktifkan produk di etalase <b><?= e($store['store_name']) ?></b>.</p>
    </div>
    <button type="button" class="sp-btn sp-btn--primary" id="sp-open-add-prod">+ Tambah Produk</button>
</div>

<!-- Filter & Pencarian Produk -->
<div class="sp-card sp-filter-bar">
    <form method="get" action="<?= BASE_URL ?>/penjual/produk" class="sp-filter-form">
        <input type="text" name="q" value="<?= e($keyword ?? '') ?>" placeholder="Cari nama produk...">
        <select name="cat">
            <option value="">Semua Kategori</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= (int) $c['id'] ?>" <?= (int) ($filterCat ?? 0) === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="sp-btn sp-btn--outline">Filter</button>
    </form>
</div>

<!-- Tabel Daftar Produk -->
<section class="sp-card sp-table-card">
    <div class="sp-table-wrap">
        <table class="sp-table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Berat</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($products): ?>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td>
                                <div class="sp-prod-cell">
                                    <img src="<?= e(product_image($p['image'], $p['slug'], $p['name'], $p['category_slug'])) ?>" alt="" class="sp-thumb" onerror="this.src='<?= BASE_URL ?>/public/img/ui/placeholder.svg';">
                                    <div>
                                        <b><?= e($p['name']) ?></b>
                                        <small>Terjual <?= (int) $p['sold'] ?> pcs</small>
                                    </div>
                                </div>
                            </td>
                            <td><?= e($p['category_name']) ?></td>
                            <td><b><?= rupiah($p['price']) ?></b></td>
                            <td>
                                <span class="sp-pill <?= (int) $p['stock'] > 5 ? 'is-green' : 'is-warn' ?>"><?= (int) $p['stock'] ?> pcs</span>
                            </td>
                            <td><?= (int) ($p['weight_gram'] ?? 500) ?> g</td>
                            <td>
                                <span class="sp-pill <?= $p['status'] === 'active' ? 'is-green' : 'is-red' ?>">
                                    <?= $p['status'] === 'active' ? 'Aktif' : 'Nonaktif' ?>
                                </span>
                            </td>
                            <td>
                                <div class="sp-row-actions">
                                    <button type="button" class="sp-btn-xs sp-btn-xs--edit"
                                            data-edit-prod='<?= e(json_encode([
                                                'id'          => (int) $p['id'],
                                                'name'        => $p['name'],
                                                'category_id' => (int) $p['category_id'],
                                                'price'       => (float) $p['price'],
                                                'stock'       => (int) $p['stock'],
                                                'weight_gram' => (int) ($p['weight_gram'] ?? 500),
                                                'description' => $p['description'] ?? '',
                                                'status'      => $p['status'],
                                            ])) ?>'>Edit</button>
                                    <form method="post" action="<?= BASE_URL ?>/penjual/hapusProduk" onsubmit="return confirm('Hapus produk ini?')">
                                        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                        <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
                                        <button type="submit" class="sp-btn-xs sp-btn-xs--del">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="sp-empty">Belum ada produk. Klik "+ Tambah Produk" untuk mulai berjualan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<!-- Modal Tambah / Edit Produk -->
<div class="sp-modal" id="sp-prod-modal" hidden>
    <div class="sp-modal__backdrop" data-close-modal></div>
    <div class="sp-modal__dialog">
        <div class="sp-modal__head">
            <h3 id="sp-prod-modal-title">Tambah Produk Baru</h3>
            <button type="button" class="sp-modal__close" data-close-modal>&times;</button>
        </div>
        <form method="post" action="<?= BASE_URL ?>/penjual/simpanProduk" enctype="multipart/form-data" id="sp-prod-form" class="sp-modal__body">
            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
            <input type="hidden" name="product_id" id="pf-id" value="">

            <div class="sp-field">
                <label for="pf-name">Nama Produk *</label>
                <input type="text" id="pf-name" name="name" required>
            </div>
            <div class="sp-grid-2">
                <div class="sp-field">
                    <label for="pf-cat">Kategori *</label>
                    <select id="pf-cat" name="category_id" required>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= (int) $c['id'] ?>"><?= e($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="sp-field">
                    <label for="pf-status">Status Etalase</label>
                    <select id="pf-status" name="status">
                        <option value="active">Aktif (Tampil di Beranda)</option>
                        <option value="inactive">Nonaktif (Arsip)</option>
                    </select>
                </div>
            </div>
            <div class="sp-grid-3">
                <div class="sp-field">
                    <label for="pf-price">Harga Jual (Rp) *</label>
                    <input type="number" id="pf-price" name="price" min="1000" required>
                </div>
                <div class="sp-field">
                    <label for="pf-stock">Stok *</label>
                    <input type="number" id="pf-stock" name="stock" min="0" value="10" required>
                </div>
                <div class="sp-field">
                    <label for="pf-weight">Berat (gram)</label>
                    <input type="number" id="pf-weight" name="weight_gram" min="50" value="500">
                </div>
            </div>
            <div class="sp-field">
                <label for="pf-desc">Deskripsi Produk</label>
                <textarea id="pf-desc" name="description" rows="3"></textarea>
            </div>
            <div class="sp-field">
                <label for="pf-img">Upload Foto Produk (JPG/PNG/WEBP)</label>
                <input type="file" id="pf-img" name="image" accept="image/*">
            </div>

            <div class="sp-modal__foot">
                <button type="button" class="sp-btn sp-btn--outline" data-close-modal>Batal</button>
                <button type="submit" class="sp-btn sp-btn--primary">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>

<script>
(function () {
    var modal = document.getElementById('sp-prod-modal');
    var form = document.getElementById('sp-prod-form');
    var title = document.getElementById('sp-prod-modal-title');
    var addBtn = document.getElementById('sp-open-add-prod');

    function closeM() { if (modal) modal.hidden = true; }
    document.querySelectorAll('[data-close-modal]').forEach(function (el) { el.addEventListener('click', closeM); });

    if (addBtn) {
        addBtn.addEventListener('click', function () {
            title.textContent = 'Tambah Produk Baru';
            form.action = '<?= BASE_URL ?>/penjual/simpanProduk';
            form.reset();
            document.getElementById('pf-id').value = '';
            modal.hidden = false;
        });
    }

    document.querySelectorAll('[data-edit-prod]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var d = JSON.parse(btn.getAttribute('data-edit-prod'));
            title.textContent = 'Edit Produk';
            form.action = '<?= BASE_URL ?>/penjual/updateProduk';
            document.getElementById('pf-id').value = d.id;
            document.getElementById('pf-name').value = d.name;
            document.getElementById('pf-cat').value = d.category_id;
            document.getElementById('pf-price').value = Math.round(d.price);
            document.getElementById('pf-stock').value = d.stock;
            document.getElementById('pf-weight').value = d.weight_gram;
            document.getElementById('pf-desc').value = d.description;
            document.getElementById('pf-status').value = d.status;
            modal.hidden = false;
        });
    });
})();
</script>

<?php require BASE_PATH . '/views/layouts/sidebar_panel_close.php'; ?>
