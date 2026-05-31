<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard Admin</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Segoe UI', sans-serif; background: #f0f0f0; display: flex; }
    .sidebar { width: 240px; background: #6C63FF; min-height: 100vh; padding: 24px 0; position: fixed; }
    .sidebar .logo { color: white; font-size: 20px; font-weight: 800; padding: 0 24px 24px; border-bottom: 1px solid rgba(255,255,255,0.2); }
    .sidebar a { display: block; color: rgba(255,255,255,0.8); text-decoration: none; padding: 14px 24px; font-size: 14px; font-weight: 600; transition: background 0.2s; }
    .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.15); color: white; }
    .main { margin-left: 240px; padding: 32px; width: 100%; }
    .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px; }
    .topbar h1 { font-size: 24px; font-weight: 700; }
    .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 32px; }
    .stat-card { background: white; border-radius: 16px; padding: 24px; }
    .stat-card .label { color: #888; font-size: 13px; margin-bottom: 8px; }
    .stat-card .value { font-size: 36px; font-weight: 700; color: #6C63FF; }
    .table-card { background: white; border-radius: 16px; padding: 24px; }
    .table-card h2 { font-size: 18px; font-weight: 700; margin-bottom: 20px; }
    table { width: 100%; border-collapse: collapse; }
    th { text-align: left; padding: 12px; background: #f8f9fa; font-size: 13px; color: #888; font-weight: 600; }
    td { padding: 12px; border-bottom: 1px solid #f0f0f0; font-size: 14px; }
    .btn { padding: 6px 14px; border-radius: 8px; text-decoration: none; font-size: 12px; font-weight: 600; border: none; cursor: pointer; }
    .btn-edit { background: #fff3cd; color: #856404; }
    .btn-delete { background: #f8d7da; color: #721c24; }
    .btn-add { background: #6C63FF; color: white; padding: 10px 20px; border-radius: 10px; text-decoration: none; font-weight: 700; font-size: 14px; }
    .logout-btn { background: none; border: 2px solid #6C63FF; color: #6C63FF; padding: 8px 18px; border-radius: 8px; cursor: pointer; font-weight: 600; }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <div class="logo">📚 BookStore Admin</div>
    <a href="{{ route('dashboard') }}" class="active">🏠 Dashboard</a>
    <a href="{{ route('products.index') }}">📦 Produk</a>
    <a href="{{ route('products.create') }}">➕ Tambah Produk</a>
    <a href="{{ route('home') }}">🌐 Lihat Website</a>
    <form method="POST" action="{{ route('logout') }}" style="padding: 14px 24px; margin-top: auto;">
      @csrf
      <button type="submit" style="background:rgba(255,255,255,0.2);border:none;color:white;padding:10px 20px;border-radius:8px;cursor:pointer;font-weight:600;width:100%;">
        🚪 Logout
      </button>
    </form>
  </div>

  <!-- Main Content -->
  <div class="main">
    <div class="topbar">
      <h1>Dashboard Admin</h1>
      <div style="color:#888;font-size:14px;">Halo, <strong>{{ auth()->user()->name }}</strong> 👋</div>
    </div>

    <!-- Stats -->
    <div class="stats">
      <div class="stat-card">
        <div class="label">Total Produk</div>
        <div class="value">{{ $totalProducts }}</div>
      </div>
      <div class="stat-card">
        <div class="label">Total User</div>
        <div class="value">{{ $totalUsers }}</div>
      </div>
      <div class="stat-card">
        <div class="label">Status</div>
        <div class="value" style="font-size:20px;color:#28a745;">● Online</div>
      </div>
    </div>

    <!-- Tabel Produk -->
    <div class="table-card">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <h2>Produk Terbaru</h2>
        <a href="{{ route('products.create') }}" class="btn-add">+ Tambah Produk</a>
      </div>

      @if(session('success'))
        <div style="background:#d4edda;color:#155724;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:14px;">
          {{ session('success') }}
        </div>
      @endif

      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Gambar</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($products as $i => $product)
          <tr>
            <td>{{ $i + 1 }}</td>
            <td>
              @if($product->gambar)
                <img src="{{ asset('storage/'.$product->gambar) }}" style="width:50px;height:50px;object-fit:cover;border-radius:8px;">
              @else
                <div style="width:50px;height:50px;background:#e8e6ff;border-radius:8px;display:flex;align-items:center;justify-content:center;">📖</div>
              @endif
            </td>
            <td>{{ $product->nama_produk }}</td>
            <td>Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
            <td>
              <a href="{{ route('products.edit', $product) }}" class="btn btn-edit">Edit</a>
              <form method="POST" action="{{ route('products.destroy', $product) }}" style="display:inline;" onsubmit="return confirm('Hapus produk ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-delete">Hapus</button>
              </form>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="5" style="text-align:center;padding:40px;color:#888;">Belum ada produk.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

</body>
</html>