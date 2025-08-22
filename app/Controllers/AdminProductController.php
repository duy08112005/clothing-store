<?php
namespace App\Controllers;
use eftec\bladeone\BladeOne;
use App\Models\Product;
use App\Models\Category;

class AdminProductController {
    private function requireAdmin() {
        session_start();
        if (!isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: /admin/login'); exit;
        }
    }
    // Removed duplicate add() method
    public function add() {
    $this->requireAdmin();
        $views = __DIR__ . '/../../views';
        $cache = __DIR__ . '/../../cache';
        $blade = new BladeOne($views, $cache, BladeOne::MODE_AUTO);
        $categories = Category::all();
        $error = '';
        $old = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $price = $_POST['price'] ?? 0;
            $image = $_POST['image'] ?? '';
            $category_id = $_POST['category_id'] ?? 0;
            $old = compact('name','description','price','image','category_id');
            if ($name === '' || $description === '' || !$price || !$category_id) {
                $error = 'Vui lòng nhập đầy đủ thông tin bắt buộc.';
            } else if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 1) {
                $error = 'File ảnh vượt quá dung lượng cho phép!';
            } else {
                // Xử lý upload ảnh
                if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
                    $targetDir = __DIR__ . '/../../public/images/';
                    $fileName = basename($_FILES['image_file']['name']);
                    $targetFile = $targetDir . $fileName;
                    $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                    $fileSize = $_FILES['image_file']['size'];
                    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
                    if (!in_array($fileType, $allowedTypes)) {
                        $error = 'Chỉ cho phép file ảnh JPG, PNG, GIF!';
                    } elseif ($fileSize > 2*1024*1024) {
                        $error = 'Dung lượng ảnh vượt quá 2MB!';
                    } else {
                        if (move_uploaded_file($_FILES['image_file']['tmp_name'], $targetFile)) {
                            $image = $fileName;
                        }
                    }
                }
                if (!$error) {
                    Product::create($name, $description, $price, $image, $category_id);
                    $_SESSION['success'] = 'Thêm sản phẩm thành công!';
                    header('Location: /admin/products'); exit;
                }
            }
        }
        echo $blade->run('admin.products.add', ['categories' => $categories, 'error' => $error, 'old' => $old]);
    }

    public function edit($id) {
    $this->requireAdmin();
        $views = __DIR__ . '/../../views';
        $cache = __DIR__ . '/../../cache';
        $blade = new BladeOne($views, $cache, BladeOne::MODE_AUTO);
        $categories = Category::all();
        $product = null;
        foreach (Product::all() as $p) { if ($p['id'] == $id) { $product = $p; break; } }
        if (!$product) { $_SESSION['error'] = 'Không tìm thấy sản phẩm!'; header('Location: /admin/products'); exit; }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $price = $_POST['price'] ?? 0;
            $image = $_POST['image'] ?? '';
            $category_id = $_POST['category_id'] ?? 0;
            if ($name === '' || $description === '' || !$price || !$category_id) {
                $error = 'Vui lòng nhập đầy đủ thông tin bắt buộc.';
            } else if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 1) {
                $error = 'File ảnh vượt quá dung lượng cho phép!';
            } else {
                // Xử lý upload ảnh
                if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
                    $targetDir = __DIR__ . '/../../public/images/';
                    $fileName = basename($_FILES['image_file']['name']);
                    $targetFile = $targetDir . $fileName;
                    if (move_uploaded_file($_FILES['image_file']['tmp_name'], $targetFile)) {
                        $image = $fileName;
                    }
                }
                Product::update($id, $name, $description, $price, $image, $category_id);
                $_SESSION['success'] = 'Cập nhật sản phẩm thành công!';
                header('Location: /admin/products'); exit;
            }
            // cập nhật lại dữ liệu hiển thị nếu có lỗi
            $product = array_merge($product, [
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'image' => $image,
                'category_id' => $category_id
            ]);
        }
        echo $blade->run('admin.products.edit', ['product' => $product, 'categories' => $categories, 'error' => $error]);
    }

    public function delete($id) {
    $this->requireAdmin();
        session_start();
        Product::delete($id);
        $_SESSION['success'] = 'Đã xóa sản phẩm!';
        header('Location: /admin/products'); exit;
    }
    public function index() {
        $keyword = $_GET['keyword'] ?? '';
        $category_id = $_GET['category_id'] ?? '';
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $perPage = 10;
        $products = Product::all();
        $categories = Category::all();
        // Gán tên danh mục cho từng sản phẩm
        foreach ($products as &$p) {
            foreach ($categories as $cat) {
                if ($p['category_id'] == $cat['id']) {
                    $p['category_name'] = $cat['name'];
                    break;
                }
            }
        }
        // Lọc
        if ($keyword) {
            $products = array_filter($products, function($p) use ($keyword) {
                return stripos($p['name'], $keyword) !== false;
            });
        }
        if ($category_id) {
            $products = array_filter($products, function($p) use ($category_id) {
                return $p['category_id'] == $category_id;
            });
        }
        $products = array_values($products); // reset keys
        $totalProducts = count($products);
        $totalPages = ceil($totalProducts / $perPage);
        $offset = ($page - 1) * $perPage;
        $productsPage = array_slice($products, $offset, $perPage);
        $views = __DIR__ . '/../../views';
        $cache = __DIR__ . '/../../cache';
        $blade = new BladeOne($views, $cache, BladeOne::MODE_AUTO);
        echo $blade->run("admin.products.index", [
            'products' => $productsPage,
            'categories' => $categories,
            'totalPages' => $totalPages,
            'currentPage' => $page,
            'keyword' => $keyword,
            'category_id' => $category_id
        ]);
    }
}
