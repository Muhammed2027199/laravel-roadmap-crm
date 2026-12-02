<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $project->title }}</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 bg-white p-6 shadow sm:rounded-lg space-y-2">
            <p><strong>Client:</strong> {{ $project->client->name }}</p>
            <p><strong>Description:</strong> {{ $project->description ?? '-' }}</p>
            <p><strong>Deadline:</strong> {{ $project->deadline?->format('Y-m-d') ?? '-' }}</p>
            <p><strong>Status:</strong> {{ ucfirst(str_replace('_', ' ', $project->status)) }}</p>
            <a href="{{ route('projects.index') }}" class="text-blue-600">Back</a>
        </div>
    </div>
</x-app-layout>