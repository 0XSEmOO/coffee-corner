<?php
// صفحة إنشاء حساب جديد للعملاء
require_once __DIR__ . '/includes/app.php';

if (current_user()) {
    redirect('index.php');
}

$errors = [];
$old = ['name' => '', 'email' => '', 'phone' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    foreach ($old as $k => $_) {
        $old[$k] = post($k);
    }
    $pass  = $_POST['password'] ?? '';
    $pass2 = $_POST['password2'] ?? '';

    // ---- التحقق من المدخلات ----
    if (mb_strlen($old['name']) < 2 || mb_strlen($old['name']) > 100) {
        $errors[] = 'Nama harus 2–100 karakter.';
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    }
    if ($old['phone'] !== '' && !valid_phone($old['phone'])) {
        $errors[] = 'Nomor telepon tidak valid.';
    }
    if (strlen($pass) < 6) {
        $errors[] = 'Kata sandi minimal 6 karakter.';
    }
    if ($pass !== $pass2) {
        $errors[] = 'Konfirmasi kata sandi tidak sama.';
    }
    if (!$errors && db_count('users', ['email' => $old['email']]) > 0) { // countWhere: هل البريد مستخدم؟
        $errors[] = 'Email ini sudah terdaftar.';
    }
    if (!$errors) {
        // نحفظ كلمة السر مشفرة (لا تُحفظ أبداً كنص عادي) — insert من الكلاس
        $ok = db_insert('users', [
            'name' => $old['name'], 'email' => $old['email'], 'phone' => $old['phone'] ?: null,
            'password' => password_hash($pass, PASSWORD_DEFAULT), 'role' => 'customer',
        ]);
        $new = $ok ? db_get('users', ['email' => $old['email']]) : null;
        if ($new) {
            login_user((int)$new['id']); // تسجيل دخول مباشر بعد التسجيل
            flash('success', 'Akun berhasil dibuat. Selamat datang!');
            redirect('index.php');
        }
        $errors[] = 'Gagal membuat akun, silakan coba lagi.';
    }
}

$pageTitle = 'Daftar';
require __DIR__ . '/includes/header.php';
?>
<section class="section-pad">
    <div class="container" style="max-width:520px">
        <form method="post" class="card border-0 shadow" novalidate><div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <span class="brand-mark mx-auto mb-3" style="width:56px;height:56px;font-size:1.6rem"><i class="bi bi-person-plus"></i></span>
                <h2 class="fw-bold mb-1">Buat Akun</h2>
                <p class="text-body-secondary mb-0">Daftar untuk memesan lebih cepat dan melacak pesananmu.</p>
            </div>
            <?= csrf_field() ?>
            <?php foreach ($errors as $er): ?><div class="alert alert-danger"><?= e($er) ?></div><?php endforeach; ?>
            <div class="mb-3"><label class="form-label" for="name">Nama lengkap</label>
                <input class="form-control" id="name" name="name" value="<?= e($old['name']) ?>" required maxlength="100"></div>
            <div class="mb-3"><label class="form-label" for="email">Email</label>
                <input class="form-control" id="email" type="email" name="email" value="<?= e($old['email']) ?>" required></div>
            <div class="mb-3"><label class="form-label" for="phone">Nomor telepon (opsional)</label>
                <input class="form-control" id="phone" name="phone" value="<?= e($old['phone']) ?>" inputmode="tel"></div>
            <div class="row g-3 mb-4">
                <div class="col-sm-6"><label class="form-label" for="password">Kata sandi</label>
                    <input class="form-control" id="password" type="password" name="password" required minlength="6"></div>
                <div class="col-sm-6"><label class="form-label" for="password2">Ulangi kata sandi</label>
                    <input class="form-control" id="password2" type="password" name="password2" required minlength="6"></div>
            </div>
            <button class="btn btn-primary btn-lg w-100 rounded-pill" type="submit">Daftar</button>
            <p class="text-center text-body-secondary mt-3 mb-0">Sudah punya akun? <a href="<?= e(url('login.php')) ?>">Masuk</a></p>
        </div></form>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
