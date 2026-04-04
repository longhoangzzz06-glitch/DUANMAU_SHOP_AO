<?php

class ProductController
{
    public function index()
    {
        $productModel  = new ProductModel();
        $categoryModel = new CategoryModel();

        $categories = $categoryModel->getAll();
        $keyword    = trim($_GET['keyword'] ?? '');
        $categoryId = (int) ($_GET['category_id'] ?? 0);
        $sort        = $_GET['sort'] ?? '';
        $filterSale  = isset($_GET['sale']) && $_GET['sale'] === '1';
        $filterStock = isset($_GET['in_stock']) && $_GET['in_stock'] === '1';
        $priceMinRaw = $_GET['price_min'] ?? '';
        $priceMaxRaw = $_GET['price_max'] ?? '';
        $priceMin    = $priceMinRaw !== '' ? (float) $priceMinRaw : null;
        $priceMax    = $priceMaxRaw !== '' ? (float) $priceMaxRaw : null;

        if ($keyword !== '') {
            $products = $productModel->search($keyword);
        } elseif ($categoryId > 0) {
            $products = $productModel->getByCategory($categoryId);
        } else {
            $products = $productModel->getAll();
        }

        // Filter SALE
        if ($filterSale) {
            $products = array_values(array_filter($products, fn($p) => !empty($p['sale_price'])));
        }

        // Filter còn hàng
        if ($filterStock) {
            $products = array_values(array_filter($products, fn($p) => $p['stock'] > 0));
        }

        // Filter giá
        if ($priceMin !== null) {
            $products = array_values(array_filter($products, function($p) use ($priceMin) {
                $price = !empty($p['sale_price']) ? $p['sale_price'] : $p['price'];
                return $price >= $priceMin;
            }));
        }
        if ($priceMax !== null && $priceMax > 0) {
            $products = array_values(array_filter($products, function($p) use ($priceMax) {
                $price = !empty($p['sale_price']) ? $p['sale_price'] : $p['price'];
                return $price <= $priceMax;
            }));
        }

        // Sort
        usort($products, function($a, $b) use ($sort) {
            $priceA = !empty($a['sale_price']) ? $a['sale_price'] : $a['price'];
            $priceB = !empty($b['sale_price']) ? $b['sale_price'] : $b['price'];
            return match($sort) {
                'price_asc'  => $priceA <=> $priceB,
                'price_desc' => $priceB <=> $priceA,
                'name_asc'   => strcmp($a['name'], $b['name']),
                'name_desc'  => strcmp($b['name'], $a['name']),
                default      => $b['id'] <=> $a['id'], // mới nhất
            };
        });

        $title = 'Sản Phẩm - Shop Áo';
        $view  = 'products/index';
        require_once PATH_VIEW_MAIN;
    }

    public function detail()
    {
        $slug = trim($_GET['slug'] ?? '');
        if ($slug === '') {
            header('Location: ' . BASE_URL . '?action=products');
            exit;
        }

        $productModel = new ProductModel();
        $commentModel = new CommentModel();

        $product = $productModel->getBySlug($slug);

        if (!$product) {
            header('Location: ' . BASE_URL . '?action=products');
            exit;
        }

        $comments = $commentModel->getByProduct($product['id']);
        $title    = $product['name'] . ' - Shop Áo';
        $view     = 'products/detail';
        require_once PATH_VIEW_MAIN;
    }
}
