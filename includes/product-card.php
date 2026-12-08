<?php /* بطاقة منتج تُستخدم في عدة صفحات — تتوقع المتغير $p (صف المنتج مع cat_icon و cat_name) */ ?>
<div class="col product-item" data-cat="<?= (int)$p['category_id'] ?>" data-name="<?= e(mb_strtolower($p['name'])) ?>"> <!-- data-* للفلترة والبحث في JS -->
    <div class="card product-card h-100 border-0 shadow-sm reveal">
        <a class="product-img" href="<?= e(url('product.php?id=' . (int)$p['id'])) ?>"> <!-- الصورة مع رابط التفاصيل -->
            <?= product_visual($p) ?>
            <?php if (!empty($p['is_featured'])): ?><span class="badge text-bg-warning position-absolute top-0 start-0 m-2"><i class="bi bi-star-fill me-1"></i>Favorit</span><?php endif; ?> <!-- شارة المميز -->
        </a>
        <div class="card-body d-flex flex-column">
            <small class="text-primary fw-semibold text-uppercase"><?= e($p['cat_name'] ?? '') ?></small>
            <h5 class="card-title mb-1"><a class="text-decoration-none text-reset stretched-link-off" href="<?= e(url('product.php?id=' . (int)$p['id'])) ?>"><?= e($p['name']) ?></a></h5>
            <p class="card-text text-body-secondary small flex-grow-1"><?= e(mb_strimwidth((string)$p['description'], 0, 70, '…')) ?></p>
            <div class="d-flex justify-content-between align-items-center mt-2">
                <span class="fw-bold fs-5"><?= e(money($p['price'])) ?></span> <!-- السعر -->
                <button type="button" class="btn btn-primary btn-sm rounded-pill js-add-cart" data-id="<?= (int)$p['id'] ?>"><i class="bi bi-plus-lg me-1"></i>Keranjang</button> <!-- زر الإضافة (يعالجه JS) -->
            </div>
        </div>
    </div>
</div>
