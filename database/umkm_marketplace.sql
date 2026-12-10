-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 09, 2026 at 09:26 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `umkm_marketplace`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `action` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `description`, `created_at`) VALUES
(1, 1, 'login', 'User Admin SIRakyat (admin) berhasil login.', '2026-12-09 07:16:58'),
(2, 1, 'store_approved', 'Toko Batik Pekalongan Asri disetujui oleh admin.', '2026-12-09 07:16:58'),
(3, 3, 'open_store', 'Membuka dan memverifikasi toko Toko BERKAH BUDI JAYA beserta produk pertama Keripik Pisang MANTAPU ASLI JOGJA.', '2026-12-09 07:19:03');

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(150) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `link_url` varchar(255) DEFAULT NULL,
  `position` enum('hero','middle') NOT NULL DEFAULT 'hero',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `banners`
--

INSERT INTO `banners` (`id`, `title`, `image`, `link_url`, `position`, `is_active`, `created_at`) VALUES
(1, 'Belanja karya rakyat, langsung dari pengrajinnya', NULL, '/', 'hero', 1, '2026-12-09 07:16:58'),
(2, 'Buka toko gratis - daftar dalam 5 menit', NULL, '/auth/register', 'middle', 1, '2026-12-09 07:16:58');

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `icon`, `created_at`) VALUES
(1, 'Fashion', 'fashion', 'https://commons.wikimedia.org/wiki/Special:FilePath/Batik%20pedalaman%20-%20parang%20klithik.JPG?wid', '2026-12-09 07:16:58'),
(2, 'Makanan', 'makanan', 'https://images.unsplash.com/photo-1599490659213-e2b9527bd087?w=300&h=300&fit=crop&q=80', '2026-12-09 07:16:58'),
(3, 'Minuman', 'minuman', 'https://images.unsplash.com/photo-1447933601403-0c6688de566e?w=300&h=300&fit=crop&q=80', '2026-12-09 07:16:58'),
(4, 'Kerajinan', 'kerajinan', 'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?w=300&h=300&fit=crop&q=80', '2026-12-09 07:16:58'),
(5, 'Rumah tangga', 'rumah-tangga', 'https://images.unsplash.com/photo-1610701596007-11502861dcfa?w=300&h=300&fit=crop&q=80', '2026-12-09 07:16:58'),
(6, 'Kecantikan', 'kecantikan', 'https://images.unsplash.com/photo-1526947425960-945c6e72858f?w=300&h=300&fit=crop&q=80', '2026-12-09 07:16:58'),
(7, 'Pertanian', 'pertanian', 'https://commons.wikimedia.org/wiki/Special:FilePath/Malasari%20gula%20aren.jpg?width=300', '2026-12-09 07:16:58'),
(8, 'Aksesoris', 'aksesoris', 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=300&h=300&fit=crop&q=80', '2026-12-09 07:16:58'),
(9, 'Mainan', 'mainan', 'https://images.unsplash.com/photo-1596461404969-9ae70f2830c1?w=300&h=300&fit=crop&q=80', '2026-12-09 07:16:58'),
(10, 'Olahraga', 'olahraga', 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?w=300&h=300&fit=crop&q=80', '2026-12-09 07:16:58');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_code` varchar(30) NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `promo_id` int(10) UNSIGNED DEFAULT NULL,
  `discount_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `subtotal_produk` decimal(12,2) NOT NULL DEFAULT 0.00,
  `ongkir` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `courier` varchar(60) DEFAULT 'Reguler UMKM',
  `shipping_address` text NOT NULL,
  `payment_category` enum('bank_transfer','ewallet','cod') NOT NULL DEFAULT 'bank_transfer',
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_proof` varchar(255) DEFAULT NULL,
  `payment_deadline` datetime DEFAULT NULL,
  `status` enum('pending','paid','processing','shipped','completed','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_code`, `user_id`, `promo_id`, `discount_amount`, `total_amount`, `shipping_address`, `payment_method`, `payment_proof`, `status`, `created_at`) VALUES
(1, 'INV-DUMMY-0001', 3, NULL, 0.00, 2500000000.00, 'Jl. Merdeka No. 5, Bandung', 'transfer', NULL, 'completed', '2026-12-09 07:16:58');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `store_id` int(10) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `store_id`, `quantity`, `price`, `subtotal`) VALUES
(1, 1, 1, 1, 2100, 185000.00, 388500000.00),
(2, 1, 2, 2, 5400, 62000.00, 334800000.00),
(3, 1, 3, 3, 860, 129000.00, 110940000.00),
(4, 1, 4, 4, 12000, 18000.00, 216000000.00),
(5, 1, 5, 5, 3200, 68000.00, 217600000.00),
(6, 1, 6, 6, 410, 340000.00, 139400000.00),
(7, 1, 7, 7, 720, 95000.00, 68400000.00),
(8, 1, 8, 8, 2800, 88000.00, 246400000.00),
(9, 1, 9, 9, 110, 450000.00, 49500000.00),
(10, 1, 10, 10, 7900, 24000.00, 189600000.00),
(11, 1, 11, 1, 1450, 159000.00, 230550000.00),
(12, 1, 12, 6, 980, 239000.00, 234220000.00),
(13, 1, 13, 3, 1620, 175000.00, 283500000.00),
(14, 1, 14, 3, 840, 215000.00, 180600000.00),
(15, 1, 15, 7, 620, 198000.00, 122760000.00),
(16, 1, 16, 7, 2300, 145000.00, 333500000.00),
(17, 1, 17, 8, 1120, 135000.00, 151200000.00),
(18, 1, 18, 10, 4100, 54000.00, 221400000.00),
(19, 1, 19, 3, 1950, 79000.00, 154050000.00),
(20, 1, 20, 6, 2750, 289000.00, 794750000.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(10) UNSIGNED NOT NULL,
  `store_id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(200) NOT NULL,
  `slug` varchar(220) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `stock` int(11) NOT NULL DEFAULT 0,
  `weight_gram` int(11) NOT NULL DEFAULT 500,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `store_id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `weight_gram`, `image`, `status`, `created_at`) VALUES
(1, 1, 1, 'Batik Tulis Pekalongan Motif Parang', 'batik-tulis-pekalongan-motif-parang', 'Batik tulis asli motif parang, dibuat tangan oleh pengrajin Pekalongan dengan pewarna berkualitas.', 185000.00, 15, 500, 'https://commons.wikimedia.org/wiki/Special:FilePath/Batik%20pedalaman%20-%20parang%20klithik.JPG?width=800', 'active', '2026-12-09 07:16:58'),
(2, 2, 3, 'Kopi Gayo Arabika Kemasan 250 g', 'kopi-gayo-arabika-250g', 'Kopi arabika sangrai artisan dalam kemasan pouch kedap udara dari dataran tinggi Gayo.', 62000.00, 50, 500, 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?w=800&h=800&fit=crop&q=80', 'active', '2026-12-09 07:16:58'),
(3, 3, 4, 'Tas Anyaman Rotan Bulat Handmade', 'tas-anyaman-rotan-bulat', 'Tas anyaman rotan handmade, ringan dan kuat untuk gaya sehari-hari.', 129000.00, 25, 500, 'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?w=800&h=800&fit=crop&q=80', 'active', '2026-12-09 07:16:58'),
(4, 4, 2, 'Keripik Tempe Renyah Malang 200 g', 'keripik-tempe-renyah-200g', 'Keripik tempe tipis renyah khas Malang dengan bumbu rempah daun jeruk tanpa pengawet.', 18000.00, 120, 500, 'https://commons.wikimedia.org/wiki/Special:FilePath/Keripik%20tempe%20Lombok.JPG?width=800', 'active', '2026-12-09 07:16:58'),
(5, 5, 2, 'Rendang Daging Sapi Asli Padang 250 g', 'sambal-roa-botol-150g', 'Rendang daging sapi empuk khas Minang dimasak perlahan dengan santan dan rempah pilihan.', 68000.00, 80, 500, 'https://commons.wikimedia.org/wiki/Special:FilePath/Rendang%20daging%20sapi%20asli%20Padang.JPG?width=800', 'active', '2026-12-09 07:16:58'),
(6, 6, 1, 'Sepatu Kulit Kasual Garut Pria', 'sepatu-kulit-kasual-pria', 'Sepatu kulit kasual asli buatan pengrajin Garut, nyaman dan awet.', 340000.00, 12, 500, 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=800&h=800&fit=crop&q=80', 'active', '2026-12-09 07:16:58'),
(7, 7, 5, 'Vas Gerabah Kasongan Minimalis', 'vas-gerabah-kasongan', 'Vas gerabah tanah liat buatan tangan pengrajin Kasongan Bantul, estetik dan kokoh.', 95000.00, 40, 500, 'https://images.unsplash.com/photo-1610701596007-11502861dcfa?w=800&h=800&fit=crop&q=80', 'active', '2026-12-09 07:16:58'),
(8, 8, 3, 'Madu Hutan Asli Sumbawa 500 ml', 'madu-hutan-asli-500ml', 'Madu hutan murni Sumbawa tanpa campuran gula dalam kemasan botol kaca.', 88000.00, 30, 500, 'https://images.unsplash.com/photo-1587049352851-8d4e89133924?w=800&h=800&fit=crop&q=80', 'active', '2026-12-09 07:16:58'),
(9, 9, 1, 'Kain Tenun Ikat Sumba Tradisional', 'kain-tenun-ikat-sumba', 'Kain tenun ikat tradisional Sumba dengan motif khas dan pewarna alami.', 450000.00, 8, 500, 'https://commons.wikimedia.org/wiki/Special:FilePath/Tenun%20Ikat%20Sumba.jpg?width=800', 'active', '2026-12-09 07:16:58'),
(10, 10, 7, 'Gula Aren Organik Cetak 500 g', 'gula-aren-organik-500g', 'Gula aren cetak organik murni dari nira pohon aren, tanpa campuran.', 24000.00, 200, 500, 'https://commons.wikimedia.org/wiki/Special:FilePath/Malasari%20gula%20aren.jpg?width=800', 'active', '2026-12-09 07:16:58'),
(11, 1, 1, 'Kemeja Katun Tenun Lengan Panjang', 'kemeja-katun-tenun-pria', 'Kemeja katun motif bintik tenun halus, potongan rapi dan adem untuk kerja maupun kasual.', 159000.00, 35, 500, 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=800&h=800&fit=crop&q=80', 'active', '2026-12-09 07:16:58'),
(12, 6, 1, 'Jaket Bomber Kanvas Lokal Bandung', 'jaket-bomber-kanvas-bandung', 'Jaket bomber warna terracotta bahan kanvas premium buatan konveksi lokal Bandung.', 239000.00, 22, 500, 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=800&h=800&fit=crop&q=80', 'active', '2026-12-09 07:16:58'),
(13, 3, 8, 'Tas Ransel Kanvas Laptop 15 Inch', 'tas-ransel-kanvas-bandung', 'Tas ransel harian bahan kanvas water-repellent dengan slot laptop empuk.', 175000.00, 28, 500, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=800&h=800&fit=crop&q=80', 'active', '2026-12-09 07:16:58'),
(14, 3, 8, 'Jam Tangan Minimalis Strap Lokal', 'jam-tangan-minimalis-lokal', 'Jam tangan kasual desain minimalis tahan percikan air, cocok untuk pria dan wanita.', 215000.00, 19, 500, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800&h=800&fit=crop&q=80', 'active', '2026-12-09 07:16:58'),
(15, 7, 5, 'Set Piring Keramik Artisan 4 Pcs', 'set-piring-keramik-artisan', 'Set 4 piring keramik handmade warna biru laut lembut untuk meja makan modern.', 198000.00, 18, 500, 'https://images.unsplash.com/photo-1578749556568-bc2c40e68b61?w=800&h=800&fit=crop&q=80', 'active', '2026-12-09 07:16:58'),
(16, 7, 6, 'Paket Skincare Herbal Alami Nusantara', 'paket-skincare-herbal-alami', 'Perawatan wajah ekstrak bahan alami lokal untuk melembapkan dan mencerahkan kulit.', 145000.00, 45, 500, 'https://images.unsplash.com/photo-1556228578-0d85b1a4d571?w=800&h=800&fit=crop&q=80', 'active', '2026-12-09 07:16:58'),
(17, 8, 6, 'Serum Minyak Esensial & Charcoal Set', 'serum-minyak-esensial-organik', 'Paket minyak esensial organik dan masker charcoal aktif untuk perawatan kulit sehat.', 135000.00, 34, 500, 'https://images.unsplash.com/photo-1611930022073-b7a4ba5fcccd?w=800&h=800&fit=crop&q=80', 'active', '2026-12-09 07:16:58'),
(18, 10, 7, 'Beras Organik Putih Pandan Wangi 2 kg', 'beras-organik-pandan-wangi-2kg', 'Beras organik bebas pestisida hasil panen petani lokal, pulen dan harum alami.', 54000.00, 90, 500, 'https://commons.wikimedia.org/wiki/Special:FilePath/Beras%20organik%20putih.jpg?width=800', 'active', '2026-12-09 07:16:58'),
(19, 3, 9, 'Mainan Balok Susun Edukasi 120 Pcs', 'mainan-balok-edukasi-anak', 'Set balok susun warna-warni aman untuk melatih kreativitas dan motorik anak.', 79000.00, 60, 500, 'https://images.unsplash.com/photo-1587654780291-39c9404d746b?w=800&h=800&fit=crop&q=80', 'active', '2026-12-09 07:16:58'),
(20, 6, 10, 'Sepatu Lari Running Sport Merah', 'sepatu-lari-running-sport', 'Sepatu olahraga ringan dengan mesh breathable dan sol empuk untuk lari & gym.', 289000.00, 26, 500, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=800&h=800&fit=crop&q=80', 'active', '2026-12-09 07:16:58'),
(21, 11, 2, 'Keripik Pisang MANTAPU ASLI JOGJA', 'keripik-pisang-mantapu-asli-jogja', 'KERIPIK PISANG MANTAPU – Sekali Kriuk, Langsung Mantap Jiwa! 🍌✨\r\nLagi cari teman nugas, kerja, atau maraton drakor? Keripik Pisang Mantapu jawabannya! Dibuat dari pisang pilihan terbaik yang diiris tipis dan diolah secara higienis, menghasilkan tekstur super renyah yang bikin nggak bisa berhenti ngunyah.\r\nKenapa Harus Coba Keripik Pisang Mantapu?\r\n✅ 100% Pisang Pilihan: Dipetik langsung dari petani lokal untuk kualitas rasa terbaik.\r\n✅ Super Renyah & Nggak Keras: Digoreng dengan teknik khusus sehingga teksturnya renyah dan ringan di mulut.\r\n✅ Bumbu Melimpah: Taburan bumbunya pas, nggak pelit, dan meresap di setiap kepingan.\r\n✅ Tanpa Pengawet Buatan: Aman dikonsumsi sehari-hari oleh anak-anak maupun dewasa.\r\n✅ Produk UMKM Lokal: Dengan membeli produk ini, kamu ikut mendukung pertumbuhan UMKM Indonesia!\r\nVarian Rasa:\r\n• Original Gurih\r\n• Cokelat Lumer\r\n• Balado Pedas Manis\r\n• Keju Asin\r\n(Sesuaikan atau hapus varian yang tidak tersedia)\r\nDetail Produk:\r\n• Berat Bersih (Netto): [Isi berat, misal: 100 gr / 250 gr]\r\n• Kemasan: Standing Pouch Ziplock (Bisa ditutup kembali agar tetap renyah)\r\n• Masa Simpan: [Isi masa simpan, misal: 3 bulan] di suhu ruang\r\nCatatan Pengiriman:\r\n• Harga sudah termasuk packing standar menggunakan bubble wrap / kardus agar keripik tidak mudah hancur.\r\n• Untuk pengiriman luar kota, disarankan menambah Extra Bubble Wrap di etalase toko kami.\r\n• Wajib sertakan video unboxing dari awal paket dibuka jika ingin mengajukan komplain.\r\nYuk, checkout sekarang sebelum kehabisan! 🛒🔥', 50000.00, 20, 300, 'prod_3_1796800743_8d1205.jpg', 'active', '2026-12-09 07:19:03');

-- --------------------------------------------------------

--
-- Table structure for table `product_reports`
--

CREATE TABLE `product_reports` (
  `id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `reason` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('pending','reviewed','resolved') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_reports`
--

INSERT INTO `product_reports` (`id`, `product_id`, `user_id`, `reason`, `description`, `status`, `created_at`) VALUES
(1, 6, 3, 'Deskripsi tidak sesuai', 'Ukuran sepatu yang diterima berbeda dengan deskripsi.', 'pending', '2026-12-09 07:16:58');

-- --------------------------------------------------------

--
-- Table structure for table `promos`
--

CREATE TABLE `promos` (
  `id` int(10) UNSIGNED NOT NULL,
  `code` varchar(30) NOT NULL,
  `title` varchar(150) NOT NULL,
  `discount_percent` int(11) NOT NULL DEFAULT 0,
  `min_purchase` decimal(12,2) NOT NULL DEFAULT 0.00,
  `valid_until` date DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `promos`
--

INSERT INTO `promos` (`id`, `code`, `title`, `discount_percent`, `min_purchase`, `valid_until`, `is_active`, `created_at`) VALUES
(1, 'UMKM10', 'Diskon 10% Pembelian Pertama', 10, 50000.00, '2027-12-31', 1, '2026-12-09 07:16:58'),
(2, 'RAKYAT20', 'Event Harbolnas UMKM 20%', 20, 200000.00, '2027-12-31', 1, '2026-12-09 07:16:58');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL DEFAULT 5,
  `comment` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `product_id`, `user_id`, `rating`, `comment`, `created_at`) VALUES
(1, 1, 3, 5, 'Goresan cantingnya sangat rapi, kain katunnya adem dipakai seharian. Pengemasan dari Pekalongan aman.', '2026-12-09 07:16:58'),
(2, 2, 3, 5, 'Aroma kopi Gayo langsung semerbak saat kemasan dibuka, body tebal dan nyaman di lambung.', '2026-12-09 07:16:58'),
(3, 3, 3, 5, 'Anyaman rotannya halus dan kokoh, bagian dalamnya berlapis kain tradisional yang rapi.', '2026-12-09 07:16:58'),
(4, 4, 3, 5, 'Irisan tempenya tipis, renyah, tidak berminyak, dan bumbu rempah daun jeruknya terasa pas.', '2026-12-09 07:16:58'),
(5, 5, 3, 5, 'Suwiran ikan roanya melimpah, rasa pedas gurih asapnya autentik khas Manado.', '2026-12-09 07:16:58'),
(6, 6, 3, 5, 'Kulit sapi asli Garut lentur dan nyaman dipakai jalan seharian, jahitan sol sangat kuat.', '2026-12-09 07:16:58'),
(7, 7, 3, 5, 'Vas gerabah Kasongan tebal dan warnanya estetik, dikemas ekstra aman sampai tujuan.', '2026-12-09 07:16:58'),
(8, 8, 3, 5, 'Madu hutan murni asli, manis segar alami dan botol kaca dikemas rapi anti pecah.', '2026-12-09 07:16:58'),
(9, 9, 3, 5, 'Tenun ikat Sumba asli ATBM, benangnya padat dengan warna alam yang sangat berkelas.', '2026-12-09 07:16:58'),
(10, 10, 3, 5, 'Harum nira arennya kuat dan bersih tanpa ampas, cocok sekali untuk kopi susu gula aren.', '2026-12-09 07:16:58');

-- --------------------------------------------------------

--
-- Table structure for table `seller_withdrawals`
--

CREATE TABLE `seller_withdrawals` (
  `id` int(10) UNSIGNED NOT NULL,
  `store_id` int(10) UNSIGNED NOT NULL,
  `type` enum('withdraw','adjustment','income') NOT NULL DEFAULT 'withdraw',
  `amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `bank_info` varchar(200) DEFAULT NULL,
  `note` varchar(255) DEFAULT NULL,
  `status` enum('completed','pending') NOT NULL DEFAULT 'completed',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES
(1, 'site_name', 'SIRakyat Marketplace', '2026-12-09 07:16:58'),
(2, 'contact_email', 'support@sirakyat.test', '2026-12-09 07:16:58'),
(3, 'currency', 'IDR', '2026-12-09 07:16:58');

-- --------------------------------------------------------

--
-- Table structure for table `stores`
--

CREATE TABLE `stores` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `store_name` varchar(150) NOT NULL,
  `slug` varchar(170) NOT NULL,
  `description` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `seller_type` enum('individu','badan_usaha') NOT NULL DEFAULT 'individu',
  `ktp_nik` varchar(32) DEFAULT NULL,
  `ktp_name` varchar(120) DEFAULT NULL,
  `ktp_photo` varchar(255) DEFAULT NULL,
  `selfie_photo` varchar(255) DEFAULT NULL,
  `nib_number` varchar(50) DEFAULT NULL,
  `pickup_address` text DEFAULT NULL,
  `contact_email` varchar(150) DEFAULT NULL,
  `contact_phone` varchar(25) DEFAULT NULL,
  `shipping_couriers` varchar(255) DEFAULT 'Reguler,Hemat',
  `shipping_insurance` tinyint(1) NOT NULL DEFAULT 1,
  `balance` decimal(14,2) NOT NULL DEFAULT 0.00,
  `bank_name` varchar(60) DEFAULT NULL,
  `bank_account_number` varchar(50) DEFAULT NULL,
  `bank_account_holder` varchar(120) DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stores`
--

INSERT INTO `stores` (`id`, `user_id`, `store_name`, `slug`, `description`, `logo`, `city`, `seller_type`, `ktp_nik`, `ktp_name`, `ktp_photo`, `selfie_photo`, `nib_number`, `pickup_address`, `contact_email`, `contact_phone`, `shipping_couriers`, `shipping_insurance`, `balance`, `bank_name`, `bank_account_number`, `bank_account_holder`, `status`, `created_at`) VALUES
(1, 2, 'Batik Pekalongan Asri', 'batik-pekalongan-asri', 'Pengrajin batik tulis asli Pekalongan.', NULL, 'Pekalongan', 'individu', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Reguler,Hemat', 1, 0.00, NULL, NULL, NULL, 'approved', '2026-12-09 07:16:58'),
(2, 2, 'Kopi Gayo Nusantara', 'kopi-gayo-nusantara', 'Petani kopi dataran tinggi Gayo.', NULL, 'Aceh Tengah', 'individu', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Reguler,Hemat', 1, 0.00, NULL, NULL, NULL, 'approved', '2026-12-09 07:16:58'),
(3, 2, 'Rotan Cirebon Craft', 'rotan-cirebon-craft', 'Kerajinan anyaman rotan Cirebon.', NULL, 'Cirebon', 'individu', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Reguler,Hemat', 1, 0.00, NULL, NULL, NULL, 'approved', '2026-12-09 07:16:58'),
(4, 2, 'Tempe Malang Renyah', 'tempe-malang-renyah', 'Camilan keripik tempe khas Malang.', NULL, 'Malang', 'individu', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Reguler,Hemat', 1, 0.00, NULL, NULL, NULL, 'approved', '2026-12-09 07:16:58'),
(5, 2, 'Sambal Manado Roa', 'sambal-manado-roa', 'Sambal roa asli Manado.', NULL, 'Manado', 'individu', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Reguler,Hemat', 1, 0.00, NULL, NULL, NULL, 'approved', '2026-12-09 07:16:58'),
(6, 2, 'Garut Leather', 'garut-leather', 'Sepatu kulit asli pengrajin Garut.', NULL, 'Garut', 'individu', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Reguler,Hemat', 1, 0.00, NULL, NULL, NULL, 'approved', '2026-12-09 07:16:58'),
(7, 2, 'Kasongan Gerabah Art', 'kasongan-gerabah-art', 'Pengrajin vas & keramik gerabah Kasongan.', NULL, 'Bantul', 'individu', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Reguler,Hemat', 1, 0.00, NULL, NULL, NULL, 'approved', '2026-12-09 07:16:58'),
(8, 2, 'Madu Sumbawa Hutan', 'madu-sumbawa-hutan', 'Madu hutan murni Sumbawa.', NULL, 'Sumbawa', 'individu', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Reguler,Hemat', 1, 0.00, NULL, NULL, NULL, 'approved', '2026-12-09 07:16:58'),
(9, 2, 'Tenun Sumba Timur', 'tenun-sumba-timur', 'Kain tenun ikat tradisional Sumba.', NULL, 'Sumba Timur', 'individu', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Reguler,Hemat', 1, 0.00, NULL, NULL, NULL, 'approved', '2026-12-09 07:16:58'),
(10, 2, 'Gula Aren Banyumas', 'gula-aren-banyumas', 'Gula aren cetak tradisional.', NULL, 'Banyumas', 'individu', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Reguler,Hemat', 1, 0.00, NULL, NULL, NULL, 'approved', '2026-12-09 07:16:58'),
(11, 3, 'Toko BERKAH BUDI JAYA', 'toko-berkah-budi-jaya', 'Toko UMKM resmi Toko BERKAH BUDI JAYA dari Jakarta.', 'logo_3_1796800743_49a1b8.jpg', 'Jakarta', 'individu', '317503150490001', 'Budi Pembeli', 'ktp_3_1796800743_d468bb.png', 'selfie_3_1796800743_213ebf.png', NULL, 'Jl. Merdeka No. 5, Jakarta Utara', 'buyer@umkm.test', '081200000003', 'Reguler,Hemat', 1, 0.00, NULL, NULL, NULL, 'approved', '2026-12-09 07:19:03');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `role` enum('admin','seller','buyer') NOT NULL DEFAULT 'buyer',
  `status` enum('active','suspended') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `address`, `avatar`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Admin SIRakyat', 'admin@umkm.test', '$2y$10$RnkajsD4ywHoHc9JlHHS0e5ZAkvluZvwQexcpEMyspfqyQ6FKYc0i', '081200000001', 'Jakarta', NULL, 'admin', 'active', '2026-12-09 07:16:58', '2026-12-09 07:16:58'),
(2, 'Siti Penjual', 'seller@umkm.test', '$2y$10$RnkajsD4ywHoHc9JlHHS0e5ZAkvluZvwQexcpEMyspfqyQ6FKYc0i', '081200000002', 'Jl. Malioboro No. 10, Yogyakarta', NULL, 'seller', 'active', '2026-12-09 07:16:58', '2026-12-09 07:16:58'),
(3, 'Budi Pembeli', 'buyer@umkm.test', '$2y$10$RnkajsD4ywHoHc9JlHHS0e5ZAkvluZvwQexcpEMyspfqyQ6FKYc0i', '081200000003', 'Jl. Merdeka No. 5, Bandung', NULL, 'seller', 'active', '2026-12-09 07:16:58', '2026-12-09 07:19:03');

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

CREATE TABLE `wishlists` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlists`
--

INSERT INTO `wishlists` (`id`, `user_id`, `product_id`, `created_at`) VALUES
(1, 3, 2, '2026-12-09 07:16:58');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_al_user` (`user_id`),
  ADD KEY `idx_al_action` (`action`);

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_banners_active` (`is_active`,`position`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_carts_user` (`user_id`),
  ADD KEY `idx_carts_product` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_code` (`order_code`),
  ADD KEY `idx_orders_user` (`user_id`),
  ADD KEY `idx_orders_status` (`status`),
  ADD KEY `idx_orders_promo` (`promo_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_oi_order` (`order_id`),
  ADD KEY `idx_oi_product` (`product_id`),
  ADD KEY `idx_oi_store` (`store_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_products_store` (`store_id`),
  ADD KEY `idx_products_category` (`category_id`),
  ADD KEY `idx_products_status` (`status`);

--
-- Indexes for table `product_reports`
--
ALTER TABLE `product_reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pr_product` (`product_id`),
  ADD KEY `idx_pr_user` (`user_id`),
  ADD KEY `idx_pr_status` (`status`);

--
-- Indexes for table `promos`
--
ALTER TABLE `promos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_reviews_product` (`product_id`),
  ADD KEY `idx_reviews_user` (`user_id`);

--
-- Indexes for table `seller_withdrawals`
--
ALTER TABLE `seller_withdrawals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_sw_store` (`store_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `stores`
--
ALTER TABLE `stores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_stores_user` (`user_id`),
  ADD KEY `idx_stores_status` (`status`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_users_role` (`role`),
  ADD KEY `idx_users_status` (`status`);

--
-- Indexes for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_wishlist` (`user_id`,`product_id`),
  ADD KEY `idx_wishlists_product` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `product_reports`
--
ALTER TABLE `product_reports`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `promos`
--
ALTER TABLE `promos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `seller_withdrawals`
--
ALTER TABLE `seller_withdrawals`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `stores`
--
ALTER TABLE `stores`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `fk_al_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `fk_carts_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_carts_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_promo` FOREIGN KEY (`promo_id`) REFERENCES `promos` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_oi_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_oi_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_oi_store` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_products_store` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_reports`
--
ALTER TABLE `product_reports`
  ADD CONSTRAINT `fk_pr_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pr_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `fk_reviews_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `seller_withdrawals`
--
ALTER TABLE `seller_withdrawals`
  ADD CONSTRAINT `fk_sw_store` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stores`
--
ALTER TABLE `stores`
  ADD CONSTRAINT `fk_stores_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD CONSTRAINT `fk_wishlists_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_wishlists_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Table structure for table `user_addresses` (Buku Alamat Pembeli di Checkout)
--
CREATE TABLE IF NOT EXISTS `user_addresses` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(10) UNSIGNED NOT NULL,
  `label` varchar(40) NOT NULL DEFAULT 'Rumah',
  `recipient_name` varchar(120) NOT NULL,
  `phone` varchar(30) NOT NULL DEFAULT '',
  `address` text NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_ua_user` (`user_id`),
  CONSTRAINT `fk_ua_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
