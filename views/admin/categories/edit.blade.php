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
    .form-subtitle {
        text-align: center;
        color: #666;
        margin-bottom: 25px;
        font-size: 14px;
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
    .radio-group {
        display: flex;
        gap: 20px;
        align-items: center;
    }
    .radio-group label {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 500;
        cursor: pointer;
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
    .char-count {
        font-size: 12px;
        color: #666;
        text-align: right;
        margin-top: 5px;
    }
</style>

<div class="form-container">
    <h2 class="form-title">
        <span>✏️</span> Sửa danh mục
    </h2>
    
    <div class="form-subtitle">
        Bạn đang chỉnh sửa: <strong>{{ $category['name'] }}</strong> (ID: {{ $category['id'] }})
    </div>
    
    @if($error)
        <div class="alert alert-danger">{{ $error }}</div>
    @endif
    
    <form method="post" action="/admin/categories/edit/{{ $category['id'] }}">
        <div class="form-group">
            <label for="name">Tên danh mục *</label>
            <input type="text" 
                   id="name" 
                   name="name" 
                   class="form-control" 
                   value="{{ $old['name'] ?? $category['name'] }}" 
                   placeholder="Nhập tên danh mục..."
                   required>
        </div>
        
        <div class="form-group">
            <label for="description">Mô tả</label>
            <textarea id="description" 
                      name="description" 
                      class="form-control" 
                      rows="3" 
                      maxlength="200"
                      placeholder="Nhập mô tả cho danh mục..."
                      oninput="updateCharCount(this)">{{ $old['description'] ?? $category['description'] ?? '' }}</textarea>
            <div class="char-count" id="char-count">{{ strlen($old['description'] ?? $category['description'] ?? '') }}/200</div>
        </div>
        
        <div class="form-group">
            <label for="parent_id">Danh mục cha</label>
            <select id="parent_id" name="parent_id" class="form-control">
                <option value="">-- Không có danh mục cha --</option>
                @foreach($categories as $cat)
                    @if($cat['id'] != $category['id'])
                        <option value="{{ $cat['id'] }}" 
                                @if((isset($old['parent_id']) && $old['parent_id'] == $cat['id']) || (!isset($old['parent_id']) && isset($category['parent_id']) && $category['parent_id'] == $cat['id'])) selected @endif>
                            {{ $cat['name'] }}
                        </option>
                    @endif
                @endforeach
            </select>
        </div>
        
        <div class="form-group">
            <label>Trạng thái</label>
            <div class="radio-group">
                <label>
                    <input type="radio" name="status" value="active" 
                           @if((isset($old['status']) && $old['status'] == 'active') || (!isset($old['status']) && isset($category['status']) && $category['status'] == 'active')) checked @endif>
                    <span>✅ Hoạt động</span>
                </label>
                <label>
                    <input type="radio" name="status" value="inactive" 
                           @if((isset($old['status']) && $old['status'] == 'inactive') || (!isset($old['status']) && (!isset($category['status']) || $category['status'] == 'inactive'))) checked @endif>
                    <span>❌ Không hoạt động</span>
                </label>
            </div>
        </div>
        
        <div class="btn-group">
            <button type="submit" class="btn btn-success">
                <span>💾</span> Lưu thay đổi
            </button>
            <a href="/admin/categories" class="btn btn-secondary">
                <span>↩️</span> Quay lại
            </a>
        </div>
    </form>
</div>

<script>
function updateCharCount(textarea) {
    document.getElementById('char-count').textContent = textarea.value.length + '/200';
}
</script>
@endsection
// ...existing code...
