<?php
// views/auth/profile.php
?>

<div class="col-12 col-md-8 col-lg-6 mx-auto">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <!-- Avatar hiện tại -->
            <div class="text-center mb-4">
                <?php if (!empty($user['avatar'])): ?>
                    <img src="<?= BASE_ASSETS_UPLOADS . $user['avatar'] ?>"
                         class="rounded-circle border border-3 border-dark mb-2" width="90" height="90"
                         style="object-fit:cover;" alt="Avatar">
                <?php else: ?>
                    <div class="rounded-circle bg-dark text-white d-flex align-items-center
                                justify-content-center mx-auto mb-2"
                         style="width:90px;height:90px;font-size:2rem;">
                        <?= mb_strtoupper(mb_substr($user['name'], 0, 1)) ?>
                    </div>
                <?php endif; ?>
                <h5 class="fw-bold mb-1"><?= htmlspecialchars($user['name']) ?></h5>
                <span class="badge rounded-pill <?= $user['role'] === 'admin' ? 'bg-warning text-dark' : 'bg-secondary' ?>">
                    <?= $user['role'] === 'admin' ? '👑 Admin' : '👤 Khách hàng' ?>
                </span>
            </div>

            <form method="POST" action="<?= BASE_URL ?>?action=profile-post"
                  enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Họ và Tên</label>
                    <input type="text" name="name" class="form-control"
                           value="<?= htmlspecialchars($user['name']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" class="form-control bg-light"
                           value="<?= htmlspecialchars($user['email']) ?>" disabled>
                    <div class="form-text">Email không thể thay đổi.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Số Điện Thoại</label>
                    <input type="text" name="phone" class="form-control"
                           value="<?= htmlspecialchars($user['phone'] ?? '') ?>"
                           placeholder="0901234567">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Địa Chỉ</label>
                    <textarea name="address" class="form-control" rows="2"
                              placeholder="Số nhà, đường, quận, thành phố..."><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Ảnh Đại Diện</label>
                    <input type="file" name="avatar" class="form-control" accept="image/*">
                </div>
                <button type="submit" class="btn btn-dark w-100 fw-bold py-2">Lưu Thay Đổi</button>
            </form>

            <hr>
            <div class="text-center">
                <a href="<?= BASE_URL ?>?action=change-password" class="btn btn-outline-secondary btn-sm">
                    🔑 Đổi mật khẩu
                </a>
            </div>
        </div>
    </div>
</div>
