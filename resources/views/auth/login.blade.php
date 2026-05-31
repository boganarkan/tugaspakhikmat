<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login</title>
</head>
<body style="margin:0;background:#f5f5f5;min-height:100vh;display:flex;align-items:center;justify-content:center;">
  <div style="background:white;border-radius:20px;padding:40px 32px;width:320px;box-shadow:0 4px 20px rgba(0,0,0,0.08);">
    
    <!-- Avatar -->
    <div style="text-align:center;margin-bottom:20px;">
      <div style="width:80px;height:80px;border-radius:50%;background:#ddd;margin:0 auto 16px;overflow:hidden;">
        <img src="https://ui-avatars.com/api/?name=User&background=6C63FF&color=fff&size=80" style="width:100%;">
      </div>
      <h2 style="font-size:28px;font-weight:700;margin:0;">Login</h2>
    </div>

    @if(session('error'))
      <p style="color:red;font-size:13px;text-align:center;">{{ session('error') }}</p>
    @endif
    @if(session('success'))
      <p style="color:green;font-size:13px;text-align:center;">{{ session('success') }}</p>
    @endif

    <form method="POST" action="{{ route('login') }}">
      @csrf
      <div style="margin-bottom:16px;">
        <label style="font-weight:600;display:block;margin-bottom:6px;">Email</label>
        <input type="email" name="email" required
          style="width:100%;padding:10px 14px;border:2px solid #6C63FF;border-radius:8px;font-size:15px;box-sizing:border-box;">
      </div>
      <div style="margin-bottom:8px;">
        <label style="font-weight:600;display:block;margin-bottom:6px;">Password</label>
        <input type="password" name="password" required
          style="width:100%;padding:10px 14px;border:2px solid #6C63FF;border-radius:8px;font-size:15px;box-sizing:border-box;">
      </div>
      <div style="text-align:right;margin-bottom:20px;">
        <a href="#" style="font-size:13px;color:#888;">Forgot password</a>
      </div>
      <button type="submit"
        style="width:100%;padding:14px;background:#6C63FF;color:white;border:none;border-radius:10px;font-size:16px;font-weight:700;cursor:pointer;">
        LOGIN
      </button>
    </form>
    <p style="text-align:center;margin-top:16px;font-size:13px;color:#888;">
      Belum punya akun? <a href="{{ route('register') }}" style="color:#6C63FF;">Daftar</a>
    </p>
  </div>
</body>
</html>