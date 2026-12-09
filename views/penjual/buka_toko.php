<?php
require_once BASE_PATH . '/views/layouts/helpers.php';
$csrf = Session::csrfToken();
$flashError = Session::flash('error');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Mulai Berjualan - SIRakyat Marketplace</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/dashboard.css">
</head>
<body class="sp-body ob-body">

<header class="ob-header">
    <div class="ob-container ob-header__inner">
        <a href="<?= BASE_URL ?>/" class="ob-brand">
            <span class="ob-brand__main">SIRakyat</span>
            <span class="ob-brand__sub">SELLER CENTER</span>
        </a>
        <div class="ob-header__right">
            <span>Halo, <b><?= e($user['name'] ?? '') ?></b></span>
            <a href="<?= BASE_URL ?>/" class="ob-back-link">&larr; Kembali ke Beranda</a>
        </div>
    </div>
</header>

<main class="ob-container ob-main">
    <div class="ob-intro">
        <h1>Aktifkan Toko UMKM Anda di SIRakyat Marketplace</h1>
        <p>Selesaikan 4 tahap singkat berikut hingga toko Anda siap menerima pesanan dari seluruh Indonesia.</p>
    </div>

    <?php if ($flashError): ?>
        <div class="sp-alert sp-alert--error"><?= e($flashError) ?></div>
    <?php endif; ?>

    <!-- Stepper 4 Tahap -->
    <div class="ob-steps" id="ob-steps">
        <button type="button" class="ob-step is-active" data-goto-step="1"><span>1</span><b>Verifikasi KTP &amp; NIB</b></button>
        <button type="button" class="ob-step" data-goto-step="2"><span>2</span><b>Info Dasar Toko</b></button>
        <button type="button" class="ob-step" data-goto-step="3"><span>3</span><b>Jasa Pengiriman</b></button>
        <button type="button" class="ob-step" data-goto-step="4"><span>4</span><b>Upload Produk Pertama</b></button>
    </div>

    <form method="post" action="<?= BASE_URL ?>/penjual/prosesBukaToko" enctype="multipart/form-data" class="sp-card ob-form" id="ob-form">
        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

        <!-- TAHAP 1: Verifikasi Data Diri (Identitas) -->
        <section class="ob-pane" data-step="1">
            <div class="ob-pane__head">
                <span class="ob-step-tag">TAHAP 1 DARI 4</span>
                <h2>Verifikasi Data Diri (Identitas Penjual)</h2>
                <p>SIRakyat mewajibkan verifikasi identitas untuk menjamin keamanan dan kepercayaan transaksi UMKM.</p>
            </div>

            <div class="ob-notice">
                <b>Keamanan Data Terjamin:</b> Pastikan foto e-KTP dan swafoto wajah terlihat jelas. Data identitas Anda dienkripsi dan hanya digunakan untuk verifikasi mitra resmi SIRakyat Marketplace.
            </div>

            <div class="sp-field">
                <label>Jenis Penjual</label>
                <div class="ob-radio-grid">
                    <label class="ob-radio-card">
                        <input type="radio" name="seller_type" value="individu" checked>
                        <div>
                            <b>Individu / Perorangan</b>
                            <span>Pengrajin, pelaku usaha rumahan, atau pedagang perorangan</span>
                        </div>
                    </label>
                    <label class="ob-radio-card">
                        <input type="radio" name="seller_type" value="badan_usaha">
                        <div>
                            <b>Badan Usaha (PT / CV / Koperasi)</b>
                            <span>Usaha berbadan hukum atau kelompok koperasi UMKM</span>
                        </div>
                    </label>
                </div>
            </div>

            <div class="sp-grid-2">
                <div class="sp-field">
                    <label for="ktp_nik">NIK e-KTP (16 Digit) *</label>
                    <input type="text" id="ktp_nik" name="ktp_nik" placeholder="Contoh: 3201012405980001" inputmode="numeric" required>
                </div>
                <div class="sp-field">
                    <label for="ktp_name">Nama Lengkap Sesuai e-KTP *</label>
                    <input type="text" id="ktp_name" name="ktp_name" value="<?= e($user['name'] ?? '') ?>" required>
                </div>
            </div>

            <div class="sp-field">
                <label for="nib_number">Nomor Induk Berusaha (NIB) — Dokumen Pendukung UMKM</label>
                <input type="text" id="nib_number" name="nib_number" placeholder="Contoh: 1209240058192 (opsional)">
            </div>

            <div class="sp-grid-2">
                <div class="ob-upload-box">
                    <label for="ktp_photo">
                        <b>Foto e-KTP Asli</b>
                        <span>Pastikan NIK &amp; nama terbaca jelas (JPG/PNG)</span>
                        <input type="file" id="ktp_photo" name="ktp_photo" accept="image/*" data-preview="prev-ktp">
                    </label>
                    <img id="prev-ktp" class="ob-preview" alt="Preview KTP" hidden>
                </div>

                <div class="ob-upload-box">
                    <label for="selfie_photo">
                        <b>Verifikasi Wajah (Selfie)</b>
                        <span>Ambil swafoto langsung lewat kamera HP atau unggah foto</span>
                        <input type="file" id="selfie_photo" name="selfie_photo" accept="image/*" capture="user" data-preview="prev-selfie">
                    </label>
                    <img id="prev-selfie" class="ob-preview" alt="Preview Selfie" hidden>
                </div>
            </div>

            <div class="ob-actions">
                <span></span>
                <button type="button" class="sp-btn sp-btn--primary" data-next-step="2">Lanjut ke Info Toko &rarr;</button>
            </div>
        </section>

        <!-- TAHAP 2: Informasi Dasar Toko -->
        <section class="ob-pane" data-step="2" hidden>
            <div class="ob-pane__head">
                <span class="ob-step-tag">TAHAP 2 DARI 4</span>
                <h2>Informasi Dasar Toko</h2>
                <p>Atur nama toko yang unik, alamat penjemputan kurir, serta kontak aktif toko UMKM Anda.</p>
            </div>

            <div class="sp-grid-2">
                <div class="sp-field">
                    <label for="store_name">Nama Toko UMKM *</label>
                    <input type="text" id="store_name" name="store_name" placeholder="Contoh: Toko Berkah Nusantara" required>
                </div>
                <div class="sp-field">
                    <label for="city">Kota / Kabupaten Asal *</label>
                    <input type="text" id="city" name="city" placeholder="Contoh: Bandung / Yogyakarta" required>
                </div>
            </div>

            <div class="sp-field">
                <label for="pickup_address">Alamat Pengiriman / Penjemputan Barang *</label>
                <textarea id="pickup_address" name="pickup_address" rows="3" placeholder="Alamat rumah, bengkel produksi, atau gudang penjemputan kurir..." required><?= e($user['address'] ?? '') ?></textarea>
            </div>

            <div class="sp-grid-2">
                <div class="sp-field">
                    <label for="contact_email">Email Aktif Toko *</label>
                    <input type="email" id="contact_email" name="contact_email" value="<?= e($user['email'] ?? '') ?>" required>
                </div>
                <div class="sp-field">
                    <label for="contact_phone">Nomor HP / WhatsApp Toko *</label>
                    <input type="text" id="contact_phone" name="contact_phone" value="<?= e($user['phone'] ?? '') ?>" placeholder="0812xxxxxxxx" required>
                </div>
            </div>

            <div class="sp-field">
                <label for="store_description">Deskripsi Singkat Toko</label>
                <textarea id="store_description" name="store_description" rows="2" placeholder="Ceritakan keunggulan produk kerajinan / kuliner UMKM Anda..."></textarea>
            </div>

            <div class="ob-upload-box">
                <label for="store_logo">
                    <b>Logo Toko (Opsional)</b>
                    <span>Format JPG/PNG/WEBP, rasio persegi disarankan</span>
                    <input type="file" id="store_logo" name="store_logo" accept="image/*" data-preview="prev-logo">
                </label>
                <img id="prev-logo" class="ob-preview" alt="Preview Logo" hidden>
            </div>

            <div class="ob-actions">
                <button type="button" class="sp-btn sp-btn--outline" data-next-step="1">&larr; Kembali</button>
                <button type="button" class="sp-btn sp-btn--primary" data-next-step="3">Lanjut ke Pengiriman &rarr;</button>
            </div>
        </section>

        <!-- TAHAP 3: Mengatur Jasa Pengiriman -->
        <section class="ob-pane" data-step="3" hidden>
            <div class="ob-pane__head">
                <span class="ob-step-tag">TAHAP 3 DARI 4</span>
                <h2>Mengatur Jasa Pengiriman</h2>
                <p>Pilih layanan ekspedisi yang tersedia di sekitar lokasi penjemputan toko Anda.</p>
            </div>

            <div class="ob-courier-list">
                <label class="ob-courier-card">
                    <input type="checkbox" name="couriers[]" value="Reguler" checked>
                    <div>
                        <b>Reguler (2–4 Hari)</b>
                        <span>JNE, J&amp;T Express, SiCepat — mendukung program Gratis Ongkir UMKM</span>
                    </div>
                </label>
                <label class="ob-courier-card">
                    <input type="checkbox" name="couriers[]" value="Hemat" checked>
                    <div>
                        <b>Hemat / Ekonomis (3–6 Hari)</b>
                        <span>Tarif hemat untuk pengiriman antarpulau seluruh Indonesia</span>
                    </div>
                </label>
                <label class="ob-courier-card">
                    <input type="checkbox" name="couriers[]" value="Kargo">
                    <div>
                        <b>Kargo (Paket Besar &ge; 5 kg)</b>
                        <span>Cocok untuk furnitur, gerabah besar, atau pesanan grosir UMKM</span>
                    </div>
                </label>
                <label class="ob-courier-card">
                    <input type="checkbox" name="couriers[]" value="Instan">
                    <div>
                        <b>Instan / Same Day (Dalam Kota)</b>
                        <span>Pengantaran cepat 2–6 jam khusus makanan segar &amp; oleh-oleh dalam kota</span>
                    </div>
                </label>
            </div>

            <label class="ob-insurance-toggle">
                <input type="checkbox" name="shipping_insurance" value="1" checked>
                <div>
                    <b>Aktifkan Asuransi Pengiriman SIRakyat</b>
                    <span>Melindungi paket dari risiko rusak atau hilang selama perjalanan kurir.</span>
                </div>
            </label>

            <div class="ob-actions">
                <button type="button" class="sp-btn sp-btn--outline" data-next-step="2">&larr; Kembali</button>
                <button type="button" class="sp-btn sp-btn--primary" data-next-step="4">Lanjut ke Upload Produk &rarr;</button>
            </div>
        </section>

        <!-- TAHAP 4: Upload Produk Pertama -->
        <section class="ob-pane" data-step="4" hidden>
            <div class="ob-pane__head">
                <span class="ob-step-tag">TAHAP 4 DARI 4</span>
                <h2>Upload Produk Pertama Anda</h2>
                <p>Tambahkan produk unggulan pertama agar etalase toko langsung tampil dan bisa dibeli pelanggan.</p>
            </div>

            <div class="ob-upload-box">
                <label for="product_image">
                    <b>Foto Produk Pertama</b>
                    <span>Unggah foto terbaik produk Anda (JPG/PNG/WEBP maks. 3 MB)</span>
                    <input type="file" id="product_image" name="product_image" accept="image/*" data-preview="prev-prod">
                </label>
                <img id="prev-prod" class="ob-preview" alt="Preview Produk" hidden>
            </div>

            <div class="sp-grid-2">
                <div class="sp-field">
                    <label for="product_name">Nama Produk *</label>
                    <input type="text" id="product_name" name="product_name" placeholder="Contoh: Keripik Pisang Cokelat 250 g" required>
                </div>
                <div class="sp-field">
                    <label for="product_category_id">Kategori Barang *</label>
                    <select id="product_category_id" name="product_category_id" required>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= (int) $c['id'] ?>"><?= e($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="sp-grid-3">
                <div class="sp-field">
                    <label for="product_price">Harga Jual (Rp) *</label>
                    <input type="number" id="product_price" name="product_price" min="1000" placeholder="45000" required>
                </div>
                <div class="sp-field">
                    <label for="product_stock">Jumlah Stok *</label>
                    <input type="number" id="product_stock" name="product_stock" min="1" value="20" required>
                </div>
                <div class="sp-field">
                    <label for="product_weight">Berat Paket (gram) *</label>
                    <input type="number" id="product_weight" name="product_weight" min="50" value="300" required>
                </div>
            </div>

            <div class="sp-field">
                <label for="product_description">Deskripsi Produk</label>
                <textarea id="product_description" name="product_description" rows="3" placeholder="Jelaskan bahan, ukuran, keunggulan, dan cara penyimpanan produk Anda..."></textarea>
            </div>

            <div class="ob-bank-tip">
                <b>Catatan Setelah Toko Aktif:</b> Masuk ke menu <b>Saldo &amp; Rekening</b> di Seller Panel untuk mendaftarkan nomor rekening bank atas nama yang sama dengan KTP agar hasil penjualan dapat dicairkan.
            </div>

            <div class="ob-actions">
                <button type="button" class="sp-btn sp-btn--outline" data-next-step="3">&larr; Kembali</button>
                <button type="submit" class="sp-btn sp-btn--primary sp-btn--lg">Selesaikan &amp; Aktifkan Toko</button>
            </div>
        </section>
    </form>
