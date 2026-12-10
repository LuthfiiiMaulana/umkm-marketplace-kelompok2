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
        return "SELECT p.*, s.store_name, s.city, s.logo AS store_logo, c.name AS category_name, c.slug AS category_slug,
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

    /** Produk terbaru ditambahkan (untuk feed Update Barang di Notifikasi). */
    public function latest(int $limit = 4): array
    {
        return $this->fetchAll($this->baseSelect() . ' ORDER BY p.id DESC LIMIT ?', 'i', [$limit]);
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

    /** Daftar produk milik toko-toko penjual (termasuk status inactive). */
    public function byStores(array $storeIds, string $keyword = '', ?int $categoryId = null): array
    {
        if (!$storeIds) return [];
        $in = implode(',', array_map('intval', $storeIds));
        $sql = "SELECT p.*, s.store_name, s.city, c.name AS category_name, c.slug AS category_slug,
                       COALESCE((SELECT SUM(oi.quantity) FROM order_items oi WHERE oi.product_id = p.id), 0) AS sold
                FROM products p
                JOIN stores s ON s.id = p.store_id
                JOIN categories c ON c.id = p.category_id
                WHERE p.store_id IN ({$in})";
        $types = '';
        $params = [];
        if ($categoryId) {
            $sql .= ' AND p.category_id = ?';
            $types .= 'i';
            $params[] = $categoryId;
        }
        if ($keyword !== '') {
            $sql .= ' AND (p.name LIKE ? OR p.description LIKE ?)';
            $like = '%' . $keyword . '%';
            $types .= 'ss';
            array_push($params, $like, $like);
        }
        $sql .= ' ORDER BY p.id DESC';
        return $this->fetchAll($sql, $types, $params);
    }

    public function makeUniqueSlug(string $name): string
    {
        $base = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $name), '-'));
        if ($base === '') $base = 'produk-umkm';
        $slug = $base;
        $i = 1;
        while (true) {
            $stmt = $this->db->prepare('SELECT 1 FROM products WHERE slug = ? LIMIT 1');
            $stmt->bind_param('s', $slug);
            $stmt->execute();
            $exists = $stmt->get_result()->num_rows > 0;
            $stmt->close();
            if (!$exists) return $slug;
            $slug = $base . '-' . (++$i);
        }
    }

    /** Tambah produk baru oleh penjual. */
    public function createBySeller(int $storeId, array $d): int
    {
        $slug = $this->makeUniqueSlug($d['name']);
        $weight = max(50, (int) ($d['weight_gram'] ?? 500));
        $status = in_array($d['status'] ?? 'active', ['active', 'inactive'], true) ? $d['status'] : 'active';
        $stmt = $this->db->prepare(
            'INSERT INTO products (store_id, category_id, name, slug, description, price, stock, weight_gram, image, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->bind_param(
            'iisssdiiss',
            $storeId,
            $d['category_id'],
            $d['name'],
            $slug,
            $d['description'],
            $d['price'],
            $d['stock'],
            $weight,
            $d['image'],
            $status
        );
        $stmt->execute();
        $id = (int) $this->db->insert_id;
        $stmt->close();
        return $id;
    }

    /** Update produk milik penjual (verifikasi store_id). */
    public function updateBySeller(array $storeIds, int $productId, array $d): bool
    {
        if (!$storeIds) return false;
        $in = implode(',', array_map('intval', $storeIds));
        $check = $this->db->query("SELECT id FROM products WHERE id = {$productId} AND store_id IN ({$in}) LIMIT 1");
        if (!$check || $check->num_rows === 0) return false;

        $weight = max(50, (int) ($d['weight_gram'] ?? 500));
        $status = in_array($d['status'] ?? 'active', ['active', 'inactive'], true) ? $d['status'] : 'active';
        $stmt = $this->db->prepare(
            'UPDATE products SET category_id = ?, name = ?, description = ?, price = ?, stock = ?, weight_gram = ?, status = ? WHERE id = ?'
        );
        $stmt->bind_param('issdiisi', $d['category_id'], $d['name'], $d['description'], $d['price'], $d['stock'], $weight, $status, $productId);
        $stmt->execute();
        $stmt->close();

        if (!empty($d['image'])) {
            $stmtI = $this->db->prepare('UPDATE products SET image = ? WHERE id = ?');
            $stmtI->bind_param('si', $d['image'], $productId);
            $stmtI->execute();
            $stmtI->close();
        }
        return true;
    }

    /** Hapus produk milik penjual (verifikasi store_id). */
    public function deleteBySeller(array $storeIds, int $productId): bool
    {
        if (!$storeIds) return false;
        $in = implode(',', array_map('intval', $storeIds));
        $stmt = $this->db->prepare("DELETE FROM products WHERE id = ? AND store_id IN ({$in})");
        $stmt->bind_param('i', $productId);
        $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();
        return $affected > 0;
    }
}
