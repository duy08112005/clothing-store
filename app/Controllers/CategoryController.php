<?php
namespace App\Controllers;
use eftec\bladeone\BladeOne;
use App\Models\Category;
use App\Models\Product;

class CategoryController {
    public function index($id) {
        $views = __DIR__ . '/../../views';
        $cache = __DIR__ . '/../../cache';
        $blade = new BladeOne($views, $cache, BladeOne::MODE_AUTO);
        
        // Get current page from URL parameter
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $page = max(1, $page); // Ensure page is at least 1
        
        $categories = Category::all();
        
        // Get paginated products for this category
        $paginatedData = Product::findByCategoryPaginated($id, $page, 9);
        
        $category = null;
        foreach ($categories as $cat) {
            if ($cat['id'] == $id) {
                $category = $cat;
                break;
            }
        }
        
        echo $blade->run("category", [
            'products' => $paginatedData['data'],
            'categories' => $categories,
            'category' => $category,
            'pagination' => $paginatedData,
            'category_id' => $id
        ]);
    }
}
