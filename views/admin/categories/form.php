<?php
// views/admin/categories/form.php - Dùng cho cả Thêm và Sửa
$isEdit   = isset($category) && $category;
$category = $category ?? [];  // Đảm bảo luôn là array để tránh PHP notice
?>

<div class="col-12 col-md-7 col-lg-5">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-4">
                <?= $isEdit ? '✏️ Sửa Danh Mục' : '➕ Thêm Danh Mục' ?>
            </h5>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tên Danh Mục <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control"
                           value="<?= htmlspecialchars($category['name'] ?? '') ?>" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Mô Tả</label>
                    <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($category['description'] ?? '') ?></textarea>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-dark fw-bold">
                        <?= $isEdit ? 'Cập Nhật' : 'Thêm Mới' ?>
                    </button>
                    <a href="<?= BASE_URL ?>?action=admin-categories" class="btn btn-outline-secondary">Hủy</a>
                </div>
            </form>
        </div>
    </div>
</div>
