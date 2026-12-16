<?php require BASE_PATH . '/views/layouts/admin_panel.php'; ?>

<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Kelola Pengguna</h1>
    <p class="adm-page-sub">Kelola akun pembeli, penjual UMKM, hak akses role, dan status aktivasi akun.</p>
  </div>
  <div class="adm-breadcrumb">Manajemen &rsaquo; <strong>Kelola Pengguna</strong></div>
</div>

<div class="adm-card">
  <form class="adm-filter-bar" method="GET" action="<?= BASE_URL ?>/admin/pengguna">
    <input type="text" name="q" class="adm-input" placeholder="Cari nama, email, atau nomor HP..." value="<?= e($q) ?>" style="min-width:240px;flex:1;">
    <select name="role" class="adm-select">
      <option value="">Semua Role</option>
      <option value="buyer" <?= $role === 'buyer' ? 'selected' : '' ?>>Pembeli</option>
      <option value="seller" <?= $role === 'seller' ? 'selected' : '' ?>>Penjual UMKM</option>
      <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>Admin</option>
    </select>
    <select name="status" class="adm-select">
      <option value="">Semua Status</option>
      <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Aktif</option>
      <option value="suspended" <?= $status === 'suspended' ? 'selected' : '' ?>>Diblokir</option>
    </select>
    <button type="submit" class="adm-btn adm-btn-primary">Filter</button>
    <a href="<?= BASE_URL ?>/admin/pengguna" class="adm-btn adm-btn-outline">Reset</a>
  </form>

  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead>
        <tr>
          <th>Pengguna</th>
          <th>Kontak</th>
          <th>Role</th>
          <th>Aktivitas</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
      <?php if (empty($users)): ?>
        <tr><td colspan="6" class="adm-empty">Tidak ada data pengguna yang cocok.</td></tr>
      <?php else: foreach ($users as $u): ?>
        <tr>
          <td>
            <div style="font-weight:700;"><?= e($u['name']) ?></div>
            <div style="font-size:12px;color:var(--adm-muted);">Bergabung <?= date('d M Y', strtotime($u['created_at'])) ?></div>
          </td>
          <td>
            <div><?= e($u['email']) ?></div>
            <div style="font-size:12px;color:var(--adm-muted);"><?= e($u['phone'] ?: '-') ?></div>
          </td>
          <td>
            <?php if ($u['id'] !== Session::userId()): ?>
              <form method="POST" action="<?= BASE_URL ?>/admin/updateUserRole" style="display:inline-flex;gap:6px;align-items:center;">
                <input type="hidden" name="_csrf" value="<?= e(Session::csrfToken()) ?>">
                <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                <select name="role" class="adm-select" style="padding:5px 8px;font-size:12px;" onchange="this.form.submit()">
                  <option value="buyer" <?= $u['role']==='buyer'?'selected':'' ?>>Pembeli</option>
                  <option value="seller" <?= $u['role']==='seller'?'selected':'' ?>>Penjual</option>
                  <option value="admin" <?= $u['role']==='admin'?'selected':'' ?>>Admin</option>
                </select>
              </form>
            <?php else: ?>
              <span class="adm-badge purple">Super Admin (Anda)</span>
            <?php endif; ?>
          </td>
          <td>
            <div style="font-size:12.5px;"><?= (int)$u['order_count'] ?> pesanan</div>
            <?php if ((int)$u['store_count'] > 0): ?>
              <span class="adm-badge blue">Punya Toko</span>
            <?php endif; ?>
          </td>
          <td>
            <span class="adm-badge <?= $u['status'] === 'active' ? 'green' : 'red' ?>">
              <?= $u['status'] === 'active' ? 'Aktif' : 'Diblokir' ?>
            </span>
          </td>
          <td>
            <?php if ($u['role'] !== 'admin'): ?>
              <div class="adm-actions">
                <form method="POST" action="<?= BASE_URL ?>/admin/updateUserStatus">
                  <input type="hidden" name="_csrf" value="<?= e(Session::csrfToken()) ?>">
                  <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                  <input type="hidden" name="status" value="<?= $u['status'] === 'active' ? 'suspended' : 'active' ?>">
                  <button type="submit" class="adm-btn adm-btn-sm <?= $u['status'] === 'active' ? 'adm-btn-warn' : 'adm-btn-success' ?>">
                    <?= $u['status'] === 'active' ? 'Blokir' : 'Aktifkan' ?>
                  </button>
                </form>
                <form method="POST" action="<?= BASE_URL ?>/admin/hapusUser" onsubmit="return confirm('Hapus akun pengguna ini secara permanen?');">
                  <input type="hidden" name="_csrf" value="<?= e(Session::csrfToken()) ?>">
                  <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                  <button type="submit" class="adm-btn adm-btn-sm adm-btn-danger">Hapus</button>
                </form>
              </div>
            <?php else: ?>
              <span style="font-size:12px;color:var(--adm-muted);">Terproteksi</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require BASE_PATH . '/views/layouts/admin_panel_close.php'; ?>
