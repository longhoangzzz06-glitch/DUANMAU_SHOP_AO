<?php
// views/admin/comments/index.php
?>

<div class="col-12">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">💬 Quản Lý Bình Luận</h5>
        <span class="badge bg-dark fs-6"><?= count($comments) ?> bình luận</span>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th width="60">#</th>
                        <th>Người Dùng</th>
                        <th>Sản Phẩm</th>
                        <th>Đánh Giá</th>
                        <th>Nội Dung</th>
                        <th>Ngày</th>
                        <th width="80" class="text-center">Xóa</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($comments)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">Chưa có bình luận nào.</td></tr>
                    <?php else: ?>
                    <?php foreach ($comments as $c): ?>
                    <tr>
                        <td><?= $c['id'] ?></td>
                        <td class="fw-semibold"><?= htmlspecialchars($c['user_name'] ?? 'Ẩn danh') ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>?action=product-detail&slug=<?= $c['product_slug'] ?>"
                               class="text-decoration-none text-dark small">
                                <?= htmlspecialchars($c['product_name'] ?? '') ?>
                            </a>
                        </td>
                        <td>
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <span class="text-<?= $i <= $c['rating'] ? 'warning' : 'secondary' ?>">★</span>
                            <?php endfor; ?>
                        </td>
                        <td class="small text-muted" style="max-width:250px;">
                            <?= htmlspecialchars(mb_substr($c['content'], 0, 80)) ?>
                            <?= mb_strlen($c['content']) > 80 ? '...' : '' ?>
                        </td>
                        <td class="text-muted small">
                            <?= date('d/m/Y H:i', strtotime($c['created_at'])) ?>
                        </td>
                        <td class="text-center">
                            <a href="<?= BASE_URL ?>?action=admin-comment-delete&id=<?= $c['id'] ?>"
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Xóa bình luận này?')">🗑️</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
