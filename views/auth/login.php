<?php
// views/auth/login.php
?>

<div class="col-12 d-flex justify-content-center">
    <div class="card shadow-sm border-0 rounded-4" style="max-width:440px; width:100%;">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <div style="font-size:2.5rem;">🔐</div>
                <h4 class="fw-bold mt-2 mb-1">Đăng Nhập</h4>
                <p class="text-muted small">Chào mừng bạn trở lại!</p>
            </div>

            <form method="POST" action="<?= BASE_URL ?>?action=login-post">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control form-control-lg"
                           placeholder="email@example.com" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Mật Khẩu</label>
                    <input type="password" name="password" class="form-control form-control-lg"
                           placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-dark w-100 fw-bold py-2">Đăng Nhập</button>
            </form>
            <hr class="my-4">
            <p class="text-center mb-0 small">
                Chưa có tài khoản?
                <a href="<?= BASE_URL ?>?action=register" class="fw-semibold text-dark">Đăng ký ngay</a>
            </p>
        </div>
    </div>
</div>
