<?php
namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::where('user_id', auth()->id())->latest()->get();
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_project' => 'required|string|max:255',
            'deskripsi'    => 'nullable|string',
            'status'       => 'required|in:active,complete,pending',
            'due_date'     => 'nullable|date',
        ]);

        Project::create([
            'user_id'      => auth()->id(),
            'nama_project' => $request->nama_project,
            'deskripsi'    => $request->deskripsi,
            'status'       => $request->status,
            'due_date'     => $request->due_date,
        ]);

        return redirect()->route('projects.index')->with('success', 'Project berhasil ditambahkan!');
    }

    public function show(Project $project)
    {
        $tasks = $project->tasks()->latest()->get();
        return view('projects.show', compact('project', 'tasks'));
    }

    public function edit(Project $project)
    {
        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $request->validate([
            'nama_project' => 'required|string|max:255',
            'deskripsi'    => 'nullable|string',
            'status'       => 'required|in:active,complete,pending',
            'due_date'     => 'nullable|date',
        ]);

        $project->update($request->all());
        return redirect()->route('projects.index')->with('success', 'Project berhasil diupdate!');
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return redirect()->route('projects.index')->with('success', 'Project berhasil dihapus!');
    }
}