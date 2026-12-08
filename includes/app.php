<?php
/**
 * ملف الإعدادات والدوال المساعدة للموقع
 * - الاتصال بقاعدة البيانات يتم عبر كلاس Database الموجود في config.php (كما طلب المحاضر)
 * - كل عمليات CRUD في الموقع تمرّ عبر دوال الكلاس: show / get / getWhere / countWhere / insert / save / del / sql
 */
require_once __DIR__ . '/../config.php'; // نحمّل كلاس Database الخاص بالمحاضرات

// ---------- إعدادات الموقع (تظهر في الصفحات) ----------
define('SITE_NAME', 'Coffee Corner');                        // اسم الكافيه
define('SITE_TAGLINE', 'Kopi diseduh dengan cinta');          // الشعار
define('CURRENCY', 'Rp');                                     // رمز العملة
define('DELIVERY_FEE', 8000);                                 // رسوم التوصيل
define('FREE_DELIVERY_OVER', 150000);                         // التوصيل مجاني فوق هذا المبلغ
define('CONTACT_PHONE', '+62 812-0000-0000');                 // هاتف الكافيه
define('CONTACT_EMAIL', 'info@coffeecorner.id');             // بريد الكافيه
define('CONTACT_ADDRESS', 'Jl. Merdeka No. 10, Malang, Jawa Timur'); // العنوان
define('OPEN_HOURS', 'Setiap hari, 08.00 - 23.00 WIB');       // ساعات العمل
define('UPLOAD_DIR', __DIR__ . '/../uploads/');               // مجلد صور المنتجات
define('MAX_UPLOAD_MB', 2);                                   // أقصى حجم للصورة

// ---------- بدء الجلسة (للسلة وتسجيل الدخول) ----------
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}
date_default_timezone_set('Asia/Jakarta'); // توقيت إندونيسيا الغربي

// ---------- حساب مسار الموقع تلقائياً (مثلاً /kafe) ----------
$docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
$thisDir = realpath(__DIR__ . '/..');
$base = '';
if ($docRoot && $thisDir && strpos($thisDir, $docRoot) === 0) {
    $base = str_replace('\\', '/', substr($thisDir, strlen($docRoot)));
}
define('BASE_URL', rtrim($base, '/'));

/* =====================================================
   الجزء 1: التعامل مع قاعدة البيانات عبر كلاس Database
   ===================================================== */

// إنشاء كائن واحد من الكلاس وإعادة استخدامه في كل الصفحات
function db(): Database
{
    static $d = null;
    if ($d === null) {
        $d = new Database();
        try {
            $d->sql('SELECT 1'); // اختبار الاتصال (الكلاس لا يوقف الصفحة عند فشل الاتصال)
        } catch (Throwable $ex) {
            http_response_code(500);
            die('<div style="font-family:sans-serif;padding:2rem"><h2>Koneksi database gagal</h2>'
                . '<p>Pastikan MySQL menyala, file <b>database.sql</b> sudah diimpor (database <b>cafe_db</b>), dan data koneksi di <b>config.php</b> benar (host, username, password, dbname).</p>'
                . '<p style="color:#888">XAMPP / Laragon biasanya: username <b>root</b>, password <b>kosong</b>.</p></div>'); // رسالة الخطأ عند فشل الاتصال
        }
    }
    return $d;
}

// تهريب القيم قبل وضعها في الاستعلام: كلاس Database يلصق القيم داخل نص SQL مباشرة
// لذلك نمرّر كل قيمة من المستخدم عبر هذه الدالة لمنع هجمات SQL Injection
function esc($v): string
{
    return addslashes((string)$v);
}
function esc_arr(array $a): array
{
    return array_map('esc', $a);
}
// قيمة نصية جاهزة للاستخدام داخل استعلام sql() الخام: 'abc'
function q($v): string
{
    return "'" . addslashes((string)$v) . "'";
}

