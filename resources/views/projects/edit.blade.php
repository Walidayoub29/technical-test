<x-app-layout>
    <div class="container mx-auto p-4">
        <h1 class="text-2xl font-bold mb-4">Edit Project</h1>

        <form method="POST" action="{{ route('projects.update', $project) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block mb-1">Name</label>
                <input type="text" name="name" value="{{ old('name', $project->name) }}" class="border p-2 w-full" required>
                @error('name') <p class="text-red-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block mb-1">Description</label>
                <textarea name="description" class="border p-2 w-full">{{ old('description', $project->description) }}</textarea>
                @error('description') <p class="text-red-500">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
        </form>
    </div>
</x-app-layout>
