<?php

class UserModel extends BaseModel
{
    protected $table = 'users';

    // Lấy tất cả user
    public function getAll()
    {
        $stmt = $this->pdo->query("SELECT * FROM {$this->table} ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    // Lấy user theo id
    public function getById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // Lấy user theo email
    public function getByEmail($email)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE email = :email");
        $stmt->execute([':email' => $email]);
        return $stmt->fetch();
    }

    // Thêm user mới
    public function insert($data)
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO {$this->table} (name, email, password, phone, address, avatar, role)
             VALUES (:name, :email, :password, :phone, :address, :avatar, :role)"
        );
        $stmt->execute([
            ':name'     => $data['name'],
            ':email'    => $data['email'],
            ':password' => password_hash($data['password'], PASSWORD_DEFAULT),
            ':phone'    => $data['phone'] ?? '',
            ':address'  => $data['address'] ?? '',
            ':avatar'   => $data['avatar'] ?? '',
            ':role'     => $data['role'] ?? 'user',
        ]);
        return $this->pdo->lastInsertId();
    }

    // Cập nhật thông tin cá nhân
    public function updateProfile($id, $data)
    {
        $stmt = $this->pdo->prepare(
            "UPDATE {$this->table}
             SET name = :name, phone = :phone, address = :address, avatar = :avatar
             WHERE id = :id"
        );
        return $stmt->execute([
            ':name'    => $data['name'],
            ':phone'   => $data['phone'] ?? '',
            ':address' => $data['address'] ?? '',
            ':avatar'  => $data['avatar'] ?? '',
            ':id'      => $id,
        ]);
    }

    // Đổi mật khẩu
    public function updatePassword($id, $newPassword)
    {
        $stmt = $this->pdo->prepare(
            "UPDATE {$this->table} SET password = :password WHERE id = :id"
        );
        return $stmt->execute([
            ':password' => password_hash($newPassword, PASSWORD_DEFAULT),
            ':id'       => $id,
        ]);
    }

    // Admin cập nhật role/status
    public function updateRole($id, $role)
    {
        $stmt = $this->pdo->prepare("UPDATE {$this->table} SET role = :role WHERE id = :id");
        return $stmt->execute([':role' => $role, ':id' => $id]);
    }

    // Xóa user
    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // Đếm tổng user
    public function count()
    {
        return (int) $this->pdo->query("SELECT COUNT(*) FROM {$this->table}")->fetchColumn();
    }
}
