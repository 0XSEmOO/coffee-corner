<?php
// صفحة سلة المشتريات
require_once __DIR__ . '/includes/app.php';

// دعم النماذج العادية (إن تعطّل JavaScript) — نعالجها قبل أي HTML
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = post('action');
    $id = (int)post('id');
    if ($action === 'remove') {
        cart_set($id, 0);                       // حذف منتج
    } elseif ($action === 'set') {
        cart_set($id, (int)post('qty', '1'));   // تغيير الكمية
    } elseif ($action === 'clear') {
        cart_clear();                           // تفريغ السلة
    }
    redirect('cart.php');                       // نعيد تحميل الصفحة لتجنب إعادة الإرسال
}

$pageTitle = 'Keranjang';
require __DIR__ . '/includes/header.php';
$cart = cart_details(); // محتويات السلة من قاعدة البيانات
?>
<section class="page-hero">
    <div class="container"><h1 class="fw-bold">Keranjang Belanja</h1><p class="mb-0">Periksa pesananmu sebelum checkout</p></div>
</section>

<section class="section-pad">
    <div class="container">
    <?php if (!$cart['items']): ?> <!-- حالة السلة الفارغة -->
        <div class="text-center py-5">
            <i class="bi bi-bag-x display-1 text-body-tertiary"></i>
            <h3 class="mt-3">Keranjangmu kosong</h3>
            <p class="text-body-secondary">Belum ada menu yang ditambahkan. Yuk lihat menu kami.</p>
            <a class="btn btn-primary btn-lg rounded-pill px-4" href="<?= e(url('menu.php')) ?>">Lihat Menu</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <div class="col-lg-8"> <!-- قائمة المنتجات في السلة -->
                <div class="card border-0 shadow-sm"><div class="card-body p-4">
                    <?php foreach ($cart['items'] as $it): ?>
                        <div class="cart-row d-flex flex-wrap align-items-center gap-3 py-3 border-bottom" data-row="<?= (int)$it['id'] ?>">
                            <div class="cart-thumb"><?= product_visual($it) ?></div>
                            <div class="flex-grow-1">
                                <b><?= e($it['name']) ?></b>
                                <small class="d-block text-body-secondary"><?= e(money($it['price'])) ?> / porsi</small>
                            </div>
                            <form method="post"> <!-- تغيير الكمية -->
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="set">
                                <input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
                                <div class="qty" data-qty data-id="<?= (int)$it['id'] ?>"> <!-- أزرار + و − يعالجها JS -->
                                    <button type="button" data-step="-1" aria-label="Kurangi">−</button>
                                    <input type="number" name="qty" value="<?= (int)$it['qty'] ?>" min="1" max="50" aria-label="Jumlah">
                                    <button type="button" data-step="1" aria-label="Tambah">+</button>
                                </div>
                                <noscript><button class="btn btn-sm btn-outline-primary">Perbarui</button></noscript>
                            </form>
                            <b class="text-end" style="min-width:110px" data-line="<?= (int)$it['id'] ?>"><?= e(money($it['line_total'])) ?></b> <!-- مجموع السطر -->
                            <form method="post"> <!-- حذف -->
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
                                <button class="btn btn-sm btn-outline-danger rounded-circle js-remove" type="submit" data-id="<?= (int)$it['id'] ?>" aria-label="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                    <form method="post" class="mt-3"> <!-- تفريغ السلة -->
                        <?= csrf_field() ?><input type="hidden" name="action" value="clear">
                        <button class="btn btn-sm btn-outline-secondary rounded-pill" type="submit" data-confirm="Kosongkan seluruh keranjang?"><i class="bi bi-x-circle me-1"></i>Kosongkan Keranjang</button>
                    </form>
                </div></div>
            </div>

            <div class="col-lg-4"> <!-- ملخص الطلب -->
                <div class="card border-0 shadow-sm sticky-summary"><div class="card-body p-4">
                    <h5 class="mb-3">Ringkasan Pesanan</h5>
                    <div class="d-flex justify-content-between mb-2"><span>Subtotal</span><b id="cartSubtotal"><?= e(money($cart['subtotal'])) ?></b></div>
                    <div class="d-flex justify-content-between mb-2"><span>Ongkos kirim</span><small class="text-body-secondary">Dihitung saat checkout</small></div>
                    <p class="small text-body-secondary">Gratis ongkir untuk pesanan di atas <?= e(money(FREE_DELIVERY_OVER)) ?></p>
                    <a class="btn btn-primary btn-lg w-100 rounded-pill mb-2" href="<?= e(url('checkout.php')) ?>">Checkout <i class="bi bi-arrow-right ms-1"></i></a>
                    <a class="btn btn-outline-secondary w-100 rounded-pill" href="<?= e(url('menu.php')) ?>">Lanjut Belanja</a>
                </div></div>
            </div>
        </div>
    <?php endif; ?>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
