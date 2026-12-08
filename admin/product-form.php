<?php
// نموذج إضافة / تعديل منتج (مع رفع صورة) — insert و save من كلاس Database
require_once __DIR__ . '/../includes/app.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);   // إن وُجد رقم => وضع التعديل
$product = null;
if ($id) {
    $product = db_get('products', ['id' => $id]); // get
    if (!$product) {
        flash('danger', 'Menu tidak ditemukan.');
        redirect('admin/products.php');
    }
}
$cats = db()->show('categories'); // show: الأقسام للقائمة المنسدلة
$errors = [];
$form = [ // القيم الظاهرة في النموذج
    'name'         => $product['name'] ?? '',
    'category_id'  => $product['category_id'] ?? '',
    'price'        => $product['price'] ?? '',
    'description'  => $product['description'] ?? '',
    'is_featured'  => $product['is_featured'] ?? 0,
    'is_available' => $product['is_available'] ?? 1,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $form['name'] = post('name');
    $form['category_id'] = post('category_id');
    $form['price'] = post('price');
    $form['description'] = post('description');
    $form['is_featured'] = isset($_POST['is_featured']) ? 1 : 0;
    $form['is_available'] = isset($_POST['is_available']) ? 1 : 0;

    // ---- التحقق ----
    if (mb_strlen($form['name']) < 2 || mb_strlen($form['name']) > 120) {
        $errors[] = 'Nama menu harus 2–120 karakter.';
    }
    if (!is_numeric($form['price']) || $form['price'] < 0 || $form['price'] > 99999999) {
        $errors[] = 'Harga tidak valid.';
    }
    if (!$form['category_id'] || !db_get('categories', ['id' => (int)$form['category_id']])) {
        $errors[] = 'Pilih kategori yang valid.';
    }
    $imgErr = null;
    $newImg = handle_image_upload('image', $imgErr); // رفع الصورة إن وُجدت
    if ($imgErr) {
        $errors[] = $imgErr;
    }

    if (!$errors) {
        $data = [
            'category_id' => (int)$form['category_id'], 'name' => $form['name'], 'description' => $form['description'],
            'price' => (int)$form['price'], 'is_featured' => $form['is_featured'], 'is_available' => $form['is_available'],
        ];
        if ($product) { // تعديل (save)
            $image = $product['image'];
            if ($newImg) {            // صورة جديدة => نحذف القديمة
                delete_image($image);
                $image = $newImg;
            } elseif (isset($_POST['remove_image'])) { // طلب حذف الصورة فقط
                delete_image($image);
                $image = '';
            }
            $data['image'] = $image;
            db_update('products', $data, ['id' => $id]);
            flash('success', 'Menu berhasil diperbarui.');
        } else { // إضافة (insert)
            $data['image'] = $newImg ?? '';
            db_insert('products', $data);
            flash('success', 'Menu baru berhasil ditambahkan.');
        }
        redirect('admin/products.php');
    } elseif ($newImg) {
        delete_image($newImg); // لا نترك صورة يتيمة عند وجود خطأ
    }
}

$adminTitle = $product ? 'Edit Menu' : 'Tambah Menu';
require __DIR__ . '/includes/header.php';
?>
<form method="post" enctype="multipart/form-data" class="panel" style="max-width:860px"> <!-- enctype ضروري لرفع الملفات -->
    <?= csrf_field() ?>
    <?php foreach ($errors as $er): ?><div class="alert alert-danger"><?= e($er) ?></div><?php endforeach; ?>

    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Nama menu *</label>
            <input class="form-control" name="name" value="<?= e($form['name']) ?>" required maxlength="120"></div>
        <div class="col-md-6"><label class="form-label">Kategori *</label>
            <select class="form-select" name="category_id" required>
                <option value="">— Pilih kategori —</option>
                <?php foreach ($cats as $c): ?>
                    <option value="<?= (int)$c['id'] ?>" <?= (string)$form['category_id'] === (string)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                <?php endforeach; ?>
            </select></div>
        <div class="col-md-6"><label class="form-label">Harga (Rp) *</label>
            <input class="form-control" type="number" name="price" value="<?= e($form['price']) ?>" min="0" step="500" required></div>
        <div class="col-md-6"><label class="form-label">Gambar (JPG/PNG/WEBP, maks <?= MAX_UPLOAD_MB ?> MB)</label>
            <input class="form-control" type="file" name="image" accept="image/*"></div>
        <?php if ($product && $product['image'] !== ''): ?> <!-- معاينة الصورة الحالية -->
            <div class="col-12 d-flex align-items-center gap-3">
                <div class="thumb-sm" style="width:90px;height:90px"><?= product_visual($product) ?></div>
                <div class="form-check"><input class="form-check-input" type="checkbox" name="remove_image" id="rmimg"><label class="form-check-label" for="rmimg">Hapus gambar saat ini</label></div>
            </div>
        <?php endif; ?>
        <div class="col-12"><label class="form-label">Deskripsi</label>
            <textarea class="form-control" name="description" rows="4"><?= e($form['description']) ?></textarea></div>
        <div class="col-12 d-flex flex-wrap gap-4">
            <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" name="is_featured" id="feat" <?= $form['is_featured'] ? 'checked' : '' ?>><label class="form-check-label" for="feat">Tampilkan sebagai menu favorit</label></div>
            <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" name="is_available" id="avail" <?= $form['is_available'] ? 'checked' : '' ?>><label class="form-check-label" for="avail">Tersedia</label></div>
        </div>
    </div>
    <div class="d-flex gap-2 mt-4">
        <button class="btn btn-primary rounded-pill px-4" type="submit"><i class="bi bi-check-lg me-1"></i>Simpan</button>
        <a class="btn btn-outline-secondary rounded-pill px-4" href="<?= e(url('admin/products.php')) ?>">Batal</a>
    </div>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
