<!doctype html>
<html lang="en" dir="ltr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ThermMos Admin | Sign in</title>
  <style>
    :root {
      font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
      color: #0f172a;
      background: #f8fafc;
    }
    * { box-sizing: border-box; }
    body { min-width: 320px; min-height: 100vh; display: grid; place-items: center; margin: 0; padding: 20px; background: #f8fafc; }
    .login-card { width: min(420px, 100%); padding: 36px; border: 1px solid #e2e8f0; border-radius: 12px; background: #fff; box-shadow: 0 12px 35px rgba(15,23,42,.06); }
    .brand { margin: 0 0 30px; color: #183154; font-size: 19px; font-weight: 850; letter-spacing: 1.4px; }
    .brand span { color: #65a3a5; }
    .eyebrow { margin: 0 0 7px; color: #64748b; font-size: 12px; font-weight: 750; letter-spacing: .1em; text-transform: uppercase; }
    h1 { margin: 0; font-size: 25px; letter-spacing: -.03em; }
    .description { margin: 9px 0 26px; color: #64748b; font-size: 14px; line-height: 1.55; }
    label { display: grid; gap: 8px; color: #334155; font-size: 13px; font-weight: 650; }
    input { width: 100%; min-height: 46px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; outline: none; background: #fff; color: #0f172a; font: inherit; }
    input:focus { border-color: #7c9bc3; box-shadow: 0 0 0 3px rgba(59,130,246,.12); }
    .error { margin: 8px 0 0; color: #be123c; font-size: 13px; }
    button { width: 100%; min-height: 46px; margin-top: 20px; border: 0; border-radius: 8px; background: #183154; color: #fff; font: inherit; font-size: 14px; font-weight: 700; cursor: pointer; }
    button:hover { background: #23466f; }
    @media (max-width: 480px) { .login-card { padding: 27px 22px; } }
  </style>
</head>
<body>
  <form class="login-card" method="POST" action="/login">
    @csrf
    <p class="brand">THERM<span>MOS</span></p>
    <p class="eyebrow">Cash on Delivery Operations</p>
    <h1>Sign in to your dashboard</h1>
    <p class="description">Manage orders, confirmations, and deliveries in one place.</p>
    <label for="admin-password">Admin password
      <input id="admin-password" type="password" name="password" autocomplete="current-password" required autofocus>
    </label>
    @error('password')<p class="error" role="alert">{{ $message }}</p>@enderror
    <button type="submit">Sign in</button>
  </form>
</body>
</html>
