<?php
// views/admin/users/form.php - Chỉnh quyền user
?>

<div class="col-12 col-md-6 col-lg-4">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-4">✏️ Chỉnh Quyền Người Dùng</h5>

            <div class="mb-3 p-3 bg-light rounded">
                <strong><?= htmlspecialchars($user['name']) ?></strong><br>
                <small class="text-muted"><?= htmlspecialchars($user['email']) ?></small>
            </div>

            <form method="POST">
                <div class="mb-4">
                    <label class="form-label fw-semibold">Quyền Hạn</label>
                    <select name="role" class="form-select">
                        <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>
                            👤 User (khách hàng)
                        </option>
                        <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>
                            👑 Admin (quản trị viên)
                        </option>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-dark fw-bold">Cập Nhật</button>
                    <a href="<?= BASE_URL ?>?action=admin-users" class="btn btn-outline-secondary">Hủy</a>
                </div>
            </form>
        </div>
    </div>
</div>
