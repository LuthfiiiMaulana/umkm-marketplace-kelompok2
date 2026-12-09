<?php
require BASE_PATH . '/views/layouts/sidebar_panel.php';

$statusMap = [
    'pending'    => ['label' => 'Menunggu Konfirmasi', 'cls' => 'is-warn'],
    'paid'       => ['label' => 'Sudah Dibayar',       'cls' => 'is-blue'],
    'processing' => ['label' => 'Diproses',            'cls' => 'is-blue'],
    'shipped'    => ['label' => 'Dikirim',             'cls' => 'is-amber'],
    'completed'  => ['label' => 'Selesai',             'cls' => 'is-green'],
    'cancelled'  => ['label' => 'Dibatalkan',          'cls' => 'is-red'],
];
$totalCatProd = 0;
foreach ($categories as $c) $totalCatProd += (int) $c['total_prod'];
$catTints = ['#FFF1F2', '#EEF5FF', '#FFF7E6', '#F3ECFF'];
?>

<!-- Banner Selamat Datang (Persis Referensi dengan Nuansa Merah-Krem SIRakyat) -->
<section class="sp-welcome">
    <div class="sp-welcome__text">
        <h1>Selamat datang, <?= e($store['store_name']) ?>!</h1>
        <p>Kelola tokomu dengan mudah dan tingkatkan penjualan produk UMKM lokalmu di SIRakyat Marketplace.</p>
        <div class="sp-welcome__btns">
            <a href="<?= BASE_URL ?>/penjual/produk" class="sp-btn sp-btn--primary">Kelola Produk &rarr;</a>
            <a href="<?= BASE_URL ?>/penjual/saldo" class="sp-btn sp-btn--soft">Saldo: <?= rupiah($store['balance'] ?? 0) ?></a>
        </div>
    </div>
    <div class="sp-welcome__art" aria-hidden="true">
        <svg viewBox="0 0 220 130" width="220" height="130" fill="none">
            <rect x="44" y="54" width="132" height="68" rx="8" fill="#FFFFFF" stroke="#F0C7CA" stroke-width="2"/>
            <path d="M34 54L48 24H172L186 54H34Z" fill="#C81E2B"/>
            <path d="M62 24L54 54H82L88 24H62ZM112 24L110 54H138L134 24H112Z" fill="#FFFFFF" fill-opacity=".88"/>
            <rect x="92" y="78" width="36" height="44" rx="4" fill="#F7DC88"/>
            <rect x="56" y="72" width="26" height="24" rx="4" fill="#FFE8EA"/>
            <rect x="138" y="72" width="26" height="24" rx="4" fill="#FFE8EA"/>
            <rect x="14" y="84" width="26" height="34" rx="6" fill="#E8890C"/>
            <rect x="182" y="88" width="24" height="30" rx="6" fill="#C81E2B"/>
        </svg>
    </div>
</section>

<!-- 4 Kartu KPI dengan Grafik Sparkline SVG -->
<section class="sp-kpi-grid">
    <article class="sp-card sp-kpi">
        <div class="sp-kpi__icon sp-kpi__icon--red">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/></svg>
        </div>
        <div class="sp-kpi__body">
            <span class="sp-kpi__label">Total Penjualan</span>
            <b class="sp-kpi__val"><?= rupiah($stats['revenue']) ?></b>
            <span class="sp-kpi__trend is-up">&uarr; 12.5%</span>
        </div>
        <svg class="sp-spark" viewBox="0 0 80 34" fill="none"><path d="M2 30L16 22L28 26L44 12L58 18L78 4" stroke="#C81E2B" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </article>

    <article class="sp-card sp-kpi">
        <div class="sp-kpi__icon sp-kpi__icon--blue">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
        </div>
        <div class="sp-kpi__body">
            <span class="sp-kpi__label">Total Pesanan</span>
            <b class="sp-kpi__val"><?= number_format($stats['total_orders'], 0, ',', '.') ?></b>
            <span class="sp-kpi__trend is-up">&uarr; 8.3%</span>
        </div>
        <svg class="sp-spark" viewBox="0 0 80 34" fill="none"><path d="M2 28L18 24L32 16L48 20L64 8L78 11" stroke="#2563EB" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </article>

    <article class="sp-card sp-kpi">
        <div class="sp-kpi__icon sp-kpi__icon--amber">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
        </div>
        <div class="sp-kpi__body">
            <span class="sp-kpi__label">Saldo Penjual</span>
            <b class="sp-kpi__val"><?= rupiah($store['balance'] ?? 0) ?></b>
            <a href="<?= BASE_URL ?>/penjual/saldo" class="sp-kpi__link">Atur / Cairkan &rarr;</a>
        </div>
        <svg class="sp-spark" viewBox="0 0 80 34" fill="none"><path d="M2 26L20 18L36 22L52 10L66 14L78 6" stroke="#E08A00" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </article>

    <article class="sp-card sp-kpi">
        <div class="sp-kpi__icon sp-kpi__icon--purple">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
        </div>
        <div class="sp-kpi__body">
            <span class="sp-kpi__label">Rating Toko</span>
            <b class="sp-kpi__val"><?= number_format($stats['avg_rating'], 1) ?> <small>/ 5.0</small></b>
            <span class="sp-kpi__trend is-up">&uarr; 0.1 &bull; <?= (int) $stats['total_products'] ?> Produk</span>
        </div>
        <svg class="sp-spark" viewBox="0 0 80 34" fill="none"><path d="M2 28L18 22L34 25L50 13L64 15L78 5" stroke="#7C3AED" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </article>
