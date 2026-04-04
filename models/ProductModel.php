<?php

class ProductModel extends BaseModel
{
    protected $table = 'products';

    // Lấy tất cả sản phẩm (kèm tên danh mục)
    public function getAll()
    {
        $sql = "SELECT p.*, c.name AS category_name
                FROM {$this->table} p
                LEFT JOIN categories c ON c.id = p.category_id
                ORDER BY p.id DESC";
        return $this->pdo->query($sql)->fetchAll();
    }

    // Lấy sản phẩm theo id
    public function getById($id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT p.*, c.name AS category_name
             FROM {$this->table} p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.id = :id"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // Lấy sản phẩm theo slug
    public function getBySlug($slug)
    {
        $stmt = $this->pdo->prepare(
            "SELECT p.*, c.name AS category_name
             FROM {$this->table} p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.slug = :slug"
        );
        $stmt->execute([':slug' => $slug]);
        return $stmt->fetch();
    }

    // Lấy sản phẩm theo danh mục
    public function getByCategory($categoryId)
    {
        $stmt = $this->pdo->prepare(
            "SELECT p.*, c.name AS category_name
             FROM {$this->table} p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.category_id = :cid
             ORDER BY p.id DESC"
        );
        $stmt->execute([':cid' => $categoryId]);
        return $stmt->fetchAll();
    }

    // Tìm kiếm sản phẩm theo tên
    public function search($keyword)
    {
        $stmt = $this->pdo->prepare(
            "SELECT p.*, c.name AS category_name
             FROM {$this->table} p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.name LIKE :kw
             ORDER BY p.id DESC"
        );
        $stmt->execute([':kw' => "%{$keyword}%"]);
        return $stmt->fetchAll();
    }

    // Thêm sản phẩm
    public function insert($data)
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO {$this->table} (category_id, name, slug, description, price, sale_price, image, stock, status)
             VALUES (:category_id, :name, :slug, :description, :price, :sale_price, :image, :stock, :status)"
        );
        $stmt->execute([
            ':category_id'  => $data['category_id'],
            ':name'         => $data['name'],
            ':slug'         => $data['slug'],
            ':description'  => $data['description'] ?? '',
            ':price'        => $data['price'],
            ':sale_price'   => $data['sale_price'] ?? null,
            ':image'        => $data['image'] ?? '',
            ':stock'        => $data['stock'] ?? 0,
            ':status'       => $data['status'] ?? 1,
        ]);
        return $this->pdo->lastInsertId();
    }

    // Cập nhật sản phẩm
    public function update($id, $data)
    {
        $stmt = $this->pdo->prepare(
            "UPDATE {$this->table}
             SET category_id = :category_id, name = :name, slug = :slug,
                 description = :description, price = :price, sale_price = :sale_price,
                 image = :image, stock = :stock, status = :status
             WHERE id = :id"
        );
        return $stmt->execute([
            ':category_id'  => $data['category_id'],
            ':name'         => $data['name'],
            ':slug'         => $data['slug'],
            ':description'  => $data['description'] ?? '',
            ':price'        => $data['price'],
            ':sale_price'   => $data['sale_price'] ?? null,
            ':image'        => $data['image'] ?? '',
            ':stock'        => $data['stock'] ?? 0,
            ':status'       => $data['status'] ?? 1,
            ':id'           => $id,
        ]);
    }

    // Cập nhật slug (dùng sau insert để gắn -id)
    public function updateSlug($id, $slug)
    {
        $stmt = $this->pdo->prepare("UPDATE {$this->table} SET slug = :slug WHERE id = :id");
        return $stmt->execute([':slug' => $slug, ':id' => $id]);
    }

    // Xóa sản phẩm
    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // Đếm tổng sản phẩm
    public function count()
    {
        return (int) $this->pdo->query("SELECT COUNT(*) FROM {$this->table}")->fetchColumn();
    }
}
