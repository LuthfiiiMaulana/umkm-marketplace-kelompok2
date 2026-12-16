<?php
/**
 * AuthController: login, register, logout.
 * Alur penjual: daftar dengan centang "Saya ingin berjualan" -> role seller -> diarahkan ke /penjual.
 */
class AuthController extends Controller
{
    public function index(): void
    {
        $this->redirect('auth/login');
    }

    public function login(): void
    {
        if (Session::isLoggedIn()) {
            $this->redirect('/');
        }

        $error = Session::flash('error');
        $success = Session::flash('success');
        $old = ['email' => ''];

        if ($this->isPost()) {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $old['email'] = $email;

            if (!Session::verifyCsrf($_POST['csrf'] ?? null)) {
                $error = 'Sesi tidak valid, silakan coba lagi.';
            } elseif ($email === '' || $password === '') {
                $error = 'Email dan password wajib diisi.';
            } else {
                $user = $this->model('UserModel')->verifyLogin($email, $password);

                if (!$user) {
                    $error = 'Email atau password salah.';
                } elseif ($user['status'] === 'suspended') {
                    $error = 'Akun Anda ditangguhkan. Hubungi admin.';
                } else {
                    Session::login($user);
                    $this->log((int) $user['id'], 'login', "User {$user['name']} ({$user['role']}) berhasil login dari IP " . ($_SERVER['REMOTE_ADDR'] ?? '-'));
                    // Semua akun diarahkan ke Beranda Utama dulu; akses Panel Penjual/Admin lewat menu Pusat Penjual/Dashboard
                    $this->redirect('/');
                }
            }
        }

        $this->view('auth/login', ['title' => 'Masuk', 'error' => $error, 'success' => $success, 'old' => $old]);
    }

    public function register(): void
    {
        if (Session::isLoggedIn()) {
            $this->redirect('/');
        }

        $errors = [];
        $old = ['name' => '', 'email' => '', 'phone' => '', 'as_seller' => ''];

        if ($this->isPost()) {
            $old['name'] = trim($_POST['name'] ?? '');
            $old['email'] = trim($_POST['email'] ?? '');
            $old['phone'] = trim($_POST['phone'] ?? '');
            $old['as_seller'] = isset($_POST['as_seller']) ? '1' : '';
            $password = $_POST['password'] ?? '';
            $confirm = $_POST['password_confirm'] ?? '';

            if (!Session::verifyCsrf($_POST['csrf'] ?? null)) $errors[] = 'Sesi tidak valid, silakan coba lagi.';
            if ($old['name'] === '') $errors[] = 'Nama wajib diisi.';
            if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
            if (strlen($password) < 6) $errors[] = 'Password minimal 6 karakter.';
            if ($password !== $confirm) $errors[] = 'Konfirmasi password tidak cocok.';
            if ($old['phone'] !== '' && !preg_match('/^[0-9+]{8,20}$/', $old['phone'])) $errors[] = 'Nomor telepon tidak valid.';

            $users = $this->model('UserModel');
            if (!$errors && $users->emailExists($old['email'])) {
                $errors[] = 'Email sudah terdaftar.';
            }

            if (!$errors) {
                // Role publik hanya buyer/seller; admin tidak bisa dibuat lewat form.
                $role = $old['as_seller'] ? 'seller' : 'buyer';
                $id = $users->create($old['name'], $old['email'], $password, $old['phone'] ?: null, $role);
                $this->log($id, 'register', "Akun baru {$old['name']} terdaftar sebagai {$role}.");
                Session::flash('success', 'Registrasi berhasil, silakan login.');
                $this->redirect('auth/login');
            }
        }

        $this->view('auth/register', ['title' => 'Daftar', 'errors' => $errors, 'old' => $old]);
    }

    /** GET/POST /auth/lupaPassword - Reset password ke kode acak dan simpan ke database */
    public function lupaPassword(): void
    {
        if (Session::isLoggedIn()) {
            $this->redirect('/');
        }

        $error = null;
        $generatedPass = null;
        $resetEmail = '';

        if ($this->isPost()) {
            $email = trim($_POST['email'] ?? '');
            $resetEmail = $email;

            if (!Session::verifyCsrf($_POST['csrf'] ?? null)) {
                $error = 'Sesi tidak valid, silakan coba lagi.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Masukkan alamat email yang valid.';
            } else {
                // Buat password acak yang mudah dibaca (tanpa huruf/angka membingungkan seperti 0/O/1/I)
                $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
                $rand = '';
                for ($i = 0; $i < 6; $i++) {
                    $rand .= $chars[random_int(0, strlen($chars) - 1)];
                }
                $newPassword = 'SRK-' . $rand;

                $user = $this->model('UserModel')->resetPasswordByEmail($email, $newPassword);
                if (!$user) {
                    $error = 'Email tersebut tidak terdaftar di SIRakyat Marketplace.';
                } else {
                    $generatedPass = $newPassword;
                    $this->log((int) $user['id'], 'reset_password', "Reset password sementara melalui fitur Lupa Password untuk {$email}.");
                }
            }
        }

        $this->view('auth/lupa_password', [
            'title'         => 'Lupa Password',
            'error'         => $error,
            'generatedPass' => $generatedPass,
            'resetEmail'    => $resetEmail,
        ]);
    }

    public function logout(): void
    {
        if (Session::isLoggedIn()) {
            $this->log(Session::userId(), 'logout', 'User keluar dari sistem.');
        }
        Session::destroy();
        Session::start();
        Session::flash('success', 'Anda telah logout.');
        $this->redirect('auth/login');
    }
}