</section>

<!-- Baris Tengah: Grafik Penjualan + Pesanan Terbaru -->
<section class="sp-mid-grid">
    <div class="sp-card sp-box">
        <div class="sp-box__head">
            <h2>Grafik Penjualan</h2>
            <select id="sp-chart-range" class="sp-select-sm" aria-label="Rentang grafik">
                <option value="7">7 Hari Terakhir</option>
                <option value="30">30 Hari Terakhir</option>
            </select>
        </div>
        <div class="sp-chart-wrap">
            <svg viewBox="0 0 560 190" class="sp-area-chart" id="sp-area-chart">
                <defs>
                    <linearGradient id="srGrad" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#C81E2B" stop-opacity="0.28"/>
                        <stop offset="100%" stop-color="#C81E2B" stop-opacity="0.01"/>
                    </linearGradient>
                </defs>
                <g stroke="#EFEFEF" stroke-width="1">
                    <line x1="40" y1="25" x2="545" y2="25"/>
                    <line x1="40" y1="68" x2="545" y2="68"/>
                    <line x1="40" y1="112" x2="545" y2="112"/>
                    <line x1="40" y1="155" x2="545" y2="155"/>
                </g>
                <g fill="#8A92A6" font-size="11" font-weight="600">
                    <text x="6" y="29">3 jt</text>
                    <text x="6" y="72">2 jt</text>
                    <text x="6" y="116">1 jt</text>
                    <text x="6" y="159">0 jt</text>
                </g>
                <path id="sp-chart-area" d="M55 112 C110 80, 145 72, 195 62 C250 52, 290 96, 345 92 C400 88, 445 55, 530 40 L530 155 L55 155 Z" fill="url(#srGrad)"/>
                <path id="sp-chart-line" d="M55 112 C110 80, 145 72, 195 62 C250 52, 290 96, 345 92 C400 88, 445 55, 530 40" fill="none" stroke="#C81E2B" stroke-width="3" stroke-linecap="round"/>
                <g fill="#FFFFFF" stroke="#C81E2B" stroke-width="2.5">
                    <circle cx="55" cy="112" r="4.5"/><circle cx="135" cy="76" r="4.5"/><circle cx="215" cy="61" r="4.5"/>
                    <circle cx="295" cy="84" r="4.5"/><circle cx="375" cy="88" r="4.5"/><circle cx="455" cy="56" r="4.5"/><circle cx="530" cy="40" r="4.5"/>
                </g>
                <g fill="#6B7280" font-size="11" text-anchor="middle" font-weight="600">
                    <text x="55" y="176">Sen</text><text x="135" y="176">Sel</text><text x="215" y="176">Rab</text>
                    <text x="295" y="176">Kam</text><text x="375" y="176">Jum</text><text x="455" y="176">Sab</text><text x="530" y="176">Min</text>
                </g>
            </svg>
        </div>
    </div>

    <div class="sp-card sp-box">
        <div class="sp-box__head">
            <h2>Pesanan Terbaru</h2>
            <a href="<?= BASE_URL ?>/penjual/pesanan" class="sp-link">Lihat Semua &rarr;</a>
        </div>
        <div class="sp-order-mini-list">
            <?php if ($orders): ?>
                <?php foreach (array_slice($orders, 0, 4) as $ord):
                    $st = $statusMap[$ord['status']] ?? ['label' => ucfirst($ord['status']), 'cls' => 'is-warn'];
                ?>
                    <a href="<?= BASE_URL ?>/penjual/pesanan" class="sp-order-mini">
                        <img src="<?= e(product_image($ord['first_product_image'], $ord['first_product_slug'])) ?>" alt="" class="sp-thumb" onerror="this.src='<?= BASE_URL ?>/public/img/ui/placeholder.svg';">
                        <div class="sp-order-mini__info">
                            <b>#<?= e($ord['order_code']) ?></b>
                            <span><?= e(date('d M Y · H:i', strtotime($ord['created_at']))) ?></span>
                        </div>
                        <span class="sp-pill <?= e($st['cls']) ?>"><?= e($st['label']) ?></span>
                        <b class="sp-order-mini__amt"><?= rupiah($ord['store_subtotal']) ?></b>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="sp-empty">Belum ada pesanan masuk untuk toko Anda.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Baris Bawah 3 Kolom: Produk Terlaris, Kategori Populer, Aktivitas Toko -->
