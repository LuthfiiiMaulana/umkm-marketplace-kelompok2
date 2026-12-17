<?php
/**
 * TokoModel: manajemen toko UMKM, verifikasi 4 tahap, saldo & rekening bank, serta statistik penjual.
 */
class TokoModel
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
        $this->ensureSellerSchema();
    }

    /** Pastikan kolom tambahan panel penjual & tabel mutasi saldo tersedia otomatis. */
    public function ensureSellerSchema(): void
    {
        static $done = false;
        if ($done) return;
        $done = true;

        $storeCols = [
            'seller_type'         => "ENUM('individu','badan_usaha') NOT NULL DEFAULT 'individu'",
            'ktp_nik'             => "VARCHAR(32) NULL",
            'ktp_name'            => "VARCHAR(120) NULL",
            'ktp_photo'           => "VARCHAR(255) NULL",
            'selfie_photo'        => "VARCHAR(255) NULL",
            'nib_number'          => "VARCHAR(50) NULL",
            'pickup_address'      => "TEXT NULL",
            'contact_email'       => "VARCHAR(150) NULL",
            'contact_phone'       => "VARCHAR(25) NULL",
            'shipping_couriers'   => "VARCHAR(255) NULL DEFAULT 'Reguler,Hemat'",
            'shipping_insurance'  => "TINYINT(1) NOT NULL DEFAULT 1",
            'balance'             => "DECIMAL(14,2) NOT NULL DEFAULT 0",
            'bank_name'           => "VARCHAR(60) NULL",
            'bank_account_number' => "VARCHAR(50) NULL",
            'bank_account_holder' => "VARCHAR(120) NULL",
        ];

        try {
            $existing = [];
            $res = $this->db->query('SHOW COLUMNS FROM stores');
            while ($r = $res->fetch_assoc()) {
                $existing[$r['Field']] = true;
            }
            foreach ($storeCols as $col => $def) {
                if (!isset($existing[$col])) {
                    $this->db->query("ALTER TABLE stores ADD COLUMN {$col} {$def}");
                }
            }

            $resP = $this->db->query("SHOW COLUMNS FROM products LIKE 'weight_gram'");
            if ($resP && $resP->num_rows === 0) {
                $this->db->query("ALTER TABLE products ADD COLUMN weight_gram INT NOT NULL DEFAULT 500 AFTER stock");
            }

            // Pastikan kolom stores.logo & products.image bertipe LONGTEXT agar foto unggahan tersimpan portabel di DB
            $logoCol = $this->db->query("SHOW COLUMNS FROM stores LIKE 'logo'")->fetch_assoc();
            if ($logoCol && stripos((string) ($logoCol['Type'] ?? ''), 'text') === false) {
                $this->db->query("ALTER TABLE stores MODIFY COLUMN logo LONGTEXT NULL");
            }
            $imgCol = $this->db->query("SHOW COLUMNS FROM products LIKE 'image'")->fetch_assoc();
            if ($imgCol && stripos((string) ($imgCol['Type'] ?? ''), 'text') === false) {
                $this->db->query("ALTER TABLE products MODIFY COLUMN image LONGTEXT NULL");
            }

            $this->db->query(
                "CREATE TABLE IF NOT EXISTS seller_withdrawals (
                    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    store_id INT UNSIGNED NOT NULL,
                    type ENUM('withdraw','adjustment','income') NOT NULL DEFAULT 'withdraw',
                    amount DECIMAL(14,2) NOT NULL DEFAULT 0,
                    bank_info VARCHAR(200) NULL,
                    note VARCHAR(255) NULL,
                    status ENUM('completed','pending') NOT NULL DEFAULT 'completed',
                    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    INDEX idx_sw_store (store_id),
                    CONSTRAINT fk_sw_store FOREIGN KEY (store_id) REFERENCES stores(id) ON DELETE CASCADE
                ) ENGINE=InnoDB"
            );

            // Otomatis migrasikan foto produk & logo toko lokal yang sudah terlanjur tersimpan sebagai nama file
            // menjadi Data URI di DB agar langsung terbawa saat database dipindah ke laptop lain
            $this->migrateLocalImagesToDataUri();
        } catch (mysqli_sql_exception $e) {
            // Abaikan bila user DB terbatas
        }
    }

    /** Konversi nama file lokal di stores.logo & products.image (yang masih ada di disk) ke Data URI portabel. */
    private function migrateLocalImagesToDataUri(): void
    {
        require_once BASE_PATH . '/views/layouts/helpers.php';
        try {
            $resS = $this->db->query("SELECT id, logo FROM stores WHERE logo IS NOT NULL AND logo <> '' AND logo NOT LIKE 'http%' AND logo NOT LIKE 'data:image/%'");
            while ($resS && ($row = $resS->fetch_assoc())) {
                $path = BASE_PATH . '/public/img/toko/' . basename((string) $row['logo']);
                if (is_file($path)) {
                    $uri = compress_image_to_data_uri($path, $path, 320, 82);
                    if ($uri) {
                        $st = $this->db->prepare('UPDATE stores SET logo = ? WHERE id = ?');
                        $id = (int) $row['id'];
                        $st->bind_param('si', $uri, $id);
                        $st->execute();
                        $st->close();
                    }
                }
            }
            $resP = $this->db->query("SELECT id, image FROM products WHERE image IS NOT NULL AND image <> '' AND image NOT LIKE 'http%' AND image NOT LIKE 'data:image/%'");
            while ($resP && ($row = $resP->fetch_assoc())) {
                $path = BASE_PATH . '/public/img/produk/' . basename((string) $row['image']);
                if (is_file($path)) {
                    $uri = compress_image_to_data_uri($path, $path, 720, 82);
                    if ($uri) {
                        $st = $this->db->prepare('UPDATE products SET image = ? WHERE id = ?');
                        $id = (int) $row['id'];
                        $st->bind_param('si', $uri, $id);
                        $st->execute();
                        $st->close();
                    }
                }
            }
        } catch (Throwable $e) {
            // Abaikan bila tidak ada file lokal
        }
    }

    /** Semua toko milik user (untuk akun seller dummy yg punya banyak toko atau toko baru). */
    public function storesByUser(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM stores WHERE user_id = ? ORDER BY id ASC');
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    /** Toko utama milik user. */
    public function findByUserId(int $userId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM stores WHERE user_id = ? ORDER BY id ASC LIMIT 1');
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    public function storeIdsByUser(int $userId): array
    {
        $ids = [];
        foreach ($this->storesByUser($userId) as $s) {
            $ids[] = (int) $s['id'];
        }
        return $ids;
    }

    /** Buat slug unik untuk toko baru. */
    public function makeUniqueSlug(string $name): string
    {
        $base = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $name), '-'));
        if ($base === '') $base = 'toko-umkm';
        $slug = $base;
        $i = 1;
        while (true) {
            $stmt = $this->db->prepare('SELECT 1 FROM stores WHERE slug = ? LIMIT 1');
            $stmt->bind_param('s', $slug);
            $stmt->execute();
            $exists = $stmt->get_result()->num_rows > 0;
            $stmt->close();
            if (!$exists) return $slug;
            $slug = $base . '-' . (++$i);
        }
    }

    /** Simpan pendaftaran toko lengkap 4 tahap (status langsung approved untuk mode uji coba). */
    public function createVerifiedStore(int $userId, array $d): int
    {
        $slug = $this->makeUniqueSlug($d['store_name']);
        $sql = 'INSERT INTO stores (
                    user_id, store_name, slug, description, logo, city,
                    seller_type, ktp_nik, ktp_name, ktp_photo, selfie_photo, nib_number,
                    pickup_address, contact_email, contact_phone, shipping_couriers, shipping_insurance,
                    balance, status
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, "approved")';
        $stmt = $this->db->prepare($sql);
        $ins = !empty($d['shipping_insurance']) ? 1 : 0;
        $stmt->bind_param(
            'isssssssssssssssi',
            $userId,
            $d['store_name'],
            $slug,
            $d['description'],
            $d['logo'],
            $d['city'],
            $d['seller_type'],
            $d['ktp_nik'],
            $d['ktp_name'],
            $d['ktp_photo'],
            $d['selfie_photo'],
            $d['nib_number'],
            $d['pickup_address'],
            $d['contact_email'],
            $d['contact_phone'],
            $d['shipping_couriers'],
            $ins
        );
        $stmt->execute();
        $id = (int) $this->db->insert_id;
        $stmt->close();
        return $id;
    }

    /** Ubah role user ke seller setelah buka toko. */
    public function promoteUserToSeller(int $userId): void
    {
        $stmt = $this->db->prepare("UPDATE users SET role = 'seller' WHERE id = ? AND role = 'buyer'");
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $stmt->close();
    }

    /** Perbarui profil, alamat, kontak & pengaturan pengiriman toko. */
    public function updateStoreProfile(int $storeId, array $d): void
    {
        $sql = 'UPDATE stores SET
                    store_name = ?, city = ?, description = ?, pickup_address = ?,
                    contact_email = ?, contact_phone = ?, shipping_couriers = ?, shipping_insurance = ?
                WHERE id = ?';
        $stmt = $this->db->prepare($sql);
        $ins = !empty($d['shipping_insurance']) ? 1 : 0;
        $stmt->bind_param(
            'sssssssii',
            $d['store_name'],
            $d['city'],
            $d['description'],
            $d['pickup_address'],
            $d['contact_email'],
            $d['contact_phone'],
            $d['shipping_couriers'],
            $ins,
            $storeId
        );
        $stmt->execute();
        $stmt->close();

        if (!empty($d['logo'])) {
            $stmtL = $this->db->prepare('UPDATE stores SET logo = ? WHERE id = ?');
            $stmtL->bind_param('si', $d['logo'], $storeId);
            $stmtL->execute();
            $stmtL->close();
        }
    }

    /** Simpan / ubah data rekening bank pencairan penjual. */
    public function updateBankAccount(int $storeId, string $bankName, string $accNumber, string $accHolder): void
    {
        $stmt = $this->db->prepare(
            'UPDATE stores SET bank_name = ?, bank_account_number = ?, bank_account_holder = ? WHERE id = ?'
        );
        $stmt->bind_param('sssi', $bankName, $accNumber, $accHolder, $storeId);
        $stmt->execute();
        $stmt->close();
    }

    /** Set / edit saldo penjual secara langsung (fitur simulasi & contoh saldo). */
    public function setBalance(int $storeId, float $newBalance, string $note = 'Penyesuaian saldo simulasi'): void
    {
        $newBalance = max(0, $newBalance);
        $stmt = $this->db->prepare('UPDATE stores SET balance = ? WHERE id = ?');
        $stmt->bind_param('di', $newBalance, $storeId);
        $stmt->execute();
        $stmt->close();

        $stmtLog = $this->db->prepare(
            "INSERT INTO seller_withdrawals (store_id, type, amount, bank_info, note, status)
             VALUES (?, 'adjustment', ?, 'Saldo Toko SIRakyat', ?, 'completed')"
        );
        $stmtLog->bind_param('ids', $storeId, $newBalance, $note);
        $stmtLog->execute();
        $stmtLog->close();
    }

    /** Tarik dana ke rekening terdaftar dan catat mutasi. */
    public function withdrawBalance(int $storeId, float $amount, string $bankInfo, string $note = 'Penarikan saldo penjual'): bool
    {
        $stmt = $this->db->prepare('SELECT balance FROM stores WHERE id = ? LIMIT 1');
        $stmt->bind_param('i', $storeId);
        $stmt->execute();
        $bal = (float) ($stmt->get_result()->fetch_assoc()['balance'] ?? 0);
        $stmt->close();

        if ($amount <= 0 || $amount > $bal) {
            return false;
        }

        $this->db->begin_transaction();
        try {
            $stmtU = $this->db->prepare('UPDATE stores SET balance = balance - ? WHERE id = ?');
            $stmtU->bind_param('di', $amount, $storeId);
            $stmtU->execute();
            $stmtU->close();

            $stmtW = $this->db->prepare(
                "INSERT INTO seller_withdrawals (store_id, type, amount, bank_info, note, status)
                 VALUES (?, 'withdraw', ?, ?, ?, 'completed')"
            );
            $stmtW->bind_param('idss', $storeId, $amount, $bankInfo, $note);
            $stmtW->execute();
            $stmtW->close();

            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            $this->db->rollback();
            return false;
        }
    }

    public function withdrawalsByStore(int $storeId, int $limit = 15): array
    {
        return $this->withdrawalsByStores([$storeId], $limit);
    }

    /** Total saldo aktif gabungan dari seluruh toko milik akun penjual. */
    public function totalBalanceByStores(array $storeIds): float
    {
        if (!$storeIds) return 0.0;
        $in = implode(',', array_map('intval', $storeIds));
        $row = $this->db->query("SELECT COALESCE(SUM(balance), 0) AS total_bal FROM stores WHERE id IN ({$in})")->fetch_assoc();
        return (float) ($row['total_bal'] ?? 0);
    }

    /** Riwayat mutasi & pencairan saldo dari seluruh toko milik akun penjual. */
    public function withdrawalsByStores(array $storeIds, int $limit = 20): array
    {
        if (!$storeIds) return [];
        $in = implode(',', array_map('intval', $storeIds));
        $limit = max(1, (int) $limit);
        $sql = "SELECT sw.*, s.store_name
                FROM seller_withdrawals sw
                LEFT JOIN stores s ON s.id = sw.store_id
                WHERE sw.store_id IN ({$in})
                ORDER BY sw.created_at DESC, sw.id DESC
                LIMIT {$limit}";
        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    /** Tarik saldo gabungan dari seluruh toko milik penjual secara atomik. */
    public function withdrawBalanceFromStores(array $storeIds, int $primaryStoreId, float $amount, string $bankInfo, string $note = 'Penarikan saldo penjual'): bool
    {
        if (!$storeIds || $amount <= 0) return false;
        $totalBal = $this->totalBalanceByStores($storeIds);
        if ($amount > $totalBal) return false;

        $in = implode(',', array_map('intval', $storeIds));
        $this->db->begin_transaction();
        try {
            $rows = $this->db->query("SELECT id, balance FROM stores WHERE id IN ({$in}) AND balance > 0 ORDER BY balance DESC FOR UPDATE")->fetch_all(MYSQLI_ASSOC);
            $remaining = $amount;
            $stmtU = $this->db->prepare('UPDATE stores SET balance = balance - ? WHERE id = ?');
            foreach ($rows as $r) {
                if ($remaining <= 0) break;
                $sid = (int) $r['id'];
                $avail = (float) $r['balance'];
                $deduct = min($avail, $remaining);
                $stmtU->bind_param('di', $deduct, $sid);
                $stmtU->execute();
                $remaining = round($remaining - $deduct, 2);
            }
            $stmtU->close();

            if ($remaining > 0.01) {
                $this->db->rollback();
                return false;
            }

            $stmtW = $this->db->prepare(
                "INSERT INTO seller_withdrawals (store_id, type, amount, bank_info, note, status)
                 VALUES (?, 'withdraw', ?, ?, ?, 'completed')"
            );
            $stmtW->bind_param('idss', $primaryStoreId, $amount, $bankInfo, $note);
            $stmtW->execute();
            $stmtW->close();

            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            $this->db->rollback();
            return false;
        }
    }

    /** Statistik KPI ringkasan dashboard penjual untuk seluruh toko milik user. */
    public function dashboardStats(array $storeIds): array
    {
        if (!$storeIds) {
            return ['revenue' => 0, 'total_orders' => 0, 'pending_orders' => 0, 'total_products' => 0, 'items_sold' => 0, 'avg_rating' => 4.9];
        }
        $in = implode(',', array_map('intval', $storeIds));

        $prodCount = (int) $this->db->query("SELECT COUNT(*) AS n FROM products WHERE store_id IN ({$in})")->fetch_assoc()['n'];

        $ordRes = $this->db->query(
            "SELECT COUNT(DISTINCT oi.order_id) AS total_orders,
                    SUM(CASE WHEN o.status IN ('paid','processing','shipped','completed') THEN oi.subtotal ELSE 0 END) AS revenue,
                    SUM(CASE WHEN o.status IN ('paid','processing','shipped','completed') THEN oi.quantity ELSE 0 END) AS items_sold,
                    COUNT(DISTINCT CASE WHEN o.status IN ('pending','paid') THEN oi.order_id END) AS pending_orders
             FROM order_items oi
             JOIN orders o ON o.id = oi.order_id
             WHERE oi.store_id IN ({$in})"
        )->fetch_assoc();

        $avgRating = 4.9;
        try {
            $rRow = $this->db->query(
                "SELECT AVG(r.rating) AS avg_r FROM reviews r JOIN products p ON p.id = r.product_id WHERE p.store_id IN ({$in})"
            )->fetch_assoc();
            if (!empty($rRow['avg_r'])) $avgRating = round((float) $rRow['avg_r'], 1);
        } catch (mysqli_sql_exception $e) {}

        return [
            'revenue'        => (float) ($ordRes['revenue'] ?? 0),
            'total_orders'   => (int) ($ordRes['total_orders'] ?? 0),
            'pending_orders' => (int) ($ordRes['pending_orders'] ?? 0),
            'total_products' => $prodCount,
            'items_sold'     => (int) ($ordRes['items_sold'] ?? 0),
            'avg_rating'     => $avgRating,
        ];
    }

    /** Pesanan masuk milik toko-toko penjual (bisa difilter status). */
    public function incomingOrders(array $storeIds, string $status = '', int $limit = 30): array
    {
        if (!$storeIds) return [];
        if (!class_exists('PesananModel', false)) {
            require_once BASE_PATH . '/app/models/PesananModel.php';
        }
        new PesananModel($this->db);

        $in = implode(',', array_map('intval', $storeIds));
        $where = "oi.store_id IN ({$in})";
        if ($status !== '' && in_array($status, ['pending', 'paid', 'processing', 'shipped', 'completed', 'cancelled'], true)) {
            $where .= " AND o.status = '" . $this->db->real_escape_string($status) . "'";
        }

        $sql = "SELECT o.id, o.order_code, o.shipping_address, o.courier, o.payment_category, o.payment_method, o.payment_proof, o.status, o.created_at,
                       u.name AS buyer_name, u.phone AS buyer_phone,
                       SUM(oi.subtotal) AS store_subtotal,
                       SUM(oi.quantity) AS total_qty,
                       MIN(p.name) AS first_product_name,
                       MIN(p.image) AS first_product_image,
                       MIN(p.slug) AS first_product_slug,
                       COUNT(oi.id) AS item_count
                FROM order_items oi
                JOIN orders o ON o.id = oi.order_id
                JOIN users u ON u.id = o.user_id
                JOIN products p ON p.id = oi.product_id
                WHERE {$where}
                GROUP BY o.id
                ORDER BY o.created_at DESC, o.id DESC
                LIMIT {$limit}";
        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    /** Perbarui status pesanan (memastikan order memang berisi item dari toko penjual ini). */
    public function updateOrderStatus(array $storeIds, int $orderId, string $newStatus): bool
    {
        if (!$storeIds || !in_array($newStatus, ['processing', 'shipped', 'cancelled'], true)) {
            return false;
        }
        $in = implode(',', array_map('intval', $storeIds));
        $check = $this->db->query(
            "SELECT o.status FROM order_items oi
             JOIN orders o ON o.id = oi.order_id
             WHERE oi.order_id = {$orderId} AND oi.store_id IN ({$in})
             LIMIT 1"
        );
        if (!$check || $check->num_rows === 0) {
            return false;
        }
        $current = $check->fetch_assoc()['status'] ?? '';
        if (in_array($current, ['completed', 'cancelled'], true)) {
            return false;
        }
        $stmt = $this->db->prepare('UPDATE orders SET status = ? WHERE id = ?');
        $stmt->bind_param('si', $newStatus, $orderId);
        $stmt->execute();
        $stmt->close();
        return true;
    }

    /** Produk terlaris milik penjual. */
    public function topProducts(array $storeIds, int $limit = 3): array
    {
        if (!$storeIds) return [];
        $in = implode(',', array_map('intval', $storeIds));
        $sql = "SELECT p.id, p.name, p.slug, p.price, p.image, p.stock, c.slug AS category_slug,
                       COALESCE(SUM(oi.quantity), 0) AS sold
                FROM products p
                JOIN categories c ON c.id = p.category_id
                LEFT JOIN order_items oi ON oi.product_id = p.id
                WHERE p.store_id IN ({$in})
                GROUP BY p.id
                ORDER BY sold DESC, p.id ASC
                LIMIT {$limit}";
        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    /** Distribusi kategori populer milik penjual. */
    public function categoryBreakdown(array $storeIds): array
    {
        if (!$storeIds) return [];
        $in = implode(',', array_map('intval', $storeIds));
        $sql = "SELECT c.name, c.slug, COUNT(p.id) AS total_prod
                FROM products p
                JOIN categories c ON c.id = p.category_id
                WHERE p.store_id IN ({$in})
                GROUP BY c.id
                ORDER BY total_prod DESC
                LIMIT 4";
        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    /** Aktivitas terbaru penjual dari audit_logs. */
    public function recentActivities(int $userId, int $limit = 4): array
    {
        $stmt = $this->db->prepare('SELECT action, description, created_at FROM audit_logs WHERE user_id = ? ORDER BY created_at DESC, id DESC LIMIT ?');
        $stmt->bind_param('ii', $userId, $limit);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    /** Ulasan pembeli untuk produk-produk milik toko penjual. */
    public function storeReviews(array $storeIds, int $limit = 20): array
    {
        if (!$storeIds) return [];
        if (!class_exists('ReviewModel', false)) {
            require_once BASE_PATH . '/app/models/ReviewModel.php';
        }
        new ReviewModel($this->db);

        $in = implode(',', array_map('intval', $storeIds));
        try {
            $sql = "SELECT r.*, u.name AS buyer_name, p.name AS product_name, p.slug AS product_slug, p.image AS product_image
                    FROM reviews r
                    JOIN users u ON u.id = r.user_id
                    JOIN products p ON p.id = r.product_id
                    WHERE p.store_id IN ({$in})
                    ORDER BY r.created_at DESC, r.id DESC
                    LIMIT {$limit}";
            return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            return [];
        }
    }

    /** Simpan balasan penjual pada ulasan pembeli milik produk toko ini. */
    public function replyReview(array $storeIds, int $reviewId, string $reply): bool
    {
        if (!$storeIds || $reviewId <= 0 || trim($reply) === '') return false;
        if (!class_exists('ReviewModel', false)) {
            require_once BASE_PATH . '/app/models/ReviewModel.php';
        }
        new ReviewModel($this->db);

        $in = implode(',', array_map('intval', $storeIds));
        $chk = $this->db->query(
            "SELECT r.id FROM reviews r
             JOIN products p ON p.id = r.product_id
             WHERE r.id = {$reviewId} AND p.store_id IN ({$in})
             LIMIT 1"
        );
        if (!$chk || $chk->num_rows === 0) return false;

        $stmt = $this->db->prepare('UPDATE reviews SET seller_reply = ?, seller_reply_at = NOW() WHERE id = ?');
        $stmt->bind_param('si', $reply, $reviewId);
        $stmt->execute();
        $stmt->close();
        return true;
    }
}
