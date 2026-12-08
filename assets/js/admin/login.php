<?php
// صفحة دخول المدير (منفصلة عن دخول العملاء)
require_once __DIR__ . '/../includes/app.php';

if (is_admin()) { // المدير المسجل يذهب للوحة مباشرة
    redirect('admin/index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    // حد المحاولات الفاشلة: 5 محاولات ثم انتظار 5 دقائق
    $_SESSION['afails'] = $_SESSION['afails'] ?? 0;
    if ($_SESSION['afails'] >= 5 && time() - ($_SESSION['afail_time'] ?? 0) < 300) {
        $error = 'Terlalu banyak percobaan. Coba lagi dalam 5 menit.';
    } else {
        $row = db_get('users', ['email' => post('email'), 'role' => 'admin']); // get بشرطين: البريد + دور مدير
        if ($row && password_verify($_POST['password'] ?? '', $row['password'])) {
            $_SESSION['afails'] = 0;
            login_user((int)$row['id']);
            redirect('admin/index.php');
        }
        $_SESSION['afails']++;
        $_SESSION['afail_time'] = time();
        $error = 'Email atau kata sandi admin salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin | <?= e(SITE_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="<?= e(url('assets/css/custom.css')) ?>" rel="stylesheet">
    <link href="<?= e(url('assets/css/admin.css')) ?>" rel="stylesheet">
</head>
<body>
<div class="login-wrap">
    <form method="post" class="card border-0 shadow-lg" style="width:min(100%,410px);border-radius:24px"><div class="card-body p-4 p-md-5">
        <div class="text-center mb-4">
            <span class="brand-mark mx-auto mb-3" style="width:64px;height:64px;font-size:1.9rem"><i class="bi bi-shield-lock"></i></span>
            <h3 class="fw-bold mb-0">Panel Admin</h3>
            <p class="text-body-secondary"><?= e(SITE_NAME) ?></p>
        </div>
        <?= csrf_field() ?>
        <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <div class="mb-3"><label class="form-label">Email</label><input class="form-control form-control-lg" type="email" name="email" required autofocus></div>
        <div class="mb-4"><label class="form-label">Kata sandi</label><input class="form-control form-control-lg" type="password" name="password" required></div>
        <button class="btn btn-primary btn-lg w-100 rounded-pill" type="submit">Masuk</button>
        <a class="d-block text-center mt-3 small" href="<?= e(url('index.php')) ?>">← Kembali ke situs</a>
    </div></form>
</div>
</body>
</html>
