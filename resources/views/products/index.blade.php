<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Produk - BookStore</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; }
    .navbar { background: #6C63FF; padding: 16px 40px; display: flex; justify-content: space-between; align-items: center; }
    .navbar a { color: white; text-decoration: none; font-weight: 600; margin-left: 20px; }
    .section { padding: 40px; }
    .section h1 { font-size: 28px; font-weight: 700; margin-bottom: 24px; }
    .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 24px; }
    .card { background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,0.08); }
    .card img { width: 100%; height: 200px; object-fit: cover; }
    .no-img { width: 100%; height: 200px; background: #e8e6ff; display: flex; align-items: center; justify-content: center; font-size: 48px; }
    .card-body { padding: 16px; }
    .card-body h3 { font-size: 15px; font-weight: 700; margin-bottom: 8px; }
    .harga { color: #6C63FF; font-weight: 700; font-size: 16px; }
    .btn-detail { display: block; margin-top: 12px; text-align: center; background: #6C63FF; color: white; padding: 10px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; }
    .footer { background: #3d3393; color: white; text-align: center; padding: 24px; margin-top: 40px; }
  </style>
</head>
<body>
  <nav class="navbar">
    <div style="color:white;font-size:22px;font-weight:800;">📚 BookStore</div>
    <div>
      <a href="{{ route('home') }}">Home</a>
      <a href="{{ route('produk') }}">Produk</a>
      @auth
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
          @csrf <button type="submit" style="background:none;border:none;color:white;font-weight:600;cursor:pointer;">Logout</button>
        </form>
      @else
        <a href="{{ route('login') }}">Login</a>
      @endauth
    </div>
  </nav>

  <div class="section">
    <h1>📦 Semua Produk</h1>
    @if($products->count() > 0)
    <div class="grid">
      @foreach($products as $product)
      <div class="card">
        @if($product->gambar)
          <img src="{{ asset('storage/'.$product->gambar) }}" alt="{{ $product->nama_produk }}">
        @else
          <div class="no-img">📖</div>
        @endif
        <div class="card-body">
          <h3>{{ $product->nama_produk }}</h3>
          <div class="harga">Rp {{ number_format($product->harga, 0, ',', '.') }}</div>
          <a href="{{ route('produk.show', $product) }}" class="btn-detail">Lihat Detail</a>
        </div>
      </div>
      @endforeach
    </div>
    @else
    <div style="text-align:center;padding:80px;color:#888;">
      <div style="font-size:64px;margin-bottom:16px;">📚</div>
      <p style="font-size:18px;">Belum ada produk tersedia.</p>
    </div>
    @endif
  </div>
  <div class="footer"><p>© 2025 BookStore</p></div>
</body>
</html>