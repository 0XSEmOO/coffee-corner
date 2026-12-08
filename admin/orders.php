<?php
// إدارة الطلبات: عرض + تصفية حسب الحالة + تغيير الحالة بسرعة
require_once __DIR__ . '/../includes/app.php';
require_admin();

$statuses = ['pending', 'preparing', 'ready', 'completed', 'cancelled']; // الحالات المسموحة

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $status = post('status');
    if (in_array($status, $statuses, true)) { // نتأكد أن الحالة من القائمة المسموحة
        db_update('orders', ['status' => $status], ['id' => (int)post('id')]); // save
        flash('success', 'Status pesanan diperbarui.');
    }
    redirect('admin/orders.php' . (isset($_GET['status']) ? '?status=' . urlencode($_GET['status']) : ''));
}

$filter = $_GET['status'] ?? '';
$all = array_reverse(db()->show('orders')); // الأحدث أولاً
$counts = array_fill_keys($statuses, 0);
foreach ($all as $o) {
    $counts[$o['status']] = ($counts[$o['status']] ?? 0) + 1;
}
$orders = in_array($filter, $statuses, true)
    ? array_values(array_filter($all, fn($o) => $o['status'] === $filter))   // تصفية حسب الحالة
    : $all;

$adminTitle = 'Pesanan';
require __DIR__ . '/includes/header.php';
?>
<div class="d-flex flex-wrap gap-2 mb-3"> <!-- أزرار التصفية -->
    <a class="btn btn-sm rounded-pill <?= $filter === '' ? 'btn-primary' : 'btn-outline-primary' ?>" href="<?= e(url('admin/orders.php')) ?>">Semua (<?= count($all) ?>)</a>
    <?php foreach ($statuses as $s): ?>
        <a class="btn btn-sm rounded-pill <?= $filter === $s ? 'btn-primary' : 'btn-outline-primary' ?>" href="<?= e(url('admin/orders.php?status=' . $s)) ?>"><?= e(status_label($s)) ?> (<?= (int)$counts[$s] ?>)</a>
    <?php endforeach; ?>
</div>

<div class="panel">
    <div class="input-group mb-3" style="max-width:320px">
        <span class="input-group-text bg-transparent"><i class="bi bi-search"></i></span>
        <input class="form-control" type="search" placeholder="Cari pesanan..." data-table-filter="#ordersTable">
    </div>
    <div class="table-responsive"><table class="table align-middle" id="ordersTable">
        <thead><tr><th>#</th><th>Pelanggan</th><th>Telepon</th><th>Jenis</th><th>Total</th><th>Waktu</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($orders as $o): ?>
            <tr>
                <td>#<?= (int)$o['id'] ?></td>
                <td><?= e($o['customer_name']) ?></td>
                <td><?= e($o['phone']) ?></td>
                <td><?= e(order_type_label($o['order_type'])) ?></td>
                <td><?= e(money($o['total'])) ?></td>
                <td><?= e(date('d/m H:i', strtotime($o['created_at']))) ?></td>
                <td>
                    <form method="post"> <!-- قائمة تغيير الحالة تُرسل تلقائياً عند التغيير -->
                        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$o['id'] ?>">
                        <select name="status" class="form-select form-select-sm rounded-pill text-bg-<?= e(status_color($o['status'])) ?>" style="min-width:130px" data-autosubmit>
                            <?php foreach ($statuses as $s): ?>
                                <option value="<?= $s ?>" <?= $o['status'] === $s ? 'selected' : '' ?>><?= e(status_label($s)) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                </td>
                <td><a class="btn btn-sm btn-outline-primary" href="<?= e(url('admin/order-view.php?id=' . (int)$o['id'])) ?>">Detail</a></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$orders): ?><tr><td colspan="8" class="text-center text-body-secondary">Tidak ada pesanan.</td></tr><?php endif; ?>
        </tbody>
    </table></div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
