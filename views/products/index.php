<?php
// views/products/index.php - Trang danh sách sản phẩm
?>

<!-- Thanh lọc / tìm kiếm -->
<div class="col-12 mb-4">
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="GET" action="<?= BASE_URL ?>" class="row g-2 align-items-end">
                <input type="hidden" name="action" value="products">

                <!-- Tìm kiếm -->
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Tìm kiếm</label>
                    <input type="text" name="keyword" class="form-control"
                           placeholder="Tên sản phẩm..."
                           value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>">
                </div>

                <!-- Danh mục -->
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Danh mục</label>
                    <select name="category_id" class="form-select">
                        <option value="0">Tất cả</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"
                                <?= (($_GET['category_id'] ?? 0) == $cat['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Giá từ -->
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Giá từ (đ)</label>
                    <input type="number" name="price_min" class="form-control" min="0" step="10000"
                           placeholder="0"
                           value="<?= htmlspecialchars($_GET['price_min'] ?? '') ?>">
                </div>

                <!-- Giá đến -->
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Giá đến (đ)</label>
                    <input type="number" name="price_max" class="form-control" min="0" step="10000"
                           placeholder="Không giới hạn"
                           value="<?= htmlspecialchars($_GET['price_max'] ?? '') ?>">
                </div>

                <!-- Sắp xếp -->
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Sắp xếp</label>
                    <select name="sort" class="form-select">
                        <option value=""      <?= (($_GET['sort'] ?? '') === '')           ? 'selected' : '' ?>>Mới nhất</option>
                        <option value="price_asc"  <?= (($_GET['sort'] ?? '') === 'price_asc')  ? 'selected' : '' ?>>Giá tăng dần</option>
                        <option value="price_desc" <?= (($_GET['sort'] ?? '') === 'price_desc') ? 'selected' : '' ?>>Giá giảm dần</option>
                        <option value="name_asc"   <?= (($_GET['sort'] ?? '') === 'name_asc')   ? 'selected' : '' ?>>Tên A→Z</option>
                        <option value="name_desc"  <?= (($_GET['sort'] ?? '') === 'name_desc')  ? 'selected' : '' ?>>Tên Z→A</option>
                    </select>
                </div>

                <!-- Buttons -->
                <div class="col-md-1 d-flex gap-1">
                    <button type="submit" class="btn btn-dark w-100">🔍</button>
                </div>

                <!-- Filter checkboxes -->
                <div class="col-12 d-flex gap-3 pt-1">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="sale" value="1" id="chkSale"
                               <?= (($_GET['sale'] ?? '') === '1') ? 'checked' : '' ?>
                               onchange="this.form.submit()">
                        <label class="form-check-label" for="chkSale">
                            <span class="badge bg-danger">SALE</span> Chỉ sản phẩm giảm giá
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="in_stock" value="1" id="chkStock"
                               <?= (($_GET['in_stock'] ?? '') === '1') ? 'checked' : '' ?>
                               onchange="this.form.submit()">
                        <label class="form-check-label" for="chkStock">
                            ✔ Chỉ còn hàng
                        </label>
                    </div>
                    <?php
                    $hasFilter = !empty($_GET['keyword']) || !empty($_GET['category_id'])
                        || !empty($_GET['sort']) || !empty($_GET['sale']) || !empty($_GET['in_stock'])
                        || !empty($_GET['price_min']) || !empty($_GET['price_max']);
                    ?>
                    <?php if ($hasFilter): ?>
                    <a href="<?= BASE_URL ?>?action=products" class="btn btn-sm btn-outline-secondary ms-auto">
                        ✕ Xóa bộ lọc
                    </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Kết quả -->
<div class="col-12 mb-2">
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <h5 class="fw-bold mb-0">
            Sản Phẩm
            <?php if (!empty($_GET['keyword'])): ?>
                <span class="text-muted fs-6">"<?= htmlspecialchars($_GET['keyword']) ?>"</span>
            <?php endif; ?>
            <span class="badge bg-secondary ms-1"><?= count($products) ?></span>
        </h5>
        <?php if (!empty($_GET['category_id'])): ?>
            <?php foreach ($categories as $cat): ?>
                <?php if ($cat['id'] == $_GET['category_id']): ?>
                <span class="badge bg-dark"><?= htmlspecialchars($cat['name']) ?></span>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php endif; ?>
        <?php if (($_GET['sale'] ?? '') === '1'): ?>
            <span class="badge bg-danger">SALE</span>
        <?php endif; ?>
        <?php if (($_GET['in_stock'] ?? '') === '1'): ?>
            <span class="badge bg-success">✔ Còn hàng</span>
        <?php endif; ?>
        <?php if (!empty($_GET['sort'])): ?>
            <?php $sortLabels = ['price_asc'=>'Giá ↑','price_desc'=>'Giá ↓','name_asc'=>'Tên A→Z','name_desc'=>'Tên Z→A']; ?>
            <span class="badge bg-secondary"><?= $sortLabels[$_GET['sort']] ?? '' ?></span>
        <?php endif; ?>
    </div>
</div>

<?php if (empty($products)): ?>
    <div class="col-12">
        <div class="alert alert-warning text-center">Không tìm thấy sản phẩm nào.</div>
    </div>
<?php else: ?>
    <?php foreach ($products as $product): ?>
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
                <p class="card-text text-muted small mb-1">
                    <?= htmlspecialchars($product['category_name'] ?? '') ?>
                </p>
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
                    <small class="d-block text-<?= ($product['stock'] > 0) ? 'success' : 'danger' ?> mt-1">
                        <?= ($product['stock'] > 0) ? '✔ Còn hàng (' . $product['stock'] . ')' : '✖ Hết hàng' ?>
                    </small>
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
