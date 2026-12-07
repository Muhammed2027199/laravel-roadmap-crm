<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Mail\ProjectCreatedMail;
use App\Models\Project;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class ProjectController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $this->authorize('viewAny', Project::class);

        $projects = Project::with('client')->latest()->paginate(10);

        return ProjectResource::collection($projects);
    }

    public function store(ProjectRequest $request)
    {
        $this->authorize('create', Project::class);

        $data = $request->validated();
        unset($data['attachment']);

        $project = DB::transaction(function () use ($request, $data) {
            $project = Project::create($data);

            if ($request->hasFile('attachment')) {
                $project->addMediaFromRequest('attachment')->toMediaCollection('attachments');
            }

            return $project;
        });

        try {
            Mail::to($request->user()->email)->send(new ProjectCreatedMail($project));
        } catch (\Throwable $e) {
            report($e);
        }
        return (new ProjectResource($project->load('client')))->response()->setStatusCode(201);
    }

    public function show(Project $project)
    {
        $this->authorize('view', $project);

        $project->load('client', 'tasks');

        return new ProjectResource($project);
    }

    public function update(ProjectRequest $request, Project $project)
    {
        $this->authorize('update', $project);

        $data = $request->validated();
        unset($data['attachment']);

        $project->update($data);

        if ($request->hasFile('attachment')) {
            $project->addMediaFromRequest('attachment')->toMediaCollection('attachments');
        }

        return new ProjectResource($project->load('client'));
    }

    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);

        $project->delete();

        return response()->json(['message' => 'Project deleted.']);
    }
}
