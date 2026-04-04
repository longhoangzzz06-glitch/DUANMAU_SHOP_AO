<?php
// views/admin/products/index.php
?>

<div class="col-12">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">📦 Danh Sách Sản Phẩm</h5>
        <a href="<?= BASE_URL ?>?action=admin-product-add" class="btn btn-dark btn-sm">+ Thêm mới</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th width="60">#</th>
                        <th width="60">Ảnh</th>
                        <th>Tên Sản Phẩm</th>
                        <th>Danh Mục</th>
                        <th>Giá</th>
                        <th>Tồn Kho</th>
                        <th>Trạng Thái</th>
                        <th width="140" class="text-center">Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">Chưa có sản phẩm nào.</td></tr>
                    <?php else: ?>
                    <?php foreach ($products as $p): ?>
                    <tr>
                        <td><?= $p['id'] ?></td>
                        <td>
                            <?php if (!empty($p['image'])): ?>
                                <img src="<?= BASE_ASSETS_UPLOADS . $p['image'] ?>"
                                     width="48" height="48" style="object-fit:cover;"
                                     class="rounded" alt="">
                            <?php else: ?>
                                <span class="text-muted">👕</span>
                            <?php endif; ?>
                        </td>
                        <td class="fw-semibold"><?= htmlspecialchars($p['name']) ?></td>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($p['category_name'] ?? '') ?></span></td>
                        <td>
                            <?php if (!empty($p['sale_price'])): ?>
                                <span class="text-danger"><?= number_format($p['sale_price']) ?>đ</span>
                                <del class="text-muted small d-block"><?= number_format($p['price']) ?>đ</del>
                            <?php else: ?>
                                <?= number_format($p['price']) ?>đ
                            <?php endif; ?>
                        </td>
                        <td><?= $p['stock'] ?></td>
                        <td>
                            <span class="badge bg-<?= $p['status'] ? 'success' : 'secondary' ?>">
                                <?= $p['status'] ? 'Hiển thị' : 'Ẩn' ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="<?= BASE_URL ?>?action=admin-product-edit&id=<?= $p['id'] ?>"
                               class="btn btn-sm btn-outline-warning">✏️</a>
                            <a href="<?= BASE_URL ?>?action=admin-product-delete&id=<?= $p['id'] ?>"
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Xóa sản phẩm này?')">🗑️</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
