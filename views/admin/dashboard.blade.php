@extends('layouts.admin')
@section('content')
@if(isset($showWelcome) && $showWelcome)
<script>
Swal.fire({
    toast: true,
    position: 'top-end',
    icon: 'success',
    title: 'Chào mừng bạn đến trang quản trị',
    showConfirmButton: false,
    timer: 2500,
    timerProgressBar: true,
    customClass: { popup: 'swal2-toast' },
    didOpen: toast => {
        toast.addEventListener('mouseenter', Swal.stopTimer)
        toast.addEventListener('mouseleave', Swal.resumeTimer)
    },
    ariaLive: 'polite'
});
</script>
@endif
<div class="row mb-4">
    <div class="col-12">
        <h2 style="color:#2c3e50;font-weight:600;margin-bottom:8px;">Chào mừng đến trang quản trị</h2>
        <p style="color:#7f8c8d;margin-bottom:0;">Quản lý toàn bộ hệ thống shop thời trang của bạn</p>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stats-card">
            <h3>{{ $productCount }}</h3>
            <p>Tổng sản phẩm</p>
            <small style="opacity:0.8;">📦 Kho hàng</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <h3>{{ $orderCount ?? 0 }}</h3>
            <p>Đơn hàng hôm nay</p>
            <small style="opacity:0.8;">🛒 Bán hàng</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
            <h3>{{ $userCount }}</h3>
            <p>Khách hàng</p>
            <small style="opacity:0.8;">👥 Thành viên</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
            <h3>₫{{ number_format($revenue ?? 0, 0, ',', '.') }}</h3>
            <p>Doanh thu tháng</p>
            <small style="opacity:0.8;">💰 Thu nhập</small>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><span>📈</span> Hoạt động gần đây</h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Sản phẩm mới được thêm</span>
                        <small class="text-muted">5 phút trước</small>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Đơn hàng #1234 được đặt</span>
                        <small class="text-muted">10 phút trước</small>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Khách hàng mới đăng ký</span>
                        <small class="text-muted">15 phút trước</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><span>🎯</span> Quản lý nhanh</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-3">
                    <a href="/admin/products/add" class="btn btn-outline-primary">
                        <span>➕</span> Thêm sản phẩm mới
                    </a>
                    <a href="/admin/categories/add" class="btn btn-outline-success">
                        <span>📂</span> Thêm danh mục mới
                    </a>
                    <a href="/admin/products" class="btn btn-outline-info">
                        <span>📋</span> Xem tất cả sản phẩm
                    </a>
                    <a href="/admin/users" class="btn btn-outline-warning">
                        <span>👥</span> Quản lý người dùng
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if(isset($_SESSION['success']))
    <script>
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: '{{ $_SESSION['success'] }}',
            showConfirmButton: false,
            timer: 2200,
            timerProgressBar: true,
            customClass: { popup: 'swal2-toast' },
            didOpen: toast => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            },
            ariaLive: 'polite'
        });
    </script>
    @php unset($_SESSION['success']); @endphp
@endif
@if(isset($_SESSION['error']))
    <script>
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'error',
            title: '{{ $_SESSION['error'] }}',
            showConfirmButton: false,
            timer: 2200,
            timerProgressBar: true,
            customClass: { popup: 'swal2-toast' },
            didOpen: toast => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            },
            ariaLive: 'polite'
        });
    </script>
    @php unset($_SESSION['error']); @endphp
@endif
@endsection
