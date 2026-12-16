<?php
/** Helper tampilan (aman dipanggil berulang). */
if (!function_exists('e')) {
    function e($v): string { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }
}
if (!function_exists('rupiah')) {
    function rupiah($n): string { return 'Rp' . number_format((float) $n, 0, ',', '.'); }
}
if (!function_exists('sold_label')) {
    function sold_label($n): string
    {
        $n = (int) $n;
        return 'Terjual ' . ($n >= 1000 ? number_format($n / 1000, 1, ',', '') . ' rb' : $n);
    }
}

/** Normalisasi slug lama/variasi ke kunci kanonis produk UMKM. */
if (!function_exists('canonical_product_key')) {
    function canonical_product_key(array $p): string
    {
        $slug = strtolower(trim((string) ($p['slug'] ?? '')));
        $name = strtolower(trim((string) ($p['name'] ?? '')));

        $aliases = [
            'batik-tulis-pekalongan-parang' => 'batik-tulis-pekalongan-motif-parang',
            'sambal-roa-botol-180g'         => 'sambal-roa-botol-150g',
            'sepatu-kulit-garut-pria'       => 'sepatu-kulit-kasual-pria',
            'gula-aren-cetak-500g'          => 'gula-aren-organik-500g',
        ];
        if (isset($aliases[$slug])) return $aliases[$slug];
        if ($slug !== '') {
            if (strpos($slug, 'batik') !== false) return 'batik-tulis-pekalongan-motif-parang';
            if (strpos($slug, 'kopi') !== false) return 'kopi-gayo-arabika-250g';
            if (strpos($slug, 'rotan') !== false || strpos($slug, 'tas-anyaman') !== false) return 'tas-anyaman-rotan-bulat';
            if (strpos($slug, 'tempe') !== false) return 'keripik-tempe-renyah-200g';
            if (strpos($slug, 'sambal') !== false || strpos($slug, 'roa') !== false) return 'sambal-roa-botol-150g';
            if (strpos($slug, 'sepatu') !== false) return 'sepatu-kulit-kasual-pria';
            if (strpos($slug, 'gerabah') !== false || strpos($slug, 'vas') !== false) return 'vas-gerabah-kasongan';
            if (strpos($slug, 'madu') !== false) return 'madu-hutan-asli-500ml';
            if (strpos($slug, 'tenun') !== false || strpos($slug, 'sumba') !== false) return 'kain-tenun-ikat-sumba';
            if (strpos($slug, 'gula-aren') !== false) return 'gula-aren-organik-500g';
            if (strpos($slug, 'coconut') !== false || strpos($slug, 'vco') !== false) return 'virgin-coconut-oil-250ml';
        }
        if ($name !== '') {
            if (strpos($name, 'batik') !== false) return 'batik-tulis-pekalongan-motif-parang';
            if (strpos($name, 'kopi') !== false) return 'kopi-gayo-arabika-250g';
            if (strpos($name, 'rotan') !== false) return 'tas-anyaman-rotan-bulat';
            if (strpos($name, 'tempe') !== false) return 'keripik-tempe-renyah-200g';
            if (strpos($name, 'sambal') !== false) return 'sambal-roa-botol-150g';
            if (strpos($name, 'sepatu') !== false) return 'sepatu-kulit-kasual-pria';
            if (strpos($name, 'gerabah') !== false || strpos($name, 'vas') !== false) return 'vas-gerabah-kasongan';
            if (strpos($name, 'madu') !== false) return 'madu-hutan-asli-500ml';
            if (strpos($name, 'tenun') !== false) return 'kain-tenun-ikat-sumba';
            if (strpos($name, 'gula aren') !== false) return 'gula-aren-organik-500g';
        }
        return $slug;
    }
}

/**
 * Peta foto produk UMKM HD (kunci kanonis => URL).
 * Foto yang diunggah penjual (nama file lokal di public/img/produk/) selalu diprioritaskan.
 */
if (!function_exists('product_image_map')) {
    function product_image_map(): array
    {
        $w = 'https://commons.wikimedia.org/wiki/Special:FilePath/';
        $u = static function ($id) { return "https://images.unsplash.com/{$id}?w=800&h=800&fit=crop&q=80"; };

        return [
            'batik-tulis-pekalongan-motif-parang' => $w . 'Batik%20pedalaman%20-%20parang%20klithik.JPG?width=800',
            'kopi-gayo-arabika-250g'              => $u('photo-1559056199-641a0ac8b55e'),
            'tas-anyaman-rotan-bulat'             => $u('photo-1590874103328-eac38a683ce7'),
            'keripik-tempe-renyah-200g'           => $w . 'Keripik%20tempe%20Lombok.JPG?width=800',
            'sambal-roa-botol-150g'               => $w . 'Rendang%20daging%20sapi%20asli%20Padang.JPG?width=800',
            'sepatu-kulit-kasual-pria'            => $u('photo-1549298916-b41d501d3772'),
            'vas-gerabah-kasongan'                => $u('photo-1610701596007-11502861dcfa'),
            'madu-hutan-asli-500ml'               => $u('photo-1587049352851-8d4e89133924'),
            'kain-tenun-ikat-sumba'               => $w . 'Tenun%20Ikat%20Sumba.jpg?width=800',
            'gula-aren-organik-500g'              => $w . 'Malasari%20gula%20aren.jpg?width=800',
            'virgin-coconut-oil-250ml'            => $u('photo-1611930022073-b7a4ba5fcccd'),
            'kemeja-katun-tenun-pria'             => $u('photo-1596755094514-f87e34085b2c'),
            'jaket-bomber-kanvas-bandung'         => $u('photo-1591047139829-d91aecb6caea'),
            'tas-ransel-kanvas-bandung'           => $u('photo-1553062407-98eeb64c6a62'),
            'jam-tangan-minimalis-lokal'          => $u('photo-1523275335684-37898b6baf30'),
            'set-piring-keramik-artisan'          => $u('photo-1578749556568-bc2c40e68b61'),
            'paket-skincare-herbal-alami'         => $u('photo-1556228578-0d85b1a4d571'),
            'serum-minyak-esensial-organik'       => $u('photo-1611930022073-b7a4ba5fcccd'),
            'beras-organik-pandan-wangi-2kg'      => $w . 'Beras%20organik%20putih.jpg?width=800',
            'mainan-balok-edukasi-anak'           => $u('photo-1587654780291-39c9404d746b'),
            'sepatu-lari-running-sport'           => $u('photo-1542291026-7eec264c27ff'),
        ];
    }
}

/** Foto cadangan UMKM valid bila URL utama gagal dimuat. */
if (!function_exists('product_fallback_image')) {
    function product_fallback_image(string $categorySlug = ''): string
    {
        $u = static function ($id) { return "https://images.unsplash.com/{$id}?w=800&h=800&fit=crop&q=80"; };
        $byCat = [
            'fashion'      => $u('photo-1549298916-b41d501d3772'),
            'makanan'      => $u('photo-1599490659213-e2b9527bd087'),
            'minuman'      => $u('photo-1447933601403-0c6688de566e'),
            'kerajinan'    => $u('photo-1610701596007-11502861dcfa'),
            'rumah-tangga' => $u('photo-1610701596007-11502861dcfa'),
            'kecantikan'   => $u('photo-1526947425960-945c6e72858f'),
            'pertanian'    => $u('photo-1558642452-9d2a7deb7f62'),
            'aksesoris'    => $u('photo-1590874103328-eac38a683ce7'),
        ];
        return $byCat[$categorySlug] ?? 'https://images.unsplash.com/photo-1606722590583-6951b5ea92ad?w=800&h=800&fit=crop&q=80';
    }
}

