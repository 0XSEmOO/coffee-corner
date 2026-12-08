<?php
// تفاصيل طلب واحد في لوحة التحكم
require_once __DIR__ . '/../includes/app.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$o = db_get('orders', ['id' => $id]); // get
if (!$o) {
    flash('danger', 'Pesanan tidak ditemukan.');
    redirect('admin/orders.php');
}

$statuses = ['pending', 'preparing', 'ready', 'completed', 'cancelled'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') { // تغيير الحالة أو حذف الطلب
    csrf_verify();
    if (post('action') === 'delete') {
        db_delete('orders', ['id' => $id]); // del (عناصر الطلب تُحذف تلقائياً بسبب ON DELETE CASCADE)
        flash('success', 'Pesanan dihapus.');
        redirect('admin/orders.php');
    }
    if (in_array(post('status'), $statuses, true)) {
        db_update('orders', ['status' => post('status')], ['id' => $id]); // save
        flash('success', 'Status pesanan diperbarui.');
    }
    redirect('admin/order-view.php?id=' . $id);
}

$items = db_all('order_items', ['order_id' => $id]); // getWhere

$adminTitle = 'Pesanan #' . $id;
require __DIR__ . '/includes/header.php';
?>
<div class="row g-3">
    <div class="col-lg-7"><div class="panel"> <!-- عناصر الطلب -->
        <h6 class="fw-bold mb-3">Item Pesanan</h6>
        <div class="table-responsive"><table class="table align-middle mb-0">
            <thead><tr><th>Menu</th><th>Harga</th><th>Jumlah</th><th class="text-end">Subtotal</th></tr></thead>
            <tbody>
            <?php foreach ($items as $it): ?>
                <tr><td><?= e($it['product_name']) ?></td><td><?= e(money($it['price'])) ?></td><td><?= (int)$it['quantity'] ?></td><td class="text-end"><?= e(money($it['price'] * $it['quantity'])) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr><td colspan="3">Subtotal</td><td class="text-end"><?= e(money($o['subtotal'])) ?></td></tr>
                <tr><td colspan="3">Ongkos kirim</td><td class="text-end"><?= e(money($o['delivery_fee'])) ?></td></tr>
                <tr class="fs-5"><td colspan="3"><b>Total</b></td><td class="text-end text-primary"><b><?= e(money($o['total'])) ?></b></td></tr>
            </tfoot>
        </table></div>
    </div></div>

    <div class="col-lg-5"><div class="panel"> <!-- بيانات العميل وتغيير الحالة -->
        <h6 class="fw-bold mb-3">Data Pelanggan</h6>
        <dl class="row mb-3">
            <dt class="col-4 text-body-secondary fw-normal">Nama</dt><dd class="col-8"><?= e($o['customer_name']) ?></dd>
            <dt class="col-4 text-body-secondary fw-normal">Telepon</dt><dd class="col-8"><a href="tel:<?= e($o['phone']) ?>"><?= e($o['phone']) ?></a></dd>
            <dt class="col-4 text-body-secondary fw-normal">Jenis</dt><dd class="col-8"><?= e(order_type_label($o['order_type'])) ?></dd>
            <?php if ($o['address'] !== ''): ?><dt class="col-4 text-body-secondary fw-normal">Alamat</dt><dd class="col-8"><?= e($o['address']) ?></dd><?php endif; ?>
            <?php if ($o['notes'] !== ''): ?><dt class="col-4 text-body-secondary fw-normal">Catatan</dt><dd class="col-8"><?= e($o['notes']) ?></dd><?php endif; ?>
            <dt class="col-4 text-body-secondary fw-normal">Waktu</dt><dd class="col-8"><?= e(date('d/m/Y H:i', strtotime($o['created_at']))) ?></dd>
            <dt class="col-4 text-body-secondary fw-normal">Status</dt><dd class="col-8"><?= status_badge($o['status']) ?></dd>
        </dl>
        <form method="post" class="d-flex gap-2 mb-3">
            <?= csrf_field() ?>
            <select class="form-select" name="status">
                <?php foreach ($statuses as $s): ?>
                    <option value="<?= $s ?>" <?= $o['status'] === $s ? 'selected' : '' ?>><?= e(status_label($s)) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn btn-primary text-nowrap">Ubah Status</button>
        </form>
        <form method="post" class="d-flex gap-2">
            <?= csrf_field() ?><input type="hidden" name="action" value="delete">
            <a class="btn btn-outline-secondary" href="<?= e(url('admin/orders.php')) ?>">← Kembali</a>
            <button class="btn btn-outline-danger" data-confirm="Hapus pesanan ini secara permanen?"><i class="bi bi-trash me-1"></i>Hapus Pesanan</button>
        </form>
    </div></div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
