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
                    <?php foreach ($products as $p):
                        $imgUrl = product_image($p['image'], $p['slug'], $p['name'], $p['category_slug']);
                        $editPayload = json_encode([
                            'id'          => (int) $p['id'],
                            'name'        => $p['name'],
                            'category_id' => (int) $p['category_id'],
                            'price'       => (float) $p['price'],
                            'stock'       => (int) $p['stock'],
                            'weight_gram' => (int) ($p['weight_gram'] ?? 500),
                            'description' => $p['description'] ?? '',
                            'status'      => $p['status'],
                            'image_url'   => $imgUrl,
                        ]);
                    ?>
                        <tr>
                            <td>
                                <div class="sp-prod-cell sp-clickable-prod" data-edit-prod='<?= e($editPayload) ?>' title="Klik untuk edit produk">
                                    <img src="<?= e($imgUrl) ?>" alt="" class="sp-thumb" onerror="this.src='<?= BASE_URL ?>/public/img/ui/placeholder.svg';">
                                    <div>
                                        <b><?= e($p['name']) ?></b>
                                        <small>Terjual <?= (int) $p['sold'] ?> pcs &bull; Klik untuk edit</small>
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
                                    <button type="button" class="sp-btn-xs sp-btn-xs--edit" data-edit-prod='<?= e($editPayload) ?>'>Edit</button>
                                    <button type="button" class="sp-btn-xs sp-btn-xs--del js-open-del-prod"
                                            data-del-id="<?= (int) $p['id'] ?>"
                                            data-del-name="<?= e($p['name']) ?>"
                                            data-del-img="<?= e($imgUrl) ?>">Hapus</button>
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

<!-- Modal Interaktif Tambah / Edit Produk -->
<div class="sp-modal" id="sp-prod-modal" hidden>
    <div class="sp-modal__backdrop" data-close-modal></div>
    <div class="sp-modal__dialog sp-modal--pop">
        <div class="sp-modal__head">
            <h3 id="sp-prod-modal-title">Tambah Produk Baru</h3>
            <button type="button" class="sp-modal__close" data-close-modal>&times;</button>
        </div>
        <form method="post" action="<?= BASE_URL ?>/penjual/simpanProduk" enctype="multipart/form-data" id="sp-prod-form" class="sp-modal__body">
            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
            <input type="hidden" name="product_id" id="pf-id" value="">
            <input type="hidden" name="status" id="pf-status" value="active">

            <!-- Preview & Ganti Foto Produk Interaktif -->
            <div class="sp-prod-preview-bar">
                <img id="pf-img-preview" src="<?= BASE_URL ?>/public/img/ui/placeholder.svg" alt="Preview foto produk" class="sp-prod-img-preview">
                <div class="sp-prod-preview-bar__info">
                    <b>Foto Produk</b>
                    <span>Klik tombol di bawah untuk mengganti foto (JPG/PNG/WEBP, maks 3 MB).</span>
                    <label for="pf-img" class="sp-btn sp-btn--outline sp-btn--sm" style="margin-top:6px;display:inline-flex">Pilih / Ganti Foto</label>
                    <input type="file" id="pf-img" name="image" accept="image/*" hidden>
                </div>
            </div>

            <div class="sp-field">
                <label for="pf-name">Nama Produk *</label>
                <input type="text" id="pf-name" name="name" placeholder="Contoh: Batik Tulis Pekalongan Motif Parang" required>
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
                    <label>Status Etalase</label>
                    <div class="sp-status-pills" id="pf-status-pills">
                        <button type="button" class="sp-status-pill is-active" data-set-status="active">&#10003; Aktif</button>
                        <button type="button" class="sp-status-pill" data-set-status="inactive">Nonaktif</button>
                    </div>
                </div>
            </div>

            <div class="sp-grid-3">
                <div class="sp-field">
                    <label for="pf-price">Harga Jual (Rp) *</label>
                    <input type="number" id="pf-price" name="price" min="1000" required>
                    <small id="pf-price-preview" class="sp-price-hint">Rp0</small>
                </div>
                <div class="sp-field">
                    <label for="pf-stock">Stok *</label>
                    <div class="sp-stock-stepper">
                        <button type="button" data-stock-step="-1" aria-label="Kurangi stok">&minus;</button>
                        <input type="number" id="pf-stock" name="stock" min="0" value="10" required>
                        <button type="button" data-stock-step="1" aria-label="Tambah stok">+</button>
                    </div>
                </div>
                <div class="sp-field">
                    <label for="pf-weight">Berat (gram)</label>
                    <input type="number" id="pf-weight" name="weight_gram" min="50" value="500">
                </div>
            </div>

            <div class="sp-field">
                <label for="pf-desc">Deskripsi Produk</label>
                <textarea id="pf-desc" name="description" rows="3" placeholder="Jelaskan keunggulan bahan, ukuran, dan kualitas produk UMKM Anda..."></textarea>
            </div>

            <div class="sp-modal__foot">
                <button type="button" class="sp-btn sp-btn--outline" data-close-modal>Batal</button>
                <button type="submit" class="sp-btn sp-btn--primary" id="pf-submit-btn">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Interaktif Konfirmasi Hapus Produk -->
