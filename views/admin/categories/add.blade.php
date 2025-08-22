@extends('layouts.admin')
@section('content')
<style>
    .form-container {
        max-width: 600px;
        margin: 0 auto;
        background: #fff;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 4px 20px rgba(33, 147, 176, 0.1);
    }
    .form-title {
        text-align: center;
        font-weight: 700;
        color: #2193b0;
        margin-bottom: 30px;
        font-size: 1.8em;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }
    .form-group {
        margin-bottom: 20px;
    }
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #333;
    }
    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        font-size: 14px;
        transition: border-color 0.3s;
        box-sizing: border-box;
    }
    .form-control:focus {
        outline: none;
        border-color: #2193b0;
        box-shadow: 0 0 0 3px rgba(33, 147, 176, 0.1);
    }
    .btn-group {
        display: flex;
        gap: 15px;
        justify-content: center;
        margin-top: 30px;
    }
    .btn {
        padding: 12px 25px;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-success {
        background: linear-gradient(90deg, #43e97b, #38f9d7);
        color: #fff;
    }
    .btn-success:hover {
        background: linear-gradient(90deg, #38f9d7, #43e97b);
        transform: translateY(-2px);
    }
    .btn-secondary {
        background: #6c757d;
        color: #fff;
    }
    .btn-secondary:hover {
        background: #5a6268;
        transform: translateY(-2px);
    }
    .error-message {
        color: #e74c3c;
        font-size: 14px;
        margin-top: 5px;
    }
</style>

<div class="form-container">
    <h2 class="form-title">
        <span>📂</span> Thêm danh mục mới
    </h2>
    
    @if($error)
        <div class="alert alert-danger">{{ $error }}</div>
    @endif
    
    <form method="post" action="/admin/categories/add">
        <div class="form-group">
            <label for="name">Tên danh mục *</label>
            <input type="text" 
                   id="name" 
                   name="name" 
                   class="form-control" 
                   value="{{ $old['name'] ?? '' }}" 
                   placeholder="Nhập tên danh mục..."
                   required>
        </div>
        
        <div class="form-group">
            <label for="description">Mô tả</label>
            <textarea id="description" 
                      name="description" 
                      class="form-control" 
                      rows="3" 
                      placeholder="Nhập mô tả cho danh mục...">{{ $old['description'] ?? '' }}</textarea>
        </div>
        
        <div class="form-group">
            <label for="parent_id">Danh mục cha</label>
            <select id="parent_id" name="parent_id" class="form-control">
                <option value="">-- Không có danh mục cha --</option>
                @foreach($categories as $category)
                    <option value="{{ $category['id'] }}" 
                            @if(isset($old['parent_id']) && $old['parent_id'] == $category['id']) selected @endif>
                        {{ $category['name'] }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div class="form-group">
            <label for="status">Trạng thái</label>
            <select id="status" name="status" class="form-control">
                <option value="active" @if(isset($old['status']) && $old['status'] == 'active') selected @endif>
                    ✅ Hoạt động
                </option>
                <option value="inactive" @if(isset($old['status']) && $old['status'] == 'inactive') selected @endif>
                    ❌ Không hoạt động
                </option>
            </select>
        </div>
        
        <div class="btn-group">
            <button type="submit" class="btn btn-success">
                <span>💾</span> Lưu danh mục
            </button>
            <a href="/admin/categories" class="btn btn-secondary">
                <span>↩️</span> Quay lại
            </a>
        </div>
    </form>
</div>
@endsection
