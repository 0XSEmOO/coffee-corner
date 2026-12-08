<?php
// صفحة نجاح الطلب (الإيصال)
require_once __DIR__ . '/includes/app.php';

$id = (int)($_GET['id'] ?? 0);   // رقم الطلب من الرابط
$user = current_user();
$order = db_get('orders', ['id' => $id]); // دالة get من الكلاس

// يُسمح بالعرض لمن أنشأ الطلب في هذه الجلسة، أو لصاحب الطلب، أو للمدير
$allowed = $order && (
    ($_SESSION['last_order'] ?? 0) === $id ||
    ($user && ((int)$order['user_id'] === (int)$user['id'] || $user['role'] === 'admin'))
);
if (!$allowed) {
    redirect('index.php');
}
$items = db_all('order_items', ['order_id' => $id]); // عناصر الطلب (getWhere)

$pageTitle = 'Pesanan Diterima';
require __DIR__ . '/includes/header.php';
?>
<section class="section-pad">
    <div class="container" style="max-width:720px">
        <div class="card border-0 shadow text-center"><div class="card-body p-4 p-md-5">
            <div class="success-icon"><i class="bi bi-check-lg"></i></div>
            <h2 class="fw-bold">Terima kasih, <?= e($order['customer_name']) ?>!</h2>
            <p class="text-body-secondary">Pesanan <b>#<?= (int)$order['id'] ?></b> sudah kami terima dan sedang disiapkan.</p>

            <div class="text-start rounded-4 bg-soft p-4 mt-4"> <!-- الإيصال -->
                <?php foreach ($items as $it): ?>
                    <div class="d-flex justify-content-between py-1"><span><?= e($it['product_name']) ?> × <?= (int)$it['quantity'] ?></span><b><?= e(money($it['price'] * $it['quantity'])) ?></b></div>
                <?php endforeach; ?>
                <hr>
                <div class="d-flex justify-content-between"><span>Subtotal</span><b><?= e(money($order['subtotal'])) ?></b></div>
                <div class="d-flex justify-content-between"><span>Ongkos kirim</span><b><?= e(money($order['delivery_fee'])) ?></b></div>
                <div class="d-flex justify-content-between fs-5 mt-2 pt-2 border-top"><span>Total</span><b class="text-primary"><?= e(money($order['total'])) ?></b></div>
                <hr>
                <div class="d-flex justify-content-between"><span>Cara pengambilan</span><b><?= e(order_type_label($order['order_type'])) ?></b></div>
                <?php if ($order['address'] !== ''): ?><div class="d-flex justify-content-between"><span>Alamat</span><b><?= e($order['address']) ?></b></div><?php endif; ?>
                <div class="d-flex justify-content-between align-items-center"><span>Status</span><?= status_badge($order['status']) ?></div>
            </div>

            <div class="d-flex flex-wrap gap-2 justify-content-center mt-4 no-print">
                <a class="btn btn-primary rounded-pill px-4" href="<?= e(url('menu.php')) ?>">Pesan Lagi</a>
                <button class="btn btn-outline-secondary rounded-pill px-4" type="button" onclick="window.print()"><i class="bi bi-printer me-1"></i>Cetak</button> <!-- طباعة الإيصال -->
            </div>
        </div></div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
