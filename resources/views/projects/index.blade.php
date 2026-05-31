<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Projects</title>
</head>
<body style="margin:0;background:#f0f0f0;min-height:100vh;max-width:420px;margin:0 auto;padding-bottom:80px;">

  <!-- Topbar -->
  <div style="background:#6C63FF;padding:16px 20px;display:flex;justify-content:space-between;align-items:center;">
    <a href="{{ route('dashboard') }}" style="color:white;text-decoration:none;font-size:20px;">←</a>
    <span style="font-weight:700;font-size:16px;color:white;">PROJECTS</span>
    <span style="font-size:20px;color:white;">🔔</span>
  </div>

  <div style="padding:20px;">
    @if(session('success'))
      <div style="background:#d4edda;color:#155724;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:14px;">
        {{ session('success') }}
      </div>
    @endif

    <a href="{{ route('projects.create') }}"
       style="display:block;text-align:center;background:#6C63FF;color:white;padding:14px;border-radius:12px;text-decoration:none;font-weight:700;margin-bottom:20px;">
      + Tambah Project
    </a>

    @forelse($projects as $project)
    <div style="background:white;border-radius:16px;padding:16px;margin-bottom:12px;">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;">
        <div style="flex:1;">
          <p style="margin:0 0 4px;font-weight:700;font-size:16px;">{{ $project->nama_project }}</p>
          <p style="margin:0 0 8px;color:#888;font-size:13px;">{{ $project->deskripsi ?? '-' }}</p>
          <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
            <span style="background:{{ $project->status == 'active' ? '#6C63FF' : ($project->status == 'complete' ? '#28a745' : '#ffc107') }};
                         color:white;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:600;">
              {{ ucfirst($project->status) }}
            </span>
            @if($project->due_date)
            <span style="color:#888;font-size:12px;">Due: {{ \Carbon\Carbon::parse($project->due_date)->format('d M Y') }}</span>
            @endif
          </div>
          <p style="margin:6px 0 0;color:#aaa;font-size:12px;">{{ $project->tasks->count() }} tasks</p>
        </div>
        <div style="display:flex;flex-direction:column;gap:8px;margin-left:12px;">
          <a href="{{ route('projects.show', $project) }}"
             style="background:#e8e6ff;color:#6C63FF;padding:6px 12px;border-radius:8px;text-decoration:none;font-size:12px;font-weight:600;text-align:center;">
            Detail
          </a>
          <a href="{{ route('projects.edit', $project) }}"
             style="background:#fff3cd;color:#856404;padding:6px 12px;border-radius:8px;text-decoration:none;font-size:12px;font-weight:600;text-align:center;">
            Edit
          </a>
          <form method="POST" action="{{ route('projects.destroy', $project) }}"
                onsubmit="return confirm('Hapus project ini?')">
            @csrf @method('DELETE')
            <button type="submit"
              style="background:#f8d7da;color:#721c24;padding:6px 12px;border-radius:8px;border:none;font-size:12px;font-weight:600;cursor:pointer;width:100%;">
              Hapus
            </button>
          </form>
        </div>
      </div>
    </div>
    @empty
    <div style="text-align:center;padding:40px 20px;color:#888;">
      <div style="font-size:48px;margin-bottom:12px;">📁</div>
      <p>Belum ada project.<br>Klik tombol di atas untuk menambahkan!</p>
    </div>
    @endforelse
  </div>

  <!-- Bottom Nav -->
  <div style="position:fixed;bottom:0;left:50%;transform:translateX(-50%);width:100%;max-width:420px;background:white;border-top:1px solid #eee;display:flex;justify-content:space-around;padding:12px 0;">
    <a href="{{ route('dashboard') }}" style="text-align:center;text-decoration:none;color:#888;"><div style="font-size:22px;">🏠</div><div style="font-size:11px;">Home</div></a>
    <a href="{{ route('tasks.index') }}" style="text-align:center;text-decoration:none;color:#888;"><div style="font-size:22px;">✅</div><div style="font-size:11px;">Tasks</div></a>
    <a href="{{ route('projects.index') }}" style="text-align:center;text-decoration:none;color:#6C63FF;"><div style="font-size:22px;">📁</div><div style="font-size:11px;">Projects</div></a>
    <form method="POST" action="{{ route('logout') }}" style="text-align:center;">@csrf<button type="submit" style="background:none;border:none;cursor:pointer;color:#888;padding:0;"><div style="font-size:22px;">⚙️</div><div style="font-size:11px;">Logout</div></button></form>
  </div>
</body>
</html>