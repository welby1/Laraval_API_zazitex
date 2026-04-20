<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Http\Resources\ProjectResource;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class ProjectController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $user = auth()->user();

        $projects = Project::query()
            ->when($user->isManager(), function ($q) use ($user) {
                $q->where('owner_id', $user->id);
            })
            ->when($user->isUser(), function ($q) use ($user) {
                $q->whereHas('tasks', function ($t) use ($user) {
                    $t->where('assigned_to', $user->id);
                });
            })
            ->paginate(15);

        return ProjectResource::collection($projects);
    }

    public function show(Project $project)
    {
        $this->authorize('view', [Project::class, $project]);

        return new ProjectResource(
            $project->load('owner', 'tasks')
        );
    }

    public function store(StoreProjectRequest $request)
    {
        $this->authorize('create', Project::class);
        $user = auth()->user();

        $ownerId = $user->isAdmin()
            ? $request->owner_id
            : $user->id;

        $project = Project::create([
            'name' => $request->name,
            'description' => $request->description,
            'owner_id' => $ownerId,
        ]);

        return new ProjectResource($project);
    }

    public function update(UpdateProjectRequest $request, Project $project)
    {
        $this->authorize('update', [Project::class, $project]);
        $user = auth()->user();

        $ownerId = $user->isAdmin()
            ? $request->owner_id ?? $project->owner_id
            : $project->owner_id;

        $project->update([
            'name'        => $request->name,
            'description' => $request->description,
            'owner_id'    => $ownerId,
        ]);

        return new ProjectResource($project);
    }

    public function destroy(Project $project)
    {
        $this->authorize('delete', [Project::class, $project]);

        $project->delete();

        return response()->json([
            'message' => 'Project deleted'
        ]);
    }
}