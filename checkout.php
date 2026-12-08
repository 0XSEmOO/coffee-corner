<?php
// صفحة إتمام الطلب: تجمع بيانات العميل وتحفظ الطلب في قاعدة البيانات
require_once __DIR__ . '/includes/app.php';

$cart = cart_details();
if (!$cart['items']) { // لا يمكن إتمام طلب بسلة فارغة
    flash('warning', 'Keranjang kosong, tambahkan menu dulu.');
    redirect('menu.php');
}

$user = current_user();
$errors = []; // قائمة أخطاء التحقق
// القيم الافتراضية للنموذج (تُملأ ببيانات المستخدم المسجل إن وُجد)
$old = [
    'name'       => $user['name'] ?? '',
    'phone'      => $user['phone'] ?? '',
    'order_type' => 'pickup',
    'address'    => '',
    'notes'      => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    foreach ($old as $k => $_) {
        $old[$k] = post($k, (string)$old[$k]); // قراءة القيم المرسلة
    }
    // ---- التحقق من البيانات ----
    if (mb_strlen($old['name']) < 2 || mb_strlen($old['name']) > 100) {
        $errors[] = 'Masukkan nama lengkap (minimal 2 huruf).';
    }
    if (!valid_phone($old['phone'])) {
        $errors[] = 'Nomor telepon tidak valid.';
    }
    if (!in_array($old['order_type'], ['delivery', 'pickup', 'dine_in'], true)) {
        $errors[] = 'Jenis pesanan tidak valid.';
    }
    if ($old['order_type'] === 'delivery' && mb_strlen($old['address']) < 6) {
        $errors[] = 'Tulis alamat pengantaran dengan jelas.';
    }
    if (mb_strlen($old['notes']) > 500) {
        $errors[] = 'Catatan terlalu panjang (maksimal 500 karakter).';
    }

    if (!$errors) { // إن لم توجد أخطاء نحفظ الطلب
        $fee = delivery_fee_for($cart['subtotal'], $old['order_type']); // رسوم التوصيل
        // 1) حفظ الطلب بدالة insert من الكلاس
        $ok = db_insert('orders', [
            'user_id'       => $user['id'] ?? null,
            'customer_name' => $old['name'],
            'phone'         => $old['phone'],
            'order_type'    => $old['order_type'],
            'address'       => $old['order_type'] === 'delivery' ? $old['address'] : '',
            'notes'         => $old['notes'],
            'subtotal'      => $cart['subtotal'],
            'delivery_fee'  => $fee,
            'total'         => $cart['subtotal'] + $fee,
            'status'        => 'pending',
        ]);
        $orderId = $ok ? db_last_id() : 0; // رقم الطلب الجديد
        // 2) حفظ كل منتج في الطلب
        $itemsOk = $orderId > 0;
        if ($itemsOk) {
            foreach ($cart['items'] as $it) {
                $itemsOk = db_insert('order_items', [
                    'order_id'     => $orderId,
                    'product_id'   => $it['id'],
                    'product_name' => $it['name'],
                    'price'        => $it['price'],
                    'quantity'     => $it['qty'],
                ]) && $itemsOk;
            }
        }
        if ($itemsOk) {
            cart_clear();                          // تفريغ السلة
            $_SESSION['last_order'] = $orderId;    // نتذكر الطلب لعرض صفحة النجاح
            redirect('order-success.php?id=' . $orderId);
        }
        if ($orderId > 0) {
            db_delete('orders', ['id' => $orderId]); // تراجع: نحذف الطلب الناقص (عناصره تُحذف تلقائياً)
        }
        $errors[] = 'Gagal menyimpan pesanan, silakan coba lagi.';
    }
}

