<?php
// views/admin/users/index.php
?>

<div class="col-12">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">👥 Danh Sách Người Dùng</h5>
        <span class="badge bg-dark fs-6"><?= count($users) ?> người dùng</span>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th width="60">#</th>
                        <th>Họ Tên</th>
                        <th>Email</th>
                        <th>SĐT</th>
                        <th>Quyền</th>
                        <th>Ngày Tạo</th>
                        <th width="140" class="text-center">Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">Chưa có người dùng.</td></tr>
                    <?php else: ?>
                    <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= $u['id'] ?></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <?php if (!empty($u['avatar'])): ?>
                                    <img src="<?= BASE_ASSETS_UPLOADS . $u['avatar'] ?>"
                                         class="rounded-circle" width="36" height="36"
                                         style="object-fit:cover;" alt="">
                                <?php else: ?>
                                    <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center"
                                         style="width:36px;height:36px;font-size:14px;">
                                        <?= mb_strtoupper(mb_substr($u['name'], 0, 1)) ?>
                                    </div>
                                <?php endif; ?>
                                <span class="fw-semibold"><?= htmlspecialchars($u['name']) ?></span>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><?= htmlspecialchars($u['phone'] ?? '—') ?></td>
                        <td>
                            <span class="badge bg-<?= $u['role'] === 'admin' ? 'warning text-dark' : 'secondary' ?>">
                                <?= $u['role'] === 'admin' ? '👑 Admin' : '👤 User' ?>
                            </span>
                        </td>
                        <td class="text-muted small">
                            <?= !empty($u['created_at']) ? date('d/m/Y', strtotime($u['created_at'])) : '—' ?>
                        </td>
                        <td class="text-center">
                            <a href="<?= BASE_URL ?>?action=admin-user-edit&id=<?= $u['id'] ?>"
                               class="btn btn-sm btn-outline-warning">✏️</a>
                            <?php if ($u['id'] !== $_SESSION['user']['id']): ?>
                            <a href="<?= BASE_URL ?>?action=admin-user-delete&id=<?= $u['id'] ?>"
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Xóa người dùng này?')">🗑️</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
