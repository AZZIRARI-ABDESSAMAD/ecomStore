<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>دخول لوحة التحكم</title>
  <style>
    *{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;background:#eef2f0;font-family:Tahoma,Arial;color:#183154}
    .login{width:min(380px,calc(100% - 32px));padding:36px;border-radius:18px;background:#fff;box-shadow:0 20px 60px rgba(24,49,84,.12)}
    h1{margin:0 0 8px;font-size:26px}.sub{margin:0 0 24px;color:#7d8983}
    label{display:grid;gap:8px;font-size:14px;font-weight:700}input{height:52px;border:1px solid #dde4df;border-radius:9px;padding:0 14px;outline:none;font:inherit}
    input:focus{border-color:#86adac}.error{color:#b34b4b;font-size:13px;margin:8px 0}button{width:100%;height:52px;margin-top:18px;border:0;border-radius:9px;background:#183154;color:#fff;font:inherit;font-weight:800;cursor:pointer}
  </style>
</head>
<body>
  <form class="login" method="POST" action="/login">
    @csrf
    <h1>لوحة THERMMOS</h1>
    <p class="sub">دخل كلمة السر باش توصل للطلبات والإحصائيات.</p>
    <label>كلمة السر
      <input type="password" name="password" required autofocus>
    </label>
    @error('password')<p class="error">{{ $message }}</p>@enderror
    <button type="submit">دخول</button>
  </form>
</body>
</html>
