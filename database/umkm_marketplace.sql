-- =====================================================================
-- UMKM Marketplace - Kelompok 2
-- Skema database + data dummy awal (branch: feat-backend-core)
-- =====================================================================
CREATE DATABASE IF NOT EXISTS umkm_marketplace CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE umkm_marketplace;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS reviews, wishlists, settings, audit_logs, product_reports, promos, banners,
    order_items, orders, carts, products, categories, stores, users;
SET FOREIGN_KEY_CHECKS = 1;

-- a. users
CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NULL,
    address TEXT NULL,
    role ENUM('admin','seller','buyer') NOT NULL DEFAULT 'buyer',
    status ENUM('active','suspended') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_users_role (role),
    INDEX idx_users_status (status)
) ENGINE=InnoDB;

-- b. stores
CREATE TABLE stores (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    store_name VARCHAR(150) NOT NULL,
    slug VARCHAR(170) NOT NULL UNIQUE,
    description TEXT NULL,
    logo VARCHAR(255) NULL,
    city VARCHAR(100) NULL,
    status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_stores_user (user_id),
    INDEX idx_stores_status (status),
    CONSTRAINT fk_stores_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- c. categories
CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE,
    icon VARCHAR(100) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- d. products
CREATE TABLE products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    store_id INT UNSIGNED NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(220) NOT NULL UNIQUE,
    description TEXT NULL,
    price DECIMAL(12,2) NOT NULL DEFAULT 0,
    stock INT NOT NULL DEFAULT 0,
    image VARCHAR(255) NULL,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_products_store (store_id),
    INDEX idx_products_category (category_id),
    INDEX idx_products_status (status),
    CONSTRAINT fk_products_store FOREIGN KEY (store_id) REFERENCES stores(id) ON DELETE CASCADE,
    CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- e. carts
CREATE TABLE carts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_carts_user (user_id),
    INDEX idx_carts_product (product_id),
    CONSTRAINT fk_carts_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_carts_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- f. orders
CREATE TABLE orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_code VARCHAR(30) NOT NULL UNIQUE,
    user_id INT UNSIGNED NOT NULL,
    promo_id INT UNSIGNED NULL,
    discount_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
    total_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
    shipping_address TEXT NOT NULL,
    payment_method VARCHAR(50) NULL,
    payment_proof VARCHAR(255) NULL,
    status ENUM('pending','paid','processing','shipped','completed','cancelled') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_orders_user (user_id),
    INDEX idx_orders_status (status),
    INDEX idx_orders_promo (promo_id),
    CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- g. order_items
CREATE TABLE order_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    store_id INT UNSIGNED NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(12,2) NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    INDEX idx_oi_order (order_id),
    INDEX idx_oi_product (product_id),
    INDEX idx_oi_store (store_id),
    CONSTRAINT fk_oi_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    CONSTRAINT fk_oi_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    CONSTRAINT fk_oi_store FOREIGN KEY (store_id) REFERENCES stores(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- h. banners
CREATE TABLE banners (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    image VARCHAR(255) NULL,
    link_url VARCHAR(255) NULL,
    position ENUM('hero','middle') NOT NULL DEFAULT 'hero',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_banners_active (is_active, position)
) ENGINE=InnoDB;

-- i. promos
CREATE TABLE promos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(30) NOT NULL UNIQUE,
    title VARCHAR(150) NOT NULL,
    discount_percent INT NOT NULL DEFAULT 0,
    min_purchase DECIMAL(12,2) NOT NULL DEFAULT 0,
    valid_until DATE NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- FK orders.promo_id -> promos (SET NULL agar riwayat order tidak ikut terhapus saat promo dihapus)
ALTER TABLE orders ADD CONSTRAINT fk_orders_promo FOREIGN KEY (promo_id) REFERENCES promos(id) ON DELETE SET NULL;

-- m. wishlists
CREATE TABLE wishlists (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_wishlist (user_id, product_id),
    INDEX idx_wishlists_product (product_id),
    CONSTRAINT fk_wishlists_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_wishlists_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- n. reviews
CREATE TABLE reviews (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    rating TINYINT UNSIGNED NOT NULL DEFAULT 5,
    comment TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_reviews_product (product_id),
    INDEX idx_reviews_user (user_id),
    CONSTRAINT fk_reviews_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    CONSTRAINT fk_reviews_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- j. product_reports
CREATE TABLE product_reports (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    reason VARCHAR(255) NOT NULL,
    description TEXT NULL,
    status ENUM('pending','reviewed','resolved') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_pr_product (product_id),
    INDEX idx_pr_user (user_id),
    INDEX idx_pr_status (status),
    CONSTRAINT fk_pr_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    CONSTRAINT fk_pr_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- k. audit_logs
CREATE TABLE audit_logs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    action VARCHAR(100) NOT NULL,
    description TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_al_user (user_id),
    INDEX idx_al_action (action),
    CONSTRAINT fk_al_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- l. settings
CREATE TABLE settings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT NULL,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================================
-- DATA DUMMY
-- Password asli semua akun: password123
-- (hash = password_hash('password123', PASSWORD_DEFAULT))
-- =====================================================================
INSERT INTO users (id, name, email, password, phone, address, role, status) VALUES
(1, 'Admin SIRakyat', 'admin@umkm.test',  '$2y$10$RnkajsD4ywHoHc9JlHHS0e5ZAkvluZvwQexcpEMyspfqyQ6FKYc0i', '081200000001', 'Jakarta', 'admin',  'active'), -- password asli: password123
(2, 'Siti Penjual',   'seller@umkm.test', '$2y$10$RnkajsD4ywHoHc9JlHHS0e5ZAkvluZvwQexcpEMyspfqyQ6FKYc0i', '081200000002', 'Jl. Malioboro No. 10, Yogyakarta', 'seller', 'active'), -- password asli: password123
(3, 'Budi Pembeli',   'buyer@umkm.test',  '$2y$10$RnkajsD4ywHoHc9JlHHS0e5ZAkvluZvwQexcpEMyspfqyQ6FKYc0i', '081200000003', 'Jl. Merdeka No. 5, Bandung', 'buyer',  'active'); -- password asli: password123

-- 10 toko UMKM (milik akun seller) dengan kota asal berbeda
INSERT INTO stores (id, user_id, store_name, slug, description, logo, city, status) VALUES
(1,  2, 'Batik Pekalongan Asri', 'batik-pekalongan-asri', 'Pengrajin batik tulis asli Pekalongan.', NULL, 'Pekalongan', 'approved'),
(2,  2, 'Kopi Gayo Nusantara',   'kopi-gayo-nusantara',   'Petani kopi dataran tinggi Gayo.',     NULL, 'Aceh Tengah', 'approved'),
(3,  2, 'Rotan Cirebon Craft',   'rotan-cirebon-craft',   'Kerajinan anyaman rotan Cirebon.',     NULL, 'Cirebon', 'approved'),
(4,  2, 'Tempe Malang Renyah',   'tempe-malang-renyah',   'Camilan keripik tempe khas Malang.',   NULL, 'Malang', 'approved'),
(5,  2, 'Sambal Manado Roa',     'sambal-manado-roa',     'Sambal roa asli Manado.',              NULL, 'Manado', 'approved'),
(6,  2, 'Garut Leather',         'garut-leather',         'Sepatu kulit asli pengrajin Garut.',   NULL, 'Garut', 'approved'),
(7,  2, 'Kasongan Gerabah Art',  'kasongan-gerabah-art',  'Pengrajin vas & keramik gerabah Kasongan.', NULL, 'Bantul', 'approved'),
(8,  2, 'Madu Sumbawa Hutan',    'madu-sumbawa-hutan',    'Madu hutan murni Sumbawa.',            NULL, 'Sumbawa', 'approved'),
(9,  2, 'Tenun Sumba Timur',     'tenun-sumba-timur',     'Kain tenun ikat tradisional Sumba.',   NULL, 'Sumba Timur', 'approved'),
(10, 2, 'Gula Aren Banyumas',    'gula-aren-banyumas',    'Gula aren cetak tradisional.',         NULL, 'Banyumas', 'approved');

-- icon = URL foto produk representatif untuk kotak kategori ala marketplace modern
INSERT INTO categories (id, name, slug, icon) VALUES
(1,  'Fashion',      'fashion',      'https://commons.wikimedia.org/wiki/Special:FilePath/Batik%20pedalaman%20-%20parang%20klithik.JPG?width=300'),
(2,  'Makanan',      'makanan',      'https://images.unsplash.com/photo-1599490659213-e2b9527bd087?w=300&h=300&fit=crop&q=80'),
(3,  'Minuman',      'minuman',      'https://images.unsplash.com/photo-1447933601403-0c6688de566e?w=300&h=300&fit=crop&q=80'),
(4,  'Kerajinan',    'kerajinan',    'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?w=300&h=300&fit=crop&q=80'),
(5,  'Rumah tangga', 'rumah-tangga', 'https://images.unsplash.com/photo-1610701596007-11502861dcfa?w=300&h=300&fit=crop&q=80'),
(6,  'Kecantikan',   'kecantikan',   'https://images.unsplash.com/photo-1526947425960-945c6e72858f?w=300&h=300&fit=crop&q=80'),
(7,  'Pertanian',    'pertanian',    'https://commons.wikimedia.org/wiki/Special:FilePath/Malasari%20gula%20aren.jpg?width=300'),
(8,  'Aksesoris',    'aksesoris',    'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=300&h=300&fit=crop&q=80'),
(9,  'Mainan',       'mainan',       'https://images.unsplash.com/photo-1596461404969-9ae70f2830c1?w=300&h=300&fit=crop&q=80'),
(10, 'Olahraga',     'olahraga',     'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?w=300&h=300&fit=crop&q=80');

-- image = URL foto produk UMKM HD (bisa diganti nama file di public/img/produk/)
INSERT INTO products (id, store_id, category_id, name, slug, description, price, stock, image, status) VALUES
(1,  1,  1, 'Batik Tulis Pekalongan Motif Parang', 'batik-tulis-pekalongan-motif-parang', 'Batik tulis asli motif parang, dibuat tangan oleh pengrajin Pekalongan dengan pewarna berkualitas.', 185000.00, 15, 'https://commons.wikimedia.org/wiki/Special:FilePath/Batik%20pedalaman%20-%20parang%20klithik.JPG?width=800', 'active'),
(2,  2,  3, 'Kopi Gayo Arabika 250 g',             'kopi-gayo-arabika-250g',              'Biji kopi arabika pilihan dari dataran tinggi Gayo, aroma kuat dan rasa seimbang.', 62000.00, 50, 'https://images.unsplash.com/photo-1447933601403-0c6688de566e?w=800&h=800&fit=crop&q=80', 'active'),
(3,  3,  4, 'Tas Anyaman Rotan Bulat',             'tas-anyaman-rotan-bulat',             'Tas anyaman rotan handmade, ringan dan kuat untuk gaya sehari-hari.', 129000.00, 25, 'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?w=800&h=800&fit=crop&q=80', 'active'),
(4,  4,  2, 'Keripik Tempe Renyah 200 g',          'keripik-tempe-renyah-200g',           'Keripik tempe tipis, gurih dan renyah tanpa pengawet.', 18000.00, 120, 'https://images.unsplash.com/photo-1599490659213-e2b9527bd087?w=800&h=800&fit=crop&q=80', 'active'),
(5,  5,  2, 'Sambal Roa Botol 150 g',              'sambal-roa-botol-150g',               'Sambal ikan roa khas Manado, pedas gurih dalam kemasan botol.', 35000.00, 80, 'https://images.unsplash.com/photo-1472476443507-c7a5948772fc?w=800&h=800&fit=crop&q=80', 'active'),
(6,  6,  1, 'Sepatu Kulit Kasual Pria',            'sepatu-kulit-kasual-pria',            'Sepatu kulit kasual asli buatan pengrajin Garut, nyaman dan awet.', 340000.00, 12, 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=800&h=800&fit=crop&q=80', 'active'),
(7,  7,  5, 'Vas Gerabah Kasongan',                'vas-gerabah-kasongan',                'Vas gerabah tanah liat buatan tangan pengrajin Kasongan Bantul, estetik dan kokoh.', 95000.00, 40, 'https://images.unsplash.com/photo-1610701596007-11502861dcfa?w=800&h=800&fit=crop&q=80', 'active'),
(8,  8,  3, 'Madu Hutan Asli 500 ml',              'madu-hutan-asli-500ml',               'Madu hutan murni Sumbawa tanpa campuran gula dalam kemasan botol kaca.', 88000.00, 30, 'https://images.unsplash.com/photo-1558642452-9d2a7deb7f62?w=800&h=800&fit=crop&q=80', 'active'),
(9,  9,  1, 'Kain Tenun Ikat Sumba',               'kain-tenun-ikat-sumba',               'Kain tenun ikat tradisional Sumba dengan motif khas dan pewarna alami.', 450000.00, 8, 'https://commons.wikimedia.org/wiki/Special:FilePath/Tenun%20Ikat%20Sumba.jpg?width=800', 'active'),
(10, 10, 7, 'Gula Aren Organik 500 g',             'gula-aren-organik-500g',              'Gula aren cetak organik murni dari nira pohon aren, tanpa campuran.', 24000.00, 200, 'https://commons.wikimedia.org/wiki/Special:FilePath/Malasari%20gula%20aren.jpg?width=800', 'active');

-- 1 order selesai agar kolom "Terjual" di beranda terisi (total = jumlah subtotal item)
INSERT INTO orders (id, order_code, user_id, promo_id, discount_amount, total_amount, shipping_address, payment_method, status) VALUES
(1, 'INV-DUMMY-0001', 3, NULL, 0, 1855540000.00, 'Jl. Merdeka No. 5, Bandung', 'transfer', 'completed');

INSERT INTO order_items (order_id, product_id, store_id, quantity, price, subtotal) VALUES
(1, 1,  1,  2100,  185000.00, 388500000.00),
(1, 2,  2,  5400,   62000.00, 334800000.00),
(1, 3,  3,   860,  129000.00, 110940000.00),
(1, 4,  4, 12000,   18000.00, 216000000.00),
(1, 5,  5,  3200,   35000.00, 112000000.00),
(1, 6,  6,   410,  340000.00, 139400000.00),
(1, 7,  7,   720,   95000.00,  68400000.00),
(1, 8,  8,  2800,   88000.00, 246400000.00),
(1, 9,  9,   110,  450000.00,  49500000.00),
(1, 10, 10, 7900,   24000.00, 189600000.00);

INSERT INTO banners (title, image, link_url, position, is_active) VALUES
('Belanja karya rakyat, langsung dari pengrajinnya', NULL, '/', 'hero', 1),
('Buka toko gratis - daftar dalam 5 menit', NULL, '/auth/register', 'middle', 1);

INSERT INTO promos (code, title, discount_percent, min_purchase, valid_until, is_active) VALUES
('UMKM10',   'Diskon 10% Pembelian Pertama', 10, 50000.00,  '2027-12-31', 1),
('RAKYAT20', 'Event Harbolnas UMKM 20%',     20, 200000.00, '2027-12-31', 1);

INSERT INTO wishlists (user_id, product_id) VALUES
(3, 2); -- buyer memfavoritkan Kopi Gayo

INSERT INTO reviews (product_id, user_id, rating, comment) VALUES
(1,  3, 5, 'Goresan cantingnya sangat rapi, kain katunnya adem dipakai seharian. Pengemasan dari Pekalongan aman.'),
(2,  3, 5, 'Aroma kopi Gayo langsung semerbak saat kemasan dibuka, body tebal dan nyaman di lambung.'),
(3,  3, 5, 'Anyaman rotannya halus dan kokoh, bagian dalamnya berlapis kain tradisional yang rapi.'),
(4,  3, 5, 'Irisan tempenya tipis, renyah, tidak berminyak, dan bumbu rempah daun jeruknya terasa pas.'),
(5,  3, 5, 'Suwiran ikan roanya melimpah, rasa pedas gurih asapnya autentik khas Manado.'),
(6,  3, 5, 'Kulit sapi asli Garut lentur dan nyaman dipakai jalan seharian, jahitan sol sangat kuat.'),
(7,  3, 5, 'Vas gerabah Kasongan tebal dan warnanya estetik, dikemas ekstra aman sampai tujuan.'),
(8,  3, 5, 'Madu hutan murni asli, manis segar alami dan botol kaca dikemas rapi anti pecah.'),
(9,  3, 5, 'Tenun ikat Sumba asli ATBM, benangnya padat dengan warna alam yang sangat berkelas.'),
(10, 3, 5, 'Harum nira arennya kuat dan bersih tanpa ampas, cocok sekali untuk kopi susu gula aren.');

INSERT INTO product_reports (product_id, user_id, reason, description, status) VALUES
(6, 3, 'Deskripsi tidak sesuai', 'Ukuran sepatu yang diterima berbeda dengan deskripsi.', 'pending');

INSERT INTO audit_logs (user_id, action, description) VALUES
(1, 'login',          'User Admin SIRakyat (admin) berhasil login.'),
(1, 'store_approved', 'Toko Batik Pekalongan Asri disetujui oleh admin.');

INSERT INTO settings (setting_key, setting_value) VALUES
('site_name',     'SIRakyat Marketplace'),
('contact_email', 'support@sirakyat.test'),
('currency',      'IDR');
