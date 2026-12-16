<?php require BASE_PATH . '/views/layouts/admin_panel.php'; ?>

<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Dashboard Admin</h1>
    <p class="adm-page-sub">Selamat datang kembali, <strong><?= e(Session::user()['name'] ?? 'Super Admin') ?></strong>! Semua metrik diambil langsung dari database SIRakyat Marketplace.</p>
  </div>
  <div class="adm-actions">
    <a href="<?= BASE_URL ?>/admin/laporan" class="adm-btn adm-btn-outline">Laporan Pendapatan</a>
    <a href="<?= BASE_URL ?>/admin/voucher" class="adm-btn adm-btn-primary">+ Buat Voucher</a>
  </div>
</div>

<!-- 8 Kartu KPI Real-Time -->
<div class="adm-kpi-grid">
  <div class="adm-kpi tint-green">
    <div class="adm-kpi-icon green"><?= admin_kpi_svg('users') ?></div>
    <div>
      <div class="adm-kpi-label">Total Pengguna</div>
      <div class="adm-kpi-val"><?= number_format((int)$stats['users'], 0, ',', '.') ?></div>
      <div class="adm-kpi-meta">Aktif di database</div>
    </div>
  </div>

  <div class="adm-kpi tint-blue">
    <div class="adm-kpi-icon blue"><?= admin_kpi_svg('store') ?></div>
    <div>
      <div class="adm-kpi-label">Total Toko UMKM</div>
      <div class="adm-kpi-val"><?= number_format((int)$stats['stores'], 0, ',', '.') ?></div>
      <div class="adm-kpi-meta"><?= number_format((int)$stats['products'], 0, ',', '.') ?> produk tayang</div>
    </div>
  </div>

  <div class="adm-kpi tint-orange">
    <div class="adm-kpi-icon orange"><?= admin_kpi_svg('orders') ?></div>
    <div>
      <div class="adm-kpi-label">Total Pesanan</div>
      <div class="adm-kpi-val"><?= number_format((int)$stats['orders'], 0, ',', '.') ?></div>
      <div class="adm-kpi-meta">Seluruh transaksi</div>
    </div>
  </div>

  <div class="adm-kpi tint-purple">
    <div class="adm-kpi-icon purple"><?= admin_kpi_svg('revenue') ?></div>
    <div>
      <div class="adm-kpi-label">Total Pendapatan</div>
      <div class="adm-kpi-val"><?= rupiah($stats['revenue']) ?></div>
      <div class="adm-kpi-meta">Komisi <?= e($stats['commission_pct']) ?>%: <?= rupiah($stats['commission_total']) ?></div>
    </div>
  </div>

  <div class="adm-kpi tint-teal">
    <div class="adm-kpi-icon teal"><?= admin_kpi_svg('ads') ?></div>
    <div>
      <div class="adm-kpi-label">Total Iklan Aktif</div>
      <div class="adm-kpi-val"><?= (int)$stats['ads_active'] ?></div>
      <div class="adm-kpi-meta"><a href="<?= BASE_URL ?>/admin/iklan">Kelola Ads &rarr;</a></div>
    </div>
  </div>

  <div class="adm-kpi tint-amber">
    <div class="adm-kpi-icon amber"><?= admin_kpi_svg('voucher') ?></div>
    <div>
      <div class="adm-kpi-label">Voucher Aktif</div>
      <div class="adm-kpi-val"><?= (int)$stats['vouchers_active'] ?></div>
      <div class="adm-kpi-meta"><a href="<?= BASE_URL ?>/admin/voucher">Kelola Voucher &rarr;</a></div>
    </div>
  </div>

  <div class="adm-kpi tint-purple">
    <div class="adm-kpi-icon purple"><?= admin_kpi_svg('promo') ?></div>
    <div>
      <div class="adm-kpi-label">Promo &amp; Flash Sale</div>
      <div class="adm-kpi-val"><?= (int)$stats['promos_active'] ?> / <?= (int)$stats['flash_active'] ?></div>
      <div class="adm-kpi-meta"><a href="<?= BASE_URL ?>/admin/flashsale">Kelola Flash Sale &rarr;</a></div>
    </div>
  </div>

  <div class="adm-kpi tint-teal">
    <div class="adm-kpi-icon green"><?= admin_kpi_svg('banner') ?></div>
    <div>
      <div class="adm-kpi-label">Banner Aktif</div>
      <div class="adm-kpi-val"><?= (int)$stats['banners_active'] ?></div>
      <div class="adm-kpi-meta"><a href="<?= BASE_URL ?>/admin/banner">Kelola Banner &rarr;</a></div>
    </div>
  </div>
</div>

