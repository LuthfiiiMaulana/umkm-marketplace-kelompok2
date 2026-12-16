<?php
/**
 * ReviewModel: manajemen ulasan nyata pembeli di tabel reviews
 * (mendukung order_id, tag keunggulan, maksimal 3 foto portabel, dan opsi anonim).
 */
class ReviewModel
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
        $this->ensureReviewSchema();
    }

    /** Pastikan kolom tambahan ulasan tersedia otomatis di tabel reviews. */
    public function ensureReviewSchema(): void
    {
        static $done = false;
        if ($done) return;
        $done = true;

        $cols = [
            'order_id'        => 'INT UNSIGNED NULL AFTER user_id',
            'tags'            => 'VARCHAR(255) NULL AFTER comment',
            'photos'          => 'LONGTEXT NULL AFTER tags',
            'is_anonymous'    => 'TINYINT(1) NOT NULL DEFAULT 0 AFTER photos',
            'seller_reply'    => 'TEXT NULL AFTER is_anonymous',
            'seller_reply_at' => 'TIMESTAMP NULL AFTER seller_reply',
        ];
        try {
            $existing = [];
            $res = $this->db->query('SHOW COLUMNS FROM reviews');
            while ($r = $res->fetch_assoc()) {
                $existing[$r['Field']] = true;
            }
            foreach ($cols as $col => $def) {
                if (!isset($existing[$col])) {
                    $this->db->query("ALTER TABLE reviews ADD COLUMN {$col} {$def}");
                }
            }
        } catch (mysqli_sql_exception $e) {
            // Abaikan bila hak ALTER terbatas
        }
    }

    /** Masking nama pembeli bila memilih mode anonim (mis. "Budi Santoso" -> "B***o"). */
    public static function maskName(string $name): string
    {
        $t = trim($name);
        if (mb_strlen($t) <= 2) return 'Pembeli Anonim';
        return mb_substr($t, 0, 1) . '***' . mb_substr($t, -1);
    }

    /** Daftar ulasan nyata untuk satu produk (langsung dari database). */
    public function byProduct(int $productId): array
    {
        try {
            $sql = 'SELECT r.id, r.order_id, r.rating, r.comment, r.tags, r.photos, r.is_anonymous,
                           r.seller_reply, r.seller_reply_at, r.created_at,
                           u.name, u.avatar
                    FROM reviews r
                    JOIN users u ON u.id = r.user_id
                    WHERE r.product_id = ?
                    ORDER BY r.created_at DESC, r.id DESC';
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('i', $productId);
            $stmt->execute();
            $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmt->close();

            $out = [];
            foreach ($rows as $r) {
                $photos = [];
                if (!empty($r['photos'])) {
                    $decoded = json_decode((string) $r['photos'], true);
                    if (is_array($decoded)) {
                        foreach ($decoded as $ph) {
                            if (is_string($ph) && trim($ph) !== '') {
                                $photos[] = $ph;
                            }
                        }
                    }
                }
                $tags = [];
                if (!empty($r['tags'])) {
                    foreach (explode('|', (string) $r['tags']) as $tg) {
                        $tg = trim($tg);
                        if ($tg !== '') $tags[] = $tg;
                    }
                }
                $isAnon = !empty($r['is_anonymous']);
                $displayName = $isAnon ? self::maskName((string) ($r['name'] ?? 'Pembeli')) : (string) ($r['name'] ?? 'Pembeli');
                $avatarUrl = '';
                if (!$isAnon && !empty($r['avatar'])) {
                    $av = (string) $r['avatar'];
                    $avatarUrl = (strpos($av, 'data:image/') === 0 || preg_match('#^https?://#', $av))
                        ? $av
                        : BASE_URL . '/public/img/avatar/' . rawurlencode($av);
                }

                $daysAgo = 1;
                if (!empty($r['created_at'])) {
                    $diff = max(0, time() - strtotime($r['created_at']));
                    $daysAgo = max(1, (int) floor($diff / 86400));
                }

                $out[] = [
                    'id'           => (int) $r['id'],
                    'order_id'     => $r['order_id'] ? (int) $r['order_id'] : null,
                    'name'         => $displayName,
                    'avatar'       => $avatarUrl,
                    'rating'       => max(1, min(5, (int) ($r['rating'] ?? 5))),
                    'comment'      => (string) ($r['comment'] ?? ''),
                    'tags'         => $tags,
                    'photos'       => $photos,
                    'is_anonymous'    => $isAnon,
                    'seller_reply'    => trim((string) ($r['seller_reply'] ?? '')),
                    'seller_reply_at' => !empty($r['seller_reply_at']) ? date('d M Y, H:i', strtotime($r['seller_reply_at'])) : '',
                    'verified'        => true,
                    'date'         => !empty($r['created_at']) ? date('d M Y', strtotime($r['created_at'])) : 'Baru saja',
                    'days_ago'     => $daysAgo,
                ];
            }
            return $out;
        } catch (mysqli_sql_exception $e) {
            return [];
        }
    }

    /** Peta kunci "orderId_productId" yang sudah pernah diulas oleh user ini. */
    public function reviewedKeysByUser(int $userId): array
    {
        $map = [];
        try {
            $stmt = $this->db->prepare('SELECT order_id, product_id FROM reviews WHERE user_id = ?');
            $stmt->bind_param('i', $userId);
            $stmt->execute();
            $res = $stmt->get_result();
            while ($row = $res->fetch_assoc()) {
                $pid = (int) $row['product_id'];
                if (!empty($row['order_id'])) {
                    $map[((int) $row['order_id']) . '_' . $pid] = true;
                } else {
                    $map['prod_' . $pid] = true;
                }
            }
            $stmt->close();
        } catch (mysqli_sql_exception $e) {}
        return $map;
    }

    /** Pastikan user benar-benar memiliki pesanan berstatus 'completed' untuk produk ini & belum mengulasnya. */
    public function canReviewOrderProduct(int $userId, int $orderId, int $productId): bool
    {
        $stmt = $this->db->prepare(
            "SELECT 1
             FROM orders o
             JOIN order_items oi ON oi.order_id = o.id
             WHERE o.id = ? AND o.user_id = ? AND o.status = 'completed' AND oi.product_id = ?
             LIMIT 1"
        );
        $stmt->bind_param('iii', $orderId, $userId, $productId);
        $stmt->execute();
        $eligible = $stmt->get_result()->num_rows > 0;
        $stmt->close();
        if (!$eligible) return false;

        $stmtDup = $this->db->prepare(
            'SELECT 1 FROM reviews WHERE user_id = ? AND order_id = ? AND product_id = ? LIMIT 1'
        );
        $stmtDup->bind_param('iii', $userId, $orderId, $productId);
        $stmtDup->execute();
        $exists = $stmtDup->get_result()->num_rows > 0;
        $stmtDup->close();
        return !$exists;
    }

    /** Simpan ulasan lengkap dari pesanan selesai. */
    public function addOrderReview(
        int $productId,
        int $userId,
        int $orderId,
        int $rating,
        string $comment,
        string $tags = '',
        array $photos = [],
        bool $isAnonymous = false
    ): bool {
        try {
            $rating = max(1, min(5, $rating));
            $photosJson = $photos ? json_encode(array_values($photos)) : null;
            $tagsVal = $tags !== '' ? $tags : null;
            $anonInt = $isAnonymous ? 1 : 0;

            $stmt = $this->db->prepare(
                'INSERT INTO reviews (product_id, user_id, order_id, rating, comment, tags, photos, is_anonymous)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->bind_param('iiiisssi', $productId, $userId, $orderId, $rating, $comment, $tagsVal, $photosJson, $anonInt);
            $stmt->execute();
            $stmt->close();
            return true;
        } catch (mysqli_sql_exception $e) {
            return false;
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
