<?php
namespace App\Controllers;
use eftec\bladeone\BladeOne;

class CheckoutController {
    public function index() {
        session_start();
        if (!isset($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }
        $cart = $_SESSION['cart'] ?? [];
        $products = [];
        $total = 0;
        foreach ($cart as $id => $qty) {
            foreach (\App\Models\Product::all() as $p) {
                if ($p['id'] == $id) {
                    $product = $p;
                    $product['qty'] = $qty;
                    $product['subtotal'] = $qty * $product['price'];
                    $products[] = $product;
                    $total += $product['subtotal'];
                    break;
                }
            }
        }
        $views = __DIR__ . '/../../views';
        $cache = __DIR__ . '/../../cache';
        $blade = new BladeOne($views, $cache, BladeOne::MODE_AUTO);
        echo $blade->run("checkout", ['products' => $products, 'total' => $total]);
    }

    public function submit() {
        session_start();
        if (!isset($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }
        // Ở đây bạn có thể lưu đơn hàng vào database nếu muốn
        unset($_SESSION['cart']);
        $views = __DIR__ . '/../../views';
        $cache = __DIR__ . '/../../cache';
        $blade = new BladeOne($views, $cache, BladeOne::MODE_AUTO);
        echo $blade->run("checkout_success");
    }
}
