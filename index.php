<?php
// الصفحة الرئيسية للموقع
$pageTitle = 'Beranda';
require_once __DIR__ . '/includes/app.php';

require __DIR__ . '/includes/header.php';

// المنتجات المميزة (8 منتجات) — استعلام JOIN عبر دالة sql من الكلاس
$featured = db_sql('SELECT p.*, c.icon AS cat_icon, c.name AS cat_name FROM products p
                    LEFT JOIN categories c ON c.id = p.category_id
                    WHERE p.is_featured = 1 AND p.is_available = 1 ORDER BY p.id DESC LIMIT 8');

// الأقسام مع عدد المنتجات في كل قسم
$categories = db_sql('SELECT c.*, COUNT(p.id) AS total FROM categories c
                      LEFT JOIN products p ON p.category_id = c.id AND p.is_available = 1
                      GROUP BY c.id, c.name, c.icon, c.sort_order ORDER BY c.sort_order, c.id');

// أرقام الإحصائيات (countWhere و show)
$stats = [
    'products'  => db_count('products', ['is_available' => 1]),
    'orders'    => count(db()->show('orders')),
    'customers' => db_count('users', ['role' => 'customer']),
];
?>

<!-- ============ القسم 1: الواجهة الرئيسية (Hero) ============ -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6 reveal"> <!-- النص والأزرار -->
                <span class="hero-chip d-inline-block mb-3"><i class="bi bi-stars me-1"></i> Selamat datang di <?= e(SITE_NAME) ?></span>
                <h1 class="mb-3">Mulai harimu dengan secangkir <span>kopi</span> yang layak ditunggu</h1>
                <p class="lead mb-4">Biji kopi pilihan dari kebun terbaik, disangrai segar dan diseduh oleh barista berpengalaman. Pesan sekarang, ambil di kafe atau diantar ke rumah.</p>
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <a href="<?= e(url('menu.php')) ?>" class="btn btn-light btn-lg rounded-pill px-4 fw-semibold"><i class="bi bi-cup-hot me-2"></i>Lihat Menu</a>
                    <a href="<?= e(url('cart.php')) ?>" class="btn btn-outline-light btn-lg rounded-pill px-4"><i class="bi bi-bag me-2"></i>Keranjang</a>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <span class="hero-chip"><i class="bi bi-check2-circle me-1"></i>Biji segar setiap hari</span>
                    <span class="hero-chip"><i class="bi bi-bicycle me-1"></i>Pengantaran cepat</span>
                    <span class="hero-chip"><i class="bi bi-wifi me-1"></i>Wi-Fi gratis</span>
                </div>
            </div>
            <div class="col-lg-6 reveal"> <!-- الرسم: فنجان كبير وبطاقات عائمة -->
                <div class="hero-visual" aria-hidden="true">
                    <i class="bi bi-cup-hot-fill hero-cup"></i>
                    <div class="hero-float f1"><i class="bi bi-star-fill"></i><div><b>4.9</b><br><small>Rating pelanggan</small></div></div>
                    <div class="hero-float f2"><i class="bi bi-lightning-charge-fill"></i><div><b>10 menit</b><br><small>Siap disajikan</small></div></div>
                    <div class="hero-float f3"><i class="bi bi-heart-fill"></i><div><b><?= (int)$stats['products'] ?>+ menu</b><br><small>Dibuat dengan cinta</small></div></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============ القسم 2: مميزات الكافيه ============ -->
<section class="section-pad">
    <div class="container">
        <div class="row g-4">
            <?php foreach ([
                ['bi-flower1', 'Biji Pilihan', 'Kami memilih biji kopi terbaik dan menyangrainya sendiri untuk rasa yang khas.'],
                ['bi-lightning-charge', 'Cepat Disajikan', 'Pesananmu siap dalam hitungan menit, untuk dibawa pulang maupun diantar.'],
                ['bi-bicycle', 'Antar ke Rumah', 'Ongkir terjangkau dan gratis untuk pesanan besar.'],
                ['bi-house-heart', 'Suasana Nyaman', 'Tempat tenang untuk bekerja, belajar, dan berkumpul bersama teman.'],
            ] as [$ic, $t, $d]): ?> <!-- مصفوفة المميزات: أيقونة، عنوان، وصف (عدّلها هنا) -->
                <div class="col-sm-6 col-lg-3 reveal">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="bi <?= $ic ?>"></i></div>
                        <h5><?= e($t) ?></h5>
                        <p class="text-body-secondary small mb-0"><?= e($d) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ القسم 3: أقسام القائمة ============ -->
<section class="section-pad bg-soft">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <span class="eyebrow">Jelajahi per kategori</span>
            <h2 class="section-title">Kategori Menu</h2>
        </div>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-6 g-3">
            <?php foreach ($categories as $c): ?> <!-- بطاقة لكل قسم -->
                <div class="col reveal">
                    <a class="cat-tile" href="<?= e(url('menu.php?cat=' . $c['id'])) ?>">
                        <i class="bi <?= e($c['icon']) ?>"></i>
                        <b class="d-block"><?= e($c['name']) ?></b>
                        <small class="text-body-secondary"><?= (int)$c['total'] ?> menu</small>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ القسم 4: المنتجات المميزة ============ -->
<section class="section-pad">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <span class="eyebrow">Pilihan kami untukmu</span>
            <h2 class="section-title">Menu Favorit</h2>
        </div>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
            <?php foreach ($featured as $p): ?>
                <?php include __DIR__ . '/includes/product-card.php'; ?> <!-- نعيد استخدام بطاقة المنتج -->
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-5"><a href="<?= e(url('menu.php')) ?>" class="btn btn-outline-primary rounded-pill px-4">Lihat Semua Menu <i class="bi bi-arrow-right ms-1"></i></a></div>
    </div>
</section>

<!-- ============ القسم 5: كيف تطلب (3 خطوات) ============ -->
<section class="section-pad bg-soft">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <span class="eyebrow">Mudah &amp; cepat</span>
            <h2 class="section-title">Cara Memesan</h2>
        </div>
        <div class="row g-4 text-center">
            <div class="col-md-4 reveal"><div class="step-num">1</div><h5>Pilih Menu</h5><p class="text-body-secondary small">Jelajahi menu dan tambahkan favoritmu ke keranjang.</p></div>
            <div class="col-md-4 reveal"><div class="step-num">2</div><h5>Isi Data Pesanan</h5><p class="text-body-secondary small">Pilih ambil di kafe, makan di tempat, atau diantar.</p></div>
            <div class="col-md-4 reveal"><div class="step-num">3</div><h5>Nikmati!</h5><p class="text-body-secondary small">Pesananmu kami siapkan segar dan bayar di tempat.</p></div>
        </div>
    </div>
</section>

<!-- ============ القسم 6: شريط الإحصائيات (أرقام متحركة بـ JS) ============ -->
<section class="stats-band py-5">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-6 col-md-3"><b data-count="<?= $stats['products'] ?>">0</b><span class="opacity-75">Menu tersedia</span></div>
            <div class="col-6 col-md-3"><b data-count="<?= $stats['orders'] ?>">0</b><span class="opacity-75">Pesanan dilayani</span></div>
            <div class="col-6 col-md-3"><b data-count="<?= $stats['customers'] ?>">0</b><span class="opacity-75">Pelanggan terdaftar</span></div>
            <div class="col-6 col-md-3"><b data-count="12">0</b><span class="opacity-75">Tahun pengalaman</span></div>
        </div>
    </div>
</section>

<!-- ============ دعوة للطلب ============ -->
<section class="cta-band py-5">
    <div class="container d-flex flex-wrap gap-3 justify-content-between align-items-center reveal">
        <div>
            <h2 class="mb-1">Siap berkunjung?</h2>
            <p class="mb-0 opacity-75">Pesan minuman favoritmu sekarang, kami siapkan dengan sepenuh hati.</p>
        </div>
        <a href="<?= e(url('menu.php')) ?>" class="btn btn-light btn-lg rounded-pill px-4 fw-semibold">Pesan Sekarang</a>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