/** Kompres & ubah file upload gambar menjadi Data URI (data:image/...) agar portabel saat DB dipindah. */
if (!function_exists('compress_image_to_data_uri')) {
    function compress_image_to_data_uri(string $tmpPath, string $origName, int $maxDim = 720, int $quality = 80): ?string
    {
        if ($tmpPath === '' || !is_file($tmpPath)) return null;
        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) return null;

        // Coba kompresi dengan PHP GD agar ukuran di DB ringan (~20-60 KB)
        if (function_exists('imagecreatetruecolor') && function_exists('getimagesize')) {
            $info = @getimagesize($tmpPath);
            if ($info && !empty($info[0]) && !empty($info[1])) {
                $src = null;
                switch ($info[2]) {
                    case IMAGETYPE_JPEG: $src = @imagecreatefromjpeg($tmpPath); break;
                    case IMAGETYPE_PNG:  $src = @imagecreatefrompng($tmpPath); break;
                    case IMAGETYPE_WEBP: if (function_exists('imagecreatefromwebp')) $src = @imagecreatefromwebp($tmpPath); break;
                }
                if ($src) {
                    $w = (int) $info[0];
                    $h = (int) $info[1];
                    $scale = min(1.0, $maxDim / max($w, $h));
                    $nw = max(1, (int) round($w * $scale));
                    $nh = max(1, (int) round($h * $scale));
                    $dst = imagecreatetruecolor($nw, $nh);
                    $white = imagecolorallocate($dst, 255, 255, 255);
                    imagefilledrectangle($dst, 0, 0, $nw, $nh, $white);
                    imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
                    ob_start();
                    imagejpeg($dst, null, $quality);
                    $bin = ob_get_clean();
                    imagedestroy($src);
                    imagedestroy($dst);
                    if ($bin !== false && $bin !== '') {
                        return 'data:image/jpeg;base64,' . base64_encode($bin);
                    }
                }
            }
        }

        // Fallback tanpa GD
        $raw = @file_get_contents($tmpPath);
        if ($raw === false || $raw === '') return null;
        $mime = $ext === 'png' ? 'image/png' : ($ext === 'webp' ? 'image/webp' : 'image/jpeg');
        return 'data:' . $mime . ';base64,' . base64_encode($raw);
    }
}

/** URL / Data URI logo toko penjual yang aman lintas perangkat. */
if (!function_exists('store_logo_url')) {
    function store_logo_url(?string $logo): string
    {
        $v = trim((string) $logo);
        if ($v === '') return '';
        if (strpos($v, 'data:image/') === 0 || preg_match('#^https?://#', $v)) {
            return $v;
        }
        return BASE_URL . '/public/img/toko/' . rawurlencode($v);
    }
}

/** Ikon flat modern bersih gaya Shopee (SVG inline, tanpa stiker 3D/AI). */
if (!function_exists('service_flat_svg')) {
    function service_flat_svg(string $key): string
    {
        $icons = [
            'pulsa'    => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><rect x="7" y="3" width="10" height="18" rx="2.2" fill="#00A88F"/><rect x="9" y="5.5" width="6" height="10.5" rx="1" fill="#FFFFFF"/><circle cx="12" cy="18.3" r="1" fill="#FFFFFF"/><path d="M4.5 9.5a4 4 0 0 0 0 5M19.5 9.5a4 4 0 0 1 0 5" stroke="#00A88F" stroke-width="2" stroke-linecap="round"/></svg>',
            'pln'      => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M13.5 2L5 13.2h6.2L10.3 22 19 10.6h-6.1L13.5 2z" fill="#F59E0B"/></svg>',
            'pdam'     => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M12 2.5C12 2.5 5.5 10 5.5 14.5a6.5 6.5 0 0 0 13 0C18.5 10 12 2.5 12 2.5z" fill="#0284C7"/><path d="M9.5 15a2.8 2.8 0 0 0 2.8 2.8" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round"/></svg>',
            'bpjs'     => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="18" height="18" rx="4.5" fill="#16A34A"/><path d="M12 7.5v9M7.5 12h9" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round"/></svg>',
            'internet' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M3 9.5a13 13 0 0 1 18 0" stroke="#2563EB" stroke-width="2.2" stroke-linecap="round"/><path d="M6.5 13a8.2 8.2 0 0 1 11 0" stroke="#2563EB" stroke-width="2.2" stroke-linecap="round"/><path d="M10 16.5a3.2 3.2 0 0 1 4 0" stroke="#2563EB" stroke-width="2.2" stroke-linecap="round"/><circle cx="12" cy="19.5" r="1.5" fill="#2563EB"/></svg>',
            'mall'     => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M5 8h14l-1.2 12.2A2 2 0 0 1 15.8 22H8.2a2 2 0 0 1-2-1.8L5 8z" fill="#C81E2B"/><path d="M9 8V6.5a3 3 0 0 1 6 0V8" stroke="#C81E2B" stroke-width="2.1" stroke-linecap="round"/><path d="M9.5 13.5l1.8 1.8 3.5-3.6" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
            'lokal'    => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M12 20.5s-7.5-4.7-9-9.2C1.9 7.8 4.4 4.5 7.8 4.5c1.9 0 3.4 1 4.2 2.4.8-1.4 2.3-2.4 4.2-2.4 3.4 0 5.9 3.3 4.8 6.8-1.5 4.5-9 9.2-9 9.2z" fill="#FFFFFF" stroke="#C81E2B" stroke-width="1.8"/><path d="M3.2 11.8h17.6C21.6 8.2 19.3 5 16.2 5c-1.8 0-3.3 1-4.2 2.4C11.1 6 9.6 5 7.8 5 4.7 5 2.4 8.2 3.2 11.8z" fill="#C81E2B"/></svg>',
            'voucher'  => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M3 7.5A2 2 0 0 1 5 5.5h14a2 2 0 0 1 2 2v2.3a2.2 2.2 0 0 0 0 4.4v2.3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-2.3a2.2 2.2 0 0 0 0-4.4V7.5z" fill="#E8890C"/><text x="12" y="15" text-anchor="middle" fill="#FFFFFF" font-family="Arial,sans-serif" font-size="8.5" font-weight="900">RP</text></svg>',
            'security' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M12 2.5L4.5 5.6v5.8c0 4.9 3.2 9.4 7.5 10.6 4.3-1.2 7.5-5.7 7.5-10.6V5.6L12 2.5z" fill="#15803D"/><path d="M8.8 12.2l2.2 2.2 4.4-4.5" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
            // Ikon kategori flat modern gaya Shopee
            'makanan'      => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><rect x="4" y="5" width="16" height="15" rx="3.5" fill="#EE4D2D"/><path d="M9.5 8.5v7M8 8.5v3a1.5 1.5 0 0 0 3 0v-3M14.5 8.5v7M14.5 8.5c1.4 0 2 1 2 2.5s-.6 2-2 2" stroke="#FFFFFF" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>',
            'minuman'      => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M5.5 9h10.5v6.5a4 4 0 0 1-4 4H9.5a4 4 0 0 1-4-4V9z" fill="#8B4513"/><path d="M16 10.5h2a2.2 2.2 0 0 1 0 4.4h-2" stroke="#8B4513" stroke-width="2" stroke-linecap="round"/><path d="M8.5 5.5c0-1 .8-1.5.8-2.2M12.5 5.5c0-1 .8-1.5.8-2.2" stroke="#D97706" stroke-width="1.8" stroke-linecap="round"/></svg>',
            'kerajinan'    => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M9 4h6l-1 3.2c2.4 1.3 4 3.7 4 6.5 0 3.7-2.7 6.3-6 6.3s-6-2.6-6-6.3c0-2.8 1.6-5.2 4-6.5L9 4z" fill="#C2410C"/><path d="M7.5 13.5h9" stroke="#FED7AA" stroke-width="1.8" stroke-linecap="round"/></svg>',
            'rumah-tangga' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M3.5 11.2L12 4l8.5 7.2V19a1.5 1.5 0 0 1-1.5 1.5H5A1.5 1.5 0 0 1 3.5 19v-7.8z" fill="#2563EB"/><rect x="9.5" y="13.5" width="5" height="7" rx="1" fill="#FFFFFF"/></svg>',
            'kecantikan'   => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><rect x="8" y="11" width="8" height="9.5" rx="2" fill="#EC4899"/><path d="M9.5 11V6.5l5-2.5V11h-5z" fill="#F43F5E"/><path d="M18.5 4.5l.6 1.5 1.5.6-1.5.6-.6 1.5-.6-1.5-1.5-.6 1.5-.6.6-1.5z" fill="#F59E0B"/></svg>',
            'pertanian'    => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M12 20V11" stroke="#15803D" stroke-width="2.2" stroke-linecap="round"/><path d="M12 12.5C12 7.5 16 4.5 20.5 4.5c0 4.8-3 8-8.5 8z" fill="#16A34A"/><path d="M12 14.5c0-4.2-3.2-6.8-7.5-6.8 0 4.2 2.6 6.8 7.5 6.8z" fill="#22C55E"/></svg>',
            'aksesoris'    => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M12 3.5l7 5.5-7 11.5L5 9l7-5.5z" fill="#7C3AED"/><path d="M5 9h14M12 3.5L9 9l3 11.5L15 9l-3-5.5z" stroke="#EDE9FE" stroke-width="1.3" stroke-linejoin="round"/></svg>',
            'mainan'       => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><rect x="4" y="11" width="7.5" height="8.5" rx="1.8" fill="#F59E0B"/><rect x="12.5" y="11" width="7.5" height="8.5" rx="1.8" fill="#0EA5E9"/><rect x="8.2" y="4.5" width="7.6" height="7" rx="1.8" fill="#EF4444"/></svg>',
            'olahraga'     => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><rect x="2.5" y="8" width="3.5" height="8" rx="1.4" fill="#DC2626"/><rect x="18" y="8" width="3.5" height="8" rx="1.4" fill="#DC2626"/><rect x="6" y="6" width="2.8" height="12" rx="1.2" fill="#991B1B"/><rect x="15.2" y="6" width="2.8" height="12" rx="1.2" fill="#991B1B"/><rect x="8.8" y="10.6" width="6.4" height="2.8" fill="#374151"/></svg>',
        ];
        return $icons[$key] ?? $icons['mall'];
    }
}

