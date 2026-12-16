<?php require BASE_PATH . '/views/layouts/admin_panel.php'; ?>

<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Pengaturan Sistem &amp; Log Aktivitas</h1>
    <p class="adm-page-sub">Kelola komisi marketplace, notifikasi sistem, profil Super Admin, serta riwayat audit log.</p>
  </div>
  <div class="adm-breadcrumb">Pengaturan &rsaquo; <strong>Sistem &amp; Log</strong></div>
</div>

<div class="adm-grid-equal">
  <!-- Pengaturan Komisi & Website -->
  <div class="adm-card">
    <div class="adm-card-head"><h2 class="adm-card-title">Komisi, Website &amp; Notifikasi</h2></div>
    <form method="POST" action="<?= BASE_URL ?>/admin/simpanPengaturan">
      <input type="hidden" name="_csrf" value="<?= e(Session::csrfToken()) ?>">
      <div class="adm-form-group">
        <label>Nama Marketplace</label>
        <input type="text" name="site_name" class="adm-input" value="<?= e($settings['site_name'] ?? 'SIRakyat Marketplace') ?>">
      </div>
      <div class="adm-form-row">
        <div class="adm-form-group">
          <label>Komisi Marketplace (%)</label>
          <input type="number" step="0.5" min="0" max="50" name="commission_percent" class="adm-input" value="<?= e($settings['commission_percent'] ?? '5') ?>">
        </div>
        <div class="adm-form-group">
          <label>Telepon CS</label>
          <input type="text" name="contact_phone" class="adm-input" value="<?= e($settings['contact_phone'] ?? '0811-2200-3344') ?>">
        </div>
      </div>
      <div class="adm-form-group">
        <label>Email Support</label>
        <input type="email" name="contact_email" class="adm-input" value="<?= e($settings['contact_email'] ?? 'support@sirakyat.id') ?>">
      </div>
      <div class="adm-form-group" style="display:grid;gap:8px;padding:12px;background:#f7faf9;border-radius:10px;">
        <label style="margin:0;display:flex;align-items:center;gap:8px;cursor:pointer;">
          <input type="checkbox" name="notif_new_order" value="1" <?= ($settings['notif_new_order'] ?? '1') === '1' ? 'checked' : '' ?>> Notifikasi pesanan baru masuk
        </label>
        <label style="margin:0;display:flex;align-items:center;gap:8px;cursor:pointer;">
          <input type="checkbox" name="notif_new_store" value="1" <?= ($settings['notif_new_store'] ?? '1') === '1' ? 'checked' : '' ?>> Notifikasi pengajuan toko UMKM baru
        </label>
        <label style="margin:0;display:flex;align-items:center;gap:8px;cursor:pointer;">
          <input type="checkbox" name="notif_report" value="1" <?= ($settings['notif_report'] ?? '1') === '1' ? 'checked' : '' ?>> Notifikasi laporan produk bermasalah
        </label>
      </div>
      <button type="submit" class="adm-btn adm-btn-primary">Simpan Pengaturan</button>
    </form>
  </div>

  <!-- Profil & Keamanan Admin -->
  <div class="adm-card">
    <div class="adm-card-head"><h2 class="adm-card-title">Profil &amp; Keamanan Admin</h2></div>
    <form method="POST" action="<?= BASE_URL ?>/admin/updateProfilAdmin" style="margin-bottom:20px;">
      <input type="hidden" name="_csrf" value="<?= e(Session::csrfToken()) ?>">
      <div class="adm-form-group">
        <label>Nama Lengkap Admin</label>
        <input type="text" name="name" class="adm-input" required value="<?= e($profile['name'] ?? '') ?>">
      </div>
      <div class="adm-form-row">
        <div class="adm-form-group">
          <label>Email Admin</label>
          <input type="email" name="email" class="adm-input" required value="<?= e($profile['email'] ?? '') ?>">
        </div>
        <div class="adm-form-group">
          <label>Nomor HP</label>
          <input type="text" name="phone" class="adm-input" value="<?= e($profile['phone'] ?? '') ?>">
        </div>
      </div>
      <button type="submit" class="adm-btn adm-btn-primary">Perbarui Profil</button>
    </form>

    <hr style="border:none;border-top:1px solid var(--adm-border);margin:16px 0;">
    <form method="POST" action="<?= BASE_URL ?>/admin/gantiPasswordAdmin">
      <input type="hidden" name="_csrf" value="<?= e(Session::csrfToken()) ?>">
      <div class="adm-form-row">
        <div class="adm-form-group">
          <label>Password Baru</label>
          <input type="password" name="new_password" class="adm-input" minlength="6" required placeholder="Min. 6 karakter">
        </div>
        <div class="adm-form-group">
          <label>Konfirmasi Password</label>
          <input type="password" name="confirm_password" class="adm-input" minlength="6" required placeholder="Ulangi password">
        </div>
      </div>
      <button type="submit" class="adm-btn adm-btn-outline">Ubah Password Admin</button>
    </form>
  </div>
</div>

<!-- Audit Logs -->
<div class="adm-card" id="logs">
  <div class="adm-card-head">
    <h2 class="adm-card-title">Log Aktivitas Sistem (Audit Logs)</h2>
  </div>
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead>
        <tr>
          <th>Waktu</th>
          <th>Pengguna</th>
          <th>Aksi</th>
          <th>Deskripsi</th>
        </tr>
      </thead>
      <tbody>
      <?php if (empty($logs)): ?>
        <tr><td colspan="4" class="adm-empty">Belum ada log aktivitas.</td></tr>
      <?php else: foreach ($logs as $lg): ?>
        <tr>
          <td style="white-space:nowrap;font-size:12.5px;"><?= date('d M Y, H:i', strtotime($lg['created_at'])) ?></td>
          <td><strong><?= e($lg['user_name'] ?? 'Sistem') ?></strong> <span class="adm-badge gray"><?= e($lg['user_role'] ?? '-') ?></span></td>
          <td><code><?= e($lg['action']) ?></code></td>
          <td><?= e($lg['description']) ?></td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require BASE_PATH . '/views/layouts/admin_panel_close.php'; ?>
