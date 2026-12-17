<?php
/**
 * PembeliController: Favorit (Wishlist), Keranjang, Checkout + Voucher, Riwayat Pesanan, dan Ulasan.
 */
class PembeliController extends Controller
{
    public function index(): void
    {
        $this->redirect('pembeli/keranjang');
    }

    /** GET /pembeli/favorit - Halaman Wishlist Ala Ruparupa (Desktop & Mobile) */
    public function favorit(): void
    {
        Session::requireRole(['buyer', 'seller']);
        $uid = Session::userId();
        $items = $this->model('WishlistModel')->itemsByUser($uid);
        $recommended = $this->model('ProdukModel')->recommended(5);
        $categories = $this->model('KategoriModel')->all();
        $user = $this->model('UserModel')->findById($uid);
        $promos = $this->model('PesananModel')->activePromos();

        $this->view('pembeli/favorit', [
            'title'       => 'Wishlist Saya',
            'items'       => $items,
            'recommended' => $recommended,
            'categories'  => $categories,
            'user'        => $user,
            'promoCount'  => count($promos),
        ]);
    }

    /** GET /pembeli/keranjang - Halaman Keranjang Belanja */
    public function keranjang(): void
    {
        Session::requireRole(['buyer', 'seller']);
        $uid = Session::userId();
        $items = $this->model('KeranjangModel')->itemsByUser($uid);
        $promos = $this->model('PesananModel')->activePromos();

        // Kelompokkan item berdasarkan toko (gaya marketplace modern)
        $grouped = [];
        $subtotal = 0.0;
        $totalQty = 0;
        foreach ($items as $it) {
            $sid = (int) $it['store_id'];
            if (!isset($grouped[$sid])) {
                $grouped[$sid] = [
                    'store_name' => $it['store_name'],
                    'city'       => $it['city'],
                    'items'      => [],
                ];
            }
            $grouped[$sid]['items'][] = $it;
            $subtotal += (float) $it['price'] * (int) $it['quantity'];
            $totalQty += (int) $it['quantity'];
        }

        $recommended = $this->model('ProdukModel')->recommended(5);

        $this->view('pembeli/keranjang', [
            'title'       => 'Keranjang Belanja',
            'items'       => $items,
            'grouped'     => $grouped,
            'subtotal'    => $subtotal,
            'totalQty'    => $totalQty,
            'promos'      => $promos,
            'recommended' => $recommended,
        ]);
    }

    /** POST /pembeli/tambahKeranjang */
    public function tambahKeranjang(): void
    {
        $product = $this->guardAndFindProduct();
        $qty = max(1, (int) ($_POST['quantity'] ?? 1));

        if ((int) $product['stock'] < 1) {
            Session::flash('error', 'Stok produk habis.');
        } else {
            $this->model('KeranjangModel')->add(Session::userId(), (int) $product['id'], $qty, (int) $product['stock']);
            Session::flash('success', 'Produk "' . $product['name'] . '" berhasil masuk ke keranjang.');
        }

        if (!empty($_POST['redirect_to']) && $_POST['redirect_to'] === 'keranjang') {
            $this->redirect('pembeli/keranjang');
        }
        if (!empty($_POST['redirect_to']) && $_POST['redirect_to'] === 'favorit') {
            $this->redirect('pembeli/favorit');
        }
        $this->redirect('home/detail/' . rawurlencode($product['slug']));
    }

    /** POST /pembeli/updateKeranjang */
    public function updateKeranjang(): void
    {
        $this->guardPostRole();
        $cartId = (int) ($_POST['cart_id'] ?? 0);
        $qty = (int) ($_POST['quantity'] ?? 1);
        if ($cartId > 0) {
            $this->model('KeranjangModel')->updateQuantity(Session::userId(), $cartId, $qty);
        }
        $this->redirect('pembeli/keranjang');
    }

    /** POST /pembeli/hapusKeranjang */
    public function hapusKeranjang(): void
    {
        $this->guardPostRole();
        $cartId = (int) ($_POST['cart_id'] ?? 0);
        if ($cartId > 0) {
            $this->model('KeranjangModel')->remove(Session::userId(), $cartId);
            Session::flash('success', 'Produk dihapus dari keranjang.');
        }
        $this->redirect('pembeli/keranjang');
    }

