<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskAssignedNotification;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TaskController extends Controller
{
    use AuthorizesRequests;
    public function index()
    {
        $this->authorize('viewAny', Task::class);
        $tasks = Task::with('project', 'user')->latest()->paginate(10);
        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        $this->authorize('create', Task::class);
        $projects = Project::orderBy('title')->get();
        $users = User::orderBy('name')->get();
        return view('tasks.create', compact('projects', 'users'));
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
        if ($task->user_id) {
            $task->user->notify(new TaskAssignedNotification($task));
        }
        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }

    public function show(Task $task)
    {
        $this->authorize('view', $task);
        $task->load('project', 'user');
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        $this->authorize('update', $task);
        $projects = Project::orderBy('title')->get();
        $users = User::orderBy('name')->get();
        return view('tasks.edit', compact('task', 'projects', 'users'));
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
        return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully.');
    }
}
