<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TaskController extends Controller
{
     use AuthorizesRequests;

    public function index()
    {
        $this->authorize('viewAny', Task::class);

        $tasks = Task::with('project', 'user')->latest()->paginate(10);

        return TaskResource::collection($tasks);
    }

    public function store(TaskRequest $request)
    {
        $this->authorize('create', Task::class);

        $data = $request->validated();
        unset($data['attachment']);

        $task = Task::create($data);

        if ($request->hasFile('attachment')) {
            $task->addMediaFromRequest('attachment')->toMediaCollection('attachments');
        }

        return (new TaskResource($task->load('project', 'user')))->response()->setStatusCode(201);
    }

    public function show(Task $task)
    {
        $this->authorize('view', $task);

        $task->load('project', 'user');

        return new TaskResource($task);
    }

    public function update(TaskRequest $request, Task $task)
    {
        $this->authorize('update', $task);

        $data = $request->validated();
        unset($data['attachment']);

        $task->update($data);

        if ($request->hasFile('attachment')) {
            $task->addMediaFromRequest('attachment')->toMediaCollection('attachments');
        }

        return new TaskResource($task->load('project', 'user'));
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);

        $task->delete();

        return response()->json(['message' => 'Task deleted.']);
    }
}
