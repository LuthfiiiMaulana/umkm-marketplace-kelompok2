<?php
/**
 * PenjualController: Wizard Buka Toko 4 Tahap + Panel Penjual SIRakyat Marketplace
 * (Dashboard, CRUD Produk, Pesanan Masuk, Saldo & Rekening, Profil Toko, dan Ulasan).
 */
class PenjualController extends Controller
{
    /** Wajib login (buyer/seller/admin) & ambil toko utama. Jika belum punya toko, arahkan ke bukaToko. */
    private function requireStore(): array
    {
        Session::requireRole(['buyer', 'seller', 'admin']);
        $uid = Session::userId();
        $tokoModel = $this->model('TokoModel');
        $store = $tokoModel->findByUserId($uid);
        if (!$store) {
            $this->redirect('penjual/bukaToko');
        }
        return [
            'store'     => $store,
            'store_ids' => $tokoModel->storeIdsByUser($uid),
            'tokoModel' => $tokoModel,
        ];
    }

    /** GET /penjual - Dashboard Penjual Utama (Gaya SIRakyat Seller Panel) */
    public function index(): void
    {
        $ctx = $this->requireStore();
        $toko = $ctx['tokoModel'];
        $ids = $ctx['store_ids'];

        $stats      = $toko->dashboardStats($ids);
        $orders     = $toko->incomingOrders($ids, '', 5);
        $topProds   = $toko->topProducts($ids, 3);
        $cats       = $toko->categoryBreakdown($ids);
        $activities = $toko->recentActivities(Session::userId(), 4);

        $this->view('penjual/dashboard', [
            'title'       => 'Dashboard Penjual',
            'activeMenu'  => 'dashboard',
            'store'       => $ctx['store'],
            'stats'       => $stats,
            'orders'      => $orders,
            'topProducts' => $topProds,
            'categories'  => $cats,
            'activities'  => $activities,
        ]);
    }

    /** GET /penjual/bukaToko - Wizard Pendaftaran Toko 4 Tahap */
    public function bukaToko(): void
    {
        Session::requireRole(['buyer', 'seller', 'admin']);
        $uid = Session::userId();
        $tokoModel = $this->model('TokoModel');
        $existing = $tokoModel->findByUserId($uid);
        if ($existing) {
            Session::flash('success', 'Toko Anda "' . $existing['store_name'] . '" sudah aktif dan terverifikasi.');
            $this->redirect('penjual');
        }

        $user = $this->model('UserModel')->findById($uid);
        $categories = $this->model('KategoriModel')->all();

        $this->view('penjual/buka_toko', [
            'title'      => 'Mulai Berjualan - Buka Toko UMKM',
            'user'       => $user,
            'categories' => $categories,
        ]);
    }

