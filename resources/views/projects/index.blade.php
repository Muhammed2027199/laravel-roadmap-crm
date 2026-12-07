<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Projects</h2>
            @can('create', App\Models\Project::class)
                <a href="{{ route('projects.create') }}" class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm">New
                    Project</a>
            @endcan
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
            @endif
            <div class="bg-white shadow sm:rounded-lg p-6">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">Title</th>
                            <th>Client</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($projects as $project)
                            <tr class="border-b">
                                <td class="py-2">{{ $project->title }}</td>
                                <td>{{ $project->client->name ?? '-'}}</td>
                                <td>{{ $project->deadline ?? '-' }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $project->status)) }}</td>
                                <td class="space-x-2">
                                    @can('view', $project)
                                        <a href="{{ route('projects.show', $project) }}" class="text-blue-600">View</a>
                                    @endcan
                                    @can('update', $project)
                                        <a href="{{ route('projects.edit', $project) }}" class="text-yellow-600">Edit</a>
                                    @endcan
                                    @can('delete', $project)
                                        <form action="{{ route('projects.destroy', $project) }}" method="POST"
                                            class="inline" onsubmit="return confirm('Delete this project?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-red-600">Delete</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-4 text-center text-gray-500">No projects yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">{{ $projects->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
