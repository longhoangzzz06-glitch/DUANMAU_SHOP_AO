<?php
// views/products/detail.php - Trang chi tiết sản phẩm
?>

<div class="col-12 mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>?action=products">Sản phẩm</a></li>
            <li class="breadcrumb-item active"><?= htmlspecialchars($product['name']) ?></li>
        </ol>
    </nav>
</div>

<!-- Thông tin sản phẩm -->
<div class="col-12 mb-4">
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="row g-0">
            <div class="col-md-5">
                <?php if (!empty($product['image'])): ?>
                    <img src="<?= BASE_ASSETS_UPLOADS . $product['image'] ?>"
                         class="img-fluid w-100 h-100" alt="<?= htmlspecialchars($product['name']) ?>"
                         style="object-fit:cover; min-height:350px;">
                <?php else: ?>
                    <div class="bg-light d-flex align-items-center justify-content-center"
                         style="min-height:350px;">
                        <span class="text-muted" style="font-size:5rem;">👕</span>
                    </div>
                <?php endif; ?>
            </div>
            <div class="col-md-7">
                <div class="p-4 p-md-5">
                    <span class="badge bg-secondary mb-2"><?= htmlspecialchars($product['category_name'] ?? '') ?></span>
                    <h2 class="fw-bold mb-3"><?= htmlspecialchars($product['name']) ?></h2>

                    <div class="mb-3">
                        <?php if (!empty($product['sale_price'])): ?>
                            <span class="fs-3 text-danger fw-bold"><?= number_format($product['sale_price']) ?>đ</span>
                            <span class="fs-5 text-muted text-decoration-line-through ms-2">
                                <?= number_format($product['price']) ?>đ
                            </span>
                            <?php if ($product['price'] > 0): ?>
                            <span class="badge bg-danger ms-2">
                                -<?= round((1 - $product['sale_price'] / $product['price']) * 100) ?>%
                            </span>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="fs-3 text-danger fw-bold"><?= number_format($product['price']) ?>đ</span>
                        <?php endif; ?>
                    </div>

                    <p class="mb-3">
                        <span class="badge rounded-pill bg-<?= ($product['stock'] > 0) ? 'success' : 'danger' ?> px-3 py-2" style="font-size:.85rem;">
                            <?= ($product['stock'] > 0) ? '✔ Còn ' . $product['stock'] . ' sản phẩm' : '✖ Hết hàng' ?>
                        </span>
                    </p>

                    <?php if (!empty($product['description'])): ?>
                    <div class="mb-4 p-3 bg-light rounded-3">
                        <p class="small text-muted fw-semibold mb-1">Mô tả sản phẩm</p>
                        <div class="text-dark"><?= nl2br(htmlspecialchars($product['description'])) ?></div>
                    </div>
                    <?php endif; ?>

                    <div class="d-flex gap-2">
                        <a href="<?= BASE_URL ?>?action=products" class="btn btn-outline-secondary">← Quay lại</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bình luận -->
<div class="col-12 mt-4" id="comments">
    <hr>
    <h4 class="fw-bold mb-3">💬 Bình Luận (<?= count($comments) ?>)</h4>

    <?php if (empty($comments)): ?>
        <p class="text-muted">Chưa có bình luận nào. Hãy là người đầu tiên!</p>
    <?php else: ?>
        <?php foreach ($comments as $comment): ?>
        <div class="card border-0 bg-light mb-3">
            <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                    <?php if (!empty($comment['user_avatar'])): ?>
                        <img src="<?= BASE_ASSETS_UPLOADS . $comment['user_avatar'] ?>"
                             class="rounded-circle me-2" width="36" height="36"
                             style="object-fit:cover;" alt="">
                    <?php else: ?>
                        <div class="rounded-circle bg-dark text-white d-flex align-items-center justify-content-center me-2"
                             style="width:36px;height:36px;font-size:14px;">
                            <?= mb_strtoupper(mb_substr($comment['user_name'] ?? 'U', 0, 1)) ?>
                        </div>
                    <?php endif; ?>
                    <div>
                        <strong><?= htmlspecialchars($comment['user_name'] ?? 'Ẩn danh') ?></strong>
                        <br>
                        <small class="text-muted">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <span class="text-<?= $i <= $comment['rating'] ? 'warning' : 'secondary' ?>">★</span>
                            <?php endfor; ?>
                            · <?= date('d/m/Y H:i', strtotime($comment['created_at'])) ?>
                        </small>
                    </div>
                </div>
                <p class="mb-0"><?= nl2br(htmlspecialchars($comment['content'])) ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- Form bình luận -->
    <?php if (isset($_SESSION['user'])): ?>
    <div class="card border-0 shadow-sm mt-3">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Viết Bình Luận</h5>
            <form method="POST" action="<?= BASE_URL ?>?action=comment-post">
                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                <input type="hidden" name="product_slug" value="<?= htmlspecialchars($product['slug']) ?>">
                <div class="mb-3">
                    <label class="form-label">Đánh giá</label>
                    <select name="rating" class="form-select" style="max-width:200px;">
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                            <option value="<?= $i ?>"><?= str_repeat('★', $i) ?> (<?= $i ?> sao)</option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nội dung</label>
                    <textarea name="content" class="form-control" rows="3"
                              placeholder="Chia sẻ trải nghiệm của bạn..." required></textarea>
                </div>
                <button type="submit" class="btn btn-dark">Gửi Bình Luận</button>
            </form>
        </div>
    </div>
    <?php else: ?>
    <div class="alert alert-info mt-3">
        <a href="<?= BASE_URL ?>?action=login">Đăng nhập</a> để viết bình luận.
    </div>
    <?php endif; ?>
</div>
