<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Welcome</title>
</head>
<body style="margin:0;background:#6C63FF;min-height:100vh;display:flex;align-items:center;justify-content:center;">
  <div style="text-align:center;color:white;">
    <!-- Logo -->
    <div style="width:120px;height:120px;background:rgba(255,255,255,0.2);border-radius:30px;margin:0 auto 30px;display:flex;align-items:center;justify-content:center;">
      <div style="width:70px;height:70px;background:rgba(255,255,255,0.3);border-radius:20px;"></div>
    </div>
    <h1 style="font-size:26px;font-weight:700;margin:0 0 8px;">WELCOME TO</h1>
    <h2 style="font-size:22px;font-weight:700;margin:0 0 50px;">[APP NAME]</h2>
    <a href="{{ route('register') }}"
       style="display:block;width:220px;margin:0 auto 16px;padding:14px;background:#3d3393;color:white;border-radius:30px;text-decoration:none;font-weight:600;font-size:16px;">
      Get Started
    </a>
    <a href="{{ route('login') }}"
       style="display:block;width:220px;margin:0 auto;padding:14px;background:white;color:#6C63FF;border-radius:30px;text-decoration:none;font-weight:600;font-size:16px;">
      LOGIN
    </a>
  </div>
</body>
</html>