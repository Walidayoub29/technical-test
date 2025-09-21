<x-app-layout>
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-6">Projects & Tasks</h1>

        @if(session('success'))
            <p class="text-green-600 mb-4">{{ session('success') }}</p>
        @endif

        @if($projects->isEmpty())
            <p>No projects yet.</p>
        @else
            <ul class="space-y-2">
                @foreach($projects as $project)
                    <li x-data="{ open: false }" class="p-2 border rounded">
                        <!-- Project Header -->
                        <div class="flex justify-between items-center cursor-pointer" @click="open = !open">
                            <span class="font-semibold">{{ $project->name }}</span>
                            <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                            <svg x-show="open" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                            </svg>
                        </div>

                        <!-- Task List -->
                        <ul x-show="open" x-transition class="mt-2 ml-4 space-y-1">
                            @if($project->tasks->isEmpty())
                                <li class="text-gray-500 italic">No tasks</li>
                            @else
                                @foreach($project->tasks as $task)
                                    <li class="flex justify-between border p-2 rounded bg-gray-50">
                                        <span>{{ $task->title }}</span>
                                        <span class="text-sm text-gray-600">{{ $task->status }}</span>
                                        <button wire:click="deleteTask({{ $task->id }})" class="text-red-500 ml-2">Delete</button>
                                    </li>
                                @endforeach
                            @endif
                        </ul>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</x-app-layout>
