<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>BookStore - Toko Buku Online</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; }
    .navbar { background: #6C63FF; padding: 16px 40px; display: flex; justify-content: space-between; align-items: center; }
    .navbar a { color: white; text-decoration: none; font-weight: 600; margin-left: 20px; }
    .hero { background: linear-gradient(135deg, #6C63FF, #3d3393); color: white; padding: 80px 40px; text-align: center; }
    .hero h1 { font-size: 42px; margin-bottom: 16px; }
    .hero p { font-size: 18px; opacity: 0.9; margin-bottom: 32px; }
    .btn-primary { background: white; color: #6C63FF; padding: 14px 32px; border-radius: 30px; text-decoration: none; font-weight: 700; font-size: 16px; }
    .section { padding: 60px 40px; }
    .section h2 { font-size: 28px; font-weight: 700; margin-bottom: 32px; text-align: center; }
    .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 24px; }
    .card { background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,0.08); transition: transform 0.2s; }
    .card:hover { transform: translateY(-4px); }
    .card img { width: 100%; height: 200px; object-fit: cover; background: #eee; }
    .card-body { padding: 16px; }
    .card-body h3 { font-size: 15px; font-weight: 700; margin-bottom: 8px; }
    .card-body .harga { color: #6C63FF; font-weight: 700; font-size: 16px; }
    .card-body a { display: block; margin-top: 12px; text-align: center; background: #6C63FF; color: white; padding: 10px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; }
    .footer { background: #3d3393; color: white; text-align: center; padding: 24px; margin-top: 40px; }
    .no-img { width: 100%; height: 200px; background: #e8e6ff; display: flex; align-items: center; justify-content: center; font-size: 48px; }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar">
    <div style="color:white;font-size:22px;font-weight:800;">📚 BookStore</div>
    <div>
      <a href="{{ route('home') }}">Home</a>
      <a href="{{ route('produk') }}">Produk</a>
      @auth
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
          @csrf <button type="submit" style="background:none;border:none;color:white;font-weight:600;cursor:pointer;font-size:14px;">Logout</button>
        </form>
      @else
        <a href="{{ route('login') }}">Login</a>
        <a href="{{ route('register') }}" style="background:white;color:#6C63FF;padding:8px 18px;border-radius:20px;margin-left:10px;">Daftar</a>
      @endauth
    </div>
  </nav>

  <!-- Hero Section -->
  <div class="hero">
    <h1>Selamat Datang di BookStore</h1>
    <p>Temukan ribuan buku terbaik dengan harga terjangkau</p>
    <a href="{{ route('produk') }}" class="btn-primary">Lihat Produk</a>
  </div>

  <!-- Product Section -->
  <div class="section">
    <h2>Produk Terbaru</h2>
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
          <a href="{{ route('produk.show', $product) }}">Lihat Detail</a>
        </div>
      </div>
      @endforeach
    </div>
    @else
    <div style="text-align:center;padding:60px;color:#888;">
      <div style="font-size:64px;margin-bottom:16px;">📚</div>
      <p style="font-size:18px;">Belum ada produk tersedia.</p>
      @auth <a href="{{ route('products.create') }}" style="color:#6C63FF;font-weight:600;">+ Tambah Produk</a> @endauth
    </div>
    @endif
  </div>

  <!-- Footer -->
  <div class="footer">
    <p>© 2025 BookStore — Toko Buku Online Terpercaya</p>
  </div>

</body>
</html>