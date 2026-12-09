<?php
require BASE_PATH . '/views/layouts/sidebar_panel.php';
$csrf = Session::csrfToken();
$balance = (float) ($store['balance'] ?? 0);
$hasBank = !empty($store['bank_name']) && !empty($store['bank_account_number']);
?>

<div class="sp-page-head">
    <div>
        <h1>Saldo Penjual &amp; Rekening Bank</h1>
        <p>Kelola saldo penghasilan toko, daftarkan rekening pencairan sesuai KTP, dan cairkan dana dengan aman.</p>
    </div>
</div>

<!-- Kartu Utama Saldo Penjual -->
<section class="sp-saldo-hero">
    <div>
        <span class="sp-saldo-hero__label">SALDO AKTIF YANG TERSIMPAN</span>
        <div class="sp-saldo-hero__amount"><?= rupiah($balance) ?></div>
        <p>
            <?php if ($hasBank): ?>
                Rekening pencairan aktif: <b><?= e($store['bank_name']) ?> &mdash; <?= e($store['bank_account_number']) ?></b> (a.n. <?= e($store['bank_account_holder']) ?>)
            <?php else: ?>
                Belum ada rekening bank terdaftar. Daftarkan rekening atas nama yang sama dengan KTP agar dana penjualan dapat dicairkan.
            <?php endif; ?>
        </p>
    </div>
    <div class="sp-saldo-hero__stat">
        <span>Total Omzet Pesanan</span>
        <b><?= rupiah($stats['revenue']) ?></b>
    </div>
</section>

<div class="sp-saldo-grid">
    <!-- 1. Form Rekening Bank Pencairan -->
    <section class="sp-card sp-box">
        <div class="sp-box__head">
            <h2>Rekening Bank Pencairan</h2>
            <span class="sp-pill <?= $hasBank ? 'is-green' : 'is-warn' ?>"><?= $hasBank ? 'Terdaftar' : 'Belum Diatur' ?></span>
        </div>
        <form method="post" action="<?= BASE_URL ?>/penjual/simpanRekening">
            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
            <div class="sp-field">
                <label for="bank_name">Nama Bank / E-Wallet</label>
                <select id="bank_name" name="bank_name" required>
                    <?php foreach (['Bank BCA', 'Bank BRI', 'Bank Mandiri', 'Bank BNI', 'Bank BSI', 'SeaBank', 'GoPay / OVO / DANA'] as $bk): ?>
                        <option value="<?= e($bk) ?>" <?= ($store['bank_name'] ?? '') === $bk ? 'selected' : '' ?>><?= e($bk) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="sp-field">
                <label for="bank_account_number">Nomor Rekening</label>
                <input type="text" id="bank_account_number" name="bank_account_number"
                       value="<?= e($store['bank_account_number'] ?? '') ?>" placeholder="Contoh: 8291004522" inputmode="numeric" required>
            </div>
            <div class="sp-field">
                <label for="bank_account_holder">Nama Pemilik Rekening (Sesuai KTP)</label>
                <input type="text" id="bank_account_holder" name="bank_account_holder"
                       value="<?= e($store['bank_account_holder'] ?? ($store['ktp_name'] ?? Session::user()['name'])) ?>" required>
            </div>
            <button type="submit" class="sp-btn sp-btn--primary" style="width:100%">Simpan Rekening Bank</button>
        </form>
    </section>

    <!-- 2. Form Tarik Dana & Ketentuan Pencairan -->
    <div style="display:flex;flex-direction:column;gap:16px">
        <section class="sp-card sp-box">
            <div class="sp-box__head">
                <h2>Tarik Dana ke Rekening</h2>
            </div>
            <form method="post" action="<?= BASE_URL ?>/penjual/tarikSaldo">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <div class="sp-field">
                    <label for="withdraw_amount">Nominal Pencairan (Rp)</label>
                    <input type="number" id="withdraw_amount" name="withdraw_amount" min="10000" max="<?= (int) $balance ?>" placeholder="Minimal Rp10.000" required>
                </div>
                <button type="submit" class="sp-btn sp-btn--primary" style="width:100%" <?= (!$hasBank || $balance < 10000) ? 'disabled' : '' ?>>
                    <?= !$hasBank ? 'Daftarkan Rekening Dulu' : 'Cairkan Saldo Sekarang' ?>
                </button>
            </form>
        </section>

        <section class="sp-card sp-box sp-info-box">
            <div class="sp-box__head" style="margin-bottom:8px">
                <h2>Ketentuan Pencairan Dana</h2>
            </div>
            <ul class="sp-bullet-list">
                <li>Dana hasil penjualan otomatis masuk ke saldo setelah pesanan berstatus <b>Selesai</b>.</li>
                <li>Minimal pencairan dana sebesar <b>Rp10.000</b> tanpa biaya admin untuk bank utama.</li>
                <li>Nama pemilik rekening bank wajib sesuai dengan identitas e-KTP mitra penjual.</li>
            </ul>
        </section>
    </div>
</div>

<!-- Riwayat Mutasi & Penarikan Saldo -->
<section class="sp-card sp-table-card" style="margin-top:4px">
    <div class="sp-box__head" style="padding:18px 20px 10px">
        <h2>Riwayat Mutasi &amp; Pencairan Saldo</h2>
    </div>
    <div class="sp-table-wrap">
        <table class="sp-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Tujuan / Rekening</th>
                    <th>Catatan</th>
                    <th>Nominal</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($history): ?>
                    <?php foreach ($history as $h): ?>
                        <tr>
                            <td><?= e(date('d M Y, H:i', strtotime($h['created_at']))) ?></td>
                            <td>
                                <span class="sp-pill <?= $h['type'] === 'withdraw' ? 'is-amber' : 'is-green' ?>">
                                    <?= $h['type'] === 'withdraw' ? 'Pencairan' : 'Dana Masuk' ?>
                                </span>
                            </td>
                            <td><?= e($h['bank_info'] ?: '-') ?></td>
                            <td><?= e($h['note'] ?: '-') ?></td>
                            <td><b><?= $h['type'] === 'withdraw' ? '-' : '+' ?><?= rupiah($h['amount']) ?></b></td>
                            <td><span class="sp-pill is-green">Berhasil</span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="sp-empty">Belum ada riwayat mutasi atau penarikan saldo.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require BASE_PATH . '/views/layouts/sidebar_panel_close.php'; ?>
