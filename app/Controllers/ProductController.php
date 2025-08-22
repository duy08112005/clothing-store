<?php
namespace App\Controllers;
use eftec\bladeone\BladeOne;
use App\Models\Product;

class ProductController {
    public function index() {
        $views = __DIR__ . '/../../views';
        $cache = __DIR__ . '/../../cache';
        $blade = new BladeOne($views, $cache, BladeOne::MODE_AUTO);
        // Lấy tham số lọc/tìm kiếm
        $params = [];
        if (!empty($_GET['q'])) $params['q'] = $_GET['q'];
        if (!empty($_GET['category_id'])) $params['category_id'] = $_GET['category_id'];
        if (!empty($_GET['price'])) $params['price'] = $_GET['price'];
        if (!empty($_GET['rating'])) $params['rating'] = $_GET['rating'];
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $page = max(1, $page);
        $paginatedData = Product::searchAndFilter($params, $page, 9);
        echo $blade->run("products", [
            'products' => $paginatedData['data'],
            'pagination' => $paginatedData,
            'params' => $params
        ]);
    }

    public function show($id) {
        $views = __DIR__ . '/../../views';
        $cache = __DIR__ . '/../../cache';
        $blade = new BladeOne($views, $cache, BladeOne::MODE_AUTO);
        $product = null;
        if ($id) {
            $products = \App\Models\Product::all();
            foreach ($products as $p) {
                if ($p['id'] == $id) {
                    $product = $p;
                    break;
                }
            }
        }
        echo $blade->run("product_detail", ['product' => $product]);
    }
}