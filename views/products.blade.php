@extends('layouts.master')
@section('content')
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Poppins:wght@400;600&display=swap');
html, body {
  font-family: 'Poppins', 'Inter', sans-serif;
  background: #f7f8fa;
  min-height: 100%;
  width: 100%;
  overflow-x: visible !important;
  overflow-y: auto !important;
  touch-action: pan-x pan-y;
}
.filters { display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 24px; padding-bottom: 8px; }
.filters select, .filters input { border-radius: 20px; border: 1px solid #e0e0e0; padding: 6px 16px; font-size: 15px; background: #fff; }
.product-list {
  display: grid;
  grid-template-columns: repeat(1, 1fr);
  gap: 24px;
  -webkit-overflow-scrolling: touch;
  touch-action: pan-x pan-y;
}
@media (min-width: 600px) { .product-list { grid-template-columns: repeat(2, 1fr); } }
@media (min-width: 900px) { .product-list { grid-template-columns: repeat(3, 1fr); } }
.product-card { background: linear-gradient(135deg, #e0e7ff 0%, #fff 100%); border-radius: 22px; box-shadow: 0 2px 16px #0001; padding: 18px; display: flex; flex-direction: column; align-items: center; transition: box-shadow .2s; position: relative; }
.product-card:hover { box-shadow: 0 6px 32px #0002; }
.product-card img { width: 100%; max-width: 220px; aspect-ratio: 1/1; object-fit: cover; border-radius: 16px; transition: transform .3s; }
.product-card:hover img { transform: scale(1.08); }
.product-card h3 { margin: 12px 0 6px; font-size: 1.1rem; font-weight: 600; text-align: center; }
.product-card .desc { color: #666; font-size: 0.97rem; text-align: center; margin-bottom: 8px; }
.product-card .price { font-size: 1.1rem; font-weight: 600; color: #ff6600; margin-bottom: 4px; }
.product-card .old-price { color: #aaa; text-decoration: line-through; font-size: 0.98rem; margin-left: 8px; }
.product-card .labels { position: absolute; left: 16px; top: 16px; display: flex; gap: 6px; }
.product-card .label { font-size: 1.1rem; padding: 2px 10px; border-radius: 12px; color: #fff; font-weight: 600; }
.label-hot { background: linear-gradient(90deg,#ff512f,#dd2476); }
.label-new { background: linear-gradient(90deg,#43cea2,#185a9d); }
.label-sale { background: linear-gradient(90deg,#f7971e,#ffd200); color: #b85c00; }
.product-card .rating { margin: 6px 0 10px; font-size: 1.1rem; color: #ffc107; }
.product-card .actions { display: flex; gap: 10px; margin-top: 10px; }
.btn-cta { display: flex; align-items: center; gap: 4px; background: linear-gradient(90deg,#4f8cff,#38e7b0); color: #fff; border: none; border-radius: 18px; padding: 7px 18px; font-size: 1rem; font-weight: 600; cursor: pointer; transition: background .2s; text-decoration: none; }
.btn-cta:hover { background: linear-gradient(90deg,#38e7b0,#4f8cff); }
.btn-detail { background: #fff; color: #4f8cff; border: 1px solid #4f8cff; }
.btn-detail:hover { background: #e0e7ff; }
::-webkit-scrollbar { height: 6px; background: #eee; }
::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 3px; }
</style>

<h2 style="text-align:center;margin-bottom:18px;font-weight:600;letter-spacing:1px;">🛒 Danh sách sản phẩm</h2>

<form class="filters" method="get" action="">
    <select name="category_id">
        <option value="">Loại sản phẩm</option>
        <option value="1" @if(isset($params['category_id']) && $params['category_id']=='1') selected @endif>Áo</option>
        <option value="2" @if(isset($params['category_id']) && $params['category_id']=='2') selected @endif>Quần</option>
        <option value="3" @if(isset($params['category_id']) && $params['category_id']=='3') selected @endif>Váy</option>
        <option value="4" @if(isset($params['category_id']) && $params['category_id']=='4') selected @endif>Giày</option>
        <option value="5" @if(isset($params['category_id']) && $params['category_id']=='5') selected @endif>Túi</option>
    </select>
    <select name="price">
        <option value="">Khoảng giá</option>
        <option value="<200" @if(isset($params['price']) && $params['price']=='<200') selected @endif>Dưới 200k</option>
        <option value="200-500" @if(isset($params['price']) && $params['price']=='200-500') selected @endif>200k–500k</option>
        <option value=">500" @if(isset($params['price']) && $params['price']=='>500') selected @endif>Trên 500k</option>
    </select>
    <select name="rating">
        <option value="">Đánh giá</option>
        <option value="5" @if(isset($params['rating']) && $params['rating']=='5') selected @endif>5 sao</option>
        <option value="4" @if(isset($params['rating']) && $params['rating']=='4') selected @endif>4 sao trở lên</option>
        <option value="3" @if(isset($params['rating']) && $params['rating']=='3') selected @endif>3 sao trở lên</option>
    </select>
    <input type="text" name="q" placeholder="Tìm kiếm..." value="{{ $params['q'] ?? '' }}">
    <button type="submit" class="btn-cta" style="padding:7px 16px;">🔎 Lọc</button>
</form>

<div class="product-list">
@foreach($products as $product)
    <div class="product-card">
        <div class="labels">
            @if(isset($product['is_hot']) && $product['is_hot'])
                <span class="label label-hot">🔥 Hot</span>
            @endif
            @if(isset($product['is_new']) && $product['is_new'])
                <span class="label label-new">🆕 Mới</span>
            @endif
            @if(isset($product['discount']) && $product['discount'] > 0)
                <span class="label label-sale">💸 Giảm giá</span>
            @endif
        </div>
        <img src="/images/{{ $product['image'] }}" alt="{{ $product['name'] }}">
        <h3>{{ $product['name'] }}</h3>
        <div class="desc">{{ $product['description'] }}</div>
        <div class="price">
            @if(isset($product['discount']) && $product['discount'] > 0)
                {{ number_format($product['price'] - $product['discount'],0,',','.') }} VNĐ
                <span class="old-price">{{ number_format($product['price'],0,',','.') }} VNĐ</span>
            @else
                {{ number_format($product['price'],0,',','.') }} VNĐ
            @endif
        </div>
        <div class="rating">
            @php $star = isset($product['rating']) ? $product['rating'] : 4; @endphp
            @for($i=1;$i<=5;$i++)
                @if($i <= $star)
                    <span>★</span>
                @else
                    <span style="color:#e0e0e0">★</span>
                @endif
            @endfor
        </div>
        <div class="actions">
            <a href="/cart/add/{{ $product['id'] }}" class="btn-cta">🛍️ Thêm vào giỏ</a>
            <a href="/product/{{ $product['id'] }}" class="btn-cta btn-detail">👁️ Xem chi tiết</a>
        </div>
    </div>
@endforeach
</div>

<!-- Pagination -->
@if(isset($pagination) && $pagination['last_page'] > 1)
<div class="pagination-container" style="margin-top: 40px; display: flex; justify-content: center; align-items: center; gap: 8px;">
    <style>
    .pagination-container a, .pagination-container span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 40px;
        height: 40px;
        padding: 8px 12px;
        border-radius: 20px;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.2s;
        border: 1px solid #e0e0e0;
        background: #fff;
        color: #666;
    }
    .pagination-container a:hover {
        background: #4f8cff;
        color: #fff;
        border-color: #4f8cff;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(79, 140, 255, 0.3);
    }
    .pagination-container .current {
        background: linear-gradient(90deg, #4f8cff, #38e7b0);
        color: #fff;
        border-color: transparent;
        box-shadow: 0 2px 8px rgba(79, 140, 255, 0.3);
    }
    .pagination-container .disabled {
        opacity: 0.5;
        cursor: not-allowed;
        pointer-events: none;
    }
    .pagination-info {
        margin: 0 16px;
        font-size: 14px;
        color: #666;
        font-weight: 500;
    }
    </style>

    <!-- Previous button -->
    @if($pagination['has_prev'])
        <a href="/products?page={{ $pagination['current_page'] - 1 }}" title="Trang trước">
            ← Trước
        </a>
    @else
        <span class="disabled">← Trước</span>
    @endif

    <!-- Page numbers -->
    @php
        $start = max(1, $pagination['current_page'] - 2);
        $end = min($pagination['last_page'], $pagination['current_page'] + 2);
    @endphp

    @if($start > 1)
        <a href="/products?page=1">1</a>
        @if($start > 2)
            <span style="border: none; background: none;">...</span>
        @endif
    @endif

    @for($i = $start; $i <= $end; $i++)
        @if($i == $pagination['current_page'])
            <span class="current">{{ $i }}</span>
        @else
            <a href="/products?page={{ $i }}">{{ $i }}</a>
        @endif
    @endfor

    @if($end < $pagination['last_page'])
        @if($end < $pagination['last_page'] - 1)
            <span style="border: none; background: none;">...</span>
        @endif
        <a href="/products?page={{ $pagination['last_page'] }}">{{ $pagination['last_page'] }}</a>
    @endif

    <!-- Next button -->
    @if($pagination['has_next'])
        <a href="/products?page={{ $pagination['current_page'] + 1 }}" title="Trang sau">
            Sau →
        </a>
    @else
        <span class="disabled">Sau →</span>
    @endif

    <!-- Page info -->
    <div class="pagination-info">
        Trang {{ $pagination['current_page'] }} / {{ $pagination['last_page'] }} 
        ({{ $pagination['total'] }} sản phẩm)
    </div>
</div>
@endif
@endsection