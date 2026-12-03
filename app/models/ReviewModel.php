<?php
/**
 * ReviewModel: query tabel reviews (ulasan produk pembeli).
 * Aman walau tabel reviews belum sempat di-import (mengembalikan array kosong).
 */
class ReviewModel
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    public function byProduct(int $productId): array
    {
        try {
            $sql = 'SELECT r.id, r.rating, r.comment, r.created_at, u.name
                    FROM reviews r
                    JOIN users u ON u.id = r.user_id
                    WHERE r.product_id = ?
                    ORDER BY r.created_at DESC, r.id DESC';
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('i', $productId);
            $stmt->execute();
            $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
            return $rows;
        } catch (mysqli_sql_exception $e) {
            return [];
        }
    }

    public function add(int $productId, int $userId, int $rating, string $comment): bool
    {
        try {
            $rating = max(1, min(5, $rating));
            $stmt = $this->db->prepare('INSERT INTO reviews (product_id, user_id, rating, comment) VALUES (?, ?, ?, ?)');
            $stmt->bind_param('iiis', $productId, $userId, $rating, $comment);
            $stmt->execute();
            $stmt->close();
            return true;
        } catch (mysqli_sql_exception $e) {
            return false;
        }
    }
}
