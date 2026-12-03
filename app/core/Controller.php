<?php
/**
 * Base Controller: penghubung Model dan View.
 */
class Controller
{
    /** Muat model dari app/models dan kembalikan instance-nya. */
    protected function model(string $name)
    {
        $file = BASE_PATH . '/app/models/' . $name . '.php';
        if (!file_exists($file)) {
            die("Model {$name} tidak ditemukan.");
        }
        require_once $file;
        return new $name($this->db());
    }

    /** Render view dari folder views/. Contoh: $this->view('auth/login', ['title' => 'Login']) */
    protected function view(string $view, array $data = []): void
    {
        $file = BASE_PATH . '/views/' . $view . '.php';
        if (!file_exists($file)) {
            die("View {$view} tidak ditemukan.");
        }
        // Jumlah item keranjang untuk badge di header (tersedia di semua view)
        $cartCount = 0;
        if (Session::isLoggedIn() && Session::role() !== 'admin') {
            require_once BASE_PATH . '/app/models/KeranjangModel.php';
            $cartCount = (new KeranjangModel($this->db()))->countItems(Session::userId());
        }
        extract($data);
        require $file;
    }

    protected function redirect(string $path): void
    {
        $url = preg_match('#^https?://#', $path) ? $path : BASE_URL . '/' . ltrim($path, '/');
        header('Location: ' . $url);
        exit;
    }

    protected function isPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }

    /** Koneksi mysqli (singleton). */
    protected function db(): mysqli
    {
        static $conn = null;
        if ($conn === null) {
            $conn = require BASE_PATH . '/app/config/database.php';
        }
        return $conn;
    }

    /** Catat aktivitas ke tabel audit_logs. */
    protected function log(int $userId, string $action, string $description = ''): void
    {
        $stmt = $this->db()->prepare('INSERT INTO audit_logs (user_id, action, description) VALUES (?, ?, ?)');
        $stmt->bind_param('iss', $userId, $action, $description);
        $stmt->execute();
        $stmt->close();
    }
}
