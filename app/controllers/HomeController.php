<?php
/**
 * HomeController: beranda, katalog (kategori & pencarian), dan detail produk.
 */
class HomeController extends Controller
{
    public function index(): void
    {
        $produk = $this->model('ProdukModel');
        $kategori = $this->model('KategoriModel');
        $adminModel = $this->model('AdminModel');

        // Filter kategori via ?category=slug (semua produk tetap dirender; yang tidak cocok disembunyikan,
        // sehingga JavaScript bisa memfilter instan tanpa reload)
        $activeSlug = preg_replace('/[^a-z0-9\-]/', '', strtolower($_GET['category'] ?? ''));
        if ($activeSlug !== '' && !$kategori->findBySlug($activeSlug)) {
            $activeSlug = '';
        }

        $this->view('home/index', [
            'title'       => 'Beranda',
            'activeSlug'  => $activeSlug,
            'categories'  => $kategori->all(),
            'promo'       => $produk->promo(12),
            'recommended' => $produk->recommended(24),
            'banners'     => $adminModel->activeHomepageBanners(),
            'ads'         => $adminModel->activeHomepageAds(4),
            'campaigns'   => $adminModel->activeCampaigns(4),
            'flashSales'  => $adminModel->activeFlashSales(10),
        ]);
    }

    /** /home/kategori/{slug} */
    public function kategori(string $slug = ''): void
    {
        $kategori = $this->model('KategoriModel');
        $cat = $kategori->findBySlug($slug);
        if (!$cat) {
            http_response_code(404);
            die('404 - Kategori tidak ditemukan.');
        }
        $this->view('home/katalog', [
            'title'    => $cat['name'],
            'heading'  => 'Kategori: ' . $cat['name'],
            'products' => $this->model('ProdukModel')->search((int) $cat['id']),
            'keyword'  => '',
        ]);
    }

    /** /home/cari?q=kata */
    public function cari(): void
    {
        $q = trim($_GET['q'] ?? '');
        $this->view('home/katalog', [
            'title'    => 'Pencarian',
            'heading'  => $q !== '' ? 'Hasil pencarian: "' . $q . '"' : 'Semua Produk',
            'products' => $this->model('ProdukModel')->search(null, $q),
            'keyword'  => $q,
        ]);
    }

    /** /home/klikIklan/{id} - Catat klik iklan ke DB & arahkan ke target */
    public function klikIklan(string $id = ''): void
    {
        $adId = (int) $id;
        $target = '/';
        if ($adId > 0) {
            $url = $this->model('AdminModel')->recordAdClick($adId);
            if ($url !== null && $url !== '') {
                $target = $url;
            }
        }
        $this->redirect($target);
    }

    /** /home/bantuan - Halaman Pusat Bantuan & Kontak CS SIRakyat */
    public function bantuan(): void
    {
        $this->view('home/bantuan', [
            'title' => 'Pusat Bantuan',
        ]);
    }

    /** /home/detail/{slug} */
    public function detail(string $slug = ''): void
    {
        $produk = $this->model('ProdukModel');
        $product = $produk->findBySlug($slug);
        if (!$product) {
            http_response_code(404);
            die('404 - Produk tidak ditemukan.');
        }

        $wished = false;
        if (Session::isLoggedIn()) {
            $wished = $this->model('WishlistModel')->has(Session::userId(), (int) $product['id']);
        }

        $this->view('products/detail', [
            'title'   => $product['name'],
            'product' => $product,
            'wished'  => $wished,
            'related' => $produk->related((int) $product['category_id'], (int) $product['id']),
            'reviews' => $this->model('ReviewModel')->byProduct((int) $product['id']),
        ]);
    }
}
