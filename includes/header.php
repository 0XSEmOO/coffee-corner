<?php
require_once __DIR__ . '/app.php';                       // تحميل الإعدادات والدوال (وكلاس Database)
$pageTitle = $pageTitle ?? SITE_NAME;                    // عنوان الصفحة (تحدده كل صفحة قبل تضمين الهيدر)
$user = current_user();                                  // المستخدم الحالي أو null
$current = basename($_SERVER['SCRIPT_NAME']);            // اسم الصفحة الحالية لتمييز الرابط النشط
// روابط القائمة: الملف => [النص, الأيقونة]
$nav = [
    'index.php'       => ['Beranda', 'bi-house'],
    'menu.php'        => ['Menu', 'bi-cup-hot'],
];
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8"> <!-- ترميز الأحرف -->
    <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- ليناسب الجوال -->
    <meta name="csrf" content="<?= e(csrf_token()) ?>"> <!-- رمز الحماية يقرؤه JavaScript -->
    <meta name="base-url" content="<?= e(BASE_URL) ?>"> <!-- مسار الموقع لطلبات AJAX -->
    <meta name="currency" content="<?= e(CURRENCY) ?>">
    <title><?= e($pageTitle) ?> | <?= e(SITE_NAME) ?></title>
    <!-- Bootstrap 5 و Bootstrap Icons من CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="<?= e(url('assets/css/custom.css')) ?>" rel="stylesheet"> <!-- تخصيصاتنا فوق Bootstrap -->
</head>
<body>

<!-- ============ شريط التنقل العلوي ============ -->
<nav class="navbar navbar-expand-lg sticky-top site-nav" id="siteNav">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= e(url('index.php')) ?>"> <!-- الشعار -->
            <span class="brand-mark"><i class="bi bi-cup-hot-fill"></i></span>
            <span class="lh-1"><b><?= e(SITE_NAME) ?></b><small class="d-block text-body-secondary brand-tag"><?= e(SITE_TAGLINE) ?></small></span>
        </a>

        <div class="d-flex align-items-center gap-2 order-lg-3"> <!-- أزرار الجهة اليمنى -->
            <a class="btn btn-icon position-relative" href="<?= e(url('cart.php')) ?>" aria-label="Keranjang"> <!-- زر السلة -->
                <i class="bi bi-bag"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cartBadge" <?= cart_count() ? '' : 'hidden' ?>><?= cart_count() ?></span> <!-- عدد القطع -->
            </a>
            <?php if ($user): ?> <!-- قائمة المستخدم المسجل -->
                <div class="dropdown">
                    <button class="btn btn-primary btn-sm rounded-pill px-3 dropdown-toggle" data-bs-toggle="dropdown" type="button">
                        <i class="bi bi-person-circle me-1"></i><?= e(explode(' ', $user['name'])[0]) ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                        <?php if ($user['role'] === 'admin'): ?>
                            <li><a class="dropdown-item" href="<?= e(url('admin/index.php')) ?>"><i class="bi bi-speedometer2 me-2"></i>Dasbor Admin</a></li>
                        <?php endif; ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="<?= e(url('logout.php')) ?>"><i class="bi bi-box-arrow-right me-2"></i>Keluar</a></li>
                    </ul>
                </div>
            <?php else: ?>
                <a class="btn btn-primary btn-sm rounded-pill px-3 d-none d-sm-inline-flex" href="<?= e(url('login.php')) ?>">Masuk</a>
            <?php endif; ?>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Menu"> <!-- زر قائمة الجوال -->
                <i class="bi bi-list fs-2"></i>
            </button>
        </div>

        <div class="collapse navbar-collapse" id="mainNav"> <!-- روابط التنقل -->
            <ul class="navbar-nav mx-lg-auto gap-lg-1">
                <?php foreach ($nav as $file => [$label, $ic]): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $current === $file ? 'active' : '' ?>" href="<?= e(url($file)) ?>"><?= e($label) ?></a>
                    </li>
                <?php endforeach; ?>
                <?php if (!$user): ?> <!-- روابط الدخول للجوال -->
                    <li class="nav-item d-sm-none"><a class="nav-link" href="<?= e(url('login.php')) ?>">Masuk</a></li>
                    <li class="nav-item d-sm-none"><a class="nav-link" href="<?= e(url('register.php')) ?>">Daftar</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main>
<?php $flashes = flash() ?? []; if ($flashes): ?> <!-- عرض رسائل النجاح والخطأ المخزنة -->
    <div class="container pt-3">
        <?php foreach ($flashes as $fm): ?>
            <div class="alert alert-<?= e($fm['type'] === 'error' ? 'danger' : $fm['type']) ?> alert-dismissible fade show shadow-sm" role="alert">
                <?= e($fm['msg']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
