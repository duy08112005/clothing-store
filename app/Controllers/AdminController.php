<?php
namespace App\Controllers;
use eftec\bladeone\BladeOne;

class AdminController {
    public function login() {
        session_start();
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $db = new \PDO("mysql:host=localhost;dbname=clothing;charset=utf8mb4", "root", "12345678", [
            \PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8mb4'"
        ]);
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin'");
        $stmt->execute([$email]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['role'] = 'admin';
            $_SESSION['user'] = $user;
            $_SESSION['show_admin_welcome'] = true;
            header('Location: /admin'); exit;
        } else {
            $views = __DIR__ . '/../../views';
            $cache = __DIR__ . '/../../cache';
            $blade = new \eftec\bladeone\BladeOne($views, $cache, \eftec\bladeone\BladeOne::MODE_AUTO);
            $error = 'Tài khoản hoặc mật khẩu admin không đúng!';
            echo $blade->run('login', ['error' => $error]);
        }
    }
    public function showLogin() {
        $views = __DIR__ . '/../../views';
        $cache = __DIR__ . '/../../cache';
        $blade = new \eftec\bladeone\BladeOne($views, $cache, \eftec\bladeone\BladeOne::MODE_AUTO);
        echo $blade->run('login');
    }
    private function requireAdmin() {
        session_start();
        if (!isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: /admin/login'); exit;
        }
    }
    public function dashboard() {
        $this->requireAdmin();
        $views = __DIR__ . '/../../views';
        $cache = __DIR__ . '/../../cache';
        $blade = new BladeOne($views, $cache, BladeOne::MODE_AUTO);

        // Đếm số lượng sản phẩm, danh mục, người dùng
        $productCount = count(\App\Models\Product::all());
        $categoryCount = count(\App\Models\Category::all());
        $userCount = $this->countUsers();

        // Đếm số đơn hàng hôm nay và doanh thu tháng (nếu có bảng orders)
        $orderCount = 0;
        $revenue = 0;
        try {
            $db = new \PDO("mysql:host=localhost;dbname=clothing;charset=utf8", "root", "12345678");
            // Đơn hàng hôm nay
            $today = date('Y-m-d');
            $stmt = $db->prepare("SELECT COUNT(*) FROM orders WHERE DATE(created_at) = ?");
            $stmt->execute([$today]);
            $orderCount = (int)$stmt->fetchColumn();
            // Doanh thu tháng
            $month = date('Y-m');
            $stmt2 = $db->prepare("SELECT SUM(total) FROM orders WHERE DATE_FORMAT(created_at, '%Y-%m') = ?");
            $stmt2->execute([$month]);
            $revenue = (int)$stmt2->fetchColumn();
        } catch (\Exception $e) {}

        $showWelcome = false;
        if (isset($_SESSION['show_admin_welcome']) && $_SESSION['show_admin_welcome']) {
            $showWelcome = true;
            unset($_SESSION['show_admin_welcome']);
        }
        echo $blade->run("admin.dashboard", [
            'productCount' => $productCount,
            'categoryCount' => $categoryCount,
            'userCount' => $userCount,
            'orderCount' => $orderCount,
            'revenue' => $revenue,
            'showWelcome' => $showWelcome,
        ]);
    }

    private function countUsers() {
        $db = new \PDO("mysql:host=localhost;dbname=clothing;charset=utf8", "root", "12345678");
        $stmt = $db->query("SELECT COUNT(*) FROM users");
        return (int)$stmt->fetchColumn();
    }
}