<!-- Row 2: Grafik Pendapatan + Pesanan Terbaru -->
<div class="adm-grid-2">
  <div class="adm-card">
    <div class="adm-card-head">
      <h2 class="adm-card-title">Grafik Pendapatan Marketplace (6 Bulan Terakhir)</h2>
      <div style="font-size:12px;color:var(--adm-muted);display:flex;gap:14px;">
        <span><strong style="color:#0f7657;">●</strong> Pendapatan</span>
        <span><strong style="color:#6ee7b7;">●</strong> Jumlah Pesanan</span>
      </div>
    </div>
    <?php
      $maxRev = 1.0;
      foreach ($monthly as $m) { if ($m['revenue'] > $maxRev) $maxRev = $m['revenue']; }
      $W = 560; $H = 210; $padL = 56; $padR = 20; $padT = 18; $padB = 30;
      $plotW = $W - $padL - $padR;
      $plotH = $H - $padT - $padB;
      $cnt = max(1, count($monthly));
      $pts = [];
      foreach ($monthly as $i => $m) {
          $x = $padL + ($cnt > 1 ? ($plotW * $i / ($cnt - 1)) : $plotW / 2);
          $y = $padT + $plotH - ($m['revenue'] / $maxRev * $plotH);
          $pts[] = ['x' => round($x, 1), 'y' => round($y, 1), 'm' => $m];
      }
      $lineD = '';
      foreach ($pts as $idx => $pt) {
          $lineD .= ($idx === 0 ? 'M' : ' L') . $pt['x'] . ',' . $pt['y'];
      }
      $areaD = $lineD . ' L' . end($pts)['x'] . ',' . ($padT + $plotH) . ' L' . $pts[0]['x'] . ',' . ($padT + $plotH) . ' Z';
    ?>
    <div class="adm-chart-box">
      <svg viewBox="0 0 <?= $W ?> <?= $H ?>" style="width:100%;height:auto;display:block;">
        <defs>
          <linearGradient id="revGrad" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#10b981" stop-opacity="0.32"/>
            <stop offset="100%" stop-color="#10b981" stop-opacity="0.02"/>
          </linearGradient>
        </defs>
        <?php for ($g = 0; $g <= 4; $g++):
          $gy = $padT + ($plotH * $g / 4);
          $gv = $maxRev * (1 - $g / 4);
        ?>
          <line x1="<?= $padL ?>" y1="<?= $gy ?>" x2="<?= $W - $padR ?>" y2="<?= $gy ?>" stroke="#eaf0ed" stroke-width="1"/>
          <text x="<?= $padL - 8 ?>" y="<?= $gy + 4 ?>" text-anchor="end" font-size="10.5" fill="#64746e">
            <?= $gv >= 1000000 ? number_format($gv/1000000, 1).'jt' : ($gv >= 1000 ? number_format($gv/1000, 0).'rb' : '0') ?>
          </text>
        <?php endfor; ?>
        <path d="<?= $areaD ?>" fill="url(#revGrad)"/>
        <path d="<?= $lineD ?>" fill="none" stroke="#0f7657" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
        <?php foreach ($pts as $pt): ?>
          <circle cx="<?= $pt['x'] ?>" cy="<?= $pt['y'] ?>" r="4.5" fill="#fff" stroke="#0f7657" stroke-width="2.5">
            <title><?= e($pt['m']['label']) ?>: <?= rupiah($pt['m']['revenue']) ?> (<?= (int)$pt['m']['orders'] ?> pesanan)</title>
          </circle>
          <text x="<?= $pt['x'] ?>" y="<?= $H - 8 ?>" text-anchor="middle" font-size="11" fill="#64746e" font-weight="600"><?= e($pt['m']['label']) ?></text>
        <?php endforeach; ?>
      </svg>
    </div>
  </div>

  <div class="adm-card">
    <div class="adm-card-head">
      <h2 class="adm-card-title">Pesanan Terbaru</h2>
      <a href="<?= BASE_URL ?>/admin/pesanan" class="adm-card-link">Lihat Semua &rarr;</a>
    </div>
    <?php if (empty($orders)): ?>
      <div class="adm-empty">Belum ada pesanan masuk.</div>
    <?php else: ?>
      <?php
        $badgeMap = [
          'pending'    => ['Menunggu', 'amber'],
          'paid'       => ['Dibayar', 'blue'],
          'processing' => ['Diproses', 'blue'],
          'shipped'    => ['Dikirim', 'purple'],
          'completed'  => ['Selesai', 'green'],
          'cancelled'  => ['Dibatalkan', 'red'],
        ];
      ?>
      <?php foreach ($orders as $o):
        $b = $badgeMap[$o['status']] ?? [$o['status'], 'gray'];
      ?>
        <div class="adm-list-row">
          <div style="flex:1;min-width:0;">
            <div style="font-weight:700;font-size:13.5px;"><?= e($o['order_code']) ?></div>
            <div style="font-size:12px;color:var(--adm-muted);"><?= e($o['buyer_name']) ?> &middot; <?= date('d M, H:i', strtotime($o['created_at'])) ?></div>
          </div>
          <span class="adm-badge <?= $b[1] ?>"><?= e($b[0]) ?></span>
          <div style="font-weight:800;font-size:13.5px;white-space:nowrap;"><?= rupiah($o['total_amount']) ?></div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<!-- Row 3: Produk Terlaris, Kategori Populer (Donut), Aktivitas Terbaru -->
