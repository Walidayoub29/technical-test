<div>
    <!-- Filter -->
    <div class="mb-4">
        <label class="font-semibold mr-2">Filter Tasks by Status:</label>
        <select wire:model="filterStatus" class="border rounded p-2">
            <option value="">All</option>
            <option value="todo">Todo</option>
            <option value="in_progress">In Progress</option>
            <option value="done">Done</option>
        </select>
    </div>

    <!-- Projects List -->
    <ul class="space-y-4">
        @foreach($projects as $project)
            <li class="p-2 border rounded">
                <h3 class="font-bold">{{ $project->name }}</h3>
                <p>{{ $project->descriptions }}</p>

                <!-- Tasks List -->
                @if($project->tasks->isEmpty())
                    <p class="text-gray-500 italic mt-2">No tasks found.</p>
                @else
                    <ul class="mt-2 ml-4 space-y-1">
                        @foreach($project->tasks as $task)
                            <li class="flex justify-between items-center border p-1 rounded bg-gray-50">
                                <span>
                                    {{ $task->title }}
                                    @if($task->due_date)
                                        - Due: {{ \Carbon\Carbon::parse($task->due_date)->format('M d, Y') }}
                                    @endif
                                </span>
                                <span class="flex space-x-2">
                                    <span class="text-sm text-gray-600">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</span>
                                    <a href="{{ route('tasks.edit', $task->id) }}" class="text-blue-500 text-sm">Edit</a>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <a href="{{ route('tasks.create', $project->id) }}" class="bg-green-500 text-white px-3 py-1 rounded mt-2 inline-block">
                    Add Task
                </a>
            </li>
        @endforeach
    </ul>

    <!-- Pagination Links -->
    <div class="mt-4">
        {{ $projects->links() }}
    </div>
</div>
