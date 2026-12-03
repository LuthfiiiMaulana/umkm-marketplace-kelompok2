<?php
/**
 * KeranjangModel: query tabel carts.
 */
class KeranjangModel
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    /** Jumlah baris produk berbeda di keranjang. */
    public function countItems(int $userId): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) AS n FROM carts WHERE user_id = ?');
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $n = (int) $stmt->get_result()->fetch_assoc()['n'];
        $stmt->close();
        return $n;
    }

    /** Tambah produk; jika sudah ada, quantity ditambah (maksimal sebesar stok). */
    public function add(int $userId, int $productId, int $qty, int $stock): void
    {
        $qty = max(1, $qty);
        $stmt = $this->db->prepare('SELECT id, quantity FROM carts WHERE user_id = ? AND product_id = ? LIMIT 1');
        $stmt->bind_param('ii', $userId, $productId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($row) {
            $newQty = min($stock, $row['quantity'] + $qty);
            $stmt = $this->db->prepare('UPDATE carts SET quantity = ? WHERE id = ?');
            $stmt->bind_param('ii', $newQty, $row['id']);
        } else {
            $newQty = min($stock, $qty);
            $stmt = $this->db->prepare('INSERT INTO carts (user_id, product_id, quantity) VALUES (?, ?, ?)');
            $stmt->bind_param('iii', $userId, $productId, $newQty);
        }
        $stmt->execute();
        $stmt->close();
    }
}
