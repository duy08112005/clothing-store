@extends('layouts.admin')
@section('content')
<h2 style="text-align:center;font-weight:700;color:#e53935;margin-bottom:18px;">Xóa danh mục</h2>
<div style="max-width:420px;margin:30px auto;background:#fff;padding:24px 18px;border-radius:14px;box-shadow:0 2px 16px #2193b022;">
    <p>Bạn có chắc chắn muốn xóa danh mục <strong>{{ $category['name'] }}</strong> không?</p>
    <form method="post" action="/admin/categories/delete/{{ $category['id'] }}">
        <button type="submit" class="btn btn-danger">Xóa</button>
        <a href="/admin/categories" class="btn btn-secondary" style="margin-left:16px;">Huỷ</a>
    </form>
</div>
@endsection