<div class="adm-grid-3">
  <div class="adm-card">
    <div class="adm-card-head">
      <h2 class="adm-card-title">Produk Terlaris</h2>
      <a href="<?= BASE_URL ?>/admin/produk" class="adm-card-link">Lihat Semua &rarr;</a>
    </div>
    <?php
      $maxSold = 1;
      foreach ($topProducts as $tp) { if ((int)$tp['sold'] > $maxSold) $maxSold = (int)$tp['sold']; }
    ?>
    <?php foreach ($topProducts as $idx => $tp):
      $pct = max(8, (int)round(((int)$tp['sold'] / $maxSold) * 100));
    ?>
      <div class="adm-list-row">
        <strong style="width:18px;color:var(--adm-muted);"><?= $idx + 1 ?></strong>
        <img class="adm-thumb" src="<?= e(product_image_url($tp)) ?>" alt="" onerror="this.src='<?= e(product_fallback_image($tp['category_slug'] ?? '')) ?>'">
        <div style="flex:1;min-width:0;">
          <div style="font-weight:700;font-size:13px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= e($tp['name']) ?></div>
          <div style="font-size:12px;color:var(--adm-muted);">Terjual <?= (int)$tp['sold'] ?>x &middot; <?= rupiah($tp['price']) ?></div>
          <div class="adm-progress"><span style="width:<?= $pct ?>%"></span></div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="adm-card">
    <div class="adm-card-head">
      <h2 class="adm-card-title">Kategori Populer</h2>
      <a href="<?= BASE_URL ?>/admin/kategori" class="adm-card-link">Kelola &rarr;</a>
    </div>
    <?php
      $colors = ['#0f7657', '#3b82f6', '#f59e0b', '#8b5cf6', '#ec4899'];
      $totCat = 0;
      foreach ($categories as $c) $totCat += (int)$c['total'];
      $totCat = max(1, $totCat);
      $circ = 2 * M_PI * 42;
      $offset = 0;
    ?>
    <div style="display:flex;align-items:center;gap:18px;flex-wrap:wrap;">
      <svg viewBox="0 0 120 120" width="124" height="124" style="flex-shrink:0;">
        <?php foreach ($categories as $i => $c):
          $frac = (int)$c['total'] / $totCat;
          $dash = $frac * $circ;
          $col  = $colors[$i % count($colors)];
        ?>
          <circle cx="60" cy="60" r="42" fill="none" stroke="<?= $col ?>" stroke-width="18"
                  stroke-dasharray="<?= round($dash, 2) ?> <?= round($circ - $dash, 2) ?>"
                  stroke-dashoffset="<?= round(-$offset, 2) ?>"
                  transform="rotate(-90 60 60)"/>
          <?php $offset += $dash; ?>
        <?php endforeach; ?>
        <text x="60" y="64" text-anchor="middle" font-size="14" font-weight="800" fill="#15241e"><?= $totCat ?></text>
      </svg>
      <div style="flex:1;min-width:120px;">
        <?php foreach ($categories as $i => $c):
          $pct = round(((int)$c['total'] / $totCat) * 100, 1);
          $col = $colors[$i % count($colors)];
        ?>
          <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;font-size:13px;">
            <span style="display:flex;align-items:center;gap:7px;">
              <span style="width:9px;height:9px;border-radius:50%;background:<?= $col ?>;display:inline-block;"></span>
              <?= e($c['name']) ?>
            </span>
            <strong><?= $pct ?>%</strong>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <div class="adm-card">
    <div class="adm-card-head">
      <h2 class="adm-card-title">Aktivitas Terbaru</h2>
      <a href="<?= BASE_URL ?>/admin/pengaturan#logs" class="adm-card-link">Log Lengkap &rarr;</a>
    </div>
    <?php if (empty($logs)): ?>
      <div class="adm-empty">Belum ada log aktivitas.</div>
    <?php else: ?>
      <?php foreach ($logs as $lg): ?>
        <div class="adm-list-row">
          <div style="width:8px;height:8px;border-radius:50%;background:#10b981;flex-shrink:0;"></div>
          <div style="flex:1;min-width:0;">
            <div style="font-weight:600;font-size:13px;"><?= e($lg['description'] ?: $lg['action']) ?></div>
            <div style="font-size:11.5px;color:var(--adm-muted);"><?= e($lg['user_name'] ?? 'Sistem') ?> &middot; <?= date('d M Y, H:i', strtotime($lg['created_at'])) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<?php require BASE_PATH . '/views/layouts/admin_panel_close.php'; ?>
