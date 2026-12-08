<?php
/**
 * WishlistModel: query tabel wishlists.
 */
class WishlistModel
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    public function countItems(int $userId): int
    {
        try {
            $stmt = $this->db->prepare('SELECT COUNT(*) AS n FROM wishlists WHERE user_id = ?');
            $stmt->bind_param('i', $userId);
            $stmt->execute();
            $n = (int) $stmt->get_result()->fetch_assoc()['n'];
            $stmt->close();
            return $n;
        } catch (mysqli_sql_exception $e) {
            return 0;
        }
    }

    public function has(int $userId, int $productId): bool
    {
        try {
            $stmt = $this->db->prepare('SELECT 1 FROM wishlists WHERE user_id = ? AND product_id = ? LIMIT 1');
            $stmt->bind_param('ii', $userId, $productId);
            $stmt->execute();
            $found = $stmt->get_result()->num_rows > 0;
            $stmt->close();
            return $found;
        } catch (mysqli_sql_exception $e) {
            return false;
        }
    }

    /** Ambil daftar produk favorit user (JOIN products, stores, categories, sold). */
    public function itemsByUser(int $userId): array
    {
        try {
            $sql = "SELECT w.id AS wishlist_id, w.created_at AS wished_at,
                           p.*, s.store_name, s.city, c.name AS category_name, c.slug AS category_slug,
                           COALESCE((SELECT SUM(oi.quantity) FROM order_items oi
                                     JOIN orders o ON o.id = oi.order_id
                                     WHERE oi.product_id = p.id
                                       AND o.status IN ('paid','processing','shipped','completed')), 0) AS sold
                    FROM wishlists w
                    JOIN products p ON p.id = w.product_id
                    JOIN stores s ON s.id = p.store_id
                    JOIN categories c ON c.id = p.category_id
                    WHERE w.user_id = ? AND p.status = 'active'
                    ORDER BY w.created_at DESC, w.id DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('i', $userId);
            $stmt->execute();
            $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
            return $rows;
        } catch (mysqli_sql_exception $e) {
            return [];
        }
    }

    /** Tambah jika belum ada, hapus jika sudah ada. Mengembalikan true bila sekarang difavoritkan. */
    public function toggle(int $userId, int $productId): bool
    {
        if ($this->has($userId, $productId)) {
            $stmt = $this->db->prepare('DELETE FROM wishlists WHERE user_id = ? AND product_id = ?');
            $added = false;
        } else {
            $stmt = $this->db->prepare('INSERT INTO wishlists (user_id, product_id) VALUES (?, ?)');
            $added = true;
        }
        $stmt->bind_param('ii', $userId, $productId);
        $stmt->execute();
        $stmt->close();
        return $added;
    }

    public function removeByProduct(int $userId, int $productId): void
    {
        $stmt = $this->db->prepare('DELETE FROM wishlists WHERE user_id = ? AND product_id = ?');
        $stmt->bind_param('ii', $userId, $productId);
        $stmt->execute();
        $stmt->close();
    }
}
