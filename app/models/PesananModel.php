<?php
/**
 * PesananModel: promo voucher, pembuatan transaksi checkout (Transfer Bank/E-Wallet/COD),
 * upload bukti pembayaran, riwayat pesanan, dan pencairan saldo otomatis ke toko saat selesai.
 */
class PesananModel
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
        $this->ensurePaymentSchema();
    }

    /** Pastikan kolom pembayaran terbaru di tabel orders tersedia otomatis. */
    public function ensurePaymentSchema(): void
    {
        static $done = false;
        if ($done) return;
        $done = true;

        $cols = [
            'subtotal_produk'  => "DECIMAL(12,2) NOT NULL DEFAULT 0 AFTER discount_amount",
            'ongkir'           => "DECIMAL(12,2) NOT NULL DEFAULT 0 AFTER subtotal_produk",
            'courier'          => "VARCHAR(60) NULL DEFAULT 'Reguler UMKM' AFTER total_amount",
            'payment_category' => "ENUM('bank_transfer','ewallet','cod') NOT NULL DEFAULT 'bank_transfer' AFTER shipping_address",
            'payment_deadline' => "DATETIME NULL AFTER payment_proof",
        ];

        try {
            $existing = [];
            $res = $this->db->query('SHOW COLUMNS FROM orders');
            while ($r = $res->fetch_assoc()) {
                $existing[$r['Field']] = true;
            }
            foreach ($cols as $col => $def) {
                if (!isset($existing[$col])) {
                    $this->db->query("ALTER TABLE orders ADD COLUMN {$col} {$def}");
                }
            }
        } catch (mysqli_sql_exception $e) {
            // Abaikan bila hak ALTER terbatas
        }
    }

    /** Daftar promo aktif yang masih berlaku (mendukung persen, nominal, gratis ongkir, kuota). */
    public function activePromos(): array
    {
        try {
            $sql = "SELECT *
                    FROM promos
                    WHERE is_active = 1
                      AND (start_date IS NULL OR start_date <= CURDATE())
                      AND (valid_until IS NULL OR valid_until >= CURDATE())
                      AND (quota = 0 OR used_count < quota)
                    ORDER BY id DESC";
            return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            $sql = "SELECT id, code, title, discount_percent, min_purchase, valid_until
                    FROM promos
                    WHERE is_active = 1 AND (valid_until IS NULL OR valid_until >= CURDATE())
                    ORDER BY discount_percent DESC";
            return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
        }
    }

    /** Cari dan validasi kode promo (persen + maks potongan, nominal Rp, gratis ongkir, kuota, pengguna baru). */
    public function validatePromo(string $code, float $subtotal, int $userId = 0, float $shippingCost = 0.0): array
    {
        $code = strtoupper(trim($code));
        if ($code === '') {
            return ['ok' => false, 'message' => 'Masukkan kode voucher terlebih dahulu.'];
        }

        $stmt = $this->db->prepare('SELECT * FROM promos WHERE UPPER(code) = ? LIMIT 1');
        $stmt->bind_param('s', $code);
        $stmt->execute();
        $promo = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$promo || !(int) $promo['is_active']) {
            return ['ok' => false, 'message' => 'Kode voucher tidak ditemukan atau sudah tidak aktif.'];
        }
        if (!empty($promo['start_date']) && $promo['start_date'] > date('Y-m-d')) {
            return ['ok' => false, 'message' => 'Voucher belum memasuki masa berlaku.'];
        }
        if (!empty($promo['valid_until']) && $promo['valid_until'] < date('Y-m-d')) {
            return ['ok' => false, 'message' => 'Masa berlaku voucher sudah berakhir.'];
        }
        $quota = (int) ($promo['quota'] ?? 0);
        $used  = (int) ($promo['used_count'] ?? 0);
        if ($quota > 0 && $used >= $quota) {
            return ['ok' => false, 'message' => 'Kuota penggunaan voucher ini sudah habis.'];
        }
        if (($promo['target_audience'] ?? 'all') === 'new_user' && $userId > 0) {
            $stOrd = $this->db->prepare("SELECT COUNT(*) AS n FROM orders WHERE user_id = ? AND status <> 'cancelled'");
            $stOrd->bind_param('i', $userId);
            $stOrd->execute();
            $prevOrders = (int) ($stOrd->get_result()->fetch_assoc()['n'] ?? 0);
            $stOrd->close();
            if ($prevOrders > 0) {
                return ['ok' => false, 'message' => 'Voucher ini khusus untuk pengguna baru (pesanan pertama).'];
            }
        }
        if ($subtotal < (float) $promo['min_purchase']) {
            return [
                'ok'      => false,
                'message' => 'Minimal belanja Rp' . number_format((float) $promo['min_purchase'], 0, ',', '.') . ' untuk voucher ini.',
            ];
        }

        $type = $promo['discount_type'] ?? 'percent';
        $val  = (float) (($promo['discount_value'] ?? 0) > 0 ? $promo['discount_value'] : ($promo['discount_percent'] ?? 0));
        $maxD = (float) ($promo['max_discount'] ?? 0);

        if ($type === 'free_shipping') {
            $discount = $shippingCost > 0 ? $shippingCost : 0.0;
            $msg = "Voucher {$promo['code']} aktif! Gratis Ongkir diterapkan.";
        } elseif ($type === 'fixed') {
            $discount = min($subtotal, max(0.0, $val));
            $msg = "Voucher {$promo['code']} aktif! Potongan Rp" . number_format($discount, 0, ',', '.') . '.';
        } else {
            $discount = round($subtotal * ($val / 100), 2);
            if ($maxD > 0 && $discount > $maxD) {
                $discount = $maxD;
            }
            $msg = "Voucher {$promo['code']} aktif! Hemat " . (int)$val . "% (Rp" . number_format($discount, 0, ',', '.') . ').';
        }

        return [
            'ok'            => true,
            'promo'         => $promo,
            'discount'      => $discount,
            'discount_type' => $type,
            'message'       => $msg,
        ];
    }

    /** Buat pesanan baru dalam transaksi database dan kurangi stok produk. */
    public function createOrder(
        int $userId,
        array $items,
        string $shippingAddress,
        string $courier,
        string $paymentCategory,
        string $paymentMethod,
        ?int $promoId,
        float $subtotalProduk,
        float $ongkir,
        float $discountAmount,
        float $totalAmount
    ): array {
        $orderCode = 'SRK-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        $isCod = ($paymentCategory === 'cod');
        $initialStatus = $isCod ? 'processing' : 'pending';
        $deadline = $isCod ? null : date('Y-m-d H:i:s', time() + 86400);

        $this->db->begin_transaction();
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO orders (
                    order_code, user_id, promo_id, discount_amount, subtotal_produk, ongkir, total_amount,
                    courier, shipping_address, payment_category, payment_method, payment_proof, payment_deadline, status
                 ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NULL, ?, ?)'
            );
            $stmt->bind_param(
                'siiddddssssss',
                $orderCode,
                $userId,
                $promoId,
                $discountAmount,
                $subtotalProduk,
                $ongkir,
                $totalAmount,
                $courier,
                $shippingAddress,
                $paymentCategory,
                $paymentMethod,
                $deadline,
                $initialStatus
            );
            $stmt->execute();
            $orderId = (int) $this->db->insert_id;
            $stmt->close();

            if ($promoId !== null && $promoId > 0) {
                try {
                    $this->db->query("UPDATE promos SET used_count = used_count + 1 WHERE id = " . (int) $promoId);
                } catch (mysqli_sql_exception $e) {}
            }

            $stmtItem = $this->db->prepare(
                'INSERT INTO order_items (order_id, product_id, store_id, quantity, price, subtotal)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $stmtStock = $this->db->prepare(
                'UPDATE products SET stock = GREATEST(0, stock - ?) WHERE id = ?'
            );

            foreach ($items as $it) {
                $pid = (int) $it['product_id'];
                $sid = (int) $it['store_id'];
                $qty = (int) $it['quantity'];
                $price = (float) $it['price'];
                $sub = $price * $qty;

                $stmtItem->bind_param('iiiidd', $orderId, $pid, $sid, $qty, $price, $sub);
                $stmtItem->execute();

                $stmtStock->bind_param('ii', $qty, $pid);
                $stmtStock->execute();
            }
            $stmtItem->close();
            $stmtStock->close();

            $this->db->commit();
            return ['id' => $orderId, 'order_code' => $orderCode, 'status' => $initialStatus];
        } catch (Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    /** Ambil satu pesanan milik user tertentu lengkap dengan itemnya. */
    public function findUserOrder(int $orderId, int $userId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT o.*, pr.code AS promo_code
             FROM orders o
             LEFT JOIN promos pr ON pr.id = o.promo_id
             WHERE o.id = ? AND o.user_id = ?
             LIMIT 1'
        );
        $stmt->bind_param('ii', $orderId, $userId);
        $stmt->execute();
        $ord = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$ord) return null;

        $stmtItems = $this->db->prepare(
            'SELECT oi.*, p.name, p.slug, p.image, s.store_name, s.city
             FROM order_items oi
             JOIN products p ON p.id = oi.product_id
             JOIN stores s ON s.id = oi.store_id
             WHERE oi.order_id = ?'
        );
        $stmtItems->bind_param('i', $orderId);
        $stmtItems->execute();
        $ord['items'] = $stmtItems->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmtItems->close();
        return $ord;
    }

    /** Simpan nama file bukti bayar dan ubah status menjadi paid (Menunggu Verifikasi Penjual). */
    public function attachPaymentProof(int $orderId, int $userId, string $filename): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE orders
             SET payment_proof = ?, status = 'paid'
             WHERE id = ? AND user_id = ? AND status IN ('pending','paid')"
        );
        $stmt->bind_param('sii', $filename, $orderId, $userId);
        $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();
        return $affected > 0;
    }

    /**
     * Pembeli mengonfirmasi pesanan diterima (shipped -> completed):
     * - Ubah status orders menjadi completed
     * - Tambahkan pendapatan barang (subtotal - porsi diskon, tanpa ongkir) ke stores.balance
     * - Catat riwayat dana masuk ke seller_withdrawals (type = 'income')
     */
    public function completeOrderAndCreditStores(int $orderId, int $userId): ?array
    {
        // Pastikan kolom stores.balance & tabel seller_withdrawals tersedia
        require_once BASE_PATH . '/app/models/TokoModel.php';
        new TokoModel($this->db);

        $this->db->begin_transaction();
        try {
            $stmt = $this->db->prepare(
                "SELECT id, order_code, discount_amount, subtotal_produk, status
                 FROM orders
                 WHERE id = ? AND user_id = ? AND status = 'shipped'
                 FOR UPDATE"
            );
            $stmt->bind_param('ii', $orderId, $userId);
            $stmt->execute();
            $ord = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$ord) {
                $this->db->rollback();
                return null;
            }

            $stmtU = $this->db->prepare("UPDATE orders SET status = 'completed' WHERE id = ?");
            $stmtU->bind_param('i', $orderId);
            $stmtU->execute();
            $stmtU->close();

            // Ambil subtotal produk per toko pada pesanan ini
            $stmtG = $this->db->prepare(
                'SELECT store_id, SUM(subtotal) AS store_sub FROM order_items WHERE order_id = ? GROUP BY store_id'
            );
            $stmtG->bind_param('i', $orderId);
            $stmtG->execute();
            $groups = $stmtG->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmtG->close();

            $grossAll = 0.0;
            foreach ($groups as $g) $grossAll += (float) $g['store_sub'];
            $discountAll = (float) ($ord['discount_amount'] ?? 0);

            $stmtBal = $this->db->prepare('UPDATE stores SET balance = balance + ? WHERE id = ?');
            $stmtLog = $this->db->prepare(
                "INSERT INTO seller_withdrawals (store_id, type, amount, bank_info, note, status)
                 VALUES (?, 'income', ?, ?, ?, 'completed')"
            );

            $creditedTotal = 0.0;
            $bankInfo = 'Penjualan #' . $ord['order_code'];
            $note = 'Dana masuk dari pesanan selesai (dikonfirmasi pembeli)';

            foreach ($groups as $g) {
                $sid = (int) $g['store_id'];
                $sub = (float) $g['store_sub'];
                $shareDisc = ($grossAll > 0 && $discountAll > 0) ? round(($sub / $grossAll) * $discountAll, 2) : 0.0;
                $netStore = max(0.0, round($sub - $shareDisc, 2));

                if ($netStore > 0) {
                    $stmtBal->bind_param('di', $netStore, $sid);
                    $stmtBal->execute();

                    $stmtLog->bind_param('idss', $sid, $netStore, $bankInfo, $note);
                    $stmtLog->execute();
                    $creditedTotal += $netStore;
                }
            }
            $stmtBal->close();
            $stmtLog->close();

            $this->db->commit();
            return ['order_code' => $ord['order_code'], 'credited' => $creditedTotal];
        } catch (Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    /** Ambil riwayat pesanan milik user lengkap dengan item-itemnya. */
    public function ordersByUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT o.*, pr.code AS promo_code
             FROM orders o
             LEFT JOIN promos pr ON pr.id = o.promo_id
             WHERE o.user_id = ?
             ORDER BY o.created_at DESC, o.id DESC'
        );
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        if (!$orders) return [];

        $stmtItems = $this->db->prepare(
            'SELECT oi.*, p.name, p.slug, p.image, s.store_name, s.city
             FROM order_items oi
             JOIN products p ON p.id = oi.product_id
             JOIN stores s ON s.id = oi.store_id
             WHERE oi.order_id = ?'
        );

        foreach ($orders as &$ord) {
            $oid = (int) $ord['id'];
            $stmtItems->bind_param('i', $oid);
            $stmtItems->execute();
            $ord['items'] = $stmtItems->get_result()->fetch_all(MYSQLI_ASSOC);
        }
        unset($ord);
        $stmtItems->close();
        return $orders;
    }
}
