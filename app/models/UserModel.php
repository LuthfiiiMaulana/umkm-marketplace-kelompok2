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

    /** Perbarui nama, nomor HP, dan alamat user. */
    public function updateProfile(int $id, string $name, ?string $phone, ?string $address): void
    {
        $stmt = $this->db->prepare('UPDATE users SET name = ?, phone = ?, address = ? WHERE id = ?');
        $stmt->bind_param('sssi', $name, $phone, $address, $id);
        $stmt->execute();
        $stmt->close();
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
}
