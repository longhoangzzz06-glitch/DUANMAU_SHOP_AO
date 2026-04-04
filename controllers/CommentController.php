<?php

class CommentController
{
    public function store()
    {
        requireLogin();
        requirePost();

        $productId   = (int) ($_POST['product_id'] ?? 0);
        $productSlug = trim($_POST['product_slug'] ?? '');
        $content     = trim($_POST['content'] ?? '');
        $rating      = (int) ($_POST['rating'] ?? 5);

        // Validate
        if ($rating < 1 || $rating > 5) $rating = 5;

        if ($productId <= 0 || $content === '' || $productSlug === '') {
            header('Location: ' . BASE_URL . '?action=products');
            exit;
        }

        $commentModel = new CommentModel();
        $commentModel->insert([
            'product_id' => $productId,
            'user_id'    => $_SESSION['user']['id'],
            'content'    => $content,
            'rating'     => $rating,
        ]);

        $_SESSION['success'] = 'Bình luận đã được đăng!';
        header('Location: ' . BASE_URL . '?action=product-detail&slug=' . $productSlug . '#comments');
        exit;
    }
}
