
@extends('layouts.master')

@section('ad_popup')
<!-- Đã xóa popup quảng cáo -->
@endsection
@section('banner')
<!-- SEARCH BAR -->
<div class="search-bar-wrapper" style="background:#fff7f0;padding:32px 0 18px 0;display:flex;justify-content:center;align-items:center;">
    <form action="/search" method="get" style="width:100%;max-width:600px;display:flex;gap:0;box-shadow:0 2px 16px #ff980033;border-radius:32px;overflow:hidden;">
        <span style="background:linear-gradient(90deg,#ff9800 0%,#00c6ff 100%);display:flex;align-items:center;justify-content:center;padding:0 18px;font-size:1.5em;color:#fff;">🔎</span>
        <input type="text" name="q" placeholder="Tìm kiếm sản phẩm, thương hiệu..." style="flex:1;padding:16px 20px;font-size:1.15em;border:none;outline:none;background:#fff;border-radius:0 0 0 32px;">
        <button type="submit" style="background:linear-gradient(90deg,#ff9800 0%,#00c6ff 100%);color:#fff;font-weight:600;font-size:1.13em;padding:0 32px;border:none;border-radius:0 32px 32px 0;cursor:pointer;transition:background .2s;display:flex;align-items:center;gap:8px;">
            <span style="font-size:1.2em;">Tìm kiếm</span>
        </button>
    </form>
