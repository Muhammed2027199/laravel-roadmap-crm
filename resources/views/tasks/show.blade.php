<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $task->title }}</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 bg-white p-6 shadow sm:rounded-lg space-y-2">
            <p><strong>Project:</strong> {{ $task->project->title }}</p>
            <p><strong>Assigned to:</strong> {{ $task->user?->name ?? 'Unassigned' }}</p>
            <p><strong>Description:</strong> {{ $task->description ?? '-' }}</p>
            <p><strong>Status:</strong> {{ ucfirst(str_replace('_', ' ', $task->status)) }}</p>
            <a href="{{ route('tasks.index') }}" class="text-blue-600">Back</a>
        </div>
    </div>
</x-app-layout>