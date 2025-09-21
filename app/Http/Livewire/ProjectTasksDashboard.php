<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Project;
use Illuminate\Support\Facades\Auth;

class ProjectTasksDashboard extends Component
{
    public $projects;

    public function mount()
    {
        $this->loadProjects();
    }

    // Load all projects with their tasks for the logged-in user
    public function loadProjects()
    {
        $this->projects = Project::with('tasks')
            ->where('user_id', Auth::id())
            ->get();
    }

    // Optional: delete a task
    public function deleteTask($taskId)
    {
        $task = \App\Models\Task::findOrFail($taskId);
        if ($task->project->user_id === Auth::id()) {
            $task->delete();
            $this->loadProjects();
            session()->flash('success', 'Task deleted successfully.');
        }
    }

    public function render()
    {
        return view('livewire.project-tasks-dashboard');
    }
}
