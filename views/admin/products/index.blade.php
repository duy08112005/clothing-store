<a href="/admin/products/add" class="cat-action-btn edit-btn" style="margin-top:20px;font-weight:600;font-size:1.08em;">➕ Thêm sản phẩm mới</a>
@extends('layouts.admin')
@section('content')

<h2 style="text-align:center;font-weight:700;color:#2193b0;margin-bottom:18px;">Quản lý sản phẩm</h2>
<style>
  .admin-table-wrap { width:100%; overflow-x:auto; }
  .admin-table {
    width:100%; border-collapse:separate; border-spacing:0; background:#fff; border-radius:18px; box-shadow:0 2px 16px #2193b022; overflow:hidden;
  }
  .admin-table th {
    background:linear-gradient(90deg,#2193b0 0%,#6dd5ed 100%); color:#fff; font-weight:700; padding:12px 8px; border:none; font-size:1.08em;
  }
  .admin-table td {
    padding:14px 8px; background:#f5f5f5; color:#333; font-size:1.05em; border-bottom:1px solid #e0e0e0; vertical-align:middle; transition:background .18s;
  }
  .admin-table tr:last-child td { border-bottom:none; }
  .admin-table tr:hover td { background:#f0f6fa; }
  .admin-table .product-img {
    width:72px; height:72px; object-fit:cover; border-radius:12px; box-shadow:0 2px 8px #2193b022;
  }
  .admin-table .product-name { font-weight:600; color:#222; }
  .admin-table .action-btn {
    display:inline-flex; align-items:center; gap:4px; border:none; border-radius:8px; font-size:1em; font-weight:600; padding:7px 16px; cursor:pointer; transition:background .18s,transform .18s; text-decoration:none;
  }
  .admin-table .edit-btn {
    background:linear-gradient(90deg,#ffe082,#ffd54f); color:#333;
  }
  .admin-table .edit-btn:hover { background:#ffd54f; transform:scale(1.07); }
  .admin-table .delete-btn {
    background:linear-gradient(90deg,#ff5252,#ff1744); color:#fff;
  }
  .admin-table .delete-btn:hover { background:#ff1744; transform:scale(1.07); }
  .admin-table .action-btn i { font-style:normal; }
  .admin-pagination {
    margin:30px 0; display:flex; justify-content:center; gap:8px;
  }
  .admin-pagination .page-link {
    min-width:36px; padding:7px 14px; border-radius:8px; border:none; background:#f5f5f5; color:#2193b0; font-weight:600; font-size:1.08em; transition:background .18s, color .18s;
  }
  .admin-pagination .active .page-link, .admin-pagination .page-link.active {
    background:linear-gradient(90deg,#2193b0 0%,#6dd5ed 100%); color:#fff; box-shadow:0 2px 8px #2193b044;
  }
  .admin-pagination .page-link:hover { background:#e3e9f7; color:#2193b0; }
  @media (max-width: 900px) {
    .admin-table th, .admin-table td { padding:10px 4px; font-size:0.98em; }
    .admin-table .product-img { width:54px; height:54px; }
  }
  @media (max-width: 700px) {
    .admin-table, .admin-table thead, .admin-table tbody, .admin-table tr, .admin-table th, .admin-table td { display:block; width:100%; }
    .admin-table thead { display:none; }
    .admin-table tr { margin-bottom:18px; background:#fff; border-radius:14px; box-shadow:0 2px 8px #2193b022; }
    .admin-table td { border:none; border-bottom:1px solid #e0e0e0; padding:12px 10px; }
    .admin-table .product-img { width:100%; height:160px; margin-bottom:8px; }
    .admin-table .action-btn { width:100%; justify-content:center; margin-bottom:6px; }
    .admin-pagination { flex-wrap:wrap; }
  }
</style>

<form method="get" action="" class="row g-2 align-items-end mb-4" style="max-width:600px;margin:20px auto 30px;">
    <input type="hidden" name="url" value="admin-products">
    <div class="col-md-5">
        <label class="form-label">Tìm kiếm tên sản phẩm</label>
        <input type="text" name="keyword" value="{{ $_GET['keyword'] ?? '' }}" class="form-control" placeholder="Nhập tên sản phẩm...">
    </div>
    <div class="col-md-4">
        <label class="form-label">Danh mục</label>
        <select name="category_id" class="form-select">
            <option value="">Tất cả danh mục</option>
            @foreach($categories as $cat)
                <option value="{{ $cat['id'] }}" @if(isset($_GET['category_id']) && $_GET['category_id']==$cat['id']) selected @endif>{{ $cat['name'] }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <button class="btn btn-primary w-100">Lọc</button>
    </div>
</form>

<div class="admin-table-wrap">
<table class="admin-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Ảnh</th>
            <th>Tên sản phẩm</th>
            <th>Danh mục</th>
            <th>Giá</th>
            <th>Trạng thái</th>
            <th>Thao tác</th>
        </tr>
    </thead>
    <tbody>
        @foreach($products as $product)
        <tr style="border-radius:18px;box-shadow:0 1.5px 8px #2193b022;margin-bottom:10px;">
            <td>{{ $product['id'] }}</td>
            <td style="text-align:center;">
              @php
                $icon = '👕';
                if(isset($product['category_name'])) {
                  if(stripos($product['category_name'],'áo')!==false) $icon='👔';
                  elseif(stripos($product['category_name'],'quần')!==false) $icon='👖';
                  elseif(stripos($product['category_name'],'váy')!==false) $icon='👗';
                  elseif(stripos($product['category_name'],'giày')!==false) $icon='👟';
                  elseif(stripos($product['category_name'],'túi')!==false) $icon='👜';
                }
              @endphp
              <span style="font-size:2em;display:block;">{{ $icon }}</span>
              <img src="/images/{{ $product['image'] }}" class="product-img" alt="Ảnh sản phẩm">
            </td>
            <td class="product-name">{{ $product['name'] }}</td>
            <td>{{ $product['category_name'] ?? '' }}</td>
            <td>{{ number_format($product['price'],0,',','.') }} VNĐ</td>
            <td>
              @php $status = isset($product['status']) ? $product['status'] : 'active'; @endphp
              @if($status=='active')
                <span style="display:inline-block;padding:4px 14px;border-radius:16px;background:linear-gradient(90deg,#43e97b,#38f9d7);color:#fff;font-weight:600;font-size:0.98em;">Hoạt động</span>
              @else
                <span style="display:inline-block;padding:4px 14px;border-radius:16px;background:#bbb;color:#fff;font-weight:600;font-size:0.98em;">Ẩn</span>
              @endif
            </td>
            <td>
                <a href="/admin/products/edit/{{ $product['id'] }}" class="action-btn edit-btn"><i>✏️</i> Sửa</a>
                <a href="/admin/products/delete/{{ $product['id'] }}" class="action-btn delete-btn" onclick="return confirmDelete(this)"><i>🗑️</i> Xóa</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>

<div class="admin-pagination">
    @if(isset($totalPages) && $totalPages > 1)
        <nav>
            <ul class="pagination" style="gap:6px;">
                @for($i = 1; $i <= $totalPages; $i++)
                    <li class="page-item @if(isset($currentPage) && $currentPage == $i) active @endif">
                        <form method="get" action="" style="display:inline;">
                            <input type="hidden" name="url" value="admin-products">
                            @if(isset($keyword) && $keyword)
                                <input type="hidden" name="keyword" value="{{ $keyword }}">
                            @endif
                            @if(isset($category_id) && $category_id)
                                <input type="hidden" name="category_id" value="{{ $category_id }}">
                            @endif
                            <input type="hidden" name="page" value="{{ $i }}">
                            <button class="page-link @if(isset($currentPage) && $currentPage == $i) active @endif">{{ $i }}</button>
                        </form>
                    </li>
                @endfor
            </ul>
        </nav>
    @endif
</div>

<a href="/admin/products/add" class="btn btn-success" style="margin-top:20px;font-weight:600;font-size:1.08em;">➕ Thêm sản phẩm mới</a>
<script>
function confirmDelete(el) {
  const href = el.getAttribute('href');
  Swal.fire({
    title: 'Bạn có chắc muốn xóa?',
    text: 'Hành động này không thể hoàn tác!',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Xóa',
    cancelButtonText: 'Hủy',
    confirmButtonColor: '#d33',
    cancelButtonColor: '#aaa',
    reverseButtons: true,
    focusCancel: true,
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = href;
    }
  });
  return false;
}
// Toast notification
@if(isset($_SESSION['success']))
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
  @php unset($_SESSION['success']); @endphp
@endif
@if(isset($_SESSION['error']))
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
  @php unset($_SESSION['error']); @endphp
@endif
</script>
@endsection
