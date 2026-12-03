<?php
/**
 * PembeliController: aksi pembeli (tahap ini: tambah keranjang & wishlist dari halaman detail).
 * Keranjang, checkout, dan riwayat pesanan dikerjakan di tahap berikutnya.
 */
class PembeliController extends Controller
{
    /** POST /pembeli/tambahKeranjang */
    public function tambahKeranjang(): void
    {
        $product = $this->guardAndFindProduct();
        $qty = max(1, (int) ($_POST['quantity'] ?? 1));

        if ((int) $product['stock'] < 1) {
            Session::flash('error', 'Stok produk habis.');
        } else {
            $this->model('KeranjangModel')->add(Session::userId(), (int) $product['id'], $qty, (int) $product['stock']);
            Session::flash('success', 'Produk ditambahkan ke keranjang.');
        }
        $this->redirect('home/detail/' . rawurlencode($product['slug']));
    }

    /** POST /pembeli/wishlist */
    public function wishlist(): void
    {
        $product = $this->guardAndFindProduct();
        $added = $this->model('WishlistModel')->toggle(Session::userId(), (int) $product['id']);
        Session::flash('success', $added ? 'Ditambahkan ke favorit.' : 'Dihapus dari favorit.');
        $this->redirect('home/detail/' . rawurlencode($product['slug']));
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

    /** Wajib POST + CSRF + login (buyer/seller); kembalikan data produk. */
    private function guardAndFindProduct(): array
    {
        if (!$this->isPost()) {
            $this->redirect('/');
        }
        Session::requireRole(['buyer', 'seller']);
        if (!Session::verifyCsrf($_POST['csrf'] ?? null)) {
            Session::flash('error', 'Sesi tidak valid, silakan coba lagi.');
            $this->redirect('/');
        }
        $product = $this->model('ProdukModel')->findById((int) ($_POST['product_id'] ?? 0));
        if (!$product) {
            Session::flash('error', 'Produk tidak ditemukan.');
            $this->redirect('/');
        }
        return $product;
    }
}
