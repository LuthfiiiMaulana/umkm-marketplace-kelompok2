<?php
/**
 * AdminController: Panel Admin SIRakyat Marketplace (Multi-Vendor).
 * Seluruh endpoint diproteksi Session::requireRole(['admin']) + verifikasi CSRF pada setiap aksi POST.
 */
class AdminController extends Controller
{
    private AdminModel $admin;

    public function __construct()
    {
        Session::requireRole(['admin']);
        require_once BASE_PATH . '/views/layouts/helpers.php';
        $this->admin = $this->model('AdminModel');
    }

    private function render(string $view, string $activeMenu, string $pageTitle, array $data = []): void
    {
        $data['activeMenu']    = $activeMenu;
        $data['pageTitle']     = $pageTitle;
        $data['pendingBadges'] = $this->admin->pendingAlertsCount();
        $this->view($view, $data);
    }

    private function guardPost(string $fallbackPath): void
    {
        if (!$this->isPost() || !Session::verifyCsrf($_POST['_csrf'] ?? '')) {
            Session::flash('error', 'Permintaan tidak valid atau token keamanan kedaluwarsa.');
            $this->redirect($fallbackPath);
        }
    }

    private function handleImageUpload(string $fieldName, int $maxDim = 960): ?string
    {
        if (empty($_FILES[$fieldName]['tmp_name']) || ($_FILES[$fieldName]['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return null;
        }
        if (($_FILES[$fieldName]['size'] ?? 0) > 3 * 1024 * 1024) {
            return null;
        }
        return compress_image_to_data_uri($_FILES[$fieldName]['tmp_name'], $_FILES[$fieldName]['name'], $maxDim, 82);
    }

    /* =========================================================================
       1. DASHBOARD ADMIN
       ========================================================================= */
    public function index(): void
    {
        $this->render('admin/dashboard', 'dashboard', 'Dashboard Admin', [
            'stats'       => $this->admin->dashboardStats(),
            'monthly'     => $this->admin->monthlyRevenueChart(6),
            'orders'      => $this->admin->recentOrders(5),
            'topProducts' => $this->admin->topProducts(4),
            'categories'  => $this->admin->categoryDistribution(),
            'logs'        => $this->admin->recentLogs(6),
        ]);
    }

    /* =========================================================================
       2. KELOLA PENGGUNA
       ========================================================================= */
    public function pengguna(): void
    {
        $q      = trim((string) ($_GET['q'] ?? ''));
        $role   = trim((string) ($_GET['role'] ?? ''));
        $status = trim((string) ($_GET['status'] ?? ''));
        $this->render('admin/kelola_user', 'pengguna', 'Kelola Pengguna', [
            'users'  => $this->admin->listUsers($q, $role, $status),
            'q'      => $q,
            'role'   => $role,
            'status' => $status,
        ]);
    }

    public function updateUserStatus(): void
    {
        $this->guardPost('/admin/pengguna');
        $id     = (int) ($_POST['user_id'] ?? 0);
        $status = (string) ($_POST['status'] ?? 'active');
        if ($id > 0 && $this->admin->updateUserStatus($id, $status)) {
            $this->log(Session::userId(), 'update_user_status', "Mengubah status user #{$id} menjadi {$status}");
            Session::flash('success', 'Status pengguna berhasil diperbarui.');
        } else {
            Session::flash('error', 'Gagal memperbarui status pengguna (akun admin tidak bisa diblokir).');
        }
        $this->redirect('/admin/pengguna');
    }

    public function updateUserRole(): void
    {
        $this->guardPost('/admin/pengguna');
        $id   = (int) ($_POST['user_id'] ?? 0);
        $role = (string) ($_POST['role'] ?? 'buyer');
        if ($id > 0 && $id !== Session::userId() && $this->admin->updateUserRole($id, $role)) {
            $this->log(Session::userId(), 'update_user_role', "Mengubah role user #{$id} menjadi {$role}");
            Session::flash('success', 'Role pengguna berhasil diperbarui.');
        } else {
            Session::flash('error', 'Tidak dapat mengubah role akun sendiri.');
        }
        $this->redirect('/admin/pengguna');
    }

    public function hapusUser(): void
    {
        $this->guardPost('/admin/pengguna');
        $id = (int) ($_POST['user_id'] ?? 0);
        if ($id > 0 && $this->admin->deleteUser($id)) {
            $this->log(Session::userId(), 'delete_user', "Menghapus user #{$id}");
            Session::flash('success', 'Akun pengguna berhasil dihapus.');
        } else {
            Session::flash('error', 'Gagal menghapus pengguna (akun admin tidak dapat dihapus).');
        }
        $this->redirect('/admin/pengguna');
    }

    /* =========================================================================
       3. KELOLA TOKO UMKM
       ========================================================================= */
    public function toko(): void
    {
        $q      = trim((string) ($_GET['q'] ?? ''));
        $status = trim((string) ($_GET['status'] ?? ''));
        $this->render('admin/kelola_umkm', 'toko', 'Kelola Toko UMKM', [
            'stores' => $this->admin->listStores($q, $status),
            'q'      => $q,
            'status' => $status,
        ]);
    }

    public function updateTokoStatus(): void
    {
        $this->guardPost('/admin/toko');
        $id     = (int) ($_POST['store_id'] ?? 0);
        $status = (string) ($_POST['status'] ?? 'approved');
        if ($id > 0 && $this->admin->updateStoreStatus($id, $status)) {
            $this->log(Session::userId(), 'verify_store', "Mengubah status toko #{$id} menjadi {$status}");
            Session::flash('success', 'Status verifikasi toko berhasil diperbarui.');
        } else {
            Session::flash('error', 'Gagal memperbarui status toko.');
        }
        $this->redirect('/admin/toko');
    }

    /* =========================================================================
       4. KELOLA PRODUK & KATEGORI
       ========================================================================= */
    public function produk(): void
    {
        $q      = trim((string) ($_GET['q'] ?? ''));
        $catId  = (int) ($_GET['category_id'] ?? 0);
        $status = trim((string) ($_GET['status'] ?? ''));
        $this->render('admin/kelola_produk', 'produk', 'Kelola Produk', [
            'products'   => $this->admin->listProducts($q, $catId, $status),
            'categories' => $this->admin->listCategories(),
            'q'          => $q,
            'catId'      => $catId,
            'status'     => $status,
        ]);
    }

    public function updateProdukStatus(): void
    {
        $this->guardPost('/admin/produk');
        $id     = (int) ($_POST['product_id'] ?? 0);
        $status = (string) ($_POST['status'] ?? 'active');
        if ($id > 0) {
            $this->admin->updateProductStatus($id, $status);
            $this->log(Session::userId(), 'moderate_product', "Mengubah status produk #{$id} menjadi {$status}");
            Session::flash('success', 'Status produk berhasil diperbarui.');
        }
        $redirect = !empty($_POST['redirect']) ? (string) $_POST['redirect'] : '/admin/produk';
        $this->redirect($redirect);
    }

    public function hapusProduk(): void
    {
        $this->guardPost('/admin/produk');
        $id = (int) ($_POST['product_id'] ?? 0);
        if ($id > 0) {
            $this->admin->deleteProduct($id);
            $this->log(Session::userId(), 'delete_product', "Menghapus produk #{$id}");
            Session::flash('success', 'Produk berhasil dihapus dari marketplace.');
        }
        $this->redirect('/admin/produk');
    }

    public function kategori(): void
    {
        $this->render('admin/kelola_kategori', 'kategori', 'Kelola Kategori', [
            'categories' => $this->admin->listCategories(),
        ]);
    }

    public function simpanKategori(): void
    {
        $this->guardPost('/admin/kategori');
        $id   = (int) ($_POST['id'] ?? 0);
        $name = trim((string) ($_POST['name'] ?? ''));
        $uploaded = $this->handleImageUpload('icon_file', 360);
        $icon = $uploaded !== null ? $uploaded : trim((string) ($_POST['icon'] ?? ''));
        if ($icon === '') {
            $icon = null;
        }
        if ($this->admin->saveCategory($id, $name, $icon)) {
            $this->log(Session::userId(), 'save_category', ($id > 0 ? "Mengedit" : "Menambah") . " kategori: {$name}");
            Session::flash('success', 'Kategori & foto berhasil disimpan dan otomatis tersinkron ke Beranda & Wishlist.');
        } else {
            Session::flash('error', 'Nama kategori wajib diisi.');
        }
        $this->redirect('/admin/kategori');
    }

    public function hapusKategori(): void
    {
        $this->guardPost('/admin/kategori');
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0 && $this->admin->deleteCategory($id)) {
            $this->log(Session::userId(), 'delete_category', "Menghapus kategori #{$id}");
            Session::flash('success', 'Kategori berhasil dihapus.');
        } else {
            Session::flash('error', 'Kategori tidak dapat dihapus karena masih memiliki produk.');
        }
        $this->redirect('/admin/kategori');
    }

    /* =========================================================================
       5. KELOLA PESANAN & TRANSAKSI
       ========================================================================= */
    public function pesanan(): void
    {
        $q      = trim((string) ($_GET['q'] ?? ''));
        $status = trim((string) ($_GET['status'] ?? ''));
        $from   = trim((string) ($_GET['from'] ?? ''));
        $to     = trim((string) ($_GET['to'] ?? ''));
        $this->render('admin/semua_transaksi', 'pesanan', 'Kelola Pesanan', [
            'mode'        => 'pesanan',
            'orders'      => $this->admin->listOrders($q, $status, $from, $to),
            'withdrawals' => [],
            'q'           => $q,
            'status'      => $status,
            'from'        => $from,
            'to'          => $to,
        ]);
    }

    public function transaksi(): void
    {
        $q      = trim((string) ($_GET['q'] ?? ''));
        $status = trim((string) ($_GET['status'] ?? ''));
        $from   = trim((string) ($_GET['from'] ?? ''));
        $to     = trim((string) ($_GET['to'] ?? ''));
        $this->render('admin/semua_transaksi', 'transaksi', 'Kelola Transaksi & Penarikan', [
            'mode'        => 'transaksi',
            'orders'      => $this->admin->listOrders($q, $status, $from, $to),
            'withdrawals' => $this->admin->listWithdrawals(50),
            'q'           => $q,
            'status'      => $status,
            'from'        => $from,
            'to'          => $to,
        ]);
    }

    public function updatePesananStatus(): void
    {
        $this->guardPost('/admin/pesanan');
        $id     = (int) ($_POST['order_id'] ?? 0);
        $status = (string) ($_POST['status'] ?? 'processing');
        if ($id > 0 && $this->admin->updateOrderStatus($id, $status)) {
            $this->log(Session::userId(), 'update_order_status', "Admin mengubah status pesanan #{$id} menjadi {$status}");
            Session::flash('success', 'Status pesanan berhasil diperbarui.');
        } else {
            Session::flash('error', 'Gagal memperbarui status pesanan.');
        }
        $back = !empty($_POST['redirect']) ? (string) $_POST['redirect'] : '/admin/pesanan';
        $this->redirect($back);
    }

    /* =========================================================================
       6. MARKETING: ADS / IKLAN
       ========================================================================= */
    public function iklan(): void
    {
        $q   = trim((string) ($_GET['q'] ?? ''));
        $pos = trim((string) ($_GET['position'] ?? ''));
        $this->render('admin/kelola_iklan', 'iklan', 'Kelola Ads / Iklan', [
            'ads'      => $this->admin->listAds($q, $pos),
            'products' => $this->admin->listProducts('', 0, 'active'),
            'stores'   => $this->admin->listStores('', 'approved'),
            'q'        => $q,
            'position' => $pos,
        ]);
    }

    public function simpanIklan(): void
    {
        $this->guardPost('/admin/iklan');
        $data = $_POST;
        $uploaded = $this->handleImageUpload('image_file', 840);
        if ($uploaded !== null) {
            $data['image'] = $uploaded;
        } elseif (!empty($_POST['image_url'])) {
            $data['image'] = trim((string) $_POST['image_url']);
        } else {
            $data['image'] = null;
        }
        $this->admin->saveAd($data);
        $this->log(Session::userId(), 'save_ad', 'Menyimpan iklan: ' . trim((string) ($_POST['title'] ?? '')));
        Session::flash('success', 'Data iklan berhasil disimpan.');
        $this->redirect('/admin/iklan');
    }

    public function toggleIklan(): void
    {
        $this->guardPost('/admin/iklan');
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->admin->toggleActive('ads', $id);
            $this->log(Session::userId(), 'toggle_ad', "Mengubah status aktif iklan #{$id}");
            Session::flash('success', 'Status tayang iklan diperbarui.');
        }
        $this->redirect('/admin/iklan');
    }

