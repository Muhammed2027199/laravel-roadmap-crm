<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Clients</h2>
            @can('create', App\Models\Client::class)
                <a href="{{ route('clients.create') }}" class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm">New Client</a>
            @endcan
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif
            <div class="bg-white shadow sm:rounded-lg p-6">
                <form method="GET" action="{{ route('clients.index') }}" class="mb-4">
                    <select name="status" onchange="this.form.submit()" class="border-gray-300 rounded-md shadow-sm">
                        <option value="">All</option>
                        <option value="active" @selected(request('status') === 'active')>Active</option>
                        <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                    </select>
                </form>
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($clients as $client)
                            <tr class="border-b">
                                <td class="py-2">{{ $client->name }}</td>
                                <td>{{ $client->email }}</td>
                                <td>{{ $client->phone }}</td>
                                <td>{{ $client->is_active ? 'Active' : 'Inactive' }}</td>
                                <td>{{ $client->created_at->format('m/d/Y') }}</td>
                                <td class="space-x-2">
                                    @can('view', $client)
                                        <a href="{{ route('clients.show', $client) }}" class="text-blue-600">View</a>
                                    @endcan
                                    @can('update', $client)
                                        <a href="{{ route('clients.edit', $client) }}" class="text-yellow-600">Edit</a>
                                    @endcan
                                    @can('delete', $client)
                                        <form action="{{ route('clients.destroy', $client) }}" method="POST" class="inline"
                                            onsubmit="return confirm('Delete this client?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-red-600">Delete</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-4 text-center text-gray-500">No clients yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">{{ $clients->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>