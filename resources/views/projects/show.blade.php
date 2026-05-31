<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Detail Project</title>
</head>
<body style="margin:0;background:#f0f0f0;min-height:100vh;max-width:420px;margin:0 auto;padding-bottom:80px;">
  <div style="background:#6C63FF;padding:16px 20px;display:flex;align-items:center;gap:16px;">
    <a href="{{ route('projects.index') }}" style="color:white;text-decoration:none;font-size:20px;">←</a>
    <span style="font-weight:700;font-size:16px;color:white;">Detail Project</span>
  </div>

  <div style="padding:20px;">
    <!-- Project Card -->
    <div style="background:white;border-radius:16px;padding:20px;margin-bottom:20px;">
      <h2 style="margin:0 0 8px;font-size:22px;font-weight:700;">{{ $project->nama_project }}</h2>
      <div style="display:flex;justify-content:space-between;margin-bottom:12px;">
        <div>
          <p style="margin:0;color:#888;font-size:12px;">Project</p>
          <p style="margin:0;font-weight:600;font-size:14px;">{{ $project->nama_project }}</p>
        </div>
        <div style="text-align:right;">
          <p style="margin:0;color:#888;font-size:12px;">Due Date</p>
          <p style="margin:0;font-weight:600;font-size:14px;">{{ $project->due_date ? \Carbon\Carbon::parse($project->due_date)->format('M d') : '-' }}</p>
        </div>
      </div>
      <div style="margin-bottom:12px;">
        <p style="margin:0 0 4px;color:#888;font-size:12px;">Status</p>
        <span style="background:{{ $project->status=='active' ? '#6C63FF' : ($project->status=='complete' ? '#28a745' : '#ffc107') }};
                     color:white;padding:4px 14px;border-radius:20px;font-size:13px;font-weight:600;">
          {{ ucfirst($project->status) }}
        </span>
      </div>
      <div style="margin-bottom:16px;">
        <p style="margin:0 0 6px;color:#888;font-size:12px;">Deskripsi</p>
        <p style="margin:0;font-size:14px;color:#333;line-height:1.6;">{{ $project->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
      </div>
      <div>
        <p style="margin:0 0 8px;font-weight:700;font-size:14px;">Assignees</p>
        <div style="display:flex;align-items:center;gap:8px;">
          <div style="width:32px;height:32px;border-radius:50%;background:#6C63FF;display:flex;align-items:center;justify-content:center;color:white;font-size:13px;font-weight:700;">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
          </div>
          <span style="font-size:14px;">{{ auth()->user()->name }}</span>
        </div>
      </div>
    </div>

    <!-- Tasks di project ini -->
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
      <h3 style="margin:0;font-weight:700;">Tasks ({{ $tasks->count() }})</h3>
      <a href="{{ route('tasks.create') }}?project_id={{ $project->id }}"
         style="background:#6C63FF;color:white;padding:8px 14px;border-radius:10px;text-decoration:none;font-size:13px;font-weight:600;">
        + Task
      </a>
    </div>

    @forelse($tasks as $task)
    <div style="background:white;border-radius:12px;padding:14px 16px;margin-bottom:10px;">
      <div style="display:flex;justify-content:space-between;align-items:center;">
        <div>
          <p style="margin:0;font-weight:600;font-size:14px;">{{ $task->judul }}</p>
          <p style="margin:4px 0 0;color:#888;font-size:12px;">{{ $task->created_at->diffForHumans() }}</p>
        </div>
        <div style="display:flex;flex-direction:column;gap:6px;align-items:flex-end;">
          <span style="background:{{ $task->status=='active' ? '#e8e6ff' : ($task->status=='complete' ? '#d4edda' : '#fff3cd') }};
                       color:{{ $task->status=='active' ? '#6C63FF' : ($task->status=='complete' ? '#155724' : '#856404') }};
                       padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;">
            {{ ucfirst($task->status) }}
          </span>
          <div style="display:flex;gap:6px;">
            <a href="{{ route('tasks.edit', $task) }}"
               style="background:#fff3cd;color:#856404;padding:4px 10px;border-radius:6px;text-decoration:none;font-size:11px;font-weight:600;">Edit</a>
            <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Hapus task?')">
              @csrf @method('DELETE')
              <button type="submit"
                style="background:#f8d7da;color:#721c24;padding:4px 10px;border-radius:6px;border:none;font-size:11px;font-weight:600;cursor:pointer;">
                Hapus
              </button>
            </form>
          </div>
        </div>
      </div>
      @if($task->detail)
      <p style="margin:8px 0 0;color:#555;font-size:13px;line-height:1.5;">{{ $task->detail }}</p>
      @endif
    </div>
    @empty
    <div style="text-align:center;padding:30px;color:#888;">
      <div style="font-size:36px;margin-bottom:8px;">✅</div>
      <p style="margin:0;">Belum ada task di project ini.</p>
    </div>
    @endforelse

    <!-- Complete Project Button -->
    @if($project->status != 'complete')
    <form method="POST" action="{{ route('projects.update', $project) }}" style="margin-top:16px;">
      @csrf @method('PUT')
      <input type="hidden" name="nama_project" value="{{ $project->nama_project }}">
      <input type="hidden" name="deskripsi" value="{{ $project->deskripsi }}">
      <input type="hidden" name="due_date" value="{{ $project->due_date }}">
      <input type="hidden" name="status" value="complete">
      <button type="submit"
        style="width:100%;padding:14px;background:#6C63FF;color:white;border:none;border-radius:12px;font-size:16px;font-weight:700;cursor:pointer;">
        "Complete Task" Button
      </button>
    </form>
    @else
    <div style="width:100%;padding:14px;background:#28a745;color:white;border-radius:12px;font-size:16px;font-weight:700;text-align:center;margin-top:16px;">
      ✅ Project Completed!
    </div>
    @endif
  </div>
</body>
</html>