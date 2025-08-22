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
.product-card p { color: #666; font-size: 0.97rem; text-align: center; margin-bottom: 8px; }
.product-card .price { font-size: 1.1rem; font-weight: 600; color: #ff6600; margin-bottom: 12px; }
.product-card .btn { display: inline-flex; align-items: center; gap: 4px; background: linear-gradient(90deg,#4f8cff,#38e7b0); color: #fff; border: none; border-radius: 18px; padding: 7px 18px; font-size: 1rem; font-weight: 600; cursor: pointer; transition: background .2s; text-decoration: none; }
.product-card .btn:hover { background: linear-gradient(90deg,#38e7b0,#4f8cff); }
</style>

<h2 style="text-align:center;margin-bottom:30px;font-weight:600;letter-spacing:1px;">🛒 {{ $category['name'] ?? 'Danh mục sản phẩm' }}</h2>

<div class="product-list">
@foreach($products as $product)
    <div class="product-card">
        <img src="{{ (str_starts_with($product['image'], 'http') ? $product['image'] : '/images/' . $product['image']) ?? 'https://via.placeholder.com/240x180?text=No+Image' }}" alt="{{ $product['name'] }}" onerror="this.onerror=null;this.src='https://via.placeholder.com/240x180?text=No+Image';">
        <h3>{{ $product['name'] }}</h3>
        <p>{{ $product['description'] }}</p>
        <div class="price">{{ number_format($product['price'],0,',','.') }} VNĐ</div>
        <a href="/product/{{ $product['id'] }}" class="btn">👁️ Xem chi tiết</a>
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
        <a href="/category/{{ $category_id }}?page={{ $pagination['current_page'] - 1 }}" title="Trang trước">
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
        <a href="/category/{{ $category_id }}?page=1">1</a>
        @if($start > 2)
            <span style="border: none; background: none;">...</span>
        @endif
    @endif

    @for($i = $start; $i <= $end; $i++)
        @if($i == $pagination['current_page'])
            <span class="current">{{ $i }}</span>
        @else
            <a href="/category/{{ $category_id }}?page={{ $i }}">{{ $i }}</a>
        @endif
    @endfor

    @if($end < $pagination['last_page'])
        @if($end < $pagination['last_page'] - 1)
            <span style="border: none; background: none;">...</span>
        @endif
        <a href="/category/{{ $category_id }}?page={{ $pagination['last_page'] }}">{{ $pagination['last_page'] }}</a>
    @endif

    <!-- Next button -->
    @if($pagination['has_next'])
        <a href="/category/{{ $category_id }}?page={{ $pagination['current_page'] + 1 }}" title="Trang sau">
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