    /** POST /pembeli/wishlist */
    public function wishlist(): void
    {
        $product = $this->guardAndFindProduct();
        $added = $this->model('WishlistModel')->toggle(Session::userId(), (int) $product['id']);
        Session::flash('success', $added ? 'Disimpan ke daftar Favorit Anda.' : 'Dihapus dari daftar Favorit.');

        $back = $_POST['redirect_to'] ?? '';
        if ($back === 'favorit') {
            $this->redirect('pembeli/favorit');
        }
        if ($back === 'keranjang') {
            $this->redirect('pembeli/keranjang');
        }
        if ($back === 'home') {
            $this->redirect('/');
        }
        $this->redirect('home/detail/' . rawurlencode($product['slug']));
    }

    /** GET /pembeli/checkout - Halaman Review & Checkout Sebelum Pembayaran */
    public function checkout(): void
    {
        Session::requireRole(['buyer', 'seller']);
        $uid = Session::userId();
        $items = $this->model('KeranjangModel')->itemsByUser($uid);
        if (!$items) {
            Session::flash('error', 'Keranjang belanja Anda masih kosong.');
            $this->redirect('pembeli/keranjang');
        }

        $subtotal = 0.0;
        $totalQty = 0;
        foreach ($items as $it) {
            $subtotal += (float) $it['price'] * (int) $it['quantity'];
            $totalQty += (int) $it['quantity'];
        }

        $userModel = $this->model('UserModel');
        $user = $userModel->findById($uid);
        $addresses = $userModel->getAddresses($uid);
        $defaultAddress = $addresses[0] ?? [
            'id'             => 0,
            'label'          => 'Utama',
            'recipient_name' => $user['name'] ?? '',
            'phone'          => $user['phone'] ?? '',
            'address'        => $user['address'] ?? '',
            'is_default'     => 1,
        ];
        $promos = $this->model('PesananModel')->activePromos();

        $this->view('pembeli/checkout', [
            'title'          => 'Checkout Pesanan',
            'bodyClass'      => 'co-page-body',
            'items'          => $items,
            'subtotal'       => $subtotal,
            'totalQty'       => $totalQty,
            'user'           => $user,
            'addresses'      => $addresses,
            'defaultAddress' => $defaultAddress,
            'promos'         => $promos,
        ]);
    }

