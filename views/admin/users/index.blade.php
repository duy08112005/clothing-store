
@extends('layouts.admin')
@section('content')
<h2 style="text-align:center;font-weight:700;color:#2193b0;margin-bottom:18px;">Quản lý người dùng</h2>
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
  .admin-table .avatar-img {
    width:54px; height:54px; object-fit:cover; border-radius:50%; box-shadow:0 2px 8px #2193b022;
  }
  .admin-table .user-name { font-weight:600; color:#222; }
  .admin-table .role-badge {
    display:inline-block; padding:4px 12px; border-radius:12px; font-size:0.98em; font-weight:600; color:#fff;
  }
  .admin-table .role-admin { background:linear-gradient(90deg,#ff9800,#ff5722); }
  .admin-table .role-user { background:linear-gradient(90deg,#2193b0,#6dd5ed); }
  .admin-table .status-badge {
    display:inline-block; padding:4px 12px; border-radius:12px; font-size:0.98em; font-weight:600;
  }
  .admin-table .status-active { background:linear-gradient(90deg,#4CAF50,#43e97b); color:#fff; }
  .admin-table .status-locked { background:linear-gradient(90deg,#ff5252,#ff1744); color:#fff; }
  .admin-table .status-new { background:linear-gradient(90deg,#ffd54f,#fffde4); color:#333; }
  .admin-table .action-btn {
    display:inline-flex; align-items:center; gap:4px; border:none; border-radius:8px; font-size:1em; font-weight:600; padding:7px 16px; cursor:pointer; transition:background .18s,transform .18s; text-decoration:none;
  }
  .admin-table .edit-btn {
    background:linear-gradient(90deg,#ffe082,#ffd54f); color:#333;
  }
  .admin-table .edit-btn:hover { background:#ffd54f; transform:scale(1.07); }
  .admin-table .lock-btn {
    background:linear-gradient(90deg,#ff5252,#ff1744); color:#fff;
  }
  .admin-table .lock-btn:hover { background:#ff1744; transform:scale(1.07); }
  .admin-table .unlock-btn {
    background:linear-gradient(90deg,#4CAF50,#43e97b); color:#fff;
  }
  .admin-table .unlock-btn:hover { background:#43e97b; transform:scale(1.07); }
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
    .admin-table .avatar-img { width:40px; height:40px; }
  }
  @media (max-width: 700px) {
    .admin-table, .admin-table thead, .admin-table tbody, .admin-table tr, .admin-table th, .admin-table td { display:block; width:100%; }
    .admin-table thead { display:none; }
    .admin-table tr { margin-bottom:18px; background:#fff; border-radius:14px; box-shadow:0 2px 8px #2193b022; }
    .admin-table td { border:none; border-bottom:1px solid #e0e0e0; padding:12px 10px; }
    .admin-table .avatar-img { width:100%; height:120px; margin-bottom:8px; }
    .admin-table .action-btn { width:100%; justify-content:center; margin-bottom:6px; }
    .admin-pagination { flex-wrap:wrap; }
  }
</style>

<form method="get" action="" style="max-width:700px;margin:0 auto 24px auto;display:flex;gap:12px;flex-wrap:wrap;align-items:end;">
  <input type="text" name="keyword" value="{{ $_GET['keyword'] ?? '' }}" class="form-control" placeholder="Tìm kiếm tên/email..." style="flex:2;min-width:160px;">
  <select name="role" class="form-select" style="flex:1;min-width:120px;">
    <option value="">Tất cả vai trò</option>
    <option value="admin" @if(isset($_GET['role']) && $_GET['role']=='admin') selected @endif>Admin</option>
    <option value="user" @if(isset($_GET['role']) && $_GET['role']=='user') selected @endif>Người dùng</option>
  </select>
  <select name="status" class="form-select" style="flex:1;min-width:120px;">
    <option value="">Tất cả trạng thái</option>
    <option value="active" @if(isset($_GET['status']) && $_GET['status']=='active') selected @endif>Hoạt động</option>
    <option value="locked" @if(isset($_GET['status']) && $_GET['status']=='locked') selected @endif>Khoá</option>
    <option value="new" @if(isset($_GET['status']) && $_GET['status']=='new') selected @endif>Mới đăng ký</option>
  </select>
  <button class="btn btn-primary">Lọc</button>
</form>

<div class="admin-table-wrap">
<table class="admin-table">
  <thead>
    <tr>
      <th>ID</th>
      <th>Ảnh đại diện</th>
      <th>Tên</th>
      <th>Email</th>
      <th>Vai trò</th>
      <th>Trạng thái</th>
      <th>Ngày tạo</th>
      <th>Thao tác</th>
    </tr>
  </thead>
  <tbody>
    @foreach($users as $user)
    <tr>
      <td>{{ $user['id'] }}</td>
      <td><img src="{{ isset($user['avatar']) && $user['avatar'] ? $user['avatar'] : '/images/default-avatar.png' }}" class="avatar-img" alt="avatar"></td>
      <td class="user-name">{{ $user['name'] ?? '' }}</td>
      <td>{{ $user['email'] ?? '' }}</td>
      <td>
        @php $role = isset($user['role']) ? $user['role'] : 'user'; @endphp
        <span class="role-badge role-{{ $role }}">{{ $role=='admin' ? 'Admin' : 'Người dùng' }}</span>
      </td>
      <td>
        @php $status = isset($user['status']) ? $user['status'] : 'new'; @endphp
        @if($status=='active')
          <span class="status-badge status-active">Hoạt động</span>
        @elseif($status=='locked')
          <span class="status-badge status-locked">Khoá</span>
        @else
          <span class="status-badge status-new">Mới đăng ký</span>
        @endif
      </td>
      <td>
        @php $created = isset($user['created_at']) && $user['created_at'] ? $user['created_at'] : null; @endphp
        {{ $created ? date('d/m/Y', strtotime($created)) : '' }}
      </td>
      <td>
        <a href="/admin/users/edit/{{ $user['id'] }}" class="action-btn edit-btn"><i>✏️</i> Sửa</a>
        @if($status=='locked')
          <a href="/admin/users/unlock/{{ $user['id'] }}" class="action-btn unlock-btn"><i>🔓</i> Mở khoá</a>
        @else
          <a href="/admin/users/lock/{{ $user['id'] }}" class="action-btn lock-btn"><i>🔒</i> Khoá</a>
        @endif
    <a href="/admin/users/delete/{{ $user['id'] }}" class="action-btn delete-btn" onclick="return confirmDeleteUser(this)"><i>🗑️</i> Xóa</a>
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
                            @if(isset($keyword) && $keyword)
                                <input type="hidden" name="keyword" value="{{ $keyword }}">
                            @endif
                            @if(isset($role) && $role)
                                <input type="hidden" name="role" value="{{ $role }}">
                            @endif
                            @if(isset($status) && $status)
                                <input type="hidden" name="status" value="{{ $status }}">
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

<a href="/admin/users/add" class="btn btn-success" style="margin-top:20px;font-weight:600;font-size:1.08em;">➕ Thêm người dùng mới</a>
@endsection
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
function confirmDeleteUser(el) {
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
