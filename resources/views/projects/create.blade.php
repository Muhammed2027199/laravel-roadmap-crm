<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">New Project</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 bg-white p-6 shadow sm:rounded-lg">
            <form method="POST" action="{{ route('projects.store') }}" enctype="multipart/form-data">
                @include('projects.form', ['button' => 'Create'])
            </form>
        </div>
    </div>
</x-app-layout>