    /** POST /penjual/prosesBukaToko - Simpan 4 tahap pendaftaran toko + produk pertama */
    public function prosesBukaToko(): void
    {
        if (!$this->isPost()) $this->redirect('penjual/bukaToko');
        Session::requireRole(['buyer', 'seller', 'admin']);
        if (!Session::verifyCsrf($_POST['csrf'] ?? null)) {
            Session::flash('error', 'Sesi tidak valid, silakan coba lagi.');
            $this->redirect('penjual/bukaToko');
        }

        $uid = Session::userId();
        $tokoModel = $this->model('TokoModel');
        if ($tokoModel->findByUserId($uid)) {
            $this->redirect('penjual');
        }

        // Tahap 1: Verifikasi Identitas (mode uji coba: foto sembarang langsung disetujui)
        $sellerType = ($_POST['seller_type'] ?? 'individu') === 'badan_usaha' ? 'badan_usaha' : 'individu';
        $ktpNik     = trim($_POST['ktp_nik'] ?? '');
        $ktpName    = trim($_POST['ktp_name'] ?? '');
        $nibNumber  = trim($_POST['nib_number'] ?? '');

        // Tahap 2: Informasi Dasar Toko
        $storeName     = trim($_POST['store_name'] ?? '');
        $city          = trim($_POST['city'] ?? '');
        $pickupAddress = trim($_POST['pickup_address'] ?? '');
        $contactEmail  = trim($_POST['contact_email'] ?? '');
        $contactPhone  = trim($_POST['contact_phone'] ?? '');
        $storeDesc     = trim($_POST['store_description'] ?? '');

        // Tahap 3: Jasa Pengiriman
        $couriersArr = $_POST['couriers'] ?? ['Reguler', 'Hemat'];
        if (!is_array($couriersArr) || !$couriersArr) $couriersArr = ['Reguler'];
        $couriersCsv = implode(',', array_map('trim', $couriersArr));
        $insurance   = !empty($_POST['shipping_insurance']) ? 1 : 0;

        // Tahap 4: Produk Pertama
        $prodName   = trim($_POST['product_name'] ?? '');
        $prodCatId  = (int) ($_POST['product_category_id'] ?? 1);
        $prodPrice  = (float) preg_replace('/[^0-9]/', '', $_POST['product_price'] ?? '0');
        $prodStock  = max(1, (int) ($_POST['product_stock'] ?? 10));
        $prodWeight = max(50, (int) ($_POST['product_weight'] ?? 500));
        $prodDesc   = trim($_POST['product_description'] ?? '');

        if ($ktpNik === '' || $ktpName === '' || $storeName === '' || $city === '' || $prodName === '' || $prodPrice <= 0) {
            Session::flash('error', 'Mohon lengkapi data wajib pada 4 tahap pendaftaran toko (NIK, Nama KTP, Nama Toko, Kota, dan Produk Pertama).');
            $this->redirect('penjual/bukaToko');
        }

        // Upload foto KTP, Selfie, Logo Toko, dan Foto Produk Pertama (opsional / sembarang foto uji coba)
        $ktpPhoto    = $this->uploadImage('ktp_photo', 'verifikasi', 'ktp_' . $uid);
        $selfiePhoto = $this->uploadImage('selfie_photo', 'verifikasi', 'selfie_' . $uid);
        $storeLogo   = $this->uploadImage('store_logo', 'toko', 'logo_' . $uid);
        $prodImage   = $this->uploadImage('product_image', 'produk', 'prod_' . $uid);

        $storeId = $tokoModel->createVerifiedStore($uid, [
            'store_name'         => $storeName,
            'description'        => $storeDesc !== '' ? $storeDesc : "Toko UMKM resmi {$storeName} dari {$city}.",
            'logo'               => $storeLogo,
            'city'               => $city,
            'seller_type'        => $sellerType,
            'ktp_nik'            => $ktpNik,
            'ktp_name'           => $ktpName,
            'ktp_photo'          => $ktpPhoto,
            'selfie_photo'       => $selfiePhoto,
            'nib_number'         => $nibNumber !== '' ? $nibNumber : null,
            'pickup_address'     => $pickupAddress,
            'contact_email'      => $contactEmail,
            'contact_phone'      => $contactPhone,
            'shipping_couriers'  => $couriersCsv,
            'shipping_insurance' => $insurance,
        ]);

        // Simpan produk pertama
        $this->model('ProdukModel')->createBySeller($storeId, [
            'category_id' => $prodCatId,
            'name'        => $prodName,
            'description' => $prodDesc !== '' ? $prodDesc : "{$prodName} produk unggulan dari {$storeName}.",
            'price'       => $prodPrice,
            'stock'       => $prodStock,
            'weight_gram' => $prodWeight,
            'image'       => $prodImage,
            'status'      => 'active',
        ]);

        // Promosikan buyer -> seller dan refresh session
        $tokoModel->promoteUserToSeller($uid);
        if (Session::role() === 'buyer') {
            Session::refreshUser(['role' => 'seller']);
        }

        $this->log($uid, 'open_store', "Membuka dan memverifikasi toko {$storeName} beserta produk pertama {$prodName}.");
        Session::flash('success', "Selamat! Verifikasi identitas berhasil. Toko \"{$storeName}\" kini aktif dan siap menerima pesanan di SIRakyat Marketplace.");
        $this->redirect('penjual');
    }

    /** GET /penjual/produk - Kelola Produk UMKM (CRUD) */
    public function produk(): void
    {
        $ctx = $this->requireStore();
        $q = trim($_GET['q'] ?? '');
        $catId = !empty($_GET['cat']) ? (int) $_GET['cat'] : null;

        $products   = $this->model('ProdukModel')->byStores($ctx['store_ids'], $q, $catId);
        $categories = $this->model('KategoriModel')->all();
        $stats      = $ctx['tokoModel']->dashboardStats($ctx['store_ids']);

        $this->view('penjual/kelola_produk', [
            'title'      => 'Kelola Produk',
            'activeMenu' => 'produk',
            'store'      => $ctx['store'],
            'stats'      => $stats,
            'products'   => $products,
            'categories' => $categories,
            'keyword'    => $q,
            'filterCat'  => $catId,
        ]);
    }

