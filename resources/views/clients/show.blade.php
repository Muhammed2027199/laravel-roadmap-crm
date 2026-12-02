<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $client->name }}</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 bg-white p-6 shadow sm:rounded-lg space-y-2">
            <p><strong>Email:</strong> {{ $client->email }}</p>
            <p><strong>Phone:</strong> {{ $client->phone ?? '-' }}</p>
            <p><strong>Status:</strong> {{ $client->is_active ? 'Active' : 'Inactive' }}</p>
            <a href="{{ route('clients.index') }}" class="text-blue-600">Back</a>
        </div>
    </div>
</x-app-layout>