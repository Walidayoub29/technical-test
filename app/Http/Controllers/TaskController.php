<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function create($project)
    {
        $project = Project::findOrFail($project);
        if ($project->user_id !== Auth::id()) abort(403);

        return view('tasks.create', compact('project'));
    }

    public function store(Request $request, $project)
    {
        $project = Project::findOrFail($project);
        if ($project->user_id !== Auth::id()) abort(403);

        $request->validate([
            'title' => 'required|string|max:255',
            'status' => 'required|in:todo,in_progress,done',
            'due_date' => 'nullable|date',
        ]);

        Task::create([
            'project_id' => $project->id,
            'title' => $request->title,
            'status' => $request->status,
            'due_date' => $request->due_date,
        ]);

        return redirect()->route('projects.index')->with('success', 'Task added successfully.');
    }

    public function edit(Task $task)
    {
        if ($task->project->user_id !== Auth::id()) abort(403);
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        if ($task->project->user_id !== Auth::id()) abort(403);

        $request->validate([
            'status' => 'required|in:todo,in_progress,done',
            'due_date' => 'nullable|date',
        ]);

        $task->update($request->only('status', 'due_date'));

        return redirect()->route('projects.index')->with('success', 'Task updated successfully.');
    }
}