// ---- دوال مختصرة تستدعي دوال الكلاس مع التهريب ----
function db_all(string $table, array $where = []): array   // كل الصفوف (show) أو بشرط (getWhere)
{
    return $where ? db()->getWhere($table, esc_arr($where)) : db()->show($table);
}
function db_get(string $table, array $where): ?array       // صف واحد (get) أو null
{
    $r = db()->get($table, esc_arr($where));
    return $r ?: null;
}
function db_count(string $table, array $where): int        // عدد الصفوف (countWhere)
{
    return (int)db()->countWhere($table, esc_arr($where));
}
function db_insert(string $table, array $data): bool       // إضافة (insert يستخدم prepared statements)
{
    return db()->insert($table, $data) === 1;
}
function db_update(string $table, array $set, array $where): bool // تعديل (save)
{
    return db()->save($table, esc_arr($set), esc_arr($where)) === 1;
}
function db_delete(string $table, array $where): int      // حذف (del)
{
    return (int)db()->del($table, esc_arr($where));
}
function db_sql(string $sql): array                        // استعلام خام (sql) للتقارير والـ JOIN
{
    return db()->sql($sql);
}
function db_last_id(): int                                 // رقم آخر صف أُضيف
{
    $r = db()->sql('SELECT LAST_INSERT_ID() AS id');
    return (int)($r[0]['id'] ?? 0);
}

/* =====================================================
   الجزء 2: دوال عامة
   ===================================================== */

// تنظيف النص قبل عرضه في HTML (يمنع XSS)
function e($v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
// رابط داخل المشروع
function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}
// تحويل لصفحة أخرى
function redirect(string $path): void
{
    header('Location: ' . (preg_match('#^https?://#', $path) ? $path : url($path)));
    exit;
}
// تنسيق السعر: 25000 => Rp 25.000
function money($n): string
{
    return CURRENCY . ' ' . number_format((float)$n, 0, ',', '.');
}
// قراءة قيمة نصية من POST
function post(string $key, string $default = ''): string
{
    return trim((string)($_POST[$key] ?? $default));
}
// ترجمة الحالات
function status_label(string $s): string
{
    return [
        'pending' => 'Menunggu', 'preparing' => 'Diproses', 'ready' => 'Siap',
        'completed' => 'Selesai', 'cancelled' => 'Dibatalkan', 'confirmed' => 'Dikonfirmasi',
    ][$s] ?? $s;
}
// لون شارة Bootstrap لكل حالة
function status_color(string $s): string
{
    return [
        'pending' => 'warning', 'preparing' => 'info', 'ready' => 'primary',
        'completed' => 'success', 'confirmed' => 'success', 'cancelled' => 'danger',
    ][$s] ?? 'secondary';
}
function status_badge(string $s): string
{
    return '<span class="badge text-bg-' . status_color($s) . ' rounded-pill">' . e(status_label($s)) . '</span>';
}
function order_type_label(string $t): string
{
    return ['delivery' => 'Diantar', 'pickup' => 'Ambil di kafe', 'dine_in' => 'Makan di tempat'][$t] ?? $t;
}
function valid_phone(string $p): bool
{
    return (bool)preg_match('/^[0-9+\-\s()]{7,20}$/', $p);
}
function stars(int $n): string
{
    $n = max(0, min(5, $n));
    return str_repeat('★', $n) . str_repeat('☆', 5 - $n);
}
function json_out(array $data, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// رسائل التنبيه (تظهر مرة واحدة)
function flash(?string $type = null, ?string $msg = null)
{
    if ($type !== null) {
        $_SESSION['flash'][] = ['type' => $type, 'msg' => $msg];
        return null;
    }
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

/* ---------- الحماية من CSRF ---------- */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}
function csrf_verify(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $sent = $_POST['csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
        if (!hash_equals($_SESSION['csrf'] ?? '', (string)$sent)) {
            http_response_code(419);
            die('Sesi berakhir. Silakan kembali dan coba lagi.');
        }
    }
}

/* =====================================================
   الجزء 3: المستخدمون وتسجيل الدخول
   ===================================================== */
function current_user(): ?array
{
    static $loaded = false, $user = null;
    if (!$loaded) {
        $loaded = true;
        if (!empty($_SESSION['user_id'])) {
            $user = db_get('users', ['id' => (int)$_SESSION['user_id']]); // دالة get من الكلاس
            if (!$user) {
                unset($_SESSION['user_id']);
            }
        }
    }
    return $user;
}
function is_admin(): bool
{
    $u = current_user();
    return $u && $u['role'] === 'admin';
}
function require_login(): void
{
    if (!current_user()) {
        flash('warning', 'Silakan masuk terlebih dahulu.');
        $_SESSION['after_login'] = $_SERVER['REQUEST_URI'] ?? '';
        redirect('login.php');
    }
}
function require_admin(): void
{
    if (!is_admin()) {
        redirect('admin/login.php');
    }
}
function login_user(int $id): void
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = $id;
}

