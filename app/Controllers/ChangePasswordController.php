<?php
namespace App\Controllers;
use eftec\bladeone\BladeOne;
use App\Models\User;

class ChangePasswordController {
    public function showForm() {
        session_start();
        if (!isset($_SESSION['user'])) {
            header('Location: /login'); exit;
        }
        $views = __DIR__ . '/../../views';
        $cache = __DIR__ . '/../../cache';
        $blade = new BladeOne($views, $cache, BladeOne::MODE_AUTO);
        echo $blade->run('change_password');
    }

    public function change() {
        session_start();
        if (!isset($_SESSION['user'])) {
            header('Location: /login'); exit;
        }
        $user = $_SESSION['user'];
        $current = $_POST['current_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        $error = '';
        if (!User::verifyPassword($user['email'], $current)) {
            $error = 'Mật khẩu hiện tại không đúng';
        } elseif ($new !== $confirm) {
            $error = 'Mật khẩu mới xác nhận không khớp';
        } elseif (strlen($new) < 6) {
            $error = 'Mật khẩu mới phải từ 6 ký tự trở lên';
        } else {
            User::updatePassword($user['email'], $new);
            $_SESSION['success'] = 'Đổi mật khẩu thành công!';
            header('Location: /');
            exit;
        }
        $views = __DIR__ . '/../../views';
        $cache = __DIR__ . '/../../cache';
        $blade = new BladeOne($views, $cache, BladeOne::MODE_AUTO);
        echo $blade->run('change_password', ['error' => $error]);
    }
}