    /** POST /pembeli/simpanAlamat - Simpan / ubah alamat pengiriman via AJAX dari drawer Pilih Alamat */
    public function simpanAlamat(): void
    {
        if (ob_get_length()) { @ob_clean(); }
        header('Content-Type: application/json; charset=utf-8');
        try {
            if (!Session::isLoggedIn() || !in_array(Session::role(), ['buyer', 'seller'], true)) {
                http_response_code(401);
                echo json_encode(['ok' => false, 'message' => 'Silakan login terlebih dahulu.']);
                return;
            }
            if (!Session::verifyCsrf($_POST['csrf'] ?? null)) {
                http_response_code(403);
                echo json_encode(['ok' => false, 'message' => 'Sesi tidak valid, muat ulang halaman.']);
                return;
            }
            $uid       = Session::userId();
            $id        = (int) ($_POST['address_id'] ?? 0);
            $label     = trim($_POST['label'] ?? 'Rumah');
            $recipient = trim($_POST['recipient_name'] ?? '');
            $phone     = trim($_POST['phone'] ?? '');
            $address   = trim($_POST['address'] ?? '');
            $isDefault = !empty($_POST['is_default']) ? 1 : 0;

            if ($recipient === '' || $address === '') {
                echo json_encode(['ok' => false, 'message' => 'Nama penerima dan alamat lengkap wajib diisi.']);
                return;
            }

            $userModel = $this->model('UserModel');
            $savedId = $userModel->saveAddress($uid, [
                'id'             => $id,
                'label'          => $label,
                'recipient_name' => $recipient,
                'phone'          => $phone,
                'address'        => $address,
                'is_default'     => $isDefault,
            ]);
            $addresses = $userModel->getAddresses($uid);
            echo json_encode([
                'ok'        => $savedId > 0,
                'saved_id'  => $savedId,
                'addresses' => $addresses,
                'message'   => $savedId > 0 ? 'Alamat berhasil disimpan.' : 'Gagal menyimpan alamat.',
            ]);
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'message' => 'Terjadi kendala saat menyimpan alamat. Coba lagi.']);
        }
    }

    /** POST /pembeli/cekPromo - Endpoint JSON validasi voucher di halaman checkout */
    public function cekPromo(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        if (!Session::isLoggedIn() || !in_array(Session::role(), ['buyer', 'seller'], true)) {
            http_response_code(401);
            echo json_encode(['ok' => false, 'message' => 'Silakan login terlebih dahulu.']);
            return;
        }
        $code = trim($_POST['code'] ?? '');
        $items = $this->model('KeranjangModel')->itemsByUser(Session::userId());
        $subtotal = 0.0;
        foreach ($items as $it) {
            $subtotal += (float) $it['price'] * (int) $it['quantity'];
        }
        $res = $this->model('PesananModel')->validatePromo($code, $subtotal, (int) Session::userId(), (float) ($_POST['shipping_cost'] ?? 0));
        echo json_encode([
            'ok'            => $res['ok'],
            'message'       => $res['message'],
            'discount'      => $res['discount'] ?? 0,
            'discount_type' => $res['discount_type'] ?? 'percent',
            'code'          => $res['promo']['code'] ?? '',
            'percent'       => $res['promo']['discount_percent'] ?? 0,
        ]);
    }

    /** POST /pembeli/prosesCheckout */
    public function prosesCheckout(): void
    {
        $this->guardPostRole();
        $uid = Session::userId();
        $cartModel = $this->model('KeranjangModel');
        $items = $cartModel->itemsByUser($uid);

        if (!$items) {
            Session::flash('error', 'Keranjang belanja kosong.');
            $this->redirect('pembeli/keranjang');
        }

        $recipient   = trim($_POST['recipient_name'] ?? '');
        $phone       = trim($_POST['recipient_phone'] ?? '');
        $address     = trim($_POST['shipping_address'] ?? '');
        $courier     = trim($_POST['courier'] ?? 'Reguler UMKM');
        $payCategory = trim($_POST['payment_category'] ?? 'bank_transfer');
        $payMethod   = trim($_POST['payment_method'] ?? 'BCA');
        $promoCode   = trim($_POST['promo_code'] ?? '');

        if (!in_array($payCategory, ['bank_transfer', 'ewallet', 'cod'], true)) {
            $payCategory = 'bank_transfer';
        }
        if ($payCategory === 'cod') {
            $payMethod = 'COD';
        }

        if ($address === '') {
            Session::flash('error', 'Alamat pengiriman wajib diisi.');
            $this->redirect('pembeli/checkout');
        }

        $fullAddress = ($recipient !== '' ? $recipient : (Session::user()['name'] ?? 'Pembeli'))
            . ($phone !== '' ? " ({$phone})" : '')
            . " - {$address}";

        $subtotal = 0.0;
        foreach ($items as $it) {
            if ((int) $it['quantity'] > (int) $it['stock']) {
                Session::flash('error', 'Stok untuk "' . $it['name'] . '" tidak mencukupi.');
                $this->redirect('pembeli/keranjang');
            }
            $subtotal += (float) $it['price'] * (int) $it['quantity'];
        }

        $courierCosts = [
            'Reguler UMKM'   => 0.0,
            'Hemat UMKM'     => 5000.0,
            'Kilat Next Day' => 15000.0,
        ];
        $shippingCost = $courierCosts[$courier] ?? 0.0;

        // Validasi voucher promo jika diisi (mendukung persen, nominal Rp, gratis ongkir, kuota, pengguna baru)
        $pesananModel = $this->model('PesananModel');
        $promoId = null;
        $discountAmount = 0.0;
        if ($promoCode !== '') {
            $check = $pesananModel->validatePromo($promoCode, $subtotal, $uid, $shippingCost);
            if ($check['ok']) {
                $promoId = (int) $check['promo']['id'];
                $discountAmount = (float) $check['discount'];
            } else {
                Session::flash('error', $check['message']);
                $this->redirect('pembeli/checkout');
            }
        }

        // Pisahkan pesanan per toko UMKM agar tiap penjual memproses & mengirim pesanannya secara independen
        $byStore = [];
        foreach ($items as $it) {
            $sid = (int) $it['store_id'];
            $byStore[$sid][] = $it;
        }

        $createdOrders = [];
        $storeCount = count($byStore);
        $idxStore = 0;
        $remainingDiscount = $discountAmount;

        foreach ($byStore as $sid => $storeItems) {
            $idxStore++;
            $storeSub = 0.0;
            foreach ($storeItems as $sit) {
                $storeSub += (float) $sit['price'] * (int) $sit['quantity'];
            }
            if ($idxStore === $storeCount) {
                $storeDisc = max(0.0, round($remainingDiscount, 2));
            } else {
                $storeDisc = ($subtotal > 0 && $discountAmount > 0)
                    ? round(($storeSub / $subtotal) * $discountAmount, 2)
                    : 0.0;
                $remainingDiscount = max(0.0, $remainingDiscount - $storeDisc);
            }
            $storeShip  = $shippingCost;
            $storeTotal = max(0.0, $storeSub - $storeDisc + $storeShip);

            $ord = $pesananModel->createOrder(
                $uid,
                $storeItems,
                $fullAddress,
                $courier,
                $payCategory,
                $payMethod,
                $idxStore === 1 ? $promoId : null,
                $storeSub,
                $storeShip,
                $storeDisc,
                $storeTotal
            );
            $createdOrders[] = $ord;
            $this->log($uid, 'checkout', "Membuat pesanan {$ord['order_code']} ({$payMethod}) sebesar Rp" . number_format($storeTotal, 0, ',', '.'));
        }
        $cartModel->clear($uid);

        $firstOrder = $createdOrders[0];
        $codesText  = implode(', ', array_map(static function ($o) { return $o['order_code']; }, $createdOrders));

        // COD langsung masuk tab Dikemas; Transfer Bank / E-Wallet ke halaman Instruksi Pembayaran
        if ($payCategory === 'cod') {
            $msg = count($createdOrders) > 1
                ? count($createdOrders) . " pesanan COD dari toko berbeda ({$codesText}) berhasil dibuat dan diproses terpisah oleh masing-masing penjual!"
                : "Pesanan COD {$firstOrder['order_code']} berhasil dibuat dan langsung diproses penjual!";
            Session::flash('success', $msg);
            $this->redirect('pembeli/riwayat?status=processing');
        }

        $payMsg = count($createdOrders) > 1
            ? count($createdOrders) . " pesanan dibuat terpisah per toko ({$codesText}). Selesaikan pembayaran pesanan ini, lalu lanjutkan pesanan toko lainnya di tab Belum Bayar."
            : "Pesanan {$firstOrder['order_code']} berhasil dibuat. Silakan selesaikan pembayaran & unggah bukti transfer.";
        Session::flash('success', $payMsg);
        $this->redirect('pembeli/pembayaran/' . (int) $firstOrder['id']);
    }

    /** GET /pembeli/pembayaran/{orderId} - Halaman Instruksi Pembayaran & Upload Bukti */
    public function pembayaran($orderId = 0): void
    {
        Session::requireRole(['buyer', 'seller']);
        $oid = (int) ($orderId ?: ($_GET['order_id'] ?? 0));
        if ($oid <= 0) {
            $this->redirect('pembeli/riwayat');
        }

        $order = $this->model('PesananModel')->findUserOrder($oid, Session::userId());
        if (!$order) {
            Session::flash('error', 'Pesanan tidak ditemukan.');
            $this->redirect('pembeli/riwayat');
        }

        if (($order['payment_category'] ?? '') === 'cod') {
            $this->redirect('pembeli/riwayat');
        }

        $this->view('pembeli/pembayaran', [
            'title' => 'Pembayaran #' . $order['order_code'],
            'order' => $order,
        ]);
    }

    /** POST /pembeli/uploadBukti - Unggah bukti transfer & ubah status jadi Menunggu Verifikasi (paid) */
    public function uploadBukti(): void
    {
        $this->guardPostRole();
        $uid = Session::userId();
        $oid = (int) ($_POST['order_id'] ?? 0);
        if ($oid <= 0) {
            $this->redirect('pembeli/riwayat');
        }

        $pesananModel = $this->model('PesananModel');
        $order = $pesananModel->findUserOrder($oid, $uid);
        if (!$order) {
            Session::flash('error', 'Pesanan tidak ditemukan.');
            $this->redirect('pembeli/riwayat');
        }

        if (empty($_POST['confirm_paid'])) {
            Session::flash('error', 'Centang konfirmasi bahwa Anda telah melakukan pembayaran terlebih dahulu.');
            $this->redirect('pembeli/pembayaran/' . $oid);
        }

        if (empty($_FILES['payment_proof']['name']) || $_FILES['payment_proof']['error'] !== UPLOAD_ERR_OK) {
            Session::flash('error', 'Silakan pilih foto/screenshot bukti pembayaran (JPG, PNG, atau WEBP).');
            $this->redirect('pembeli/pembayaran/' . $oid);
        }

        $ext = strtolower(pathinfo($_FILES['payment_proof']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            Session::flash('error', 'Format bukti pembayaran harus JPG, PNG, atau WEBP.');
            $this->redirect('pembeli/pembayaran/' . $oid);
        }
        if ($_FILES['payment_proof']['size'] > 2 * 1024 * 1024) {
            Session::flash('error', 'Ukuran bukti pembayaran maksimal 2 MB.');
            $this->redirect('pembeli/pembayaran/' . $oid);
        }

        $dir = BASE_PATH . '/public/img/bukti';
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $fileName = 'bukti_' . $uid . '_' . $oid . '_' . time() . '.' . $ext;
        if (!move_uploaded_file($_FILES['payment_proof']['tmp_name'], $dir . '/' . $fileName)) {
            Session::flash('error', 'Gagal menyimpan file bukti pembayaran.');
            $this->redirect('pembeli/pembayaran/' . $oid);
        }

        $pesananModel->attachPaymentProof($oid, $uid, $fileName);
        $this->log($uid, 'upload_payment', "Mengunggah bukti pembayaran untuk pesanan {$order['order_code']}.");
        Session::flash('success', "Bukti pembayaran untuk {$order['order_code']} berhasil diunggah! Pesanan kini menunggu verifikasi penjual.");
        $this->redirect('pembeli/riwayat?status=paid');
    }

    /** POST /pembeli/terimaPesanan - Konfirmasi pesanan diterima (shipped -> completed) & cairkan saldo ke toko */
    public function terimaPesanan(): void
    {
        $this->guardPostRole();
        $uid = Session::userId();
        $oid = (int) ($_POST['order_id'] ?? 0);
        if ($oid <= 0) {
            $this->redirect('pembeli/riwayat');
        }

        $res = $this->model('PesananModel')->completeOrderAndCreditStores($oid, $uid);
        if ($res) {
            $this->log($uid, 'complete_order', "Mengonfirmasi pesanan {$res['order_code']} selesai. Saldo toko bertambah Rp" . number_format($res['credited'], 0, ',', '.'));
            Session::flash('success', "Pesanan {$res['order_code']} selesai! Terima kasih telah berbelanja produk UMKM lokal. Dana telah diteruskan ke saldo penjual.");
        } else {
            Session::flash('error', 'Pesanan belum berstatus Dikirim atau sudah selesai sebelumnya.');
        }
        $this->redirect('pembeli/riwayat?status=completed');
    }

    /** GET /pembeli/notifikasi - Halaman Notifikasi (Status Pesanan + Event, Promo & Update Produk) */
    public function notifikasi(): void
    {
        Session::requireRole(['buyer', 'seller', 'admin']);
        $uid = Session::userId();
        $pesananModel = $this->model('PesananModel');
        $orders = $pesananModel->ordersByUser($uid);
        $promos = $pesananModel->activePromos();
        $newProducts = $this->model('ProdukModel')->latest(4);

        $this->view('pembeli/notifikasi', [
            'title'       => 'Notifikasi',
            'bodyClass'   => 'notif-page-body',
            'orders'      => $orders,
            'promos'      => $promos,
            'newProducts' => $newProducts,
        ]);
    }

    /** GET /pembeli/statusPesanan - Daftar Lengkap Notifikasi Status Pesanan (dari Lihat Semua) */
    public function statusPesanan(): void
    {
        Session::requireRole(['buyer', 'seller', 'admin']);
        $orders = $this->model('PesananModel')->ordersByUser(Session::userId());
        $this->view('pembeli/status_pesanan', [
            'title'     => 'Status Pesanan',
            'bodyClass' => 'notif-page-body',
            'orders'    => $orders,
        ]);
    }

    /** GET /pembeli/riwayat - Halaman Riwayat & Status Pesanan Pembeli */
    public function riwayat(): void
    {
        Session::requireRole(['buyer', 'seller']);
        $filter = trim($_GET['status'] ?? '');
        $allOrders = $this->model('PesananModel')->ordersByUser(Session::userId());

        // Hitung jumlah pesanan per tab status
        $tabCounts = [
            'all'        => 0,
            'pending'    => 0,
            'paid'       => 0,
            'processing' => 0,
            'shipped'    => 0,
            'completed'  => 0,
        ];
        foreach ($allOrders as $o) {
            $st = $o['status'] ?? 'pending';
            if (isset($tabCounts[$st])) {
                $tabCounts[$st]++;
            }
            if (in_array($st, ['completed', 'cancelled'], true)) {
                $tabCounts['all']++;
            }
        }

        if ($filter !== '' && in_array($filter, ['pending', 'paid', 'processing', 'shipped', 'completed', 'cancelled'], true)) {
            $orders = array_values(array_filter($allOrders, static function ($o) use ($filter) {
                return ($o['status'] ?? '') === $filter;
            }));
        } else {
            // Tab "Semua" menampung pesanan yang sudah selesai/diterima (riwayat akhir)
            $orders = array_values(array_filter($allOrders, static function ($o) {
                return in_array($o['status'] ?? '', ['completed', 'cancelled'], true);
            }));
        }

        $reviewedKeys = $this->model('ReviewModel')->reviewedKeysByUser(Session::userId());
        $this->view('pembeli/riwayat_pesanan', [
            'title'        => 'Pesanan Saya',
            'bodyClass'    => 'orders-page-body',
            'orders'       => $orders,
            'allCount'     => count($allOrders),
            'tabCounts'    => $tabCounts,
            'filterStatus' => $filter,
            'reviewedKeys' => $reviewedKeys,
        ]);
    }

    /** GET /pembeli/akun - Halaman Akun Saya (Profil, Foto, Alamat & Pengaturan) */
    public function akun(): void
    {
        Session::requireRole(['buyer', 'seller', 'admin']);
        $uid = Session::userId();
        $user = $this->model('UserModel')->findById($uid);
        $orders = $this->model('PesananModel')->ordersByUser($uid);
        $wishCount = $this->model('WishlistModel')->countItems($uid);
        $cartCount = $this->model('KeranjangModel')->countItems($uid);

        $this->view('pembeli/akun', [
            'title'      => 'Akun Saya',
            'user'       => $user,
            'orderCount' => count($orders),
            'wishCount'  => $wishCount,
            'cartCount'  => $cartCount,
        ]);
    }

    /** POST /pembeli/updateProfil - Simpan perubahan foto profil, nama, nomor HP & alamat */
    public function updateProfil(): void
    {
        if (!$this->isPost()) {
            $this->redirect('pembeli/akun');
        }
        Session::requireRole(['buyer', 'seller', 'admin']);
        if (!Session::verifyCsrf($_POST['csrf'] ?? null)) {
            Session::flash('error', 'Sesi tidak valid, silakan coba lagi.');
            $this->redirect('pembeli/akun');
        }

        $uid     = Session::userId();
        $name    = trim($_POST['name'] ?? '');
        $email   = trim($_POST['email'] ?? '');
        $phone   = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');

        if ($name === '') {
            Session::flash('error', 'Nama lengkap tidak boleh kosong.');
            $this->redirect('pembeli/akun');
        }
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::flash('error', 'Format alamat email tidak valid.');
            $this->redirect('pembeli/akun');
        }
        if ($phone !== '' && !preg_match('/^[0-9+\-\s]{8,20}$/', $phone)) {
            Session::flash('error', 'Format nomor HP tidak valid.');
            $this->redirect('pembeli/akun');
        }

        $userModel = $this->model('UserModel');
        if ($userModel->emailExistsExcept($email, $uid)) {
            Session::flash('error', 'Email tersebut sudah digunakan oleh akun lain.');
            $this->redirect('pembeli/akun');
        }

        $userModel->updateProfile($uid, $name, $phone !== '' ? $phone : null, $address !== '' ? $address : null, $email);
        Session::refreshUser(['name' => $name, 'email' => $email]);

        // Upload foto profil jika dipilih
        if (!empty($_FILES['avatar']['name']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                Session::flash('error', 'Format foto profil harus JPG, PNG, atau WEBP.');
                $this->redirect('pembeli/akun');
            }
            if ($_FILES['avatar']['size'] > 2 * 1024 * 1024) {
                Session::flash('error', 'Ukuran foto profil maksimal 2 MB.');
                $this->redirect('pembeli/akun');
            }
            $dir = BASE_PATH . '/public/img/avatar';
            if (!is_dir($dir)) {
                mkdir($dir, 0775, true);
            }
            $fileName = 'avatar_' . $uid . '_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['avatar']['tmp_name'], $dir . '/' . $fileName)) {
                $userModel->updateAvatar($uid, $fileName);
                Session::refreshUser(['avatar' => $fileName]);
            }
        }

        $this->log($uid, 'update_profile', 'Memperbarui profil akun.');
        Session::flash('success', 'Profil akun Anda berhasil diperbarui.');
        $this->redirect('pembeli/akun');
    }

    /** POST /pembeli/gantiPassword - Ganti password akun */
    public function gantiPassword(): void
    {
        if (!$this->isPost()) {
            $this->redirect('pembeli/akun');
        }
        Session::requireRole(['buyer', 'seller', 'admin']);
        if (!Session::verifyCsrf($_POST['csrf'] ?? null)) {
            Session::flash('error', 'Sesi tidak valid, silakan coba lagi.');
            $this->redirect('pembeli/akun');
        }

        $current = $_POST['current_password'] ?? '';
        $newPass = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if (strlen($newPass) < 6) {
            Session::flash('error', 'Password baru minimal 6 karakter.');
            $this->redirect('pembeli/akun');
        }
        if ($newPass !== $confirm) {
            Session::flash('error', 'Konfirmasi password baru tidak cocok.');
            $this->redirect('pembeli/akun');
        }

        $ok = $this->model('UserModel')->updatePassword(Session::userId(), $current, $newPass);
        if (!$ok) {
            Session::flash('error', 'Password lama yang Anda masukkan salah.');
            $this->redirect('pembeli/akun');
        }

        $this->log(Session::userId(), 'change_password', 'Mengganti password akun.');
        Session::flash('success', 'Password berhasil diganti.');
        $this->redirect('pembeli/akun');
    }

    /** POST /pembeli/kirimUlasan - Simpan ulasan nyata dari pesanan berstatus Selesai (maks. 3 foto) */
    public function kirimUlasan(): void
    {
        $this->guardPostRole();
        $uid       = Session::userId();
        $orderId   = (int) ($_POST['order_id'] ?? 0);
        $productId = (int) ($_POST['product_id'] ?? 0);
        $rating    = max(1, min(5, (int) ($_POST['rating'] ?? 5)));
        $comment   = trim((string) ($_POST['comment'] ?? ''));
        $isAnon    = !empty($_POST['is_anonymous']);

        $tagsArr = $_POST['tags'] ?? [];
        $cleanTags = [];
        if (is_array($tagsArr)) {
            foreach ($tagsArr as $tg) {
                $t = trim((string) $tg);
                if ($t !== '') $cleanTags[] = mb_substr($t, 0, 50);
            }
        }
        $tagsStr = implode('|', array_slice($cleanTags, 0, 5));

        if ($orderId <= 0 || $productId <= 0) {
            Session::flash('error', 'Data pesanan atau produk tidak valid.');
            $this->redirect('pembeli/riwayat?status=completed');
        }
        if ($comment === '') {
            Session::flash('error', 'Mohon tulis pengalaman Anda pada kolom ulasan.');
            $this->redirect('pembeli/riwayat?status=completed');
        }
        if (mb_strlen($comment) > 500) {
            $comment = mb_substr($comment, 0, 500);
        }

        $reviewModel = $this->model('ReviewModel');
        if (!$reviewModel->canReviewOrderProduct($uid, $orderId, $productId)) {
            Session::flash('error', 'Produk pada pesanan ini sudah pernah Anda ulas atau pesanan belum selesai.');
            $this->redirect('pembeli/riwayat?status=completed');
        }

        // Proses maksimal 3 foto ulasan menjadi Data URI terkompresi agar portabel di database
        require_once BASE_PATH . '/views/layouts/helpers.php';
        $photos = [];
        if (!empty($_FILES['review_photos']['name']) && is_array($_FILES['review_photos']['name'])) {
            $count = min(3, count($_FILES['review_photos']['name']));
            for ($i = 0; $i < $count; $i++) {
                if (($_FILES['review_photos']['error'][$i] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                    continue;
                }
                $size = (int) ($_FILES['review_photos']['size'][$i] ?? 0);
                if ($size <= 0 || $size > 2 * 1024 * 1024) {
                    continue;
                }
                $tmp = $_FILES['review_photos']['tmp_name'][$i] ?? '';
                $origName = $_FILES['review_photos']['name'][$i] ?? '';
                $dataUri = compress_image_to_data_uri($tmp, $origName, 640, 78);
                if ($dataUri !== null) {
                    $photos[] = $dataUri;
                }
            }
        }

        if ($reviewModel->addOrderReview($productId, $uid, $orderId, $rating, $comment, $tagsStr, $photos, $isAnon)) {
            $this->log($uid, 'submit_review', "Memberikan ulasan bintang {$rating} untuk produk #{$productId} pada pesanan #{$orderId}.");
            Session::flash('success', 'Terima kasih! Ulasan Anda berhasil disimpan dan kini tampil di halaman produk.');
        } else {
            Session::flash('error', 'Gagal menyimpan ulasan. Silakan coba lagi.');
        }
        $this->redirect('pembeli/riwayat?status=completed');
    }

    /** POST /pembeli/ulasan */
    public function ulasan(): void
    {
        $product = $this->guardAndFindProduct();
        $rating = (int) ($_POST['rating'] ?? 5);
        $comment = trim($_POST['comment'] ?? '');
        if ($comment === '') {
            Session::flash('error', 'Komentar ulasan tidak boleh kosong.');
        } elseif ($this->model('ReviewModel')->add((int) $product['id'], Session::userId(), $rating, $comment)) {
            Session::flash('success', 'Terima kasih, ulasan Anda berhasil disimpan.');
        } else {
            Session::flash('error', 'Gagal menyimpan ulasan. Pastikan tabel reviews sudah di-import.');
        }
        $this->redirect('home/detail/' . rawurlencode($product['slug']));
    }

    /** Wajib POST + login buyer/seller + CSRF. */
    private function guardPostRole(): void
    {
        if (!$this->isPost()) {
            $this->redirect('/');
        }
        Session::requireRole(['buyer', 'seller']);
        if (!Session::verifyCsrf($_POST['csrf'] ?? null)) {
            Session::flash('error', 'Sesi tidak valid, silakan coba lagi.');
            $this->redirect('/');
        }
    }

    /** Wajib POST + CSRF + login (buyer/seller); kembalikan data produk. */
    private function guardAndFindProduct(): array
    {
        $this->guardPostRole();
        $product = $this->model('ProdukModel')->findById((int) ($_POST['product_id'] ?? 0));
        if (!$product) {
            Session::flash('error', 'Produk tidak ditemukan.');
            $this->redirect('/');
        }
        return $product;
    }
}
