<?php
// views/auth/change_password.php
?>

<div class="col-12 d-flex justify-content-center">
    <div class="card shadow border-0" style="max-width:440px; width:100%;">
        <div class="card-body p-4">
            <h4 class="fw-bold text-center mb-4">🔑 Đổi Mật Khẩu</h4>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['error']) ?></div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <form method="POST" action="<?= BASE_URL ?>?action=change-password-post">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Mật Khẩu Cũ</label>
                    <input type="password" name="old_password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Mật Khẩu Mới</label>
                    <input type="password" name="new_password" class="form-control"
                           required minlength="6">
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Xác Nhận Mật Khẩu Mới</label>
                    <input type="password" name="confirm_password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-dark w-100 fw-bold">Cập Nhật</button>
            </form>
            <hr>
            <div class="text-center">
                <a href="<?= BASE_URL ?>?action=profile" class="small text-muted">← Quay về hồ sơ</a>
            </div>
        </div>
    </div>
</div>
