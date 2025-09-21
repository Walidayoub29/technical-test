<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;
use App\Models\Project;
use Carbon\Carbon;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $projects = Project::all();

        foreach ($projects as $project) {
            Task::create([
                'project_id' => $project->id,
                'title' => 'Initial Task for ' . $project->name,
                'status' => 'todo',
                'due_date' => Carbon::now()->addDays(7),
            ]);

            Task::create([
                'project_id' => $project->id,
                'title' => 'Second Task for ' . $project->name,
                'status' => 'in_progress',
                'due_date' => Carbon::now()->addDays(14),
            ]);

            Task::create([
                'project_id' => $project->id,
                'title' => 'Final Task for ' . $project->name,
                'status' => 'done',
                'due_date' => Carbon::now()->addDays(21),
            ]);
        }
    }
}
