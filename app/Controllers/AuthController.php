<?php
namespace App\Controllers;
use eftec\bladeone\BladeOne;
use App\Models\User;

class AuthController {
    public function showLogin() {
        $views = __DIR__ . '/../../views';
        $cache = __DIR__ . '/../../cache';
        $blade = new BladeOne($views, $cache, BladeOne::MODE_AUTO);
        echo $blade->run("login");
    }
    public function login() {
        session_start();
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $user = User::findByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user;
            $_SESSION['success'] = 'Đăng nhập thành công!';
            header('Location: /');
            exit;
        } else {
            $error = 'Email hoặc mật khẩu không đúng';
            $views = __DIR__ . '/../../views';
            $cache = __DIR__ . '/../../cache';
            $blade = new BladeOne($views, $cache, BladeOne::MODE_AUTO);
            echo $blade->run("login", ['error' => $error]);
        }
    }
    public function showRegister() {
        $views = __DIR__ . '/../../views';
        $cache = __DIR__ . '/../../cache';
        $blade = new BladeOne($views, $cache, BladeOne::MODE_AUTO);
        echo $blade->run("register");
    }
    public function register() {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm'] ?? '';
        $role = $_POST['role'] ?? 'user';
        if ($password !== $confirm) {
            $error = 'Mật khẩu xác nhận không khớp';
        } else if (User::findByEmail($email)) {
            $error = 'Email đã tồn tại';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            User::create($name, $email, $hash, $role);
            session_start();
            $_SESSION['success'] = 'Đăng ký thành công! Vui lòng đăng nhập.';
            header('Location: /login');
            exit;
        }
        $views = __DIR__ . '/../../views';
        $cache = __DIR__ . '/../../cache';
        $blade = new BladeOne($views, $cache, BladeOne::MODE_AUTO);
        echo $blade->run("register", ['error' => $error]);
    }
    public function logout() {
        session_start();
        unset($_SESSION['user']);
        header('Location: /');
        exit;
    }
}
