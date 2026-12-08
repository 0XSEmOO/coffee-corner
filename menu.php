<?php
// صفحة القائمة (الفلترة والبحث تتم في المتصفح بواسطة JS)
$pageTitle = 'Menu';
require __DIR__ . '/includes/header.php';

$categories = db()->show('categories');   // كل الأقسام (دالة show من الكلاس)
usort($categories, fn($a, $b) => $a['sort_order'] <=> $b['sort_order']); // ترتيبها
// كل المنتجات المتوفرة مع اسم القسم وأيقونته
$products = db_sql('SELECT p.*, c.icon AS cat_icon, c.name AS cat_name FROM products p
                    LEFT JOIN categories c ON c.id = p.category_id
                    WHERE p.is_available = 1 ORDER BY c.sort_order, p.name');
$activeCat = (int)($_GET['cat'] ?? 0);   // القسم المحدد من الرابط (0 = الكل)
?>
<section class="page-hero"> <!-- عنوان الصفحة -->
    <div class="container">
        <h1 class="fw-bold">Menu Kafe</h1>
        <p class="mb-0">Pilih favoritmu dan tambahkan ke keranjang dengan sekali klik</p>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="row g-3 align-items-center mb-4"> <!-- أدوات التصفية والبحث -->
            <div class="col-lg-8">
                <div class="d-flex flex-wrap gap-2 cat-pills" id="catPills"> <!-- أزرار الأقسام -->
                    <button type="button" class="btn btn-outline-primary <?= $activeCat === 0 ? 'active' : '' ?>" data-cat="0">Semua</button>
                    <?php foreach ($categories as $c): ?>
                        <button type="button" class="btn btn-outline-primary <?= $activeCat === (int)$c['id'] ? 'active' : '' ?>" data-cat="<?= (int)$c['id'] ?>">
                            <i class="bi <?= e($c['icon']) ?> me-1"></i><?= e($c['name']) ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-lg-4"> <!-- مربع البحث -->
                <div class="input-group">
                    <span class="input-group-text bg-transparent"><i class="bi bi-search"></i></span>
                    <input type="search" id="menuSearch" class="form-control" placeholder="Cari menu..." aria-label="Cari">
                </div>
            </div>
        </div>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4" id="productGrid"> <!-- شبكة المنتجات -->
            <?php foreach ($products as $p): ?>
                <?php include __DIR__ . '/includes/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
        <p class="text-center text-body-secondary mt-4" id="noResults" hidden><i class="bi bi-search me-1"></i>Tidak ada menu yang cocok</p> <!-- عند عدم وجود نتائج -->
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
