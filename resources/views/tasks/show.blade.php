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

            @if ($task->hasMedia('attachments'))
                <div class="pt-2">
                    <p><strong>Attachments:</strong></p>
                    <ul class="list-disc ml-6 space-y-2">
                        @foreach ($task->getMedia('attachments') as $media)
                            <li>
                                @if (str_starts_with($media->mime_type, 'image/'))
                                    <img src="{{ $media->getUrl() }}" alt="{{ $media->file_name }}" class="max-w-xs rounded mb-1">
                                @endif
                                <a href="{{ $media->getUrl() }}" target="_blank"
                                    class="text-blue-600">{{ $media->file_name }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <a href="{{ route('tasks.index') }}" class="text-blue-600">Back</a>
        </div>
    </div>
</x-app-layout>