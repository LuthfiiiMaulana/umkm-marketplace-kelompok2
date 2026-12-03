<?php
require BASE_PATH . '/views/layouts/header.php';
$services = ppob_services();

// 4 Slide Hero Carousel UMKM (Slide 1 mempertahankan URL foto pengrajin batik tulis saat ini)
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
        'desc'  => 'Dari kopi arabika dataran tinggi, sambal roa, keripik tempe, hingga gula aren organik murni.',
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
            <a href="<?= BASE_URL ?>/auth/register" class="hero__card hero__card--mint">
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

    <!-- Bar Menu Cepat Layanan Rakyat & PPOB (Ikon Gambar Tanpa Emoji) -->
    <section class="card service-strip" id="ppob-section" aria-label="Menu Layanan & PPOB">
        <div class="service-strip__grid">
            <?php foreach ($services as $srv): ?>
                <?php if ($srv['type'] === 'ppob'): ?>
                    <button type="button" class="service-item" data-open-ppob="<?= e($srv['key']) ?>">
                        <span class="service-item__icon">
                            <img src="<?= e($srv['icon']) ?>" alt="<?= e($srv['label']) ?>" loading="lazy"
                                 onerror="this.onerror=null;this.src='<?= BASE_URL ?>/public/img/ui/placeholder.svg';">
                        </span>
                        <span class="service-item__label"><?= e($srv['label']) ?></span>
                    </button>
                <?php else: ?>
                    <a href="<?= e($srv['href']) ?>" class="service-item">
                        <span class="service-item__icon">
                            <img src="<?= e($srv['icon']) ?>" alt="<?= e($srv['label']) ?>" loading="lazy"
                                 onerror="this.onerror=null;this.src='<?= BASE_URL ?>/public/img/ui/placeholder.svg';">
                        </span>
                        <span class="service-item__label"><?= e($srv['label']) ?></span>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Widget Interaktif PPOB: Listrik PLN, Pulsa & Data, Air PDAM, BPJS Kesehatan, Internet & TV -->
    <section class="card ppob-widget" id="ppob-widget">
        <div class="ppob-widget__head">
            <div class="ppob-widget__title">
                <img src="https://img.icons8.com/fluency/48/lightning-bolt.png" alt="" width="22" height="22">
                <span>PPOB &amp; Pembayaran Tagihan Rakyat</span>
            </div>
            <div class="ppob-tabs" role="tablist">
                <button type="button" class="ppob-tab is-active" data-ppob-tab="pln">
                    <img src="https://img.icons8.com/fluency/48/lightning-bolt.png" alt=""> Listrik PLN
                </button>
                <button type="button" class="ppob-tab" data-ppob-tab="pulsa">
                    <img src="https://img.icons8.com/fluency/48/iphone-x.png" alt=""> Pulsa &amp; Data
                </button>
                <button type="button" class="ppob-tab" data-ppob-tab="pdam">
                    <img src="https://img.icons8.com/fluency/48/water.png" alt=""> Air PDAM
                </button>
                <button type="button" class="ppob-tab" data-ppob-tab="bpjs">
                    <img src="https://img.icons8.com/fluency/48/hospital-2.png" alt=""> BPJS Kesehatan
                </button>
                <button type="button" class="ppob-tab" data-ppob-tab="internet">
                    <img src="https://img.icons8.com/fluency/48/wifi.png" alt=""> Internet &amp; TV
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

    <!-- Bar Kategori Pill Kapsul Responsive dengan Efek Timbul (Floating Elevation) -->
    <nav class="cat-bar" id="cat-bar" aria-label="Filter Kategori Produk UMKM">
        <a href="<?= BASE_URL ?>/" data-category=""
           class="cat-pill <?= empty($activeSlug) ? 'is-active' : '' ?>">
            <img src="https://commons.wikimedia.org/wiki/Special:FilePath/Tenun%20Ikat%20Sumba.jpg?width=200"
                 alt="" class="cat-pill__thumb" onerror="this.style.display='none';" loading="lazy">
            <span>SEMUA</span>
        </a>
        <?php foreach ($categories as $c): ?>
            <a href="<?= BASE_URL ?>/?category=<?= rawurlencode($c['slug']) ?>"
               data-category="<?= e($c['slug']) ?>"
               class="cat-pill <?= ($activeSlug ?? '') === $c['slug'] ? 'is-active' : '' ?>">
                <img src="<?= e(category_photo($c)) ?>" alt="" class="cat-pill__thumb"
                     onerror="this.style.display='none';" loading="lazy">
                <span><?= e(mb_strtoupper($c['name'])) ?></span>
            </a>
        <?php endforeach; ?>
    </nav>

    <!-- Promo hari ini -->
    <section class="card promo" id="promo-section" data-filter-section>
        <div class="promo__head">
            <h2>PROMO HARI INI</h2>
            <span class="countdown">Berakhir dalam <b id="countdown" data-start="02:14:09">02 : 14 : 09</b></span>
        </div>
        <div class="product-grid" data-filter-grid>
            <?php foreach ($promo as $p): include BASE_PATH . '/views/layouts/product_card.php'; endforeach; ?>
            <p class="empty" data-empty hidden>Belum ada produk pada kategori ini.</p>
        </div>
    </section>

    <!-- Rekomendasi -->
    <section class="card recommend" id="katalog-umkm" data-filter-section>
        <div class="recommend__head">
            <h2>REKOMENDASI UNTUK ANDA</h2>
            <a href="<?= BASE_URL ?>/home/cari" class="link-red">Lihat semua</a>
        </div>
        <div class="product-grid" data-filter-grid>
            <?php foreach ($recommended as $p): include BASE_PATH . '/views/layouts/product_card.php'; endforeach; ?>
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
