<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Project;
use Illuminate\Support\Facades\Auth;

class TaskFilterDashboard extends Component
{
    use WithPagination;

    public $filterStatus = ''; // '' = all

    protected $updatesQueryString = ['filterStatus']; // optional: keep filter in URL
    protected $paginationTheme = 'tailwind'; // optional: if using Tailwind CSS

    public function updatedFilterStatus()
    {
        $this->resetPage(); // reset pagination when filter changes
    }

    public function render()
    {
        $projects = Project::with(['tasks' => function($q) {
            if ($this->filterStatus) {
                $q->where('status', $this->filterStatus);
            }
        }])
        ->where('user_id', Auth::id())
        ->paginate(5); // adjust number of projects per page

        return view('livewire.task-filter-dashboard', [
            'projects' => $projects,
        ]);
    }
}
