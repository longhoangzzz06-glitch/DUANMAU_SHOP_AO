<?php $currentAction = $_GET['action'] ?? '/'; ?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $title ?? 'Shop Áo' ?></title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>

    <style>
        body { background-color: #f5f5f5; }
        .navbar-brand { font-weight: 800; letter-spacing: 1px; font-size: 1.2rem; }
        .product-card { transition: transform .2s, box-shadow .2s; border-radius: 12px; overflow: hidden; }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 12px 28px rgba(0,0,0,.14) !important; }
        .product-card .card-img-top { transition: transform .3s; }
        .product-card:hover .card-img-top { transform: scale(1.04); }
        .badge-sale { position: absolute; top: 10px; left: 10px; z-index: 1;
                      background: #e94560; color: #fff; font-size: .72rem;
                      padding: 3px 8px; border-radius: 20px; font-weight: 700; }
        .footer { background: #1a1a2e; color: #aaa; }
        .nav-link.active-link { color: #fff !important; font-weight: 600; }
        .btn-dark { background:#1a1a2e; border-color:#1a1a2e; }
        .btn-dark:hover { background:#0f3460; border-color:#0f3460; }
        section-title { font-size:1.25rem; font-weight:700; }
    </style>
</head>

<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="<?= BASE_URL ?>">👕 SHOP ÁO</a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMain">
            <!-- Thanh tìm kiếm -->
            <form class="d-flex me-auto my-2 my-lg-0" method="GET"
                  action="<?= BASE_URL ?>">
                <input type="hidden" name="action" value="products">
                <input class="form-control me-2" type="search" name="keyword"
                       placeholder="Tìm sản phẩm..."
                       value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>"
                       style="min-width:200px;">
                <button class="btn btn-outline-light" type="submit">🔍</button>
            </form>

            <!-- Nav links -->
            <ul class="navbar-nav ms-3 gap-1">
                <li class="nav-item">
                    <a class="nav-link <?= ($currentAction === '/') ? 'active-link' : '' ?>" href="<?= BASE_URL ?>">Trang Chủ</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($currentAction === 'products' || $currentAction === 'product-detail') ? 'active-link' : '' ?>" href="<?= BASE_URL ?>?action=products">Sản Phẩm</a>
                </li>

                <?php if (isset($_SESSION['user'])): ?>
                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link text-warning fw-bold" href="<?= BASE_URL ?>?action=admin">
                            👑 Admin
                        </a>
                    </li>
                    <?php endif; ?>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-1"
                           href="#" role="button" data-bs-toggle="dropdown">
                            <?php if (!empty($_SESSION['user']['avatar'])): ?>
                                <img src="<?= BASE_ASSETS_UPLOADS . $_SESSION['user']['avatar'] ?>"
                                     class="rounded-circle" width="28" height="28"
                                     style="object-fit:cover;" alt="">
                            <?php else: ?>
                                <span class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center"
                                      style="width:28px;height:28px;font-size:12px;">
                                    <?= mb_strtoupper(mb_substr($_SESSION['user']['name'], 0, 1)) ?>
                                </span>
                            <?php endif; ?>
                            <?= htmlspecialchars($_SESSION['user']['name']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="<?= BASE_URL ?>?action=profile">
                                    👤 Hồ sơ của tôi
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="<?= BASE_URL ?>?action=change-password">
                                    🔑 Đổi mật khẩu
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="<?= BASE_URL ?>?action=logout">
                                    🚪 Đăng xuất
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>?action=login">Đăng Nhập</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm ms-1 nav-link"
                           href="<?= BASE_URL ?>?action=register">Đăng Ký</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- ===== CONTENT ===== -->
<div class="container my-4">
    <!-- Flash messages -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['success']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['error']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="row">
        <?php
        if (isset($view)) {
            require_once PATH_VIEW . $view . '.php';
        }
        ?>
    </div>
</div>

<!-- ===== FOOTER ===== -->
<footer class="footer mt-5 py-5">
    <div class="container">
        <div class="row g-4 text-center text-md-start">
            <div class="col-md-4">
                <p class="fw-bold text-white mb-2">👕 SHOP ÁO THỜI TRANG</p>
                <p class="small mb-0">Phong cách – Chất lượng – Giá tốt nhất thị trường.</p>
            </div>
            <div class="col-md-4">
                <p class="fw-semibold text-white mb-2">Liên kết</p>
                <ul class="list-unstyled small mb-0">
                    <li><a href="<?= BASE_URL ?>" class="text-secondary text-decoration-none">→ Trang Chủ</a></li>
                    <li><a href="<?= BASE_URL ?>?action=products" class="text-secondary text-decoration-none">→ Sản Phẩm</a></li>
                    <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
                    <li><a href="<?= BASE_URL ?>?action=admin" class="text-secondary text-decoration-none">→ Quản trị</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="col-md-4">
                <p class="fw-semibold text-white mb-2">Liên hệ</p>
                <p class="small mb-1">📬 email@shopao.vn</p>
                <p class="small mb-0">📞 0901 234 567</p>
            </div>
        </div>
        <hr class="border-secondary mt-4 mb-3">
        <p class="text-center small mb-0">&copy; 2026 Shop Áo &middot; Dự án môn học lập trình PHP MVC</p>
    </div>
</footer>

</body>
</html>