    public function hapusIklan(): void
    {
        $this->guardPost('/admin/iklan');
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->admin->deleteRow('ads', $id);
            $this->log(Session::userId(), 'delete_ad', "Menghapus iklan #{$id}");
            Session::flash('success', 'Iklan berhasil dihapus.');
        }
        $this->redirect('/admin/iklan');
    }

    /* =========================================================================
       7. MARKETING: KELOLA BANNER
       ========================================================================= */
    public function banner(): void
    {
        $this->render('admin/kelola_banner', 'banner', 'Kelola Banner Homepage', [
            'banners' => $this->admin->listBanners(),
        ]);
    }

    public function simpanBanner(): void
    {
        $this->guardPost('/admin/banner');
        $data = $_POST;
        $uploaded = $this->handleImageUpload('image_file', 1100);
        if ($uploaded !== null) {
            $data['image'] = $uploaded;
        } elseif (!empty($_POST['image_url'])) {
            $data['image'] = trim((string) $_POST['image_url']);
        } else {
            $data['image'] = null;
        }
        $this->admin->saveBanner($data);
        $this->log(Session::userId(), 'save_banner', 'Menyimpan banner: ' . trim((string) ($_POST['title'] ?? '')));
        Session::flash('success', 'Banner homepage berhasil disimpan dan langsung tersinkronisasi.');
        $this->redirect('/admin/banner');
    }

    public function toggleBanner(): void
    {
        $this->guardPost('/admin/banner');
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->admin->toggleActive('banners', $id);
            $this->log(Session::userId(), 'toggle_banner', "Mengubah status banner #{$id}");
            Session::flash('success', 'Status banner diperbarui.');
        }
        $this->redirect('/admin/banner');
    }

    public function hapusBanner(): void
    {
        $this->guardPost('/admin/banner');
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->admin->deleteRow('banners', $id);
            $this->log(Session::userId(), 'delete_banner', "Menghapus banner #{$id}");
            Session::flash('success', 'Banner berhasil dihapus.');
        }
        $this->redirect('/admin/banner');
    }

    /* =========================================================================
       8. MARKETING: KODE VOUCHER
       ========================================================================= */
    public function voucher(): void
    {
        $q = trim((string) ($_GET['q'] ?? ''));
        $this->render('admin/kelola_voucher', 'voucher', 'Kode Voucher', [
            'vouchers' => $this->admin->listVouchers($q),
            'history'  => $this->admin->voucherUsageHistory(15),
            'q'        => $q,
        ]);
    }

    public function simpanVoucher(): void
    {
        $this->guardPost('/admin/voucher');
        if ($this->admin->saveVoucher($_POST)) {
            $code = strtoupper(trim((string) ($_POST['code'] ?? '')));
            $this->log(Session::userId(), 'save_voucher', "Menyimpan kode voucher: {$code}");
            Session::flash('success', "Voucher {$code} berhasil disimpan dan siap dipakai saat checkout.");
        } else {
            Session::flash('error', 'Gagal menyimpan voucher. Pastikan kode voucher unik dan semua kolom wajib terisi.');
        }
        $this->redirect('/admin/voucher');
    }

    public function toggleVoucher(): void
    {
        $this->guardPost('/admin/voucher');
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->admin->toggleActive('promos', $id);
            $this->log(Session::userId(), 'toggle_voucher', "Mengubah status voucher #{$id}");
            Session::flash('success', 'Status voucher diperbarui.');
        }
        $this->redirect('/admin/voucher');
    }

    public function hapusVoucher(): void
    {
        $this->guardPost('/admin/voucher');
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->admin->deleteRow('promos', $id);
            $this->log(Session::userId(), 'delete_voucher', "Menghapus voucher #{$id}");
            Session::flash('success', 'Voucher berhasil dihapus.');
        }
        $this->redirect('/admin/voucher');
    }

    /* =========================================================================
       9. MARKETING: KELOLA PROMO (KAMPANYE)
       ========================================================================= */
    public function promo(): void
    {
        $q      = trim((string) ($_GET['q'] ?? ''));
        $type   = trim((string) ($_GET['type'] ?? ''));
        $status = trim((string) ($_GET['status'] ?? ''));
        $this->render('admin/kelola_promo', 'promo', 'Kelola Promo', [
            'campaigns'  => $this->admin->listCampaigns($q, $type, $status),
            'categories' => $this->admin->listCategories(),
            'stores'     => $this->admin->listStores('', 'approved'),
            'q'          => $q,
            'type'       => $type,
            'status'     => $status,
        ]);
    }

    public function simpanPromo(): void
    {
        $this->guardPost('/admin/promo');
        $this->admin->saveCampaign($_POST);
        $this->log(Session::userId(), 'save_campaign', 'Menyimpan kampanye promo: ' . trim((string) ($_POST['name'] ?? '')));
        Session::flash('success', 'Kampanye promo berhasil disimpan.');
        $this->redirect('/admin/promo');
    }

    public function togglePromo(): void
    {
        $this->guardPost('/admin/promo');
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->admin->toggleActive('campaigns', $id);
            $this->log(Session::userId(), 'toggle_campaign', "Mengubah status promo #{$id}");
            Session::flash('success', 'Status promo diperbarui.');
        }
        $this->redirect('/admin/promo');
    }

    public function hapusPromo(): void
    {
        $this->guardPost('/admin/promo');
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->admin->deleteRow('campaigns', $id);
            $this->log(Session::userId(), 'delete_campaign', "Menghapus promo #{$id}");
            Session::flash('success', 'Kampanye promo dihapus.');
        }
        $this->redirect('/admin/promo');
    }

    /* =========================================================================
       10. MARKETING: FLASH SALE
       ========================================================================= */
    public function flashsale(): void
    {
        $this->render('admin/kelola_flashsale', 'flashsale', 'Kelola Flash Sale', [
            'flashSales' => $this->admin->listFlashSales(),
            'products'   => $this->admin->listProducts('', 0, 'active'),
        ]);
    }

    public function simpanFlashsale(): void
    {
        $this->guardPost('/admin/flashsale');
        $this->admin->saveFlashSale($_POST);
        $this->log(Session::userId(), 'save_flashsale', 'Menyimpan item Flash Sale untuk produk #' . (int) ($_POST['product_id'] ?? 0));
        Session::flash('success', 'Program Flash Sale berhasil disimpan dan aktif di beranda.');
        $this->redirect('/admin/flashsale');
    }

    public function toggleFlashsale(): void
    {
        $this->guardPost('/admin/flashsale');
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->admin->toggleActive('flash_sales', $id);
            $this->log(Session::userId(), 'toggle_flashsale', "Mengubah status Flash Sale #{$id}");
            Session::flash('success', 'Status Flash Sale diperbarui.');
        }
        $this->redirect('/admin/flashsale');
    }

    public function hapusFlashsale(): void
    {
        $this->guardPost('/admin/flashsale');
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->admin->deleteRow('flash_sales', $id);
            $this->log(Session::userId(), 'delete_flashsale', "Menghapus Flash Sale #{$id}");
            Session::flash('success', 'Item Flash Sale berhasil dihapus.');
        }
        $this->redirect('/admin/flashsale');
    }

    /* =========================================================================
       11. MONITORING: ULASAN & LAPORAN PRODUK
       ========================================================================= */
    public function monitoring(): void
    {
        $this->render('admin/monitoring', 'monitoring', 'Ulasan & Laporan Produk', [
            'reports' => $this->admin->listReports(),
            'reviews' => $this->admin->listAllReviews(40),
        ]);
    }

    public function updateLaporanProduk(): void
    {
        $this->guardPost('/admin/monitoring');
        $id     = (int) ($_POST['report_id'] ?? 0);
        $status = (string) ($_POST['status'] ?? 'reviewed');
        if ($id > 0) {
            $this->admin->updateReportStatus($id, $status);
            $this->log(Session::userId(), 'update_report', "Mengubah status laporan produk #{$id} menjadi {$status}");
            Session::flash('success', 'Status laporan produk diperbarui.');
        }
        $this->redirect('/admin/monitoring');
    }

    public function hapusUlasan(): void
    {
        $this->guardPost('/admin/monitoring');
        $id = (int) ($_POST['review_id'] ?? 0);
        if ($id > 0) {
            $this->admin->deleteReview($id);
            $this->log(Session::userId(), 'delete_review', "Menghapus ulasan pembeli #{$id}");
            Session::flash('success', 'Ulasan pembeli berhasil dihapus.');
        }
        $this->redirect('/admin/monitoring');
    }

    /* =========================================================================
       12. LAPORAN PENDAPATAN & KOMISI
       ========================================================================= */
    public function laporan(): void
    {
        $from = trim((string) ($_GET['from'] ?? date('Y-m-01')));
        $to   = trim((string) ($_GET['to'] ?? date('Y-m-d')));
        $this->render('admin/laporan', 'laporan', 'Laporan Pendapatan & Marketing', [
            'report' => $this->admin->financialReport($from, $to),
            'from'   => $from,
            'to'     => $to,
        ]);
    }

    /* =========================================================================
       13. PENGATURAN & LOG AKTIVITAS
       ========================================================================= */
    public function pengaturan(): void
    {
        $userModel = $this->model('UserModel');
        $this->render('admin/pengaturan', 'pengaturan', 'Pengaturan Sistem & Log', [
            'settings' => $this->admin->allSettings(),
            'profile'  => $userModel->findById(Session::userId()),
            'logs'     => $this->admin->recentLogs(30),
        ]);
    }

    public function simpanPengaturan(): void
    {
        $this->guardPost('/admin/pengaturan');
        $keys = [
            'commission_percent' => (string) max(0, min(50, (float) ($_POST['commission_percent'] ?? 5))),
            'site_name'          => trim((string) ($_POST['site_name'] ?? 'SIRakyat Marketplace')),
            'contact_email'      => trim((string) ($_POST['contact_email'] ?? 'support@sirakyat.id')),
            'contact_phone'      => trim((string) ($_POST['contact_phone'] ?? '0811-2200-3344')),
            'notif_new_order'    => !empty($_POST['notif_new_order']) ? '1' : '0',
            'notif_new_store'    => !empty($_POST['notif_new_store']) ? '1' : '0',
            'notif_report'       => !empty($_POST['notif_report']) ? '1' : '0',
        ];
        foreach ($keys as $k => $v) {
            $this->admin->saveSetting($k, $v);
        }
        $this->log(Session::userId(), 'update_settings', 'Memperbarui pengaturan komisi & sistem marketplace');
        Session::flash('success', 'Pengaturan marketplace berhasil disimpan.');
        $this->redirect('/admin/pengaturan');
    }

    public function updateProfilAdmin(): void
    {
        $this->guardPost('/admin/pengaturan');
        $uid   = Session::userId();
        $name  = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::flash('error', 'Nama dan email admin harus valid.');
            $this->redirect('/admin/pengaturan');
        }
        $st = $this->db()->prepare('UPDATE users SET name = ?, email = ?, phone = ? WHERE id = ?');
        $st->bind_param('sssi', $name, $email, $phone, $uid);
        $st->execute();
        $st->close();
        Session::refreshUser(['name' => $name, 'email' => $email]);
        $this->log($uid, 'update_admin_profile', 'Memperbarui profil Super Admin');
        Session::flash('success', 'Profil admin berhasil diperbarui.');
        $this->redirect('/admin/pengaturan');
    }

    public function gantiPasswordAdmin(): void
    {
        $this->guardPost('/admin/pengaturan');
        $uid = Session::userId();
        $new = (string) ($_POST['new_password'] ?? '');
        $cfm = (string) ($_POST['confirm_password'] ?? '');
        if (strlen($new) < 6 || $new !== $cfm) {
            Session::flash('error', 'Password baru minimal 6 karakter dan harus cocok dengan konfirmasi.');
            $this->redirect('/admin/pengaturan');
        }
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $st = $this->db()->prepare('UPDATE users SET password = ? WHERE id = ?');
        $st->bind_param('si', $hash, $uid);
        $st->execute();
        $st->close();
        $this->log($uid, 'change_admin_password', 'Mengubah password akun admin');
        Session::flash('success', 'Password admin berhasil diperbarui.');
        $this->redirect('/admin/pengaturan');
    }
}
