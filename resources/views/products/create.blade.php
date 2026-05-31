<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tambah Produk</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Segoe UI', sans-serif; background: #f0f0f0; display: flex; }
    .sidebar { width: 240px; background: #6C63FF; min-height: 100vh; padding: 24px 0; position: fixed; }
    .sidebar .logo { color: white; font-size: 20px; font-weight: 800; padding: 0 24px 24px; border-bottom: 1px solid rgba(255,255,255,0.2); }
    .sidebar a { display: block; color: rgba(255,255,255,0.8); text-decoration: none; padding: 14px 24px; font-size: 14px; font-weight: 600; }
    .sidebar a:hover { background: rgba(255,255,255,0.15); color: white; }
    .main { margin-left: 240px; padding: 32px; width: 100%; }
    .form-card { background: white; border-radius: 16px; padding: 32px; max-width: 600px; }
    label { font-weight: 600; display: block; margin-bottom: 6px; font-size: 14px; }
    input, textarea, select { width: 100%; padding: 12px 14px; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 15px; margin-bottom: 16px; outline: none; font-family: inherit; }
    input:focus, textarea:focus { border-color: #6C63FF; }
    .btn-submit { background: #6C63FF; color: white; padding: 14px; border: none; border-radius: 10px; font-size: 16px; font-weight: 700; cursor: pointer; width: 100%; }
    .error { background: #f8d7da; color: #721c24; padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; font-size: 14px; }
  </style>
</head>
<body>
  <div class="sidebar">
    <div class="logo">📚 BookStore Admin</div>
    <a href="{{ route('dashboard') }}">🏠 Dashboard</a>
    <a href="{{ route('products.index') }}">📦 Produk</a>
    <a href="{{ route('products.create') }}">➕ Tambah Produk</a>
    <a href="{{ route('home') }}">🌐 Lihat Website</a>
  </div>

  <div class="main">
    <h1 style="margin-bottom:24px;font-size:24px;">Tambah Produk Baru</h1>

    @if($errors->any())
      <div class="error">
        @foreach($errors->all() as $e)<div>• {{ $e }}</div>@endforeach
      </div>
    @endif

    <div class="form-card">
      <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
        @csrf
        <label>Nama Produk</label>
        <input type="text" name="nama_produk" value="{{ old('nama_produk') }}" required placeholder="Contoh: Laskar Pelangi">

        <label>Harga (Rp)</label>
        <input type="number" name="harga" value="{{ old('harga') }}" required placeholder="Contoh: 85000">

        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="4" placeholder="Deskripsi produk...">{{ old('deskripsi') }}</textarea>

        <label>Gambar Produk</label>
        <input type="file" name="gambar" accept="image/*">

        <button type="submit" class="btn-submit">Simpan Produk</button>
      </form>
    </div>
  </div>
</body>
</html>