    /** POST /penjual/simpanProduk - Tambah produk baru */
    public function simpanProduk(): void
    {
        $ctx = $this->guardSellerPost();
        $name   = trim($_POST['name'] ?? '');
        $catId  = (int) ($_POST['category_id'] ?? 1);
        $price  = (float) preg_replace('/[^0-9]/', '', $_POST['price'] ?? '0');
        $stock  = max(0, (int) ($_POST['stock'] ?? 0));
        $weight = max(50, (int) ($_POST['weight_gram'] ?? 500));
        $desc   = trim($_POST['description'] ?? '');
        $status = ($_POST['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';

        if ($name === '' || $price <= 0) {
            Session::flash('error', 'Nama produk dan harga jual wajib diisi.');
            $this->redirect('penjual/produk');
        }

        $img = $this->uploadImage('image', 'produk', 'prod_' . Session::userId());
        $this->model('ProdukModel')->createBySeller((int) $ctx['store']['id'], [
            'category_id' => $catId,
            'name'        => $name,
            'description' => $desc,
            'price'       => $price,
            'stock'       => $stock,
            'weight_gram' => $weight,
            'image'       => $img,
            'status'      => $status,
        ]);

        $this->log(Session::userId(), 'add_product', "Menambahkan produk baru: {$name}.");
        Session::flash('success', "Produk \"{$name}\" berhasil ditambahkan.");
        $this->redirect('penjual/produk');
    }

    /** POST /penjual/updateProduk - Edit produk milik toko sendiri */
    public function updateProduk(): void
    {
        $ctx = $this->guardSellerPost();
        $pid    = (int) ($_POST['product_id'] ?? 0);
        $name   = trim($_POST['name'] ?? '');
        $catId  = (int) ($_POST['category_id'] ?? 1);
        $price  = (float) preg_replace('/[^0-9]/', '', $_POST['price'] ?? '0');
        $stock  = max(0, (int) ($_POST['stock'] ?? 0));
        $weight = max(50, (int) ($_POST['weight_gram'] ?? 500));
        $desc   = trim($_POST['description'] ?? '');
        $status = ($_POST['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';

        if ($pid <= 0 || $name === '' || $price <= 0) {
            Session::flash('error', 'Data produk tidak lengkap.');
            $this->redirect('penjual/produk');
        }

        $img = $this->uploadImage('image', 'produk', 'prod_' . Session::userId());
        $ok = $this->model('ProdukModel')->updateBySeller($ctx['store_ids'], $pid, [
            'category_id' => $catId,
            'name'        => $name,
            'description' => $desc,
            'price'       => $price,
            'stock'       => $stock,
            'weight_gram' => $weight,
            'image'       => $img,
            'status'      => $status,
        ]);

        if ($ok) {
            $this->log(Session::userId(), 'update_product', "Memperbarui produk: {$name} (stok: {$stock}).");
            Session::flash('success', "Produk \"{$name}\" berhasil diperbarui.");
        } else {
            Session::flash('error', 'Produk tidak ditemukan atau bukan milik toko Anda.');
        }
        $this->redirect('penjual/produk');
    }

    /** POST /penjual/hapusProduk */
    public function hapusProduk(): void
    {
        $ctx = $this->guardSellerPost();
        $pid = (int) ($_POST['product_id'] ?? 0);
        if ($pid > 0 && $this->model('ProdukModel')->deleteBySeller($ctx['store_ids'], $pid)) {
            $this->log(Session::userId(), 'delete_product', "Menghapus produk ID #{$pid}.");
            Session::flash('success', 'Produk berhasil dihapus.');
        } else {
            Session::flash('error', 'Gagal menghapus produk.');
        }
        $this->redirect('penjual/produk');
    }

    /** GET /penjual/pesanan - Manajemen Pesanan Masuk */
    public function pesanan(): void
    {
        $ctx = $this->requireStore();
        $filter = trim($_GET['status'] ?? '');
        $orders = $ctx['tokoModel']->incomingOrders($ctx['store_ids'], $filter, 40);
        $stats  = $ctx['tokoModel']->dashboardStats($ctx['store_ids']);

        $this->view('penjual/pesanan_masuk', [
            'title'        => 'Pesanan Masuk',
            'activeMenu'   => 'pesanan',
            'store'        => $ctx['store'],
            'stats'        => $stats,
            'orders'       => $orders,
            'filterStatus' => $filter,
        ]);
    }

    /** POST /penjual/updateStatusPesanan */
    public function updateStatusPesanan(): void
    {
        $ctx = $this->guardSellerPost();
        $orderId = (int) ($_POST['order_id'] ?? 0);
        $status  = trim($_POST['status'] ?? '');
        $labels  = [
            'processing' => 'Diproses',
            'shipped'    => 'Dikirim',
            'cancelled'  => 'Dibatalkan',
        ];

        if ($orderId > 0 && $ctx['tokoModel']->updateOrderStatus($ctx['store_ids'], $orderId, $status)) {
            $label = $labels[$status] ?? ucfirst($status);
            $this->log(Session::userId(), 'update_order', "Mengubah status pesanan #{$orderId} menjadi {$label}.");
            Session::flash('success', "Status pesanan berhasil diperbarui menjadi \"{$label}\".");
        } else {
            Session::flash('error', 'Gagal memperbarui status pesanan. Status Selesai dikonfirmasi langsung oleh pembeli.');
        }
        $this->redirect('penjual/pesanan');
    }

    /** GET /penjual/saldo - Saldo Penjual, Rekening Bank & Simulasi Edit Saldo */
    public function saldo(): void
    {
        $ctx = $this->requireStore();
        $stats = $ctx['tokoModel']->dashboardStats($ctx['store_ids']);
        $store = $ctx['store'];
        $store['balance'] = $ctx['tokoModel']->totalBalanceByStores($ctx['store_ids']);
        $history = $ctx['tokoModel']->withdrawalsByStores($ctx['store_ids'], 25);

        $this->view('penjual/saldo', [
            'title'      => 'Saldo & Rekening Bank',
            'activeMenu' => 'saldo',
            'store'      => $store,
            'stats'      => $stats,
            'history'    => $history,
        ]);
    }

    /** POST /penjual/simpanRekening */
    public function simpanRekening(): void
    {
        $ctx = $this->guardSellerPost();
        $bank   = trim($_POST['bank_name'] ?? '');
        $number = trim($_POST['bank_account_number'] ?? '');
        $holder = trim($_POST['bank_account_holder'] ?? '');

        if ($bank === '' || $number === '' || $holder === '') {
            Session::flash('error', 'Nama bank, nomor rekening, dan nama pemilik rekening wajib diisi.');
            $this->redirect('penjual/saldo');
        }

        $ctx['tokoModel']->updateBankAccount((int) $ctx['store']['id'], $bank, $number, $holder);
        $this->log(Session::userId(), 'update_bank', "Memperbarui rekening pencairan ({$bank} - {$number}).");
        Session::flash('success', 'Rekening bank pencairan berhasil disimpan.');
        $this->redirect('penjual/saldo');
    }

    /** POST /penjual/tarikSaldo - Pencairan saldo ke rekening bank terdaftar */
    public function tarikSaldo(): void
    {
        $ctx = $this->guardSellerPost();
        $store = $ctx['store'];
        if (empty($store['bank_name']) || empty($store['bank_account_number'])) {
            Session::flash('error', 'Daftarkan rekening bank terlebih dahulu sebelum mencairkan saldo.');
            $this->redirect('penjual/saldo');
        }
        $amount = (float) preg_replace('/[^0-9]/', '', $_POST['withdraw_amount'] ?? '0');
        $bankInfo = "{$store['bank_name']} - {$store['bank_account_number']} a.n. {$store['bank_account_holder']}";

        if ($ctx['tokoModel']->withdrawBalanceFromStores($ctx['store_ids'], (int) $store['id'], $amount, $bankInfo)) {
            $this->log(Session::userId(), 'withdraw_balance', "Mencairkan saldo Rp" . number_format($amount, 0, ',', '.') . " ke {$store['bank_name']}.");
            Session::flash('success', 'Pencairan dana sebesar Rp' . number_format($amount, 0, ',', '.') . ' berhasil diproses!');
        } else {
            Session::flash('error', 'Nominal pencairan tidak valid atau melebihi saldo aktif Anda.');
        }
        $this->redirect('penjual/saldo');
    }

    /** GET /penjual/profil - Profil Toko, Identitas Terverifikasi & Pengaturan Pengiriman */
    public function profil(): void
    {
        $ctx = $this->requireStore();
        $stats = $ctx['tokoModel']->dashboardStats($ctx['store_ids']);
        $this->view('penjual/profil_toko', [
            'title'      => 'Toko Saya & Pengaturan',
            'activeMenu' => 'profil',
            'store'      => $ctx['store'],
            'stats'      => $stats,
        ]);
    }

    /** POST /penjual/updateProfil */
    public function updateProfil(): void
    {
        $ctx = $this->guardSellerPost();
        $storeName = trim($_POST['store_name'] ?? '');
        $city      = trim($_POST['city'] ?? '');
        if ($storeName === '' || $city === '') {
            Session::flash('error', 'Nama toko dan kota asal wajib diisi.');
            $this->redirect('penjual/profil');
        }

        $couriersArr = $_POST['couriers'] ?? ['Reguler'];
        $couriersCsv = is_array($couriersArr) && $couriersArr ? implode(',', $couriersArr) : 'Reguler';
        $logo = $this->uploadImage('logo', 'toko', 'logo_' . Session::userId());

        $ctx['tokoModel']->updateStoreProfile((int) $ctx['store']['id'], [
            'store_name'         => $storeName,
            'city'               => $city,
            'description'        => trim($_POST['description'] ?? ''),
            'pickup_address'     => trim($_POST['pickup_address'] ?? ''),
            'contact_email'      => trim($_POST['contact_email'] ?? ''),
            'contact_phone'      => trim($_POST['contact_phone'] ?? ''),
            'shipping_couriers'  => $couriersCsv,
            'shipping_insurance' => !empty($_POST['shipping_insurance']) ? 1 : 0,
            'logo'               => $logo,
        ]);

        $this->log(Session::userId(), 'update_store', "Memperbarui profil dan pengaturan pengiriman toko {$storeName}.");
        Session::flash('success', 'Profil toko & pengaturan pengiriman berhasil disimpan.');
        $this->redirect('penjual/profil');
    }

    /** GET /penjual/ulasan - Ulasan Pembeli Produk Toko */
    public function ulasan(): void
    {
        $ctx = $this->requireStore();
        $stats   = $ctx['tokoModel']->dashboardStats($ctx['store_ids']);
        $reviews = $ctx['tokoModel']->storeReviews($ctx['store_ids'], 30);

        $this->view('penjual/ulasan', [
            'title'      => 'Ulasan Pembeli',
            'activeMenu' => 'ulasan',
            'store'      => $ctx['store'],
            'stats'      => $stats,
            'reviews'    => $reviews,
        ]);
    }

    /** POST /penjual/balasUlasan - Simpan balasan penjual pada ulasan pembeli */
    public function balasUlasan(): void
    {
        $ctx = $this->guardSellerPost();
        $reviewId = (int) ($_POST['review_id'] ?? 0);
        $reply    = trim((string) ($_POST['seller_reply'] ?? ''));

        if ($reviewId <= 0 || $reply === '') {
            Session::flash('error', 'Balasan ulasan tidak boleh kosong.');
            $this->redirect('penjual/ulasan');
        }
        if (mb_strlen($reply) > 500) {
            $reply = mb_substr($reply, 0, 500);
        }

        if ($ctx['tokoModel']->replyReview($ctx['store_ids'], $reviewId, $reply)) {
            $this->log(Session::userId(), 'reply_review', "Membalas ulasan pembeli #{$reviewId}.");
            Session::flash('success', 'Balasan Anda berhasil disimpan dan tampil di halaman produk.');
        } else {
            Session::flash('error', 'Gagal menyimpan balasan ulasan.');
        }
        $this->redirect('penjual/ulasan');
    }

    private function guardSellerPost(): array
    {
        if (!$this->isPost()) $this->redirect('penjual');
        $ctx = $this->requireStore();
        if (!Session::verifyCsrf($_POST['csrf'] ?? null)) {
            Session::flash('error', 'Sesi tidak valid, silakan coba lagi.');
            $this->redirect('penjual');
        }
        return $ctx;
    }

    /** Helper upload gambar aman: foto produk & logo toko dikompresi ke Data URI agar ikut tersimpan di SQL. */
    private function uploadImage(string $field, string $folder, string $prefix): ?string
    {
        if (empty($_FILES[$field]['name']) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return null;
        }
        if ($_FILES[$field]['size'] > 8 * 1024 * 1024) {
            return null;
        }

        // Untuk foto produk & logo toko, simpan langsung sebagai Data URI terkompresi di database
        // agar saat database di-export & di-import di laptop lain, gambar tetap tampil 100% aman
        if (in_array($folder, ['produk', 'toko'], true)) {
            require_once BASE_PATH . '/views/layouts/helpers.php';
            $maxDim = $folder === 'toko' ? 320 : 720;
            $dataUri = compress_image_to_data_uri($_FILES[$field]['tmp_name'], $_FILES[$field]['name'], $maxDim, 82);
            if ($dataUri !== null) {
                return $dataUri;
            }
        }

        $dir = BASE_PATH . '/public/img/' . $folder;
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $name = $prefix . '_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
        if (move_uploaded_file($_FILES[$field]['tmp_name'], $dir . '/' . $name)) {
            return $name;
        }
        return null;
    }
}
