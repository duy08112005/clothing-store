<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Clothing Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            font-family: 'Segoe UI', Arial, sans-serif; 
            margin: 0; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .admin-header {
            background: linear-gradient(90deg, #2c3e50 0%, #34495e 100%);
            color: #fff;
            padding: 20px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .admin-header h1 {
            margin: 0;
            font-size: 1.8em;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .admin-nav {
            background: #fff;
            padding: 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .admin-nav .nav-link {
            color: #2c3e50;
            font-weight: 500;
            padding: 15px 20px;
            border-right: 1px solid #eee;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .admin-nav .nav-link:hover {
            background: #f8f9fa;
            color: #667eea;
        }
        .admin-nav .nav-link.active {
            background: #667eea;
            color: #fff;
        }
        .admin-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .admin-content {
            background: #fff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            min-height: calc(100vh - 200px);
        }
        .btn-back {
            background: linear-gradient(90deg, #95a5a6, #bdc3c7);
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }
        .btn-back:hover {
            background: linear-gradient(90deg, #7f8c8d, #95a5a6);
            color: #fff;
            transform: translateY(-2px);
        }
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
            transition: transform 0.3s;
        }
        .stats-card:hover {
            transform: translateY(-5px);
        }
        .stats-card h3 {
            font-size: 2.5em;
            margin: 0;
            font-weight: 700;
        }
        .stats-card p {
            margin: 5px 0 0;
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="admin-header">
        <div class="admin-container">
            <div class="d-flex justify-content-between align-items-center">
                <h1>
                    <span style="font-size: 1.2em;">🛠️</span>
                    Admin Panel - Clothing Store
                </h1>
                <div class="d-flex align-items-center gap-3">
                    @if(isset($_SESSION['user']))
                        <span style="color: #ecf0f1;">Xin chào, {{ $_SESSION['user']['name'] }}</span>
                    @endif
                    <a href="/" class="btn-back">
                        <span>🏠</span> Về trang chủ
                    </a>
                    <a href="/logout" class="btn-back">
                        <span>🚪</span> Đăng xuất
                    </a>
                </div>
            </div>
        </div>
    </div>

    <nav class="admin-nav">
        <div class="admin-container">
            <div class="d-flex">
                <a href="/admin" class="nav-link @if($_SERVER['REQUEST_URI'] == '/admin') active @endif">
                    <span>📊</span> Dashboard
                </a>
                <a href="/admin/products" class="nav-link @if(strpos($_SERVER['REQUEST_URI'], '/admin/products') === 0) active @endif">
                    <span>👕</span> Quản lý sản phẩm
                </a>
                <a href="/admin/categories" class="nav-link @if(strpos($_SERVER['REQUEST_URI'], '/admin/categories') === 0) active @endif">
                    <span>📂</span> Quản lý danh mục
                </a>
                <a href="/admin/users" class="nav-link @if(strpos($_SERVER['REQUEST_URI'], '/admin/users') === 0) active @endif">
                    <span>👥</span> Quản lý người dùng
                </a>
            </div>
        </div>
    </nav>

    <div class="admin-container">
        <div class="admin-content">
            @if(isset($_SESSION['success']))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Thành công!</strong> {{ $_SESSION['success'] }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['success']); ?>
            @endif

            @if(isset($_SESSION['error']))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Lỗi!</strong> {{ $_SESSION['error'] }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['error']); ?>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
