<?php
namespace App\Controllers;
use eftec\bladeone\BladeOne;
use App\Models\Product;

class CartController {
    public function index() {
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
        $cart = $_SESSION['cart'] ?? [];
        $products = [];
        $total = 0;
        foreach ($cart as $id => $qty) {
            $product = null;
            foreach (Product::all() as $p) {
                if ($p['id'] == $id) {
                    $product = $p;
                    break;
                }
            }
            if ($product) {
                $product['qty'] = $qty;
                $product['subtotal'] = $qty * $product['price'];
                $products[] = $product;
                $total += $product['subtotal'];
            }
        }
        $views = __DIR__ . '/../../views';
        $cache = __DIR__ . '/../../cache';
        $blade = new BladeOne($views, $cache, BladeOne::MODE_AUTO);
        echo $blade->run("cart", ['products' => $products, 'total' => $total]);
    }

    public function add($id) {
        session_start();
        if ($id) {
            if (!isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id] = 1;
            } else {
                $_SESSION['cart'][$id]++;
            }
        }
        header('Location: /cart');
        exit;
    }

    public function remove() {
        session_start();
        $id = $_GET['id'] ?? 0;
        if ($id && isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        header('Location: /cart');
        exit;
    }

    public function clear() {
        session_start();
        unset($_SESSION['cart']);
        header('Location: /cart');
        exit;
    }
}
