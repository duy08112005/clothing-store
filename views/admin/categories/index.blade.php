@extends('layouts.admin')
@section('content')
@if(isset($_SESSION['show_category_welcome']) && $_SESSION['show_category_welcome'])
<script>
Swal.fire({
  toast: true,
  position: 'top-end',
  icon: 'info',
  title: 'Chào mừng bạn đến trang quản lý danh mục',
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
@php unset($_SESSION['show_category_welcome']); @endphp
@endif
<style>
  .category-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    flex-wrap: wrap;
    gap: 15px;
  }
  .category-title {
    font-size: 2em;
    font-weight: 700;
    color: #2193b0;
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .btn-add-category {
    background: linear-gradient(90deg, #43e97b, #38f9d7);
    color: #fff;
    padding: 12px 20px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s;
    box-shadow: 0 4px 15px rgba(67, 233, 123, 0.3);
  }
  .btn-add-category:hover {
    background: linear-gradient(90deg, #38f9d7, #43e97b);
    transform: translateY(-2px);
    color: #fff;
    box-shadow: 0 6px 20px rgba(67, 233, 123, 0.4);
  }
  .cat-table-wrap { 
    width: 100%; 
    background: #fff; 
    border-radius: 18px; 
    box-shadow: 0 2px 16px #2193b022; 
    padding: 24px 18px; 
    overflow-x: auto;
  }
  .cat-table-search { 
    display: flex; 
    gap: 10px; 
    margin-bottom: 20px; 
    justify-content: center; 
    flex-wrap: wrap; 
  }
  .cat-table-search input { 
    border-radius: 12px; 
    border: 2px solid #e0e0e0; 
    padding: 10px 16px; 
    font-size: 14px; 
    min-width: 250px;
    transition: border-color 0.3s;
  }
  .cat-table-search input:focus {
    outline: none;
    border-color: #2193b0;
  }
  .cat-table-search button {
    background: linear-gradient(90deg, #2193b0, #6dd5ed);
    color: #fff;
    border: none;
    border-radius: 12px;
    padding: 10px 20px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
  }
  .cat-table-search button:hover {
    background: linear-gradient(90deg, #6dd5ed, #2193b0);
    transform: translateY(-1px);
  }
  .cat-table { 
    width: 100%; 
    border-collapse: separate; 
    border-spacing: 0; 
    background: #fff; 
    border-radius: 14px; 
    overflow: hidden; 
    min-width: 800px;
  }
  .cat-table th { 
    background: linear-gradient(90deg, #2193b0 0%, #6dd5ed 100%); 
    color: #fff; 
    font-weight: 700; 
    padding: 15px 12px; 
    border: none; 
    font-size: 14px;
    text-align: left;
  }
  .cat-table td { 
    padding: 15px 12px; 
    background: #f9f9f9; 
    color: #333; 
    font-size: 14px; 
    border-bottom: 1px solid #e0e0e0; 
    vertical-align: middle; 
  }
  .cat-table tr:last-child td { border-bottom: none; }
  .cat-table tr:hover td { background: #f0f6fa; }
  .cat-table .cat-icon { font-size: 1.5em; }
  .cat-table .cat-status { 
    display: inline-block;
    padding: 2px 10px;
    border-radius: 12px;
    font-size: 13px;
    font-weight: 600;
    color: #fff;
    text-align: center;
    min-width: 60px;
    min-height: 28px;
    line-height: 22px;
    vertical-align: middle;
    box-shadow: none;
    letter-spacing: 0.1px;
  }
  .cat-table .cat-status.active { background: #43e97b; }
  .cat-table .cat-status.inactive { background: #bbb; }
  .cat-table .cat-desc { color: #666; font-size: 13px; max-width: 200px; }
  .cat-table .cat-parent { 
    color: #2193b0; 
    font-weight: 600; 
    background: #e8f4fd;
    padding: 3px 8px;
    border-radius: 6px;
    font-size: 12px;
  }
  .cat-table .cat-action-btn { 
    display: inline-flex; 
    align-items: center; 
    gap: 4px; 
    border: none; 
    border-radius: 8px; 
    font-size: 12px; 
    font-weight: 600; 
    padding: 6px 12px; 
    cursor: pointer; 
    transition: all 0.3s; 
    text-decoration: none; 
    margin-right: 5px;
  }
  .cat-table .edit-btn { 
    background: linear-gradient(90deg, #ffe082, #ffd54f); 
    color: #333; 
  }
  .cat-table .edit-btn:hover { 
    background: #ffd54f; 
    transform: translateY(-1px); 
  }
  .cat-table .delete-btn { 
    background: linear-gradient(90deg, #ff5252, #ff1744); 
    color: #fff; 
  }
  .cat-table .delete-btn:hover { 
    background: #ff1744; 
    transform: translateY(-1px); 
  }
  @media (max-width: 768px) { 
    .category-header { flex-direction: column; text-align: center; }
    .cat-table-wrap { padding: 15px 10px; }
    .cat-table-search { flex-direction: column; align-items: center; }
    .cat-table-search input { min-width: 200px; }
  }
</style>

<div class="category-header">
  <h1 class="category-title">
    <span>📂</span> Quản lý danh mục
  </h1>
  <form class="cat-table-search" method="get" action="" style="margin-bottom:0;flex:1;max-width:520px;display:flex;align-items:center;gap:8px;">
    <input type="text" name="q" placeholder="🔍 Tìm kiếm tên danh mục..." value="{{ isset($q) ? $q : '' }}" style="flex:1;min-width:180px;" autocomplete="off" onkeydown="if(event.key==='Enter'){this.form.submit();return false;}">
    <button type="submit" title="Tìm kiếm">Tìm</button>
    <button type="button" onclick="this.form.q.value='';this.form.submit();" title="Xóa tìm kiếm" style="background:#eee;color:#2193b0;padding:10px 14px;font-size:1.1em;border:1.5px solid #e0e0e0;">×</button>
    <a href="/admin/categories/add" class="btn-add-category" style="margin-left:8px;white-space:nowrap;">
      <span>➕</span> Thêm danh mục mới
    </a>
  </form>
</div>

<div class="cat-table-wrap">

  
  <div style="overflow-x: auto;">
    <table class="cat-table">
      <thead>
        <tr>
          <th style="width: 60px;">ID</th>
          <th style="width: 60px;">Icon</th>
          <th>Tên danh mục</th>
          <th style="width: 200px;">Mô tả</th>
          <th style="width: 100px;">Trạng thái</th>
          <th style="width: 120px;">Danh mục cha</th>
          <th style="width: 150px;">Thao tác</th>
        </tr>
      </thead>
      <tbody>
        @foreach($categories as $cat)
        <tr>
          <td><strong>{{ $cat['id'] }}</strong></td>
          <td>
            <span class="cat-icon">
              @php
                $icon = '📁';
                if(isset($cat['name'])) {
                  if(stripos($cat['name'],'áo')!==false) $icon='👔';
                  elseif(stripos($cat['name'],'quần')!==false) $icon='👖';
                  elseif(stripos($cat['name'],'váy')!==false) $icon='👗';
                  elseif(stripos($cat['name'],'giày')!==false) $icon='👟';
                  elseif(stripos($cat['name'],'túi')!==false) $icon='👜';
                  elseif(stripos($cat['name'],'phụ kiện')!==false) $icon='💍';
                }
              @endphp
              {{ $icon }}
            </span>
          </td>
          <td><strong>{{ $cat['name'] }}</strong></td>
          <td class="cat-desc">{{ $cat['description'] ?? '—' }}</td>
          <td>
            <span class="cat-status {{ (isset($cat['status']) && $cat['status']=='active') ? 'active' : 'inactive' }}">
              {{ (isset($cat['status']) && $cat['status']=='active') ? 'Hoạt động' : 'Không hoạt động' }}
            </span>
          </td>
          <td>
            @if(isset($cat['parent_name']) && $cat['parent_name'])
              <span class="cat-parent">{{ $cat['parent_name'] }}</span>
            @else
              <span style="color: #999;">—</span>
            @endif
          </td>
          <td>
            <div class="dropdown" style="display:inline-block;">
              <button class="cat-action-btn" style="background:#f5f5f5;border:1px solid #e0e0e0;padding:6px 10px;min-width:32px;" title="Tùy chọn" data-bs-toggle="dropdown" aria-expanded="false">
                <span style="font-size:1.2em;">⋮</span>
              </button>
              <ul class="dropdown-menu dropdown-menu-end" style="min-width:110px;">
                <li>
                  <a href="/admin/categories/edit/{{ $cat['id'] }}" class="dropdown-item" title="Sửa danh mục">
                    <span style="font-size:1.1em;">✏️</span> Sửa
                  </a>
                </li>
                <li>
                  <a href="#" onclick="return confirmDelete({{ $cat['id'] }})" class="dropdown-item text-danger" title="Xóa danh mục">
                    <span style="font-size:1.1em;">🗑️</span> Xóa
                  </a>
                </li>
              </ul>
            </div>
          </td>
        </tr>
        @endforeach
      </tbody>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    function confirmDelete(id) {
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
          window.location.href = '/admin/categories/delete/' + id;
        }
      });
      return false;
    }
    </script>
    </table>
  </div>
  
  @if(count($categories) == 0)
    <div style="text-align: center; padding: 40px; color: #666;">
      <div style="font-size: 3em; margin-bottom: 15px;">📂</div>
      <p>Chưa có danh mục nào. <a href="/admin/categories/add" style="color: #2193b0; font-weight: 600;">Thêm danh mục đầu tiên</a></p>
    </div>
  @endif
</div>
@endsection
