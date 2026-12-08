<?php
/**
 * PesananModel: promo voucher, pembuatan transaksi checkout (orders + order_items), dan riwayat pesanan.
 */
class PesananModel
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    /** Daftar promo aktif yang masih berlaku (untuk ditampilkan sebagai saran voucher di checkout). */
    public function activePromos(): array
    {
        $sql = "SELECT id, code, title, discount_percent, min_purchase, valid_until
                FROM promos
                WHERE is_active = 1 AND (valid_until IS NULL OR valid_until >= CURDATE())
                ORDER BY discount_percent DESC";
        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    /** Cari dan validasi kode promo terhadap subtotal belanja. */
    public function validatePromo(string $code, float $subtotal): array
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
        if (!empty($promo['valid_until']) && $promo['valid_until'] < date('Y-m-d')) {
            return ['ok' => false, 'message' => 'Masa berlaku voucher sudah berakhir.'];
        }
        if ($subtotal < (float) $promo['min_purchase']) {
            return [
                'ok' => false,
                'message' => 'Minimal belanja Rp' . number_format((float) $promo['min_purchase'], 0, ',', '.') . ' untuk voucher ini.',
            ];
        }

        $discount = round($subtotal * ((int) $promo['discount_percent'] / 100), 2);
        return [
            'ok'       => true,
            'promo'    => $promo,
            'discount' => $discount,
            'message'  => "Voucher {$promo['code']} aktif! Hemat {$promo['discount_percent']}%.",
        ];
    }

    /** Buat pesanan baru dalam transaksi database dan kurangi stok produk. */
    public function createOrder(
        int $userId,
        array $items,
        string $shippingAddress,
        string $paymentMethod,
        ?string $paymentProof,
        ?int $promoId,
        float $discountAmount,
        float $totalAmount
    ): array {
        $orderCode = 'SRK-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));

        $this->db->begin_transaction();
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO orders (order_code, user_id, promo_id, discount_amount, total_amount, shipping_address, payment_method, payment_proof, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, "pending")'
            );
            $stmt->bind_param(
                'siiddsss',
                $orderCode,
                $userId,
                $promoId,
                $discountAmount,
                $totalAmount,
                $shippingAddress,
                $paymentMethod,
                $paymentProof
            );
            $stmt->execute();
            $orderId = (int) $this->db->insert_id;
            $stmt->close();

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
            return ['id' => $orderId, 'order_code' => $orderCode];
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
