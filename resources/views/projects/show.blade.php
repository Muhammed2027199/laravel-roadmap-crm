<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $project->title }}</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 bg-white p-6 shadow sm:rounded-lg space-y-2">
            <p><strong>Client:</strong> {{ $project->client->name }}</p>
            <p><strong>Description:</strong> {{ $project->description ?? '-' }}</p>
            <p><strong>Deadline:</strong> {{ $project->deadline ?? '-' }}</p>
            <p><strong>Status:</strong> {{ ucfirst(str_replace('_', ' ', $project->status)) }}</p>

            @if ($project->hasMedia('attachments'))
                <div class="pt-2">
                    <p><strong>Attachments:</strong></p>
                    <ul class="list-disc ml-6 space-y-2">
                        @foreach ($project->getMedia('attachments') as $media)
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

            <a href="{{ route('projects.index') }}" class="text-blue-600">Back</a>
        </div>
    </div>
</x-app-layout>