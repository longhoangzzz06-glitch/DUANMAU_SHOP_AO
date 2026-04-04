<?php
// views/auth/register.php
?>

<div class="col-12 d-flex justify-content-center">
    <div class="card shadow-sm border-0 rounded-4" style="max-width:480px; width:100%;">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <div style="font-size:2.5rem;">📝</div>
                <h4 class="fw-bold mt-2 mb-1">Đăng Ký Tài Khoản</h4>
                <p class="text-muted small">Tạo tài khoản miễn phí ngay hôm nay</p>
            </div>

            <form method="POST" action="<?= BASE_URL ?>?action=register-post">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Họ và Tên</label>
                    <input type="text" name="name" class="form-control"
                           placeholder="Nguyễn Văn A" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control"
                           placeholder="email@example.com" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Mật Khẩu</label>
                    <input type="password" name="password" class="form-control"
                           placeholder="Tối thiểu 6 ký tự" required minlength="6">
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Xác Nhận Mật Khẩu</label>
                    <input type="password" name="confirm_password" class="form-control"
                           placeholder="Nhập lại mật khẩu" required>
                </div>
                <button type="submit" class="btn btn-dark w-100 fw-bold py-2">Đăng Ký</button>
            </form>
            <hr class="my-4">
            <p class="text-center mb-0 small">
                Đã có tài khoản?
                <a href="<?= BASE_URL ?>?action=login" class="fw-semibold text-dark">Đăng nhập</a>
            </p>
        </div>
    </div>
</div>
