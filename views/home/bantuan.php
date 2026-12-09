<?php
require BASE_PATH . '/views/layouts/header.php';
$faqs = [
    [
        'id' => 'cara-belanja',
        'cat' => 'Belanja & Voucher',
        'q' => 'Bagaimana cara berbelanja dan memakai kode voucher UMKM di SIRakyat?',
        'a' => 'Pilih produk UMKM yang diinginkan, klik Tambah ke Keranjang, lalu buka halaman Keranjang Belanja dan tekan Lanjut Bayar. Pada halaman Checkout, masukkan kode voucher aktif seperti UMKM10 (diskon 10%) atau RAKYAT20 (diskon 20%) lalu klik Pakai untuk mendapatkan potongan otomatis.',
    ],
    [
        'id' => 'pengiriman',
        'cat' => 'Pengiriman',
        'q' => 'Berapa lama pengiriman dan bagaimana ketentuan Gratis Ongkir UMKM?',
        'a' => 'Seluruh transaksi produk UMKM dengan kurir Reguler UMKM (2–4 hari kerja) mendapatkan subsidi Gratis Ongkir ke seluruh wilayah Indonesia. Untuk kebutuhan cepat, tersedia opsi Kilat Next Day (1 hari) dengan biaya flat Rp15.000.',
    ],
    [
        'id' => 'pembayaran',
        'cat' => 'Pembayaran & PPOB',
        'q' => 'Metode pembayaran apa saja yang didukung di SIRakyat Marketplace?',
        'a' => 'Kami mendukung Transfer Bank (BCA, BRI, Mandiri), QRIS & E-Wallet (GoPay, OVO, DANA), serta COD (Bayar di Tempat). Selain belanja produk UMKM, Anda juga dapat membayar tagihan Listrik PLN, Pulsa & Data, Air PDAM, BPJS Kesehatan, serta Internet langsung di beranda.',
    ],
    [
        'id' => 'garansi',
        'cat' => 'Garansi & Komplain',
        'q' => 'Bagaimana jika barang rusak atau tidak sesuai deskripsi saat diterima?',
        'a' => 'Setiap pembelian dilindungi Garansi Uang Kembali 7 hari sejak paket diterima. Silakan hubungi tim CS SIRakyat melalui WhatsApp atau email dengan menyertakan nomor pesanan dan foto/video unboxing agar dana atau penggantian barang dapat segera diproses.',
    ],
    [
        'id' => 'panduan-umkm',
        'cat' => 'Penjual UMKM',
        'q' => 'Bagaimana cara mendaftar dan membuka toko UMKM secara gratis?',
        'a' => 'Klik menu Daftar atau Mulai Berjualan, centang opsi "Saya ingin membuka toko UMKM", atau kunjungi menu Pusat Penjual setelah login. Pendaftaran toko 100% gratis tanpa biaya langganan bulanan.',
    ],
    [
        'id' => 'privasi',
        'cat' => 'Kebijakan Privasi',
        'q' => 'Apakah data pribadi, alamat, dan nomor HP saya aman di SIRakyat?',
        'a' => 'Data pribadi Anda dienkripsi dan hanya digunakan untuk keperluan pemrosesan pesanan, pengiriman kurir, serta keamanan akun. SIRakyat tidak pernah membagikan data pelanggan ke pihak ketiga tanpa persetujuan Anda.',
    ],
];
?>
<main class="container page help-page">
    <nav class="breadcrumb">
        <a href="<?= BASE_URL ?>/">Beranda</a> / <span>Pusat Bantuan</span>
    </nav>

    <!-- Hero Pusat Bantuan -->
    <section class="help-hero">
        <span class="help-hero__badge">PUSAT BANTUAN SIRAKYAT MARKETPLACE</span>
        <h1>Halo, ada yang bisa kami bantu hari ini?</h1>
        <p>Temukan jawaban cepat seputar belanja produk UMKM, voucher, pengiriman, PPOB, atau hubungi tim Customer Service kami.</p>
        <div class="help-search">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" id="help-search-input" placeholder="Cari topik bantuan (mis. voucher, ongkir, COD, buka toko)..." autocomplete="off">
        </div>
    </section>

    <!-- Kartu Kontak CS Dummy SIRakyat Marketplace -->
    <section class="help-contacts" id="hubungi-kami">
        <article class="card help-contact-card">
            <span class="help-contact-card__icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            </span>
            <div>
                <div class="help-contact-card__label">Email Customer Service</div>
                <h3>cs@sirakyat.id</h3>
                <p>Alternatif: <b>bantuan@sirakyatmarketplace.id</b><br>Respon maksimal 1&times;24 jam kerja.</p>
            </div>
        </article>

        <article class="card help-contact-card">
            <span class="help-contact-card__icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            </span>
            <div>
                <div class="help-contact-card__label">WhatsApp &amp; Call Center CS</div>
                <h3>+62 811-2026-8899</h3>
                <p>Call Center: <b>1500-892 (SIRakyat Care)</b><br>Aktif setiap hari, 08.00 – 22.00 WIB.</p>
            </div>
        </article>

        <article class="card help-contact-card">
            <span class="help-contact-card__icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            </span>
            <div>
                <div class="help-contact-card__label">Kantor Pusat &amp; Layanan Mitra</div>
                <h3>Jakarta Selatan, Indonesia</h3>
                <p>Jl. Nusantara UMKM No. 88, Kemang,<br>Jakarta Selatan 12730 (Senin–Jumat).</p>
            </div>
        </article>
    </section>

    <!-- Daftar FAQ Interaktif -->
    <section class="card help-faq-card">
        <div class="help-faq-card__head">
            <h2>Pertanyaan yang Sering Diajukan (FAQ)</h2>
            <span>Klik pertanyaan untuk melihat jawaban lengkap</span>
        </div>

        <div class="faq-list" id="faq-list">
            <?php foreach ($faqs as $idx => $f): ?>
                <details class="faq-item" id="<?= e($f['id']) ?>" data-faq-text="<?= e(strtolower($f['cat'] . ' ' . $f['q'] . ' ' . $f['a'])) ?>" <?= $idx === 0 ? 'open' : '' ?>>
                    <summary class="faq-item__q">
                        <span class="faq-item__cat"><?= e($f['cat']) ?></span>
                        <b><?= e($f['q']) ?></b>
                        <span class="faq-item__arrow">&#9662;</span>
                    </summary>
                    <div class="faq-item__a"><?= e($f['a']) ?></div>
                </details>
            <?php endforeach; ?>
        </div>
        <p class="empty" id="faq-empty" hidden>Topik bantuan tidak ditemukan. Silakan hubungi CS kami melalui WhatsApp atau email di atas.</p>
    </section>
</main>
<?php require BASE_PATH . '/views/layouts/footer.php'; ?>