</div>
<!-- END SEARCH BAR -->
<!-- BANNER SLIDER -->
<style>
    .slider-container { position: relative; width: 100%; max-width: 950px; margin: 0 auto 44px auto; overflow: hidden; border-radius: 18px; box-shadow: 0 4px 24px #007bff33; }
    .slider-slide { display: none; width: 100%; height: 340px; position: absolute; left: 0; top: 0; transition: opacity .6s; }
    .slider-slide.active { display: block; position: relative; opacity: 1; z-index: 2; }
    .slider-slide img { width: 100%; height: 340px; object-fit: cover; border-radius: 18px; }
    .slider-caption { position: absolute; left: 0; right: 0; bottom: 30px; text-align: center; color: #fff; text-shadow: 0 2px 8px #000a; font-size: 1.5em; font-weight: bold; }
    .slider-nav { position: absolute; width: 100%; top: 50%; left: 0; display: flex; justify-content: space-between; z-index: 3; }
    .slider-btn { background: #fff7f0cc; border: none; border-radius: 50%; width: 44px; height: 44px; font-size: 2em; color: #007bff; cursor: pointer; box-shadow: 0 2px 8px #007bff22; transition: background .2s; }
    .slider-btn:hover { background: #ff9800cc; color: #fff; }
    .slider-dots { text-align: center; margin-top: 10px; }
    .slider-dot { display: inline-block; width: 12px; height: 12px; border-radius: 50%; background: #ddd; margin: 0 4px; cursor: pointer; transition: background .2s; }
    .slider-dot.active { background: #ff9800; }
    @media (max-width: 700px) { .slider-slide img, .slider-slide { height: 180px; } }
</style>
<div class="slider-container" id="bannerSlider">
    @php
        $slides = $banner['slides'] ?? [];
    @endphp
    @foreach($slides as $i => $slide)
    <div class="slider-slide{{ $i === 0 ? ' active' : '' }}">
        <img src="{{ $slide['image'] }}" alt="Banner {{ $i+1 }}">
        <div class="slider-caption">{{ $slide['title'] }}<br><span style="font-size:0.7em;font-weight:400;">{{ $slide['subtitle'] }}</span></div>
    </div>
    @endforeach
    <div class="slider-nav">
        <button class="slider-btn" onclick="sliderPrev()">&#8592;</button>
        <button class="slider-btn" onclick="sliderNext()">&#8594;</button>
    </div>
    <!-- CTA trên banner -->
    <div style="position:absolute;left:0;right:0;bottom:38px;z-index:4;text-align:center;">
        <a href="/products" class="btn" style="background:linear-gradient(90deg,#ff9800 0%,#00c6ff 100%);color:#fff;font-weight:700;font-size:1.13em;padding:12px 38px;border-radius:32px;box-shadow:0 2px 12px #ff980044;display:inline-block;transition:background .2s;">🛒 Mua sắm ngay</a>
    </div>
</div>
<div class="slider-dots" id="sliderDots">
    @foreach($slides as $i => $slide)
        <span class="slider-dot{{ $i === 0 ? ' active' : '' }}" onclick="sliderGo({{ $i }})"></span>
    @endforeach
</div>
<script>
    let sliderIndex = 0;
    let slides = document.querySelectorAll('#bannerSlider .slider-slide');
    let dots = document.querySelectorAll('#sliderDots .slider-dot');
    function showSlide(idx) {
        sliderIndex = idx;
        slides.forEach((s,i)=>s.classList.toggle('active',i===idx));
        dots.forEach((d,i)=>d.classList.toggle('active',i===idx));
    }
    function sliderNext() { showSlide((sliderIndex+1)%slides.length); }
    function sliderPrev() { showSlide((sliderIndex-1+slides.length)%slides.length); }
    function sliderGo(i) { showSlide(i); }
    setInterval(()=>sliderNext(), 5000);
    // Đảm bảo cập nhật lại node khi DOM thay đổi (nếu có ajax)
    document.addEventListener('DOMContentLoaded',function(){
        slides = document.querySelectorAll('#bannerSlider .slider-slide');
        dots = document.querySelectorAll('#sliderDots .slider-dot');
    });
</script>
<!-- END BANNER SLIDER -->
@endsection

@section('news')
<div class="home-news section-accent-1">
    <h2 style="color:#007bff;margin-bottom:18px;font-size:1.5em;">Tin tức mới nhất</h2>
    <div class="news-list" style="display:flex;gap:32px;flex-wrap:wrap;justify-content:center;">
        @foreach($news as $item)
        <div class="news-card" style="background:linear-gradient(120deg,#f8faff 60%,#e3e9f7 100%);border-radius:14px;box-shadow:0 2px 12px #007bff11;padding:18px 22px 16px 22px;min-width:240px;max-width:320px;flex:1;display:flex;flex-direction:column;align-items:center;transition:box-shadow .22s,transform .22s;">
            <img class="news-img" src="{{ $item['image'] ?? 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=400&q=80' }}" alt="Ảnh tin tức: {{ $item['title'] }}" style="width:100%;max-width:260px;height:140px;object-fit:cover;border-radius:10px;box-shadow:0 2px 8px #007bff11;transition:transform .22s,box-shadow .22s;margin-bottom:12px;">
            <div class="news-title" style="font-size:1.09em;font-weight:bold;color:#222;margin-bottom:6px;text-align:center;transition:transform .18s;cursor:pointer;" onmouseover="this.style.transform='scale(1.08)'" onmouseout="this.style.transform='scale(1)'">{{ $item['title'] }}</div>
            <div class="news-desc" style="color:#555;font-size:0.99em;margin-bottom:8px;text-align:center;">{{ $item['desc'] }}</div>
            <div class="news-date" style="color:#888;font-size:0.93em;">Ngày đăng: {{ date('d/m/Y', strtotime($item['date'])) }}</div>
        </div>
        @endforeach
    </div>
</div>
@endsection

@section('categories')
<div class="home-categories section-accent-2">
    <h2 style="color:#007bff;margin-bottom:18px;font-size:1.5em;">Danh mục sản phẩm</h2>
    <div class="category-list" style="display:flex;gap:18px;flex-wrap:wrap;justify-content:center;">
        @foreach($categories as $cat)
        <a href="/category/{{ $cat['id'] }}" class="category-link" style="background:linear-gradient(90deg,#e3e9f7 60%,#f8faff 100%);color:#007bff;padding:13px 32px;border-radius:10px;font-weight:500;text-decoration:none;box-shadow:0 2px 8px #007bff11;font-size:1.08em;transition:background .18s,color .18s,box-shadow .18s;">{{ $cat['name'] }}</a>
        @endforeach
    </div>
</div>
@endsection

@section('products')
<div class="home-products section-accent-1">
    <h2 style="color:#007bff;margin-bottom:18px;font-size:1.5em;">Sản phẩm nổi bật</h2>
    <div class="product-list" style="display:flex;flex-wrap:wrap;gap:28px;justify-content:center;">
        @foreach($products as $product)
        <div class="product-card" style="background:linear-gradient(120deg,#fff7f0 60%,#e3e9f7 100%);border-radius:18px;box-shadow:0 4px 24px #007bff18;width:270px;padding:22px 16px 24px 16px;text-align:center;transition:box-shadow .22s,transform .22s;border:1.5px solid #e3e9f7;position:relative;overflow:hidden;">
            @php
                $img = '';
                if (isset($product['image']) && $product['image']) {
                    if (filter_var($product['image'], FILTER_VALIDATE_URL)) {
                        $img = $product['image'];
                    } else {
                        $img = '/images/' . $product['image'];
                    }
                }
                if (!$img) {
                    $img = 'https://via.placeholder.com/300x190?text=No+Image';
                }
            @endphp
            <img src="{{ $img }}" alt="Ảnh sản phẩm: {{ $product['name'] }}" style="width:100%;height:190px;object-fit:cover;border-radius:12px;box-shadow:0 2px 8px #007bff11;transition:transform .22s,box-shadow .22s;">
            @if(isset($product['discount']) && $product['discount']>0)
                <span style="position:absolute;top:16px;left:-18px;background:linear-gradient(90deg,#ff9800,#ffb300);color:#fff;font-weight:700;padding:6px 28px 6px 24px;border-radius:0 18px 18px 0;font-size:1.01em;box-shadow:0 2px 8px #ff980044;transform:rotate(-12deg);z-index:2;">-{{ $product['discount'] }}%</span>
            @endif
            <h3 style="margin:14px 0 8px;font-size:1.13em;color:#007bff;">{{ $product['name'] }}</h3>
            <div style="margin-bottom:6px;">
                <span style="color:#ff9800;font-size:1.1em;">&#9733;&#9733;&#9733;&#9733;&#9734;</span>
                <span style="color:#888;font-size:0.95em;">(12 đánh giá)</span>
            </div>
            <div class="price" style="color:#e74c3c;font-weight:bold;font-size:1.13em;margin-bottom:8px;">{{ number_format($product['price'],0,',','.') }} đ</div>
            <div style="color:#2193b0;font-size:0.98em;margin-bottom:6px;">Còn lại: <b>{{ $product['stock'] ?? 10 }}</b></div>
            <p style="margin:0 0 8px;color:#555;font-size:0.99em;min-height:38px;">{{ $product['description'] }}</p>
            <div style="display:flex;gap:8px;justify-content:center;margin-top:10px;">
                <a href="/product/{{ $product['id'] }}" class="btn" style="background:linear-gradient(90deg,#007bff 0%,#00c6ff 100%);color:#fff;font-weight:600;padding:8px 18px;border-radius:8px;transition:all .2s;display:flex;align-items:center;gap:6px;font-size:1em;box-shadow:0 2px 8px #007bff22;">
                    <span style="font-size:1.1em;">👁️</span> Xem chi tiết
                </a>
                <a href="/cart-add?id={{ $product['id'] }}" class="btn" style="background:linear-gradient(90deg,#ff9800 0%,#ffb300 100%);color:#fff;font-weight:600;padding:8px 18px;border-radius:8px;transition:all .2s;display:flex;align-items:center;gap:6px;font-size:1em;box-shadow:0 2px 8px #ff980022;">
                    <span style="font-size:1.1em;">🛒</span> Mua ngay
                </a>
            </div>
        </div>
        @endforeach
    </div>
    <div style="text-align:center;margin-top:20px;">
        <a href="/products" class="btn" style="padding:10px 32px;font-size:1.1em;background:linear-gradient(90deg,#ff9800 0%,#00c6ff 100%);color:#fff;border-radius:10px;">Xem thêm sản phẩm</a>
    </div>
</div>
<!-- FEEDBACK SECTION -->
<div class="section-accent-2" style="margin-bottom:36px;">
    <h2 style="color:#ff9800;text-align:center;margin-bottom:24px;font-size:1.4em;">Khách hàng nói gì về chúng tôi</h2>
    <div style="display:flex;flex-wrap:wrap;gap:28px;justify-content:center;">
        <div class="testimonial-card" style="background:#fff;border-radius:14px;box-shadow:0 2px 12px #007bff11;padding:22px 18px;max-width:320px;min-width:220px;display:flex;flex-direction:column;align-items:center;opacity:0;animation:fadeInTesti 1s forwards;">
            <img src="https://randomuser.me/api/portraits/men/32.jpg" style="width:70px;height:70px;border-radius:50%;margin-bottom:10px;box-shadow:0 2px 8px #007bff22;object-fit:cover;">
            <div style="font-weight:600;color:#007bff;">Nguyễn Văn A</div>
            <div style="color:#888;font-size:0.97em;margin-bottom:8px;">Hà Nội</div>
            <div style="font-size:1.05em;color:#444;text-align:center;">"Sản phẩm chất lượng, giao hàng nhanh, sẽ ủng hộ lâu dài!"</div>
        </div>
        <div class="testimonial-card" style="background:#fff;border-radius:14px;box-shadow:0 2px 12px #007bff11;padding:22px 18px;max-width:320px;min-width:220px;display:flex;flex-direction:column;align-items:center;opacity:0;animation:fadeInTesti 1.5s forwards;">
            <img src="https://randomuser.me/api/portraits/women/44.jpg" style="width:70px;height:70px;border-radius:50%;margin-bottom:10px;box-shadow:0 2px 8px #007bff22;object-fit:cover;">
            <div style="font-weight:600;color:#007bff;">Trần Thị B</div>
            <div style="color:#888;font-size:0.97em;margin-bottom:8px;">TP. HCM</div>
            <div style="font-size:1.05em;color:#444;text-align:center;">"Shop tư vấn rất nhiệt tình, sản phẩm đẹp như hình!"</div>
        </div>
        <div class="testimonial-card" style="background:#fff;border-radius:14px;box-shadow:0 2px 12px #007bff11;padding:22px 18px;max-width:320px;min-width:220px;display:flex;flex-direction:column;align-items:center;opacity:0;animation:fadeInTesti 2s forwards;">
            <img src="https://randomuser.me/api/portraits/men/65.jpg" style="width:70px;height:70px;border-radius:50%;margin-bottom:10px;box-shadow:0 2px 8px #007bff22;object-fit:cover;">
            <div style="font-weight:600;color:#007bff;">Lê Minh C</div>
            <div style="color:#888;font-size:0.97em;margin-bottom:8px;">Đà Nẵng</div>
            <div style="font-size:1.05em;color:#444;text-align:center;">"Giá tốt, nhiều ưu đãi, sẽ giới thiệu bạn bè!"</div>
        </div>
        <style>@keyframes fadeInTesti{to{opacity:1;}}</style>
    </div>
</div>
@endsection




@section('contact')
<div class="home-contact section-accent-1">
    <h2 style="color:#007bff;margin-bottom:18px;font-size:1.5em;">Liên hệ với chúng tôi</h2>
    <div class="contact-box" style="background:linear-gradient(120deg,#f8faff 60%,#e3e9f7 100%);border-radius:12px;box-shadow:0 2px 8px #007bff11;padding:22px 28px;max-width:420px;margin:0 auto;font-size:1.08em;">
        <div><strong>Địa chỉ:</strong> {{ $contact['address'] }}</div>
        <div><strong>Điện thoại:</strong> <a href="tel:{{ $contact['phone'] }}" style="color:#007bff;">{{ $contact['phone'] }}</a></div>
        <div><strong>Email:</strong> <a href="mailto:{{ $contact['email'] }}" style="color:#007bff;">{{ $contact['email'] }}</a></div>
    </div>
</div>
<!-- FOOTER CUSTOM -->
<div style="background:#222;color:#fff;padding:36px 0 18px 0;margin-top:36px;position:relative;">
    <div style="max-width:1100px;margin:0 auto;display:flex;flex-wrap:wrap;gap:32px;justify-content:space-between;align-items:flex-start;">
        <div style="flex:1;min-width:220px;">
            <div style="font-size:1.25em;font-weight:600;margin-bottom:10px;">Clothing Store</div>
            <div style="color:#bbb;">Thời trang hiện đại, giá tốt cho mọi nhà</div>
            <div style="margin-top:16px;display:flex;gap:12px;align-items:center;">
                <a href="#" title="Facebook" style="color:#00c6ff;font-size:1.6em;"><span style="font-family:'Segoe UI Emoji';">📘</span></a>
                <a href="#" title="Instagram" style="color:#ff9800;font-size:1.6em;"><span style="font-family:'Segoe UI Emoji';">📸</span></a>
                <a href="#" title="TikTok" style="color:#fff;font-size:1.6em;"><span style="font-family:'Segoe UI Emoji';">🎵</span></a>
                <span style="font-family:Arial;font-size:0.95em;color:#bbb;margin-left:10px;">(FB, IG, TikTok)</span>
            </div>
        </div>
        <div style="flex:1;min-width:180px;">
            <div style="font-weight:600;margin-bottom:8px;">Chính sách</div>
            <div><a href="#" style="color:#fff7f0;">Đổi trả &amp; bảo hành</a></div>
            <div><a href="#" style="color:#fff7f0;">Hướng dẫn mua hàng</a></div>
            <div><a href="#" style="color:#fff7f0;">Điều khoản &amp; bảo mật</a></div>
        </div>
        <div style="flex:1;min-width:180px;">
            <div style="font-weight:600;margin-bottom:8px;">Liên hệ</div>
            <div>Hotline: <a href="tel:{{ $contact['phone'] }}" style="color:#ff9800;">{{ $contact['phone'] }}</a></div>
            <div>Email: <a href="mailto:{{ $contact['email'] }}" style="color:#00c6ff;">{{ $contact['email'] }}</a></div>
        </div>
    </div>
    <button onclick="window.scrollTo({top:0,behavior:'smooth'})" style="position:fixed;right:32px;bottom:32px;z-index:999;background:linear-gradient(90deg,#ff9800,#00c6ff);color:#fff;border:none;border-radius:50%;width:54px;height:54px;box-shadow:0 2px 12px #007bff44;font-size:2em;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:background .2s;">
        ⬆️
    </button>
    <div style="text-align:center;color:#bbb;margin-top:24px;font-size:0.98em;">&copy; {{ date('Y') }} Clothing Store. All rights reserved.</div>
</div>
@endsection