</main>

<script>
(function () {
    var panes = document.querySelectorAll('.ob-pane');
    var steps = document.querySelectorAll('.ob-step');

    function showStep(n) {
        panes.forEach(function (p) { p.hidden = (+p.dataset.step) !== n; });
        steps.forEach(function (s) {
            var idx = +s.dataset.gotoStep;
            s.classList.toggle('is-active', idx === n);
            s.classList.toggle('is-done', idx < n);
        });
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    document.querySelectorAll('[data-next-step]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var next = +btn.getAttribute('data-next-step');
            var curPane = btn.closest('.ob-pane');
            // Validasi input wajib di tahap saat ini saat maju
            if (curPane && next > (+curPane.dataset.step)) {
                var reqs = curPane.querySelectorAll('[required]');
                for (var i = 0; i < reqs.length; i++) {
                    if (!reqs[i].value.trim()) {
                        reqs[i].focus();
                        reqs[i].reportValidity();
                        return;
                    }
                }
            }
            showStep(next);
        });
    });

    steps.forEach(function (s) {
        s.addEventListener('click', function () { showStep(+s.dataset.gotoStep); });
    });

    // Preview semua foto unggahan (KTP, Selfie, Logo, Produk)
    document.querySelectorAll('input[type="file"][data-preview]').forEach(function (inp) {
        inp.addEventListener('change', function () {
            var img = document.getElementById(inp.getAttribute('data-preview'));
            var f = inp.files && inp.files[0];
            if (!img || !f) return;
            var r = new FileReader();
            r.onload = function (ev) { img.src = ev.target.result; img.hidden = false; };
            r.readAsDataURL(f);
        });
    });
})();
</script>
</body>
</html>
