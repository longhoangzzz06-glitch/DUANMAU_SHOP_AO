<?php

if (!function_exists('debug')) {
    function debug($data)
    {
        echo '<pre>';
        print_r($data);
        die;
    }
}

if (!function_exists('upload_file')) {
    function upload_file($folder, $file)
    {
        // Kiểm tra lỗi upload từ PHP
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('Lỗi upload file (code: ' . $file['error'] . ')');
        }

        // Chỉ cho phép ảnh
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExtensions)) {
            throw new Exception('Chỉ được upload file ảnh (jpg, jpeg, png, gif, webp).');
        }

        // Giới hạn 5MB
        if ($file['size'] > 5 * 1024 * 1024) {
            throw new Exception('File ảnh không được vượt quá 5MB.');
        }

        // Tạo tên file an toàn (không dùng tên gốc từ client)
        $fileName   = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $targetFile = $folder . '/' . $fileName;
        $targetDir  = PATH_ASSETS_UPLOADS . $folder;

        // Tạo thư mục con nếu chưa tồn tại (avatars/, products/...)
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        if (move_uploaded_file($file['tmp_name'], PATH_ASSETS_UPLOADS . $targetFile)) {
            return $targetFile;
        }

        throw new Exception('Upload file không thành công!');
    }
}