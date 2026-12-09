<?php
require BASE_PATH . '/views/layouts/sidebar_panel.php';
$csrf = Session::csrfToken();
$activeCouriers = array_filter(array_map('trim', explode(',', (string) ($store['shipping_couriers'] ?? 'Reguler,Hemat'))));
?>

<div class="sp-page-head">
    <div>
        <h1>Toko Saya &amp; Pengaturan Pengiriman</h1>
        <p>Kelola identitas toko, status verifikasi KTP/NIB, alamat penjemputan, dan ekspedisi pengiriman.</p>
    </div>
</div>

<!-- Kartu Status Verifikasi Penjual -->
<section class="sp-card sp-verify-banner">
    <div class="sp-verify-banner__left">
        <span class="sp-verify-icon">&#10003;</span>
        <div>
            <b>Status Toko: Terverifikasi &amp; Aktif (<?= e(ucfirst($store['status'] ?? 'approved')) ?>)</b>
            <span>
                Tipe: <b><?= ($store['seller_type'] ?? 'individu') === 'badan_usaha' ? 'Badan Usaha' : 'Individu' ?></b>
                <?php if (!empty($store['ktp_nik'])): ?> &bull; NIK: <?= e(substr($store['ktp_nik'], 0, 6) . '******' . substr($store['ktp_nik'], -4)) ?><?php endif; ?>
                <?php if (!empty($store['nib_number'])): ?> &bull; NIB: <?= e($store['nib_number']) ?><?php endif; ?>
            </span>
        </div>
    </div>
    <a href="<?= BASE_URL ?>/penjual/saldo" class="sp-btn sp-btn--outline">Atur Rekening Bank</a>
</section>

<form method="post" action="<?= BASE_URL ?>/penjual/updateProfil" enctype="multipart/form-data" class="sp-card sp-box">
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

    <div class="sp-box__head">
        <h2>Informasi Dasar &amp; Alamat Penjemputan</h2>
    </div>

    <div class="sp-grid-2">
        <div class="sp-field">
            <label for="st_name">Nama Toko *</label>
            <input type="text" id="st_name" name="store_name" value="<?= e($store['store_name']) ?>" required>
        </div>
        <div class="sp-field">
            <label for="st_city">Kota Asal UMKM *</label>
            <input type="text" id="st_city" name="city" value="<?= e($store['city'] ?? '') ?>" required>
        </div>
    </div>

    <div class="sp-grid-2">
        <div class="sp-field">
            <label for="st_email">Email Toko</label>
            <input type="email" id="st_email" name="contact_email" value="<?= e($store['contact_email'] ?? Session::user()['email']) ?>">
        </div>
        <div class="sp-field">
            <label for="st_phone">Nomor Telepon / WhatsApp Toko</label>
            <input type="text" id="st_phone" name="contact_phone" value="<?= e($store['contact_phone'] ?? '') ?>" placeholder="0812xxxxxxxx">
        </div>
    </div>

    <div class="sp-field">
        <label for="st_addr">Alamat Penjemputan / Gudang Pengiriman</label>
        <textarea id="st_addr" name="pickup_address" rows="2"><?= e($store['pickup_address'] ?? '') ?></textarea>
    </div>

    <div class="sp-field">
        <label for="st_desc">Deskripsi Toko</label>
        <textarea id="st_desc" name="description" rows="3"><?= e($store['description'] ?? '') ?></textarea>
    </div>

    <div class="sp-field">
        <label for="st_logo">Ganti Logo Toko (JPG/PNG/WEBP)</label>
        <input type="file" id="st_logo" name="logo" accept="image/*">
    </div>

    <div class="sp-box__head" style="margin-top:14px">
        <h2>Pengaturan Jasa Pengiriman</h2>
    </div>

    <div class="ob-courier-list">
        <?php foreach (['Reguler' => 'Reguler (2–4 Hari · Gratis Ongkir UMKM)', 'Hemat' => 'Hemat / Ekonomis (3–6 Hari)', 'Kargo' => 'Kargo (Paket Besar >= 5 kg)', 'Instan' => 'Instan / Same Day (Dalam Kota)'] as $val => $lbl): ?>
            <label class="ob-courier-card">
                <input type="checkbox" name="couriers[]" value="<?= e($val) ?>" <?= in_array($val, $activeCouriers, true) ? 'checked' : '' ?>>
                <div><b><?= e($val) ?></b><span><?= e($lbl) ?></span></div>
            </label>
        <?php endforeach; ?>
    </div>

    <label class="ob-insurance-toggle" style="margin-top:12px">
        <input type="checkbox" name="shipping_insurance" value="1" <?= !empty($store['shipping_insurance']) ? 'checked' : '' ?>>
        <div>
            <b>Asuransi Pengiriman Aktif</b>
            <span>Lindungi pesanan toko Anda dari risiko kerusakan atau kehilangan kurir.</span>
        </div>
    </label>

    <div style="display:flex;justify-content:flex-end;margin-top:18px">
        <button type="submit" class="sp-btn sp-btn--primary">Simpan Perubahan Toko</button>
    </div>
</form>

<?php require BASE_PATH . '/views/layouts/sidebar_panel_close.php'; ?>
