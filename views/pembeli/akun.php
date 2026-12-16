<?php
require BASE_PATH . '/views/layouts/header.php';
$csrf = Session::csrfToken();
$avatarUrl = !empty($user['avatar'])
    ? BASE_URL . '/public/img/avatar/' . rawurlencode($user['avatar'])
    : '';
$roleBadge = [
    'admin'  => 'Super Admin',
    'seller' => 'Mitra Penjual UMKM',
    'buyer'  => 'Anggota SIRakyat',
][$user['role'] ?? 'buyer'] ?? 'Anggota SIRakyat';
?>
<main class="container page account-page">
    <nav class="breadcrumb">
        <a href="<?= BASE_URL ?>/">Beranda</a> / <span>Akun Saya</span>
    </nav>

    <!-- Banner Kartu Profil Utama Modern (Cover Motif Nusantara + Kartu Putih Bersih) -->
    <section class="card account-hero-v2">
        <div class="account-hero-v2__cover" aria-hidden="true">
            <svg class="account-hero-v2__pattern" viewBox="0 0 800 120" preserveAspectRatio="none">
                <defs>
                    <pattern id="srKawung" width="44" height="44" patternUnits="userSpaceOnUse">
                        <circle cx="22" cy="10" r="7" fill="none" stroke="#FFFFFF" stroke-opacity=".14" stroke-width="1.3"/>
                        <circle cx="22" cy="34" r="7" fill="none" stroke="#FFFFFF" stroke-opacity=".14" stroke-width="1.3"/>
                        <circle cx="10" cy="22" r="7" fill="none" stroke="#FFFFFF" stroke-opacity=".14" stroke-width="1.3"/>
                        <circle cx="34" cy="22" r="7" fill="none" stroke="#FFFFFF" stroke-opacity=".14" stroke-width="1.3"/>
                        <circle cx="22" cy="22" r="2.2" fill="#F7DC88" fill-opacity=".35"/>
                    </pattern>
                </defs>
                <rect width="800" height="120" fill="url(#srKawung)"/>
                <circle cx="710" cy="18" r="95" fill="#F7DC88" fill-opacity=".14"/>
                <circle cx="620" cy="115" r="70" fill="#FFFFFF" fill-opacity=".08"/>
            </svg>
            <span class="account-hero-v2__watermark">SIRakyat Member</span>
        </div>

        <div class="account-hero-v2__body">
            <div class="account-hero-v2__profile">
                <label for="avatar-file" class="account-avatar account-avatar--v2" title="Ganti foto profil">
                    <?php if ($avatarUrl !== ''): ?>
                        <img src="<?= e($avatarUrl) ?>" alt="Foto Profil" id="avatar-preview-img"
                             onerror="this.style.display='none';document.getElementById('avatar-initial').style.display='flex';">
                        <span class="account-avatar__initial" id="avatar-initial" style="display:none"><?= e(strtoupper(substr($user['name'], 0, 1))) ?></span>
                    <?php else: ?>
                        <img src="" alt="Foto Profil" id="avatar-preview-img" style="display:none">
                        <span class="account-avatar__initial" id="avatar-initial"><?= e(strtoupper(substr($user['name'], 0, 1))) ?></span>
                    <?php endif; ?>
                    <span class="account-avatar__cam" aria-hidden="true">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                    </span>
                </label>
                <div class="account-hero-v2__meta">
                    <div class="account-hero-v2__title-row">
                        <h1><?= e($user['name']) ?></h1>
                        <span class="account-role-chip"><?= e($roleBadge) ?></span>
                    </div>
                    <p><?= e($user['email']) ?><?= !empty($user['phone']) ? ' &bull; ' . e($user['phone']) : '' ?></p>
                </div>
            </div>

            <div class="account-stats-v2">
                <a href="<?= BASE_URL ?>/pembeli/riwayat" class="account-stat-v2">
                    <span class="account-stat-v2__ic">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    </span>
                    <div><b><?= (int) $orderCount ?></b><span>Transaksi</span></div>
                </a>
                <a href="<?= BASE_URL ?>/pembeli/favorit" class="account-stat-v2">
                    <span class="account-stat-v2__ic">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                    </span>
                    <div><b><?= (int) $wishCount ?></b><span>Favorit</span></div>
                </a>
                <a href="<?= BASE_URL ?>/pembeli/keranjang" class="account-stat-v2">
                    <span class="account-stat-v2__ic">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>
                    </span>
                    <div><b><?= (int) $cartCount ?></b><span>Keranjang</span></div>
                </a>
            </div>
        </div>
    </section>

    <div class="account-layout">
        <!-- Menu Pintasan Kiri -->
        <aside class="account-nav card">
            <div class="account-nav__group">Menu Akun</div>
            <a href="#profil-form" class="account-nav__item is-active">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                <span>Edit Profil &amp; Foto</span>
            </a>
            <a href="#alamat-section" class="account-nav__item">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <span>Alamat Pengiriman</span>
            </a>
            <a href="#keamanan-section" class="account-nav__item">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                <span>Pengaturan &amp; Keamanan</span>
            </a>

            <div class="account-nav__group">Aktivitas Belanja</div>
            <a href="<?= BASE_URL ?>/pembeli/riwayat" class="account-nav__item">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                <span>Transaksi &amp; Pesanan Saya</span>
            </a>
            <a href="<?= BASE_URL ?>/pembeli/favorit" class="account-nav__item">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                <span>Produk Favorit</span>
            </a>
            <a href="<?= BASE_URL ?>/penjual" class="account-nav__item">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                <span><?= ($user['role'] ?? '') === 'seller' ? 'Dashboard Toko Saya' : 'Buka Toko UMKM Gratis' ?></span>
            </a>

            <a href="<?= BASE_URL ?>/auth/logout" class="account-nav__item account-nav__logout">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                <span>Keluar (Logout)</span>
            </a>
        </aside>

        <!-- Konten Kanan: Form Edit Profil, Alamat, dan Pengaturan -->
        <div class="account-content">
            <!-- Kartu Edit Profil & Alamat -->
            <section class="card account-card" id="profil-form">
                <div class="account-card__head">
                    <h2>Edit Profil &amp; Alamat</h2>
                    <p>Perbarui foto profil, nama lengkap, nomor HP, dan alamat pengiriman utama Anda.</p>
                </div>

                <form method="post" action="<?= BASE_URL ?>/pembeli/updateProfil" enctype="multipart/form-data" class="account-form">
                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

                    <div class="avatar-upload-bar">
                        <div class="avatar-upload-bar__info">
                            <b>Foto Profil</b>
                            <span>Format JPG, PNG, atau WEBP (maks. 2 MB). Klik tombol untuk mengganti foto.</span>
                        </div>
                        <label for="avatar-file" class="btn btn--outline avatar-upload-btn">Pilih Foto</label>
                        <input type="file" id="avatar-file" name="avatar" accept="image/jpeg,image/png,image/webp" hidden>
                    </div>

                    <div class="form-grid-2">
                        <div class="field">
                            <label for="acc-name">Nama Lengkap</label>
                            <input type="text" id="acc-name" name="name" value="<?= e($user['name']) ?>" required>
                        </div>
                        <div class="field">
                            <label for="acc-email">Email Akun</label>
                            <input type="email" id="acc-email" name="email" value="<?= e($user['email']) ?>" required>
                        </div>
                    </div>

                    <div class="field">
                        <label for="acc-phone">Nomor HP / WhatsApp</label>
                        <input type="text" id="acc-phone" name="phone" value="<?= e($user['phone'] ?? '') ?>" placeholder="Contoh: 081234567890">
                    </div>

                    <div class="field" id="alamat-section">
                        <label for="acc-address">Alamat Lengkap Pengiriman</label>
                        <textarea id="acc-address" name="address" rows="3" placeholder="Nama jalan, nomor rumah, RT/RW, kecamatan, kota, dan kode pos..."><?= e($user['address'] ?? '') ?></textarea>
                    </div>

                    <div class="account-form__foot">
                        <button type="submit" class="btn btn--primary">Simpan Perubahan Profil</button>
                    </div>
                </form>
            </section>

            <!-- Kartu Pengaturan Keamanan & Preferensi -->
            <section class="card account-card" id="keamanan-section">
                <div class="account-card__head">
                    <h2>Pengaturan Keamanan &amp; Password</h2>
                    <p>Ganti password secara berkala untuk menjaga keamanan akun SIRakyat Anda.</p>
                </div>

                <form method="post" action="<?= BASE_URL ?>/pembeli/gantiPassword" class="account-form">
                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                    <div class="field">
                        <label for="cur-pass">Password Saat Ini</label>
                        <input type="password" id="cur-pass" name="current_password" placeholder="Masukkan password lama" required>
                    </div>
                    <div class="form-grid-2">
                        <div class="field">
                            <label for="new-pass">Password Baru (min. 6 karakter)</label>
                            <input type="password" id="new-pass" name="new_password" placeholder="Password baru" required>
                        </div>
                        <div class="field">
                            <label for="cfm-pass">Konfirmasi Password Baru</label>
                            <input type="password" id="cfm-pass" name="confirm_password" placeholder="Ulangi password baru" required>
                        </div>
                    </div>
                    <div class="account-form__foot">
                        <button type="submit" class="btn btn--outline">Perbarui Password</button>
                    </div>
                </form>

                <div class="pref-list">
                    <div class="pref-row">
                        <div>
                            <b>Notifikasi Promo &amp; Voucher UMKM</b>
                            <span>Dapatkan info diskon dan voucher harian SIRakyat</span>
                        </div>
                        <label class="switch"><input type="checkbox" checked><span></span></label>
                    </div>
                    <div class="pref-row">
                        <div>
                            <b>Notifikasi Status Pesanan</b>
                            <span>Pembaruan otomatis saat pesanan dikemas &amp; dikirim</span>
                        </div>
                        <label class="switch"><input type="checkbox" checked><span></span></label>
                    </div>
                </div>
            </section>
        </div>
    </div>
</main>
<?php require BASE_PATH . '/views/layouts/footer.php'; ?>
