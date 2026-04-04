<?php

class AdminController
{
    // ===== DASHBOARD =====
    public function dashboard()
    {
        requireAdmin();

        $productModel  = new ProductModel();
        $userModel     = new UserModel();
        $commentModel  = new CommentModel();
        $categoryModel = new CategoryModel();

        $allProducts     = $productModel->getAll();
        $allComments     = $commentModel->getAll();
        $allCategories   = $categoryModel->getAll();

        $totalProducts   = count($allProducts);
        $totalUsers      = $userModel->count();
        $totalComments   = count($allComments);
        $totalCategories = count($allCategories);
        $latestProducts  = array_slice($allProducts, 0, 5);
        $latestComments  = array_slice($allComments, 0, 5);

        $title = 'Trang Quản Trị - Dashboard';
        $view  = 'admin/dashboard';
        require_once PATH_VIEW_MAIN;
    }

    // ===== QUẢN LÝ DANH MỤC =====
    public function categories()
    {
        requireAdmin();
        $categoryModel = new CategoryModel();
        $categories    = $categoryModel->getAll();
        $title         = 'Quản Lý Danh Mục';
        $view          = 'admin/categories/index';
        require_once PATH_VIEW_MAIN;
    }

    public function categoryAdd()
    {
        requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name'        => trim($_POST['name'] ?? ''),
                'slug'        => $this->makeSlug($_POST['name'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
            ];
            $categoryModel = new CategoryModel();
            $data['slug'] = $this->makeUniqueSlug($data['slug'], 'categories');
            $newId = $categoryModel->insert($data);
            $_SESSION['success'] = 'Thêm danh mục thành công!';
            header('Location: ' . BASE_URL . '?action=admin-categories');
            exit;
        }
        $title = 'Thêm Danh Mục';
        $view  = 'admin/categories/form';
        require_once PATH_VIEW_MAIN;
    }

    public function categoryEdit()
    {
        requireAdmin();
        $id            = (int) ($_GET['id'] ?? 0);
        $categoryModel = new CategoryModel();
        $category      = $categoryModel->getById($id);

        if (!$category) {
            header('Location: ' . BASE_URL . '?action=admin-categories');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name'        => trim($_POST['name'] ?? ''),
                'slug'        => $category['slug'], // giữ nguyên slug cũ
                'description' => trim($_POST['description'] ?? ''),
            ];
            $categoryModel->update($id, $data);
            $_SESSION['success'] = 'Cập nhật danh mục thành công!';
            header('Location: ' . BASE_URL . '?action=admin-categories');
            exit;
        }

