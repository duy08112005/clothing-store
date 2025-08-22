@extends('layouts.master')
@section('content')
<style>
  body, .register-bg { font-family:'Poppins', 'Inter', Arial, sans-serif; background:linear-gradient(120deg,#e0eafc 0%,#cfdef3 100%); min-height:100vh; }
  .register-card {
    max-width:430px; margin:38px auto 0 auto; background:#fff; border-radius:22px; box-shadow:0 4px 32px #2193b033; padding:36px 28px 28px 28px;
    display:flex; flex-direction:column; gap:18px; align-items:center;
  }
  .register-title { font-size:2em; font-weight:700; color:#2193b0; margin-bottom:0; }
  .register-desc { color:#666; font-size:1.08em; margin-bottom:10px; text-align:center; }
  .register-form { width:100%; }
  .register-form label { font-weight:600; color:#2193b0; margin-bottom:4px; display:block; }
  .register-form input[type=text], .register-form input[type=email], .register-form input[type=password] {
    width:100%; padding:10px 38px 10px 12px; border-radius:10px; border:1.5px solid #b2d8f7; font-size:1.08em; margin-bottom:8px; background:#f7fbff;
  }
  .register-form .toggle-pw { position:absolute; right:16px; top:50%; transform:translateY(-50%); cursor:pointer; color:#2193b0; font-size:1.2em; }
  .register-form .input-wrap { position:relative; }
  .register-form .error-msg { color:#e53935; text-align:center; margin-bottom:8px; font-weight:600; }
  .register-form .success-msg { color:#43e97b; text-align:center; margin-bottom:8px; font-weight:600; }
  .register-form .policy-row { display:flex; align-items:center; gap:8px; margin-bottom:10px; }
  .register-form .policy-row label { font-weight:400; color:#444; margin-bottom:0; }
  .register-form .btn-register {
    width:100%; background:linear-gradient(90deg,#2193b0 0%,#6dd5ed 100%); color:#fff; font-weight:700; border:none; border-radius:12px; padding:12px 0; font-size:1.12em; margin-top:6px; transition:background .18s;
  }
  .register-form .btn-register:disabled { background:#b2d8f7; color:#fff; cursor:not-allowed; }
  .register-form .btn-register.loading { opacity:0.7; pointer-events:none; }
  .register-form .login-link { display:block; text-align:center; margin-top:12px; color:#2193b0; font-weight:600; text-decoration:none; }
  .register-form .social-row { display:flex; gap:12px; justify-content:center; margin:18px 0 0 0; }
  .register-form .social-btn {
    flex:1; display:flex; align-items:center; justify-content:center; gap:7px; border-radius:8px; border:none; font-size:1em; font-weight:600; padding:9px 0; cursor:pointer; background:#f5f5f5; color:#444; transition:background .18s;
  }
  .register-form .social-btn.google { background:#fff; border:1.5px solid #e0e0e0; }
  .register-form .social-btn.facebook { background:#1877f2; color:#fff; }
  .register-form .social-btn:hover { background:#e3e9f7; }
  @media (max-width:600px) {
    .register-card { padding:22px 6vw 18px 6vw; }
    .register-title { font-size:1.4em; }
  }
</style>
<div class="register-bg">
  <div class="register-card">
    <div class="register-title">Đăng ký tài khoản</div>
    <div class="register-desc">🛒 Tạo tài khoản để lưu trữ và quản lý tủ đồ của bạn.</div>
    <form method="post" action="/register" class="register-form" autocomplete="on" onsubmit="return handleRegisterSubmit(event)">
      @if(isset($error))
        <div class="error-msg">{{ $error }}</div>
      @endif
      <div class="input-wrap">
      <div class="input-wrap">
        <label for="role">Phân quyền</label>
        <select id="role" name="role" class="form-control" required>
          <option value="user" selected>Người dùng</option>
          <option value="admin">Quản trị viên</option>
        </select>
      </div>
        <label for="name">Họ tên</label>
        <input type="text" id="name" name="name" required autocomplete="name" placeholder="Nhập họ tên..." oninput="validateName()">
        <div class="error-msg" id="name-err" style="display:none;"></div>
      </div>
      <div class="input-wrap">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required autocomplete="username" placeholder="Nhập email..." oninput="validateEmail()">
        <div class="error-msg" id="email-err" style="display:none;"></div>
      </div>
      <div class="input-wrap">
        <label for="password">Mật khẩu</label>
        <input type="password" id="password" name="password" required autocomplete="new-password" placeholder="Tạo mật khẩu..." oninput="validatePassword()">
        <span class="toggle-pw" onclick="togglePassword('password')" title="Ẩn/hiện mật khẩu">👁️</span>
        <div class="error-msg" id="password-err" style="display:none;"></div>
      </div>
      <div class="input-wrap">
        <label for="confirm">Nhập lại mật khẩu</label>
        <input type="password" id="confirm" name="confirm" required autocomplete="new-password" placeholder="Nhập lại mật khẩu..." oninput="validateConfirm()">
        <span class="toggle-pw" onclick="togglePassword('confirm')" title="Ẩn/hiện mật khẩu">👁️</span>
        <div class="error-msg" id="confirm-err" style="display:none;"></div>
      </div>
      <div class="policy-row">
        <input type="checkbox" id="policy" name="policy" required style="margin-right:6px;">
        <label for="policy">Tôi đồng ý với <a href="#" style="color:#2193b0;text-decoration:underline;">chính sách & điều khoản</a></label>
      </div>
      <button type="submit" class="btn-register" id="btn-register">Đăng ký</button>
      <a href="/login" class="login-link">Đã có tài khoản? Đăng nhập</a>
      <div class="social-row">
        <button type="button" class="social-btn google" onclick="alert('Tính năng Google đăng ký sẽ sớm có!')"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/google/google-original.svg" alt="Google" style="width:20px;"> Google</button>
        <button type="button" class="social-btn facebook" onclick="alert('Tính năng Facebook đăng ký sẽ sớm có!')"><i style="font-size:1.2em;">🔵</i> Facebook</button>
      </div>
    </form>
  </div>
</div>
<script>
function togglePassword(id) {
  var pw = document.getElementById(id);
  if(pw.type === 'password') { pw.type = 'text'; } else { pw.type = 'password'; }
}
function validateName() {
  var name = document.getElementById('name').value.trim();
  var err = document.getElementById('name-err');
  if(name.length < 2) { err.innerText = 'Họ tên phải từ 2 ký tự.'; err.style.display='block'; return false; }
  err.style.display='none'; return true;
}
function validateEmail() {
  var email = document.getElementById('email').value.trim();
  var err = document.getElementById('email-err');
  var re = /^[^@\s]+@[^@\s]+\.[^@\s]+$/;
  if(!re.test(email)) { err.innerText = 'Email không hợp lệ.'; err.style.display='block'; return false; }
  err.style.display='none'; return true;
}
function validatePassword() {
  var pw = document.getElementById('password').value;
  var err = document.getElementById('password-err');
  if(pw.length < 6) { err.innerText = 'Mật khẩu tối thiểu 6 ký tự.'; err.style.display='block'; return false; }
  err.style.display='none'; return true;
}
function validateConfirm() {
  var pw = document.getElementById('password').value;
  var cf = document.getElementById('confirm').value;
  var err = document.getElementById('confirm-err');
  if(pw !== cf) { err.innerText = 'Mật khẩu không khớp.'; err.style.display='block'; return false; }
  err.style.display='none'; return true;
}
function handleRegisterSubmit(e) {
  var valid = validateName() & validateEmail() & validatePassword() & validateConfirm();
  var policy = document.getElementById('policy').checked;
  if(!policy) { alert('Bạn cần đồng ý với chính sách & điều khoản!'); return false; }
  if(!valid) return false;
  var btn = document.getElementById('btn-register');
  btn.classList.add('loading');
  btn.innerText = 'Đang đăng ký...';
  return true;
}
</script>
@endsection
