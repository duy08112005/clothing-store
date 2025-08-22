<?php
namespace App\Controllers;
use eftec\bladeone\BladeOne;
use App\Models\Category;

class AdminCategoryController {
    private function requireAdmin() {
        session_start();
        if (!isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: /admin/login'); exit;
        }
    }
    public function add() {
    $this->requireAdmin();
        $views = __DIR__ . '/../../views';
        $cache = __DIR__ . '/../../cache';
        $blade = new BladeOne($views, $cache, BladeOne::MODE_AUTO);
        $error = '';
        $old = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $parent_id = $_POST['parent_id'] ?? null;
            $status = $_POST['status'] ?? 'inactive';
            $old = compact('name','description','parent_id','status');
            if ($name === '') {
                $error = 'Vui lòng nhập tên danh mục.';
            } else {
                \App\Models\Category::create($name, $description, $parent_id, $status);
                $_SESSION['success'] = 'Thêm danh mục thành công!';
                header('Location: /admin/categories'); exit;
            }
        }
        $categories = \App\Models\Category::all();
        echo $blade->run('admin.categories.add', ['categories' => $categories, 'error' => $error, 'old' => $old]);
    }

    public function edit($id) {
    $this->requireAdmin();
        $views = __DIR__ . '/../../views';
        $cache = __DIR__ . '/../../cache';
        $blade = new BladeOne($views, $cache, BladeOne::MODE_AUTO);
        $category = \App\Models\Category::find($id);
        $categories = \App\Models\Category::all();
        $error = '';
        $old = $category;
        if (!$category) {
            $_SESSION['error'] = 'Không tìm thấy danh mục!';
            header('Location: /admin/categories'); exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $parent_id = $_POST['parent_id'] ?? null;
            $status = $_POST['status'] ?? 'inactive';
            $old = compact('name','description','parent_id','status');
            if ($name === '') {
                $error = 'Vui lòng nhập tên danh mục.';
            } else {
                \App\Models\Category::update($id, $name, $description, $parent_id, $status);
                $_SESSION['success'] = 'Cập nhật danh mục thành công!';
                header('Location: /admin/categories'); exit;
            }
        }
        echo $blade->run('admin.categories.edit', ['category' => $category, 'categories' => $categories, 'error' => $error, 'old' => $old]);
    }
    public function index() {
    $this->requireAdmin();
        if (!isset($_SESSION['show_category_welcome'])) {
            $_SESSION['show_category_welcome'] = true;
        }
        $categories = Category::all();
        $views = __DIR__ . '/../../views';
        $cache = __DIR__ . '/../../cache';
        $blade = new BladeOne($views, $cache, BladeOne::MODE_AUTO);
        echo $blade->run("admin.categories.index", [
            'categories' => $categories
        ]);
    }

    // Removed duplicate edit() method

    public function delete($id) {
    $this->requireAdmin();
        $category = Category::find($id);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($category) {
                Category::delete($id);
                $_SESSION['success'] = 'Xóa danh mục thành công!';
            } else {
                $_SESSION['error'] = 'Không tìm thấy danh mục!';
            }
            header('Location: /admin/categories'); exit;
        }
        $views = __DIR__ . '/../../views';
        $cache = __DIR__ . '/../../cache';
        $blade = new BladeOne($views, $cache, BladeOne::MODE_AUTO);
        echo $blade->run("admin.categories.delete", [
            'category' => $category
        ]);
    }
}
