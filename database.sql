-- ============================================================
--  قاعدة بيانات الكافيه  |  Database Coffee Corner
--  طريقة الاستيراد: phpMyAdmin > Import  (أو HeidiSQL > Run SQL file)
-- ============================================================

-- ملاحظة: أنشئ قاعدة البيانات من لوحة الاستضافة/phpMyAdmin أولاً ثم استورد هذا الملف داخلها
-- (الاسم يجب أن يطابق dbname في config.php أو config.local.php)

SET NAMES utf8mb4;

-- حذف الجداول القديمة بالترتيب الصحيح (بسبب المفاتيح الأجنبية)
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;

-- ---------------- جدول المستخدمين ----------------
CREATE TABLE `users` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,                  -- رقم المستخدم
  `name`       VARCHAR(100) NOT NULL,                                 -- الاسم
  `email`      VARCHAR(150) NOT NULL,                                 -- البريد (فريد)
  `phone`      VARCHAR(30)  DEFAULT NULL,                             -- الهاتف
  `password`   VARCHAR(255) NOT NULL,                                 -- كلمة السر (مشفّرة بـ password_hash)
  `role`       ENUM('customer','admin') NOT NULL DEFAULT 'customer',  -- الدور: عميل أو مدير
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,          -- تاريخ التسجيل
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`)                               -- منع تكرار البريد
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------- جدول الأقسام ----------------
CREATE TABLE `categories` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,                  -- رقم القسم
  `name`       VARCHAR(80) NOT NULL,                                  -- اسم القسم
  `icon`       VARCHAR(40) NOT NULL DEFAULT 'bi-cup-hot',             -- اسم أيقونة Bootstrap Icons
  `sort_order` INT NOT NULL DEFAULT 0,                                -- ترتيب الظهور
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------- جدول المنتجات ----------------
CREATE TABLE `products` (
  `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,                -- رقم المنتج
  `category_id`  INT UNSIGNED DEFAULT NULL,                           -- القسم التابع له
  `name`         VARCHAR(120) NOT NULL,                               -- الاسم
  `description`  TEXT,                                                -- الوصف
  `price`        DECIMAL(10,0) NOT NULL,                              -- السعر بالروبية (بدون كسور)
  `image`        VARCHAR(100) NOT NULL DEFAULT '',                    -- اسم ملف الصورة (فارغ = بدون صورة)
  `is_featured`  TINYINT(1) NOT NULL DEFAULT 0,                       -- 1 = منتج مميز
  `is_available` TINYINT(1) NOT NULL DEFAULT 1,                       -- 1 = متوفر
  `created_at`   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_products_category` (`category_id`),
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`)
    REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------- جدول الطلبات ----------------
CREATE TABLE `orders` (
  `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,                                      -- رقم الطلب
  `user_id`       INT UNSIGNED DEFAULT NULL,                                                 -- صاحب الطلب (قد يكون زائراً)
  `customer_name` VARCHAR(100) NOT NULL,                                                     -- اسم العميل
  `phone`         VARCHAR(30)  NOT NULL,                                                     -- هاتفه
  `order_type`    ENUM('delivery','pickup','dine_in') NOT NULL DEFAULT 'pickup',             -- نوع الاستلام
  `address`       VARCHAR(255) NOT NULL DEFAULT '',                                          -- عنوان التوصيل
  `notes`         VARCHAR(500) NOT NULL DEFAULT '',                                          -- ملاحظات
  `subtotal`      DECIMAL(10,0) NOT NULL DEFAULT 0,                                          -- المجموع قبل التوصيل
  `delivery_fee`  DECIMAL(10,0) NOT NULL DEFAULT 0,                                          -- رسوم التوصيل
  `total`         DECIMAL(10,0) NOT NULL DEFAULT 0,                                          -- الإجمالي
  `status`        ENUM('pending','preparing','ready','completed','cancelled') NOT NULL DEFAULT 'pending', -- الحالة
  `created_at`    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,                              -- وقت الطلب
  PRIMARY KEY (`id`),
  KEY `idx_orders_user` (`user_id`),
  KEY `idx_orders_status` (`status`),
  CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`)
    REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------- جدول عناصر الطلب ----------------
