<?php
namespace App\Controllers;
use eftec\bladeone\BladeOne;
use App\Models\User;

class AdminUserController {
    private function requireAdmin() {
        session_start();
        if (!isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: /admin/login'); exit;
        }
    }
    public function index() {
    $this->requireAdmin();
        $users = [];
        $db = new \PDO("mysql:host=localhost;dbname=clothing;charset=utf8", "root", "12345678");
        $stmt = $db->query("SELECT * FROM users");
        $users = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        $views = __DIR__ . '/../../views';
        $cache = __DIR__ . '/../../cache';
        $blade = new BladeOne($views, $cache, BladeOne::MODE_AUTO);
        echo $blade->run("admin.users.index", [
            'users' => $users
        ]);
    }
}
