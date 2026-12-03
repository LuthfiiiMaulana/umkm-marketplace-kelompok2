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

    public function has(int $userId, int $productId): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM wishlists WHERE user_id = ? AND product_id = ? LIMIT 1');
        $stmt->bind_param('ii', $userId, $productId);
        $stmt->execute();
        $found = $stmt->get_result()->num_rows > 0;
        $stmt->close();
        return $found;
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
}