$pageTitle = 'Checkout';
require __DIR__ . '/includes/header.php';
$fee = delivery_fee_for($cart['subtotal'], $old['order_type']); // لعرضها في الملخص
?>
<section class="page-hero">
    <div class="container"><h1 class="fw-bold">Checkout</h1><p class="mb-0">Isi data pesananmu, kami langsung menyiapkannya</p></div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-7">
                <form method="post" class="card border-0 shadow-sm" novalidate><div class="card-body p-4">
                    <?= csrf_field() ?>
                    <?php foreach ($errors as $er): ?><div class="alert alert-danger"><?= e($er) ?></div><?php endforeach; ?> <!-- عرض الأخطاء -->

                    <?php if (!$user): ?>
                        <div class="alert alert-info">Sudah punya akun? <a href="<?= e(url('login.php')) ?>">Masuk</a> untuk melacak pesananmu. Kamu juga bisa lanjut sebagai tamu.</div>
                    <?php endif; ?>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6"><label class="form-label" for="name">Nama lengkap *</label>
                            <input class="form-control" id="name" name="name" value="<?= e($old['name']) ?>" required maxlength="100"></div>
                        <div class="col-md-6"><label class="form-label" for="phone">Nomor telepon *</label>
                            <input class="form-control" id="phone" name="phone" value="<?= e($old['phone']) ?>" required inputmode="tel"></div>
                    </div>

                    <label class="form-label">Cara pengambilan *</label>
                    <div class="row g-2 mb-3"> <!-- ثلاثة خيارات للاستلام -->
                        <?php foreach (['pickup' => ['bi-shop', 'Ambil di kafe'], 'dine_in' => ['bi-cup-hot', 'Makan di tempat'], 'delivery' => ['bi-bicycle', 'Diantar']] as $val => [$ic, $lb]): ?>
                            <div class="col-sm-4"><label class="choice-card w-100">
                                <input type="radio" name="order_type" value="<?= $val ?>" <?= $old['order_type'] === $val ? 'checked' : '' ?>>
                                <span><i class="bi <?= $ic ?> me-1"></i><?= $lb ?></span>
                            </label></div>
                        <?php endforeach; ?>
                    </div>

                    <div class="mb-3" id="addressRow" <?= $old['order_type'] === 'delivery' ? '' : 'hidden' ?>> <!-- يظهر عند اختيار التوصيل (JS) -->
                        <label class="form-label" for="address">Alamat pengantaran *</label>
                        <input class="form-control" id="address" name="address" value="<?= e($old['address']) ?>" maxlength="255" placeholder="Kota, kecamatan, jalan, nomor rumah">
                    </div>

                    <div class="mb-4">
                        <label class="form-label" for="notes">Catatan (opsional)</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3" maxlength="500" placeholder="Contoh: gula sedikit, susu oat..."><?= e($old['notes']) ?></textarea>
                    </div>

                    <button class="btn btn-primary btn-lg w-100 rounded-pill" type="submit"><i class="bi bi-check2-circle me-1"></i>Konfirmasi Pesanan</button>
                    <p class="small text-body-secondary text-center mt-2 mb-0">Pembayaran di tempat (COD / bayar di kasir)</p>
                </div></form>
            </div>

            <div class="col-lg-5"> <!-- ملخص الطلب بجانب النموذج -->
                <div class="card border-0 shadow-sm sticky-summary"><div class="card-body p-4">
                    <h5 class="mb-3">Pesananmu</h5>
                    <?php foreach ($cart['items'] as $it): ?>
                        <div class="d-flex justify-content-between py-1"><span><?= e($it['name']) ?> × <?= (int)$it['qty'] ?></span><b><?= e(money($it['line_total'])) ?></b></div>
                    <?php endforeach; ?>
                    <hr>
                    <div class="d-flex justify-content-between py-1"><span>Subtotal</span><b><?= e(money($cart['subtotal'])) ?></b></div>
                    <div class="d-flex justify-content-between py-1"><span>Ongkos kirim</span>
                        <!-- data-* يستخدمها JS لتحديث الإجمالي مباشرة عند تغيير نوع الطلب -->
                        <b id="feeValue" data-fee="<?= (int)DELIVERY_FEE ?>" data-free="<?= (int)FREE_DELIVERY_OVER ?>" data-sub="<?= (int)$cart['subtotal'] ?>"><?= e(money($fee)) ?></b></div>
                    <div class="d-flex justify-content-between pt-3 mt-2 border-top fs-5"><span>Total</span><b class="text-primary" id="grandTotal"><?= e(money($cart['subtotal'] + $fee)) ?></b></div>
                </div></div>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
