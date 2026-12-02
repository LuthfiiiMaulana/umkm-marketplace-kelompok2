-- =====================================================================
-- UMKM Marketplace - Kelompok 2
-- Skema database + data dummy awal (branch: feat-backend-core)
-- =====================================================================
CREATE DATABASE IF NOT EXISTS umkm_marketplace CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE umkm_marketplace;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS wishlists, settings, audit_logs, product_reports, promos, banners,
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

INSERT INTO stores (id, user_id, store_name, slug, description, logo, city, status) VALUES
(1, 2, 'Nusantara Craft', 'nusantara-craft', 'UMKM kuliner dan kerajinan khas Nusantara.', NULL, 'Yogyakarta', 'approved');

INSERT INTO categories (id, name, slug, icon) VALUES
(1, 'Kuliner',    'kuliner',    'utensils'),
(2, 'Kerajinan',  'kerajinan',  'palette'),
(3, 'Fashion',    'fashion',    'shirt'),
(4, 'Agribisnis', 'agribisnis', 'leaf');

INSERT INTO products (id, store_id, category_id, name, slug, description, price, stock, image, status) VALUES
(1, 1, 1, 'Kopi Gayo Arabika 250 g',            'kopi-gayo-arabika-250g',       'Kopi arabika pilihan dari dataran tinggi Gayo.', 62000.00, 50, NULL, 'active'),
(2, 1, 2, 'Vas Gerabah Kasongan',               'vas-gerabah-kasongan',         'Vas gerabah buatan tangan pengrajin Kasongan.',  95000.00, 20, NULL, 'active'),
(3, 1, 3, 'Batik Tulis Pekalongan Motif Parang','batik-tulis-pekalongan-parang','Batik tulis asli motif parang.',                185000.00, 15, NULL, 'active'),
(4, 1, 4, 'Madu Hutan Asli 500 ml',             'madu-hutan-asli-500ml',        'Madu hutan murni tanpa campuran.',               88000.00, 30, NULL, 'active');

INSERT INTO banners (title, image, link_url, position, is_active) VALUES
('Belanja karya rakyat, langsung dari pengrajinnya', NULL, '/', 'hero', 1),
('Buka toko gratis - daftar dalam 5 menit', NULL, '/auth/register', 'middle', 1);

INSERT INTO promos (code, title, discount_percent, min_purchase, valid_until, is_active) VALUES
('UMKM10',   'Diskon 10% Pembelian Pertama', 10, 50000.00,  '2027-12-31', 1),
('RAKYAT20', 'Event Harbolnas UMKM 20%',     20, 200000.00, '2027-12-31', 1);

INSERT INTO wishlists (user_id, product_id) VALUES
(3, 1); -- buyer memfavoritkan Kopi Gayo

INSERT INTO product_reports (product_id, user_id, reason, description, status) VALUES
(2, 3, 'Deskripsi tidak sesuai', 'Ukuran vas yang diterima berbeda dengan deskripsi.', 'pending');

INSERT INTO audit_logs (user_id, action, description) VALUES
(1, 'login',          'User Admin SIRakyat (admin) berhasil login.'),
(1, 'store_approved', 'Toko Nusantara Craft disetujui oleh admin.');

INSERT INTO settings (setting_key, setting_value) VALUES
('site_name',     'SIRakyat Marketplace'),
('contact_email', 'support@sirakyat.test'),
('currency',      'IDR');