if (!function_exists('product_image')) {
    function product_image(?string $img, string $slug = '', string $name = '', string $categorySlug = ''): string
    {
        // 1) Foto Data URI tersimpan langsung di database (portabel lintas laptop)
        if ($img && strpos($img, 'data:image/') === 0) {
            return $img;
        }
        // 2) Foto unggahan lokal milik penjual
        if ($img && !preg_match('#^https?://#', $img)) {
            return BASE_URL . '/public/img/produk/' . rawurlencode($img);
        }
        // 3) Foto UMKM HD terkurasi berdasarkan nama/slug
        $key = canonical_product_key(['slug' => $slug, 'name' => $name]);
        $map = product_image_map();
        if ($key !== '' && isset($map[$key])) return $map[$key];
        // 4) URL dari database atau fallback kategori UMKM
        if ($img && strpos($img, 'photo-1604176354204') === false && strpos($img, 'photo-1587049352846') === false) {
            return $img;
        }
        return product_fallback_image($categorySlug);
    }
}

if (!function_exists('product_image_url')) {
    function product_image_url(array $p): string
    {
        return product_image(
            $p['image'] ?? null,
            (string) ($p['slug'] ?? ''),
            (string) ($p['name'] ?? ''),
            (string) ($p['category_slug'] ?? '')
        );
    }
}

if (!function_exists('avatar_image_url')) {
    function avatar_image_url(?string $avatar): string
    {
        $v = trim((string) $avatar);
        if ($v === '') return '';
        if (strpos($v, 'data:image/') === 0 || preg_match('#^https?://#', $v)) {
            return $v;
        }
        return BASE_URL . '/public/img/avatar/' . rawurlencode($v);
    }
}

