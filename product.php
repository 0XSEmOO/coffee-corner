<?php
// صفحة تفاصيل منتج واحد
require_once __DIR__ . '/includes/app.php';

$id = (int)($_GET['id'] ?? 0); // رقم المنتج من الرابط
// جلب المنتج مع القسم (id رقم صحيح فلا خطر في وضعه مباشرة)
$rows = db_sql("SELECT p.*, c.icon AS cat_icon, c.name AS cat_name FROM products p
                LEFT JOIN categories c ON c.id = p.category_id
                WHERE p.id = $id AND p.is_available = 1");
$p = $rows[0] ?? null;

if (!$p) { // المنتج غير موجود
    http_response_code(404);
    $pageTitle = 'Tidak ditemukan';
    require __DIR__ . '/includes/header.php';
    echo '<section class="section-pad"><div class="container text-center"><h2>Menu tidak ditemukan</h2><a class="btn btn-primary rounded-pill mt-3" href="' . e(url('menu.php')) . '">Kembali ke Menu</a></div></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

// منتجات مشابهة من نفس القسم (نأخذ 4 عشوائياً بدالة PHP لتوافق أي قاعدة بيانات)
$related = db_sql('SELECT p.*, c.icon AS cat_icon, c.name AS cat_name FROM products p
                   LEFT JOIN categories c ON c.id = p.category_id
                   WHERE p.category_id = ' . (int)$p['category_id'] . " AND p.id <> $id AND p.is_available = 1");
shuffle($related);
$related = array_slice($related, 0, 4);

$pageTitle = $p['name'];
require __DIR__ . '/includes/header.php';
?>
<section class="section-pad">
    <div class="container">
        <nav aria-label="breadcrumb"> <!-- مسار التنقل -->
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(url('index.php')) ?>">Beranda</a></li>
                <li class="breadcrumb-item"><a href="<?= e(url('menu.php')) ?>">Menu</a></li>
                <li class="breadcrumb-item active"><?= e($p['name']) ?></li>
            </ol>
        </nav>

        <div class="row g-5 align-items-center">
            <div class="col-md-6"><div class="detail-img"><?= product_visual($p) ?></div></div> <!-- الصورة الكبيرة -->
            <div class="col-md-6">
                <span class="eyebrow"><?= e($p['cat_name'] ?? '') ?></span>
                <h1 class="fw-bold"><?= e($p['name']) ?></h1>
                <p class="fs-2 fw-bold text-primary"><?= e(money($p['price'])) ?></p>
                <p class="text-body-secondary"><?= nl2br(e($p['description'])) ?></p>

                <div class="d-flex flex-wrap gap-3 align-items-center my-4"> <!-- الكمية وزر الإضافة -->
                    <div class="qty" data-qty>
                        <button type="button" data-step="-1" aria-label="Kurangi">−</button>
                        <input type="number" id="detailQty" value="1" min="1" max="50" aria-label="Jumlah">
                        <button type="button" data-step="1" aria-label="Tambah">+</button>
                    </div>
                    <button type="button" class="btn btn-primary btn-lg rounded-pill px-4 js-add-cart" data-id="<?= (int)$p['id'] ?>" data-qty-input="#detailQty"><i class="bi bi-bag-plus me-2"></i>Tambah ke Keranjang</button>
                </div>
                <ul class="list-unstyled text-body-secondary small">
                    <li><i class="bi bi-check-circle text-success me-2"></i>Dibuat segar saat dipesan</li>
                    <li><i class="bi bi-check-circle text-success me-2"></i>Bisa menambahkan catatan saat checkout</li>
                </ul>
            </div>
        </div>

        <?php if ($related): ?> <!-- منتجات مشابهة -->
            <h3 class="mt-5 mb-4">Mungkin Kamu Suka</h3>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                <?php foreach ($related as $p): ?>
                    <?php include __DIR__ . '/includes/product-card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
