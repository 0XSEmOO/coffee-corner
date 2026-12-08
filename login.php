<?php
// صفحة تسجيل دخول العملاء
require_once __DIR__ . '/includes/app.php';

if (current_user()) { // المسجل بالفعل لا يحتاج هذه الصفحة
    redirect('index.php');
}

$error = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $email = post('email');
    $pass  = $_POST['password'] ?? '';
    // حماية بسيطة من التخمين: بعد 5 محاولات فاشلة ننتظر 5 دقائق
    $_SESSION['fails'] = $_SESSION['fails'] ?? 0;
    if ($_SESSION['fails'] >= 5 && time() - ($_SESSION['fail_time'] ?? 0) < 300) {
        $error = 'Terlalu banyak percobaan. Coba lagi dalam 5 menit.';
    } else {
        $row = db_get('users', ['email' => $email]); // دالة get من الكلاس
        if ($row && password_verify($pass, $row['password'])) { // مطابقة كلمة السر المشفرة
            $_SESSION['fails'] = 0;
            login_user((int)$row['id']);
            $go = $_SESSION['after_login'] ?? ''; // الصفحة التي كان يريدها قبل الدخول
            unset($_SESSION['after_login']);
            flash('success', 'Berhasil masuk. Selamat datang!');
            redirect($go && strpos($go, '/') === 0 ? $go : 'index.php');
        }
        $_SESSION['fails']++;
        $_SESSION['fail_time'] = time();
        $error = 'Email atau kata sandi salah.';
    }
}

$pageTitle = 'Masuk';
require __DIR__ . '/includes/header.php';
?>
<section class="section-pad">
    <div class="container" style="max-width:460px">
        <form method="post" class="card border-0 shadow"><div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <span class="brand-mark mx-auto mb-3" style="width:56px;height:56px;font-size:1.6rem"><i class="bi bi-person"></i></span>
                <h2 class="fw-bold mb-1">Masuk</h2>
                <p class="text-body-secondary mb-0">Masuk untuk memesan kopi favoritmu.</p>
            </div>
            <?= csrf_field() ?>
            <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
            <div class="mb-3"><label class="form-label" for="email">Email</label>
                <input class="form-control form-control-lg" id="email" type="email" name="email" value="<?= e($email) ?>" required autofocus></div>
            <div class="mb-4"><label class="form-label" for="password">Kata sandi</label>
                <input class="form-control form-control-lg" id="password" type="password" name="password" required></div>
            <button class="btn btn-primary btn-lg w-100 rounded-pill" type="submit">Masuk</button>
            <p class="text-center text-body-secondary mt-3 mb-0">Belum punya akun? <a href="<?= e(url('register.php')) ?>">Daftar</a></p>
        </div></form>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
