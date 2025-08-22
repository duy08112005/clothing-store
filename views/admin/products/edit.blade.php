@extends('layouts.admin')
@section('content')
<div class="edit-product-page" style="position:relative;min-height:calc(100vh - 220px);padding-bottom:24px;">
    <div style="position:absolute;left:0;top:0;width:100%;height:100%;z-index:0;pointer-events:none;opacity:0.13;">
        <span style="font-size:5em;position:absolute;left:8%;top:12%;">👗</span>
        <span style="font-size:4.2em;position:absolute;right:10%;top:30%;">👟</span>
        <span style="font-size:4.5em;position:absolute;left:18%;bottom:10%;">👜</span>
        <span style="font-size:5em;position:absolute;right:14%;bottom:12%;">👖</span>
    </div>
    <div class="edit-product-content" style="position:relative;z-index:1;max-width:540px;margin:0 auto;">
        <h2 style="font-size:2.1em;font-weight:800;text-align:center;color:#2193b0;margin-bottom:18px;letter-spacing:1px;text-shadow:0 2px 12px #2193b033;display:flex;align-items:center;justify-content:center;gap:10px;">
            <span>🛠</span> Sửa sản phẩm: <span style="color:#e67e22;max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $product['name'] ?? '' }}</span>
        </h2>
        @if(!empty($error))
            <div style="background:#f8d7da;color:#721c24;padding:10px 18px;border-radius:8px;margin-bottom:18px;font-weight:500;box-shadow:0 2px 8px #e74c3c22;">{{ $error }}</div>
        @endif
        @include('admin.products._form', [
            'action' => '/admin/products/edit/' . $product['id'],
            'buttonText' => '✏️ Cập nhật',
            'product' => $product,
            'categories' => $categories,
            'editMode' => true
        ])
        <div style="text-align:center;margin-top:18px;">
            <a href="/admin/products" class="btn btn-secondary" style="font-size:1.08em;padding:8px 22px;border-radius:8px;font-weight:600;"><span style="font-size:1.1em;">↩️</span> Quay lại danh sách</a>
            <a href="/admin/products" class="btn btn-danger ms-2" style="font-size:1.08em;padding:8px 22px;border-radius:8px;font-weight:600;"><span style="font-size:1.1em;">❌</span> Hủy</a>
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