        $title = 'Sửa Danh Mục';
        $view  = 'admin/categories/form';
        require_once PATH_VIEW_MAIN;
    }

    public function categoryDelete()
    {
        requireAdmin();
        $id = (int) ($_GET['id'] ?? 0);
        if ($id <= 0) {
            header('Location: ' . BASE_URL . '?action=admin-categories');
            exit;
        }
        (new CategoryModel())->delete($id);
        $_SESSION['success'] = 'Xóa danh mục thành công!';
        header('Location: ' . BASE_URL . '?action=admin-categories');
        exit;
    }

    // ===== QUẢN LÝ SẢN PHẨM =====
    public function products()
    {
        requireAdmin();
        $productModel  = new ProductModel();
        $categoryModel = new CategoryModel();
        $products      = $productModel->getAll();
        $categories    = $categoryModel->getAll();
        $title         = 'Quản Lý Sản Phẩm';
        $view          = 'admin/products/index';
        require_once PATH_VIEW_MAIN;
    }

    public function productAdd()
    {
        requireAdmin();
        $categoryModel = new CategoryModel();
        $categories    = $categoryModel->getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->buildProductData();

            // Upload ảnh
            if (!empty($_FILES['image']['name'])) {
                try {
                    $data['image'] = upload_file('products', $_FILES['image']);
                } catch (Exception $e) {
                    $_SESSION['error'] = $e->getMessage();
                    header('Location: ' . BASE_URL . '?action=admin-product-add');
                    exit;
                }
            }

            $productModel = new ProductModel();
            $data['slug'] = $this->makeUniqueSlug($data['slug'], 'products');
            $newId = $productModel->insert($data);
            $_SESSION['success'] = 'Thêm sản phẩm thành công!';
            header('Location: ' . BASE_URL . '?action=admin-products');
            exit;
        }

        $product = null;
        $title   = 'Thêm Sản Phẩm';
        $view    = 'admin/products/form';
        require_once PATH_VIEW_MAIN;
    }

    public function productEdit()
    {
        requireAdmin();
        $id           = (int) ($_GET['id'] ?? 0);
        $productModel = new ProductModel();
        $product      = $productModel->getById($id);

        if (!$product) {
            header('Location: ' . BASE_URL . '?action=admin-products');
            exit;
        }

        $categoryModel = new CategoryModel();
        $categories    = $categoryModel->getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->buildProductData();

            // Giữ slug cũ để không phá link đã chia sẻ
            $data['slug'] = $product['slug'];

            // Giữ ảnh cũ nếu không upload mới
            $data['image'] = $product['image'];
            if (!empty($_FILES['image']['name'])) {
                try {
                    $data['image'] = upload_file('products', $_FILES['image']);
                } catch (Exception $e) {
                    $_SESSION['error'] = $e->getMessage();
                    header('Location: ' . BASE_URL . '?action=admin-product-edit&id=' . $id);
                    exit;
                }
            }

            $productModel->update($id, $data);
            $_SESSION['success'] = 'Cập nhật sản phẩm thành công!';
            header('Location: ' . BASE_URL . '?action=admin-products');
            exit;
        }

        $title = 'Sửa Sản Phẩm';
        $view  = 'admin/products/form';
        require_once PATH_VIEW_MAIN;
    }

    public function productDelete()
    {
        requireAdmin();
        $id = (int) ($_GET['id'] ?? 0);
        if ($id <= 0) {
            header('Location: ' . BASE_URL . '?action=admin-products');
            exit;
        }
        (new ProductModel())->delete($id);
        $_SESSION['success'] = 'Xóa sản phẩm thành công!';
        header('Location: ' . BASE_URL . '?action=admin-products');
        exit;
    }

    // ===== QUẢN LÝ USER =====
    public function users()
    {
        requireAdmin();
        $userModel = new UserModel();
        $users     = $userModel->getAll();
        $title     = 'Quản Lý Người Dùng';
        $view      = 'admin/users/index';
        require_once PATH_VIEW_MAIN;
    }

    public function userEdit()
    {
        requireAdmin();
        $id        = (int) ($_GET['id'] ?? 0);
        $userModel = new UserModel();
        $user      = $userModel->getById($id);

        if (!$user) {
            header('Location: ' . BASE_URL . '?action=admin-users');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $role = $_POST['role'] ?? 'user';
            if (!in_array($role, ['user', 'admin'])) $role = 'user';
            $userModel->updateRole($id, $role);
            $_SESSION['success'] = 'Cập nhật quyền người dùng thành công!';
            header('Location: ' . BASE_URL . '?action=admin-users');
            exit;
        }

        $title = 'Sửa Người Dùng';
        $view  = 'admin/users/form';
        require_once PATH_VIEW_MAIN;
    }

    public function userDelete()
    {
        requireAdmin();
        $id = (int) ($_GET['id'] ?? 0);
        if ($id <= 0 || $id === (int) $_SESSION['user']['id']) {
            $_SESSION['error'] = 'Không thể xóa tài khoản này.';
            header('Location: ' . BASE_URL . '?action=admin-users');
            exit;
        }
        (new UserModel())->delete($id);
        $_SESSION['success'] = 'Xóa người dùng thành công!';
        header('Location: ' . BASE_URL . '?action=admin-users');
        exit;
    }

    // ===== QUẢN LÝ BÌNH LUẬN =====
    public function comments()
    {
        requireAdmin();
        $commentModel = new CommentModel();
        $comments     = $commentModel->getAll();
        $title        = 'Quản Lý Bình Luận';
        $view         = 'admin/comments/index';
        require_once PATH_VIEW_MAIN;
    }

    public function commentDelete()
    {
        requireAdmin();
        $id = (int) ($_GET['id'] ?? 0);
        if ($id <= 0) {
            header('Location: ' . BASE_URL . '?action=admin-comments');
            exit;
        }
        (new CommentModel())->delete($id);
        $_SESSION['success'] = 'Xóa bình luận thành công!';
        header('Location: ' . BASE_URL . '?action=admin-comments');
        exit;
    }

    // ===== BÁO CÁO THỐNG KÊ =====
    public function stats()
    {
        requireAdmin();

        $productModel  = new ProductModel();
        $userModel     = new UserModel();
        $commentModel  = new CommentModel();
        $categoryModel = new CategoryModel();

        $allProducts     = $productModel->getAll();
        $categories      = $categoryModel->getAll();

        $totalProducts   = count($allProducts);
        $totalUsers      = $userModel->count();
        $totalComments   = $commentModel->count();
        $totalCategories = count($categories);

        // Thống kê số sản phẩm theo danh mục (không query thêm DB)
        $statsByCategory = [];
        foreach ($categories as $cat) {
            $count = 0;
            foreach ($allProducts as $p) {
                if ($p['category_id'] == $cat['id']) $count++;
            }
            $statsByCategory[] = [
                'name'  => $cat['name'],
                'count' => $count,
            ];
        }

        $title = 'Báo Cáo & Thống Kê';
        $view  = 'admin/stats';
        require_once PATH_VIEW_MAIN;
    }

    // ===== HELPERS PRIVATE =====
    private function makeSlug($string)
    {
        // Bảng chuyển đổi tiếng Việt sang ASCII
        $unicode = [
            'à','á','ạ','ả','ã','â','ầ','ấ','ậ','ẩ','ẫ','ă','ằ','ắ','ặ','ẳ','ẵ',
            'è','é','ẹ','ẻ','ẽ','ê','ề','ế','ệ','ể','ễ',
            'ì','í','ị','ỉ','ĩ',
            'ò','ó','ọ','ỏ','õ','ô','ồ','ố','ộ','ổ','ỗ','ơ','ờ','ớ','ợ','ở','ỡ',
            'ù','ú','ụ','ủ','ũ','ư','ừ','ứ','ự','ử','ữ',
            'ỳ','ý','ỵ','ỷ','ỹ','đ',
            'À','Á','Ạ','Ả','Ã','Â','Ầ','Ấ','Ậ','Ẩ','Ẫ','Ă','Ằ','Ắ','Ặ','Ẳ','Ẵ',
            'È','É','Ẹ','Ẻ','Ẽ','Ê','Ề','Ế','Ệ','Ể','Ễ',
            'Ì','Í','Ị','Ỉ','Ĩ',
            'Ò','Ó','Ọ','Ỏ','Õ','Ô','Ồ','Ố','Ộ','Ổ','Ỗ','Ơ','Ờ','Ớ','Ợ','Ở','Ỡ',
            'Ù','Ú','Ụ','Ủ','Ũ','Ư','Ừ','Ứ','Ự','Ử','Ữ',
            'Ỳ','Ý','Ỵ','Ỷ','Ỹ','Đ',
        ];
        $ascii = [
            'a','a','a','a','a','a','a','a','a','a','a','a','a','a','a','a','a',
            'e','e','e','e','e','e','e','e','e','e','e',
            'i','i','i','i','i',
            'o','o','o','o','o','o','o','o','o','o','o','o','o','o','o','o','o',
            'u','u','u','u','u','u','u','u','u','u','u',
            'y','y','y','y','y','d',
            'A','A','A','A','A','A','A','A','A','A','A','A','A','A','A','A','A',
            'E','E','E','E','E','E','E','E','E','E','E',
            'I','I','I','I','I',
            'O','O','O','O','O','O','O','O','O','O','O','O','O','O','O','O','O',
            'U','U','U','U','U','U','U','U','U','U','U',
            'Y','Y','Y','Y','Y','D',
        ];
        $string = str_replace($unicode, $ascii, $string);
        $string = strtolower(trim($string));
        $string = preg_replace('/[^a-z0-9\s\-]/', '', $string);
        $string = preg_replace('/[\s\-]+/', '-', $string);
        return trim($string, '-');
    }

    private function makeUniqueSlug($base, $table, $excludeId = null)
    {
        $pdo  = (new BaseModel())->getPdo();
        $slug = $base;
        $i    = 2;
        while (true) {
            $sql  = "SELECT COUNT(*) FROM {$table} WHERE slug = :slug" . ($excludeId ? ' AND id != :id' : '');
            $stmt = $pdo->prepare($sql);
            $params = [':slug' => $slug];
            if ($excludeId) $params[':id'] = $excludeId;
            $stmt->execute($params);
            if ((int) $stmt->fetchColumn() === 0) break;
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

    private function buildProductData()
    {
        return [
            'category_id' => (int) ($_POST['category_id'] ?? 0),
            'name'        => trim($_POST['name'] ?? ''),
            'slug'        => $this->makeSlug($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'price'       => (float) ($_POST['price'] ?? 0),
            'sale_price'  => !empty($_POST['sale_price']) ? (float) $_POST['sale_price'] : null,
            'stock'       => (int) ($_POST['stock'] ?? 0),
            'status'      => (int) ($_POST['status'] ?? 1),
            'image'       => '',
        ];
    }
}
