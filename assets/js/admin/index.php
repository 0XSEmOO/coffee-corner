<?php
// لوحة التحكم الرئيسية: بطاقات إحصائيات وآخر الطلبات والأكثر مبيعاً
$adminTitle = 'Dasbor';
require __DIR__ . '/includes/header.php';

// نجلب كل الطلبات بدالة show من الكلاس ونحسب الأرقام في PHP (يعمل مع أي قاعدة بيانات)
$orders = db()->show('orders');
$today = date('Y-m-d');           // تاريخ اليوم
$month = date('Y-m');             // الشهر الحالي
$todayOrders = 0; $todayRev = 0; $monthRev = 0; $totalRev = 0;
$byStatus = ['pending' => 0, 'preparing' => 0, 'ready' => 0, 'completed' => 0, 'cancelled' => 0];
foreach ($orders as $o) {
    $d = substr($o['created_at'], 0, 10);
    if (isset($byStatus[$o['status']])) {
        $byStatus[$o['status']]++;
    }
    if ($d === $today) {
        $todayOrders++;
    }
    if ($o['status'] === 'cancelled') {   // الملغاة لا تُحسب في الدخل
        continue;
    }
    $totalRev += $o['total'];
    if ($d === $today) { $todayRev += $o['total']; }
    if (substr($d, 0, 7) === $month) { $monthRev += $o['total']; }
}

$products  = count(db()->show('products'));
$customers = db_count('users', ['role' => 'customer']);

// الأكثر مبيعاً (استعلام JOIN و GROUP BY عبر sql من الكلاس)
$top = db_sql("SELECT oi.product_name, SUM(oi.quantity) AS q FROM order_items oi
               JOIN orders o ON o.id = oi.order_id AND o.status <> 'cancelled'
               GROUP BY oi.product_name ORDER BY q DESC LIMIT 5");

// آخر 8 طلبات
$latest = array_slice(array_reverse($orders), 0, 8);

?>
<div class="row g-3 mb-4"> <!-- بطاقات الأرقام -->
    <?php foreach ([
        ['bi-receipt', 'bg-g1', $todayOrders, 'Pesanan hari ini'],
        ['bi-cash-coin', 'bg-g2', money($todayRev), 'Pendapatan hari ini'],
        ['bi-graph-up-arrow', 'bg-g3', money($monthRev), 'Pendapatan bulan ini'],
        ['bi-hourglass-split', 'bg-g4', $byStatus['pending'], 'Pesanan menunggu'],
        ['bi-cup-hot', 'bg-g5', $products, 'Total menu'],
        ['bi-people', 'bg-g6', $customers, 'Pelanggan'],
    ] as [$ic, $bg, $val, $label]): ?>
        <div class="col-6 col-xl-4">
            <div class="card stat-card"><div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon <?= $bg ?>"><i class="bi <?= $ic ?>"></i></div>
                <div><div class="fs-4 fw-bold lh-1"><?= e($val) ?></div><small class="text-body-secondary"><?= e($label) ?></small></div>
            </div></div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-3">
    <div class="col-lg-8"><div class="panel"> <!-- آخر الطلبات -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0">Pesanan Terbaru</h6>
            <a class="btn btn-sm btn-outline-primary rounded-pill" href="<?= e(url('admin/orders.php')) ?>">Lihat semua</a>
        </div>
        <div class="table-responsive"><table class="table align-middle mb-0">
            <thead><tr><th>#</th><th>Pelanggan</th><th>Jenis</th><th>Total</th><th>Status</th><th>Waktu</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($latest as $o): ?>
                <tr>
                    <td>#<?= (int)$o['id'] ?></td>
                    <td><?= e($o['customer_name']) ?></td>
                    <td><?= e(order_type_label($o['order_type'])) ?></td>
                    <td><?= e(money($o['total'])) ?></td>
                    <td><?= status_badge($o['status']) ?></td>
                    <td><?= e(date('d/m H:i', strtotime($o['created_at']))) ?></td>
                    <td><a href="<?= e(url('admin/order-view.php?id=' . (int)$o['id'])) ?>">Buka</a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$latest): ?><tr><td colspan="7" class="text-center text-body-secondary">Belum ada pesanan.</td></tr><?php endif; ?>
            </tbody>
        </table></div>
    </div></div>

    <div class="col-lg-4"><div class="panel h-100"> <!-- الأكثر مبيعاً -->
        <h6 class="fw-bold mb-3">Menu Terlaris</h6>
        <?php if (!$top): ?><p class="text-body-secondary">Belum ada data penjualan.</p><?php endif; ?>
        <?php foreach ($top as $i => $t): ?>
            <div class="d-flex align-items-center gap-3 py-2 border-bottom">
                <span class="top-rank"><?= $i + 1 ?></span>
                <span class="flex-grow-1"><?= e($t['product_name']) ?></span>
                <b><?= (int)$t['q'] ?> <small class="text-body-secondary fw-normal">terjual</small></b>
            </div>
        <?php endforeach; ?>
        <div class="mt-3 small text-body-secondary">Total pendapatan: <b class="text-body"><?= e(money($totalRev)) ?></b></div>
    </div></div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
