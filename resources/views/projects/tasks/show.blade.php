<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Detail Task</title>
</head>
<body style="margin:0;background:#f0f0f0;min-height:100vh;max-width:420px;margin:0 auto;">
  <div style="background:#6C63FF;padding:16px 20px;display:flex;align-items:center;gap:16px;">
    <a href="{{ route('tasks.index') }}" style="color:white;text-decoration:none;font-size:20px;">←</a>
    <span style="font-weight:700;font-size:16px;color:white;">Detail Task</span>
  </div>

  <div style="padding:20px;">
    <div style="background:white;border-radius:16px;padding:20px;">
      <h2 style="margin:0 0 16px;font-size:20px;font-weight:700;">{{ $task->judul }}</h2>
      <div style="display:flex;justify-content:space-between;margin-bottom:16px;">
        <div>
          <p style="margin:0;color:#888;font-size:12px;">Project</p>
          <p style="margin:4px 0 0;font-weight:600;font-size:14px;">{{ $task->project->nama_project }}</p>
        </div>
        <div style="text-align:right;">
          <p style="margin:0;color:#888;font-size:12px;">Status</p>
          <span style="background:{{ $task->status=='active' ? '#6C63FF' : ($task->status=='complete' ? '#28a745' : '#ffc107') }};
                       color:white;padding:4px 14px;border-radius:20px;font-size:12px;font-weight:600;display:inline-block;margin-top:4px;">
            {{ ucfirst($task->status) }}
          </span>
        </div>
      </div>
      <div style="margin-bottom:16px;">
        <p style="margin:0 0 6px;color:#888;font-size:12px;">Detail</p>
        <p style="margin:0;font-size:14px;color:#333;line-height:1.6;">{{ $task->detail ?? 'Tidak ada detail.' }}</p>
      </div>
      <div style="margin-bottom:20px;">
        <p style="margin:0 0 8px;font-weight:700;font-size:14px;">Assignees</p>
        <div style="display:flex;align-items:center;gap:8px;">
          <div style="width:32px;height:32px;border-radius:50%;background:#6C63FF;display:flex;align-items:center;justify-content:center;color:white;font-size:13px;font-weight:700;">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
          </div>
          <span style="font-size:14px;">{{ auth()->user()->name }}</span>
        </div>
      </div>
      <div style="display:flex;gap:10px;">
        <a href="{{ route('tasks.edit', $task) }}"
           style="flex:1;text-align:center;padding:12px;background:#e8e6ff;color:#6C63FF;border-radius:10px;text-decoration:none;font-weight:700;font-size:14px;">
          Edit Task
        </a>
        @if($task->status != 'complete')
        <form method="POST" action="{{ route('tasks.update', $task) }}" style="flex:1;">
          @csrf @method('PUT')
          <input type="hidden" name="project_id" value="{{ $task->project_id }}">
          <input type="hidden" name="judul" value="{{ $task->judul }}">
          <input type="hidden" name="detail" value="{{ $task->detail }}">
          <input type="hidden" name="status" value="complete">
          <button type="submit"
            style="width:100%;padding:12px;background:#6C63FF;color:white;border:none;border-radius:10px;font-size:14px;font-weight:700;cursor:pointer;">
            Complete Task
          </button>
        </form>
        @endif
      </div>
    </div>
  </div>
</body>
</html>