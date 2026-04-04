<?php
// views/admin/dashboard.php
?>

<!-- Stats Cards -->
<div class="col-12 mb-4">
    <div class="row g-3">
        <div class="col-6 col-md-3">
            <div class="card border-0 text-white h-100" style="background:#0f3460;">
                <div class="card-body text-center py-4">
                    <div style="font-size:2.5rem;">📦</div>
                    <div class="fs-2 fw-bold mt-2"><?= $totalProducts ?></div>
                    <div class="small mt-1">Sản Phẩm</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 text-white h-100" style="background:#e94560;">
                <div class="card-body text-center py-4">
                    <div style="font-size:2.5rem;">👥</div>
                    <div class="fs-2 fw-bold mt-2"><?= $totalUsers ?></div>
                    <div class="small mt-1">Người Dùng</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 text-white h-100" style="background:#533483;">
                <div class="card-body text-center py-4">
                    <div style="font-size:2.5rem;">💬</div>
                    <div class="fs-2 fw-bold mt-2"><?= $totalComments ?></div>
                    <div class="small mt-1">Bình Luận</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 text-white h-100" style="background:#218c74;">
                <div class="card-body text-center py-4">
                    <div style="font-size:2.5rem;">🏷️</div>
                    <div class="fs-2 fw-bold mt-2"><?= $totalCategories ?></div>
                    <div class="small mt-1">Danh Mục</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick links -->
<div class="col-12 mb-4">
    <div class="row g-2">
        <div class="col-auto">
            <a href="<?= BASE_URL ?>?action=admin-products" class="btn btn-outline-dark btn-sm">📦 Quản lý sản phẩm</a>
        </div>
        <div class="col-auto">
            <a href="<?= BASE_URL ?>?action=admin-categories" class="btn btn-outline-dark btn-sm">🏷️ Quản lý danh mục</a>
        </div>
        <div class="col-auto">
            <a href="<?= BASE_URL ?>?action=admin-users" class="btn btn-outline-dark btn-sm">👥 Quản lý người dùng</a>
        </div>
        <div class="col-auto">
            <a href="<?= BASE_URL ?>?action=admin-comments" class="btn btn-outline-dark btn-sm">💬 Quản lý bình luận</a>
        </div>
        <div class="col-auto">
            <a href="<?= BASE_URL ?>?action=admin-stats" class="btn btn-outline-dark btn-sm">📊 Thống kê</a>
        </div>
    </div>
</div>

<!-- Sản phẩm mới nhất -->
<div class="col-md-7 mb-4">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-bold">📦 Sản Phẩm Mới Nhất</div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>#</th><th>Tên</th><th>Giá</th><th>Tồn kho</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($latestProducts as $p): ?>
                    <tr>
                        <td><?= $p['id'] ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>?action=product-detail&slug=<?= $p['slug'] ?>"
                               class="text-decoration-none text-dark" target="_blank">
                                <?= htmlspecialchars($p['name']) ?>
                            </a>
                        </td>
                        <td><?= number_format($p['price']) ?>đ</td>
                        <td><?= $p['stock'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Bình luận mới nhất -->
<div class="col-md-5 mb-4">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-bold">💬 Bình Luận Mới Nhất</div>
        <ul class="list-group list-group-flush">
            <?php foreach ($latestComments as $c): ?>
            <li class="list-group-item">
                <strong><?= htmlspecialchars($c['user_name'] ?? 'Ẩn danh') ?></strong>
                <span class="text-muted small"> · <?= htmlspecialchars($c['product_name'] ?? '') ?></span>
                <br>
                <span class="small text-muted"><?= mb_substr(htmlspecialchars($c['content']), 0, 60) ?><?= mb_strlen($c['content']) > 60 ? '...' : '' ?></span>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>
