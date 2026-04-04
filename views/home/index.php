<?php
// views/home/index.php - Trang chủ
?>

<!-- Hero Banner -->
<div class="col-12 mb-5">
    <div class="rounded-4 text-white py-5 px-4 px-md-5"
         style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
                min-height: 280px; display:flex; align-items:center; justify-content:center; flex-direction:column;">
        <div class="text-center">
            <span class="badge rounded-pill mb-3" style="background:rgba(255,255,255,.15);font-size:.85rem;padding:6px 16px;">🔥 BST Mùa Hè 2026</span>
            <h1 class="display-5 fw-bold mb-3">🛍️ SHOP ÁO THỜI TRANG</h1>
            <p class="lead mb-4 opacity-75">Phong cách – Chất lượng – Giá tốt nhất thị trường</p>
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a href="<?= BASE_URL ?>?action=products" class="btn btn-warning btn-lg px-4 fw-bold shadow">
                    Xem Tất Cả Sản Phẩm →
                </a>
                <?php if ($featuredCategory): ?>
                <a href="<?= BASE_URL ?>?action=products&category_id=<?= $featuredCategory['id'] ?>"
                   class="btn btn-outline-light btn-lg px-4">
                    🔥 Hot: <?= htmlspecialchars($featuredCategory['name']) ?>
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Danh mục nổi bật -->
<?php if (!empty($categories)): ?>
<div class="col-12 mb-4">
    <h5 class="fw-bold mb-3">🏷️ Danh Mục</h5>
    <div class="d-flex gap-2 flex-wrap">
        <a href="<?= BASE_URL ?>?action=products"
           class="btn btn-dark btn-sm rounded-pill px-3">Tất cả</a>
        <?php foreach ($categories as $cat): ?>
            <a href="<?= BASE_URL ?>?action=products&category_id=<?= $cat['id'] ?>"
               class="btn btn-outline-dark btn-sm rounded-pill px-3">
                <?= htmlspecialchars($cat['name']) ?>
            </a>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Sản phẩm đang giảm giá -->
<?php if (!empty($saleProducts)): ?>
<div class="col-12 mb-2">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">🔥 Đang Giảm Giá</h4>
        <span class="badge bg-danger"><?= count($saleProducts) ?> sản phẩm</span>
    </div>
</div>
<?php foreach (array_slice($saleProducts, 0, 4) as $product): ?>
<div class="col-6 col-md-4 col-lg-3 mb-4">
    <div class="card h-100 shadow-sm border-0 product-card">
        <div class="position-relative overflow-hidden">
            <a href="<?= BASE_URL ?>?action=product-detail&slug=<?= $product['slug'] ?>">
                <?php if (!empty($product['image'])): ?>
                    <img src="<?= BASE_ASSETS_UPLOADS . $product['image'] ?>"
                         class="card-img-top" alt="<?= htmlspecialchars($product['name']) ?>"
                         style="height:220px; object-fit:cover;">
                <?php else: ?>
                    <div class="bg-light d-flex align-items-center justify-content-center" style="height:220px;">
                        <span class="text-muted fs-1">👕</span>
                    </div>
                <?php endif; ?>
            </a>
            <span class="badge-sale">SALE</span>
            <?php if ($product['price'] > 0): ?>
            <span style="position:absolute;top:10px;right:10px;background:#1a1a2e;color:#fff;
                         font-size:.72rem;padding:3px 8px;border-radius:20px;font-weight:700;">
                -<?= round((1 - $product['sale_price'] / $product['price']) * 100) ?>%
            </span>
            <?php endif; ?>
        </div>
        <div class="card-body d-flex flex-column">
            <p class="card-text text-muted small mb-1"><?= htmlspecialchars($product['category_name'] ?? '') ?></p>
            <h6 class="card-title fw-bold">
                <a href="<?= BASE_URL ?>?action=product-detail&slug=<?= $product['slug'] ?>"
                   class="text-decoration-none text-dark">
                    <?= htmlspecialchars($product['name']) ?>
                </a>
            </h6>
            <div class="mt-auto">
                <span class="text-danger fw-bold"><?= number_format($product['sale_price']) ?>đ</span>
                <small class="text-muted text-decoration-line-through ms-1"><?= number_format($product['price']) ?>đ</small>
                <div class="mt-2">
                    <a href="<?= BASE_URL ?>?action=product-detail&slug=<?= $product['slug'] ?>"
                       class="btn btn-danger btn-sm w-100">Mua Ngay 🔥</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>
<div class="col-12 mb-4">
    <a href="<?= BASE_URL ?>?action=products" class="btn btn-outline-danger btn-sm">Xem tất cả sản phẩm SALE →</a>
