@extends('layouts.master')
@section('content')
<style>
  body, .login-bg { font-family:'Poppins', 'Inter', Arial, sans-serif; background:linear-gradient(120deg,#e0eafc 0%,#cfdef3 100%); min-height:100vh; }
  .login-card {
    max-width:410px; margin:38px auto 0 auto; background:#fff; border-radius:22px; box-shadow:0 4px 32px #2193b033; padding:36px 28px 28px 28px;
    display:flex; flex-direction:column; gap:18px; align-items:center;
  }
  .login-title { font-size:2em; font-weight:700; color:#2193b0; margin-bottom:0; }
  .login-desc { color:#666; font-size:1.08em; margin-bottom:10px; text-align:center; }
  .login-form { width:100%; }
  .login-form label { font-weight:600; color:#2193b0; margin-bottom:4px; display:block; }
  .login-form input[type=email], .login-form input[type=password] {
    width:100%; padding:10px 38px 10px 12px; border-radius:10px; border:1.5px solid #b2d8f7; font-size:1.08em; margin-bottom:8px; background:#f7fbff;
  }
  .login-form .toggle-pw { position:absolute; right:16px; top:50%; transform:translateY(-50%); cursor:pointer; color:#2193b0; font-size:1.2em; }
  .login-form .input-wrap { position:relative; }
  .login-form .remember-row { display:flex; align-items:center; justify-content:space-between; margin-bottom:10px; }
  .login-form .remember-row label { font-weight:400; color:#444; margin-bottom:0; }
  .login-form .error-msg { color:#e53935; text-align:center; margin-bottom:8px; font-weight:600; }
  .login-form .btn-login {
    width:100%; background:linear-gradient(90deg,#2193b0 0%,#6dd5ed 100%); color:#fff; font-weight:700; border:none; border-radius:12px; padding:12px 0; font-size:1.12em; margin-top:6px; transition:background .18s;
  }
  .login-form .btn-login:hover { background:#2193b0; }
  .login-form .register-link { display:block; text-align:center; margin-top:12px; color:#2193b0; font-weight:600; text-decoration:none; }
  .login-form .social-row { display:flex; gap:12px; justify-content:center; margin:18px 0 0 0; }
  .login-form .social-btn {
    flex:1; display:flex; align-items:center; justify-content:center; gap:7px; border-radius:8px; border:none; font-size:1em; font-weight:600; padding:9px 0; cursor:pointer; background:#f5f5f5; color:#444; transition:background .18s;
  }
  .login-form .social-btn.google { background:#fff; border:1.5px solid #e0e0e0; }
  .login-form .social-btn.facebook { background:#1877f2; color:#fff; }
  .login-form .social-btn:hover { background:#e3e9f7; }
  @media (max-width:600px) {
    .login-card { padding:22px 6vw 18px 6vw; }
    .login-title { font-size:1.4em; }
  }
</style>
<div class="login-bg">
  <div class="login-card">
    <div class="login-title">Đăng nhập</div>
    <div class="login-desc">✨ Truy cập tủ đồ của bạn – dễ dàng và an toàn.</div>
    <form method="post" action="/login" class="login-form" autocomplete="on">
      @if(isset($error))
        <div class="error-msg">{{ $error }}</div>
      @endif
      <div class="input-wrap">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required autocomplete="username" placeholder="Nhập email...">
      </div>
      <div class="input-wrap">
        <label for="password">Mật khẩu</label>
        <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="Nhập mật khẩu...">
        <span class="toggle-pw" onclick="togglePassword()" title="Ẩn/hiện mật khẩu">👁️</span>
      </div>
      <div class="remember-row">
        <label><input type="checkbox" name="remember" style="margin-right:6px;">Ghi nhớ đăng nhập</label>
        <a href="#" style="font-size:0.98em;color:#2193b0;text-decoration:underline;">Quên mật khẩu?</a>
      </div>
      <button type="submit" class="btn-login">Đăng nhập</button>
      <a href="/register" class="register-link">Chưa có tài khoản? Đăng ký</a>
      <div class="social-row">
        <button type="button" class="social-btn google" onclick="alert('Tính năng Google login sẽ sớm có!')"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/google/google-original.svg" alt="Google" style="width:20px;"> Google</button>
        <button type="button" class="social-btn facebook" onclick="alert('Tính năng Facebook login sẽ sớm có!')"><i style="font-size:1.2em;">🔵</i> Facebook</button>
      </div>
    </form>
  </div>
</div>
<script>
function togglePassword() {
  var pw = document.getElementById('password');
  if(pw.type === 'password') { pw.type = 'text'; } else { pw.type = 'password'; }
}
</script>
@endsection