<section class="sp-bottom-grid">
    <!-- Produk Terlaris -->
    <div class="sp-card sp-box">
        <div class="sp-box__head">
            <h2>Produk Terlaris</h2>
            <a href="<?= BASE_URL ?>/penjual/produk" class="sp-link">Lihat Semua &rarr;</a>
        </div>
        <div class="sp-rank-list">
            <?php if ($topProducts): ?>
                <?php foreach ($topProducts as $idx => $tp): ?>
                    <div class="sp-rank-row">
                        <span class="sp-rank-num sp-rank-num--<?= $idx + 1 ?>"><?= $idx + 1 ?></span>
                        <img src="<?= e(product_image($tp['image'], $tp['slug'], $tp['name'], $tp['category_slug'])) ?>" alt="" class="sp-thumb" onerror="this.src='<?= BASE_URL ?>/public/img/ui/placeholder.svg';">
                        <div class="sp-rank-info">
                            <b><?= e($tp['name']) ?></b>
                            <span>Terjual <?= number_format((int) $tp['sold'], 0, ',', '.') ?> pcs</span>
                        </div>
                        <b class="sp-rank-price"><?= rupiah($tp['price']) ?></b>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="sp-empty">Belum ada produk di etalase.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Kategori Populer -->
    <div class="sp-card sp-box">
        <div class="sp-box__head">
            <h2>Kategori Populer</h2>
            <a href="<?= BASE_URL ?>/penjual/produk" class="sp-link">Lihat Semua &rarr;</a>
        </div>
        <div class="sp-cat-mini-grid">
            <?php if ($categories): ?>
                <?php foreach ($categories as $idx => $cat):
                    $pct = $totalCatProd > 0 ? round(((int) $cat['total_prod'] / $totalCatProd) * 100, 1) : 0;
                ?>
                    <div class="sp-cat-mini" style="background:<?= $catTints[$idx % 4] ?>">
                        <img src="<?= e(category_icon_url($cat['slug'])) ?>" alt="<?= e($cat['name']) ?>">
                        <b><?= e($cat['name']) ?></b>
                        <span><?= $pct ?>%</span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="sp-empty">Tambahkan produk untuk melihat distribusi kategori.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Aktivitas Toko -->
    <div class="sp-card sp-box">
        <div class="sp-box__head">
            <h2>Aktivitas Toko</h2>
            <a href="<?= BASE_URL ?>/penjual/profil" class="sp-link">Pengaturan &rarr;</a>
        </div>
        <div class="sp-timeline">
            <?php if ($activities): ?>
                <?php foreach ($activities as $act): ?>
                    <div class="sp-tl-item">
                        <span class="sp-tl-dot"></span>
                        <div>
                            <b><?= e($act['description'] ?: ucfirst($act['action'])) ?></b>
                            <span><?= e(date('d M Y · H:i', strtotime($act['created_at']))) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="sp-empty">Belum ada aktivitas tercatat.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require BASE_PATH . '/views/layouts/sidebar_panel_close.php'; ?>
