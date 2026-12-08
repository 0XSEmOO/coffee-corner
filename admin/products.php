<?php
// إدارة المنتجات (CRUD): عرض + تفعيل/تعطيل + حذف — كلها عبر كلاس Database
require_once __DIR__ . '/../includes/app.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // معالجة الإجراءات قبل أي HTML
    csrf_verify();
    $id = (int)post('id');
    $action = post('action');
    $p = db_get('products', ['id' => $id]); // get: نقرأ المنتج أولاً
    if ($p && $action === 'toggle') { // تبديل التوفر (متوفر <-> غير متوفر) بدالة save
        db_update('products', ['is_available' => $p['is_available'] ? 0 : 1], ['id' => $id]);
        flash('success', 'Status ketersediaan diperbarui.');
    } elseif ($p && $action === 'feature') { // تبديل كونه "مميزاً"
        db_update('products', ['is_featured' => $p['is_featured'] ? 0 : 1], ['id' => $id]);
        flash('success', 'Status favorit diperbarui.');
    } elseif ($p && $action === 'delete') { // حذف المنتج مع صورته بدالة del
        delete_image($p['image']);
        db_delete('products', ['id' => $id]);
        flash('success', 'Menu berhasil dihapus.');
    }
    redirect('admin/products.php');
}

// كل المنتجات مع اسم القسم وأيقونته
$products = db_sql('SELECT p.*, c.name AS cat_name, c.icon AS cat_icon FROM products p
                    LEFT JOIN categories c ON c.id = p.category_id ORDER BY p.id DESC');

$adminTitle = 'Menu / Produk';
require __DIR__ . '/includes/header.php';
?>
<div class="panel">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <div class="input-group" style="max-width:320px"> <!-- بحث فوري داخل الجدول -->
            <span class="input-group-text bg-transparent"><i class="bi bi-search"></i></span>
            <input class="form-control" type="search" placeholder="Cari menu..." data-table-filter="#productsTable">
        </div>
        <a class="btn btn-primary rounded-pill px-4" href="<?= e(url('admin/product-form.php')) ?>"><i class="bi bi-plus-lg me-1"></i>Tambah Menu</a>
    </div>
    <div class="table-responsive"><table class="table align-middle" id="productsTable">
        <thead><tr><th></th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Favorit</th><th>Tersedia</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($products as $p): ?>
            <tr>
                <td><div class="thumb-sm"><?= product_visual($p) ?></div></td>
                <td><b><?= e($p['name']) ?></b></td>
                <td><i class="bi <?= e($p['cat_icon'] ?? 'bi-tag') ?> me-1"></i><?= e($p['cat_name'] ?? '-') ?></td>
                <td><?= e(money($p['price'])) ?></td>
                <td>
                    <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><input type="hidden" name="action" value="feature">
                        <button class="btn btn-sm rounded-pill <?= $p['is_featured'] ? 'btn-warning' : 'btn-outline-secondary' ?>"><?= $p['is_featured'] ? '⭐ Ya' : 'Tidak' ?></button></form>
                </td>
                <td>
                    <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><input type="hidden" name="action" value="toggle">
                        <button class="btn btn-sm rounded-pill <?= $p['is_available'] ? 'btn-success' : 'btn-outline-danger' ?>"><?= $p['is_available'] ? 'Tersedia' : 'Habis' ?></button></form>
                </td>
                <td class="text-end text-nowrap">
                    <a class="btn btn-sm btn-outline-primary" href="<?= e(url('admin/product-form.php?id=' . (int)$p['id'])) ?>"><i class="bi bi-pencil"></i></a>
                    <form method="post" class="d-inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><input type="hidden" name="action" value="delete">
                        <button class="btn btn-sm btn-outline-danger" data-confirm="Hapus menu ini secara permanen?"><i class="bi bi-trash"></i></button></form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$products): ?><tr><td colspan="7" class="text-center text-body-secondary">Tidak ada menu.</td></tr><?php endif; ?>
        </tbody>
    </table></div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
