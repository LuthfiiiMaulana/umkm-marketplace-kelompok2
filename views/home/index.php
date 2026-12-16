<?php
require BASE_PATH . '/views/layouts/header.php';
$shortcuts = tokopedia_shortcuts();

// 4 Slide Hero Carousel UMKM (Slide 1 mempertahankan foto pengrajin membatik tulis)
$heroSlides = [
    [
        'tag'   => 'KARYA PENGRAJIN NUSANTARA',
        'title' => 'Belanja karya rakyat, langsung dari pengrajinnya',
        'desc'  => 'Ribuan UMKM Indonesia berjualan di satu tempat. Beli produk lokal, dukung usaha tetangga.',
        'cta'   => 'Belanja sekarang',
        'href'  => BASE_URL . '/home/cari',
        'img'   => 'https://commons.wikimedia.org/wiki/Special:FilePath/Batik%20Artisan%20Applying%20Wax%20with%20Canting%20in%20Trusmi%20Cirebon%20Indonesia.jpg?width=900',
        'alt'   => 'Pengrajin membatik tulis tradisional',
    ],
    [
        'tag'   => 'SENTRA DESA PENGRAJIN',
        'title' => 'Sentuhan tangan terampil dari desa pengrajin lokal',
        'desc'  => 'Temukan karya logam, tenun, dan kriya autentik yang dikerjakan langsung oleh mitra UMKM daerah.',
        'cta'   => 'Jelajahi Kerajinan',
        'href'  => BASE_URL . '/?category=kerajinan',
        'img'   => 'https://images.unsplash.com/photo-1606722590583-6951b5ea92ad?w=900&h=700&fit=crop&q=80',
        'alt'   => 'Suasana desa pengrajin lokal Indonesia',
    ],
    [
        'tag'   => 'KULINER & REMPAH DAERAH',
        'title' => 'Cita rasa kuliner tradisional khas penjuru daerah',
        'desc'  => 'Dari kopi arabika dataran tinggi, rendang Padang, keripik tempe, hingga gula aren organik murni.',
        'cta'   => 'Lihat Kuliner UMKM',
        'href'  => BASE_URL . '/?category=makanan',
        'img'   => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=900&h=700&fit=crop&q=80',
        'alt'   => 'Proses pembuatan kuliner tradisional daerah',
    ],
    [
        'tag'   => 'KRIYA GERABAH & ANYAMAN',
        'title' => 'Estetika gerabah tanah liat & anyaman alami',
        'desc'  => 'Percantik ruang dengan vas gerabah Kasongan dan anyaman rotan handmade berkualitas ekspor.',
        'cta'   => 'Koleksi Pilihan',
        'href'  => BASE_URL . '/home/cari',
        'img'   => 'https://images.unsplash.com/photo-1565193566173-7a0ee3dbe261?w=900&h=700&fit=crop&q=80',
        'alt'   => 'Kerajinan anyaman dan gerabah lokal',
    ],
];
?>
<main class="container page">

    <!-- Hero Section: Carousel 65% Kiri + 2 Gradient Photo Card 35% Kanan -->
    <section class="hero" aria-label="Sorotan Utama SIRakyat">
        <div class="hero-carousel" id="hero-carousel">
            <div class="hero-carousel__track" id="hero-track">
                <?php foreach ($heroSlides as $idx => $s): ?>
                    <article class="hero-slide <?= $idx === 0 ? 'is-active' : '' ?>" data-slide="<?= $idx ?>">
                        <div class="hero__text">
                            <span class="hero__tag"><?= e($s['tag']) ?></span>
                            <?php if ($idx === 0): ?>
                                <h1><?= e($s['title']) ?></h1>
                            <?php else: ?>
                                <h2 class="hero__h1"><?= e($s['title']) ?></h2>
                            <?php endif; ?>
                            <p><?= e($s['desc']) ?></p>
                            <a href="<?= e($s['href']) ?>" class="btn btn--primary"><?= e($s['cta']) ?></a>
                        </div>
                        <div class="hero__photo">
                            <img src="<?= e($s['img']) ?>"
                                 alt="<?= e($s['alt']) ?>"
                                 data-fallback="https://images.unsplash.com/photo-1606722590583-6951b5ea92ad?w=900&h=700&fit=crop&q=80"
                                 onerror="imgFallback(this)"
                                 <?= $idx > 0 ? 'loading="lazy"' : '' ?>>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <button type="button" class="hero-nav hero-nav--prev" id="hero-prev" aria-label="Slide sebelumnya">&#10094;</button>
            <button type="button" class="hero-nav hero-nav--next" id="hero-next" aria-label="Slide berikutnya">&#10095;</button>

            <div class="hero-dots" id="hero-dots" role="tablist" aria-label="Pilih slide banner">
                <?php foreach ($heroSlides as $idx => $_): ?>
                    <button type="button" class="hero-dot <?= $idx === 0 ? 'is-active' : '' ?>"
                            data-slide-to="<?= $idx ?>" aria-label="Slide <?= $idx + 1 ?>"></button>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="hero__side">
            <a href="<?= BASE_URL ?>/penjual/bukaToko" class="hero__card hero__card--mint">
                <div class="hero__card-content">
                    <h3>Buka toko gratis</h3>
                    <p>Daftar jadi penjual dalam 5 menit</p>
                    <span class="hero__card-cta">Mulai Jualan &rarr;</span>
                </div>
            </a>
            <a href="#ppob-widget" class="hero__card hero__card--peach" data-open-ppob="pln">
                <div class="hero__card-content">
                    <h3>Token Listrik &amp; Tagihan</h3>
                    <p>Bayar PLN, PDAM, Pulsa &amp; BPJS instan</p>
                    <span class="hero__card-cta">Bayar Sekarang &rarr;</span>
                </div>
            </a>
        </div>
    </section>

    <!-- Shortcut Layanan & Kategori Modern (Ikon Flat ala Shopee + Foto Produk Nyata) -->
    <section class="card tk-shortcuts" aria-label="Menu Cepat & Kategori Populer">
        <div class="tk-shortcuts__row">
            <?php foreach ($shortcuts as $sc): ?>
                <?php if (!empty($sc['ppob'])): ?>
                    <button type="button" class="tk-shortcut" data-open-ppob="<?= e($sc['ppob']) ?>">
                        <span class="tk-shortcut__tile" style="background:<?= e($sc['bg']) ?>">
                            <?= service_flat_svg($sc['svg']) ?>
                        </span>
                        <span class="tk-shortcut__label"><?= e($sc['label']) ?></span>
                    </button>
                <?php elseif (!empty($sc['svg']) && isset($sc['cat'])): ?>
                    <a href="<?= $sc['cat'] !== '' ? BASE_URL . '/?category=' . rawurlencode($sc['cat']) : BASE_URL . '/' ?>"
                       class="tk-shortcut" data-shortcut-cat="<?= e($sc['cat']) ?>">
                        <span class="tk-shortcut__tile" style="background:<?= e($sc['bg']) ?>">
                            <?= service_flat_svg($sc['svg']) ?>
                        </span>
                        <span class="tk-shortcut__label"><?= e($sc['label']) ?></span>
                    </a>
                <?php elseif (isset($sc['cat'])): ?>
                    <a href="<?= $sc['cat'] !== '' ? BASE_URL . '/?category=' . rawurlencode($sc['cat']) : BASE_URL . '/' ?>"
                       class="tk-shortcut" data-shortcut-cat="<?= e($sc['cat']) ?>">
                        <span class="tk-shortcut__tile tk-shortcut__tile--photo" style="background:<?= e($sc['bg']) ?>">
                            <img src="<?= e($sc['img']) ?>" alt="<?= e($sc['label']) ?>" loading="lazy">
                        </span>
                        <span class="tk-shortcut__label"><?= e($sc['label']) ?></span>
                    </a>
                <?php else: ?>
                    <a href="<?= e($sc['href']) ?>" class="tk-shortcut">
                        <span class="tk-shortcut__tile" style="background:<?= e($sc['bg']) ?>">
                            <?= !empty($sc['svg']) ? service_flat_svg($sc['svg']) : '<img src="' . e($sc['img']) . '" alt="' . e($sc['label']) . '" loading="lazy">' ?>
                        </span>
                        <span class="tk-shortcut__label"><?= e($sc['label']) ?></span>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Widget Interaktif PPOB: Listrik PLN, Pulsa & Data, Air PDAM, BPJS Kesehatan, Internet & TV -->
    <section class="card ppob-widget" id="ppob-widget">
        <div class="ppob-widget__head">
            <div class="ppob-widget__title">
                <span class="ppob-flat-ic"><?= service_flat_svg('pln') ?></span>
                <span>Top-Up &amp; Tagihan Rakyat</span>
            </div>
            <div class="ppob-tabs" role="tablist">
                <button type="button" class="ppob-tab is-active" data-ppob-tab="pln">
                    <span class="ppob-flat-ic"><?= service_flat_svg('pln') ?></span> Listrik PLN
                </button>
                <button type="button" class="ppob-tab" data-ppob-tab="pulsa">
                    <span class="ppob-flat-ic"><?= service_flat_svg('pulsa') ?></span> Pulsa &amp; Data
                </button>
                <button type="button" class="ppob-tab" data-ppob-tab="pdam">
                    <span class="ppob-flat-ic"><?= service_flat_svg('pdam') ?></span> Air PDAM
                </button>
                <button type="button" class="ppob-tab" data-ppob-tab="bpjs">
                    <span class="ppob-flat-ic"><?= service_flat_svg('bpjs') ?></span> BPJS Kesehatan
                </button>
                <button type="button" class="ppob-tab" data-ppob-tab="internet">
                    <span class="ppob-flat-ic"><?= service_flat_svg('internet') ?></span> Internet &amp; TV
                </button>
            </div>
        </div>

        <form class="ppob-form" id="ppob-form">
            <div class="ppob-form__row">
                <div class="ppob-field ppob-field--grow">
                    <label id="ppob-label" for="ppob-number">ID Pelanggan / Nomor Meter PLN</label>
                    <input type="text" id="ppob-number" placeholder="Contoh: 53821004921" inputmode="numeric" required>
                </div>
                <div class="ppob-field" id="ppob-type-wrap">
                    <label for="ppob-kind">Jenis Layanan</label>
                    <select id="ppob-kind">
                        <option value="token">Token Listrik Prabayar</option>
                        <option value="tagihan">Tagihan Listrik Pascabayar</option>
                    </select>
                </div>
                <div class="ppob-field" id="ppob-nominal-wrap">
                    <label for="ppob-nominal">Pilih Nominal</label>
                    <select id="ppob-nominal">
                        <option value="20000" data-price="21500">Token Rp20.000 (Bayar Rp21.500)</option>
                        <option value="50000" data-price="51500" selected>Token Rp50.000 (Bayar Rp51.500)</option>
                        <option value="100000" data-price="101500">Token Rp100.000 (Bayar Rp101.500)</option>
                        <option value="200000" data-price="201500">Token Rp200.000 (Bayar Rp201.500)</option>
                        <option value="500000" data-price="501500">Token Rp500.000 (Bayar Rp501.500)</option>
                    </select>
                </div>
                <div class="ppob-field ppob-field--btn">
                    <button type="submit" class="btn btn--primary">Cek &amp; Bayar</button>
                </div>
            </div>
            <div class="ppob-inline-msg" id="ppob-inline-msg" hidden></div>
        </form>
    </section>

    <!-- Feed Produk Utama Gaya Tokopedia: Tab Underline (For You | Mall | Fashion | ...) + Grid Padat -->
    <section class="card tk-feed-section" id="for-you-feed" data-filter-section>
        <div class="tk-tabs-wrap">
            <nav class="tk-tabs" id="cat-bar" aria-label="Tab Kategori Produk">
                <a href="<?= BASE_URL ?>/" data-category=""
                   class="tk-tab <?= empty($activeSlug) ? 'is-active' : '' ?>">For You</a>
                <a href="<?= BASE_URL ?>/#promo-section" class="tk-tab tk-tab--mall">
                    <span class="tk-mall-pill"><i>&#10003;</i> Mall</span>
                </a>
                <?php foreach ($categories as $c): ?>
                    <a href="<?= BASE_URL ?>/?category=<?= rawurlencode($c['slug']) ?>"
                       data-category="<?= e($c['slug']) ?>"
                       class="tk-tab <?= ($activeSlug ?? '') === $c['slug'] ? 'is-active' : '' ?>">
                        <?= e($c['name']) ?>
                    </a>
                <?php endforeach; ?>
            </nav>
        </div>

        <div class="product-grid tk-grid" data-filter-grid>
            <?php foreach ($recommended as $p): include BASE_PATH . '/views/layouts/product_card.php'; endforeach; ?>
            <p class="empty" data-empty hidden>Belum ada produk pada kategori ini.</p>
        </div>
    </section>

    <!-- Section Promo Hari Ini (Flash Sale UMKM) -->
    <section class="card promo" id="promo-section" data-filter-section>
        <div class="promo__head">
            <div class="promo__title-group">
                <h2>PROMO HARI INI</h2>
                <span class="countdown">Berakhir dalam <b id="countdown" data-start="02:14:09">02 : 14 : 09</b></span>
            </div>
            <a href="<?= BASE_URL ?>/home/cari" class="promo__more">Lihat Semua &rsaquo;</a>
        </div>
        <div class="product-grid tk-grid" data-filter-grid>
            <?php foreach ($promo as $p): include BASE_PATH . '/views/layouts/product_card.php'; endforeach; ?>
            <p class="empty" data-empty hidden>Belum ada produk pada kategori ini.</p>
        </div>
    </section>
</main>

<!-- Modal Konfirmasi Transaksi PPOB -->
<div class="ppob-modal" id="ppob-modal" hidden role="dialog" aria-modal="true" aria-labelledby="ppob-modal-title">
    <div class="ppob-modal__backdrop" data-close-ppob-modal></div>
    <div class="ppob-modal__dialog">
        <div class="ppob-modal__header">
            <h3 id="ppob-modal-title">Konfirmasi Pembayaran PPOB</h3>
            <button type="button" class="ppob-modal__close" data-close-ppob-modal aria-label="Tutup modal">&times;</button>
        </div>
        <div class="ppob-modal__body" id="ppob-modal-body"></div>
        <div class="ppob-modal__footer" id="ppob-modal-footer">
            <button type="button" class="btn btn--outline" data-close-ppob-modal>Batal</button>
            <button type="button" class="btn btn--primary" id="ppob-confirm-btn">Bayar Sekarang</button>
        </div>
    </div>
</div>

<?php require BASE_PATH . '/views/layouts/footer.php'; ?>
