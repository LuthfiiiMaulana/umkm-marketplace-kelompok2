<?php
/**
 * UserModel: query tabel users (login, register, edit profil, foto avatar, ganti password).
 */
class UserModel
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    /** Pastikan kolom avatar tersedia di tabel users tanpa perlu import ulang SQL manual. */
    public function ensureAvatarColumn(): void
    {
        static $checked = false;
        if ($checked) return;
        $checked = true;
        try {
            $res = $this->db->query("SHOW COLUMNS FROM users LIKE 'avatar'");
            if ($res && $res->num_rows === 0) {
                $this->db->query("ALTER TABLE users ADD COLUMN avatar VARCHAR(255) NULL AFTER address");
            }
        } catch (mysqli_sql_exception $e) {
            // Abaikan jika tidak punya hak ALTER
        }
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    public function findById(int $id): ?array
    {
        $this->ensureAvatarColumn();
        $stmt = $this->db->prepare('SELECT id, name, email, phone, address, avatar, role, status, created_at FROM users WHERE id = ? LIMIT 1');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    public function emailExists(string $email): bool
    {
        return $this->findByEmail($email) !== null;
    }

    /** Buat user baru; role default buyer. Mengembalikan id baru. */
    public function create(string $name, string $email, string $password, ?string $phone = null, string $role = 'buyer'): int
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare('INSERT INTO users (name, email, password, phone, role) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('sssss', $name, $email, $hash, $phone, $role);
        $stmt->execute();
        $id = $this->db->insert_id;
        $stmt->close();
        return (int) $id;
    }

    /** Verifikasi kredensial. Mengembalikan user atau null jika salah. */
    public function verifyLogin(string $email, string $password): ?array
    {
        $user = $this->findByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return null;
    }

    /** Pastikan tabel user_addresses tersedia untuk fitur Pilih Alamat di checkout. */
    public function ensureAddressesSchema(): void
    {
        static $checked = false;
        if ($checked) return;
        $checked = true;
        try {
            $this->db->query(
                "CREATE TABLE IF NOT EXISTS user_addresses (
                    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    user_id INT UNSIGNED NOT NULL,
                    label VARCHAR(40) NOT NULL DEFAULT 'Rumah',
                    recipient_name VARCHAR(120) NOT NULL,
                    phone VARCHAR(30) NOT NULL DEFAULT '',
                    address TEXT NOT NULL,
                    is_default TINYINT(1) NOT NULL DEFAULT 0,
                    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    INDEX idx_ua_user (user_id),
                    CONSTRAINT fk_ua_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
                ) ENGINE=InnoDB"
            );
        } catch (mysqli_sql_exception $e) {
            // Abaikan bila hak terbatas
        }
    }

    /** Ambil daftar alamat tersimpan milik user (otomatis sinkron dengan alamat utama di Pengaturan Akun). */
    public function getAddresses(int $userId): array
    {
        $this->ensureAddressesSchema();
        $user = $this->findById($userId);
        $stmt = $this->db->prepare('SELECT * FROM user_addresses WHERE user_id = ? ORDER BY is_default DESC, id ASC');
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        // Jika belum ada di user_addresses tapi sudah punya alamat di Pengaturan Akun, seed otomatis sebagai alamat Utama
        if (!$rows && $user && trim((string) ($user['address'] ?? '')) !== '') {
            $newId = $this->saveAddress($userId, [
                'label'          => 'Utama',
                'recipient_name' => $user['name'] ?? 'Pembeli',
                'phone'          => $user['phone'] ?? '',
                'address'        => $user['address'],
                'is_default'     => 1,
            ]);
            if ($newId > 0) {
                $stmt2 = $this->db->prepare('SELECT * FROM user_addresses WHERE user_id = ? ORDER BY is_default DESC, id ASC');
                $stmt2->bind_param('i', $userId);
                $stmt2->execute();
                $rows = $stmt2->get_result()->fetch_all(MYSQLI_ASSOC);
                $stmt2->close();
            }
        }
        return $rows;
    }

    /** Tambah atau perbarui alamat tersimpan milik user; sinkron ke users jika is_default = 1. */
    public function saveAddress(int $userId, array $d): int
    {
        $this->ensureAddressesSchema();
        $addrId    = (int) ($d['id'] ?? 0);
        $label     = trim((string) ($d['label'] ?? 'Rumah')) ?: 'Rumah';
        $recipient = trim((string) ($d['recipient_name'] ?? ''));
        $phone     = trim((string) ($d['phone'] ?? ''));
        $address   = trim((string) ($d['address'] ?? ''));
        $isDefault = !empty($d['is_default']) ? 1 : 0;

        if ($recipient === '' || $address === '') {
            return 0;
        }

        // Bila user belum punya alamat sama sekali, otomatis jadikan Utama
        $cntRes = $this->db->query("SELECT COUNT(*) AS n FROM user_addresses WHERE user_id = {$userId}");
        if ($cntRes && (int) ($cntRes->fetch_assoc()['n'] ?? 0) === 0) {
            $isDefault = 1;
        }

        if ($isDefault) {
            $stmtReset = $this->db->prepare('UPDATE user_addresses SET is_default = 0 WHERE user_id = ?');
            $stmtReset->bind_param('i', $userId);
            $stmtReset->execute();
            $stmtReset->close();
        }

        if ($addrId > 0) {
            $stmt = $this->db->prepare(
                'UPDATE user_addresses SET label = ?, recipient_name = ?, phone = ?, address = ?, is_default = ?
                 WHERE id = ? AND user_id = ?'
            );
            $stmt->bind_param('ssssiii', $label, $recipient, $phone, $address, $isDefault, $addrId, $userId);
            $stmt->execute();
            $stmt->close();
            $savedId = $addrId;
        } else {
            $stmt = $this->db->prepare(
                'INSERT INTO user_addresses (user_id, label, recipient_name, phone, address, is_default)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $stmt->bind_param('issssi', $userId, $label, $recipient, $phone, $address, $isDefault);
            $stmt->execute();
            $savedId = (int) $this->db->insert_id;
            $stmt->close();
        }

        if ($isDefault) {
            $stmtU = $this->db->prepare('UPDATE users SET phone = IF(? <> "", ?, phone), address = ? WHERE id = ?');
            $stmtU->bind_param('sssi', $phone, $phone, $address, $userId);
            $stmtU->execute();
            $stmtU->close();
        }

        return $savedId;
    }

    /** Cek apakah email sudah dipakai oleh user lain. */
    public function emailExistsExcept(string $email, int $excludeId): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM users WHERE email = ? AND id <> ? LIMIT 1');
        $stmt->bind_param('si', $email, $excludeId);
        $stmt->execute();
        $exists = $stmt->get_result()->num_rows > 0;
        $stmt->close();
        return $exists;
    }

    /** Perbarui nama, email, nomor HP, dan alamat user (sekalian sinkronkan alamat utama di user_addresses). */
    public function updateProfile(int $id, string $name, ?string $phone, ?string $address, ?string $email = null): void
    {
        if ($email !== null && $email !== '') {
            $stmt = $this->db->prepare('UPDATE users SET name = ?, email = ?, phone = ?, address = ? WHERE id = ?');
            $stmt->bind_param('ssssi', $name, $email, $phone, $address, $id);
        } else {
            $stmt = $this->db->prepare('UPDATE users SET name = ?, phone = ?, address = ? WHERE id = ?');
            $stmt->bind_param('sssi', $name, $phone, $address, $id);
        }
        $stmt->execute();
        $stmt->close();

        if ($address !== null && trim($address) !== '') {
            $this->ensureAddressesSchema();
            $res = $this->db->query("SELECT id FROM user_addresses WHERE user_id = {$id} AND is_default = 1 LIMIT 1");
            $defRow = $res ? $res->fetch_assoc() : null;
            if ($defRow) {
                $aid = (int) $defRow['id'];
                $pStr = $phone ?? '';
                $stmtA = $this->db->prepare('UPDATE user_addresses SET recipient_name = ?, phone = ?, address = ? WHERE id = ?');
                $stmtA->bind_param('sssi', $name, $pStr, $address, $aid);
                $stmtA->execute();
                $stmtA->close();
            } else {
                $this->saveAddress($id, [
                    'label'          => 'Utama',
                    'recipient_name' => $name,
                    'phone'          => $phone ?? '',
                    'address'        => $address,
                    'is_default'     => 1,
                ]);
            }
        }
    }

    /** Perbarui nama file foto profil (avatar). */
    public function updateAvatar(int $id, ?string $filename): void
    {
        $this->ensureAvatarColumn();
        $stmt = $this->db->prepare('UPDATE users SET avatar = ? WHERE id = ?');
        $stmt->bind_param('si', $filename, $id);
        $stmt->execute();
        $stmt->close();
    }

    /** Verifikasi password lama lalu ganti dengan password baru. */
    public function updatePassword(int $id, string $currentPassword, string $newPassword): bool
    {
        $stmt = $this->db->prepare('SELECT password FROM users WHERE id = ? LIMIT 1');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$row || !password_verify($currentPassword, $row['password'])) {
            return false;
        }
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare('UPDATE users SET password = ? WHERE id = ?');
        $stmt->bind_param('si', $hash, $id);
        $stmt->execute();
        $stmt->close();
        return true;
    }

    /** Reset password berdasarkan email (untuk fitur Lupa Password) dan simpan hash baru ke database. */
    public function resetPasswordByEmail(string $email, string $newPassword): ?array
    {
        $user = $this->findByEmail($email);
        if (!$user) {
            return null;
        }
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $uid  = (int) $user['id'];
        $stmt = $this->db->prepare('UPDATE users SET password = ? WHERE id = ?');
        $stmt->bind_param('si', $hash, $uid);
        $stmt->execute();
        $stmt->close();
        return $user;
    }
}
