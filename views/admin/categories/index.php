<?php
// views/admin/categories/index.php
?>

<div class="col-12">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">🏷️ Danh Sách Danh Mục</h5>
        <a href="<?= BASE_URL ?>?action=admin-category-add" class="btn btn-dark btn-sm">+ Thêm mới</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th width="60">#</th>
                        <th>Tên Danh Mục</th>
                        <th>Slug</th>
                        <th>Mô Tả</th>
                        <th width="140" class="text-center">Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($categories)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">Chưa có danh mục nào.</td></tr>
                    <?php else: ?>
                    <?php foreach ($categories as $cat): ?>
                    <tr>
                        <td><?= $cat['id'] ?></td>
                        <td class="fw-semibold"><?= htmlspecialchars($cat['name']) ?></td>
                        <td><code><?= htmlspecialchars($cat['slug']) ?></code></td>
                        <td class="text-muted small"><?= htmlspecialchars($cat['description'] ?? '') ?></td>
                        <td class="text-center">
                            <a href="<?= BASE_URL ?>?action=admin-category-edit&id=<?= $cat['id'] ?>"
                               class="btn btn-sm btn-outline-warning">✏️</a>
                            <a href="<?= BASE_URL ?>?action=admin-category-delete&id=<?= $cat['id'] ?>"
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Xóa danh mục này?')">🗑️</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
