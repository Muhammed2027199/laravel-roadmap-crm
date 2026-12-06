<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectRequest;
use App\Models\Client;
use App\Models\Project;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    use AuthorizesRequests;
    public function index()
    {
        $this->authorize('viewAny', Project::class);
        $projects = Project::with('client')->latest()->paginate(10);
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        $this->authorize('create', Project::class);
        $clients = Client::active()->orderBy('name')->get();
        return view('projects.create', compact('clients'));
    }

    public function store(ProjectRequest $request)
    {
        $this->authorize('create', Project::class);
        try {
            DB::transaction(function () use ($request) {
                $data = $request->validated();
                unset($data['attachment']);

                $project = Project::create($data);

                if ($request->hasFile('attachment')) {
                    $project->addMediaFromRequest('attachment')->toMediaCollection('attachments');
                }
            });
        } catch (\Throwable $e) {
            report($e);
            return back()->withInput()->with('error', 'Something went wrong while saving the project. Please try again.');
        }

        // $data = $request->validated();
        // unset($data['attachment']);
        // $project = Project::create($data);
        // if ($request->hasFile('attachment')) {
        //     $project->addMediaFromRequest('attachment')->toMediaCollection('attachments');
        // }
        return redirect()->route('projects.index')->with('success', 'Project created successfully.');
    }

    public function show(Project $project)
    {
        $this->authorize('view', $project);
        $project->load('client', 'tasks');
        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $this->authorize('update', $project);
        $clients = Client::orderBy('name')->get();
        return view('projects.edit', compact('project', 'clients'));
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
        return redirect()->route('projects.index')->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);
        $project->delete();
        return redirect()->route('projects.index')->with('success', 'Project deleted successfully.');
    }
}