</div>
<?php endif; ?>

<!-- Sản phẩm mới nhất + sort/filter nhỏ gọn -->
<div class="col-12">
    <form method="GET" action="<?= BASE_URL ?>" class="d-flex align-items-center gap-2 flex-wrap mb-3">
        <input type="hidden" name="action" value="">
        <h4 class="fw-bold mb-0 me-auto">🆕 Sản Phẩm</h4>

        <!-- Filter danh mục -->
        <select name="category_id" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
            <option value="0">Tất cả danh mục</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= ($homeCategoryId == $cat['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <!-- Filter SALE -->
        <div class="form-check mb-0">
            <input class="form-check-input" type="checkbox" name="sale" value="1" id="homeSale"
                   <?= $homeFilterSale ? 'checked' : '' ?> onchange="this.form.submit()">
            <label class="form-check-label small" for="homeSale"><span class="badge bg-danger">SALE</span></label>
        </div>

        <!-- Filter còn hàng -->
        <div class="form-check mb-0">
            <input class="form-check-input" type="checkbox" name="in_stock" value="1" id="homeStock"
                   <?= $homeFilterStock ? 'checked' : '' ?> onchange="this.form.submit()">
            <label class="form-check-label small" for="homeStock">Còn hàng</label>
        </div>

        <!-- Sort -->
        <select name="sort" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
            <option value=""           <?= $homeSort === ''           ? 'selected' : '' ?>>Mới nhất</option>
            <option value="price_asc"  <?= $homeSort === 'price_asc'  ? 'selected' : '' ?>>Giá ↑</option>
            <option value="price_desc" <?= $homeSort === 'price_desc' ? 'selected' : '' ?>>Giá ↓</option>
            <option value="name_asc"   <?= $homeSort === 'name_asc'   ? 'selected' : '' ?>>Tên A→Z</option>
        </select>

        <?php if ($homeSort || $homeFilterSale || $homeFilterStock || $homeCategoryId): ?>
            <a href="<?= BASE_URL ?>" class="btn btn-sm btn-outline-secondary">✕</a>
        <?php endif; ?>

        <a href="<?= BASE_URL ?>?action=products" class="btn btn-sm btn-outline-dark">Xem thêm →</a>
    </form>
</div>

<?php if (empty($filteredProducts)): ?>
    <div class="col-12">
        <div class="alert alert-warning text-center">Không tìm thấy sản phẩm nào.</div>
    </div>
<?php else: ?>
    <?php foreach (array_slice($filteredProducts, 0, 8) as $product): ?>
    <div class="col-6 col-md-4 col-lg-3 mb-4">
        <div class="card h-100 shadow-sm border-0 product-card">
            <div class="position-relative overflow-hidden">
                <a href="<?= BASE_URL ?>?action=product-detail&slug=<?= $product['slug'] ?>">
                    <?php if (!empty($product['image'])): ?>
                        <img src="<?= BASE_ASSETS_UPLOADS . $product['image'] ?>"
                             class="card-img-top" alt="<?= htmlspecialchars($product['name']) ?>"
                             style="height:220px; object-fit:cover;">
                    <?php else: ?>
                        <div class="bg-light d-flex align-items-center justify-content-center"
                             style="height:220px;">
                            <span class="text-muted fs-1">👕</span>
                        </div>
                    <?php endif; ?>
                </a>
                <?php if (!empty($product['sale_price'])): ?>
                    <span class="badge-sale">SALE</span>
                <?php endif; ?>
            </div>
            <div class="card-body d-flex flex-column">
                <p class="card-text text-muted small mb-1"><?= htmlspecialchars($product['category_name'] ?? '') ?></p>
                <h6 class="card-title fw-bold">
                    <a href="<?= BASE_URL ?>?action=product-detail&slug=<?= $product['slug'] ?>"
                       class="text-decoration-none text-dark">
                        <?= htmlspecialchars($product['name']) ?>
                    </a>
                </h6>
                <div class="mt-auto">
                    <?php if (!empty($product['sale_price'])): ?>
                        <span class="text-danger fw-bold"><?= number_format($product['sale_price']) ?>đ</span>
                        <small class="text-muted text-decoration-line-through ms-1">
                            <?= number_format($product['price']) ?>đ
                        </small>
                    <?php else: ?>
                        <span class="text-danger fw-bold"><?= number_format($product['price']) ?>đ</span>
                    <?php endif; ?>
                    <div class="mt-2">
                        <a href="<?= BASE_URL ?>?action=product-detail&slug=<?= $product['slug'] ?>"
                           class="btn btn-dark btn-sm w-100">Xem Chi Tiết</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>
