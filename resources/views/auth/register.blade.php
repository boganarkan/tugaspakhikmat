<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register</title>
</head>
<body style="margin:0;background:#f5f5f5;min-height:100vh;display:flex;align-items:center;justify-content:center;">
  <div style="background:white;border-radius:20px;padding:40px 32px;width:320px;box-shadow:0 4px 20px rgba(0,0,0,0.08);">
    <h2 style="font-size:26px;font-weight:700;margin:0 0 24px;text-align:center;">Register</h2>

    <form method="POST" action="{{ route('register') }}">
      @csrf
      <div style="margin-bottom:14px;">
        <label style="font-weight:600;display:block;margin-bottom:6px;">Nama</label>
        <input type="text" name="name" required
          style="width:100%;padding:10px 14px;border:2px solid #6C63FF;border-radius:8px;font-size:15px;box-sizing:border-box;">
      </div>
      <div style="margin-bottom:14px;">
        <label style="font-weight:600;display:block;margin-bottom:6px;">Email</label>
        <input type="email" name="email" required
          style="width:100%;padding:10px 14px;border:2px solid #6C63FF;border-radius:8px;font-size:15px;box-sizing:border-box;">
      </div>
      <div style="margin-bottom:14px;">
        <label style="font-weight:600;display:block;margin-bottom:6px;">Password</label>
        <input type="password" name="password" required
          style="width:100%;padding:10px 14px;border:2px solid #6C63FF;border-radius:8px;font-size:15px;box-sizing:border-box;">
      </div>
      <div style="margin-bottom:20px;">
        <label style="font-weight:600;display:block;margin-bottom:6px;">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" required
          style="width:100%;padding:10px 14px;border:2px solid #6C63FF;border-radius:8px;font-size:15px;box-sizing:border-box;">
      </div>
      <button type="submit"
        style="width:100%;padding:14px;background:#6C63FF;color:white;border:none;border-radius:10px;font-size:16px;font-weight:700;cursor:pointer;">
        DAFTAR
      </button>
    </form>
    <p style="text-align:center;margin-top:16px;font-size:13px;color:#888;">
      Sudah punya akun? <a href="{{ route('login') }}" style="color:#6C63FF;">Login</a>
    </p>
  </div>
</body>
</html>