<?php
/**
 * KategoriModel: query tabel categories.
 */
class KategoriModel
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    public function all(): array
    {
        return $this->db->query('SELECT id, name, slug, icon FROM categories ORDER BY id ASC')->fetch_all(MYSQLI_ASSOC);
    }

    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->db->prepare('SELECT id, name, slug, icon FROM categories WHERE slug = ? LIMIT 1');
        $stmt->bind_param('s', $slug);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }
}
