<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Task;
use App\Models\Project;

class TaskPolicy
{
    public function view(User $user, Task $task): bool
    {
        // Admin can view everything
        // User can view ALL tasks from projects where HAS assigned tasks
        if ($user->isAdmin() || $user->isUser()) {
            return true;
        }

        // Manager can view tasks from projects they own
        if ($user->isManager()) {
            return $task->project->owner_id === $user->id;
        }

        return false;
    }

    public function create(User $user, Project $project)
    {
        return $user->isAdmin()
            || ($user->isManager() && $project->owner_id === $user->id);
    }

    public function update(User $user, Task $task)
    {
        return $user->isAdmin()
            || ($user->isManager() && $task->project->owner_id === $user->id)
            || $task->assigned_to === $user->id;
    }

    public function delete(User $user, Task $task)
    {
        return $user->isAdmin()
            || ($user->isManager() && $task->project->owner_id === $user->id);
    }
}
