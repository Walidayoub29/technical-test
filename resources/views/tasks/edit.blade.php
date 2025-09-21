<x-app-layout>
    <div class="container mx-auto p-4">
        <h1 class="text-2xl font-bold mb-4">Edit Task: {{ $task->title }}</h1>

        @if ($errors->any())
            <div class="mb-4 text-red-500">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>- {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('tasks.update', $task->id) }}" method="POST" class="space-y-2">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-semibold">Status:</label>
                <select name="status" class="border rounded p-2 w-full">
                    <option value="todo" {{ $task->status == 'todo' ? 'selected' : '' }}>Todo</option>
                    <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="done" {{ $task->status == 'done' ? 'selected' : '' }}>Done</option>
                </select>
            </div>

            <div>
                <label class="block font-semibold">Due Date:</label>
                <input type="date" name="due_date" class="border rounded p-2 w-full" value="{{ $task->due_date }}">
            </div>

            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Update Task</button>
        </form>
    </div>
</x-app-layout>
