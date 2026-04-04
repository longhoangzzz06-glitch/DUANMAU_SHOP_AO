<?php

class AuthController
{
    // ===== ĐĂNG NHẬP =====
    public function login()
    {
        if (isset($_SESSION['user'])) {
            header('Location: ' . BASE_URL);
            exit;
        }
        $title = 'Đăng Nhập';
        $view  = 'auth/login';
        require_once PATH_VIEW_MAIN;
    }

    public function loginPost()
    {
        requirePost();

        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            $_SESSION['error'] = 'Vui lòng nhập đầy đủ thông tin.';
            header('Location: ' . BASE_URL . '?action=login');
            exit;
        }

        $userModel = new UserModel();
        $user      = $userModel->getByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            $_SESSION['error'] = 'Email hoặc mật khẩu không đúng.';
            header('Location: ' . BASE_URL . '?action=login');
            exit;
        }

        $_SESSION['user'] = [
            'id'     => $user['id'],
            'name'   => $user['name'],
            'email'  => $user['email'],
            'avatar' => $user['avatar'],
            'role'   => $user['role'],
        ];

        if ($user['role'] === 'admin') {
            header('Location: ' . BASE_URL . '?action=admin');
        } else {
            header('Location: ' . BASE_URL);
        }
        exit;
    }

    // ===== ĐĂNG KÝ =====
    public function register()
    {
        if (isset($_SESSION['user'])) {
            header('Location: ' . BASE_URL);
            exit;
        }
        $title = 'Đăng Ký';
        $view  = 'auth/register';
        require_once PATH_VIEW_MAIN;
    }

    public function registerPost()
    {
        requirePost();

        $name     = trim($_POST['name'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';

        if ($name === '' || $email === '' || $password === '') {
            $_SESSION['error'] = 'Vui lòng nhập đầy đủ thông tin.';
            header('Location: ' . BASE_URL . '?action=register');
            exit;
        }

        if (strlen($password) < 6) {
            $_SESSION['error'] = 'Mật khẩu phải có ít nhất 6 ký tự.';
            header('Location: ' . BASE_URL . '?action=register');
            exit;
        }

        if ($password !== $confirm) {
            $_SESSION['error'] = 'Mật khẩu xác nhận không khớp.';
            header('Location: ' . BASE_URL . '?action=register');
            exit;
        }

        $userModel = new UserModel();

        if ($userModel->getByEmail($email)) {
            $_SESSION['error'] = 'Email này đã được đăng ký.';
            header('Location: ' . BASE_URL . '?action=register');
            exit;
        }

        $userModel->insert([
            'name'     => $name,
            'email'    => $email,
            'password' => $password,
        ]);

        $_SESSION['success'] = 'Đăng ký thành công! Vui lòng đăng nhập.';
        header('Location: ' . BASE_URL . '?action=login');
        exit;
    }

    // ===== ĐĂNG XUẤT =====
    public function logout()
    {
        session_unset();
        session_destroy();
        header('Location: ' . BASE_URL);
        exit;
    }

    // ===== HỒ SƠ CÁ NHÂN =====
    public function profile()
    {
        requireLogin();
        $userModel = new UserModel();
        $user      = $userModel->getById($_SESSION['user']['id']);
        $title     = 'Hồ Sơ Của Tôi';
        $view      = 'auth/profile';
        require_once PATH_VIEW_MAIN;
    }

    public function profilePost()
    {
        requireLogin();
        requirePost();

        $id      = $_SESSION['user']['id'];
        $data    = [
            'name'    => trim($_POST['name'] ?? ''),
            'phone'   => trim($_POST['phone'] ?? ''),
            'address' => trim($_POST['address'] ?? ''),
            'avatar'  => $_SESSION['user']['avatar'],
        ];

        // Upload avatar nếu có
        if (!empty($_FILES['avatar']['name'])) {
            try {
                $data['avatar'] = upload_file('avatars', $_FILES['avatar']);
            } catch (Exception $e) {
                $_SESSION['error'] = $e->getMessage();
                header('Location: ' . BASE_URL . '?action=profile');
                exit;
            }
        }

        $userModel = new UserModel();
        $userModel->updateProfile($id, $data);

        // Cập nhật session
        $_SESSION['user']['name']   = $data['name'];
        $_SESSION['user']['avatar'] = $data['avatar'];
        $_SESSION['success']        = 'Cập nhật thông tin thành công!';
        header('Location: ' . BASE_URL . '?action=profile');
        exit;
    }

    // ===== ĐỔI MẬT KHẨU =====
    public function changePassword()
    {
        requireLogin();
        $title = 'Đổi Mật Khẩu';
        $view  = 'auth/change_password';
        require_once PATH_VIEW_MAIN;
    }

    public function changePasswordPost()
    {
        requireLogin();
        requirePost();

        $id          = $_SESSION['user']['id'];
        $oldPassword = $_POST['old_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirm     = $_POST['confirm_password'] ?? '';

        if ($newPassword === '' || strlen($newPassword) < 6) {
            $_SESSION['error'] = 'Mật khẩu mới phải có ít nhất 6 ký tự.';
            header('Location: ' . BASE_URL . '?action=change-password');
            exit;
        }

        $userModel = new UserModel();
        $user      = $userModel->getById($id);

        if (!password_verify($oldPassword, $user['password'])) {
            $_SESSION['error'] = 'Mật khẩu cũ không đúng.';
            header('Location: ' . BASE_URL . '?action=change-password');
            exit;
        }

        if ($newPassword !== $confirm) {
            $_SESSION['error'] = 'Mật khẩu mới không khớp.';
            header('Location: ' . BASE_URL . '?action=change-password');
            exit;
        }

        $userModel->updatePassword($id, $newPassword);
        $_SESSION['success'] = 'Đổi mật khẩu thành công!';
        header('Location: ' . BASE_URL . '?action=profile');
        exit;
    }
}
