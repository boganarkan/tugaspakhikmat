<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tambah Project</title>
</head>
<body style="margin:0;background:#f0f0f0;min-height:100vh;max-width:420px;margin:0 auto;">
  <div style="background:#6C63FF;padding:16px 20px;display:flex;align-items:center;gap:16px;">
    <a href="{{ route('projects.index') }}" style="color:white;text-decoration:none;font-size:20px;">←</a>
    <span style="font-weight:700;font-size:16px;color:white;">Tambah Project</span>
  </div>

  <div style="padding:20px;">
    @if($errors->any())
      <div style="background:#f8d7da;color:#721c24;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:14px;">
        @foreach($errors->all() as $e)<div>• {{ $e }}</div>@endforeach
      </div>
    @endif

    <div style="background:white;border-radius:16px;padding:20px;">
      <form method="POST" action="{{ route('projects.store') }}">
        @csrf
        <div style="margin-bottom:16px;">
          <label style="font-weight:600;display:block;margin-bottom:6px;font-size:14px;">Nama Project</label>
          <input type="text" name="nama_project" value="{{ old('nama_project') }}" required
            style="width:100%;padding:12px 14px;border:2px solid #e0e0e0;border-radius:10px;font-size:15px;box-sizing:border-box;outline:none;"
            onfocus="this.style.borderColor='#6C63FF'" onblur="this.style.borderColor='#e0e0e0'">
        </div>
        <div style="margin-bottom:16px;">
          <label style="font-weight:600;display:block;margin-bottom:6px;font-size:14px;">Deskripsi</label>
          <textarea name="deskripsi" rows="3"
            style="width:100%;padding:12px 14px;border:2px solid #e0e0e0;border-radius:10px;font-size:15px;box-sizing:border-box;resize:vertical;outline:none;"
            onfocus="this.style.borderColor='#6C63FF'" onblur="this.style.borderColor='#e0e0e0'">{{ old('deskripsi') }}</textarea>
        </div>
        <div style="margin-bottom:16px;">
          <label style="font-weight:600;display:block;margin-bottom:6px;font-size:14px;">Status</label>
          <select name="status"
            style="width:100%;padding:12px 14px;border:2px solid #e0e0e0;border-radius:10px;font-size:15px;box-sizing:border-box;outline:none;background:white;">
            <option value="active" {{ old('status')=='active'?'selected':'' }}>Active</option>
            <option value="pending" {{ old('status')=='pending'?'selected':'' }}>Pending</option>
            <option value="complete" {{ old('status')=='complete'?'selected':'' }}>Complete</option>
          </select>
        </div>
        <div style="margin-bottom:24px;">
          <label style="font-weight:600;display:block;margin-bottom:6px;font-size:14px;">Due Date</label>
          <input type="date" name="due_date" value="{{ old('due_date') }}"
            style="width:100%;padding:12px 14px;border:2px solid #e0e0e0;border-radius:10px;font-size:15px;box-sizing:border-box;outline:none;">
        </div>
        <button type="submit"
          style="width:100%;padding:14px;background:#6C63FF;color:white;border:none;border-radius:12px;font-size:16px;font-weight:700;cursor:pointer;">
          Simpan Project
        </button>
      </form>
    </div>
  </div>
</body>
</html>