/* =====================================================
   الجزء 4: سلة المشتريات (مخزنة في الجلسة: رقم المنتج => الكمية)
   ===================================================== */
function cart_raw(): array
{
    return $_SESSION['cart'] ?? [];
}
function cart_count(): int
{
    return array_sum(cart_raw());
}
function cart_add(int $id, int $qty = 1): void
{
    $cart = cart_raw();
    $cart[$id] = min(50, ($cart[$id] ?? 0) + max(1, min(50, $qty)));
    $_SESSION['cart'] = $cart;
}
function cart_set(int $id, int $qty): void
{
    $cart = cart_raw();
    if ($qty <= 0) {
        unset($cart[$id]);
    } else {
        $cart[$id] = min(50, $qty);
    }
    $_SESSION['cart'] = $cart;
}
function cart_clear(): void
{
    unset($_SESSION['cart']);
}
// تفاصيل السلة من قاعدة البيانات
function cart_details(): array
{
    $cart = cart_raw();
    $out = ['items' => [], 'subtotal' => 0, 'count' => 0];
    if (!$cart) {
        return $out;
    }
    $ids = implode(',', array_map('intval', array_keys($cart))); // أرقام صحيحة فقط (آمنة)
    $rows = db_sql("SELECT p.*, c.icon AS cat_icon FROM products p
                    LEFT JOIN categories c ON c.id = p.category_id
                    WHERE p.is_available = 1 AND p.id IN ($ids)");
    $found = [];
    foreach ($rows as $r) {
        $found[(int)$r['id']] = $r;
    }
    foreach ($cart as $id => $qty) {
        if (!isset($found[$id])) {            // المنتج لم يعد متوفراً
            unset($_SESSION['cart'][$id]);
            continue;
        }
        $p = $found[$id];
        $p['qty'] = (int)$qty;
        $p['line_total'] = $p['price'] * $qty;
        $out['items'][] = $p;
        $out['subtotal'] += $p['line_total'];
        $out['count'] += $qty;
    }
    return $out;
}
function delivery_fee_for($subtotal, string $type): int
{
    if ($type !== 'delivery') {
        return 0;
    }
    return $subtotal >= FREE_DELIVERY_OVER ? 0 : DELIVERY_FEE;
}

/* =====================================================
   الجزء 5: عرض المنتج ورفع الصور
   ===================================================== */
// صورة المنتج إن وُجدت، وإلا أيقونة القسم داخل مربع ملوّن
function product_visual(array $p): string
{
    if (!empty($p['image']) && is_file(UPLOAD_DIR . $p['image'])) {
        return '<img src="' . e(url('uploads/' . $p['image'])) . '" alt="' . e($p['name']) . '" loading="lazy">';
    }
    $icon = $p['cat_icon'] ?? 'bi-cup-hot';
    if (!preg_match('/^bi-[a-z0-9-]+$/', $icon)) {
        $icon = 'bi-cup-hot';
    }
    return '<i class="bi ' . e($icon) . ' icon-art" aria-hidden="true"></i>';
}
// رفع صورة بشكل آمن
function handle_image_upload(string $field, ?string &$error = null): ?string
{
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    $f = $_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK) {
        $error = 'Terjadi kesalahan saat mengunggah gambar.';
        return null;
    }
    if ($f['size'] > MAX_UPLOAD_MB * 1024 * 1024) {
        $error = 'Ukuran gambar melebihi ' . MAX_UPLOAD_MB . ' MB.';
        return null;
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']); // نوع الملف الحقيقي
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
    if (!isset($allowed[$mime])) {
        $error = 'Format file tidak diizinkan (hanya JPG, PNG, WEBP, GIF).';
        return null;
    }
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }
    $name = bin2hex(random_bytes(8)) . '.' . $allowed[$mime]; // اسم عشوائي آمن
    if (!move_uploaded_file($f['tmp_name'], UPLOAD_DIR . $name)) {
        $error = 'Gagal menyimpan gambar di server.';
        return null;
    }
    return $name;
}
function delete_image(?string $name): void
{
    if ($name && preg_match('/^[a-f0-9]{16}\.(jpg|png|webp|gif)$/', $name) && is_file(UPLOAD_DIR . $name)) {
        @unlink(UPLOAD_DIR . $name);
    }
}
