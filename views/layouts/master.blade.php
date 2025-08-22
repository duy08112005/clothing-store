<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<?php $isHome = (isset($_SERVER['REQUEST_URI']) && $_SERVER['REQUEST_URI'] == '/'); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clothing Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 0; background: linear-gradient(120deg,#f8fafc 60%,#e3e9f7 100%); }
        header {
            background: linear-gradient(90deg,#007bff 0%,#00c6ff 100%);
            color: #fff;
            padding: 30px 0 18px 0;
            text-align: center;
            box-shadow: 0 2px 12px #007bff22;
        }
        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            font-size: 2.2em;
            font-weight: bold;
            letter-spacing: 2px;
            color: #fff;
            text-shadow: 1px 2px 8px #0002;
        }
        .logo span {
            font-size: 1.2em;
        }
        nav {
            position: sticky;
            top: 0;
            z-index: 100;
            background: #fff;
            box-shadow: 0 2px 8px #007bff11;
            padding: 0;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            min-height: 54px;
        }
        nav a {
            color: #007bff;
            text-decoration: none;
            margin: 0 12px;
            font-weight: 500;
            padding: 10px 16px;
            border-radius: 6px;
            transition: background .2s, color .2s, box-shadow .18s, transform .18s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            position: relative;
        }
        nav a:hover {
            background: #007bff;
            color: #fff;
            box-shadow: 0 2px 12px #007bff33;
            transform: scale(1.06);
        }
        nav a::after {
            content: '';
            display: block;
            position: absolute;
            left: 18%;
            bottom: 6px;
            width: 64%;
            height: 2.5px;
            background: linear-gradient(90deg,#ff9800,#00c6ff);
            border-radius: 2px;
            opacity: 0;
            transition: opacity .18s;
        }
        nav a:hover::after {
            opacity: 1;
        }
        nav .active, nav a[style*='color:#ffd700'] {
            background: #ffd700;
            color: #222 !important;
            font-weight: bold;
        }
        .container {
            max-width: 1100px;
            margin: 36px auto;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 6px 32px #007bff18;
            padding: 36px 28px 32px 28px;
        }
        /* Banner */
        .home-banner {
            text-align: center;
            margin-bottom: 44px;
        }
        .home-banner img {
            width: 100%;
            max-width: 950px;
            border-radius: 18px;
            box-shadow: 0 4px 24px #007bff33;
            transition: box-shadow .22s, transform .22s;
        }
        .home-banner img:hover {
            box-shadow: 0 12px 48px #007bff44;
            transform: scale(1.02);
        }
        .home-banner h1 {
            margin-top: 32px;
            font-size: 2.3em;
            color: #007bff;
            font-weight: bold;
            letter-spacing: 1px;
        }
        .home-banner p {
            font-size: 1.18em;
            color: #444;
            margin-bottom: 0;
        }
        /* News */
        .home-news {
            margin-bottom: 44px;
        }
        .home-news h2 {
            color: #007bff;
            margin-bottom: 18px;
            font-size: 1.5em;
        }
        .news-list {
            display: flex;
            gap: 32px;
            flex-wrap: wrap;
            justify-content: center;
        }
        .news-card {
            background: linear-gradient(120deg,#f8faff 60%,#e3e9f7 100%);
            border-radius: 14px;
            box-shadow: 0 2px 12px #007bff11;
            padding: 18px 22px 16px 22px;
            min-width: 240px;
            max-width: 320px;
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: box-shadow .22s, transform .22s;
        }
        .news-card:hover {
            box-shadow: 0 8px 32px #007bff22;
            transform: translateY(-3px) scale(1.03);
        }
        .news-img {
            width: 100%;
            max-width: 260px;
            height: 140px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 2px 8px #007bff11;
            transition: transform .22s, box-shadow .22s;
            margin-bottom: 12px;
        }
        .news-img:hover {
            transform: scale(1.06) rotate(-1deg);
            box-shadow: 0 8px 24px #007bff33;
        }
        .news-title {
            font-size: 1.09em;
            font-weight: bold;
            color: #222;
            margin-bottom: 6px;
            text-align: center;
        }
        .news-desc {
            color: #555;
            font-size: 0.99em;
            margin-bottom: 8px;
            text-align: center;
        }
        .news-date {
            color: #888;
            font-size: 0.93em;
        }
        /* Categories */
        .home-categories {
            margin-bottom: 44px;
        }
        .home-categories h2 {
            color: #007bff;
            margin-bottom: 18px;
            font-size: 1.5em;
        }
        .category-list {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
            justify-content: center;
        }
        .category-link {
            background: linear-gradient(90deg,#e3e9f7 60%,#f8faff 100%);
            color: #007bff;
            padding: 13px 32px;
            border-radius: 10px;
            font-weight: 500;
            text-decoration: none;
            box-shadow: 0 2px 8px #007bff11;
            font-size: 1.08em;
            transition: background .18s, color .18s, box-shadow .18s;
        }
        .category-link:hover {
            background: #007bff;
            color: #fff;
            box-shadow: 0 4px 16px #007bff33;
        }
        /* Products */
        .home-products {
            margin-bottom: 44px;
        }
        .home-products h2 {
            color: #007bff;
            margin-bottom: 18px;
            font-size: 1.5em;
        }
        .product-list {
            display: flex;
            flex-wrap: wrap;
            gap: 28px;
            justify-content: center;
        }
        .product-card {
            background: linear-gradient(120deg,#f8faff 60%,#e3e9f7 100%);
            border-radius: 14px;
            box-shadow: 0 2px 12px #007bff11;
            width: 240px;
            padding: 18px 12px 20px 12px;
            text-align: center;
            transition: box-shadow .22s, transform .22s;
            border: 1.5px solid #e3e9f7;
        }
        .product-card:hover {
            box-shadow: 0 8px 32px #007bff22;
            transform: translateY(-4px) scale(1.03);
        }
        .product-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 2px 8px #007bff11;
            transition: transform .22s, box-shadow .22s;
        }
        .product-card img:hover {
            transform: scale(1.06) rotate(-1deg);
            box-shadow: 0 8px 24px #007bff33;
        }
        .product-card h3 {
            margin: 14px 0 8px;
            font-size: 1.13em;
            color: #007bff;
        }
        .product-card p {
            margin: 0 0 8px;
            color: #555;
            font-size: 0.99em;
        }
        .product-card .price {
            color: #e74c3c;
            font-weight: bold;
            font-size: 1.13em;
            margin-bottom: 8px;
        }
        /* Contact */
        .home-contact {
            margin-bottom: 24px;
        }
        .home-contact h2 {
            color: #007bff;
            margin-bottom: 18px;
            font-size: 1.5em;
        }
        .contact-box {
            background: linear-gradient(120deg,#f8faff 60%,#e3e9f7 100%);
            border-radius: 12px;
            box-shadow: 0 2px 8px #007bff11;
            padding: 22px 28px;
            max-width: 420px;
            margin: 0 auto;
            font-size: 1.08em;
        }
        .contact-box a {
            color: #007bff;
            text-decoration: none;
        }
        .contact-box a:hover {
            text-decoration: underline;
        }
        @media (max-width: 900px) {
            .container { padding: 10px; }
            .product-list, .news-list, .category-list { flex-direction: column; align-items: center; }
            .product-card, .news-card { width: 95%; max-width: 350px; }
        }
        footer {
            background: linear-gradient(90deg,#007bff 0%,#00c6ff 100%);
            color: #fff;
            text-align: center;
            padding: 18px 0;
            margin-top: 40px;
            border-radius: 0 0 12px 12px;
            box-shadow: 0 -2px 12px #007bff22;
        }
        .product-list { display: flex; flex-wrap: wrap; gap: 28px; justify-content: center; }
        .product-card {
            background: #f8faff;
            border-radius: 12px;
            box-shadow: 0 2px 12px #007bff11;
            width: 240px;
            padding: 18px 12px 20px 12px;
            text-align: center;
            transition: box-shadow .2s, transform .2s;
            border: 1.5px solid #e3e9f7;
        }
        .product-card:hover {
            box-shadow: 0 8px 32px #007bff22;
            transform: translateY(-4px) scale(1.03);
        }
        .product-card img {
            width: 100%; height: 180px; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 8px #007bff11;
        }
        .product-card h3 { margin: 14px 0 8px; font-size: 1.13em; color: #007bff; }
        .product-card p { margin: 0 0 8px; color: #555; font-size: 0.99em; }
        .product-card .price { color: #e74c3c; font-weight: bold; font-size: 1.13em; margin-bottom: 8px; }
        .btn {
            display: inline-block;
            background: linear-gradient(90deg,#007bff 0%,#00c6ff 100%);
            color: #fff;
            padding: 9px 22px;
            border-radius: 6px;
            text-decoration: none;
            margin-top: 10px;
            font-weight: 500;
            transition: background .2s, color .2s, box-shadow .2s;
            box-shadow: 0 2px 8px #007bff22;
            border: none;
            cursor: pointer;
        }
        .btn:hover {
            background: #0056b3;
            color: #fff;
            box-shadow: 0 4px 16px #007bff33;
        }
        @media (max-width: 700px) {
            .container { padding: 10px; }
            .product-list { flex-direction: column; align-items: center; }
            .product-card { width: 95%; }
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <span>👕</span> Clothing Store
        </div>
        <p style="font-size:1.15em;margin-top:10px;color:#f8f9fa;font-weight:600;text-shadow:0 1px 8px #007bff44;">Thời trang hiện đại, giá tốt cho mọi nhà</p>
    </header>
    <nav>
        <a href="/" class="nav-link-home"><span style="font-size:1.1em;">🏠</span> Trang chủ</a>
        <a href="/products" class="nav-link-products"><span style="font-size:1.1em;">👕</span> Sản phẩm</a>
        <a href="/cart" class="nav-link-cart" style="color:#ffd700;font-weight:bold;"><span style="font-size:1.1em;">🛒</span> Giỏ hàng</a>
        @if(session_status() === PHP_SESSION_ACTIVE && isset($_SESSION['user']))
            <span style="margin-left:20px;color:#0c0;font-weight:bold;">Xin chào, {{ $_SESSION['user']['name'] }}</span>
            <a href="/admin" class="nav-link-admin" style="margin-left:10px;background:linear-gradient(90deg,#007bff,#00c6ff);color:#fff;font-weight:600;padding:8px 18px;border-radius:6px;box-shadow:0 2px 8px #007bff33;transition:background .2s,transform .18s;display:inline-block;">
                <span style="font-size:1.1em;">🛠️</span> Admin
            </a>
            <a href="/logout" style="margin-left:10px;"><span style="font-size:1.1em;">🚪</span> Đăng xuất</a>
        @elseif(isset($_SESSION['user']))
            <span style="margin-left:20px;color:#0c0;font-weight:bold;">Xin chào, {{ $_SESSION['user']['name'] }}</span>
            <a href="/admin" class="nav-link-admin" style="margin-left:10px;background:linear-gradient(90deg,#007bff,#00c6ff);color:#fff;font-weight:600;padding:8px 18px;border-radius:6px;box-shadow:0 2px 8px #007bff33;transition:background .2s,transform .18s;display:inline-block;">
                <span style="font-size:1.1em;">🛠️</span> Admin
            </a>
            <a href="/logout" style="margin-left:10px;"><span style="font-size:1.1em;">🚪</span> Đăng xuất</a>
        @else
            <a href="/login" style="margin-left:20px;"><span style="font-size:1.1em;">👤</span> Đăng nhập</a>
            <a href="/register" class="nav-link-register" style="margin-left:10px;background:linear-gradient(90deg,#ff9800,#ff3c3c);color:#fff;font-weight:700;padding:10px 22px;border-radius:8px;box-shadow:0 2px 8px #ff980044;transition:background .2s,transform .18s;display:inline-block;">
                <span style="font-size:1.1em;">✨</span> Đăng ký
            </a>
        @endif
    </nav>
    <style>
        nav a {
            color: #007bff;
            text-decoration: none;
            margin: 0 12px;
            font-weight: 500;
            padding: 10px 16px;
            border-radius: 6px;
            transition: background .2s, color .2s, box-shadow .18s, transform .18s;
            display: inline-flex; align-items: center; gap: 6px;
            position: relative;
        }
        nav a:hover {
            background: #007bff;
            color: #fff;
            box-shadow: 0 2px 12px #007bff33;
            transform: scale(1.06);
        }
        nav a::after {
            content: '';
            display: block;
            position: absolute;
            left: 18%;
            bottom: 6px;
            width: 64%;
            height: 2.5px;
            background: linear-gradient(90deg,#ff9800,#00c6ff);
            border-radius: 2px;
            opacity: 0;
            transition: opacity .18s;
        }
        nav a:hover::after {
            opacity: 1;
        }
        nav .active, nav a[style*='color:#ffd700'] {
            background: #ffd700;
            color: #222 !important;
            font-weight: bold;
        }
    </style>
    @yield('ad_popup')
    <div class="container">
        @if(session_status() === PHP_SESSION_NONE) session_start(); @endif
        @if(isset($_SESSION['success']))
            <div id="popup-success" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:#0005;z-index:9999;align-items:center;justify-content:center;">
                <div style="background:#d4edda;color:#155724;padding:24px 38px;border-radius:12px;font-size:1.15em;font-weight:500;box-shadow:0 4px 24px #28a74544;text-align:center;min-width:260px;">
                    {{ $_SESSION['success'] }}<br>
                    <button onclick="document.getElementById('popup-success').style.display='none'" style="margin-top:18px;padding:8px 24px;border:none;border-radius:6px;background:#28a745;color:#fff;font-weight:bold;cursor:pointer;">Đóng</button>
                </div>
            </div>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    document.getElementById('popup-success').style.display = 'flex';
                    setTimeout(function(){
                        document.getElementById('popup-success').style.display = 'none';
                    }, 3500);
                });
            </script>
            <?php unset($_SESSION['success']); ?>
        @endif

        {{-- Popup quảng cáo tự động trên trang chủ --}}
        <?php if ($isHome): ?>
        <div id="ad-popup" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:#0007;z-index:99999;align-items:center;justify-content:center;">
            <div style="background:#fff;padding:36px 44px 32px 44px;border-radius:18px;box-shadow:0 8px 48px #007bff55;max-width:380px;text-align:center;position:relative;">
                <button onclick="document.getElementById('ad-popup').style.display='none'" style="position:absolute;top:12px;right:16px;background:none;border:none;font-size:1.5em;color:#888;cursor:pointer;">&times;</button>
                <div style="font-size:2.2em;margin-bottom:12px;">🎉</div>
                <h3 style="color:#007bff;font-weight:bold;margin-bottom:10px;">Khuyến mãi đặc biệt!</h3>
                <p style="color:#333;font-size:1.08em;margin-bottom:18px;">Nhập mã <b>FASHION10</b> để giảm ngay <span style='color:#e74c3c;font-weight:bold;'>10%</span> cho đơn hàng đầu tiên.<br>Chỉ áp dụng trong hôm nay!</p>
                <a href="/products" class="btn" style="background:linear-gradient(90deg,#ff9800,#ff3c3c);color:#fff;font-weight:600;font-size:1.08em;padding:10px 28px;margin-top:8px;">Mua ngay</a>
            </div>
        </div>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (window.location.pathname === '/' || window.location.pathname === '/index.php') {
                setTimeout(function(){
                    document.getElementById('ad-popup').style.display = 'flex';
                }, 800);
            }
        });
        </script>
        <?php endif; ?>

        @yield('banner')
        @yield('news')
        @yield('categories')
        @yield('products')
        @yield('payment')
        @yield('contact')
        @yield('content')
    </div>
    <footer>
        &copy; {{ date('Y') }} Clothing Store. All rights reserved.
    </footer>
</body>
</html>