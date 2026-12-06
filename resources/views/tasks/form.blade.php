@csrf
<div>
    <x-input-label for="project_id" value="Project" />
    <select id="project_id" name="project_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
        <option value="">Select project</option>
        @foreach ($projects as $project)
            <option value="{{ $project->id }}" @selected(old('project_id', $task->project_id ?? '') == $project->id)>
                {{ $project->title }}
            </option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('project_id')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="user_id" value="Assigned to" />
    <select id="user_id" name="user_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        <option value="">Unassigned</option>
        @foreach ($users as $user)
            <option value="{{ $user->id }}" @selected(old('user_id', $task->user_id ?? '') == $user->id)>
                {{ $user->name }}
            </option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('user_id')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="title" value="Title" />
    <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $task->title ?? '')" required />
    <x-input-error :messages="$errors->get('title')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="description" value="Description" />
    <textarea id="description" name="description" rows="4" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('description', $task->description ?? '') }}</textarea>
    <x-input-error :messages="$errors->get('description')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="status" value="Status" />
    <select id="status" name="status" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        @foreach (['new' => 'New', 'in_progress' => 'In progress', 'completed' => 'Completed'] as $value => $label)
            <option value="{{ $value }}" @selected(old('status', $task->status ?? 'new') == $value)>{{ $label }}</option>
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