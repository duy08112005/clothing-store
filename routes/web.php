<?php
// PHP2-style Router class
class Router {
    private $routes = [];
    private $notFound;

    public function get($pattern, $callback) {
        $this->addRoute('GET', $pattern, $callback);
    }
    public function post($pattern, $callback) {
        $this->addRoute('POST', $pattern, $callback);
    }
    public function addRoute($method, $pattern, $callback) {
        $this->routes[] = [
            'method' => $method,
            'pattern' => $this->convertPattern($pattern),
            'original' => $pattern,
            'callback' => $callback
        ];
    }
    public function notFound($callback) {
        $this->notFound = $callback;
    }
    private function convertPattern($pattern) {
        // Convert /product/{id} to regex
        return '#^' . preg_replace('#\{([a-zA-Z0-9_]+)\}#', '(?P<$1>[^/]+)', $pattern) . '$#';
    }
    public function dispatch() {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $method = $_SERVER['REQUEST_METHOD'];
        foreach ($this->routes as $route) {
            if ($route['method'] === $method && preg_match($route['pattern'], $uri, $matches)) {
                $params = [];
                foreach ($matches as $key => $value) {
                    if (!is_int($key)) $params[$key] = $value;
                }
                $callback = $route['callback'];
                if (is_string($callback) && strpos($callback, '@') !== false) {
                    list($controller, $action) = explode('@', $callback);
                    if (class_exists($controller)) {
                        return call_user_func_array([new $controller, $action], $params);
                    }
                } elseif (is_callable($callback)) {
                    return call_user_func_array($callback, $params);
                }
            }
        }
        if ($this->notFound) {
            call_user_func($this->notFound);
        } else {
            http_response_code(404);
            echo "404 - Not Found";
        }
    }
}

$router = new Router();

// Định nghĩa route GET cho người dùng công khai
$router->get('/', App\Controllers\HomeController::class . '@index');
$router->get('/products', App\Controllers\ProductController::class . '@index');
$router->get('/product/{id}', App\Controllers\ProductController::class . '@show');
$router->get('/category/{id}', App\Controllers\CategoryController::class . '@index');
$router->get('/cart', App\Controllers\CartController::class . '@index');
$router->get('/login', App\Controllers\AuthController::class . '@showLogin');
$router->get('/register', App\Controllers\AuthController::class . '@showRegister');

// Định nghĩa route cho Admin (trang quản trị riêng biệt)
$router->get('/admin', App\Controllers\AdminController::class . '@dashboard');
$router->get('/admin/login', App\Controllers\AdminController::class . '@showLogin');
// Định nghĩa route cho Admin (trang quản trị riêng biệt)
$router->get('/admin', App\Controllers\AdminController::class . '@dashboard');
$router->get('/admin/login', App\Controllers\AdminController::class . '@showLogin');
$router->get('/admin/products', App\Controllers\AdminProductController::class . '@index');
$router->get('/admin/products/add', App\Controllers\AdminProductController::class . '@add');
$router->post('/admin/products/add', App\Controllers\AdminProductController::class . '@add');
$router->get('/admin/products/edit/{id}', App\Controllers\AdminProductController::class . '@edit');
$router->post('/admin/products/edit/{id}', App\Controllers\AdminProductController::class . '@edit');
$router->get('/admin/products/delete/{id}', App\Controllers\AdminProductController::class . '@delete');
$router->post('/admin/products/delete/{id}', App\Controllers\AdminProductController::class . '@delete');
$router->get('/admin/categories', App\Controllers\AdminCategoryController::class . '@index');
$router->get('/admin/categories/add', App\Controllers\AdminCategoryController::class . '@add');
$router->post('/admin/categories/add', App\Controllers\AdminCategoryController::class . '@add');
$router->get('/admin/categories/edit/{id}', App\Controllers\AdminCategoryController::class . '@edit');
$router->post('/admin/categories/edit/{id}', App\Controllers\AdminCategoryController::class . '@edit');
$router->get('/admin/categories/delete/{id}', App\Controllers\AdminCategoryController::class . '@delete');
$router->post('/admin/categories/delete/{id}', App\Controllers\AdminCategoryController::class . '@delete');
$router->get('/admin/users', App\Controllers\AdminUserController::class . '@index');
$router->get('/checkout', App\Controllers\CheckoutController::class . '@index');
$router->get('/logout', App\Controllers\AuthController::class . '@logout');
$router->get('/cart/add/{id}', App\Controllers\CartController::class . '@add');
// Định nghĩa route GET cho giỏ hàng
$router->get('/cart/remove/{id}', App\Controllers\CartController::class . '@remove');
$router->get('/cart/clear', App\Controllers\CartController::class . '@clear');
// Định nghĩa route POST cho người dùng
$router->post('/login', App\Controllers\AuthController::class . '@login');
$router->post('/register', App\Controllers\AuthController::class . '@register');
$router->post('/checkout', App\Controllers\CheckoutController::class . '@submit');

// Định nghĩa route POST cho Admin
$router->post('/admin/login', App\Controllers\AdminController::class . '@login');

// Not found handler
$router->notFound(function() {
    http_response_code(404);
    echo "404 - Not Found";
});

$router->dispatch();