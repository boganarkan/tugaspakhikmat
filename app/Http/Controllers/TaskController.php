<?php
namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::where('user_id', auth()->id())->with('project')->latest()->get();
        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        $projects = Project::where('user_id', auth()->id())->get();
        return view('tasks.create', compact('projects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'judul'      => 'required|string|max:255',
            'detail'     => 'nullable|string',
            'status'     => 'required|in:active,complete,pending',
        ]);

        Task::create([
            'user_id'    => auth()->id(),
            'project_id' => $request->project_id,
            'judul'      => $request->judul,
            'detail'     => $request->detail,
            'status'     => $request->status,
        ]);

        return redirect()->route('tasks.index')->with('success', 'Task berhasil ditambahkan!');
    }

    public function show(Task $task)
    {
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        $projects = Project::where('user_id', auth()->id())->get();
        return view('tasks.edit', compact('task', 'projects'));
    }

    public function update(Request $request, Task $task)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'judul'      => 'required|string|max:255',
            'detail'     => 'nullable|string',
            'status'     => 'required|in:active,complete,pending',
        ]);

        $task->update($request->all());
        return redirect()->route('tasks.index')->with('success', 'Task berhasil diupdate!');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Task berhasil dihapus!');
    }
}