<x-app-layout>
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-6">Projects Dashboard</h1>

        <!-- Create Project Button -->
        <a href="{{ route('projects.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded mb-4 inline-block">
            Create Project
        </a>

        <!-- Livewire Task Filter Component -->
        <livewire:task-filter-dashboard />
    </div>

    @livewireScripts
</x-app-layout>
