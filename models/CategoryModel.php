<?php

class CategoryModel extends BaseModel
{
    protected $table = 'categories';

    // Lấy tất cả danh mục
    public function getAll()
    {
        $stmt = $this->pdo->query("SELECT * FROM {$this->table} ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    // Lấy danh mục theo id
    public function getById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // Thêm danh mục
    public function insert($data)
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO {$this->table} (name, slug, description) VALUES (:name, :slug, :description)"
        );
        $stmt->execute([
            ':name'        => $data['name'],
            ':slug'        => $data['slug'],
            ':description' => $data['description'] ?? '',
        ]);
        return $this->pdo->lastInsertId();
    }

    // Cập nhật danh mục
    public function update($id, $data)
    {
        $stmt = $this->pdo->prepare(
            "UPDATE {$this->table} SET name = :name, slug = :slug, description = :description WHERE id = :id"
        );
        return $stmt->execute([
            ':name'        => $data['name'],
            ':slug'        => $data['slug'],
            ':description' => $data['description'] ?? '',
            ':id'          => $id,
        ]);
    }

    // Cập nhật slug (dùng sau insert để gắn -id)
    public function updateSlug($id, $slug)
    {
        $stmt = $this->pdo->prepare("UPDATE {$this->table} SET slug = :slug WHERE id = :id");
        return $stmt->execute([':slug' => $slug, ':id' => $id]);
    }

    // Xóa danh mục
    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
