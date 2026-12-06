@csrf
<div>
    <x-input-label for="client_id" value="Client" />
    <select id="client_id" name="client_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
        <option value="">Select client</option>
        @foreach ($clients as $client)
            <option value="{{ $client->id }}" @selected(old('client_id', $project->client_id ?? '') == $client->id)>
                {{ $client->name }}
            </option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('client_id')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="title" value="Title" />
    <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $project->title ?? '')" required />
    <x-input-error :messages="$errors->get('title')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="description" value="Description" />
    <textarea id="description" name="description" rows="4"
        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('description', $project->description ?? '') }}</textarea>
    <x-input-error :messages="$errors->get('description')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="deadline" value="Deadline" />
    <x-text-input id="deadline" name="deadline" type="date" class="mt-1 block w-full" :value="old('deadline', isset($project) ? $project->getRawOriginal('deadline') : '')" />
    <x-input-error :messages="$errors->get('deadline')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="status" value="Status" />
    <select id="status" name="status" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        @foreach (['new' => 'New', 'in_progress' => 'In progress', 'completed' => 'Completed'] as $value => $label)
            <option value="{{ $value }}" @selected(old('status', $project->status ?? 'new') == $value)>{{ $label }}</option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('status')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="attachment" value="Attachment" />
    <input id="attachment" name="attachment" type="file" class="mt-1 block w-full" />
    <x-input-error :messages="$errors->get('attachment')" class="mt-2" />
</div>

<div class="mt-6">
    <x-primary-button>{{ $button }}</x-primary-button>
</div>
