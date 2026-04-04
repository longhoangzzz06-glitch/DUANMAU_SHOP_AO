<?php
// views/admin/products/form.php - Dùng cho Thêm và Sửa
$isEdit  = isset($product) && $product;
$product = $product ?? [];  // Đảm bảo luôn là array để tránh PHP notice
?>

<div class="col-12 col-lg-9">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-4">
                <?= $isEdit ? '✏️ Sửa Sản Phẩm' : '➕ Thêm Sản Phẩm' ?>
            </h5>
            <form method="POST" enctype="multipart/form-data">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Tên Sản Phẩm <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control"
                               value="<?= htmlspecialchars($product['name'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Danh Mục <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select" required>
                            <option value="">-- Chọn danh mục --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>"
                                    <?= (($product['category_id'] ?? 0) == $cat['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Giá Gốc (đ) <span class="text-danger">*</span></label>
                        <input type="number" name="price" class="form-control" min="0"
                               value="<?= $product['price'] ?? '' ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Giá Khuyến Mãi (đ)</label>
                        <input type="number" name="sale_price" class="form-control" min="0"
                               value="<?= $product['sale_price'] ?? '' ?>"
                               placeholder="Để trống nếu không KM">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Tồn Kho</label>
                        <input type="number" name="stock" class="form-control" min="0"
                               value="<?= $product['stock'] ?? 0 ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Mô Tả</label>
                        <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Ảnh Sản Phẩm</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <?php if (!empty($product['image'])): ?>
                            <img src="<?= BASE_ASSETS_UPLOADS . $product['image'] ?>"
                                 class="mt-2 rounded" height="80" alt="Ảnh hiện tại">
                            <small class="text-muted d-block">Ảnh hiện tại. Upload mới để thay.</small>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Trạng Thái</label>
                        <select name="status" class="form-select">
                            <option value="1" <?= (($product['status'] ?? 1) == 1) ? 'selected' : '' ?>>Hiển thị</option>
                            <option value="0" <?= (($product['status'] ?? 1) == 0) ? 'selected' : '' ?>>Ẩn</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-dark fw-bold">
                                <?= $isEdit ? 'Cập Nhật' : 'Thêm Mới' ?>
                            </button>
                            <a href="<?= BASE_URL ?>?action=admin-products"
                               class="btn btn-outline-secondary">Hủy</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
