<?php

class CommentModel extends BaseModel
{
    protected $table = 'comments';

    // Lấy bình luận theo sản phẩm (kèm tên user)
    public function getByProduct($productId)
    {
        $stmt = $this->pdo->prepare(
            "SELECT c.*, u.name AS user_name, u.avatar AS user_avatar
             FROM {$this->table} c
             LEFT JOIN users u ON u.id = c.user_id
             WHERE c.product_id = :pid
             ORDER BY c.created_at DESC"
        );
        $stmt->execute([':pid' => $productId]);
        return $stmt->fetchAll();
    }

    // Lấy tất cả bình luận (dành cho admin)
    public function getAll()
    {
        $sql = "SELECT c.*, u.name AS user_name, p.name AS product_name, p.slug AS product_slug
                FROM {$this->table} c
                LEFT JOIN users u ON u.id = c.user_id
                LEFT JOIN products p ON p.id = c.product_id
                ORDER BY c.created_at DESC";
        return $this->pdo->query($sql)->fetchAll();
    }

    // Thêm bình luận
    public function insert($data)
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO {$this->table} (product_id, user_id, content, rating)
             VALUES (:product_id, :user_id, :content, :rating)"
        );
        $stmt->execute([
            ':product_id' => $data['product_id'],
            ':user_id'    => $data['user_id'],
            ':content'    => $data['content'],
            ':rating'     => $data['rating'] ?? 5,
        ]);
        return $this->pdo->lastInsertId();
    }

    // Xóa bình luận
    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // Đếm tổng bình luận
    public function count()
    {
        return (int) $this->pdo->query("SELECT COUNT(*) FROM {$this->table}")->fetchColumn();
    }
}
