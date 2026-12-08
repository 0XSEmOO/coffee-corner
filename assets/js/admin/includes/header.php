<?php
// هيدر لوحة التحكم: يتحقق أن المستخدم مدير ثم يرسم الشريط الجانبي (Bootstrap)
require_once __DIR__ . '/../../includes/app.php';
require_admin(); // أي شخص غير مدير يُحوَّل لصفحة دخول الإدارة

$adminTitle = $adminTitle ?? 'Dasbor';
$cur = basename($_SERVER['SCRIPT_NAME']);   // الصفحة الحالية

// أعداد تظهر كشارات حمراء بجانب الروابط (كلها عبر countWhere من الكلاس)
$badge = [
    'orders'       => db_count('orders', ['status' => 'pending']),
];
// روابط الشريط الجانبي: ملف => [أيقونة, نص, مفتاح الشارة]
$menu = [
    'index.php'        => ['bi-speedometer2', 'Dasbor', null],
    'orders.php'       => ['bi-receipt', 'Pesanan', 'orders'],
    'products.php'     => ['bi-cup-hot', 'Menu / Produk', null],
    'categories.php'   => ['bi-tags', 'Kategori', null],
];
// الصفحات الفرعية تُظهر رابط صفحتها الأم كنشط
$activeFile = ['product-form.php' => 'products.php', 'order-view.php' => 'orders.php'][$cur] ?? $cur;

// رسم قائمة الروابط (نستخدمها في الشريط الثابت وفي قائمة الجوال)
function admin_nav(array $menu, array $badge, string $active): void
{
    foreach ($menu as $file => [$ic, $label, $bk]) { ?>
        <a href="<?= e(url('admin/' . $file)) ?>" class="admin-link <?= $active === $file ? 'active' : '' ?>">
            <i class="bi <?= $ic ?>"></i><span><?= e($label) ?></span>
            <?php if ($bk && $badge[$bk] > 0): ?><span class="badge rounded-pill bg-danger ms-auto"><?= (int)$badge[$bk] ?></span><?php endif; ?>
        </a>
    <?php }
}
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf" content="<?= e(csrf_token()) ?>">
    <title><?= e($adminTitle) ?> | Admin <?= e(SITE_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?= e(url('assets/css/custom.css')) ?>" rel="stylesheet"> <!-- نفس ألوان الموقع -->
    <link href="<?= e(url('assets/css/admin.css')) ?>" rel="stylesheet"> <!-- تصميم لوحة التحكم -->
</head>
<body class="admin-body">

<aside class="admin-side d-none d-lg-flex flex-column"> <!-- الشريط الجانبي (شاشات كبيرة) -->
    <div class="admin-brand"><i class="bi bi-cup-hot-fill"></i><div><b><?= e(SITE_NAME) ?></b><small>Panel Admin</small></div></div>
    <nav class="flex-grow-1 p-2"><?php admin_nav($menu, $badge, $activeFile); ?></nav>
    <div class="p-2 border-top border-secondary-subtle">
        <a class="admin-link" href="<?= e(url('index.php')) ?>" target="_blank"><i class="bi bi-box-arrow-up-right"></i><span>Lihat Situs</span></a>
        <a class="admin-link" href="<?= e(url('admin/logout.php')) ?>"><i class="bi bi-box-arrow-left"></i><span>Keluar</span></a>
    </div>
</aside>

<div class="offcanvas offcanvas-start admin-offcanvas" tabindex="-1" id="adminMenu"> <!-- قائمة الجوال -->
    <div class="offcanvas-header"><b class="text-white"><i class="bi bi-cup-hot-fill me-2"></i><?= e(SITE_NAME) ?></b><button class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button></div>
    <div class="offcanvas-body p-2">
        <?php admin_nav($menu, $badge, $activeFile); ?>
        <a class="admin-link" href="<?= e(url('admin/logout.php')) ?>"><i class="bi bi-box-arrow-left"></i><span>Keluar</span></a>
    </div>
</div>

<div class="admin-main">
    <header class="admin-top d-flex align-items-center gap-3"> <!-- الشريط العلوي -->
        <button class="btn btn-icon d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#adminMenu" aria-label="Menu"><i class="bi bi-list"></i></button>
        <h1 class="h5 mb-0 fw-bold"><?= e($adminTitle) ?></h1>
        <div class="ms-auto d-flex align-items-center gap-2">
            <span class="text-body-secondary small d-none d-sm-inline"><i class="bi bi-person-circle me-1"></i><?= e(current_user()['name']) ?></span>
        </div>
    </header>
    <div class="p-3 p-lg-4">
    <?php foreach (flash() ?? [] as $fm): ?> <!-- رسائل النجاح والخطأ -->
        <div class="alert alert-<?= e($fm['type'] === 'error' ? 'danger' : $fm['type']) ?> alert-dismissible fade show shadow-sm">
            <?= e($fm['msg']) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endforeach; ?>