if (!function_exists('admin_kpi_svg')) {
    /** Ikon duotone SVG buatan khusus untuk seluruh kartu KPI Panel Admin SIRakyat (bersih, tajam, non-generik). */
    function admin_kpi_svg(string $key): string
    {
        $icons = [
            'users' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><circle cx="9.5" cy="8" r="3.8" fill="currentColor"/><path d="M2.5 19.5c0-3.3 3.1-5.5 7-5.5s7 2.2 7 5.5v.5h-14v-.5z" fill="currentColor" opacity="0.88"/><circle cx="17" cy="9.2" r="2.6" fill="currentColor" opacity="0.45"/><path d="M16.5 14.3c2.7.4 5 2 5 4.7v1h-4.2" fill="currentColor" opacity="0.4"/></svg>',
            'store' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M3.5 9.5L5 4h14l1.5 5.5a2.5 2.5 0 0 1-4.8.7 2.5 2.5 0 0 1-3.7 0 2.5 2.5 0 0 1-3.7 0 2.5 2.5 0 0 1-4.8-.7z" fill="currentColor"/><path d="M5 11.5h14V19a1.5 1.5 0 0 1-1.5 1.5h-11A1.5 1.5 0 0 1 5 19v-7.5z" fill="currentColor" opacity="0.32"/><rect x="9.5" y="14" width="5" height="6.5" rx="1" fill="currentColor"/></svg>',
            'orders' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M5 7h14l-1.3 12.2A2 2 0 0 1 15.7 21H8.3a2 2 0 0 1-2-1.8L5 7z" fill="currentColor" opacity="0.3"/><path d="M6.2 7h11.6l-.9 9.5a1.5 1.5 0 0 1-1.5 1.3H8.6a1.5 1.5 0 0 1-1.5-1.3L6.2 7z" fill="currentColor"/><path d="M9 7V5.5a3 3 0 0 1 6 0V7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/><path d="M9.5 12.5l1.7 1.7 3.3-3.4" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
            'revenue' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><rect x="2.5" y="5.5" width="19" height="13" rx="3" fill="currentColor" opacity="0.28"/><rect x="2.5" y="8" width="19" height="10.5" rx="2.5" fill="currentColor"/><rect x="14.5" y="11.5" width="7" height="3.8" rx="1.6" fill="#ffffff" opacity="0.92"/><circle cx="16.8" cy="13.4" r="1" fill="currentColor"/></svg>',
            'ads' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M4 10.5a2 2 0 0 1 2-2h3.5L18 4.5v13l-8.5-4H6a2 2 0 0 1-2-2v-1z" fill="currentColor"/><path d="M7.5 13.5l1.4 5.2a1.3 1.3 0 0 0 2.5-.5l-.7-4.7H7.5z" fill="currentColor" opacity="0.45"/><path d="M20 8.5a4.2 4.2 0 0 1 0 5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>',
            'voucher' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M3 7.5A2 2 0 0 1 5 5.5h14a2 2 0 0 1 2 2v2.2a2.3 2.3 0 0 0 0 4.6v2.2a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-2.2a2.3 2.3 0 0 0 0-4.6V7.5z" fill="currentColor"/><circle cx="9.5" cy="9.8" r="1.2" fill="#ffffff"/><circle cx="14.5" cy="14.2" r="1.2" fill="#ffffff"/><path d="M14.5 9.5l-5 5" stroke="#ffffff" stroke-width="1.9" stroke-linecap="round"/></svg>',
            'promo' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M12 2.5l2.7 5.5 6.1.9-4.4 4.3 1 6.1L12 16.4l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 2.5z" fill="currentColor"/><circle cx="12" cy="11.5" r="2.4" fill="#ffffff" opacity="0.9"/></svg>',
            'banner' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><rect x="3" y="4.5" width="18" height="15" rx="3" fill="currentColor" opacity="0.26"/><path d="M4.5 17.5l4.8-5.4a1.2 1.2 0 0 1 1.8 0l2.6 2.9 2-2.1a1.2 1.2 0 0 1 1.8 0l2 2.3v2.3a1.5 1.5 0 0 1-1.5 1.5H6a1.5 1.5 0 0 1-1.5-1.5z" fill="currentColor"/><circle cx="8.5" cy="9" r="1.7" fill="currentColor"/></svg>',
            'eye' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M2.2 12C4.2 7.8 7.8 5.5 12 5.5s7.8 2.3 9.8 6.5c-2 4.2-5.6 6.5-9.8 6.5S4.2 16.2 2.2 12z" fill="currentColor" opacity="0.28"/><circle cx="12" cy="12" r="3.6" fill="currentColor"/><circle cx="12" cy="12" r="1.4" fill="#ffffff"/></svg>',
            'click' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M6.5 3.5l12 7.2-5.3 1.8-2.2 5.5-4.5-14.5z" fill="currentColor"/><path d="M13.5 13.5l5 5" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" opacity="0.55"/></svg>',
            'percent' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9.5" fill="currentColor" opacity="0.24"/><path d="M15.5 8.5l-7 7" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/><circle cx="9" cy="9" r="1.8" fill="currentColor"/><circle cx="15" cy="15" r="1.8" fill="currentColor"/></svg>',
            'flash' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M13.5 2L4.5 13.5h6.5L9.8 22l9.7-12h-6.4L13.5 2z" fill="currentColor"/></svg>',
            'check' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9.5" fill="currentColor" opacity="0.25"/><circle cx="12" cy="12" r="7" fill="currentColor"/><path d="M8.8 12.2l2.1 2.1 4.3-4.5" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        ];
        return $icons[$key] ?? $icons['promo'];
    }
}

if (!function_exists('primary_banner_image')) {
    /** Ambil gambar Banner #1 aktif dari DB (disinkronkan dengan Kelola Banner di Admin Panel). */
    function primary_banner_image(): string
    {
        $fallback = 'https://commons.wikimedia.org/wiki/Special:FilePath/Batik%20Artisan%20Applying%20Wax%20with%20Canting%20in%20Trusmi%20Cirebon%20Indonesia.jpg?width=1200';
        try {
            $conn = require BASE_PATH . '/app/config/database.php';
            $row = $conn->query("SELECT image FROM banners WHERE is_active = 1 AND image IS NOT NULL AND TRIM(image) <> '' ORDER BY sort_order ASC, id ASC LIMIT 1")->fetch_assoc();
            if ($row && !empty($row['image'])) {
                $img = trim((string) $row['image']);
                if (strpos($img, 'http') === 0 || strpos($img, 'data:image/') === 0) {
                    return $img;
                }
            }
        } catch (Throwable $e) {
            // Fallback bila query gagal
        }
        return $fallback;
    }
}

/** Atribut <img> lengkap: src + onerror berantai (foto UMKM cadangan -> placeholder). */
if (!function_exists('product_img_attrs')) {
    function product_img_attrs(array $p): string
    {
        $catSlug = $p['category_slug'] ?? '';
        $src = product_image($p['image'] ?? null, $p['slug'] ?? '', $p['name'] ?? '', $catSlug);
        return 'src="' . e($src) . '"'
            . ' alt="' . e($p['name'] ?? 'Produk UMKM') . '"'
            . ' data-fallback="' . e(product_fallback_image($catSlug)) . '"'
            . ' onerror="imgFallback(this)"';
    }
}

/** Foto produk studio bersih & seragam untuk seluruh kategori (sinkron real-time dengan DB categories.icon untuk Beranda, Favorit & Admin). */
if (!function_exists('category_icon_url')) {
    function category_icon_url(string $slug): string
    {
        static $dbIcons = null;
        if ($dbIcons === null) {
            $dbIcons = [];
            try {
                $conn = require BASE_PATH . '/app/config/database.php';
                $res = $conn->query('SELECT slug, icon FROM categories');
                while ($res && ($r = $res->fetch_assoc())) {
                    $ic = trim((string) ($r['icon'] ?? ''));
                    if ($ic !== '' && (strpos($ic, 'data:image/') === 0 || strpos($ic, 'http') === 0)) {
                        $dbIcons[(string) $r['slug']] = $ic;
                    }
                }
            } catch (Throwable $e) {
                $dbIcons = [];
            }
        }
        if ($slug !== '' && isset($dbIcons[$slug])) {
            return $dbIcons[$slug];
        }

        $u = static function ($id) { return "https://images.unsplash.com/{$id}?w=240&h=240&fit=crop&q=85"; };
        $map = [
            ''             => $u('photo-1596755094514-f87e34085b2c'),
            'fashion'      => $u('photo-1596755094514-f87e34085b2c'),
            'makanan'      => $u('photo-1565299624946-b28f40a0ae38'),
            'minuman'      => $u('photo-1559056199-641a0ac8b55e'),
            'kerajinan'    => $u('photo-1590874103328-eac38a683ce7'),
            'rumah-tangga' => $u('photo-1578749556568-bc2c40e68b61'),
            'kecantikan'   => $u('photo-1556228578-0d85b1a4d571'),
            'pertanian'    => $u('photo-1587049352851-8d4e89133924'),
            'aksesoris'    => $u('photo-1523275335684-37898b6baf30'),
            'mainan'       => $u('photo-1587654780291-39c9404d746b'),
            'olahraga'     => $u('photo-1542291026-7eec264c27ff'),
        ];
        return $map[$slug] ?? $u('photo-1553062407-98eeb64c6a62');
    }
}

/** Deretan shortcut layanan (ikon flat Shopee) + seluruh 10 kategori berfoto studio bersih. */
if (!function_exists('tokopedia_shortcuts')) {
    function tokopedia_shortcuts(): array
    {
        return [
            ['label' => 'Pulsa & Tagihan', 'bg' => '#FFFFFF', 'svg' => 'pulsa',   'ppob' => 'pulsa'],
            ['label' => 'Listrik PLN',     'bg' => '#FFFFFF', 'svg' => 'pln',     'ppob' => 'pln'],
            ['label' => 'UMKM Mall',       'bg' => '#FFFFFF', 'svg' => 'mall',    'href' => '#for-you-feed'],
            ['label' => 'Pilih Lokal',     'bg' => '#FFFFFF', 'svg' => 'lokal',   'cat'  => ''],
            ['label' => 'Gratis Ongkir',   'bg' => '#FFFFFF', 'svg' => 'voucher', 'href' => '#promo-section'],
            ['label' => 'Fashion',         'bg' => '#F7F8FA', 'img' => category_icon_url('fashion'),      'cat' => 'fashion'],
            ['label' => 'Makanan',         'bg' => '#F7F8FA', 'img' => category_icon_url('makanan'),      'cat' => 'makanan'],
            ['label' => 'Minuman',         'bg' => '#F7F8FA', 'img' => category_icon_url('minuman'),      'cat' => 'minuman'],
            ['label' => 'Kerajinan',       'bg' => '#F7F8FA', 'img' => category_icon_url('kerajinan'),    'cat' => 'kerajinan'],
            ['label' => 'Rumah Tangga',    'bg' => '#F7F8FA', 'img' => category_icon_url('rumah-tangga'), 'cat' => 'rumah-tangga'],
            ['label' => 'Kecantikan',      'bg' => '#F7F8FA', 'img' => category_icon_url('kecantikan'),   'cat' => 'kecantikan'],
            ['label' => 'Pertanian',       'bg' => '#F7F8FA', 'img' => category_icon_url('pertanian'),    'cat' => 'pertanian'],
            ['label' => 'Aksesoris',       'bg' => '#F7F8FA', 'img' => category_icon_url('aksesoris'),    'cat' => 'aksesoris'],
            ['label' => 'Mainan',          'bg' => '#F7F8FA', 'img' => category_icon_url('mainan'),       'cat' => 'mainan'],
            ['label' => 'Olahraga',        'bg' => '#F7F8FA', 'img' => category_icon_url('olahraga'),     'cat' => 'olahraga'],
        ];
    }
}

/** Atribut tampilan kartu produk gaya Tokopedia (diskon badge, rating, bonus voucher, COD). */
if (!function_exists('tokopedia_card_meta')) {
    function tokopedia_card_meta(array $p): array
    {
        $id = (int) ($p['id'] ?? 1);
        $discounts = [15, 22, 18, 25, 12, 30, 20, 14, 10, 28, 24, 16, 19, 26, 21, 32, 17, 15, 29, 23];
        $ratings   = ['4.9', '5.0', '4.8', '4.9', '5.0', '4.9', '4.8', '5.0', '4.9', '4.9'];
        $disc      = $discounts[($id - 1) % count($discounts)];
        $rating    = $ratings[($id - 1) % count($ratings)];
        $bonuses   = [8, 10, 5, 12, 8, 10, 6, 10, 15, 5];
        return [
            'discount' => $disc,
            'rating'   => $rating,
            'bonus'    => $bonuses[($id - 1) % count($bonuses)],
            'cod'      => ($id % 2 === 1),
            'is_new'   => ($id % 3 === 0),
        ];
    }
}

/** Foto produk representatif untuk kotak KATEGORI (tanpa emoji). */
if (!function_exists('category_photo')) {
    function category_photo(array $cat): string
    {
        $slug = $cat['slug'] ?? '';
        $icon = trim((string) ($cat['icon'] ?? ''));
        if ($icon !== '' && preg_match('#^https?://#', $icon)) {
            return $icon;
        }
        $w = 'https://commons.wikimedia.org/wiki/Special:FilePath/';
        $u = static function ($id) { return "https://images.unsplash.com/{$id}?w=300&h=300&fit=crop&q=80"; };
        $map = [
            'fashion'      => $w . 'Batik%20pedalaman%20-%20parang%20klithik.JPG?width=300',
            'makanan'      => $u('photo-1599490659213-e2b9527bd087'),
            'minuman'      => $u('photo-1447933601403-0c6688de566e'),
            'kerajinan'    => $u('photo-1590874103328-eac38a683ce7'),
            'rumah-tangga' => $u('photo-1610701596007-11502861dcfa'),
            'kecantikan'   => $u('photo-1526947425960-945c6e72858f'),
            'pertanian'    => $w . 'Malasari%20gula%20aren.jpg?width=300',
            'aksesoris'    => $u('photo-1549298916-b41d501d3772'),
            'mainan'       => $u('photo-1596461404969-9ae70f2830c1'),
            'olahraga'     => $u('photo-1517836357463-d25dfeac3438'),
        ];
        return $map[$slug] ?? product_fallback_image($slug);
    }
}

/** Daftar 10 menu cepat Layanan Rakyat & PPOB (ikon PNG dari Icons8 CDN, tanpa emoji). */
if (!function_exists('ppob_services')) {
    function ppob_services(): array
    {
        return [
            ['key' => 'lokal',    'label' => 'SIRakyat Pilih Lokal', 'icon' => 'https://img.icons8.com/fluency/96/indonesia.png',        'type' => 'link', 'href' => '#katalog-umkm'],
            ['key' => 'pln',      'label' => 'Listrik PLN & Token',  'icon' => 'https://img.icons8.com/fluency/96/lightning-bolt.png',   'type' => 'ppob', 'placeholder' => 'Masukkan ID Pelanggan / No. Meter PLN (11-12 digit)'],
            ['key' => 'pulsa',    'label' => 'Pulsa & Paket Data',   'icon' => 'https://img.icons8.com/fluency/96/iphone-x.png',         'type' => 'ppob', 'placeholder' => 'Masukkan Nomor HP (contoh: 0812xxxx)'],
            ['key' => 'pdam',     'label' => 'Tagihan Air PDAM',     'icon' => 'https://img.icons8.com/fluency/96/water.png',            'type' => 'ppob', 'placeholder' => 'Masukkan Nomor Pelanggan PDAM Daerah'],
            ['key' => 'bpjs',     'label' => 'BPJS Kesehatan',       'icon' => 'https://img.icons8.com/fluency/96/hospital-2.png',       'type' => 'ppob', 'placeholder' => 'Masukkan Nomor VA Keluarga BPJS (13 digit)'],
            ['key' => 'internet', 'label' => 'Internet & TV Kabel',  'icon' => 'https://img.icons8.com/fluency/96/wifi.png',             'type' => 'ppob', 'placeholder' => 'Masukkan Nomor Pelanggan IndiHome / Biznet / TV'],
            ['key' => 'cod',      'label' => 'Bayar Di Tempat',      'icon' => 'https://img.icons8.com/fluency/96/cash-on-delivery.png', 'type' => 'link', 'href' => '#promo-section'],
            ['key' => 'ongkir',   'label' => 'Gratis Ongkir UMKM',   'icon' => 'https://img.icons8.com/fluency/96/free-shipping.png',    'type' => 'link', 'href' => '#promo-section'],
            ['key' => 'mitra',    'label' => 'Buka Toko UMKM',       'icon' => 'https://img.icons8.com/fluency/96/shop.png',             'type' => 'link', 'href' => BASE_URL . '/auth/register'],
            ['key' => 'promo',    'label' => 'Semua Promo & Voucher','icon' => 'https://img.icons8.com/fluency/96/discount.png',         'type' => 'link', 'href' => '#promo-section'],
        ];
    }
}

/**
 * Konten detail produk UMKM yang kaya, informatif, dan meyakinkan.
 */
if (!function_exists('product_content')) {
    function product_content(array $p): array
    {
        $city = $p['city'] ?? 'Nusantara';
        $store = $p['store_name'] ?? 'Mitra UMKM';
        $name = $p['name'] ?? 'Produk UMKM';
        $dbDesc = trim((string) ($p['description'] ?? ''));
        $key = canonical_product_key($p);

        $rich = [
            'batik-tulis-pekalongan-motif-parang' => [
                'Batik tulis motif Parang merupakan salah satu warisan motif klasik Nusantara yang melambangkan keteguhan hati, kesinambungan, dan semangat pantang menyerah. Setiap helai kain dilukis manual menggunakan canting dan malam panas oleh tangan terampil pembatik ' . $city . ', menjadikan setiap goresannya unik dan bernilai seni tinggi.',
                'Menggunakan bahan katun primissima pilihan yang adem, halus di kulit, serta pewarna berkualitas yang tahan luntur. Proses pembuatannya melewati tahapan nyanting, pencelupan warna berlapis, hingga pelorodan malam secara teliti.',
            ],
            'kopi-gayo-arabika-250g' => [
                'Kopi Arabika Gayo dipetik merah (petik pilih) langsung oleh petani lokal di dataran tinggi Aceh Tengah pada ketinggian 1.200–1.500 mdpl. Diproses dengan metode semi-washed khas Gayo yang menghasilkan karakter rasa bersih, body tebal, keasaman seimbang, serta aroma rempah dan cokelat manis.',
                'Disangrai secara artisan dalam batch kecil (medium roast) untuk menjaga kesegaran biji kopi. Sangat nikmat diseduh menggunakan metode pour over (V60), French press, tubruk, maupun mesin espresso.',
            ],
            'tas-anyaman-rotan-bulat' => [
                'Tas selempang bulat dari anyaman rotan alami pilihan karya pengrajin lokal ' . $city . '. Dianyam rapat secara handmade kemudian melalui proses pengasapan alami sehingga menghasilkan warna hangat yang estetik, kokoh, sekaligus ringan dibawa bepergian.',
                'Dilengkapi kancing pengait dan tali selempang yang nyaman serta bagian dalam berlapis kain motif tradisional. Cocok melengkapi gaya kasual harian maupun liburan.',
            ],
            'keripik-tempe-renyah-200g' => [
                'Keripik tempe tipis renyah khas sentra UMKM ' . $city . ' yang diolah dari kedelai pilihan berkualitas dan ragi murni, dibalut bumbu rempah tradisional seperti ketumbar, bawang putih, dan daun jeruk segar tanpa tambahan bahan pengawet.',
                'Digoreng dengan suhu terkontrol dan ditiriskan hingga kering sehingga tidak berminyak dan tahan renyah lebih lama. Camilan gurih kaya protein nabati yang pas menemani waktu santai keluarga.',
            ],
            'sambal-roa-botol-150g' => [
                'Sambal Roa khas Manado yang diracik dari suwiran ikan roa asap pilihan dari perairan Sulawesi Utara, dipadukan dengan cabai rawit segar, bawang merah, bawang putih, dan tomat pilihan.',
                'Dimasak perlahan menggunakan resep autentik rumahan hingga menghasilkan cita rasa pedas gurih dengan aroma smokey yang menggugah selera. Dikemas higienis dalam botol bersegel, siap disantap bersama nasi hangat, bubur Manado, mi, maupun gorengan.',
            ],
            'sepatu-kulit-kasual-pria' => [
                'Sepatu kasual pria berbahan kulit sapi asli (full grain leather) hasil karya pengrajin kulit berpengalaman di ' . $city . '. Jahitan sol rapi dan presisi memberikan daya tahan tinggi sekaligus tampilan elegan untuk aktivitas kerja maupun santai.',
                'Dilengkapi bantalan insole empuk yang menopang telapak kaki dengan nyaman sepanjang hari serta outsole karet anti-slip yang kokoh di berbagai permukaan jalan.',
            ],
            'vas-gerabah-kasongan' => [
                'Vas gerabah tanah liat estetik hasil karya tangan pengrajin Desa Wisata Kasongan, Bantul — sentra keramik tradisional kebanggaan Yogyakarta. Dibentuk secara manual di atas meja putar lalu dibakar pada suhu tinggi agar padat, kokoh, dan tahan lama.',
                'Sentuhan tekstur natural dengan gradasi warna terakota dan krem lembut menjadikannya aksen dekorasi yang hangat untuk meja ruang tamu, sudut ruangan, maupun wadah rangkaian bunga kering.',
            ],
            'madu-hutan-asli-500ml' => [
                'Madu hutan murni 100% yang dipanen secara lestari dari sarang lebah hutan liar (Apis dorsata) di pedalaman ' . $city . ' tanpa proses pemanasan berlebih maupun campuran pemanis buatan.',
                'Memiliki warna keemasan alami, tekstur kental yang pas, serta perpaduan rasa manis segar dari nektar multikultur bunga hutan. Kaya enzim dan antioksidan alami untuk menjaga daya tahan tubuh setiap hari.',
            ],
            'kain-tenun-ikat-sumba' => [
                'Kain Tenun Ikat tradisional yang ditenun helai demi helai menggunakan alat tenun bukan mesin (ATBM) oleh para penenun perempuan di ' . $city . '. Pewarnaannya meramu bahan-bahan alam seperti akar mengkudu, daun nila/tarum, dan kulit kayu lokal.',
                'Setiap motif menyimpan filosofi budaya Sumba yang luhur dan dikerjakan dengan ketekunan tinggi selama berminggu-minggu. Ideal dijadikan busana etnik premium, selendang, koleksi wastra Nusantara, maupun dekorasi interior.',
            ],
            'gula-aren-organik-500g' => [
                'Gula aren cetak organik yang disadap langsung dari nira pohon aren pilihan di lereng pegunungan ' . $city . '. Dimasak perlahan secara tradisional tanpa bahan pengawet, pemutih, maupun campuran gula rafinasi.',
                'Menghasilkan tekstur padat yang mudah diiris serta manis legit dengan aroma karamel alami yang khas. Sangat cocok untuk seduhan kopi susu gula aren, wedang jahe, kolak, cendol, hingga aneka kue tradisional.',
            ],
            'virgin-coconut-oil-250ml' => [
                'Virgin Coconut Oil (VCO) murni yang diekstraksi dengan metode cold-pressed dari daging kelapa segar pilihan petani lokal ' . $city . ', tanpa pemanasan tinggi dan tanpa bahan kimia.',
                'Menjaga kandungan asam laurat dan vitamin E alami, beraroma kelapa lembut, baik untuk dikonsumsi langsung maupun perawatan kelembapan kulit dan rambut.',
            ],
        ];

        $specs = [
            'batik-tulis-pekalongan-motif-parang' => ['Bahan Utama' => 'Katun Primissima Halus', 'Ukuran Kain' => '± 240 × 115 cm', 'Proses' => '100% Batik Tulis Canting', 'Asal Daerah' => 'Pekalongan, Jawa Tengah'],
            'kopi-gayo-arabika-250g'              => ['Berat Bersih' => '250 gram', 'Varietas' => '100% Arabika Gayo', 'Profil Sangrai' => 'Medium Roast (Artisan)', 'Asal Daerah' => 'Aceh Tengah, NAD'],
            'tas-anyaman-rotan-bulat'             => ['Bahan Utama' => 'Rotan Alami & Lining Kain', 'Diameter' => '± 20 cm (Tebal ± 8 cm)', 'Pembuatan' => 'Anyaman Tangan (Handmade)', 'Asal Daerah' => 'Cirebon, Jawa Barat'],
            'keripik-tempe-renyah-200g'           => ['Berat Bersih' => '200 gram', 'Komposisi' => 'Tempe Kedelai, Rempah Alami', 'Kemasan' => 'Standing Pouch Ziplock', 'Asal Daerah' => 'Malang, Jawa Timur'],
            'sambal-roa-botol-150g'               => ['Berat Bersih' => '150 gram', 'Komposisi' => 'Ikan Roa Asap, Cabai, Bawang', 'Kemasan' => 'Botol Segel Higienis', 'Asal Daerah' => 'Manado, Sulawesi Utara'],
            'sepatu-kulit-kasual-pria'            => ['Material Upper' => '100% Kulit Sapi Asli', 'Outsole' => 'Rubber Anti-Slip Jahit', 'Pilihan Ukuran' => '39 / 40 / 41 / 42 / 43', 'Asal Daerah' => 'Garut, Jawa Barat'],
            'vas-gerabah-kasongan'                => ['Material' => 'Tanah Liat Bakar Pilihan', 'Dimensi' => 'Tinggi ± 26 cm, Diameter ± 14 cm', 'Finishing' => 'Natural Matte Terracotta', 'Asal Daerah' => 'Kasongan, Bantul - DIY'],
            'madu-hutan-asli-500ml'               => ['Isi Bersih' => '500 ml', 'Jenis Madu' => 'Madu Hutan Liar Murni (Raw)', 'Kemasan' => 'Botol Kaca Food Grade', 'Asal Daerah' => 'Sumbawa, NTB'],
            'kain-tenun-ikat-sumba'               => ['Material' => 'Benang Katun & Pewarna Alam', 'Ukuran Kain' => '± 220 × 110 cm', 'Teknik' => 'Tenun Ikat Tradisional ATBM', 'Asal Daerah' => 'Sumba Timur, NTT'],
            'gula-aren-organik-500g'              => ['Berat Bersih' => '500 gram', 'Komposisi' => '100% Nira Aren Murni Organik', 'Bentuk' => 'Cetak Batok Tradisional', 'Asal Daerah' => 'Banyumas, Jawa Tengah'],
            'virgin-coconut-oil-250ml'            => ['Isi Bersih' => '250 ml', 'Metode' => 'Cold-Pressed Murni', 'Kemasan' => 'Botol Food Grade', 'Asal Daerah' => $city],
        ];

        $care = [
            'batik-tulis-pekalongan-motif-parang' => 'Cuci lembut dengan tangan menggunakan lerak atau sampo bayi, jangan diperas keras, dan jemur di tempat teduh (hindari sinar matahari langsung). Setrika suhu sedang dilapisi kain tipis.',
            'kopi-gayo-arabika-250g'              => 'Simpan kemasan di tempat sejuk, kering, dan kedap udara. Hindarkan dari paparan sinar matahari langsung agar aroma kopi tetap terjaga optimal.',
            'tas-anyaman-rotan-bulat'             => 'Bersihkan debu dengan kuas halus atau lap sedikit lembap, lalu angin-anginkan hingga kering. Simpan di tempat kering agar rotan tetap awet dan tidak lembap.',
            'keripik-tempe-renyah-200g'           => 'Rapatkan kembali ziplock setiap selesai dikonsumsi dan simpan di suhu ruang yang sejuk agar keripik tetap renyah.',
            'sambal-roa-botol-150g'               => 'Gunakan sendok bersih dan kering saat mengambil sambal. Setelah segel dibuka, simpan di dalam kulkas agar kualitas rasa bertahan lebih lama.',
            'sepatu-kulit-kasual-pria'            => 'Bersihkan permukaan sepatu dengan kain lembut, oleskan kondisioner/semir kulit secara berkala, dan simpan di tempat bersirkulasi udara baik.',
            'vas-gerabah-kasongan'                => 'Cukup dilap menggunakan kain kering atau sedikit lembap. Letakkan pada permukaan datar yang stabil dan hindarkan dari benturan keras.',
            'madu-hutan-asli-500ml'               => 'Simpan di suhu ruang yang sejuk dan tertutup rapat (tidak perlu disimpan di lemari pendingin agar tekstur madu tidak mengkristal).',
            'kain-tenun-ikat-sumba'               => 'Cuci manual dengan air dingin menggunakan lerak tanpa pemutih dan tanpa mesin cuci. Jemur membentang di tempat teduh serta simpan di tempat kering.',
            'gula-aren-organik-500g'              => 'Simpan di dalam wadah kedap udara pada suhu ruang yang kering atau di dalam lemari pendingin agar tidak mudah lembap.',
            'virgin-coconut-oil-250ml'            => 'Simpan di suhu ruang terhindar dari matahari langsung. Pembekuan alami di bawah 24°C adalah tanda kemurnian VCO dan akan mencair kembali di suhu ruang.',
        ];

        $reviews = [
            'batik-tulis-pekalongan-motif-parang' => [
                ['name' => 'Rina Wulandari', 'rating' => 5, 'date' => '2 hari lalu', 'comment' => 'Goresan cantingnya rapi sekali, kain katunnya adem dipakai seharian. Pengemasan dari Pekalongan juga aman.'],
                ['name' => 'Hendra Wijaya',  'rating' => 5, 'date' => '1 minggu lalu', 'comment' => 'Motif parangnya tegas dan berwibawa, 100% batik tulis asli bukan printing. Sangat puas!'],
            ],
            'kopi-gayo-arabika-250g' => [
                ['name' => 'Dimas Pratama', 'rating' => 5, 'date' => '3 hari lalu', 'comment' => 'Begitu kemasan dibuka aromanya langsung harum semerbak. Diseduh V60 notes cokelat dan rempahnya keluar banget.'],
                ['name' => 'Ayu Kartika',   'rating' => 5, 'date' => '2 minggu lalu', 'comment' => 'Roast date masih segar, body tebal tapi tetap nyaman di lambung. Langganan terus di toko ini.'],
            ],
            'tas-anyaman-rotan-bulat' => [
                ['name' => 'Nadia Putri',   'rating' => 5, 'date' => '4 hari lalu', 'comment' => 'Anyamannya halus dan kokoh, bagian dalamnya ada furing batik yang cantik. Muat HP dan dompet.'],
                ['name' => 'Siska Amelia',  'rating' => 5, 'date' => '2 minggu lalu', 'comment' => 'Ringan dipakai jalan-jalan dan warnanya natural estetik persis foto.'],
            ],
            'keripik-tempe-renyah-200g' => [
                ['name' => 'Fajar Nugroho', 'rating' => 5, 'date' => '1 hari lalu', 'comment' => 'Irisannya tipis, renyah banget dan tidak berminyak. Bumbu daun jeruknya terasa pas!'],
                ['name' => 'Dewi Lestari',  'rating' => 5, 'date' => '5 hari lalu', 'comment' => 'Sampai dengan utuh karena pakai bubble wrap tebal. Cocok banget buat teman ngopi.'],
            ],
            'sambal-roa-botol-150g' => [
                ['name' => 'Kevin Tendean', 'rating' => 5, 'date' => '3 hari lalu', 'comment' => 'Suwiran ikan roanya melimpah, bukan cuma minyak dan cabai. Pedas gurih asapnya autentik Manado!'],
                ['name' => 'Maya Sari',     'rating' => 5, 'date' => '1 minggu lalu', 'comment' => 'Makan pakai nasi putih hangat saja sudah nikmat banget. Segel botol rapat anti bocor.'],
            ],
            'sepatu-kulit-kasual-pria' => [
                ['name' => 'Bagus Saputra', 'rating' => 5, 'date' => '5 hari lalu', 'comment' => 'Kulit asli Garut memang juara, lentur dan jahitan solnya rapi kuat. Ukuran 42 pas di kaki.'],
                ['name' => 'Arif Rahman',   'rating' => 5, 'date' => '2 minggu lalu', 'comment' => 'Dipakai kerja seharian empuk tidak bikin lecet. Kualitas lokal rasa internasional.'],
            ],
            'vas-gerabah-kasongan' => [
                ['name' => 'Larasati Ningrum', 'rating' => 5, 'date' => '2 hari lalu', 'comment' => 'Vasnya cantik dan tebal, warna terakotanya bikin ruang tamu jadi hangat. Packing kayu aman sampai tujuan.'],
                ['name' => 'Putra Mahendra',   'rating' => 5, 'date' => '1 minggu lalu', 'comment' => 'Kelihatan jelas sentuhan handmade khas Kasongan. Dipasang dried flowers langsung estetik.'],
            ],
            'madu-hutan-asli-500ml' => [
                ['name' => 'dr. Anita Rahma', 'rating' => 5, 'date' => '4 hari lalu', 'comment' => 'Madu murni asli, rasanya manis segar khas bunga hutan dan tidak bikin serik di tenggorokan.'],
                ['name' => 'Rizky Fadillah',  'rating' => 5, 'date' => '2 minggu lalu', 'comment' => 'Botol kaca dikemas ekstra aman. Rutin minum tiap pagi badan terasa lebih fit.'],
            ],
            'kain-tenun-ikat-sumba' => [
                ['name' => 'claudia Wijaya', 'rating' => 5, 'date' => '6 hari lalu', 'comment' => 'Karya seni luar biasa! Benangnya padat, warna alamnya teduh dan eksklusif sekali.'],
                ['name' => 'Bambang Sutrisno','rating' => 5, 'date' => '3 minggu lalu', 'comment' => 'Tenun ATBM asli bukan mesin, bangga bisa beli langsung dari pengrajin Sumba.'],
            ],
            'gula-aren-organik-500g' => [
                ['name' => 'Tari Kusuma',   'rating' => 5, 'date' => '2 hari lalu', 'comment' => 'Wangi arennya kuat dan bersih tanpa ampas. Buat bikin es kopi susu di rumah rasanya mirip kafe!'],
                ['name' => 'Yudi Kurniawan','rating' => 5, 'date' => '1 minggu lalu', 'comment' => 'Mudah disisir dengan pisau, manisnya legit alami tidak bikin enek.'],
            ],
        ];

        if (mb_strlen($dbDesc) >= 220) {
            $paragraphs = preg_split('/\R{2,}/', $dbDesc);
        } elseif (isset($rich[$key])) {
            $paragraphs = $rich[$key];
            if ($dbDesc !== '') array_unshift($paragraphs, $dbDesc);
        } else {
            $cat = $p['category_name'] ?? 'produk unggulan';
            $paragraphs = [
                ($dbDesc !== '' ? $dbDesc . ' ' : '') . "{$name} merupakan produk {$cat} pilihan karya pengrajin lokal {$city} yang dibuat menggunakan bahan baku berkualitas dengan standar pengerjaan yang teliti.",
                "Setiap pembelian produk ini turut memberdayakan pelaku usaha mikro, kecil, dan menengah serta melestarikan kearifan lokal Nusantara.",
            ];
        }

        $defaultReviews = [
            ['name' => 'Budi Santoso', 'rating' => 5, 'date' => '3 hari lalu', 'comment' => 'Kualitas produk UMKM lokalnya sangat memuaskan, sesuai deskripsi dan pengemasan rapi.'],
            ['name' => 'Siti Aminah',  'rating' => 5, 'date' => '1 minggu lalu', 'comment' => 'Pengiriman cepat, penjual ramah, dan barang 100% asli buatan pengrajin daerah.'],
        ];

        return [
            'paragraphs' => $paragraphs,
            'specs'      => $specs[$key] ?? ['Kategori' => $p['category_name'] ?? '-', 'Asal UMKM' => $city, 'Mitra Toko' => $store],
            'care'       => $care[$key] ?? 'Simpan di tempat sejuk dan kering serta ikuti petunjuk perawatan pada kemasan agar kualitas produk tetap terjaga.',
            'guarantee'  => "Jaminan 100% Produk Asli UMKM Nusantara — dikemas dan dikirim langsung oleh {$store} ({$city}) yang telah terverifikasi di SIRakyat Marketplace.",
            'reviews'    => $reviews[$key] ?? $defaultReviews,
        ];
    }
}


/**
 * Daftar contoh ulasan lengkap (beserta foto, status Verified/Not Verified, dan variasi rating)
 * untuk tampilan Rating & Reviews gaya marketplace modern.
 */
if (!function_exists('product_showcase_reviews')) {
    function product_showcase_reviews(array $p, array $dbReviews = []): array
    {
        $mainPhoto = product_image($p['image'] ?? null, $p['slug'] ?? '', $p['name'] ?? '', $p['category_slug'] ?? '');
        $catSlug   = $p['category_slug'] ?? '';
        $city      = $p['city'] ?? 'Nusantara';
        $pName     = $p['name'] ?? 'Produk UMKM';

        $extraByCat = [
            'fashion'      => [
                'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=400&h=400&fit=crop&q=80',
                'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=400&h=400&fit=crop&q=80',
            ],
            'minuman'      => [
                'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?w=400&h=400&fit=crop&q=80',
                'https://images.unsplash.com/photo-1447933601403-0c6688de566e?w=400&h=400&fit=crop&q=80',
            ],
            'makanan'      => [
                'https://commons.wikimedia.org/wiki/Special:FilePath/Keripik%20tempe%20Lombok.JPG?width=400',
                'https://commons.wikimedia.org/wiki/Special:FilePath/Rendang%20daging%20sapi%20asli%20Padang.JPG?width=400',
            ],
            'kerajinan'    => [
                'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?w=400&h=400&fit=crop&q=80',
                'https://images.unsplash.com/photo-1610701596007-11502861dcfa?w=400&h=400&fit=crop&q=80',
            ],
            'rumah-tangga' => [
                'https://images.unsplash.com/photo-1578749556568-bc2c40e68b61?w=400&h=400&fit=crop&q=80',
                'https://images.unsplash.com/photo-1584589167171-541ce45f1eea?w=400&h=400&fit=crop&q=80',
            ],
            'kecantikan'   => [
                'https://images.unsplash.com/photo-1556228578-0d85b1a4d571?w=400&h=400&fit=crop&q=80',
                'https://images.unsplash.com/photo-1611930022073-b7a4ba5fcccd?w=400&h=400&fit=crop&q=80',
            ],
        ];
        $extras = $extraByCat[$catSlug] ?? [
            'https://images.unsplash.com/photo-1606722590583-6951b5ea92ad?w=400&h=400&fit=crop&q=80',
            'https://images.unsplash.com/photo-1565193566173-7a0ee3dbe261?w=400&h=400&fit=crop&q=80',
        ];

        $list = [];
        foreach ($dbReviews as $idx => $r) {
            $list[] = [
                'name'     => $r['name'] ?? 'Pembeli SIRakyat',
                'rating'   => max(1, min(5, (int) ($r['rating'] ?? 5))),
                'date'     => !empty($r['created_at']) ? date('d M Y', strtotime($r['created_at'])) : '3 hari lalu',
                'days_ago' => $idx + 1,
                'verified' => true,
                'comment'  => $r['comment'] ?? '',
                'photos'   => $idx === 0 ? [$mainPhoto, $extras[0]] : [],
                'avatar'   => 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=100&h=100&fit=crop&q=80',
            ];
        }

        $samples = [
            [
                'name'     => 'Serena Wulandari',
                'rating'   => 5,
                'date'     => '5 hari lalu',
                'days_ago' => 5,
                'verified' => true,
                'comment'  => "Produk {$pName} luar biasa bagus! Kualitas pengerjaan pengrajin {$city} benar-benar rapi, sesuai foto, dan pengemasan sangat aman sampai rumah. Pasti beli lagi di toko ini.",
                'photos'   => [$mainPhoto, $extras[0], $extras[1]],
                'avatar'   => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop&q=80',
            ],
            [
                'name'     => 'Dimas Pratama',
                'rating'   => 5,
                'date'     => '1 minggu lalu',
                'days_ago' => 8,
                'verified' => true,
                'comment'  => "Sangat puas belanja produk UMKM lokal di sini. Bahannya terasa premium, pengiriman gratis ongkir cepat banget (2 hari sudah sampai), dan penjualnya ramah menjawab pertanyaan.",
                'photos'   => [$mainPhoto, $extras[1]],
                'avatar'   => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop&q=80',
            ],
            [
                'name'     => 'Nadia Putri K.',
                'rating'   => 4,
                'date'     => '2 minggu lalu',
                'days_ago' => 14,
                'verified' => true,
                'comment'  => "Barang asli buatan lokal dari {$city}, kualitas sesuai harga dan kemasan rapi. Pengiriman sedikit tertahan sehari di ekspedisi tapi barang tiba mulus tanpa cacat.",
                'photos'   => [$mainPhoto],
                'avatar'   => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&h=100&fit=crop&q=80',
            ],
            [
                'name'     => 'Hendra Wijaya',
                'rating'   => 5,
                'date'     => '3 minggu lalu',
                'days_ago' => 21,
                'verified' => true,
                'comment'  => "Sudah beberapa kali beli oleh-oleh dan produk lokal di SIRakyat, {$pName} ini salah satu yang paling recommended. Cocok juga buat hadiah keluarga.",
                'photos'   => [],
                'avatar'   => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100&h=100&fit=crop&q=80',
            ],
            [
                'name'     => 'Raka Saputra',
                'rating'   => 4,
                'date'     => '1 bulan lalu',
                'days_ago' => 30,
                'verified' => false,
                'comment'  => "Kualitas keseluruhan oke banget untuk mendukung produk UMKM Nusantara. Semoga ke depan pilihan varian dan stoknya semakin banyak lagi.",
                'photos'   => [$extras[0], $mainPhoto],
                'avatar'   => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&h=100&fit=crop&q=80',
            ],
        ];

        return array_merge($list, $samples);
    }
}


/**
 * Daftar kanal pembayaran resmi SIRakyat Marketplace (Transfer Bank, E-Wallet & COD).
 */
if (!function_exists('payment_channels')) {
    function payment_channels(): array
    {
        $w = 'https://commons.wikimedia.org/wiki/Special:FilePath/';
        $f = BASE_URL . '/public/img/payment/';
        return [
            'bank_transfer' => [
                'BCA'     => ['name' => 'Bank BCA',     'number' => '8820 4519 0012',     'holder' => 'SIRakyat Marketplace', 'badge' => 'Transfer Bank', 'logo' => $w . 'Bank_Central_Asia.svg?width=200',      'fallback' => $f . 'bca.svg'],
                'BRI'     => ['name' => 'Bank BRI',     'number' => '0341 0100 8821 509', 'holder' => 'SIRakyat Marketplace', 'badge' => 'Transfer Bank', 'logo' => $w . 'BRI_2020.svg?width=200',               'fallback' => $f . 'bri.svg'],
                'Mandiri' => ['name' => 'Bank Mandiri', 'number' => '1330 0194 8271 0',   'holder' => 'SIRakyat Marketplace', 'badge' => 'Transfer Bank', 'logo' => $w . 'Bank_Mandiri_logo_2016.svg?width=200', 'fallback' => $f . 'mandiri.svg'],
            ],
            'ewallet' => [
                'OVO'   => ['name' => 'OVO',   'number' => '0812-8899-1001', 'holder' => 'SIRakyat Marketplace', 'badge' => 'E-Wallet', 'logo' => $w . 'Logo_ovo_purple.svg?width=200', 'fallback' => $f . 'ovo.svg'],
                'DANA'  => ['name' => 'DANA',  'number' => '0812-8899-1002', 'holder' => 'SIRakyat Marketplace', 'badge' => 'E-Wallet', 'logo' => $w . 'Logo_dana_blue.svg?width=200',  'fallback' => $f . 'dana.svg'],
                'GoPay' => ['name' => 'GoPay', 'number' => '0812-8899-1003', 'holder' => 'SIRakyat Marketplace', 'badge' => 'E-Wallet', 'logo' => $w . 'GoPay_logo.svg?width=200',      'fallback' => $f . 'gopay.svg'],
            ],
            'cod' => [
                'COD'   => ['name' => 'COD (Bayar di Tempat)', 'number' => '', 'holder' => 'Bayar tunai langsung ke kurir saat paket diterima', 'badge' => 'COD', 'logo' => 'https://img.icons8.com/fluency/96/cash-on-delivery.png', 'fallback' => $f . 'cod.svg'],
            ],
        ];
    }
}

/** Cari detail kanal pembayaran berdasarkan kategori & kode/nama metode. */
if (!function_exists('find_payment_channel')) {
    function find_payment_channel(?string $category, ?string $method): array
    {
        $channels = payment_channels();
        $cat = $category ?: 'bank_transfer';
        $met = trim((string) $method);

        if (isset($channels[$cat][$met])) {
            return $channels[$cat][$met];
        }
        foreach ($channels as $cKey => $list) {
            foreach ($list as $k => $info) {
                if (strcasecmp($k, $met) === 0 || strcasecmp($info['name'], $met) === 0 || stripos($met, $k) !== false) {
                    return $info;
                }
            }
        }
        return [
            'name'     => $met ?: 'Bank BCA',
            'number'   => '8820 4519 0012',
            'holder'   => 'SIRakyat Marketplace',
            'badge'    => 'Transfer Bank',
            'logo'     => 'https://commons.wikimedia.org/wiki/Special:FilePath/Bank_Central_Asia.svg?width=200',
            'fallback' => BASE_URL . '/public/img/payment/bca.svg',
        ];
    }
}

/** Label & kelas badge status pesanan yang konsisten untuk pembeli & penjual. */
if (!function_exists('order_status_meta')) {
    function order_status_meta(string $status, ?string $paymentProof = null): array
    {
        if ($status === 'pending' && !empty($paymentProof)) {
            return ['label' => 'Menunggu Verifikasi', 'buyer_cls' => 'is-paid', 'seller_cls' => 'is-warn'];
        }
        $map = [
            'pending'    => ['label' => 'Menunggu Pembayaran', 'buyer_cls' => 'is-pending',    'seller_cls' => 'is-warn'],
            'paid'       => ['label' => 'Menunggu Verifikasi', 'buyer_cls' => 'is-paid',       'seller_cls' => 'is-warn'],
            'processing' => ['label' => 'Diproses',            'buyer_cls' => 'is-processing', 'seller_cls' => 'is-blue'],
            'shipped'    => ['label' => 'Dikirim',             'buyer_cls' => 'is-shipped',    'seller_cls' => 'is-amber'],
            'completed'  => ['label' => 'Selesai',             'buyer_cls' => 'is-completed',  'seller_cls' => 'is-green'],
            'cancelled'  => ['label' => 'Dibatalkan',          'buyer_cls' => 'is-cancelled',  'seller_cls' => 'is-red'],
        ];
        return $map[$status] ?? ['label' => ucfirst($status), 'buyer_cls' => 'is-pending', 'seller_cls' => 'is-warn'];
    }
}
