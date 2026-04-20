<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Project;
use App\Http\Resources\TaskResource;
use App\Http\Requests\Tasks\StoreRequest;
use App\Http\Requests\Tasks\UpdateRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class TaskController extends Controller
{
    use AuthorizesRequests;
    
    public function index(Request $request, Project $project)
    {
        $query = $project->tasks()->with(['assignee']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('assignee_id')) {
            $query->where('assigned_to', $request->assignee_id);
        }

        return TaskResource::collection($query->paginate());
    }
    

    public function store(StoreRequest $request, Project $project)
    {
        $this->authorize('create', [Task::class, $project]);

        $data = collect($request->validated())
            ->filter(fn ($value) => !is_null($value))
            ->toArray();
        
        $task = $project->tasks()->create($data);

        return new TaskResource($task);
    }

    public function show(Task $task)
    {
        $this->authorize('view', [Task::class, $task]);

        return new TaskResource(
            $task->load(['project', 'assignee'])
        );
    }

    public function update(UpdateRequest $request, Task $task)
    {
        $this->authorize('update', [Task::class, $task]);

        $task->update($request->validated());

        return new TaskResource($task);
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', [Task::class, $task]);

        $task->delete();

        return response()->json([
            'message' => 'Task deleted',
        ]);
    }

    public function updateStatus(UpdateRequest $request, Task $task)
    {
        $this->authorize('update', [Task::class, $task]);

        $task->update([
            'status' => $request->status,
        ]);

        return new TaskResource($task);
    }
}