<?php
// إدارة الأقسام (CRUD): إضافة + تعديل + حذف — عبر كلاس Database
require_once __DIR__ . '/../includes/app.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = post('action');
    $name = post('name');
    $icon = post('icon') ?: 'bi-cup-hot';
    $sort = (int)post('sort_order');
    $iconOk = (bool)preg_match('/^bi-[a-z0-9-]{1,36}$/', $icon); // اسم أيقونة Bootstrap صحيح فقط

    if (in_array($action, ['add', 'update'], true) && (mb_strlen($name) < 2 || mb_strlen($name) > 80 || !$iconOk)) {
        flash('danger', 'Nama kategori harus 2–80 karakter dan ikon harus berformat bi-nama-ikon.');
    } elseif ($action === 'add') { // إضافة قسم (insert)
        db_insert('categories', ['name' => $name, 'icon' => $icon, 'sort_order' => $sort]);
        flash('success', 'Kategori ditambahkan.');
    } elseif ($action === 'update') { // تعديل قسم (save)
        db_update('categories', ['name' => $name, 'icon' => $icon, 'sort_order' => $sort], ['id' => (int)post('id')]);
        flash('success', 'Kategori diperbarui.');
    } elseif ($action === 'delete') { // حذف قسم (del) بشرط ألا يحتوي منتجات
        $id = (int)post('id');
        if (db_count('products', ['category_id' => $id]) > 0) { // countWhere
            flash('danger', 'Kategori tidak bisa dihapus karena masih memiliki menu. Pindahkan atau hapus menunya dulu.');
        } else {
            db_delete('categories', ['id' => $id]);
            flash('success', 'Kategori dihapus.');
        }
    }
    redirect('admin/categories.php');
}

$cats = db()->show('categories');
usort($cats, fn($a, $b) => $a['sort_order'] <=> $b['sort_order']);
$adminTitle = 'Kategori';
require __DIR__ . '/includes/header.php';
?>
<div class="row g-3">
    <div class="col-lg-8"><div class="panel"> <!-- قائمة الأقسام (كل صف نموذج تعديل) -->
        <h6 class="fw-bold mb-3">Daftar Kategori</h6>
        <?php foreach ($cats as $c): ?>
            <form method="post" class="row g-2 align-items-center py-2 border-bottom">
                <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                <div class="col-auto"><span class="brand-mark" style="width:40px;height:40px"><i class="bi <?= e($c['icon']) ?>"></i></span></div>
                <div class="col"><input class="form-control" name="name" value="<?= e($c['name']) ?>" required aria-label="Nama"></div>
                <div class="col-md-3"><input class="form-control" name="icon" value="<?= e($c['icon']) ?>" list="iconList" aria-label="Ikon"></div>
                <div class="col-2 col-md-1"><input class="form-control" type="number" name="sort_order" value="<?= (int)$c['sort_order'] ?>" aria-label="Urutan" title="Urutan"></div>
                <div class="col-auto text-nowrap">
                    <button class="btn btn-sm btn-outline-primary" name="action" value="update"><i class="bi bi-check-lg"></i></button>
                    <button class="btn btn-sm btn-outline-danger" name="action" value="delete" data-confirm="Hapus kategori ini?"><i class="bi bi-trash"></i></button>
                </div>
            </form>
        <?php endforeach; ?>
        <?php if (!$cats): ?><p class="text-body-secondary mb-0">Belum ada kategori.</p><?php endif; ?>
    </div></div>

    <div class="col-lg-4"><form method="post" class="panel"> <!-- إضافة قسم جديد -->
        <h6 class="fw-bold mb-3">Tambah Kategori</h6>
        <?= csrf_field() ?><input type="hidden" name="action" value="add">
        <div class="mb-3"><label class="form-label">Nama</label><input class="form-control" name="name" required maxlength="80"></div>
        <div class="mb-3"><label class="form-label">Ikon (Bootstrap Icons)</label><input class="form-control" name="icon" value="bi-cup-hot" list="iconList">
            <div class="form-text">Pilih dari daftar atau cari nama ikon di <a href="https://icons.getbootstrap.com" target="_blank" rel="noopener">icons.getbootstrap.com</a></div></div>
        <div class="mb-3"><label class="form-label">Urutan</label><input class="form-control" type="number" name="sort_order" value="<?= count($cats) + 1 ?>"></div>
        <button class="btn btn-primary rounded-pill px-4" type="submit">Tambah</button>
    </form></div>
</div>
<datalist id="iconList"> <!-- اقتراحات أيقونات -->
    <?php foreach (['bi-cup-hot', 'bi-cup-straw', 'bi-snow2', 'bi-cake2', 'bi-basket2', 'bi-egg-fried', 'bi-cup', 'bi-fire', 'bi-droplet', 'bi-heart', 'bi-gift', 'bi-star'] as $ic): ?><option value="<?= $ic ?>"><?php endforeach; ?>
</datalist>
<?php require __DIR__ . '/includes/footer.php'; ?>
