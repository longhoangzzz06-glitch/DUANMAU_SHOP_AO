<?php
// views/admin/stats.php - Báo cáo & thống kê
?>

<!-- Tổng quan -->
<div class="col-12 mb-4">
    <div class="row g-3">
        <div class="col-6 col-md-3">
            <div class="card text-center border-0 shadow-sm py-3">
                <div class="fs-1">📦</div>
                <div class="fs-3 fw-bold text-primary"><?= $totalProducts ?></div>
                <div class="text-muted small">Tổng Sản Phẩm</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center border-0 shadow-sm py-3">
                <div class="fs-1">👥</div>
                <div class="fs-3 fw-bold text-success"><?= $totalUsers ?></div>
                <div class="text-muted small">Tổng Người Dùng</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center border-0 shadow-sm py-3">
                <div class="fs-1">💬</div>
                <div class="fs-3 fw-bold text-info"><?= $totalComments ?></div>
                <div class="text-muted small">Tổng Bình Luận</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center border-0 shadow-sm py-3">
                <div class="fs-1">🏷️</div>
                <div class="fs-3 fw-bold text-warning"><?= $totalCategories ?></div>
                <div class="text-muted small">Tổng Danh Mục</div>
            </div>
        </div>
    </div>
</div>

<!-- Bảng thống kê sản phẩm theo danh mục -->
<div class="col-md-7 mb-4">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-bold">📊 Sản Phẩm Theo Danh Mục</div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Danh Mục</th>
                        <th class="text-center">Số Sản Phẩm</th>
                        <th>Tỷ Lệ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($statsByCategory)): ?>
                    <tr><td colspan="3" class="text-center text-muted py-3">Chưa có dữ liệu.</td></tr>
                    <?php else: ?>
                    <?php foreach ($statsByCategory as $stat): ?>
                    <tr>
                        <td class="fw-semibold"><?= htmlspecialchars($stat['name']) ?></td>
                        <td class="text-center">
                            <span class="badge bg-dark"><?= $stat['count'] ?></span>
                        </td>
                        <td style="min-width:150px;">
                            <?php $pct = $totalProducts > 0 ? round($stat['count'] / $totalProducts * 100) : 0; ?>
                            <div class="progress" style="height:12px;">
                                <div class="progress-bar bg-dark" style="width:<?= $pct ?>%"></div>
                            </div>
                            <small class="text-muted"><?= $pct ?>%</small>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Chart dùng Canvas (no library) -->
<div class="col-md-5 mb-4">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-bold">📈 Biểu Đồ Sản Phẩm</div>
        <div class="card-body">
            <canvas id="statsChart" height="220"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
(function () {
    const labels = <?= json_encode(array_column($statsByCategory, 'name')) ?>;
    const data   = <?= json_encode(array_column($statsByCategory, 'count')) ?>;
    const colors = ['#0f3460','#e94560','#533483','#218c74','#f39c12','#2980b9','#8e44ad'];

    new Chart(document.getElementById('statsChart'), {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: colors.slice(0, labels.length),
                borderWidth: 2,
                borderColor: '#fff',
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } }
        }
    });
})();
</script>
