<?php
/**
 * AdminModel: seluruh query database & auto-migrasi skema untuk Panel Admin SIRakyat Marketplace
 * (Dashboard KPI real-time, Manajemen Pengguna/Toko/Produk/Kategori/Pesanan/Transaksi,
 *  5 Modul Marketing: Ads/Iklan, Banner, Kode Voucher, Promo, Flash Sale,
 *  Monitoring Ulasan & Laporan, Laporan Pendapatan & Komisi, serta Pengaturan & Log).
 */
class AdminModel
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
        $this->ensureAdminSchema();
    }

    /** Pastikan seluruh tabel & kolom baru Marketing/Admin tersedia otomatis tanpa merusak data lama. */
    public function ensureAdminSchema(): void
    {
        static $done = false;
        if ($done) return;
        $done = true;

        try {
            // 1. Perluas tabel promos (Kode Voucher lengkap)
            $promoCols = [
                'discount_type'   => "ENUM('percent','fixed','free_shipping') NOT NULL DEFAULT 'percent' AFTER title",
                'discount_value'  => "DECIMAL(12,2) NOT NULL DEFAULT 0 AFTER discount_percent",
                'max_discount'    => "DECIMAL(12,2) NOT NULL DEFAULT 0 AFTER min_purchase",
                'quota'           => "INT NOT NULL DEFAULT 100 AFTER max_discount",
                'used_count'      => "INT NOT NULL DEFAULT 0 AFTER quota",
                'start_date'      => "DATE NULL AFTER used_count",
                'target_audience' => "ENUM('all','new_user','selected') NOT NULL DEFAULT 'all' AFTER valid_until",
            ];
            $this->addMissingColumns('promos', $promoCols);

            // 2. Perluas tabel banners (Promosi Visual Homepage)
            $bannerCols = [
                'description' => "TEXT NULL AFTER title",
                'sort_order'  => "INT NOT NULL DEFAULT 0 AFTER position",
                'start_date'  => "DATE NULL AFTER sort_order",
                'end_date'    => "DATE NULL AFTER start_date",
            ];
            $this->addMissingColumns('banners', $bannerCols);
            $bImg = $this->db->query("SHOW COLUMNS FROM banners LIKE 'image'")->fetch_assoc();
            if ($bImg && stripos((string) ($bImg['Type'] ?? ''), 'text') === false) {
                $this->db->query("ALTER TABLE banners MODIFY COLUMN image LONGTEXT NULL");
            }
            $cImg = $this->db->query("SHOW COLUMNS FROM categories LIKE 'icon'")->fetch_assoc();
            if ($cImg && stripos((string) ($cImg['Type'] ?? ''), 'text') === false) {
                $this->db->query("ALTER TABLE categories MODIFY COLUMN icon LONGTEXT NULL");
            }

            // 3. Tabel ads (Kelola Ads / Iklan Berbayar)
            $this->db->query(
                "CREATE TABLE IF NOT EXISTS ads (
                    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    title VARCHAR(180) NOT NULL,
                    ad_type ENUM('product','store','banner') NOT NULL DEFAULT 'product',
                    product_id INT UNSIGNED NULL,
                    store_id INT UNSIGNED NULL,
                    image LONGTEXT NULL,
                    link_url VARCHAR(255) NULL,
                    position ENUM('homepage','sidebar','banner') NOT NULL DEFAULT 'homepage',
                    cost DECIMAL(12,2) NOT NULL DEFAULT 0,
                    start_date DATE NULL,
                    end_date DATE NULL,
                    impressions INT NOT NULL DEFAULT 0,
                    clicks INT NOT NULL DEFAULT 0,
                    is_active TINYINT(1) NOT NULL DEFAULT 1,
                    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    INDEX idx_ads_active (is_active, position)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
            );

            // 4. Tabel campaigns (Kelola Promo Kampanye Marketplace)
            $this->db->query(
                "CREATE TABLE IF NOT EXISTS campaigns (
                    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    name VARCHAR(180) NOT NULL,
                    promo_type ENUM('marketplace','product','category','free_shipping','store') NOT NULL DEFAULT 'marketplace',
                    target_id INT UNSIGNED NULL,
                    discount_label VARCHAR(80) NOT NULL DEFAULT 'Diskon Spesial',
                    discount_percent INT NOT NULL DEFAULT 0,
                    min_purchase DECIMAL(12,2) NOT NULL DEFAULT 0,
                    banner_image LONGTEXT NULL,
                    start_date DATE NULL,
                    end_date DATE NULL,
                    usage_count INT NOT NULL DEFAULT 0,
                    is_active TINYINT(1) NOT NULL DEFAULT 1,
                    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
            );

            // 5. Tabel flash_sales (Kelola Flash Sale Terbatas)
            $this->db->query(
                "CREATE TABLE IF NOT EXISTS flash_sales (
                    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    product_id INT UNSIGNED NOT NULL,
                    normal_price DECIMAL(12,2) NOT NULL DEFAULT 0,
                    sale_price DECIMAL(12,2) NOT NULL DEFAULT 0,
                    flash_stock INT NOT NULL DEFAULT 10,
                    sold_count INT NOT NULL DEFAULT 0,
                    start_at DATETIME NOT NULL,
                    end_at DATETIME NOT NULL,
                    is_active TINYINT(1) NOT NULL DEFAULT 1,
                    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    INDEX idx_fs_active (is_active, start_at, end_at),
                    CONSTRAINT fk_fs_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
            );

            // 6. Seed awal ringan bila tabel baru masih kosong
            $this->seedInitialMarketingData();
        } catch (mysqli_sql_exception $e) {
            // Abaikan bila hak DDL terbatas
        }
    }

    private function addMissingColumns(string $table, array $cols): void
    {
        $existing = [];
        $res = $this->db->query("SHOW COLUMNS FROM {$table}");
        while ($res && ($r = $res->fetch_assoc())) {
            $existing[$r['Field']] = true;
        }
        foreach ($cols as $col => $def) {
            if (!isset($existing[$col])) {
                $this->db->query("ALTER TABLE {$table} ADD COLUMN {$col} {$def}");
            }
        }
    }

    private function seedInitialMarketingData(): void
    {
        // Settings default komisi & notifikasi
        $defaultSettings = [
            'commission_percent' => '5',
            'site_name'          => 'SIRakyat Marketplace',
            'contact_email'      => 'support@sirakyat.id',
            'contact_phone'      => '0811-2200-3344',
            'notif_new_order'    => '1',
            'notif_new_store'    => '1',
            'notif_report'       => '1',
        ];
        foreach ($defaultSettings as $k => $v) {
            $st = $this->db->prepare('INSERT IGNORE INTO settings (setting_key, setting_value) VALUES (?, ?)');
            $st->bind_param('ss', $k, $v);
            $st->execute();
            $st->close();
        }

        // Seed 2 iklan awal jika ads kosong
        $adCnt = (int) ($this->db->query('SELECT COUNT(*) AS n FROM ads')->fetch_assoc()['n'] ?? 0);
        if ($adCnt === 0) {
            $this->db->query(
                "INSERT INTO ads (title, ad_type, product_id, store_id, link_url, position, cost, start_date, end_date, impressions, clicks, is_active) VALUES
                ('Sorotan Batik Tulis Pekalongan Asri', 'product', 1, 1, '/home/detail/batik-tulis-pekalongan-motif-parang', 'homepage', 150000, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY), 124, 18, 1),
                ('Promo Kopi Gayo Nusantara Pilihan', 'store', 2, 2, '/home/detail/kopi-gayo-arabika-250g', 'homepage', 100000, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY), 96, 12, 1)"
            );
        }

        // Seed 2 kampanye promo jika campaigns kosong
        $cCnt = (int) ($this->db->query('SELECT COUNT(*) AS n FROM campaigns')->fetch_assoc()['n'] ?? 0);
        if ($cCnt === 0) {
            $this->db->query(
                "INSERT INTO campaigns (name, promo_type, discount_label, discount_percent, min_purchase, start_date, end_date, usage_count, is_active) VALUES
                ('Festival Belanja Karya Rakyat', 'marketplace', 'Diskon s.d. 25%', 25, 50000, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY), 14, 1),
                ('Gratis Ongkir Seluruh Nusantara', 'free_shipping', 'Gratis Ongkir', 0, 0, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 60 DAY), 28, 1)"
            );
        }

        // Seed 3 produk Flash Sale jika flash_sales kosong
        $fCnt = (int) ($this->db->query('SELECT COUNT(*) AS n FROM flash_sales')->fetch_assoc()['n'] ?? 0);
        if ($fCnt === 0) {
            $this->db->query(
                "INSERT INTO flash_sales (product_id, normal_price, sale_price, flash_stock, sold_count, start_at, end_at, is_active)
                 SELECT id, price, ROUND(price * 0.75, -3), LEAST(GREATEST(stock, 5), 20), 2, NOW(), DATE_ADD(NOW(), INTERVAL 48 HOUR), 1
                 FROM products WHERE status = 'active' ORDER BY id ASC LIMIT 4"
            );
        }

        // Sinkronkan nilai discount_value pada promos lama
        $this->db->query("UPDATE promos SET discount_value = discount_percent WHERE discount_value = 0 AND discount_percent > 0");

        // Sinkronkan 4 Banner Hero Homepage & Login agar sama persis dan bisa diedit langsung dari Admin
        $emptyBanners = (int) ($this->db->query("SELECT COUNT(*) AS n FROM banners WHERE image IS NULL OR TRIM(image) = ''")->fetch_assoc()['n'] ?? 0);
        $totalBanners = (int) ($this->db->query("SELECT COUNT(*) AS n FROM banners")->fetch_assoc()['n'] ?? 0);
        if ($totalBanners === 0 || ($totalBanners <= 2 && $emptyBanners > 0)) {
            $this->db->query("DELETE FROM banners WHERE image IS NULL OR TRIM(image) = ''");
            $defaults = [
                [
                    'Belanja karya rakyat, langsung dari pengrajinnya',
                    'Ribuan UMKM Indonesia berjualan di satu tempat. Beli produk lokal, dukung usaha tetangga.',
                    'https://commons.wikimedia.org/wiki/Special:FilePath/Batik%20Artisan%20Applying%20Wax%20with%20Canting%20in%20Trusmi%20Cirebon%20Indonesia.jpg?width=900',
                    '/home/cari',
                    'hero',
                    1,
                ],
                [
                    'Sentuhan tangan terampil dari desa pengrajin lokal',
                    'Temukan karya logam, tenun, dan kriya autentik yang dikerjakan langsung oleh mitra UMKM daerah.',
                    'https://images.unsplash.com/photo-1606722590583-6951b5ea92ad?w=900&h=700&fit=crop&q=80',
                    '/?category=kerajinan',
                    'hero',
                    2,
                ],
                [
                    'Cita rasa kuliner tradisional khas penjuru daerah',
                    'Dari kopi arabika dataran tinggi, rendang Padang, keripik tempe, hingga gula aren organik murni.',
                    'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=900&h=700&fit=crop&q=80',
                    '/?category=makanan',
                    'hero',
                    3,
                ],
                [
                    'Estetika gerabah tanah liat & anyaman alami',
                    'Percantik ruang dengan vas gerabah Kasongan dan anyaman rotan handmade berkualitas ekspor.',
                    'https://images.unsplash.com/photo-1565193566173-7a0ee3dbe261?w=900&h=700&fit=crop&q=80',
                    '/home/cari',
                    'hero',
                    4,
                ],
            ];
            $stB = $this->db->prepare(
                'INSERT INTO banners (title, description, image, link_url, position, sort_order, is_active) VALUES (?,?,?,?,?,?,1)'
            );
            foreach ($defaults as $bn) {
                $stB->bind_param('sssssi', $bn[0], $bn[1], $bn[2], $bn[3], $bn[4], $bn[5]);
                $stB->execute();
            }
            $stB->close();
        }
    }

    /* =========================================================================
       DASHBOARD KPI, GRAFIK REAL-TIME & NOTIFIKASI BADGE
       ========================================================================= */

    public function getSetting(string $key, string $default = ''): string
    {
        $st = $this->db->prepare('SELECT setting_value FROM settings WHERE setting_key = ? LIMIT 1');
        $st->bind_param('s', $key);
        $st->execute();
        $row = $st->get_result()->fetch_assoc();
        $st->close();
        return $row !== null && $row['setting_value'] !== null ? (string) $row['setting_value'] : $default;
    }

    public function allSettings(): array
    {
        $out = [];
        $res = $this->db->query('SELECT setting_key, setting_value FROM settings');
        while ($res && ($r = $res->fetch_assoc())) {
            $out[$r['setting_key']] = $r['setting_value'];
        }
        return $out;
    }

    public function saveSetting(string $key, string $value): void
    {
        $st = $this->db->prepare(
            'INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
        );
        $st->bind_param('ss', $key, $value);
        $st->execute();
        $st->close();
    }

    public function pendingAlertsCount(): array
    {
        $stores  = (int) ($this->db->query("SELECT COUNT(*) AS n FROM stores WHERE status = 'pending'")->fetch_assoc()['n'] ?? 0);
        $reports = (int) ($this->db->query("SELECT COUNT(*) AS n FROM product_reports WHERE status = 'pending'")->fetch_assoc()['n'] ?? 0);
        $orders  = (int) ($this->db->query("SELECT COUNT(*) AS n FROM orders WHERE status IN ('pending','paid')")->fetch_assoc()['n'] ?? 0);
        return [
            'stores'  => $stores,
            'reports' => $reports,
            'orders'  => $orders,
            'total'   => $stores + $reports + $orders,
        ];
    }

    public function dashboardStats(): array
    {
        $users    = (int) ($this->db->query('SELECT COUNT(*) AS n FROM users')->fetch_assoc()['n'] ?? 0);
        $stores   = (int) ($this->db->query('SELECT COUNT(*) AS n FROM stores')->fetch_assoc()['n'] ?? 0);
        $products = (int) ($this->db->query('SELECT COUNT(*) AS n FROM products')->fetch_assoc()['n'] ?? 0);
        $orders   = (int) ($this->db->query('SELECT COUNT(*) AS n FROM orders')->fetch_assoc()['n'] ?? 0);
        $revenue  = (float) ($this->db->query("SELECT COALESCE(SUM(total_amount),0) AS s FROM orders WHERE status IN ('paid','processing','shipped','completed')")->fetch_assoc()['s'] ?? 0);
        $ads      = (int) ($this->db->query('SELECT COUNT(*) AS n FROM ads WHERE is_active = 1')->fetch_assoc()['n'] ?? 0);
        $vouchers = (int) ($this->db->query('SELECT COUNT(*) AS n FROM promos WHERE is_active = 1')->fetch_assoc()['n'] ?? 0);
        $promos   = (int) ($this->db->query('SELECT COUNT(*) AS n FROM campaigns WHERE is_active = 1')->fetch_assoc()['n'] ?? 0);
        $banners  = (int) ($this->db->query('SELECT COUNT(*) AS n FROM banners WHERE is_active = 1')->fetch_assoc()['n'] ?? 0);
        $flash    = (int) ($this->db->query('SELECT COUNT(*) AS n FROM flash_sales WHERE is_active = 1 AND end_at >= NOW()')->fetch_assoc()['n'] ?? 0);
        $commPct  = (float) $this->getSetting('commission_percent', '5');

        return [
            'users'            => $users,
            'stores'           => $stores,
            'products'         => $products,
            'orders'           => $orders,
            'revenue'          => $revenue,
            'commission_total' => round($revenue * ($commPct / 100), 2),
            'commission_pct'   => $commPct,
            'ads_active'       => $ads,
            'vouchers_active'  => $vouchers,
            'promos_active'    => $promos,
            'banners_active'   => $banners,
            'flash_active'     => $flash,
        ];
    }

    /** Data grafik pendapatan & jumlah pesanan per bulan (6 bulan terakhir dari database asli). */
    public function monthlyRevenueChart(int $months = 6): array
    {
        $rows = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $ym = date('Y-m', strtotime("-{$i} months"));
            $rows[$ym] = [
                'ym'      => $ym,
                'label'   => date('M', strtotime($ym . '-01')),
                'revenue' => 0.0,
                'orders'  => 0,
            ];
        }

        $sql = "SELECT DATE_FORMAT(created_at, '%Y-%m') AS ym,
                       COUNT(*) AS cnt,
                       COALESCE(SUM(CASE WHEN status IN ('paid','processing','shipped','completed') THEN total_amount ELSE 0 END), 0) AS rev
                FROM orders
                WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL {$months} MONTH)
                GROUP BY ym";
        $res = $this->db->query($sql);
        while ($res && ($r = $res->fetch_assoc())) {
            if (isset($rows[$r['ym']])) {
                $rows[$r['ym']]['revenue'] = (float) $r['rev'];
                $rows[$r['ym']]['orders']  = (int) $r['cnt'];
            }
        }
        return array_values($rows);
    }

    public function recentOrders(int $limit = 5): array
    {
        $sql = "SELECT o.id, o.order_code, o.total_amount, o.status, o.payment_method, o.payment_category, o.created_at,
                       u.name AS buyer_name,
                       (SELECT p.image FROM order_items oi JOIN products p ON p.id=oi.product_id WHERE oi.order_id=o.id LIMIT 1) AS thumb,
                       (SELECT p.slug FROM order_items oi JOIN products p ON p.id=oi.product_id WHERE oi.order_id=o.id LIMIT 1) AS slug
                FROM orders o
                JOIN users u ON u.id = o.user_id
                ORDER BY o.created_at DESC, o.id DESC
                LIMIT {$limit}";
        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function topProducts(int $limit = 4): array
    {
        $sql = "SELECT p.id, p.name, p.slug, p.price, p.image, c.slug AS category_slug,
                       COALESCE(SUM(oi.quantity), 0) AS sold
                FROM products p
                JOIN categories c ON c.id = p.category_id
                LEFT JOIN order_items oi ON oi.product_id = p.id
                GROUP BY p.id
                ORDER BY sold DESC, p.id ASC
                LIMIT {$limit}";
        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function categoryDistribution(): array
    {
        $sql = "SELECT c.name, COUNT(p.id) AS total
                FROM categories c
                LEFT JOIN products p ON p.category_id = c.id
                GROUP BY c.id
                HAVING total > 0
                ORDER BY total DESC
                LIMIT 5";
        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function recentLogs(int $limit = 8): array
    {
        $sql = "SELECT al.*, u.name AS user_name, u.role AS user_role
                FROM audit_logs al
                LEFT JOIN users u ON u.id = al.user_id
                ORDER BY al.created_at DESC, al.id DESC
                LIMIT {$limit}";
        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    /* =========================================================================
       MANAJEMEN: PENGGUNA, TOKO, PRODUK, KATEGORI, PESANAN & TRANSAKSI
       ========================================================================= */

    public function listUsers(string $q = '', string $role = '', string $status = ''): array
    {
        $where = ['1=1'];
        $types = '';
        $params = [];
        if ($q !== '') {
            $where[] = '(u.name LIKE ? OR u.email LIKE ? OR u.phone LIKE ?)';
            $like = '%' . $q . '%';
            $types .= 'sss';
            array_push($params, $like, $like, $like);
        }
        if (in_array($role, ['admin', 'seller', 'buyer'], true)) {
            $where[] = 'u.role = ?';
            $types .= 's';
            $params[] = $role;
        }
        if (in_array($status, ['active', 'suspended'], true)) {
            $where[] = 'u.status = ?';
            $types .= 's';
            $params[] = $status;
        }

        $sql = "SELECT u.*,
                       (SELECT COUNT(*) FROM orders o WHERE o.user_id = u.id) AS order_count,
                       (SELECT COUNT(*) FROM stores s WHERE s.user_id = u.id) AS store_count
                FROM users u
                WHERE " . implode(' AND ', $where) . "
                ORDER BY u.id DESC";
        return $this->fetchAll($sql, $types, $params);
    }

    public function updateUserStatus(int $userId, string $status): bool
    {
        if (!in_array($status, ['active', 'suspended'], true)) return false;
        $st = $this->db->prepare("UPDATE users SET status = ? WHERE id = ? AND role <> 'admin'");
        $st->bind_param('si', $status, $userId);
        $st->execute();
        $ok = $st->affected_rows >= 0;
        $st->close();
        return $ok;
    }

    public function updateUserRole(int $userId, string $role): bool
    {
        if (!in_array($role, ['buyer', 'seller', 'admin'], true)) return false;
        $st = $this->db->prepare('UPDATE users SET role = ? WHERE id = ?');
        $st->bind_param('si', $role, $userId);
        $st->execute();
        $st->close();
        return true;
    }

    public function deleteUser(int $userId): bool
    {
        $st = $this->db->prepare("DELETE FROM users WHERE id = ? AND role <> 'admin'");
        $st->bind_param('i', $userId);
        $st->execute();
        $ok = $st->affected_rows > 0;
        $st->close();
        return $ok;
    }

    public function listStores(string $q = '', string $status = ''): array
    {
        $where = ['1=1'];
        $types = '';
        $params = [];
        if ($q !== '') {
            $where[] = '(s.store_name LIKE ? OR s.city LIKE ? OR u.name LIKE ?)';
            $like = '%' . $q . '%';
            $types .= 'sss';
            array_push($params, $like, $like, $like);
        }
        if (in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $where[] = 's.status = ?';
            $types .= 's';
            $params[] = $status;
        }
        $sql = "SELECT s.*, u.name AS owner_name, u.email AS owner_email, u.phone AS owner_phone,
                       (SELECT COUNT(*) FROM products p WHERE p.store_id = s.id) AS product_count,
                       (SELECT COALESCE(SUM(oi.subtotal),0) FROM order_items oi JOIN orders o ON o.id=oi.order_id WHERE oi.store_id=s.id AND o.status IN ('paid','processing','shipped','completed')) AS total_sales
                FROM stores s
                JOIN users u ON u.id = s.user_id
                WHERE " . implode(' AND ', $where) . "
                ORDER BY FIELD(s.status,'pending','approved','rejected'), s.id DESC";
        return $this->fetchAll($sql, $types, $params);
    }

    public function updateStoreStatus(int $storeId, string $status): bool
    {
        if (!in_array($status, ['pending', 'approved', 'rejected'], true)) return false;
        $st = $this->db->prepare('UPDATE stores SET status = ? WHERE id = ?');
        $st->bind_param('si', $status, $storeId);
        $st->execute();
        $st->close();
        return true;
    }

    public function listProducts(string $q = '', int $catId = 0, string $status = ''): array
    {
        $where = ['1=1'];
        $types = '';
        $params = [];
        if ($q !== '') {
            $where[] = '(p.name LIKE ? OR s.store_name LIKE ?)';
            $like = '%' . $q . '%';
            $types .= 'ss';
            array_push($params, $like, $like);
        }
        if ($catId > 0) {
            $where[] = 'p.category_id = ?';
            $types .= 'i';
            $params[] = $catId;
        }
        if (in_array($status, ['active', 'inactive'], true)) {
            $where[] = 'p.status = ?';
            $types .= 's';
            $params[] = $status;
        }

        $sql = "SELECT p.*, s.store_name, s.city, c.name AS category_name, c.slug AS category_slug,
                       (SELECT COUNT(*) FROM product_reports pr WHERE pr.product_id = p.id AND pr.status = 'pending') AS report_count
                FROM products p
                JOIN stores s ON s.id = p.store_id
                JOIN categories c ON c.id = p.category_id
                WHERE " . implode(' AND ', $where) . "
                ORDER BY p.id DESC";
        return $this->fetchAll($sql, $types, $params);
    }

    public function updateProductStatus(int $productId, string $status): void
    {
        $stVal = $status === 'inactive' ? 'inactive' : 'active';
        $st = $this->db->prepare('UPDATE products SET status = ? WHERE id = ?');
        $st->bind_param('si', $stVal, $productId);
        $st->execute();
        $st->close();
    }

    public function deleteProduct(int $productId): void
    {
        $st = $this->db->prepare('DELETE FROM products WHERE id = ?');
        $st->bind_param('i', $productId);
        $st->execute();
        $st->close();
    }

    public function listCategories(): array
    {
        return $this->db->query(
            "SELECT c.*, COUNT(p.id) AS product_count
             FROM categories c
             LEFT JOIN products p ON p.category_id = c.id
             GROUP BY c.id
             ORDER BY c.id ASC"
        )->fetch_all(MYSQLI_ASSOC);
    }

    public function saveCategory(int $id, string $name, ?string $icon = null): bool
    {
        $name = trim($name);
        if ($name === '') return false;
        $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $name), '-')) ?: 'kategori';
        if ($id > 0) {
            if ($icon !== null && $icon !== '') {
                $st = $this->db->prepare('UPDATE categories SET name = ?, slug = ?, icon = ? WHERE id = ?');
                $st->bind_param('sssi', $name, $slug, $icon, $id);
            } else {
                $st = $this->db->prepare('UPDATE categories SET name = ?, slug = ? WHERE id = ?');
                $st->bind_param('ssi', $name, $slug, $id);
            }
        } else {
            $iconVal = $icon ?? '';
            $st = $this->db->prepare('INSERT INTO categories (name, slug, icon) VALUES (?, ?, ?)');
            $st->bind_param('sss', $name, $slug, $iconVal);
        }
        $st->execute();
        $st->close();
        return true;
    }

    public function deleteCategory(int $id): bool
    {
        $cnt = (int) ($this->db->query("SELECT COUNT(*) AS n FROM products WHERE category_id = {$id}")->fetch_assoc()['n'] ?? 0);
        if ($cnt > 0) return false;
        $st = $this->db->prepare('DELETE FROM categories WHERE id = ?');
        $st->bind_param('i', $id);
        $st->execute();
        $st->close();
        return true;
    }

    public function listOrders(string $q = '', string $status = '', string $dateFrom = '', string $dateTo = ''): array
    {
        $where = ['1=1'];
        $types = '';
        $params = [];
        if ($q !== '') {
            $where[] = '(o.order_code LIKE ? OR u.name LIKE ? OR o.payment_method LIKE ?)';
            $like = '%' . $q . '%';
            $types .= 'sss';
            array_push($params, $like, $like, $like);
        }
        if (in_array($status, ['pending', 'paid', 'processing', 'shipped', 'completed', 'cancelled'], true)) {
            $where[] = 'o.status = ?';
            $types .= 's';
            $params[] = $status;
        }
        if ($dateFrom !== '') {
            $where[] = 'DATE(o.created_at) >= ?';
            $types .= 's';
            $params[] = $dateFrom;
        }
        if ($dateTo !== '') {
            $where[] = 'DATE(o.created_at) <= ?';
            $types .= 's';
            $params[] = $dateTo;
        }

        $sql = "SELECT o.*, u.name AS buyer_name, u.email AS buyer_email, u.phone AS buyer_phone,
                       pr.code AS promo_code,
                       (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) AS item_count,
                       (SELECT GROUP_CONCAT(DISTINCT s.store_name SEPARATOR ', ') FROM order_items oi JOIN stores s ON s.id=oi.store_id WHERE oi.order_id=o.id) AS store_names
                FROM orders o
                JOIN users u ON u.id = o.user_id
                LEFT JOIN promos pr ON pr.id = o.promo_id
                WHERE " . implode(' AND ', $where) . "
                ORDER BY o.created_at DESC, o.id DESC";
        $orders = $this->fetchAll($sql, $types, $params);

        // Lampirkan item detail untuk modal detail pesanan
        foreach ($orders as &$ord) {
            $oid = (int) $ord['id'];
            $ord['items'] = $this->db->query(
                "SELECT oi.*, p.name, p.slug, s.store_name
                 FROM order_items oi
                 JOIN products p ON p.id = oi.product_id
                 JOIN stores s ON s.id = oi.store_id
                 WHERE oi.order_id = {$oid}"
            )->fetch_all(MYSQLI_ASSOC);
        }
        return $orders;
    }

    public function updateOrderStatus(int $orderId, string $status): bool
    {
        if (!in_array($status, ['pending', 'paid', 'processing', 'shipped', 'completed', 'cancelled'], true)) {
            return false;
        }
        $st = $this->db->prepare('UPDATE orders SET status = ? WHERE id = ?');
        $st->bind_param('si', $status, $orderId);
        $st->execute();
        $st->close();
        return true;
    }

    public function listWithdrawals(int $limit = 40): array
    {
        try {
            return $this->db->query(
                "SELECT sw.*, s.store_name, s.city
                 FROM seller_withdrawals sw
                 JOIN stores s ON s.id = sw.store_id
                 ORDER BY sw.created_at DESC, sw.id DESC
                 LIMIT {$limit}"
            )->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            return [];
        }
    }

    /* =========================================================================
       5 MODUL MARKETING: ADS/IKLAN, BANNER, VOUCHER, PROMO, FLASH SALE
       ========================================================================= */

    // --- 1. ADS / IKLAN ---
    public function listAds(string $q = '', string $position = ''): array
    {
        $where = ['1=1'];
        $types = '';
        $params = [];
        if ($q !== '') {
            $where[] = '(a.title LIKE ? OR p.name LIKE ? OR s.store_name LIKE ?)';
            $like = '%' . $q . '%';
            $types .= 'sss';
            array_push($params, $like, $like, $like);
        }
        if (in_array($position, ['homepage', 'sidebar', 'banner'], true)) {
            $where[] = 'a.position = ?';
            $types .= 's';
            $params[] = $position;
        }
        $sql = "SELECT a.*, p.name AS product_name, p.slug AS product_slug, p.image AS product_image, p.price AS product_price,
                       s.store_name, s.city
                FROM ads a
                LEFT JOIN products p ON p.id = a.product_id
                LEFT JOIN stores s ON s.id = a.store_id
                WHERE " . implode(' AND ', $where) . "
                ORDER BY a.id DESC";
        return $this->fetchAll($sql, $types, $params);
    }

    public function activeHomepageAds(int $limit = 4): array
    {
        $sql = "SELECT a.*, p.name AS product_name, p.slug AS product_slug, p.image AS product_image, p.price AS product_price,
                       s.store_name, s.city
                FROM ads a
                LEFT JOIN products p ON p.id = a.product_id
                LEFT JOIN stores s ON s.id = a.store_id
                WHERE a.is_active = 1
                  AND (a.start_date IS NULL OR a.start_date <= CURDATE())
                  AND (a.end_date IS NULL OR a.end_date >= CURDATE())
                ORDER BY a.id DESC
                LIMIT {$limit}";
        $rows = $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
        if ($rows) {
            $ids = implode(',', array_map(static function ($r) { return (int) $r['id']; }, $rows));
            $this->db->query("UPDATE ads SET impressions = impressions + 1 WHERE id IN ({$ids})");
        }
        return $rows;
    }

    public function recordAdClick(int $adId): ?string
    {
        $st = $this->db->prepare('SELECT id, link_url, product_id FROM ads WHERE id = ? LIMIT 1');
        $st->bind_param('i', $adId);
        $st->execute();
        $ad = $st->get_result()->fetch_assoc();
        $st->close();
        if (!$ad) return null;

        $this->db->query("UPDATE ads SET clicks = clicks + 1 WHERE id = {$adId}");
        $url = trim((string) ($ad['link_url'] ?? ''));
        if ($url !== '') return $url;
        if (!empty($ad['product_id'])) {
            $pid = (int) $ad['product_id'];
            $p = $this->db->query("SELECT slug FROM products WHERE id = {$pid} LIMIT 1")->fetch_assoc();
            if ($p) return '/home/detail/' . rawurlencode($p['slug']);
        }
        return '/';
    }

    public function saveAd(array $d): void
    {
        $id       = (int) ($d['id'] ?? 0);
        $title    = trim((string) ($d['title'] ?? ''));
        $adType   = in_array($d['ad_type'] ?? '', ['product', 'store', 'banner'], true) ? $d['ad_type'] : 'product';
        $prodId   = !empty($d['product_id']) ? (int) $d['product_id'] : null;
        $storeId  = !empty($d['store_id']) ? (int) $d['store_id'] : null;
        $image    = $d['image'] ?? null;
        $linkUrl  = trim((string) ($d['link_url'] ?? ''));
        $position = in_array($d['position'] ?? '', ['homepage', 'sidebar', 'banner'], true) ? $d['position'] : 'homepage';
        $cost     = (float) ($d['cost'] ?? 0);
        $start    = !empty($d['start_date']) ? $d['start_date'] : null;
        $end      = !empty($d['end_date']) ? $d['end_date'] : null;
        $active   = !empty($d['is_active']) ? 1 : 0;

        if ($id > 0) {
            if ($image !== null) {
                $st = $this->db->prepare(
                    'UPDATE ads SET title=?, ad_type=?, product_id=?, store_id=?, image=?, link_url=?, position=?, cost=?, start_date=?, end_date=?, is_active=? WHERE id=?'
                );
                $st->bind_param('ssiisssdssii', $title, $adType, $prodId, $storeId, $image, $linkUrl, $position, $cost, $start, $end, $active, $id);
            } else {
                $st = $this->db->prepare(
                    'UPDATE ads SET title=?, ad_type=?, product_id=?, store_id=?, link_url=?, position=?, cost=?, start_date=?, end_date=?, is_active=? WHERE id=?'
                );
                $st->bind_param('ssiissdssii', $title, $adType, $prodId, $storeId, $linkUrl, $position, $cost, $start, $end, $active, $id);
            }
        } else {
            $st = $this->db->prepare(
                'INSERT INTO ads (title, ad_type, product_id, store_id, image, link_url, position, cost, start_date, end_date, is_active) VALUES (?,?,?,?,?,?,?,?,?,?,?)'
            );
            $st->bind_param('ssiisssdssi', $title, $adType, $prodId, $storeId, $image, $linkUrl, $position, $cost, $start, $end, $active);
        }
        $st->execute();
        $st->close();
    }

    public function toggleActive(string $table, int $id): void
    {
        if (!in_array($table, ['ads', 'banners', 'promos', 'campaigns', 'flash_sales'], true)) return;
        $this->db->query("UPDATE {$table} SET is_active = IF(is_active = 1, 0, 1) WHERE id = {$id}");
    }

    public function deleteRow(string $table, int $id): void
    {
        if (!in_array($table, ['ads', 'banners', 'promos', 'campaigns', 'flash_sales'], true)) return;
        $st = $this->db->prepare("DELETE FROM {$table} WHERE id = ?");
        $st->bind_param('i', $id);
        $st->execute();
        $st->close();
    }

    // --- 2. BANNER HOMEPAGE ---
    public function listBanners(): array
    {
        return $this->db->query('SELECT * FROM banners ORDER BY sort_order ASC, id DESC')->fetch_all(MYSQLI_ASSOC);
    }

    public function activeHomepageBanners(): array
    {
        $sql = "SELECT * FROM banners
                WHERE is_active = 1
                  AND (start_date IS NULL OR start_date <= CURDATE())
                  AND (end_date IS NULL OR end_date >= CURDATE())
                ORDER BY sort_order ASC, id ASC";
        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function saveBanner(array $d): void
    {
        $id     = (int) ($d['id'] ?? 0);
        $title  = trim((string) ($d['title'] ?? ''));
        $desc   = trim((string) ($d['description'] ?? ''));
        $image  = $d['image'] ?? null;
        $link   = trim((string) ($d['link_url'] ?? '/home/cari'));
        $pos    = in_array($d['position'] ?? '', ['hero', 'middle'], true) ? $d['position'] : 'hero';
        $order  = (int) ($d['sort_order'] ?? 0);
        $start  = !empty($d['start_date']) ? $d['start_date'] : null;
        $end    = !empty($d['end_date']) ? $d['end_date'] : null;
        $active = !empty($d['is_active']) ? 1 : 0;

        if ($id > 0) {
            if ($image !== null && $image !== '') {
                $st = $this->db->prepare(
                    'UPDATE banners SET title=?, description=?, image=?, link_url=?, position=?, sort_order=?, start_date=?, end_date=?, is_active=? WHERE id=?'
                );
                $st->bind_param('sssssissii', $title, $desc, $image, $link, $pos, $order, $start, $end, $active, $id);
            } else {
                $st = $this->db->prepare(
                    'UPDATE banners SET title=?, description=?, link_url=?, position=?, sort_order=?, start_date=?, end_date=?, is_active=? WHERE id=?'
                );
                $st->bind_param('ssssissii', $title, $desc, $link, $pos, $order, $start, $end, $active, $id);
            }
        } else {
            $imgVal = $image ?: 'https://images.unsplash.com/photo-1606722590583-6951b5ea92ad?w=900&h=700&fit=crop&q=80';
            $st = $this->db->prepare(
                'INSERT INTO banners (title, description, image, link_url, position, sort_order, start_date, end_date, is_active) VALUES (?,?,?,?,?,?,?,?,?)'
            );
            $st->bind_param('sssssissi', $title, $desc, $imgVal, $link, $pos, $order, $start, $end, $active);
        }
        $st->execute();
        $st->close();
    }

    // --- 3. KODE VOUCHER (PROMOS) ---
    public function listVouchers(string $q = ''): array
    {
        $where = '1=1';
        $types = '';
        $params = [];
        if ($q !== '') {
            $where = '(p.code LIKE ? OR p.title LIKE ?)';
            $like = '%' . $q . '%';
            $types = 'ss';
            $params = [$like, $like];
        }
        $sql = "SELECT p.*,
                       (SELECT COUNT(*) FROM orders o WHERE o.promo_id = p.id) AS orders_used,
                       (SELECT COALESCE(SUM(o.discount_amount),0) FROM orders o WHERE o.promo_id = p.id) AS total_discount_given
                FROM promos p
                WHERE {$where}
                ORDER BY p.id DESC";
        return $this->fetchAll($sql, $types, $params);
    }

    public function voucherUsageHistory(int $limit = 15): array
    {
        return $this->db->query(
            "SELECT o.order_code, o.total_amount, o.discount_amount, o.created_at, u.name AS buyer_name, p.code AS voucher_code
             FROM orders o
             JOIN promos p ON p.id = o.promo_id
             JOIN users u ON u.id = o.user_id
             ORDER BY o.created_at DESC
             LIMIT {$limit}"
        )->fetch_all(MYSQLI_ASSOC);
    }

    public function saveVoucher(array $d): bool
    {
        $id       = (int) ($d['id'] ?? 0);
        $code     = strtoupper(trim((string) ($d['code'] ?? '')));
        $title    = trim((string) ($d['title'] ?? ''));
        $type     = in_array($d['discount_type'] ?? '', ['percent', 'fixed', 'free_shipping'], true) ? $d['discount_type'] : 'percent';
        $val      = max(0, (float) ($d['discount_value'] ?? 0));
        $pct      = $type === 'percent' ? min(100, (int) round($val)) : 0;
        $minP     = max(0, (float) ($d['min_purchase'] ?? 0));
        $maxD     = max(0, (float) ($d['max_discount'] ?? 0));
        $quota    = max(1, (int) ($d['quota'] ?? 100));
        $start    = !empty($d['start_date']) ? $d['start_date'] : null;
        $end      = !empty($d['valid_until']) ? $d['valid_until'] : null;
        $audience = in_array($d['target_audience'] ?? '', ['all', 'new_user', 'selected'], true) ? $d['target_audience'] : 'all';
        $active   = !empty($d['is_active']) ? 1 : 0;

        if ($code === '' || $title === '') return false;

        try {
            if ($id > 0) {
                $st = $this->db->prepare(
                    'UPDATE promos SET code=?, title=?, discount_type=?, discount_percent=?, discount_value=?, min_purchase=?, max_discount=?, quota=?, start_date=?, valid_until=?, target_audience=?, is_active=? WHERE id=?'
                );
                $st->bind_param('sssidddisssii', $code, $title, $type, $pct, $val, $minP, $maxD, $quota, $start, $end, $audience, $active, $id);
            } else {
                $st = $this->db->prepare(
                    'INSERT INTO promos (code, title, discount_type, discount_percent, discount_value, min_purchase, max_discount, quota, start_date, valid_until, target_audience, is_active) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)'
                );
                $st->bind_param('sssidddisssi', $code, $title, $type, $pct, $val, $minP, $maxD, $quota, $start, $end, $audience, $active);
            }
            $st->execute();
            $st->close();
            return true;
        } catch (mysqli_sql_exception $e) {
            return false;
        }
    }

    // --- 4. KELOLA PROMO (CAMPAIGNS) ---
    public function listCampaigns(string $q = '', string $type = '', string $status = ''): array
    {
        $where = ['1=1'];
        $types = '';
        $params = [];
        if ($q !== '') {
            $where[] = '(name LIKE ? OR discount_label LIKE ?)';
            $like = '%' . $q . '%';
            $types .= 'ss';
            array_push($params, $like, $like);
        }
        if (in_array($type, ['marketplace', 'product', 'category', 'free_shipping', 'store'], true)) {
            $where[] = 'promo_type = ?';
            $types .= 's';
            $params[] = $type;
        }
        if ($status === '1' || $status === '0') {
            $where[] = 'is_active = ?';
            $types .= 'i';
            $params[] = (int) $status;
        }
        return $this->fetchAll('SELECT * FROM campaigns WHERE ' . implode(' AND ', $where) . ' ORDER BY id DESC', $types, $params);
    }

    public function activeCampaigns(int $limit = 4): array
    {
        return $this->db->query(
            "SELECT * FROM campaigns
             WHERE is_active = 1
               AND (start_date IS NULL OR start_date <= CURDATE())
               AND (end_date IS NULL OR end_date >= CURDATE())
             ORDER BY id DESC LIMIT {$limit}"
        )->fetch_all(MYSQLI_ASSOC);
    }

    public function saveCampaign(array $d): void
    {
        $id     = (int) ($d['id'] ?? 0);
        $name   = trim((string) ($d['name'] ?? ''));
        $type   = in_array($d['promo_type'] ?? '', ['marketplace', 'product', 'category', 'free_shipping', 'store'], true) ? $d['promo_type'] : 'marketplace';
        $target = !empty($d['target_id']) ? (int) $d['target_id'] : null;
        $label  = trim((string) ($d['discount_label'] ?? 'Diskon Spesial'));
        $pct    = max(0, min(100, (int) ($d['discount_percent'] ?? 0)));
        $minP   = max(0, (float) ($d['min_purchase'] ?? 0));
        $start  = !empty($d['start_date']) ? $d['start_date'] : null;
        $end    = !empty($d['end_date']) ? $d['end_date'] : null;
        $active = !empty($d['is_active']) ? 1 : 0;

        if ($id > 0) {
            $st = $this->db->prepare(
                'UPDATE campaigns SET name=?, promo_type=?, target_id=?, discount_label=?, discount_percent=?, min_purchase=?, start_date=?, end_date=?, is_active=? WHERE id=?'
            );
            $st->bind_param('ssisidssii', $name, $type, $target, $label, $pct, $minP, $start, $end, $active, $id);
        } else {
            $st = $this->db->prepare(
                'INSERT INTO campaigns (name, promo_type, target_id, discount_label, discount_percent, min_purchase, start_date, end_date, is_active) VALUES (?,?,?,?,?,?,?,?,?)'
            );
            $st->bind_param('ssisidssi', $name, $type, $target, $label, $pct, $minP, $start, $end, $active);
        }
        $st->execute();
        $st->close();
    }

    // --- 5. FLASH SALE ---
    public function listFlashSales(): array
    {
        return $this->db->query(
            "SELECT fs.*, p.name AS product_name, p.slug AS product_slug, p.image AS product_image,
                    p.price AS current_price, s.store_name, s.city, c.slug AS category_slug
             FROM flash_sales fs
             JOIN products p ON p.id = fs.product_id
             JOIN stores s ON s.id = p.store_id
             JOIN categories c ON c.id = p.category_id
             ORDER BY fs.is_active DESC, fs.end_at DESC"
        )->fetch_all(MYSQLI_ASSOC);
    }

    public function activeFlashSales(int $limit = 10): array
    {
        return $this->db->query(
            "SELECT fs.*, p.id AS pid, p.name, p.slug, p.image, p.stock, p.price AS original_price,
                    s.store_name, s.city, s.logo AS store_logo, c.name AS category_name, c.slug AS category_slug
             FROM flash_sales fs
             JOIN products p ON p.id = fs.product_id
             JOIN stores s ON s.id = p.store_id
             JOIN categories c ON c.id = p.category_id
             WHERE fs.is_active = 1 AND fs.start_at <= NOW() AND fs.end_at >= NOW() AND p.status = 'active'
             ORDER BY fs.id DESC
             LIMIT {$limit}"
        )->fetch_all(MYSQLI_ASSOC);
    }

    public function saveFlashSale(array $d): void
    {
        $id      = (int) ($d['id'] ?? 0);
        $prodId  = (int) ($d['product_id'] ?? 0);
        $normal  = (float) ($d['normal_price'] ?? 0);
        $sale    = (float) ($d['sale_price'] ?? 0);
        $stock   = max(1, (int) ($d['flash_stock'] ?? 10));
        $startAt = str_replace('T', ' ', trim((string) ($d['start_at'] ?? date('Y-m-d H:i:s'))));
        $endAt   = str_replace('T', ' ', trim((string) ($d['end_at'] ?? date('Y-m-d H:i:s', time() + 86400))));
        $active  = !empty($d['is_active']) ? 1 : 0;

        if ($normal <= 0 && $prodId > 0) {
            $row = $this->db->query("SELECT price FROM products WHERE id = {$prodId} LIMIT 1")->fetch_assoc();
            $normal = (float) ($row['price'] ?? 0);
        }

        if ($id > 0) {
            $st = $this->db->prepare(
                'UPDATE flash_sales SET product_id=?, normal_price=?, sale_price=?, flash_stock=?, start_at=?, end_at=?, is_active=? WHERE id=?'
            );
            $st->bind_param('iddissii', $prodId, $normal, $sale, $stock, $startAt, $endAt, $active, $id);
        } else {
            $st = $this->db->prepare(
                'INSERT INTO flash_sales (product_id, normal_price, sale_price, flash_stock, start_at, end_at, is_active) VALUES (?,?,?,?,?,?,?)'
            );
            $st->bind_param('iddissi', $prodId, $normal, $sale, $stock, $startAt, $endAt, $active);
        }
        $st->execute();
        $st->close();
    }

    /* =========================================================================
       MONITORING: LAPORAN PRODUK, ULASAN & LAPORAN PENDAPATAN
       ========================================================================= */

    public function listReports(): array
    {
        return $this->db->query(
            "SELECT pr.*, p.name AS product_name, p.slug AS product_slug, p.status AS product_status,
                    s.store_name, u.name AS reporter_name
             FROM product_reports pr
             JOIN products p ON p.id = pr.product_id
             JOIN stores s ON s.id = p.store_id
             JOIN users u ON u.id = pr.user_id
             ORDER BY FIELD(pr.status,'pending','reviewed','resolved'), pr.created_at DESC"
        )->fetch_all(MYSQLI_ASSOC);
    }

    public function updateReportStatus(int $reportId, string $status): void
    {
        if (!in_array($status, ['pending', 'reviewed', 'resolved'], true)) return;
        $st = $this->db->prepare('UPDATE product_reports SET status = ? WHERE id = ?');
        $st->bind_param('si', $status, $reportId);
        $st->execute();
        $st->close();
    }

    public function listAllReviews(int $limit = 40): array
    {
        try {
            return $this->db->query(
                "SELECT r.*, u.name AS buyer_name, p.name AS product_name, p.slug AS product_slug, s.store_name
                 FROM reviews r
                 JOIN users u ON u.id = r.user_id
                 JOIN products p ON p.id = r.product_id
                 JOIN stores s ON s.id = p.store_id
                 ORDER BY r.created_at DESC LIMIT {$limit}"
            )->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            return [];
        }
    }

    public function deleteReview(int $reviewId): void
    {
        $st = $this->db->prepare('DELETE FROM reviews WHERE id = ?');
        $st->bind_param('i', $reviewId);
        $st->execute();
        $st->close();
    }

    public function financialReport(string $from, string $to): array
    {
        $commPct = (float) $this->getSetting('commission_percent', '5');
        $orders = $this->listOrders('', '', $from, $to);
        $gross = 0.0;
        $completedRev = 0.0;
        $totalDiscount = 0.0;
        $cancelledCount = 0;

        foreach ($orders as $o) {
            if (in_array($o['status'], ['paid', 'processing', 'shipped', 'completed'], true)) {
                $gross += (float) $o['total_amount'];
                $totalDiscount += (float) ($o['discount_amount'] ?? 0);
            }
            if ($o['status'] === 'completed') {
                $completedRev += (float) $o['total_amount'];
            }
            if ($o['status'] === 'cancelled') {
                $cancelledCount++;
            }
        }

        $adStats = $this->db->query(
            'SELECT COALESCE(SUM(cost),0) AS ad_rev, COALESCE(SUM(impressions),0) AS imp, COALESCE(SUM(clicks),0) AS clk FROM ads'
        )->fetch_assoc();

        return [
            'orders'          => $orders,
            'order_count'     => count($orders),
            'gross_revenue'   => $gross,
            'completed_rev'   => $completedRev,
            'commission_pct'  => $commPct,
            'commission_earn' => round($gross * ($commPct / 100), 2),
            'total_discount'  => $totalDiscount,
            'cancelled_count' => $cancelledCount,
            'ad_revenue'      => (float) ($adStats['ad_rev'] ?? 0),
            'ad_impressions'  => (int) ($adStats['imp'] ?? 0),
            'ad_clicks'       => (int) ($adStats['clk'] ?? 0),
        ];
    }

    private function fetchAll(string $sql, string $types = '', array $params = []): array
    {
        $st = $this->db->prepare($sql);
        if ($types !== '') {
            $st->bind_param($types, ...$params);
        }
        $st->execute();
        $rows = $st->get_result()->fetch_all(MYSQLI_ASSOC);
        $st->close();
        return $rows;
    }
}
