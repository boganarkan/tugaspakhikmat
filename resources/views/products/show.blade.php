<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $product->nama_produk }} - BookStore</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; }
    .navbar { background: #6C63FF; padding: 16px 40px; display: flex; justify-content: space-between; align-items: center; }
    .navbar a { color: white; text-decoration: none; font-weight: 600; margin-left: 20px; }
    .container { max-width: 900px; margin: 40px auto; padding: 0 20px; }
    .detail-card { background: white; border-radius: 20px; padding: 40px; display: flex; gap: 40px; box-shadow: 0 2px 20px rgba(0,0,0,0.08); }
    .detail-img { width: 280px; height: 320px; object-fit: cover; border-radius: 16px; flex-shrink: 0; }
    .no-img { width: 280px; height: 320px; background: #e8e6ff; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 80px; flex-shrink: 0; }
    .detail-info h1 { font-size: 28px; font-weight: 700; margin-bottom: 16px; }
    .harga { font-size: 28px; font-weight: 700; color: #6C63FF; margin-bottom: 20px; }
    .deskripsi { color: #555; line-height: 1.8; font-size: 15px; margin-bottom: 32px; }
    .btn-back { display: inline-block; background: #e8e6ff; color: #6C63FF; padding: 12px 24px; border-radius: 10px; text-decoration: none; font-weight: 700; }
    .footer { background: #3d3393; color: white; text-align: center; padding: 24px; margin-top: 60px; }
  </style>
</head>
<body>
  <nav class="navbar">
    <div style="color:white;font-size:22px;font-weight:800;">📚 BookStore</div>
    <div>
      <a href="{{ route('home') }}">Home</a>
      <a href="{{ route('produk') }}">Produk</a>
      @auth <a href="{{ route('dashboard') }}">Dashboard</a> @endauth
    </div>
  </nav>

  <div class="container">
    <div class="detail-card">
      @if($product->gambar)
        <img src="{{ asset('storage/'.$product->gambar) }}" class="detail-img" alt="{{ $product->nama_produk }}">
      @else
        <div class="no-img">📖</div>
      @endif
      <div class="detail-info">
        <h1>{{ $product->nama_produk }}</h1>
        <div class="harga">Rp {{ number_format($product->harga, 0, ',', '.') }}</div>
        <p class="deskripsi">{{ $product->deskripsi ?? 'Tidak ada deskripsi untuk produk ini.' }}</p>
        <a href="{{ route('produk') }}" class="btn-back">← Kembali ke Produk</a>
      </div>
    </div>
  </div>
  <div class="footer"><p>© 2025 BookStore</p></div>
</body>
</html>