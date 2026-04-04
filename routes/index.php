<?php

$action = $_GET['action'] ?? '/';
if ($action === '') $action = '/';

// Kiểm tra quyền admin
function requireAdmin() {
    if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
        $_SESSION['error'] = 'Bạn không có quyền truy cập trang này.';
        header('Location: ' . BASE_URL . '?action=login');
        exit;
    }
}

// Kiểm tra đã đăng nhập
function requireLogin() {
    if (!isset($_SESSION['user'])) {
        $_SESSION['error'] = 'Vui lòng đăng nhập để tiếp tục.';
        header('Location: ' . BASE_URL . '?action=login');
        exit;
    }
}

// Chỉ cho phép POST với các action xử lý form
function requirePost() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ' . BASE_URL);
        exit;
    }
}

match (true) {
    // ===== CLIENT =====
    $action === '/'                     => (new HomeController)->index(),
    $action === 'products'              => (new ProductController)->index(),
    $action === 'product-detail'        => (new ProductController)->detail(),

    // ===== AUTH =====
    $action === 'login'                 => (new AuthController)->login(),
    $action === 'login-post'            => (new AuthController)->loginPost(),
    $action === 'register'              => (new AuthController)->register(),
    $action === 'register-post'         => (new AuthController)->registerPost(),
    $action === 'logout'                => (new AuthController)->logout(),
    $action === 'profile'               => (new AuthController)->profile(),
    $action === 'profile-post'          => (new AuthController)->profilePost(),
    $action === 'change-password'       => (new AuthController)->changePassword(),
    $action === 'change-password-post'  => (new AuthController)->changePasswordPost(),

    // ===== COMMENT =====
    $action === 'comment-post'          => (new CommentController)->store(),

    // ===== ADMIN =====
    $action === 'admin'                 => (new AdminController)->dashboard(),
    $action === 'admin-categories'      => (new AdminController)->categories(),
    $action === 'admin-category-add'    => (new AdminController)->categoryAdd(),
    $action === 'admin-category-edit'   => (new AdminController)->categoryEdit(),
    $action === 'admin-category-delete' => (new AdminController)->categoryDelete(),
    $action === 'admin-products'        => (new AdminController)->products(),
    $action === 'admin-product-add'     => (new AdminController)->productAdd(),
    $action === 'admin-product-edit'    => (new AdminController)->productEdit(),
    $action === 'admin-product-delete'  => (new AdminController)->productDelete(),
    $action === 'admin-users'           => (new AdminController)->users(),
    $action === 'admin-user-edit'       => (new AdminController)->userEdit(),
    $action === 'admin-user-delete'     => (new AdminController)->userDelete(),
    $action === 'admin-comments'        => (new AdminController)->comments(),
    $action === 'admin-comment-delete'  => (new AdminController)->commentDelete(),
    $action === 'admin-stats'           => (new AdminController)->stats(),

    default => (new HomeController)->notFound(),
};