CREATE TABLE `order_items` (
  `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id`     INT UNSIGNED NOT NULL,                 -- الطلب التابع له
  `product_id`   INT UNSIGNED DEFAULT NULL,             -- المنتج
  `product_name` VARCHAR(120) NOT NULL,                 -- نحفظ الاسم وقت الطلب
  `price`        DECIMAL(10,0) NOT NULL,                -- نحفظ السعر وقت الطلب
  `quantity`     INT UNSIGNED NOT NULL,                 -- الكمية
  PRIMARY KEY (`id`),
  KEY `idx_items_order` (`order_id`),
  CONSTRAINT `fk_items_order` FOREIGN KEY (`order_id`)
    REFERENCES `orders` (`id`) ON DELETE CASCADE        -- حذف الطلب يحذف عناصره تلقائياً
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  بيانات تجريبية (يمكن تعديلها أو حذفها من لوحة التحكم)
-- ============================================================

-- مدير النظام:  admin@coffeecorner.id  /  admin123
-- عميل تجريبي:  pelanggan@coffeecorner.id  /  123456
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`) VALUES
(1, 'Admin Coffee Corner',    'admin@coffeecorner.id',     '081200000001', '$2y$10$mZPHxIP7f2jRpk2bQAvG.enZImipwYJcgW8Qh.894bMuS5/EO.q5q', 'admin'),
(2, 'Pelanggan Uji', 'pelanggan@coffeecorner.id', '081200000002', '$2y$10$Tvs9wyj/81M14rIYvYPPkuAuHx2OsLneGF/hHBuD4FYSViOB5OaSG', 'customer');

-- الأقسام (الأيقونات من Bootstrap Icons)
INSERT INTO `categories` (`id`, `name`, `icon`, `sort_order`) VALUES
(1, 'Kopi Panas',     'bi-cup-hot',   1),
(2, 'Kopi Dingin',    'bi-snow2',     2),
(3, 'Minuman Segar',  'bi-cup-straw', 3),
(4, 'Dessert',        'bi-cake2',     4),
(5, 'Roti & Kue',     'bi-basket2',   5),
(6, 'Makanan Ringan', 'bi-egg-fried', 6);

-- المنتجات (الأسعار بالروبية)
INSERT INTO `products` (`id`, `category_id`, `name`, `description`, `price`, `is_featured`, `is_available`) VALUES
(1,  1, 'Espresso',            'Satu shot espresso pekat dari biji kopi pilihan dengan crema keemasan.', 18000, 0, 1),
(2,  1, 'Cappuccino',          'Espresso dengan susu steam dan busa lembut, ditaburi bubuk kakao.',      28000, 1, 1),
(3,  1, 'Caffe Latte',         'Kopi lembut dengan susu steam dan lapisan busa tipis.',                  30000, 1, 1),
(4,  1, 'Mocha',               'Perpaduan espresso, cokelat hitam, dan susu dengan whipped cream.',      32000, 0, 1),
(5,  1, 'Kopi Tubruk',         'Kopi khas Nusantara, diseduh langsung dengan gula aren.',                15000, 1, 1),
(6,  1, 'Kopi Tarik',          'Kopi susu yang ditarik hingga berbusa, hangat dan manis.',               22000, 0, 1),
(7,  2, 'Es Kopi Susu Aren',   'Kopi susu dingin dengan gula aren yang segar dan manis alami.',          25000, 1, 1),
(8,  2, 'Iced Latte',          'Latte dingin dengan es batu, bisa ditambah karamel atau vanila.',        30000, 1, 1),
(9,  2, 'Iced Mocha',          'Mocha dingin dengan cokelat pekat dan krim.',                            33000, 0, 1),
(10, 2, 'Cold Brew',           'Kopi diseduh dingin selama 18 jam, halus dan rendah asam.',              32000, 1, 1),
(11, 2, 'Frappe Karamel',      'Minuman es blender karamel dan kopi dengan whipped cream.',              36000, 0, 1),
(12, 3, 'Lemon Mint',          'Perasan lemon segar dengan daun mint dan es serut.',                     20000, 0, 1),
(13, 3, 'Smoothie Stroberi',   'Stroberi segar dengan yogurt dan madu.',                                 27000, 0, 1),
(14, 3, 'Jus Jeruk Segar',     'Jeruk peras segar setiap pesanan.',                                      22000, 0, 1),
(15, 3, 'Es Teh Leci',         'Teh hitam dingin dengan aroma leci alami.',                              18000, 0, 1),
(16, 4, 'Cheesecake Berry',    'Cheesecake lembut dengan saus buah beri segar.',                         38000, 1, 1),
(17, 4, 'Brownies Cokelat',    'Brownies cokelat hangat dengan kacang dan es krim.',                     32000, 1, 1),
(18, 4, 'Tiramisu',            'Dessert Italia klasik dengan kopi dan mascarpone.',                      36000, 0, 1),
(19, 4, 'Pisang Goreng Keju', 'Pisang goreng renyah dengan keju dan susu kental manis.',                 20000, 0, 1),
(20, 5, 'Croissant Butter',    'Croissant Prancis renyah yang dipanggang segar setiap pagi.',            22000, 0, 1),
(21, 5, 'Muffin Cokelat',      'Muffin lembut dengan potongan cokelat Belgia.',                          20000, 0, 1),
(22, 5, 'Roti Bakar Srikaya',  'Roti bakar dengan selai srikaya dan mentega.',                           18000, 0, 1),
(23, 6, 'Club Sandwich',       'Ayam panggang, keju, selada, dan tomat di roti panggang.',               42000, 0, 1),
(24, 6, 'Nasi Goreng Spesial',    'Nasi goreng spesial dengan telur mata sapi dan kerupuk.',                35000, 0, 1),
(25, 6, 'Kentang Goreng',      'Kentang goreng renyah dengan saus sambal dan mayones.',                  22000, 0, 1);

-- ---------------- طلبات تجريبية لتظهر في لوحة التحكم ----------------
INSERT INTO `orders` (`id`, `user_id`, `customer_name`, `phone`, `order_type`, `address`, `notes`, `subtotal`, `delivery_fee`, `total`, `status`, `created_at`) VALUES
(1,  NULL, 'Rina Marlina',  '081311110001', 'pickup',   '', '',               72000, 0,    72000,  'completed', DATE_SUB(NOW(), INTERVAL 6 DAY)),
(2,  NULL, 'Doni Saputra',  '081311110002', 'delivery', 'Jl. Melati No. 5, Malang', '', 62000, 8000, 70000, 'completed', DATE_SUB(NOW(), INTERVAL 6 DAY)),
(3,  2,    'Salsa Putri',   '081311110003', 'pickup',   '', 'Kurangi gula',   94000, 0,    94000,  'completed', DATE_SUB(NOW(), INTERVAL 5 DAY)),
(4,  NULL, 'Agus Hartono',  '081311110004', 'dine_in',  '', '',               65000, 0,    65000,  'completed', DATE_SUB(NOW(), INTERVAL 4 DAY)),
(5,  NULL, 'Maya Anggraini','081311110005', 'delivery', 'Jl. Kenanga No. 12, Malang', '', 148000, 0, 148000, 'completed', DATE_SUB(NOW(), INTERVAL 3 DAY)),
(6,  NULL, 'Fajar Nugroho', '081311110006', 'pickup',   '', '',               43000, 0,    43000,  'completed', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(7,  NULL, 'Lina Wati',     '081311110007', 'dine_in',  '', '',              136000, 0,   136000,  'completed', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(8,  NULL, 'Bayu Prakoso',  '081311110008', 'delivery', 'Jl. Dahlia No. 3, Malang', '', 145000, 0, 145000, 'ready', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(9,  NULL, 'Citra Dewi',    '081311110009', 'pickup',   '', '',               72000, 0,    72000,  'preparing', NOW()),
(10, NULL, 'Dewi Lestari',  '081311110010', 'dine_in',  '', 'Meja dekat jendela', 62000, 0, 62000, 'pending', NOW());

INSERT INTO `order_items` (`order_id`, `product_id`, `product_name`, `price`, `quantity`) VALUES
(1, 7,  'Es Kopi Susu Aren', 25000, 2), (1, 20, 'Croissant Butter',   22000, 1),
(2, 3,  'Caffe Latte',       30000, 1), (2, 17, 'Brownies Cokelat',   32000, 1),
(3, 2,  'Cappuccino',        28000, 2), (3, 16, 'Cheesecake Berry',   38000, 1),
(4, 24, 'Nasi Goreng Spesial',  35000, 1), (4, 5,  'Kopi Tubruk',        15000, 2),
(5, 23, 'Club Sandwich',     42000, 2), (5, 10, 'Cold Brew',          32000, 2),
(6, 7,  'Es Kopi Susu Aren', 25000, 1), (6, 1,  'Espresso',           18000, 1),
(7, 16, 'Cheesecake Berry',  38000, 2), (7, 3,  'Caffe Latte',        30000, 2),
(8, 24, 'Nasi Goreng Spesial',  35000, 2), (8, 7,  'Es Kopi Susu Aren',  25000, 3),
(9, 2,  'Cappuccino',        28000, 1), (9, 20, 'Croissant Butter',   22000, 2),
(10, 3, 'Caffe Latte',       30000, 1), (10, 17,'Brownies Cokelat',   32000, 1);

