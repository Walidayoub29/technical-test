<x-app-layout>
    <div class="container mx-auto p-4">
        <h1 class="text-2xl font-bold mb-4">Add Task to Project: {{ $project->name }}</h1>

        @if ($errors->any())
            <div class="mb-4 text-red-500">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>- {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('tasks.store', $project->id) }}" method="POST" class="space-y-2">
            @csrf
            <div>
                <label class="block font-semibold">Task Title:</label>
                <input type="text" name="title" class="border rounded p-2 w-full" value="{{ old('title') }}">
            </div>

            <div>
                <label class="block font-semibold">Status:</label>
                <select name="status" class="border rounded p-2 w-full">
                    <option value="todo">Todo</option>
                    <option value="in_progress">In Progress</option>
                    <option value="done">Done</option>
                </select>
            </div>

            <div>
                <label class="block font-semibold">Due Date:</label>
                <input type="date" name="due_date" class="border rounded p-2 w-full" value="{{ old('due_date') }}">
            </div>

            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Add Task</button>
        </form>
    </div>
</x-app-layout>
