<x-app-layout>
    <div class="container mx-auto p-4">
        <h1 class="text-2xl font-bold mb-4">Create Project</h1>

        <!-- Display Validation Errors -->
        @if ($errors->any())
            <div class="mb-4 p-2 bg-red-100 border border-red-400 rounded">
                <ul class="list-disc pl-5 text-red-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Display Custom Error -->
        @if(session('error'))
            <div class="mb-4 p-2 bg-red-100 border border-red-400 rounded text-red-700">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('projects.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block font-semibold mb-1">Project Name</label>
                <input type="text" name="name" value="{{ old('name') }}" class="border rounded p-2 w-full">
            </div>

            <div>
                <label class="block font-semibold mb-1">Description</label>
                <textarea name="descriptions" class="border rounded p-2 w-full">{{ old('descriptions') }}</textarea>
            </div>

            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Create Project</button>
        </form>
    </div>
</x-app-layout>
