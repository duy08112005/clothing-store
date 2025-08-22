@extends('layouts.master')
@section('content')
<style>
  .cart-banner {
    width: 100%;
    max-width: 600px;
    margin: 0 auto 24px auto;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 24px #007bff22;
    display: block;
  }
  .cart-table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 2px 12px #007bff11;
  }
  .cart-table th {
    background: linear-gradient(90deg,#007bff 0%,#6a82fb 100%);
    color: #fff;
    padding: 10px 6px;
    font-weight: 600;
    border: none;
  }
  .cart-table td {
    padding: 10px 6px;
    border-bottom: 1px solid #f0f0f0;
    color: #222;
    background: #f9fbfd;
    vertical-align: middle;
  }
  .cart-table tr:last-child td { border-bottom: none; }
  .cart-img {
    width: 60px; height: 60px; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 8px #007bff11;
  }
  .cart-remove {
    background: linear-gradient(90deg,#ff512f,#ff9800);
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 7px 16px;
    font-size: 1em;
    font-weight: 600;
    cursor: pointer;
    transition: transform .18s, box-shadow .18s;
    box-shadow: 0 2px 8px #ff980022;
    display: flex; align-items: center; gap: 4px;
  }
  .cart-remove:hover { transform: scale(1.08); background: #e74c3c; }
  .cart-cta {
    background: linear-gradient(90deg,#ff5722,#ff9800);
    color: #fff;
    border: none;
    border-radius: 10px;
    padding: 14px 0;
    font-size: 1.15em;
    font-weight: 700;
    width: 100%;
    margin-top: 18px;
    box-shadow: 0 2px 8px #ff980022;
    transition: transform .18s, box-shadow .18s;
    display: flex; align-items: center; justify-content: center; gap: 8px;
  }
  .cart-cta.green { background: linear-gradient(90deg,#43e97b,#38f9d7); }
  .cart-cta:hover { transform: scale(1.04); }
  .cart-total {
    margin-top: 20px;
    text-align: right;
    font-size: 1.2em;
    color: #007bff;
    font-weight: bold;
  }
  @media (max-width: 700px) {
    .cart-table, .cart-table thead, .cart-table tbody, .cart-table tr, .cart-table th, .cart-table td {
      display: block;
      width: 100%;
    }
    .cart-table thead { display: none; }
    .cart-table tr { margin-bottom: 18px; background: #fff; border-radius: 12px; box-shadow: 0 2px 8px #007bff11; }
    .cart-table td { padding: 10px 12px; border: none; border-bottom: 1px solid #f0f0f0; }
    .cart-img { width: 100%; height: 140px; margin-bottom: 8px; }
    .cart-total { text-align: center; font-size: 1.15em; }
    .cart-cta { font-size: 1.1em; padding: 14px 0; }
  }
</style>

<h2 style="text-align:center;margin-bottom:24px;color:#007bff;font-weight:700;letter-spacing:1px;">🛒 Giỏ hàng của bạn</h2>

<!-- Banner upsell -->
<img src="/images/banner-sale.jpg" alt="Ưu đãi đặc biệt" class="cart-banner" style="display:block;">

@if(count($products) == 0)
    <p style="text-align:center;color:#888;font-size:1.1em;">Giỏ hàng trống.</p>
@else
    <table class="cart-table">
        <thead>
            <tr>
                <th>Ảnh</th>
                <th>Tên sản phẩm</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Thành tiền</th>
                <th>Xóa</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td><img src="/images/{{ $product['image'] }}" class="cart-img" alt="{{ $product['name'] }}"></td>
                <td style="font-weight:600;color:#222;">{{ $product['name'] }}</td>
                <td style="color:#007bff;font-weight:600;">{{ number_format($product['price'],0,',','.') }} VNĐ</td>
                <td>{{ $product['qty'] }}</td>
                <td style="color:#ff5722;font-weight:600;">{{ number_format($product['subtotal'],0,',','.') }} VNĐ</td>
                <td>
                  <a href="/cart-remove?id={{ $product['id'] }}" class="cart-remove">❌ Xóa</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="cart-total">
        <span>💳 Tổng cộng: {{ number_format($total,0,',','.') }} VNĐ</span>
    </div>
    <div style="margin-top:18px;display:flex;flex-direction:row;gap:12px;flex-wrap:wrap;">
        <a href="/cart-clear" class="cart-cta" style="background:linear-gradient(90deg,#888,#bbb);color:#fff;">🗑️ Xóa hết</a>
        <a href="/checkout" class="cart-cta green">💳 Thanh toán</a>
    </div>
@endif
@endsection