<div class="sp-modal" id="sp-del-modal" hidden>
    <div class="sp-modal__backdrop" data-close-del></div>
    <div class="sp-modal__dialog sp-modal__dialog--sm sp-modal--pop">
        <div class="sp-modal__head">
            <h3>Hapus Produk?</h3>
            <button type="button" class="sp-modal__close" data-close-del>&times;</button>
        </div>
        <div class="sp-modal__body">
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px;padding:10px;border-radius:10px;background:#FAFBFD;border:1px solid #EAECF2">
                <img id="del-prod-img" src="" alt="" class="sp-thumb">
                <div>
                    <b id="del-prod-name" style="display:block;font-size:14px"></b>
                    <small style="color:#6C7589">Produk akan dihapus permanen dari etalase toko Anda.</small>
                </div>
            </div>
            <form method="post" action="<?= BASE_URL ?>/penjual/hapusProduk" class="sp-modal__foot" id="sp-del-form">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <input type="hidden" name="product_id" id="del-prod-id" value="">
                <button type="button" class="sp-btn sp-btn--outline" data-close-del>Batal</button>
                <button type="submit" class="sp-btn sp-btn--primary" id="del-submit-btn">Ya, Hapus Produk</button>
            </form>
        </div>
    </div>
</div>

<script>
(function () {
    var modal = document.getElementById('sp-prod-modal');
    var form = document.getElementById('sp-prod-form');
    var title = document.getElementById('sp-prod-modal-title');
    var addBtn = document.getElementById('sp-open-add-prod');
    var imgPreview = document.getElementById('pf-img-preview');
    var imgInput = document.getElementById('pf-img');
    var priceInput = document.getElementById('pf-price');
    var priceHint = document.getElementById('pf-price-preview');
    var stockInput = document.getElementById('pf-stock');
    var statusInput = document.getElementById('pf-status');
    var submitBtn = document.getElementById('pf-submit-btn');
    var placeholderImg = '<?= BASE_URL ?>/public/img/ui/placeholder.svg';

    var delModal = document.getElementById('sp-del-modal');

    function fmtRp(v) {
        var n = parseInt(v, 10) || 0;
        return 'Rp' + Math.max(0, n).toLocaleString('id-ID');
    }

    function setStatus(val) {
        statusInput.value = val === 'inactive' ? 'inactive' : 'active';
        document.querySelectorAll('#pf-status-pills [data-set-status]').forEach(function (b) {
            b.classList.toggle('is-active', b.getAttribute('data-set-status') === statusInput.value);
        });
    }

    document.querySelectorAll('#pf-status-pills [data-set-status]').forEach(function (b) {
        b.addEventListener('click', function () { setStatus(b.getAttribute('data-set-status')); });
    });

    if (priceInput && priceHint) {
        priceInput.addEventListener('input', function () { priceHint.textContent = fmtRp(priceInput.value); });
    }

    document.querySelectorAll('[data-stock-step]').forEach(function (b) {
        b.addEventListener('click', function () {
            var delta = parseInt(b.getAttribute('data-stock-step') || '0', 10);
            var cur = parseInt(stockInput.value, 10) || 0;
            stockInput.value = Math.max(0, cur + delta);
        });
    });

    if (imgInput && imgPreview) {
        imgInput.addEventListener('change', function () {
            var file = imgInput.files && imgInput.files[0];
            if (!file) return;
            var reader = new FileReader();
            reader.onload = function (ev) { imgPreview.src = ev.target.result; };
            reader.readAsDataURL(file);
        });
    }

    function closeM() { if (modal) modal.hidden = true; }
    document.querySelectorAll('[data-close-modal]').forEach(function (el) { el.addEventListener('click', closeM); });
    document.querySelectorAll('[data-close-del]').forEach(function (el) {
        el.addEventListener('click', function () { if (delModal) delModal.hidden = true; });
    });

    if (addBtn) {
        addBtn.addEventListener('click', function () {
            title.textContent = 'Tambah Produk Baru';
            form.action = '<?= BASE_URL ?>/penjual/simpanProduk';
            form.reset();
            document.getElementById('pf-id').value = '';
            imgPreview.src = placeholderImg;
            setStatus('active');
            if (priceHint) priceHint.textContent = 'Rp0';
            if (submitBtn) { submitBtn.disabled = false; submitBtn.textContent = 'Simpan Produk'; }
            modal.hidden = false;
        });
    }

    document.addEventListener('click', function (ev) {
        var editEl = ev.target.closest('[data-edit-prod]');
        if (editEl && modal) {
            var d = JSON.parse(editEl.getAttribute('data-edit-prod'));
            title.textContent = 'Edit Produk';
            form.action = '<?= BASE_URL ?>/penjual/updateProduk';
            document.getElementById('pf-id').value = d.id;
            document.getElementById('pf-name').value = d.name;
            document.getElementById('pf-cat').value = d.category_id;
            priceInput.value = Math.round(d.price);
            if (priceHint) priceHint.textContent = fmtRp(d.price);
            stockInput.value = d.stock;
            document.getElementById('pf-weight').value = d.weight_gram;
            document.getElementById('pf-desc').value = d.description;
            setStatus(d.status);
            imgPreview.src = d.image_url || placeholderImg;
            if (imgInput) imgInput.value = '';
            if (submitBtn) { submitBtn.disabled = false; submitBtn.textContent = 'Simpan Perubahan'; }
            modal.hidden = false;
            return;
        }

        var delEl = ev.target.closest('.js-open-del-prod');
        if (delEl && delModal) {
            document.getElementById('del-prod-id').value = delEl.getAttribute('data-del-id') || '';
            document.getElementById('del-prod-name').textContent = delEl.getAttribute('data-del-name') || '';
            document.getElementById('del-prod-img').src = delEl.getAttribute('data-del-img') || placeholderImg;
            delModal.hidden = false;
        }
    });

    if (form && submitBtn) {
        form.addEventListener('submit', function () {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Menyimpan...';
        });
    }

    document.addEventListener('keydown', function (ev) {
        if (ev.key === 'Escape') {
            if (modal) modal.hidden = true;
            if (delModal) delModal.hidden = true;
        }
    });
})();
</script>

<?php require BASE_PATH . '/views/layouts/sidebar_panel_close.php'; ?>
