<?php

class HomeController
{
    public function index()
    {
        $productModel  = new ProductModel();
        $categoryModel = new CategoryModel();

        $title      = 'Trang Chủ - Shop Áo';
        $view       = 'home/index';
        $products   = $productModel->getAll();
        $categories = $categoryModel->getAll();

        // Sản phẩm đang SALE
        $saleProducts = array_values(array_filter($products, fn($p) => !empty($p['sale_price'])));

        // Danh mục có nhiều sản phẩm nhất
        $catCount = [];
        foreach ($products as $p) {
            if ($p['category_id']) {
                $catCount[$p['category_id']] = ($catCount[$p['category_id']] ?? 0) + 1;
            }
        }
        $featuredCategory = null;
        if (!empty($catCount)) {
            arsort($catCount);
            $topCatId = array_key_first($catCount);
            foreach ($categories as $cat) {
                if ($cat['id'] == $topCatId) {
                    $featuredCategory = $cat;
                    break;
                }
            }
        }

        // Sort & filter cho section sản phẩm mới nhất
        $homeSort        = $_GET['sort'] ?? '';
        $homeFilterSale  = isset($_GET['sale']) && $_GET['sale'] === '1';
        $homeFilterStock = isset($_GET['in_stock']) && $_GET['in_stock'] === '1';
        $homeCategoryId  = (int) ($_GET['category_id'] ?? 0);

        $filteredProducts = $products;

        if ($homeCategoryId > 0) {
            $filteredProducts = array_values(array_filter($filteredProducts, fn($p) => $p['category_id'] == $homeCategoryId));
        }
        if ($homeFilterSale) {
            $filteredProducts = array_values(array_filter($filteredProducts, fn($p) => !empty($p['sale_price'])));
        }
        if ($homeFilterStock) {
            $filteredProducts = array_values(array_filter($filteredProducts, fn($p) => $p['stock'] > 0));
        }

        usort($filteredProducts, function($a, $b) use ($homeSort) {
            $priceA = !empty($a['sale_price']) ? $a['sale_price'] : $a['price'];
            $priceB = !empty($b['sale_price']) ? $b['sale_price'] : $b['price'];
            return match($homeSort) {
                'price_asc'  => $priceA <=> $priceB,
                'price_desc' => $priceB <=> $priceA,
                'name_asc'   => strcmp($a['name'], $b['name']),
                'name_desc'  => strcmp($b['name'], $a['name']),
                default      => $b['id'] <=> $a['id'],
            };
        });

        require_once PATH_VIEW_MAIN;
    }

    public function notFound()
    {
        $title = '404 - Không tìm thấy trang';
        $view  = 'errors/404';
        http_response_code(404);
        require_once PATH_VIEW_MAIN;
    }
}
