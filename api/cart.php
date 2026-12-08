<?php
/**
 * واجهة السلة (AJAX) — ترجع JSON
 * الإجراءات المدعومة: add (إضافة) | set (تحديد كمية) | remove (حذف) | summary (ملخص)
 */
require_once __DIR__ . '/../includes/app.php';

// نقبل طلبات POST فقط
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_out(['ok' => false, 'error' => 'Method not allowed'], 405);
}
// التحقق من رمز الحماية (من الحقل أو من ترويسة X-CSRF-TOKEN)
$sent = $_POST['csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
if (!hash_equals($_SESSION['csrf'] ?? '', (string)$sent)) {
    json_out(['ok' => false, 'error' => 'Sesi berakhir, muat ulang halaman.'], 419);
}

$action = $_POST['action'] ?? '';   // نوع العملية
$id  = (int)($_POST['id'] ?? 0);    // رقم المنتج
$qty = (int)($_POST['qty'] ?? 1);   // الكمية

// قبل أي عملية على منتج نتأكد أنه موجود ومتوفر (دالة get من الكلاس)
$prod = null;
if (in_array($action, ['add', 'set', 'remove'], true)) {
    $prod = db_get('products', ['id' => $id, 'is_available' => 1]);
    if (!$prod && $action !== 'remove') {
        json_out(['ok' => false, 'error' => 'Menu ini sedang tidak tersedia.'], 404);
    }
}

switch ($action) {
    case 'add':      // إضافة للسلة
        cart_add($id, $qty);
        $msg = '«' . $prod['name'] . '» ditambahkan ke keranjang';
        break;
    case 'set':      // تغيير الكمية
        cart_set($id, $qty);
        $msg = 'Jumlah diperbarui';
        break;
    case 'remove':   // حذف من السلة
        cart_set($id, 0);
        $msg = 'Menu dihapus dari keranjang';
        break;
    case 'summary':  // ملخص فقط
        $msg = '';
        break;
    default:
        json_out(['ok' => false, 'error' => 'Aksi tidak dikenal'], 400);
}

// نرسل حالة السلة الجديدة إلى المتصفح ليحدّث الأرقام
$d = cart_details();
$lines = [];
foreach ($d['items'] as $it) {
    $lines[$it['id']] = ['qty' => $it['qty'], 'total' => money($it['line_total'])];
}
json_out([
    'ok'       => true,
    'message'  => $msg,
    'count'    => $d['count'],              // عدد القطع (للشارة فوق أيقونة السلة)
    'subtotal' => money($d['subtotal']),    // المجموع الفرعي
    'lines'    => $lines,                   // مجموع كل سطر
]);
