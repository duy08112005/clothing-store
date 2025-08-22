@extends('layouts.master')
@section('content')
<style>
.checkout-wrap { max-width:980px; margin:40px auto; background:#fff; border-radius:18px; box-shadow:0 2px 16px #2193b022; padding:32px 24px; display:flex; gap:32px; flex-wrap:wrap; }
.checkout-left { flex:1 1 320px; min-width:300px; }
.checkout-right { flex:1 1 320px; min-width:300px; background:#f8fafc; border-radius:14px; padding:24px 18px; box-shadow:0 2px 8px #2193b022; }
.checkout-title { font-size:2em; font-weight:700; color:#2193b0; margin-bottom:18px; }
.checkout-form label { font-weight:600; color:#2193b0; margin-bottom:6px; display:block; }
.checkout-form input, .checkout-form textarea { width:100%; border-radius:12px; border:1.5px solid #b2d8f7; padding:8px 14px; font-size:1.05em; margin-bottom:16px; }
.checkout-form textarea { min-height:60px; }
.checkout-form .form-actions { display:flex; gap:12px; justify-content:flex-end; }
.checkout-form .form-btn { border:none; border-radius:8px; font-size:1.08em; font-weight:600; padding:10px 28px; cursor:pointer; transition:background .18s,transform .18s; }
.checkout-form .form-btn.confirm { background:linear-gradient(90deg,#43e97b,#38f9d7); color:#fff; }
.checkout-form .form-btn.confirm:hover { background:#38f9d7; transform:scale(1.07); }
.checkout-form .form-btn.cancel { background:#eee; color:#2193b0; }
.checkout-form .form-btn.cancel:hover { background:#e3e9f7; color:#2193b0; }
.checkout-summary-title { font-size:1.2em; font-weight:700; color:#2193b0; margin-bottom:12px; }
.checkout-summary-list { list-style:none; padding:0; margin:0 0 12px 0; }
.checkout-summary-list li { display:flex; justify-content:space-between; align-items:center; padding:7px 0; border-bottom:1px solid #e0e0e0; }
.checkout-summary-list li:last-child { border-bottom:none; }
.checkout-summary-total { font-size:1.15em; font-weight:700; color:#43e97b; }
.checkout-summary-ship { color:#888; font-size:0.98em; }
.checkout-summary-discount { color:#ff1744; font-size:0.98em; }
.checkout-summary-edit { color:#2193b0; font-size:0.98em; cursor:pointer; text-decoration:underline; }
.checkout-payment-methods { margin:14px 0 18px 0; }
.checkout-payment-methods label { margin-right:18px; font-weight:500; }
.checkout-ssl { color:#2193b0; font-size:0.98em; display:flex; align-items:center; gap:6px; margin-top:18px; }
.checkout-ssl i { font-size:1.2em; }
@media (max-width: 900px) { .checkout-wrap { flex-direction:column; gap:0; } .checkout-right { margin-top:24px; } }
</style>
<div class="checkout-wrap">
  <div class="checkout-left">
    <div class="checkout-title">Thông tin giao hàng</div>
    <form class="checkout-form" method="post" action="">
      <label for="name">Họ tên</label>
      <input type="text" name="name" id="name" required>
      <label for="phone">Số điện thoại</label>
      <input type="text" name="phone" id="phone" required>
      <label for="address">Địa chỉ giao hàng</label>
      <input type="text" name="address" id="address" required>
      <label for="note">Ghi chú</label>
      <textarea name="note" id="note"></textarea>
      <div class="checkout-payment-methods">
        <label><input type="radio" name="payment" value="cod" checked> Thanh toán khi nhận hàng (COD)</label>
        <label><input type="radio" name="payment" value="bank"> Chuyển khoản</label>
        <label><input type="radio" name="payment" value="momo"> Ví Momo</label>
      </div>
      <div class="form-actions">
        <button type="submit" class="form-btn confirm">Xác nhận thanh toán</button>
      </div>
      <div class="checkout-ssl"><i>🔐</i> Trang thanh toán được mã hóa SSL</div>
    </form>
  </div>
  <div class="checkout-right">
    <div class="checkout-summary-title">Tóm tắt đơn hàng <span class="checkout-summary-edit" onclick="window.location='/cart'">(✏️ Chỉnh sửa)</span></div>
    <ul class="checkout-summary-list">
      {{-- TODO: Render sản phẩm trong giỏ hàng --}}
      @if(isset($products) && count($products))
        @foreach($products as $product)
          <li><span>{{ $product['name'] }}</span><span>{{ $product['qty'] }} x {{ number_format($product['price'],0,',','.') }}đ</span></li>
        @endforeach
      @else
        <li>Giỏ hàng trống.</li>
      @endif
    </ul>
    <div class="checkout-summary-ship">Phí ship: 30.000đ</div>
    <div class="checkout-summary-discount">Mã giảm giá: <input type="text" style="width:120px;display:inline-block;" placeholder="Nhập mã"> <button style="padding:3px 12px;border-radius:8px;border:none;background:#2193b0;color:#fff;font-weight:600;">Áp dụng</button></div>
    <div class="checkout-summary-total">Tổng cộng: {{ isset($total) ? number_format($total+30000,0,',','.') : '0' }}đ</div>
    <div style="color:#888;font-size:0.98em;margin-top:8px;">Dự kiến nhận: 2–3 ngày làm việc 📦</div>
  </div>
</div>
<div id="checkout-toast" style="display:none;position:fixed;top:30px;right:30px;z-index:9999;min-width:220px;padding:14px 24px;background:linear-gradient(90deg,#43e97b,#38f9d7);color:#fff;font-weight:600;border-radius:12px;box-shadow:0 2px 16px #2193b044;font-size:1.08em;transition:opacity .18s;">🎉 Đặt hàng thành công! Cảm ơn bạn.</div>
<script>
document.querySelector('.checkout-form').addEventListener('submit',function(e){
  e.preventDefault();
  showCheckoutToast('🎉 Đặt hàng thành công! Cảm ơn bạn.');
  setTimeout(()=>window.location='/products', 1800);
});
function showCheckoutToast(msg) {
  var t = document.getElementById('checkout-toast');
  t.innerText = msg; t.style.display='block'; t.style.opacity=1;
  setTimeout(()=>{ t.style.opacity=0; setTimeout(()=>t.style.display='none',400); }, 2200);
}
</script>
@endsection
