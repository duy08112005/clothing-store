<?php
// Chạy file này trên trình duyệt hoặc qua CLI để lấy hash password cho 'tmr'
$hash = password_hash('tmr', PASSWORD_DEFAULT);
echo $hash;
