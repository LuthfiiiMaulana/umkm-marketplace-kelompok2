<?php
/**
 * ProdukModel: query tabel products (JOIN stores & categories).
 */
class ProdukModel
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    /** SELECT dasar: produk aktif milik toko approved, plus jumlah terjual dari order_items. */
    private function baseSelect(): string
    {
        return "SELECT p.*, s.store_name, s.city, c.name AS category_name, c.slug AS category_slug,
                COALESCE((SELECT SUM(oi.quantity) FROM order_items oi
                          JOIN orders o ON o.id = oi.order_id
                          WHERE oi.product_id = p.id
                            AND o.status IN ('paid','processing','shipped','completed')), 0) AS sold
                FROM products p
                JOIN stores s ON s.id = p.store_id
                JOIN categories c ON c.id = p.category_id
                WHERE p.status = 'active' AND s.status = 'approved'";
    }

    private function fetchAll(string $sql, string $types = '', array $params = []): array
    {
        $stmt = $this->db->prepare($sql);
        if ($types !== '') {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    /** Produk promo hari ini (terbaru ditambahkan lebih dulu berdasarkan id). */
    public function promo(int $limit = 10): array
    {
        return $this->fetchAll($this->baseSelect() . ' ORDER BY p.id ASC LIMIT ?', 'i', [$limit]);
    }

    /** Rekomendasi: urut terlaris. */
    public function recommended(int $limit = 10): array
    {
        return $this->fetchAll($this->baseSelect() . ' ORDER BY sold DESC, p.id ASC LIMIT ?', 'i', [$limit]);
    }

    /** Katalog dengan filter opsional kategori (id) dan kata kunci. */
    public function search(?int $categoryId, string $keyword = '', int $limit = 40): array
    {
        $sql = $this->baseSelect();
        $types = '';
        $params = [];
        if ($categoryId) {
            $sql .= ' AND p.category_id = ?';
            $types .= 'i';
            $params[] = $categoryId;
        }
        if ($keyword !== '') {
            $sql .= ' AND (p.name LIKE ? OR p.description LIKE ? OR s.store_name LIKE ?)';
            $like = '%' . $keyword . '%';
            $types .= 'sss';
            array_push($params, $like, $like, $like);
        }
        $sql .= ' ORDER BY p.id ASC LIMIT ?';
        $types .= 'i';
        $params[] = $limit;
        return $this->fetchAll($sql, $types, $params);
    }

    public function findBySlug(string $slug): ?array
    {
        $rows = $this->fetchAll($this->baseSelect() . ' AND p.slug = ? LIMIT 1', 's', [$slug]);
        return $rows[0] ?? null;
    }

    public function findById(int $id): ?array
    {
        $rows = $this->fetchAll($this->baseSelect() . ' AND p.id = ? LIMIT 1', 'i', [$id]);
        return $rows[0] ?? null;
    }

    /** Produk lain dalam kategori yang sama. */
    public function related(int $categoryId, int $excludeId, int $limit = 5): array
    {
        return $this->fetchAll(
            $this->baseSelect() . ' AND p.category_id = ? AND p.id <> ? ORDER BY sold DESC LIMIT ?',
            'iii',
            [$categoryId, $excludeId, $limit]
        );
    }
}
