@extends('layouts.master')
@section('content')
<style>
  .pd-wrap { display:flex; flex-wrap:wrap; gap:48px; align-items:flex-start; justify-content:center; margin:30px 0; }
  .pd-left { flex:1 1 340px; max-width:420px; min-width:260px; }
  .pd-right { flex:1 1 340px; max-width:440px; min-width:260px; }
  .pd-slideshow { position:relative; width:100%; aspect-ratio:1/1; background:#f7f8fa; border-radius:18px; box-shadow:0 2px 16px #0001; overflow:hidden; display:flex; align-items:center; justify-content:center; }
  .pd-slideshow img { width:100%; height:100%; object-fit:cover; border-radius:18px; transition:transform .25s; cursor:zoom-in; }
  .pd-slideshow img.zoomed { transform:scale(1.5); cursor:zoom-out; z-index:2; }
  .pd-thumbs { display:flex; gap:10px; margin-top:14px; justify-content:center; }
  .pd-thumbs img { width:54px; height:54px; object-fit:cover; border-radius:10px; border:2px solid #e0e0e0; cursor:pointer; transition:border .18s; }
  .pd-thumbs img.active, .pd-thumbs img:hover { border:2.5px solid #2193b0; }
  .pd-title { font-size:2em; font-weight:700; color:#222; margin-bottom:8px; }
  .pd-price { font-size:1.5em; font-weight:800; color:#e74c3c; margin:10px 0 4px 0; }
  .pd-old-price { color:#aaa; text-decoration:line-through; font-size:1.08em; margin-left:10px; font-weight:500; }
  .pd-rating { color:#ffc107; font-size:1.18em; margin-bottom:8px; }
  .pd-rating .count { color:#2193b0; font-size:0.98em; margin-left:8px; }
  .pd-desc { color:#444; font-size:1.08em; margin-bottom:14px; }
  .pd-options { margin:18px 0 14px 0; }
  .pd-options label { font-weight:600; color:#2193b0; margin-bottom:4px; display:block; }
  .pd-swatches { display:flex; gap:10px; margin-bottom:10px; }
  .pd-swatch { width:32px; height:32px; border-radius:50%; border:2px solid #e0e0e0; cursor:pointer; display:flex; align-items:center; justify-content:center; font-size:1.1em; transition:border .18s; }
  .pd-swatch.active, .pd-swatch:hover { border:2.5px solid #2193b0; }
  .pd-swatch.black { background:#222; }
  .pd-swatch.white { background:#fff; border:2.5px solid #bbb; }
  .pd-swatch.gray { background:#bbb; }
  .pd-sizes { display:flex; gap:10px; margin-bottom:10px; }
  .pd-size { min-width:38px; padding:7px 0; border-radius:8px; border:2px solid #e0e0e0; background:#f7f8fa; text-align:center; font-weight:600; cursor:pointer; transition:border .18s; }
  .pd-size.active, .pd-size:hover { border:2.5px solid #2193b0; background:#e0eafc; }
  .pd-qty-row { display:flex; align-items:center; gap:10px; margin-bottom:14px; }
  .pd-qty-btn { width:32px; height:32px; border-radius:50%; border:none; background:#e0eafc; color:#2193b0; font-size:1.3em; font-weight:700; cursor:pointer; transition:background .18s; }
  .pd-qty-btn:active { background:#2193b0; color:#fff; }
  .pd-qty-input { width:48px; text-align:center; font-size:1.1em; border-radius:8px; border:1.5px solid #e0e0e0; padding:6px 0; }
  .pd-cta-row { display:flex; gap:12px; margin:18px 0 10px 0; flex-wrap:wrap; }
  .pd-cta-btn { flex:1; display:flex; align-items:center; justify-content:center; gap:6px; border-radius:12px; border:none; font-size:1.08em; font-weight:700; padding:13px 0; cursor:pointer; transition:background .18s,transform .18s; text-decoration:none; }
  .pd-cta-btn.cart { background:linear-gradient(90deg,#4f8cff,#38e7b0); color:#fff; }
  .pd-cta-btn.buy { background:linear-gradient(90deg,#ff512f,#dd2476); color:#fff; }
  .pd-cta-btn.wish { background:#fff; color:#e74c3c; border:1.5px solid #e74c3c; }
  .pd-cta-btn.share { background:#fff; color:#2193b0; border:1.5px solid #2193b0; }
  .pd-cta-btn:hover { transform:scale(1.05); filter:brightness(1.08); }
  .pd-policies { margin:18px 0 0 0; display:flex; gap:18px; flex-wrap:wrap; }
  .pd-policy { display:flex; align-items:center; gap:7px; background:#f7fbff; border-radius:10px; padding:8px 16px; font-size:1em; color:#2193b0; box-shadow:0 1.5px 8px #2193b011; }
  @media (max-width:900px) { .pd-wrap { flex-direction:column; gap:28px; } .pd-left,.pd-right { max-width:100%; } }
</style>
@if(isset($product))
<div class="pd-wrap">
  <div class="pd-left">
    <div class="pd-slideshow">
      @php
        $imgs = isset($product['images']) && is_array($product['images']) ? $product['images'] : [ $product['image'] ];
      @endphp
      <img id="main-img" src="/images/{{ $imgs[0] }}" alt="{{ $product['name'] }}">
    </div>
    <div class="pd-thumbs">
      @foreach($imgs as $idx=>$img)
        <img src="/images/{{ $img }}" alt="thumb" class="pd-thumb @if($idx==0) active @endif" onclick="setMainImg('{{ $img }}',this)">
      @endforeach
    </div>
  </div>
  <div class="pd-right">
    <div class="pd-title">{{ $product['name'] }}</div>
    <div class="pd-price">
      @if(isset($product['discount']) && $product['discount']>0)
        {{ number_format($product['price']-$product['discount'],0,',','.') }} VNĐ
        <span class="pd-old-price">{{ number_format($product['price'],0,',','.') }} VNĐ</span>
      @else
        {{ number_format($product['price'],0,',','.') }} VNĐ
      @endif
    </div>
    <div class="pd-rating">
      @php $star = isset($product['rating']) ? $product['rating'] : 4; $count = isset($product['review_count']) ? $product['review_count'] : 25; @endphp
      @for($i=1;$i<=5;$i++)
        @if($i <= $star)
          <span>★</span>
        @else
          <span style="color:#e0e0e0">★</span>
        @endif
      @endfor
      <span class="count">(Xem {{ $count }} đánh giá)</span>
    </div>
    <div class="pd-desc">{{ $product['description'] }}</div>
    <form method="post" action="/cart/add/{{ $product['id'] }}" style="margin:0;">
      <div class="pd-options">
        <label>Màu sắc:</label>
        <div class="pd-swatches">
          <div class="pd-swatch black active" onclick="selectSwatch(this,'color','Đen')" title="Đen"></div>
          <div class="pd-swatch white" onclick="selectSwatch(this,'color','Trắng')" title="Trắng"></div>
          <div class="pd-swatch gray" onclick="selectSwatch(this,'color','Xám')" title="Xám"></div>
        </div>
        <input type="hidden" name="color" id="color" value="Đen">
        <label>Size:</label>
        <div class="pd-sizes">
          <div class="pd-size active" onclick="selectSize(this,'S')">S</div>
          <div class="pd-size" onclick="selectSize(this,'M')">M</div>
          <div class="pd-size" onclick="selectSize(this,'L')">L</div>
          <div class="pd-size" onclick="selectSize(this,'XL')">XL</div>
        </div>
        <input type="hidden" name="size" id="size" value="S">
      </div>
      <div class="pd-qty-row">
        <label for="qty">Số lượng:</label>
        <button type="button" class="pd-qty-btn" onclick="changeQty(-1)">-</button>
        <input type="number" name="qty" id="qty" class="pd-qty-input" value="1" min="1" max="{{ $product['quantity'] ?? 99 }}">
        <button type="button" class="pd-qty-btn" onclick="changeQty(1)">+</button>
      </div>
      <div class="pd-cta-row">
        <button type="submit" class="pd-cta-btn cart">🛒 Thêm vào giỏ</button>
        <button type="button" class="pd-cta-btn buy" onclick="buyNow()">⚡ Mua ngay</button>
        <button type="button" class="pd-cta-btn wish" onclick="toggleWish(this)">❤️ Yêu thích</button>
        <button type="button" class="pd-cta-btn share" onclick="shareProduct()">📤 Chia sẻ</button>
      </div>
    </form>
    <div class="pd-policies">
      <div class="pd-policy"><span>🚚</span> Giao hàng 2-3 ngày</div>
      <div class="pd-policy"><span>🔄</span> Đổi trả 7 ngày miễn phí</div>
      <div class="pd-policy"><span>✅</span> Cam kết hàng chính hãng</div>
    </div>
  </div>
</div>
<script>
// Slideshow + zoom
let zoomed = false;
document.getElementById('main-img').onclick = function() {
  zoomed = !zoomed;
  this.classList.toggle('zoomed', zoomed);
}
function setMainImg(img,el) {
  document.getElementById('main-img').src = '/images/' + img;
  document.querySelectorAll('.pd-thumb').forEach(e=>e.classList.remove('active'));
  el.classList.add('active');
  zoomed = false;
  document.getElementById('main-img').classList.remove('zoomed');
}
// Swatch/size
function selectSwatch(el,name,val) {
  document.querySelectorAll('.pd-swatch').forEach(e=>e.classList.remove('active'));
  el.classList.add('active');
  document.getElementById(name).value = val;
}
function selectSize(el,val) {
  document.querySelectorAll('.pd-size').forEach(e=>e.classList.remove('active'));
  el.classList.add('active');
  document.getElementById('size').value = val;
}
// Qty
function changeQty(delta) {
  var qty = document.getElementById('qty');
  var v = parseInt(qty.value||1);
  var max = parseInt(qty.max||99);
  v += delta;
  if(v<1) v=1;
  if(v>max) v=max;
  qty.value = v;
}
// CTA
function buyNow() { alert('Tính năng Mua ngay sẽ sớm có!'); }
function toggleWish(btn) { btn.classList.toggle('active'); btn.innerHTML = btn.classList.contains('active') ? '💖 Đã thích' : '❤️ Yêu thích'; }
function shareProduct() { navigator.clipboard.writeText(window.location.href); alert('Đã sao chép liên kết sản phẩm!'); }
</script>
@else
    <p>Sản phẩm không tồn tại.</p>
@endif
@endsection