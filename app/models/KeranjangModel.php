<?php
/**
 * KeranjangModel: query tabel carts (JOIN products, stores, categories).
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

    /** Ambil semua item keranjang user lengkap dengan info produk & toko. */
    public function itemsByUser(int $userId): array
    {
        $sql = "SELECT ct.id AS cart_id, ct.quantity, ct.product_id,
                       p.name, p.slug, p.price, p.stock, p.image, p.store_id,
                       s.store_name, s.city, c.name AS category_name, c.slug AS category_slug
                FROM carts ct
                JOIN products p ON p.id = ct.product_id
                JOIN stores s ON s.id = p.store_id
                JOIN categories c ON c.id = p.category_id
                WHERE ct.user_id = ? AND p.status = 'active'
                ORDER BY s.store_name ASC, ct.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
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

    /** Ubah jumlah item milik user; jika qty <= 0 maka dihapus. */
    public function updateQuantity(int $userId, int $cartId, int $qty): void
    {
        if ($qty <= 0) {
            $this->remove($userId, $cartId);
            return;
        }
        $stmt = $this->db->prepare(
            'SELECT ct.id, p.stock FROM carts ct JOIN products p ON p.id = ct.product_id WHERE ct.id = ? AND ct.user_id = ? LIMIT 1'
        );
        $stmt->bind_param('ii', $cartId, $userId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$row) return;

        $capped = min(max(1, (int) $row['stock']), $qty);
        $stmt = $this->db->prepare('UPDATE carts SET quantity = ? WHERE id = ? AND user_id = ?');
        $stmt->bind_param('iii', $capped, $cartId, $userId);
        $stmt->execute();
        $stmt->close();
    }

    public function remove(int $userId, int $cartId): void
    {
        $stmt = $this->db->prepare('DELETE FROM carts WHERE id = ? AND user_id = ?');
        $stmt->bind_param('ii', $cartId, $userId);
        $stmt->execute();
        $stmt->close();
    }

    public function clear(int $userId): void
    {
        $stmt = $this->db->prepare('DELETE FROM carts WHERE user_id = ?');
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $stmt->close();
    }
}
